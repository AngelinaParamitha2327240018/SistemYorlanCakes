<?php

namespace App\Services;

use App\Models\Order;
use App\Models\DpPayment;
use App\Models\OrderStatusLog;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class DpPaymentService
{
    protected QuotaService $quotaService;

    public function __construct(QuotaService $quotaService)
    {
        $this->quotaService = $quotaService;
    }

    /**
     * Pelanggan mengunggah bukti DP.
     */
    public function uploadDpProof(Order $order, $proofFile, User $customer): DpPayment
    {
        return DB::transaction(function () use ($order, $proofFile, $customer) {
            $dpAmount = (float) Setting::get('dp_amount', 100000);
            $path = $proofFile->store('proofs', 'local');

            $payment = DpPayment::create([
                'order_id'    => $order->id,
                'amount'      => $dpAmount,
                'proof_path'  => $path,
                'status'      => DpPayment::STATUS_PENDING,
                'uploaded_at' => Carbon::now(),
            ]);

            $deadlineHours = (int) Setting::get('deadline_verify_hours', 2);
            $order->update([
                'status'             => Order::STATUS_WAITING_DP_VERIFICATION,
                'status_deadline_at' => Carbon::now()->addHours($deadlineHours),
            ]);

            OrderStatusLog::create([
                'order_id'    => $order->id,
                'from_status' => Order::STATUS_WAITING_DP,
                'to_status'   => Order::STATUS_WAITING_DP_VERIFICATION,
                'note'        => "Pelanggan mengunggah bukti transfer DP Rp" . number_format($dpAmount, 0, ',', '.') . ".",
                'actor_id'    => $customer->id,
            ]);

            return $payment;
        });
    }

    /**
     * Admin memverifikasi bukti DP -> Masuk ke rekap produksi (in_production).
     */
    public function verifyDp(Order $order, User $admin): void
    {
        DB::transaction(function () use ($order, $admin) {
            $payment = $order->dpPayment;
            if (!$payment) {
                throw new Exception("Bukti pembayaran DP tidak ditemukan.");
            }

            $payment->update([
                'status'      => DpPayment::STATUS_VERIFIED,
                'verified_by' => $admin->id,
                'verified_at' => Carbon::now(),
            ]);

            // Jadikan kuota permanen
            $this->quotaService->makeQuotaPermanent($order);

            $order->update([
                'status'             => Order::STATUS_IN_PRODUCTION,
                'status_deadline_at' => null, // Selesai sampai tanggal ambil
            ]);

            OrderStatusLog::create([
                'order_id'    => $order->id,
                'from_status' => Order::STATUS_WAITING_DP_VERIFICATION,
                'to_status'   => Order::STATUS_IN_PRODUCTION,
                'note'        => 'Admin memverifikasi bukti DP. Pesanan resmi dijadwalkan ke dapur.',
                'actor_id'    => $admin->id,
            ]);
        });
    }

    /**
     * Admin menolak bukti DP dengan alasan.
     */
    public function rejectDp(Order $order, string $reason, User $admin): void
    {
        DB::transaction(function () use ($order, $reason, $admin) {
            $payment = $order->dpPayment;
            if ($payment) {
                $payment->update([
                    'status'        => DpPayment::STATUS_REJECTED,
                    'reject_reason' => $reason,
                    'verified_by'   => $admin->id,
                    'verified_at'   => Carbon::now(),
                ]);
            }

            // Kembalikan ke waiting_dp dengan sisa waktu pembayaran ulang
            $deadlineHours = (int) Setting::get('deadline_dp_hours', 12);
            $order->update([
                'status'             => Order::STATUS_WAITING_DP,
                'status_deadline_at' => Carbon::now()->addHours($deadlineHours),
            ]);

            OrderStatusLog::create([
                'order_id'    => $order->id,
                'from_status' => Order::STATUS_WAITING_DP_VERIFICATION,
                'to_status'   => Order::STATUS_WAITING_DP,
                'note'        => "Admin menolak bukti DP. Alasan: {$reason}",
                'actor_id'    => $admin->id,
            ]);
        });
    }
}
