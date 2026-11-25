<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductionRecap;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductionRecapController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->query('date', Carbon::today()->addDays(2)->format('Y-m-d'));

        $ordersPickup = Order::with(['cakeBase', 'cakeSize', 'cakeHeight', 'cakeDesign', 'productionRecap'])
            ->whereDate('pickup_date', $selectedDate)
            ->whereIn('status', ['dalam_produksi', 'siap_diambil'])
            ->where('delivery_method', 'pickup')
            ->orderBy('pickup_time', 'asc')
            ->get();

        $ordersDelivery = Order::with(['cakeBase', 'cakeSize', 'cakeHeight', 'cakeDesign', 'productionRecap'])
            ->whereDate('pickup_date', $selectedDate)
            ->whereIn('status', ['dalam_produksi', 'siap_diambil'])
            ->where('delivery_method', 'delivery')
            ->orderBy('pickup_time', 'asc')
            ->get();

        return view('admin.recap.index', compact('selectedDate', 'ordersPickup', 'ordersDelivery'));
    }

    public function updateOrnaments(Request $request, Order $order)
    {
        $validated = $request->validate([
            'ornaments_needed' => 'nullable|string',
        ]);

        ProductionRecap::updateOrCreate(
            ['order_id' => $order->id],
            ['ornaments_needed' => $validated['ornaments_needed']]
        );

        return back()->with('success', 'Catatan persiapan ornamen untuk pesanan ' . $order->order_number . ' berhasil disimpan.');
    }

    public function downloadPdf($date)
    {
        $ordersPickup = Order::with(['cakeBase', 'cakeSize', 'cakeHeight', 'cakeDesign', 'productionRecap'])
            ->whereDate('pickup_date', $date)
            ->whereIn('status', ['dalam_produksi', 'siap_diambil'])
            ->where('delivery_method', 'pickup')
            ->orderBy('pickup_time', 'asc')
            ->get();

        $ordersDelivery = Order::with(['cakeBase', 'cakeSize', 'cakeHeight', 'cakeDesign', 'productionRecap'])
            ->whereDate('pickup_date', $date)
            ->whereIn('status', ['dalam_produksi', 'siap_diambil'])
            ->where('delivery_method', 'delivery')
            ->orderBy('pickup_time', 'asc')
            ->get();

        // Update timestamp printed_at
        foreach ($ordersPickup->concat($ordersDelivery) as $ord) {
            if ($ord->productionRecap) {
                $ord->productionRecap->update(['printed_at' => Carbon::now()]);
            }
        }

        $pdf = Pdf::loadView('pdf.daily-recap', compact('date', 'ordersPickup', 'ordersDelivery'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('rekap-produksi-' . $date . '.pdf');
    }
}
