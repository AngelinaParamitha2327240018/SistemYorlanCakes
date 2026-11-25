<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderReference;
use App\Models\OrderStatusLog;
use App\Models\OrderChange;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class OrderService
{
    protected QuotaService $quotaService;

    public function __construct(QuotaService $quotaService)
    {
        $this->quotaService = $quotaService;
    }

    /**
     * Membuat pesanan custom cake baru oleh pelanggan.
     */
    public function createOrder(User $user, array $data, array $referenceFiles = []): Order
    {
        return DB::transaction(function () use ($user, $data, $referenceFiles) {
            // Cek idempotency jika tombol diklik ganda
            $existing = Order::where('idempotency_key', $data['idempotency_key'])->first();
            if ($existing) {
                return $existing;
            }

            // Validasi H-2
            $minLead = (int) Setting::get('min_lead_days', 2);
            $pickupDate = Carbon::parse($data['pickup_date']);
            $earliestDate = Carbon::today()->addDays($minLead);

            if ($pickupDate->lt($earliestDate)) {
                throw new Exception("Pemesanan minimal H-{$minLead}. Tanggal paling awal yang dapat dipilih adalah {$earliestDate->translatedFormat('d F Y')}.");
            }

            // Generate nomor pesanan unik: YC-YYYYMMDD-0001
            $todayPrefix = 'YC-' . Carbon::today()->format('Ymd') . '-';
            $lastOrder = Order::where('order_no', 'like', $todayPrefix . '%')
                ->orderBy('order_no', 'desc')
                ->lockForUpdate()
                ->first();

            $sequence = 1;
            if ($lastOrder) {
                $lastSeq = (int) substr($lastOrder->order_no, -4);
                $sequence = $lastSeq + 1;
            }
            $orderNo = $todayPrefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);

            // Deadline penetapan harga oleh admin (default: 4 jam)
            $deadlineHours = (int) Setting::get('deadline_price_hours', 4);
            $deadline = Carbon::now()->addHours($deadlineHours);

            $order = Order::create([
                'order_no'           => $orderNo,
                'user_id'            => $user->id,
                'cake_base_id'       => $data['cake_base_id'],
                'cake_size_id'       => $data['cake_size_id'],
                'cake_height_id'     => $data['cake_height_id'],
                'design_sample_id'   => $data['design_sample_id'] ?? null,
                'text_on_cake'       => $data['text_on_cake'] ?? null,
                'candle_number'      => $data['candle_number'] ?? null,
                'pickup_date'        => $data['pickup_date'],
                'pickup_time'        => $data['pickup_time'],
                'method'             => $data['method'],
                'delivery_address'   => $data['method'] === 'delivery' ? ($data['delivery_address'] ?? null) : null,
                'customer_note'      => $data['customer_note'] ?? null,
                'status'             => Order::STATUS_WAITING_PRICE,
                'decor_final_stage'  => false,
                'status_deadline_at' => $deadline,
                'idempotency_key'    => $data['idempotency_key'],
            ]);

            // Simpan foto referensi ke private storage (storage/app/private/references)
            foreach ($referenceFiles as $file) {
                $path = $file->store('references', 'local');
                OrderReference::create([
                    'order_id'       => $order->id,
                    'path'           => $path,
                    'thumbnail_path' => null,
                    'caption'        => $file->getClientOriginalName(),
                ]);
            }

            // Catat log
            OrderStatusLog::create([
                'order_id'    => $order->id,
                'from_status' => null,
                'to_status'   => Order::STATUS_WAITING_PRICE,
                'note'        => 'Pesanan baru diajukan oleh pelanggan.',
                'actor_id'    => $user->id,
            ]);

            return $order;
        });
    }

    /**
     * Admin mengubah detail pesanan setelah DP diverifikasi (sebelum decor_final_stage).
     */
    public function updateOrderAfterDp(Order $order, array $newData, User $admin): Order
    {
        if ($order->decor_final_stage) {
            throw new Exception("Pesanan sudah memasuki tahap dekorasi akhir. Perubahan tidak dapat diproses lagi melalui sistem.");
        }

        return DB::transaction(function () use ($order, $newData, $admin) {
            $oldValues = [
                'text_on_cake'     => $order->text_on_cake,
                'candle_number'    => $order->candle_number,
                'pickup_time'      => $order->pickup_time,
                'method'           => $order->method,
                'delivery_address' => $order->delivery_address,
                'customer_note'    => $order->customer_note,
            ];

            $order->update([
                'text_on_cake'     => $newData['text_on_cake'] ?? $order->text_on_cake,
                'candle_number'    => $newData['candle_number'] ?? $order->candle_number,
                'pickup_time'      => $newData['pickup_time'] ?? $order->pickup_time,
                'method'           => $newData['method'] ?? $order->method,
                'delivery_address' => ($newData['method'] ?? $order->method) === 'delivery' ? ($newData['delivery_address'] ?? $order->delivery_address) : null,
                'customer_note'    => $newData['customer_note'] ?? $order->customer_note,
            ]);

            // Catat riwayat order_changes
            OrderChange::create([
                'order_id'       => $order->id,
                'summary'        => $newData['summary'] ?? 'Penyesuaian rincian pesanan oleh admin',
                'old_value_json' => $oldValues,
                'new_value_json' => $newData,
                'changed_by'     => $admin->id,
                'changed_at'     => Carbon::now(),
            ]);

            return $order;
        });
    }
}
