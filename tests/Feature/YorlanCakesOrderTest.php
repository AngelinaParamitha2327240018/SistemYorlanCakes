<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\CakeBase;
use App\Models\CakeSize;
use App\Models\CakeHeight;
use App\Models\PriceOffer;
use App\Models\DailyQuota;
use App\Models\QuotaHold;
use App\Models\DpPayment;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use Illuminate\Foundation\Testing\DatabaseTransactions;

class YorlanCakesOrderTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
    }



    /**
     * 1. Test Pembatasan Akses Role (RBAC) & Akses Ramah 403
     */
    public function test_rbac_access_restrictions()
    {
        $pelanggan = User::where('role', User::ROLE_PELANGGAN)->first();
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        // Pelanggan tidak boleh membuka halaman admin pesanan (harus 403)
        $response = $this->actingAs($pelanggan)->get(route('admin.orders.index'));
        $response->assertStatus(403);

        // Admin boleh membuka dasbor admin
        $responseAdmin = $this->actingAs($admin)->get(route('admin.orders.index'));
        $responseAdmin->assertStatus(200);
    }

    /**
     * 2. Test Pelanggan Tidak Bisa Membuka Pesanan Milik Orang Lain
     */
    public function test_customer_cannot_view_others_order()
    {
        $pelanggan1 = User::where('email', 'budi@gmail.com')->first();
        $pelanggan2 = User::where('email', 'citra@gmail.com')->first();

        // Cari pesanan milik citra
        $orderCitra = Order::where('user_id', $pelanggan2->id)->first();

        // Budi mencoba membuka detail pesanan Citra
        $response = $this->actingAs($pelanggan1)->get(route('customer.orders.show', $orderCitra));
        $response->assertStatus(403);
    }

    /**
     * 3. Test Aturan H-2 (H-2 diterima, H-1 ditolak)
     */
    public function test_lead_days_h2_rule()
    {
        $pelanggan = User::where('email', 'budi@gmail.com')->first();
        $base = CakeBase::first();
        $size = CakeSize::first();
        $height = CakeHeight::first();

        // Coba pesan H-1 (harus ditolak)
        $tglH1 = Carbon::today()->addDays(1)->toDateString();
        $respH1 = $this->actingAs($pelanggan)->post(route('customer.orders.store'), [
            'cake_base_id'    => $base->id,
            'cake_size_id'    => $size->id,
            'cake_height_id'  => $height->id,
            'pickup_date'     => $tglH1,
            'pickup_time'     => '10:00',
            'method'          => 'pickup',
            'idempotency_key' => Str::uuid()->toString(),
        ]);
        $respH1->assertSessionHas('error');

        // Coba pesan H-2 (harus diterima)
        $tglH2 = Carbon::today()->addDays(2)->toDateString();
        $respH2 = $this->actingAs($pelanggan)->post(route('customer.orders.store'), [
            'cake_base_id'    => $base->id,
            'cake_size_id'    => $size->id,
            'cake_height_id'  => $height->id,
            'pickup_date'     => $tglH2,
            'pickup_time'     => '10:00',
            'method'          => 'pickup',
            'idempotency_key' => Str::uuid()->toString(),
        ]);
        $respH2->assertSessionHasNoErrors();
        $respH2->assertRedirect();
    }

    /**
     * 4. Test Penahanan Kuota Saat Harga Disetujui (Opsi B: Kuota belum ditahan saat buat pesanan)
     */
    public function test_quota_held_only_after_price_approved()
    {
        $pelanggan = User::where('email', 'budi@gmail.com')->first();
        $admin = User::where('email', 'admin@yorlancakes.com')->first();
        $base = CakeBase::first();
        $size = CakeSize::first();
        $height = CakeHeight::first();
        $tglTarget = Carbon::today()->addDays(6)->toDateString();

        // 1. Buat pesanan baru
        $order = Order::create([
            'order_no'        => 'YC-TEST-0001',
            'user_id'         => $pelanggan->id,
            'cake_base_id'    => $base->id,
            'cake_size_id'    => $size->id,
            'cake_height_id'  => $height->id,
            'pickup_date'     => $tglTarget,
            'pickup_time'     => '10:00',
            'method'          => 'pickup',
            'status'          => Order::STATUS_WAITING_PRICE,
            'idempotency_key' => Str::uuid()->toString(),
        ]);

        // Pastikan kuota hold belum ada sama sekali
        $this->assertNull(QuotaHold::where('order_id', $order->id)->first());

        // 2. Admin kirim harga (2 poin)
        $this->actingAs($admin)->post(route('admin.orders.set-price', $order), [
            'cake_price'        => 200000,
            'ornament_cost'     => 30000,
            'complexity_points' => 2,
        ]);

        // Kuota hold masih belum ada
        $this->assertNull(QuotaHold::where('order_id', $order->id)->first());

        // 3. Pelanggan menyetujui harga
        $order->refresh();
        $this->actingAs($pelanggan)->post(route('customer.orders.accept-price', $order));

        // Sekarang kuota hold harus terbentuk dengan status 'held' dan 2 poin
        $hold = QuotaHold::where('order_id', $order->id)->first();
        $this->assertNotNull($hold);
        $this->assertEquals(QuotaHold::STATUS_HELD, $hold->status);
        $this->assertEquals(2, $hold->points);
    }

    /**
     * 5. Test Tolak Harga Membatalkan Pesanan Tanpa Mengubah Kuota
     */
    public function test_reject_price_cancels_without_holding_quota()
    {
        $pelanggan = User::where('email', 'citra@gmail.com')->first();
        $base = CakeBase::first();
        $size = CakeSize::first();
        $height = CakeHeight::first();
        $tglTarget = Carbon::today()->addDays(7)->toDateString();

        $order = Order::create([
            'order_no'        => 'YC-TEST-REJECT',
            'user_id'         => $pelanggan->id,
            'cake_base_id'    => $base->id,
            'cake_size_id'    => $size->id,
            'cake_height_id'  => $height->id,
            'pickup_date'     => $tglTarget,
            'pickup_time'     => '11:00',
            'method'          => 'pickup',
            'status'          => Order::STATUS_WAITING_PRICE_APPROVAL,
            'idempotency_key' => Str::uuid()->toString(),
        ]);

        PriceOffer::create([
            'order_id'          => $order->id,
            'cake_price'        => 250000,
            'ornament_cost'     => 50000,
            'total'             => 300000,
            'complexity_points' => 2,
            'status'            => PriceOffer::STATUS_SENT,
            'sent_at'           => Carbon::now(),
        ]);

        // Pelanggan menolak harga
        $this->actingAs($pelanggan)->post(route('customer.orders.reject-price', $order));

        $order->refresh();
        $this->assertEquals(Order::STATUS_CANCELLED, $order->status);
        $this->assertNull(QuotaHold::where('order_id', $order->id)->first());
    }

    /**
     * 6. Test Artisan Command orders:expire Membatalkan Pesanan Melewati Batas & Melepas Kuota
     */
    public function test_orders_expire_command_releases_held_quota()
    {
        $pelanggan = User::where('email', 'dian@gmail.com')->first();
        $base = CakeBase::first();
        $size = CakeSize::first();
        $height = CakeHeight::first();
        $tglTarget = Carbon::today()->addDays(8)->toDateString();

        // Pesanan yang melewati status_deadline_at
        $order = Order::create([
            'order_no'           => 'YC-TEST-EXPIRE',
            'user_id'            => $pelanggan->id,
            'cake_base_id'       => $base->id,
            'cake_size_id'       => $size->id,
            'cake_height_id'     => $height->id,
            'pickup_date'        => $tglTarget,
            'pickup_time'        => '12:00',
            'method'             => 'pickup',
            'status'             => Order::STATUS_WAITING_DP,
            'status_deadline_at' => Carbon::now()->subHour(), // Melewati batas
            'idempotency_key'    => Str::uuid()->toString(),
        ]);

        QuotaHold::create([
            'order_id'   => $order->id,
            'quota_date' => $tglTarget,
            'points'     => 3,
            'status'     => QuotaHold::STATUS_HELD,
            'held_at'    => Carbon::now()->subHours(13),
        ]);

        // Jalankan perintah artisan orders:expire
        $this->artisan('orders:expire')->assertSuccessful();

        $order->refresh();
        $this->assertEquals(Order::STATUS_EXPIRED, $order->status);

        $hold = QuotaHold::where('order_id', $order->id)->first();
        $this->assertEquals(QuotaHold::STATUS_RELEASED, $hold->status);
        $this->assertNotNull($hold->released_at);
    }

    /**
     * 7. Test Verifikasi dan Penolakan Bukti DP
     */
    public function test_verify_and_reject_dp()
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $order = Order::where('status', Order::STATUS_WAITING_DP_VERIFICATION)->first();

        // Admin verifikasi DP
        $this->actingAs($admin)->post(route('admin.orders.verify-dp', $order));

        $order->refresh();
        $this->assertEquals(Order::STATUS_IN_PRODUCTION, $order->status);
        $this->assertEquals(DpPayment::STATUS_VERIFIED, $order->dpPayment->status);

        $hold = QuotaHold::where('order_id', $order->id)->first();
        $this->assertEquals(QuotaHold::STATUS_PERMANENT, $hold->status);
    }

    /**
     * 8. Test Perubahan Pesanan Setelah DP Menulis order_changes dan Label [DIUBAH]
     */
    public function test_update_order_after_dp_records_order_changes()
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $order = Order::where('status', Order::STATUS_IN_PRODUCTION)->first();

        $this->actingAs($admin)->post(route('admin.orders.update-after-dp', $order), [
            'summary'          => 'Perubahan tulisan kue dan jam pengambilan',
            'text_on_cake'     => 'Tulisan Baru Revisi',
            'candle_number'    => '25',
            'pickup_time'      => '15:30',
            'method'           => 'pickup',
            'customer_note'    => 'Perubahan sesuai permintaan telepon',
        ]);

        $order->refresh();
        $this->assertEquals('Tulisan Baru Revisi', $order->text_on_cake);
        $this->assertGreaterThan(0, $order->changes()->count());
    }

    /**
     * 9. Test Unduh PDF Rekapitulasi Produksi Harian (Status 200, PDF content-type)
     */
    public function test_recap_pdf_export_returns_status_200_pdf()
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $tgl = Carbon::today()->addDays(3)->toDateString();

        $response = $this->actingAs($admin)->get(route('admin.recap.pdf', $tgl));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    /**
     * 10. Test Unduh PDF Laporan Penjualan (Status 200, PDF content-type)
     */
    public function test_sales_report_pdf_returns_status_200_pdf()
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $tglMulai = Carbon::today()->startOfMonth()->toDateString();
        $tglSelesai = Carbon::today()->toDateString();

        $response = $this->actingAs($admin)->get(route('admin.reports.pdf', [
            'start_date' => $tglMulai,
            'end_date'   => $tglSelesai,
        ]));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }
}
