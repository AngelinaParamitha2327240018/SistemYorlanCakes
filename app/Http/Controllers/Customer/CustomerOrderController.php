<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CakeBase;
use App\Models\CakeSize;
use App\Models\CakeHeight;
use App\Models\CakeDesign;
use App\Models\ProductionQuota;
use App\Models\Order;
use App\Models\OrderStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CustomerOrderController extends Controller
{
    public function showOrderForm()
    {
        $cakeBases = CakeBase::with(['sizes', 'designs'])->where('is_active', true)->get();
        $cakeHeights = CakeHeight::all();
        $minDate = Carbon::today()->addDays(2)->format('Y-m-d');
        $maxDate = Carbon::today()->addDays(14)->format('Y-m-d');

        return view('customer.order-cake', compact('cakeBases', 'cakeHeights', 'minDate', 'maxDate'));
    }

    public function submitOrder(Request $request)
    {
        $validated = $request->validate([
            'cake_base_id' => 'required|exists:cake_bases,id',
            'cake_size_id' => 'required|exists:cake_sizes,id',
            'cake_height_id' => 'required|exists:cake_heights,id',
            'cake_design_id' => 'nullable|exists:cake_designs,id',
            'reference_image' => 'nullable|image|max:3072',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'pickup_date' => 'required|date|after_or_equal:' . Carbon::today()->addDays(2)->format('Y-m-d'),
            'pickup_time' => 'required',
            'candle_number' => 'nullable|string|max:10',
            'cake_text' => 'nullable|string|max:255',
            'delivery_method' => 'required|in:pickup,delivery',
            'delivery_address' => 'required_if:delivery_method,delivery|nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Cek Kuota tanggal
        $quota = ProductionQuota::where('date', $validated['pickup_date'])->first();
        if ($quota && $quota->isFull()) {
            return back()->with('error', 'Mohon maaf, kuota produksi pada tanggal ' . $validated['pickup_date'] . ' sudah penuh. Silakan pilih tanggal lain.')->withInput();
        }

        $imagePath = null;
        if ($request->hasFile('reference_image')) {
            $imagePath = $request->file('reference_image')->store('reference_images', 'public');
        }

        $orderNumber = 'YC-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => auth()->id(),
            'cake_base_id' => $validated['cake_base_id'],
            'cake_size_id' => $validated['cake_size_id'],
            'cake_height_id' => $validated['cake_height_id'],
            'cake_design_id' => $validated['cake_design_id'] ?? null,
            'reference_image' => $imagePath,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'pickup_date' => $validated['pickup_date'],
            'pickup_time' => $validated['pickup_time'],
            'candle_number' => $validated['candle_number'] ?? null,
            'cake_text' => $validated['cake_text'] ?? null,
            'delivery_method' => $validated['delivery_method'],
            'delivery_address' => $validated['delivery_address'] ?? null,
            'complexity_points' => 1,
            'status' => 'menunggu_harga',
            'notes' => $validated['notes'] ?? null,
            'expires_at' => Carbon::now()->addHours(4),
        ]);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'status' => 'menunggu_harga',
            'changed_by' => auth()->id(),
            'note' => 'Pesanan diajukan oleh pelanggan.',
            'changed_at' => Carbon::now(),
        ]);

        return redirect()->route('customer.orders')->with('success', 'Pesanan ' . $orderNumber . ' berhasil dikirim! Pihak toko sedang meninjau desain untuk menentukan harga final.');
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['cakeBase', 'cakeSize', 'cakeHeight', 'cakeDesign', 'statusLogs'])
            ->orderBy('id', 'desc')
            ->get();

        return view('customer.my-orders', compact('orders'));
    }

    public function acceptPrice(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'menunggu_persetujuan') {
            return back()->with('error', 'Status pesanan tidak valid untuk menyetujui harga.');
        }

        return DB::transaction(function () use ($order) {
            // Lock kuota baris untuk mencegah race-condition
            $quota = ProductionQuota::where('date', $order->pickup_date)->lockForUpdate()->first();
            if (!$quota) {
                $quota = ProductionQuota::create([
                    'date' => $order->pickup_date,
                    'capacity' => Carbon::parse($order->pickup_date)->isWeekend() ? 20 : 15,
                    'used' => 0,
                ]);
            }

            if (($quota->used + $order->complexity_points) > $quota->capacity) {
                return back()->with('error', 'Mohon maaf, slot kuota produksi pada tanggal tersebut baru saja penuh. Silakan hubungi admin atau jadwalkan di tanggal lain.');
            }

            // Tahan kuota produksi
            $quota->increment('used', $order->complexity_points);

            $order->update([
                'status' => 'menunggu_dp',
                'expires_at' => Carbon::now()->addHours(12),
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'menunggu_dp',
                'changed_by' => auth()->id(),
                'note' => 'Pelanggan menyetujui harga final (Rp' . number_format($order->total_price, 0, ',', '.') . '). Kuota produksi ditahan.',
                'changed_at' => Carbon::now(),
            ]);

            return back()->with('success', 'Harga disetujui! Kuota produksi telah diamankan. Silakan lakukan pembayaran DP dan unggah bukti transfer.');
        });
    }

    public function rejectPrice(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'menunggu_persetujuan') {
            return back()->with('error', 'Status pesanan tidak valid.');
        }

        $order->update([
            'status' => 'dibatalkan',
        ]);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'status' => 'dibatalkan',
            'changed_by' => auth()->id(),
            'note' => 'Pelanggan menolak penawaran harga dari toko.',
            'changed_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function uploadDp(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($order->status, ['menunggu_dp', 'menunggu_verifikasi_dp'])) {
            return back()->with('error', 'Status pesanan tidak valid untuk mengunggah bukti DP.');
        }

        $request->validate([
            'dp_proof' => 'required|image|mimes:jpeg,png,jpg|max:3072',
        ]);

        $proofPath = $request->file('dp_proof')->store('dp_proofs', 'public');

        $order->update([
            'dp_proof' => $proofPath,
            'status' => 'menunggu_verifikasi_dp',
            'expires_at' => Carbon::now()->addHours(2), // admin verifikasi dalam 2 jam
        ]);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'status' => 'menunggu_verifikasi_dp',
            'changed_by' => auth()->id(),
            'note' => 'Pelanggan mengunggah bukti transfer DP.',
            'changed_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Bukti DP berhasil dikirim! Admin akan memverifikasi dalam waktu maksimal 2 jam.');
    }
}
