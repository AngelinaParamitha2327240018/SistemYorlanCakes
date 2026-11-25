<?php

namespace App\Services;

use App\Models\DailyQuota;
use App\Models\QuotaHold;
use App\Models\Order;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class QuotaService
{
    /**
     * Dapatkan status ketersediaan kuota untuk 14 hari ke depan (atau rentang dari setting).
     */
    public function getCalendarStatus(): array
    {
        $minLeadDays = (int) Setting::get('min_lead_days', 2);
        $rangeDays   = (int) Setting::get('quota_range_days', 14);

        $today = Carbon::today();
        $calendar = [];

        for ($i = 0; $i < $rangeDays; $i++) {
            $date = $today->copy()->addDays($i);
            $dateStr = $date->toDateString();

            // Aturan H-2
            $isBelowLead = $i < $minLeadDays;

            $quota = DailyQuota::where('quota_date', $dateStr)->first();
            $capacity = $quota ? $quota->capacity_points : (in_array($date->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY]) ? 30 : 20);

            $usedPoints = (int) QuotaHold::where('quota_date', $dateStr)
                ->whereIn('status', [QuotaHold::STATUS_HELD, QuotaHold::STATUS_PERMANENT])
                ->sum('points');

            $remaining = max(0, $capacity - $usedPoints);
            $isFull = $remaining <= 0;

            $statusLabel = 'Tersedia';
            if ($isBelowLead) {
                $statusLabel = 'Pemesanan minimal H-' . $minLeadDays;
            } elseif ($isFull) {
                $statusLabel = 'Penuh';
            } elseif ($remaining <= 5) {
                $statusLabel = 'Sisa Sedikit';
            }

            $calendar[] = [
                'date'             => $dateStr,
                'day_name'         => $date->translatedFormat('l'),
                'formatted_date'   => $date->translatedFormat('d M Y'),
                'capacity'         => $capacity,
                'used'             => $usedPoints,
                'remaining'        => $remaining,
                'is_below_lead'    => $isBelowLead,
                'is_full'          => $isFull,
                'is_selectable'    => (!$isBelowLead && !$isFull),
                'status_label'     => $statusLabel,
            ];
        }

        return $calendar;
    }

    /**
     * Tahan kuota (Opsi B: saat pelanggan menyetujui harga).
     * Wajib DB::transaction + lockForUpdate() pada DailyQuota.
     */
    public function holdQuota(Order $order, int $points): void
    {
        DB::transaction(function () use ($order, $points) {
            // Kunci baris daily_quotas untuk mencegah race condition (dua pelanggan berebut slot terakhir)
            $quota = DailyQuota::where('quota_date', $order->pickup_date->toDateString())
                ->lockForUpdate()
                ->first();

            if (!$quota) {
                $cap = in_array($order->pickup_date->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY]) ? 30 : 20;
                $quota = DailyQuota::create([
                    'quota_date'      => $order->pickup_date->toDateString(),
                    'capacity_points' => $cap,
                ]);
            }

            // Hitung poin yang sudah terpakai saat ini
            $usedPoints = (int) QuotaHold::where('quota_date', $order->pickup_date->toDateString())
                ->whereIn('status', [QuotaHold::STATUS_HELD, QuotaHold::STATUS_PERMANENT])
                ->where('order_id', '!=', $order->id)
                ->sum('points');

            if (($usedPoints + $points) > $quota->capacity_points) {
                throw new Exception("Maaf, kuota produksi pada tanggal {$order->pickup_date->translatedFormat('d F Y')} sudah penuh saat kamu mencoba menyetujui harga. Silakan pilih tanggal lain.");
            }

            // Tahan kuota (status = held)
            QuotaHold::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'quota_date'  => $order->pickup_date->toDateString(),
                    'points'      => $points,
                    'status'      => QuotaHold::STATUS_HELD,
                    'held_at'     => Carbon::now(),
                    'released_at' => null,
                ]
            );
        });
    }

    /**
     * Ubah status kuota menjadi permanen setelah DP diverifikasi.
     */
    public function makeQuotaPermanent(Order $order): void
    {
        $hold = QuotaHold::where('order_id', $order->id)->first();
        if ($hold) {
            $hold->update([
                'status' => QuotaHold::STATUS_PERMANENT,
            ]);
        }
    }

    /**
     * Lepaskan kuota (saat dibatalkan atau kedaluwarsa setelah ditahan).
     */
    public function releaseQuota(Order $order): void
    {
        $hold = QuotaHold::where('order_id', $order->id)->first();
        if ($hold && in_array($hold->status, [QuotaHold::STATUS_HELD, QuotaHold::STATUS_PERMANENT])) {
            $hold->update([
                'status'      => QuotaHold::STATUS_RELEASED,
                'released_at' => Carbon::now(),
            ]);
        }
    }
}
