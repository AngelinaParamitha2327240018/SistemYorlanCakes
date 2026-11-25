<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PriceOffer;
use App\Models\OrderAgreement;
use App\Models\OrderStatusLog;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class PriceOfferService
{
    protected QuotaService $quotaService;

    public function __construct(QuotaService $quotaService)
    {
        $this->quotaService = $quotaService;
    }

    /**
     * Admin mengirimkan penawaran harga.
     */
    public function sendPriceOffer(Order $order, float $cakePrice, float $ornamentCost, int $complexityPoints, User $admin): PriceOffer
    {
        return DB::transaction(function () use ($order, $cakePrice, $ornamentCost, $complexityPoints, $admin) {
            $total = $cakePrice + $ornamentCost;

            $deadlineHours = (int) Setting::get('deadline_answer_hours', 12);
            $deadline = Carbon::now()->addHours($deadlineHours);

            $offer = PriceOffer::create([
                'order_id'          => $order->id,
                'cake_price'        => $cakePrice,
                'ornament_cost'     => $ornamentCost,
                'total'             => $total,
                'complexity_points' => $complexityPoints,
                'status'            => PriceOffer::STATUS_SENT,
                'sent_by'           => $admin->id,
                'sent_at'           => Carbon::now(),
            ]);

            $order->update([
                'status'             => Order::STATUS_WAITING_PRICE_APPROVAL,
                'status_deadline_at' => $deadline,
            ]);

            OrderStatusLog::create([
                'order_id'    => $order->id,
                'from_status' => Order::STATUS_WAITING_PRICE,
                'to_status'   => Order::STATUS_WAITING_PRICE_APPROVAL,
                'note'        => "Admin menetapkan harga Rp" . number_format($total, 0, ',', '.') . " (Poin: {$complexityPoints}).",
                'actor_id'    => $admin->id,
            ]);

            return $offer;
        });
    }

    /**
     * Pelanggan menyetujui harga (menahan kuota opsi B).
     */
    public function acceptPrice(Order $order, User $customer, ?string $ipAddress = null): void
    {
        DB::transaction(function () use ($order, $customer, $ipAddress) {
            $offer = $order->activePriceOffer;
            if (!$offer || $offer->status !== PriceOffer::STATUS_SENT) {
                throw new Exception("Penawaran harga tidak valid atau sudah dijawab.");
            }

            // 1. Tahan kuota dalam transaksi lockForUpdate
            $this->quotaService->holdQuota($order, $offer->complexity_points);

            // 2. Tandai penawaran disetujui
            $offer->update([
                'status'      => PriceOffer::STATUS_APPROVED,
                'answered_at' => Carbon::now(),
            ]);

            // 3. Catat kesepakatan order_agreements
            OrderAgreement::create([
                'order_id'       => $order->id,
                'price_offer_id' => $offer->id,
                'snapshot_json'  => [
                    'kue'            => $order->cakeBase->name ?? '',
                    'ukuran'         => $order->cakeSize->name ?? '',
                    'tinggi'         => $order->cakeHeight->name ?? '',
                    'harga_kue'      => $offer->cake_price,
                    'biaya_ornamen'  => $offer->ornament_cost,
                    'total'          => $offer->total,
                    'poin'           => $offer->complexity_points,
                    'tulisan_kue'    => $order->text_on_cake,
                    'tanggal_ambil'  => $order->pickup_date->toDateString(),
                    'disclaimer'     => 'Persetujuanmu dicatat sebagai kesepakatan. Desain di kue bisa sedikit berbeda dari gambar referensi.',
                ],
                'agreed_at'      => Carbon::now(),
                'ip_address'     => $ipAddress,
            ]);

            // 4. Update status order ke waiting_dp
            $deadlineHours = (int) Setting::get('deadline_dp_hours', 12);
            $order->update([
                'status'             => Order::STATUS_WAITING_DP,
                'status_deadline_at' => Carbon::now()->addHours($deadlineHours),
            ]);

            OrderStatusLog::create([
                'order_id'    => $order->id,
                'from_status' => Order::STATUS_WAITING_PRICE_APPROVAL,
                'to_status'   => Order::STATUS_WAITING_DP,
                'note'        => 'Pelanggan menyetujui penawaran harga. Kuota berhasil ditahan.',
                'actor_id'    => $customer->id,
            ]);
        });
    }

    /**
     * Pelanggan menolak harga (status cancelled, kuota belum ditahan sehingga tidak berubah).
     */
    public function rejectPrice(Order $order, User $customer): void
    {
        DB::transaction(function () use ($order, $customer) {
            $offer = $order->activePriceOffer;
            if ($offer && $offer->status === PriceOffer::STATUS_SENT) {
                $offer->update([
                    'status'      => PriceOffer::STATUS_REJECTED,
                    'answered_at' => Carbon::now(),
                ]);
            }

            $order->update([
                'status'             => Order::STATUS_CANCELLED,
                'status_deadline_at' => null,
            ]);

            OrderStatusLog::create([
                'order_id'    => $order->id,
                'from_status' => Order::STATUS_WAITING_PRICE_APPROVAL,
                'to_status'   => Order::STATUS_CANCELLED,
                'note'        => 'Pelanggan menolak harga. Pesanan dibatalkan tanpa penahanan kuota.',
                'actor_id'    => $customer->id,
            ]);
        });
    }
}
