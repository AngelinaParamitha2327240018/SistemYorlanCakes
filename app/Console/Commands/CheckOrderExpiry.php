<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\ProductionQuota;
use Carbon\Carbon;

class CheckOrderExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Periksa dan ubah status pesanan custom cake yang telah melewati batas waktu menjadi kedaluwarsa, serta kembalikan kuota produksi jika diperlukan';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        // Cari pesanan yang statusnya masih aktif dalam proses pra-produksi namun melewati expires_at
        $expiredOrders = Order::whereIn('status', [
            Order::STATUS_MENUNGGU_HARGA,
            Order::STATUS_MENUNGGU_PERSETUJUAN,
            Order::STATUS_MENUNGGU_DP,
            Order::STATUS_MENUNGGU_VERIFIKASI_DP,
        ])
        ->whereNotNull('expires_at')
        ->where('expires_at', '<', $now)
        ->get();

        if ($expiredOrders->isEmpty()) {
            $this->info("Tidak ada pesanan yang kedaluwarsa saat ini ({$now->format('d/m/Y H:i:s')}).");
            return Command::SUCCESS;
        }

        $count = 0;
        foreach ($expiredOrders as $order) {
            $oldStatus = $order->status;
            $order->status = Order::STATUS_KEDALUWARSA;
            $order->save();

            // Jika status sebelumnya adalah menunggu_dp atau menunggu_verifikasi_dp, kembalikan kuota yang sempat ditahan
            if (in_array($oldStatus, [Order::STATUS_MENUNGGU_DP, Order::STATUS_MENUNGGU_VERIFIKASI_DP])) {
                $quota = ProductionQuota::where('date', $order->pickup_date)->first();
                if ($quota) {
                    $quota->decrement('used', min($order->complexity_points, $quota->used));
                }
            }

            // Catat ke log status
            OrderStatusLog::create([
                'order_id'   => $order->id,
                'status'     => Order::STATUS_KEDALUWARSA,
                'changed_by' => null, // Sistem cron
                'note'       => "Pesanan kedaluwarsa otomatis karena melewati batas waktu pada status {$oldStatus}",
                'changed_at' => $now,
            ]);

            $count++;
            $this->line("Pesanan #{$order->order_number} (status sebelumnya: {$oldStatus}) telah diubah menjadi kedaluwarsa.");
        }

        $this->info("Selesai. Sebanyak {$count} pesanan telah berhasil diperbarui statusnya menjadi kedaluwarsa.");
        return Command::SUCCESS;
    }
}
