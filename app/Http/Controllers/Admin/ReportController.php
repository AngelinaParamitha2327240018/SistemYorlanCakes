<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PosTransaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->query('end_date', Carbon::today()->format('Y-m-d'));

        // Laporan Custom Cake
        $cakeOrders = Order::with(['cakeBase', 'cakeSize', 'user'])
            ->whereBetween('pickup_date', [$startDate, $endDate])
            ->whereIn('status', ['dalam_produksi', 'siap_diambil'])
            ->orderBy('pickup_date', 'desc')
            ->get();

        $totalCakeSales = $cakeOrders->sum('total_price');
        $totalCakeOrders = $cakeOrders->count();

        // Laporan POS
        $posTransactions = PosTransaction::with(['cashier', 'items'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPosSales = $posTransactions->sum('total');
        $totalPosTrans = $posTransactions->count();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'cakeOrders',
            'totalCakeSales',
            'totalCakeOrders',
            'posTransactions',
            'totalPosSales',
            'totalPosTrans'
        ));
    }

    public function downloadCustomCakePdf(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->query('end_date', Carbon::today()->format('Y-m-d'));

        $orders = Order::with(['cakeBase', 'cakeSize', 'user'])
            ->whereBetween('pickup_date', [$startDate, $endDate])
            ->whereIn('status', ['dalam_produksi', 'siap_diambil'])
            ->orderBy('pickup_date', 'desc')
            ->get();

        $totalSales = $orders->sum('total_price');
        $totalCount = $orders->count();

        $pdf = Pdf::loadView('pdf.sales-report', compact('startDate', 'endDate', 'orders', 'totalSales', 'totalCount'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-custom-cake-' . $startDate . '-sd-' . $endDate . '.pdf');
    }
}
