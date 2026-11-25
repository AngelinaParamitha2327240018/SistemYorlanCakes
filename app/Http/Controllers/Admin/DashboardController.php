<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PosTransaction;
use App\Models\Product;
use App\Models\ProductionQuota;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $ordersTodayCount = Order::whereDate('created_at', $today)->count();
        $ordersActionNeededCount = Order::whereIn('status', ['menunggu_harga', 'menunggu_verifikasi_dp'])->count();
        $ordersInProductionCount = Order::where('status', 'dalam_produksi')->count();
        $posTodayRevenue = PosTransaction::whereDate('created_at', $today)->sum('total');

        $recentOrders = Order::with(['cakeBase', 'cakeSize', 'user'])
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'min_stock')
            ->limit(5)
            ->get();

        // Data Grafik 7 Hari Terakhir
        $chartLabels = [];
        $chartOrdersData = [];
        $chartRevenueData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $chartLabels[] = $date->translatedFormat('D, d M');
            $chartOrdersData[] = Order::whereDate('created_at', $date)->count();
            $chartRevenueData[] = (float) PosTransaction::whereDate('created_at', $date)->sum('total');
        }

        return view('admin.dashboard', compact(
            'ordersTodayCount',
            'ordersActionNeededCount',
            'ordersInProductionCount',
            'posTodayRevenue',
            'recentOrders',
            'lowStockProducts',
            'chartLabels',
            'chartOrdersData',
            'chartRevenueData'
        ));
    }
}
