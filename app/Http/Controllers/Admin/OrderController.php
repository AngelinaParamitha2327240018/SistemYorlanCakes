<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\ProductionQuota;
use App\Models\ProductionRecap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('tab', 'semua');

        $query = Order::with(['cakeBase', 'cakeSize', 'cakeHeight', 'cakeDesign', 'user', 'statusLogs']);

        if ($filter === 'tindakan') {
            $query->whereIn('status', ['menunggu_harga', 'menunggu_verifikasi_dp']);
        }

        $orders = $query->orderBy('id', 'desc')->paginate(15);

        $countNeedPrice = Order::where('status', 'menunggu_harga')->count();
        $countNeedVerif = Order::where('status', 'menunggu_verifikasi_dp')->count();
        $countInProd    = Order::where('status', 'dalam_produksi')->count();

        return view('admin.orders.index', compact('orders', 'filter', 'countNeedPrice', 'countNeedVerif', 'countInProd'));
    }

    public function show(Order $order)
    {
        $order->load(['cakeBase', 'cakeSize', 'cakeHeight', 'cakeDesign', 'user', 'statusLogs', 'productionRecap']);
        return view('admin.orders.show', compact('order'));
    }

    public function setPrice(Request $request, Order $order)
    {
        $validated = $request->validate([
            'cake_price' => 'required|numeric|min:0',
            'ornament_price' => 'required|numeric|min:0',
            'complexity_points' => 'required|in:1,2,3',
            'notes' => 'nullable|string',
        ]);

        $totalPrice = $validated['cake_price'] + $validated['ornament_price'];

        $order->update([
            'cake_price' => $validated['cake_price'],
            'ornament_price' => $validated['ornament_price'],
            'total_price' => $totalPrice,
            'complexity_points' => $validated['complexity_points'],
            'status' => 'menunggu_persetujuan',
            'notes' => $validated['notes'],
            'expires_at' => Carbon::now()->addHours(12),
        ]);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'status' => 'menunggu_persetujuan',
            'changed_by' => auth()->id(),
            'note' => 'Admin menetapkan harga final kue Rp' . number_format($validated['cake_price'], 0, ',', '.') . ' dan ornamen Rp' . number_format($validated['ornament_price'], 0, ',', '.') . ' (Bobot kerumitan: ' . $validated['complexity_points'] . ' poin).',
            'changed_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Harga penawaran berhasil dikirimkan ke pelanggan!');
    }

    public function verifyDp(Request $request, Order $order)
    {
        if ($order->status !== 'menunggu_verifikasi_dp') {
            return back()->with('error', 'Status pesanan tidak valid untuk verifikasi DP.');
        }

        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'reject_reason' => 'required_if:action,reject|nullable|string',
            'ornaments_needed' => 'nullable|string',
        ]);

        if ($validated['action'] === 'approve') {
            $order->update([
                'status' => 'dalam_produksi',
                'dp_verified_at' => Carbon::now(),
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'dalam_produksi',
                'changed_by' => auth()->id(),
                'note' => 'DP terverifikasi. Pesanan resmi dijadwalkan masuk meja produksi.',
                'changed_at' => Carbon::now(),
            ]);

            // Buat entri rekap produksi
            ProductionRecap::updateOrCreate(
                ['order_id' => $order->id],
                ['ornaments_needed' => $validated['ornaments_needed'] ?? 'Standar sesuai desain.']
            );

            return back()->with('success', 'Bukti DP disetujui! Pesanan otomatis masuk ke lembar Rekap Produksi.');
        } else {
            // Tolak DP, kembalikan ke menunggu_dp
            $order->update([
                'status' => 'menunggu_dp',
                'expires_at' => Carbon::now()->addHours(12),
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'menunggu_dp',
                'changed_by' => auth()->id(),
                'note' => 'Bukti DP ditolak: ' . $validated['reject_reason'] . '. Pelanggan diminta mengunggah ulang.',
                'changed_at' => Carbon::now(),
            ]);

            return back()->with('warning', 'Bukti DP ditolak dan pelanggan diminta mengunggah ulang bukti pembayaran.');
        }
    }

    public function markReady(Order $order)
    {
        $order->update([
            'status' => 'siap_diambil',
        ]);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'status' => 'siap_diambil',
            'changed_by' => auth()->id(),
            'note' => 'Pesanan kue telah selesai dibuat dan siap diambil / diantar.',
            'changed_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Pesanan ditandai SIAP DIAMBIL / DIANTAR!');
    }

    public function editAfterDp(Request $request, Order $order)
    {
        $validated = $request->validate([
            'cake_text' => 'nullable|string|max:255',
            'candle_number' => 'nullable|string|max:10',
            'modified_note' => 'required|string',
        ]);

        $order->update([
            'cake_text' => $validated['cake_text'],
            'candle_number' => $validated['candle_number'],
            'is_modified_after_dp' => true,
            'modified_note' => $validated['modified_note'] . ' (Diubah pada ' . Carbon::now()->format('d/m/Y H:i') . ')',
        ]);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'status' => $order->status,
            'changed_by' => auth()->id(),
            'note' => 'Pesanan diubah setelah DP: ' . $validated['modified_note'],
            'changed_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Perubahan berhasil dicatat dan diberi label [DIUBAH] pada rekap produksi.');
    }
}
