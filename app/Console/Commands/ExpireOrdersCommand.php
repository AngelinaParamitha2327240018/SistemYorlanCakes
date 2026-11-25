<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Services\QuotaService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExpireOrdersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membatalkan pesanan yang melewati batas waktu secara otomatis dan mengembalikan kuota yang sudah ditahan (actor: Sistem)';

    protected QuotaService $quotaService;

    public function __construct(QuotaService $quotaService)
    {
        parent::__construct();
        $this->quotaService = $quotaService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        // Cari pesanan yang statusnya masih menunggu dan melewati status_deadline_at
        // Status 1 sampai 3: waiting_price, waiting_price_approval, waiting_dp
        // Catatan: pelanggan yang sudah mengunggah bukti DP (waiting_dp_verification) sebelum batas tidak dianggap kedaluwarsa
        $expiredOrders = Order::whereIn('status', [
            Order::STATUS_WAITING_PRICE,
            Order::STATUS_WAITING_PRICE_APPROVAL,
            Order::STATUS_WAITING_DP,
        ])
        ->whereNotNull('status_deadline_at')
        ->where('status_deadline_at', '<', $now)
        ->get();

        if ($expiredOrders->isEmpty()) {
            $this->info("Tidak ada pesanan yang kedaluwarsa pada pemeriksaan saat ini ({$now->format('d/m/Y H:i:s')}).");
            return Command::SUCCESS;
        }

        $count = 0;
        foreach ($expiredOrders as $order) {
            DB::transaction(function () use ($order, $now, &$count) {
                $oldStatus = $order->status;

                // 1. Ubah status order menjadi expired
                $order->update([
                    'status' => Order::STATUS_EXPIRED,
                ]);

                // 2. Lepaskan kuota bila pesanan sempat menahan kuota (status waiting_dp)
                if ($oldStatus === Order::STATUS_WAITING_DP) {
                    $this->quotaService->releaseQuota($order);
                }

                // 3. Catat ke log status dengan actor Sistem (null)
                OrderStatusLog::create([
                    'order_id'    => $order->id,
                    'from_status' => $oldStatus,
                    'to_status'   => Order::STATUS_EXPIRED,
                    'note'        => "Pesanan dibatalkan otomatis oleh sistem karena melewati batas waktu pada status {$oldStatus}.",
                    'actor_id'    => null, // Sistem
                    'created_at'  => $now,
                ]);

                $count++;
                $this->line("Pesanan #{$order->order_no} (Status sebelumnya: {$oldStatus}) telah diubah menjadi kedaluwarsa.");
            });
        }

        $this->info("Selesai. Sebanyak {$count} pesanan telah berhasil diperbarui statusnya menjadi kedaluwarsa.");
        return Command::SUCCESS;
    }
}
