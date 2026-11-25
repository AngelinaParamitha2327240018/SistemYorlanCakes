<?php

namespace App\Services;

use App\Models\Order;
use App\Models\RecapPrint;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RecapService
{
    /**
     * Dapatkan pesanan yang masuk rekapitulasi dapur pada tanggal tertentu
     * (Hanya status in_production atau ready dengan DP terverifikasi).
     */
    public function getDailyRecap(string $date): array
    {
        $orders = Order::with(['cakeBase', 'cakeSize', 'cakeHeight', 'designSample', 'references', 'dpPayment', 'ornaments', 'changes'])
            ->where('pickup_date', $date)
            ->whereIn('status', [Order::STATUS_IN_PRODUCTION, Order::STATUS_READY])
            ->orderBy('pickup_time', 'asc')
            ->get();

        $pickupOrders = $orders->where('method', 'pickup');
        $deliveryOrders = $orders->where('method', 'delivery');

        $latestPrint = RecapPrint::where('recap_date', $date)->orderBy('version', 'desc')->first();

        return [
            'date'            => $date,
            'all_orders'      => $orders,
            'pickup_orders'   => $pickupOrders,
            'delivery_orders' => $deliveryOrders,
            'total_count'     => $orders->count(),
            'latest_print'    => $latestPrint,
            'current_version' => $latestPrint ? ($latestPrint->version + 1) : 1,
        ];
    }

    /**
     * Catat riwayat pencetakan rekap harian (versi bertambah).
     */
    public function recordPrint(string $date, int $orderCount, User $printer): RecapPrint
    {
        $latestPrint = RecapPrint::where('recap_date', $date)->orderBy('version', 'desc')->first();
        $nextVersion = $latestPrint ? ($latestPrint->version + 1) : 1;

        return RecapPrint::create([
            'recap_date'  => $date,
            'printed_by'  => $printer->id,
            'printed_at'  => Carbon::now(),
            'order_count' => $orderCount,
            'version'     => $nextVersion,
        ]);
    }
}
