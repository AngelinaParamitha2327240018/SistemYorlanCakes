<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductionOrnament;
use App\Services\OrderService;
use App\Services\PriceOfferService;
use App\Services\DpPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class AdminOrderController extends Controller
{
    protected OrderService $orderService;
    protected PriceOfferService $priceOfferService;
    protected DpPaymentService $dpPaymentService;

    public function __construct(
        OrderService $orderService,
        PriceOfferService $priceOfferService,
        DpPaymentService $dpPaymentService
    ) {
        $this->orderService = $orderService;
        $this->priceOfferService = $priceOfferService;
        $this->dpPaymentService = $dpPaymentService;
    }

    /**
     * Dasbor Pesanan Admin (3 kotak ringkasan, filter Semua / Perlu Tindakan).
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'action_required'); // action_required | all

        $query = Order::with(['user', 'cakeBase', 'cakeSize', 'cakeHeight', 'activePriceOffer', 'dpPayment'])
            ->orderBy('created_at', 'desc');

        if ($tab === 'action_required') {
            $query->whereIn('status', [
                Order::STATUS_WAITING_PRICE,
                Order::STATUS_WAITING_DP_VERIFICATION,
                Order::STATUS_IN_PRODUCTION,
            ]);
        }

        $orders = $query->paginate(15);

        // Hitung 3 kotak ringkasan
        $countWaitingPrice = Order::where('status', Order::STATUS_WAITING_PRICE)->count();
        $countWaitingVerify = Order::where('status', Order::STATUS_WAITING_DP_VERIFICATION)->count();
        $countInProduction = Order::where('status', Order::STATUS_IN_PRODUCTION)->count();

        return view('admin.orders.index', compact(
            'orders',
            'tab',
            'countWaitingPrice',
            'countWaitingVerify',
            'countInProduction'
        ));
    }

    /**
     * Detail Pesanan Admin.
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'cakeBase',
            'cakeSize',
            'cakeHeight',
            'designSample',
            'references',
            'priceOffers.sender',
            'agreement',
            'dpPayment.verifier',
            'statusLogs.actor',
            'changes.changer',
            'ornaments',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Admin menetapkan harga (Harga kue + ornamen + poin kerumitan).
     */
    public function setPrice(Request $request, Order $order)
    {
        $request->validate([
            'cake_price'        => ['required', 'numeric', 'min:0'],
            'ornament_cost'     => ['required', 'numeric', 'min:0'],
            'complexity_points' => ['required', 'in:1,2,3'],
        ]);

        try {
            $this->priceOfferService->sendPriceOffer(
                $order,
                (float)$request->cake_price,
                (float)$request->ornament_cost,
                (int)$request->complexity_points,
                Auth::user()
            );

            return back()->with('success', 'Penawaran harga berhasil dikirimkan ke pelanggan.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Admin memverifikasi bukti DP.
     */
    public function verifyDp(Request $request, Order $order)
    {
        try {
            $this->dpPaymentService->verifyDp($order, Auth::user());

            return back()->with('success', 'Bukti DP berhasil diverifikasi! Pesanan resmi masuk jadwal produksi.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Admin menolak bukti DP dengan alasan.
     */
    public function rejectDp(Request $request, Order $order)
    {
        $request->validate([
            'reject_reason' => ['required', 'string', 'max:500'],
        ]);

        try {
            $this->dpPaymentService->rejectDp($order, $request->reject_reason, Auth::user());

            return back()->with('info', 'Bukti DP ditolak. Pelanggan telah diberitahu untuk mengunggah ulang.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Admin menandai tahap dekorasi akhir (decor_final_stage = true).
     */
    public function markDecorFinal(Request $request, Order $order)
    {
        $order->update(['decor_final_stage' => true]);

        return back()->with('success', 'Pesanan ditandai telah masuk tahap dekorasi akhir. Perubahan desain dikunci.');
    }

    /**
     * Admin mengubah detail pesanan setelah DP (sebelum dekorasi akhir).
     */
    public function updateAfterDp(Request $request, Order $order)
    {
        $request->validate([
            'summary'          => ['required', 'string', 'max:255'],
            'text_on_cake'     => ['nullable', 'string', 'max:150'],
            'candle_number'    => ['nullable', 'string', 'max:10'],
            'pickup_time'      => ['required'],
            'method'           => ['required', 'in:pickup,delivery'],
            'delivery_address' => ['required_if:method,delivery', 'nullable', 'string', 'max:500'],
            'customer_note'    => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->orderService->updateOrderAfterDp($order, $request->all(), Auth::user());

            return back()->with('success', 'Rincian pesanan berhasil diubah dan ditandai [DIUBAH].');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Admin menandai pesanan siap diambil / diantar (status ready).
     */
    public function markReady(Request $request, Order $order)
    {
        $order->update([
            'status' => Order::STATUS_READY,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui menjadi SIAP DIAMBIL / DIANTAR.');
    }
}
