<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\CustomerProfile;
use App\Models\CakeBase;
use App\Models\CakeSize;
use App\Models\CakeHeight;
use App\Models\BasePrice;
use App\Models\DesignSample;
use App\Models\DailyQuota;
use App\Models\QuotaHold;
use App\Models\Setting;
use App\Models\Order;
use App\Models\OrderReference;
use App\Models\PriceOffer;
use App\Models\OrderAgreement;
use App\Models\DpPayment;
use App\Models\OrderStatusLog;
use App\Models\OrderChange;
use App\Models\ProductionOrnament;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. SETTINGS
        $settings = [
            'nama_toko'            => 'Yorlan Cakes Palembang',
            'alamat_toko'          => 'Jl. Mayor Ruslan No. 45, Duku, Ilir Timur II, Palembang, Sumatera Selatan',
            'telepon_toko'         => '0812-7890-1234',
            'min_lead_days'        => '2',
            'quota_range_days'     => '14',
            'dp_amount'            => '100000',
            'bank_name'            => 'Bank Central Asia (BCA)',
            'bank_account_no'      => '8830123456',
            'bank_account_holder'  => 'Yorlan Cakes Bakery',
            'deadline_price_hours' => '4',   // Nilai awal, sesuaikan dengan kebijakan toko
            'deadline_answer_hours'=> '12',  // Nilai awal, sesuaikan dengan kebijakan toko
            'deadline_dp_hours'    => '12',  // Nilai awal, sesuaikan dengan kebijakan toko
            'deadline_verify_hours'=> '2',   // Nilai awal, sesuaikan dengan kebijakan toko
        ];

        foreach ($settings as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }

        // 2. USERS (1 Pemilik, 1 Admin, 3 Pelanggan, pass: password)
        $pemilik = User::updateOrCreate(['email' => 'pemilik@yorlancakes.com'], [
            'name'      => 'Ibu Hj. Yorlan (Pemilik)',
            'whatsapp'  => '081271110001',
            'password'  => Hash::make('password'),
            'role'      => User::ROLE_PEMILIK,
            'is_active' => true,
        ]);

        $admin = User::updateOrCreate(['email' => 'admin@yorlancakes.com'], [
            'name'      => 'Rian Admin',
            'whatsapp'  => '081271110002',
            'password'  => Hash::make('password'),
            'role'      => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $pelanggan1 = User::updateOrCreate(['email' => 'budi@gmail.com'], [
            'name'      => 'Budi Santoso',
            'whatsapp'  => '081377889901',
            'password'  => Hash::make('password'),
            'role'      => User::ROLE_PELANGGAN,
            'is_active' => true,
        ]);
        CustomerProfile::updateOrCreate(['user_id' => $pelanggan1->id], [
            'default_address' => 'Jl. Demang Lebar Daun No. 12, Palembang',
        ]);

        $pelanggan2 = User::updateOrCreate(['email' => 'citra@gmail.com'], [
            'name'      => 'Citra Lestari',
            'whatsapp'  => '081377889902',
            'password'  => Hash::make('password'),
            'role'      => User::ROLE_PELANGGAN,
            'is_active' => true,
        ]);
        CustomerProfile::updateOrCreate(['user_id' => $pelanggan2->id], [
            'default_address' => 'Komplek Pakri Blok B3, Palembang',
        ]);

        $pelanggan3 = User::updateOrCreate(['email' => 'dian@gmail.com'], [
            'name'      => 'Dian Pratama',
            'whatsapp'  => '081377889903',
            'password'  => Hash::make('password'),
            'role'      => User::ROLE_PELANGGAN,
            'is_active' => true,
        ]);
        CustomerProfile::updateOrCreate(['user_id' => $pelanggan3->id], [
            'default_address' => 'Jl. R. Sukamto No. 88, Palembang',
        ]);

        // 3. CAKE BASES (3 Kue Dasar)
        $baseLapis = CakeBase::updateOrCreate(['name' => 'Lapis Surabaya'], [
            'description' => 'Kue lapis legit khas dengan selai stroberi lembut dan tekstur mentega wangi.',
            'is_active'   => true,
        ]);
        $baseBlackForest = CakeBase::updateOrCreate(['name' => 'Black Forest'], [
            'description' => 'Sponge cokelat lembut dilapisi krim vanila segar dan ceri hitam manis.',
            'is_active'   => true,
        ]);
        $baseBrownies = CakeBase::updateOrCreate(['name' => 'Brownies'], [
            'description' => 'Fudgy brownies cokelat pekat dengan rasa manis gurih khas Yorlan Cakes.',
            'is_active'   => true,
        ]);

        // 4. CAKE SIZES (3 Ukuran)
        $size18 = CakeSize::updateOrCreate(['name' => 'Diameter 18 cm'], ['diameter_cm' => 18, 'is_active' => true]);
        $size20 = CakeSize::updateOrCreate(['name' => 'Diameter 20 cm'], ['diameter_cm' => 20, 'is_active' => true]);
        $size24 = CakeSize::updateOrCreate(['name' => 'Diameter 24 cm'], ['diameter_cm' => 24, 'is_active' => true]);

        // 5. CAKE HEIGHTS (2 Pilihan Tinggi)
        $heightStandar = CakeHeight::updateOrCreate(['name' => 'Standar (1-2 Layer)'], ['extra_cost' => 0]);
        $heightTinggi  = CakeHeight::updateOrCreate(['name' => 'Tinggi (3-4 Layer)'], ['extra_cost' => 50000]);

        // 6. BASE PRICES (Harga Dasar Matriks Kue x Ukuran)
        $prices = [
            $baseLapis->id => [
                $size18->id => 220000,
                $size20->id => 270000,
                $size24->id => 340000,
            ],
            $baseBlackForest->id => [
                $size18->id => 200000,
                $size20->id => 250000,
                $size24->id => 310000,
            ],
            $baseBrownies->id => [
                $size18->id => 180000,
                $size20->id => 230000,
                $size24->id => 290000,
            ],
        ];

        foreach ($prices as $baseId => $sizeMap) {
            foreach ($sizeMap as $sizeId => $val) {
                BasePrice::updateOrCreate(
                    ['cake_base_id' => $baseId, 'cake_size_id' => $sizeId],
                    ['price' => $val]
                );
            }
        }

        // 7. DESIGN SAMPLES (6 Desain Contoh)
        $designs = [
            ['name' => 'Korean Minimalist Pastel', 'desc' => 'Dekorasi krim estetik pastel dengan gradasi lembut dan tulisan kaligrafi vintage.'],
            ['name' => 'Floral Buttercream Elegance', 'desc' => 'Bunga mawar buttercream mekar anggun untuk ulang tahun atau perayaan romantis.'],
            ['name' => 'Rustic Drip Chocolate Gold', 'desc' => 'Drip ganache cokelat premium dengan taburan kacang karamel dan sentuhan emas edible.'],
            ['name' => 'Kids Cartoon Character Theme', 'desc' => 'Karakter kartun lucu 2D/3D warna ceria kesukaan buah hati.'],
            ['name' => 'Luxury Anniversary Pearl', 'desc' => 'Kue serba putih berkilau mutiara manis untuk peringatan pernikahan.'],
            ['name' => 'Bento Mini Custom Art', 'desc' => 'Kue personal berukuran mungil dengan ilustrasi wajah atau ucapan hangat.'],
        ];

        $designModels = [];
        foreach ($designs as $d) {
            $designModels[] = DesignSample::updateOrCreate(['name' => $d['name']], [
                'description' => $d['desc'],
                'image_path'  => null,
                'is_active'   => true,
            ]);
        }

        // 8. DAILY QUOTAS (14 Hari ke Depan, Hari Kerja: 20 poin, Akhir Pekan: 30 poin)
        $today = Carbon::today();
        for ($i = 0; $i < 14; $i++) {
            $d = $today->copy()->addDays($i);
            $cap = in_array($d->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY]) ? 30 : 20;
            DailyQuota::updateOrCreate(['quota_date' => $d->toDateString()], [
                'capacity_points' => $cap,
            ]);
        }

        // 9. SAMPLE ORDERS (10 Pesanan Representatif Sesuai Spesifikasi)
        // Tanggal target: H+2, H+3, H+4, H+5
        $tglH2 = $today->copy()->addDays(2)->toDateString();
        $tglH3 = $today->copy()->addDays(3)->toDateString();
        $tglH4 = $today->copy()->addDays(4)->toDateString();
        $tglH5 = $today->copy()->addDays(5)->toDateString();

        // Pesanan 1: in_production (Ambil sendiri, DP terverifikasi)
        $o1 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0001'], [
            'user_id'            => $pelanggan1->id,
            'cake_base_id'       => $baseLapis->id,
            'cake_size_id'       => $size20->id,
            'cake_height_id'     => $heightStandar->id,
            'design_sample_id'   => $designModels[0]->id,
            'text_on_cake'       => 'Happy 25th Birthday Nadia!',
            'candle_number'      => '25',
            'pickup_date'        => $tglH3,
            'pickup_time'        => '10:00:00',
            'method'             => 'pickup',
            'customer_note'      => 'Krim luar tolong warna lilac soft ya kak.',
            'status'             => Order::STATUS_IN_PRODUCTION,
            'decor_final_stage'  => false,
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        PriceOffer::create([
            'order_id'          => $o1->id,
            'cake_price'        => 270000,
            'ornament_cost'     => 40000,
            'total'             => 310000,
            'complexity_points' => 2,
            'status'            => PriceOffer::STATUS_APPROVED,
            'sent_by'           => $admin->id,
            'sent_at'           => Carbon::now()->subHours(8),
            'answered_at'       => Carbon::now()->subHours(6),
        ]);
        OrderAgreement::create([
            'order_id'       => $o1->id,
            'price_offer_id' => $o1->activePriceOffer->id,
            'snapshot_json'  => ['kue' => 'Lapis Surabaya 20cm', 'total' => 310000, 'poin' => 2],
            'agreed_at'      => Carbon::now()->subHours(6),
            'ip_address'     => '127.0.0.1',
        ]);
        QuotaHold::create([
            'order_id'   => $o1->id,
            'quota_date' => $tglH3,
            'points'     => 2,
            'status'     => QuotaHold::STATUS_PERMANENT,
            'held_at'    => Carbon::now()->subHours(6),
        ]);
        DpPayment::create([
            'order_id'    => $o1->id,
            'amount'      => 100000,
            'proof_path'  => 'private/proofs/sample_budi.jpg',
            'status'      => DpPayment::STATUS_VERIFIED,
            'uploaded_at' => Carbon::now()->subHours(4),
            'verified_by' => $admin->id,
            'verified_at' => Carbon::now()->subHours(2),
        ]);
        ProductionOrnament::create([
            'order_id' => $o1->id,
            'name'     => 'Topper Akrilik Emas "Happy Birthday"',
            'qty'      => 1,
            'note'     => 'Posisi di tengah atas',
        ]);
        OrderStatusLog::create([
            'order_id'    => $o1->id,
            'from_status' => Order::STATUS_WAITING_DP_VERIFICATION,
            'to_status'   => Order::STATUS_IN_PRODUCTION,
            'note'        => 'DP Rp100.000 terverifikasi. Pesanan resmi dijadwalkan ke dapur.',
            'actor_id'    => $admin->id,
        ]);

        // Pesanan 2: in_production DENGAN PENANDA [DIUBAH] SETELAH DP
        $o2 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0002'], [
            'user_id'            => $pelanggan2->id,
            'cake_base_id'       => $baseBlackForest->id,
            'cake_size_id'       => $size24->id,
            'cake_height_id'     => $heightTinggi->id,
            'design_sample_id'   => $designModels[2]->id,
            'text_on_cake'       => 'Selamat Pensiun Bapak Hendra',
            'candle_number'      => null,
            'pickup_date'        => $tglH3,
            'pickup_time'        => '14:00:00',
            'method'             => 'delivery',
            'delivery_address'   => 'Kantor Cabang Bank Mandiri Sudirman Palembang',
            'customer_note'      => 'Kirim jam 2 siang tepat ya.',
            'status'             => Order::STATUS_IN_PRODUCTION,
            'decor_final_stage'  => false,
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        PriceOffer::create([
            'order_id'          => $o2->id,
            'cake_price'        => 360000,
            'ornament_cost'     => 50000,
            'total'             => 410000,
            'complexity_points' => 3,
            'status'            => PriceOffer::STATUS_APPROVED,
            'sent_by'           => $admin->id,
            'sent_at'           => Carbon::now()->subHours(10),
            'answered_at'       => Carbon::now()->subHours(8),
        ]);
        QuotaHold::create([
            'order_id'   => $o2->id,
            'quota_date' => $tglH3,
            'points'     => 3,
            'status'     => QuotaHold::STATUS_PERMANENT,
            'held_at'    => Carbon::now()->subHours(8),
        ]);
        DpPayment::create([
            'order_id'    => $o2->id,
            'amount'      => 100000,
            'proof_path'  => 'private/proofs/sample_citra.jpg',
            'status'      => DpPayment::STATUS_VERIFIED,
            'uploaded_at' => Carbon::now()->subHours(7),
            'verified_by' => $admin->id,
            'verified_at' => Carbon::now()->subHours(5),
        ]);
        // Catat order_changes (perubahan jam dan tulisan)
        OrderChange::create([
            'order_id'       => $o2->id,
            'summary'        => 'Perubahan jam kirim dari 11:00 ke 14:00 dan penambahan gelar di tulisan kue.',
            'old_value_json' => ['pickup_time' => '11:00:00', 'text' => 'Selamat Pensiun Hendra'],
            'new_value_json' => ['pickup_time' => '14:00:00', 'text' => 'Selamat Pensiun Bapak Hendra'],
            'changed_by'     => $admin->id,
            'changed_at'     => Carbon::now()->subHours(3),
        ]);

        // Pesanan 3: waiting_price (Perlu harga dari Admin)
        $o3 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0003'], [
            'user_id'            => $pelanggan3->id,
            'cake_base_id'       => $baseBrownies->id,
            'cake_size_id'       => $size18->id,
            'cake_height_id'     => $heightStandar->id,
            'design_sample_id'   => null,
            'text_on_cake'       => 'HBD My Love',
            'candle_number'      => '21',
            'pickup_date'        => $tglH2,
            'pickup_time'        => '16:00:00',
            'method'             => 'pickup',
            'customer_note'      => 'Ada gambar referensi foto saya lampirkan kak.',
            'status'             => Order::STATUS_WAITING_PRICE,
            'status_deadline_at' => Carbon::now()->addHours(3),
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        OrderReference::create([
            'order_id'       => $o3->id,
            'path'           => 'private/references/ref_dian.jpg',
            'thumbnail_path' => null,
            'caption'        => 'Foto contoh tema bunga cokelat',
        ]);

        // Pesanan 4: waiting_price_approval (Admin sudah kirim harga, menunggu persetujuan pelanggan)
        $o4 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0004'], [
            'user_id'            => $pelanggan1->id,
            'cake_base_id'       => $baseLapis->id,
            'cake_size_id'       => $size18->id,
            'cake_height_id'     => $heightStandar->id,
            'design_sample_id'   => $designModels[1]->id,
            'text_on_cake'       => 'Happy Anniversary',
            'candle_number'      => null,
            'pickup_date'        => $tglH4,
            'pickup_time'        => '09:00:00',
            'method'             => 'pickup',
            'status'             => Order::STATUS_WAITING_PRICE_APPROVAL,
            'status_deadline_at' => Carbon::now()->addHours(9),
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        PriceOffer::create([
            'order_id'          => $o4->id,
            'cake_price'        => 220000,
            'ornament_cost'     => 30000,
            'total'             => 250000,
            'complexity_points' => 1,
            'status'            => PriceOffer::STATUS_SENT,
            'sent_by'           => $admin->id,
            'sent_at'           => Carbon::now()->subHours(2),
        ]);

        // Pesanan 5: waiting_dp (Pelanggan sudah setujui harga, kuota ditahan 'held', menunggu transfer DP)
        $o5 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0005'], [
            'user_id'            => $pelanggan2->id,
            'cake_base_id'       => $baseBrownies->id,
            'cake_size_id'       => $size20->id,
            'cake_height_id'     => $heightStandar->id,
            'design_sample_id'   => $designModels[3]->id,
            'text_on_cake'       => 'Barakallah Fii Umrik Kayla',
            'candle_number'      => '7',
            'pickup_date'        => $tglH4,
            'pickup_time'        => '11:00:00',
            'method'             => 'delivery',
            'delivery_address'   => 'Jl. Kolonel Atmo No. 45 Palembang',
            'status'             => Order::STATUS_WAITING_DP,
            'status_deadline_at' => Carbon::now()->addHours(8),
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        PriceOffer::create([
            'order_id'          => $o5->id,
            'cake_price'        => 230000,
            'ornament_cost'     => 45000,
            'total'             => 275000,
            'complexity_points' => 2,
            'status'            => PriceOffer::STATUS_APPROVED,
            'sent_by'           => $admin->id,
            'sent_at'           => Carbon::now()->subHours(5),
            'answered_at'       => Carbon::now()->subHours(3),
        ]);
        OrderAgreement::create([
            'order_id'       => $o5->id,
            'price_offer_id' => $o5->activePriceOffer->id,
            'snapshot_json'  => ['kue' => 'Brownies 20cm', 'total' => 275000, 'poin' => 2],
            'agreed_at'      => Carbon::now()->subHours(3),
            'ip_address'     => '127.0.0.1',
        ]);
        QuotaHold::create([
            'order_id'   => $o5->id,
            'quota_date' => $tglH4,
            'points'     => 2,
            'status'     => QuotaHold::STATUS_HELD,
            'held_at'    => Carbon::now()->subHours(3),
        ]);

        // Pesanan 6: waiting_dp_verification (Pelanggan unggah DP menjelang batas waktu)
        $o6 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0006'], [
            'user_id'            => $pelanggan3->id,
            'cake_base_id'       => $baseLapis->id,
            'cake_size_id'       => $size20->id,
            'cake_height_id'     => $heightStandar->id,
            'design_sample_id'   => $designModels[4]->id,
            'text_on_cake'       => 'Selamat & Sukses Sidang Skripsi',
            'candle_number'      => null,
            'pickup_date'        => $tglH5,
            'pickup_time'        => '13:00:00',
            'method'             => 'pickup',
            'status'             => Order::STATUS_WAITING_DP_VERIFICATION,
            'status_deadline_at' => Carbon::now()->addHours(1), // Verifikasi admin 2 jam
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        PriceOffer::create([
            'order_id'          => $o6->id,
            'cake_price'        => 270000,
            'ornament_cost'     => 30000,
            'total'             => 300000,
            'complexity_points' => 1,
            'status'            => PriceOffer::STATUS_APPROVED,
            'sent_by'           => $admin->id,
            'sent_at'           => Carbon::now()->subHours(6),
            'answered_at'       => Carbon::now()->subHours(4),
        ]);
        QuotaHold::create([
            'order_id'   => $o6->id,
            'quota_date' => $tglH5,
            'points'     => 1,
            'status'     => QuotaHold::STATUS_HELD,
            'held_at'    => Carbon::now()->subHours(4),
        ]);
        DpPayment::create([
            'order_id'    => $o6->id,
            'amount'      => 100000,
            'proof_path'  => 'private/proofs/sample_dian_dp.jpg',
            'status'      => DpPayment::STATUS_PENDING,
            'uploaded_at' => Carbon::now()->subMinutes(20),
        ]);

        // Pesanan 7: ready (Kue siap diambil di etalase)
        $o7 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0007'], [
            'user_id'            => $pelanggan1->id,
            'cake_base_id'       => $baseBlackForest->id,
            'cake_size_id'       => $size18->id,
            'cake_height_id'     => $heightStandar->id,
            'design_sample_id'   => $designModels[5]->id,
            'text_on_cake'       => 'Happy Sweet 17',
            'candle_number'      => '17',
            'pickup_date'        => $today->toDateString(),
            'pickup_time'        => '15:00:00',
            'method'             => 'pickup',
            'status'             => Order::STATUS_READY,
            'decor_final_stage'  => true,
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        PriceOffer::create([
            'order_id'          => $o7->id,
            'cake_price'        => 200000,
            'ornament_cost'     => 25000,
            'total'             => 225000,
            'complexity_points' => 1,
            'status'            => PriceOffer::STATUS_APPROVED,
            'sent_by'           => $admin->id,
            'sent_at'           => Carbon::now()->subDays(2),
            'answered_at'       => Carbon::now()->subDays(2)->addHour(),
        ]);
        QuotaHold::create([
            'order_id'   => $o7->id,
            'quota_date' => $today->toDateString(),
            'points'     => 1,
            'status'     => QuotaHold::STATUS_PERMANENT,
            'held_at'    => Carbon::now()->subDays(2),
        ]);
        DpPayment::create([
            'order_id'    => $o7->id,
            'amount'      => 100000,
            'proof_path'  => 'private/proofs/sample_o7.jpg',
            'status'      => DpPayment::STATUS_VERIFIED,
            'uploaded_at' => Carbon::now()->subDays(2),
            'verified_by' => $admin->id,
            'verified_at' => Carbon::now()->subDays(2),
        ]);

        // Pesanan 8: cancelled (Harga ditolak pelanggan, kuota tidak ditahan)
        $o8 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0008'], [
            'user_id'            => $pelanggan2->id,
            'cake_base_id'       => $baseLapis->id,
            'cake_size_id'       => $size24->id,
            'cake_height_id'     => $heightTinggi->id,
            'text_on_cake'       => 'Pesta Akbar',
            'pickup_date'        => $tglH5,
            'pickup_time'        => '10:00:00',
            'method'             => 'pickup',
            'status'             => Order::STATUS_CANCELLED,
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        PriceOffer::create([
            'order_id'          => $o8->id,
            'cake_price'        => 390000,
            'ornament_cost'     => 120000,
            'total'             => 510000,
            'complexity_points' => 3,
            'status'            => PriceOffer::STATUS_REJECTED,
            'sent_by'           => $admin->id,
            'sent_at'           => Carbon::now()->subDays(1),
            'answered_at'       => Carbon::now()->subHours(18),
        ]);
        OrderStatusLog::create([
            'order_id'    => $o8->id,
            'from_status' => Order::STATUS_WAITING_PRICE_APPROVAL,
            'to_status'   => Order::STATUS_CANCELLED,
            'note'        => 'Pelanggan menolak penawaran harga.',
            'actor_id'    => $pelanggan2->id,
        ]);

        // Pesanan 9: expired (Melewati batas waktu transfer DP, kuota dikembalikan/released)
        $o9 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0009'], [
            'user_id'            => $pelanggan3->id,
            'cake_base_id'       => $baseBrownies->id,
            'cake_size_id'       => $size18->id,
            'cake_height_id'     => $heightStandar->id,
            'text_on_cake'       => 'Ultah Raka',
            'pickup_date'        => $tglH4,
            'pickup_time'        => '09:00:00',
            'method'             => 'pickup',
            'status'             => Order::STATUS_EXPIRED,
            'status_deadline_at' => Carbon::now()->subHours(2),
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        PriceOffer::create([
            'order_id'          => $o9->id,
            'cake_price'        => 180000,
            'ornament_cost'     => 20000,
            'total'             => 200000,
            'complexity_points' => 1,
            'status'            => PriceOffer::STATUS_APPROVED,
            'sent_by'           => $admin->id,
            'sent_at'           => Carbon::now()->subDays(1),
            'answered_at'       => Carbon::now()->subHours(16),
        ]);
        QuotaHold::create([
            'order_id'    => $o9->id,
            'quota_date'  => $tglH4,
            'points'      => 1,
            'status'      => QuotaHold::STATUS_RELEASED,
            'held_at'     => Carbon::now()->subHours(16),
            'released_at' => Carbon::now()->subHours(2),
        ]);
        OrderStatusLog::create([
            'order_id'    => $o9->id,
            'from_status' => Order::STATUS_WAITING_DP,
            'to_status'   => Order::STATUS_EXPIRED,
            'note'        => 'Pesanan dibatalkan otomatis oleh sistem karena melewati batas waktu pembayaran DP.',
            'actor_id'    => null, // Sistem
        ]);

        // Pesanan 10: Kasus Rebutan Slot Terakhir (Slot kuota tinggal 2 poin, o10 berhasil dapat slot dan ditahan)
        $o10 = Order::updateOrCreate(['order_no' => 'YC-' . date('Ymd') . '-0010'], [
            'user_id'            => $pelanggan1->id,
            'cake_base_id'       => $baseLapis->id,
            'cake_size_id'       => $size20->id,
            'cake_height_id'     => $heightStandar->id,
            'text_on_cake'       => 'Selamat Ulang Tahun Bunda',
            'candle_number'      => '50',
            'pickup_date'        => $tglH5,
            'pickup_time'        => '17:00:00',
            'method'             => 'delivery',
            'delivery_address'   => 'Jl. MP Mangkunegara No. 12 Palembang',
            'status'             => Order::STATUS_WAITING_DP,
            'status_deadline_at' => Carbon::now()->addHours(11),
            'idempotency_key'    => Str::uuid()->toString(),
        ]);
        PriceOffer::create([
            'order_id'          => $o10->id,
            'cake_price'        => 270000,
            'ornament_cost'     => 35000,
            'total'             => 305000,
            'complexity_points' => 2,
            'status'            => PriceOffer::STATUS_APPROVED,
            'sent_by'           => $admin->id,
            'sent_at'           => Carbon::now()->subHours(3),
            'answered_at'       => Carbon::now()->subHours(1),
        ]);
        QuotaHold::create([
            'order_id'   => $o10->id,
            'quota_date' => $tglH5,
            'points'     => 2,
            'status'     => QuotaHold::STATUS_HELD,
            'held_at'    => Carbon::now()->subHours(1),
        ]);
    }
}
