<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;

class ReportService
{
    /**
     * Menghasilkan laporan penjualan pesanan custom cake per periode.
     * Hanya menghitung pesanan yang DP-nya terverifikasi (in_production, ready).
     */
    public function getSalesReport(string $startDate, string $endDate): array
    {
        $orders = Order::with(['user', 'cakeBase', 'cakeSize', 'cakeHeight', 'activePriceOffer', 'dpPayment'])
            ->whereBetween('pickup_date', [$startDate, $endDate])
            ->whereIn('status', [Order::STATUS_IN_PRODUCTION, Order::STATUS_READY])
            ->orderBy('pickup_date', 'asc')
            ->get();

        $totalRevenue = 0;
        $totalDp = 0;

        foreach ($orders as $order) {
            $offer = $order->activePriceOffer;
            $totalRevenue += $offer ? (float)$offer->total : 0;
            $dp = $order->dpPayment;
            $totalDp += $dp ? (float)$dp->amount : 0;
        }

        return [
            'start_date'    => $startDate,
            'end_date'      => $endDate,
            'orders'        => $orders,
            'total_orders'  => $orders->count(),
            'total_revenue' => $totalRevenue,
            'total_dp'      => $totalDp,
        ];
    }
}
