<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\CakeBase;
use App\Models\CakeSize;
use App\Models\CakeHeight;
use App\Models\BasePrice;
use App\Models\DesignSample;
use App\Models\Order;
use App\Models\Setting;
use App\Services\OrderService;
use App\Services\PriceOfferService;
use App\Services\DpPaymentService;
use App\Services\QuotaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class OrderWizardController extends Controller
{
    protected OrderService $orderService;
    protected PriceOfferService $priceOfferService;
    protected DpPaymentService $dpPaymentService;
    protected QuotaService $quotaService;

    public function __construct(
        OrderService $orderService,
        PriceOfferService $priceOfferService,
        DpPaymentService $dpPaymentService,
        QuotaService $quotaService
    ) {
        $this->orderService = $orderService;
        $this->priceOfferService = $priceOfferService;
        $this->dpPaymentService = $dpPaymentService;
        $this->quotaService = $quotaService;
    }

    /**
     * Tampilkan formulir pemesanan satu halaman (wizard dengan ringkasan tetap).
     */
    public function create()
    {
        $cakeBases = CakeBase::where('is_active', true)->get();
        $cakeSizes = CakeSize::where('is_active', true)->get();
        $cakeHeights = CakeHeight::all();
        $designSamples = DesignSample::where('is_active', true)->get();
        $basePrices = BasePrice::all();
        $calendarQuota = $this->quotaService->getCalendarStatus();
        $minLeadDays = Setting::get('min_lead_days', 2);

        return view('customer.orders.create', compact(
            'cakeBases',
            'cakeSizes',
            'cakeHeights',
            'designSamples',
            'basePrices',
            'calendarQuota',
            'minLeadDays'
        ));
    }

    /**
     * Submit formulir pesanan custom cake baru.
     */
    public function store(StoreOrderRequest $request)
    {
        try {
            $user = Auth::user();
            $data = $request->validated();
            $files = $request->file('references', []);

            $order = $this->orderService->createOrder($user, $data, $files);

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Pesananmu berhasil dikirim! Tim kami sedang meninjau desainmu untuk menetapkan harga final.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Halaman "Pesanan Saya" (daftar riwayat pesanan).
     */
    public function index()
    {
        $orders = Order::with(['cakeBase', 'cakeSize', 'cakeHeight', 'activePriceOffer', 'dpPayment'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    /**
     * Halaman detail pesanan milik pelanggan.
     */
    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load([
            'cakeBase',
            'cakeSize',
            'cakeHeight',
            'designSample',
            'references',
            'activePriceOffer',
            'agreement',
            'dpPayment',
            'statusLogs.actor',
        ]);

        $settings = [
            'bank_name'           => Setting::get('bank_name', 'BCA'),
            'bank_account_no'     => Setting::get('bank_account_no', '8830123456'),
            'bank_account_holder' => Setting::get('bank_account_holder', 'Yorlan Cakes Bakery'),
            'dp_amount'           => Setting::get('dp_amount', 100000),
            'telepon_toko'        => Setting::get('telepon_toko', '0812-7890-1234'),
        ];

        return view('customer.orders.show', compact('order', 'settings'));
    }

    /**
     * Pelanggan menyetujui harga.
     */
    public function acceptPrice(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        try {
            $this->priceOfferService->acceptPrice($order, Auth::user(), $request->ip());

            return back()->with('success', 'Kamu telah menyetujui kesepakatan harga! Silakan lakukan transfer DP.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Pelanggan menolak harga.
     */
    public function rejectPrice(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        try {
            $this->priceOfferService->rejectPrice($order, Auth::user());

            return back()->with('info', 'Penawaran harga telah ditolak. Pesanan dibatalkan dan kamu dapat membuat pesanan baru kapan saja.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Pelanggan mengunggah bukti pembayaran DP.
     */
    public function uploadDp(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        $request->validate([
            'dp_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'], // Max 5MB
        ], [
            'dp_proof.required' => 'Silakan pilih berkas bukti transfer DP kamu.',
            'dp_proof.mimes'    => 'Format berkas harus JPG, PNG, WEBP, atau PDF.',
            'dp_proof.max'      => 'Ukuran berkas bukti transfer maksimal 5 MB.',
        ]);

        try {
            $this->dpPaymentService->uploadDpProof($order, $request->file('dp_proof'), Auth::user());

            return back()->with('success', 'Bukti DP sudah terkirim! Tim kami akan memverifikasinya.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
