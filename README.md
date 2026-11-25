# Yorlan Cakes Order — Sistem Informasi Pemesanan Custom Cake Berbasis Web

Aplikasi web responsif pemesanan custom cake untuk **Yorlan Cakes (Palembang)** yang dibangun menggunakan **Laravel 12 (PHP 8.2+)**, **MySQL 8 (utf8mb4)**, **Blade + Tailwind CSS + Alpine.js**, dan **DomPDF**.

Sistem ini memecahkan 4 masalah operasional utama UMKM:
1. **Pemusatan Informasi Pesanan:** Tidak ada lagi data pesanan tercecer di percakapan WhatsApp yang panjang.
2. **Lembar Kerja Dapur Digital & Cetak:** Tim dapur dan baker mandiri menerima cetakan lembar kerja harian terstruktur tanpa menunggu copy-paste manual dari admin.
3. **Manajemen Kuota Produksi Real-Time (Opsi B):** Kuota harian berbasis poin kerumitan terpantau transparan; kuota dikunci saat pelanggan menyetujui harga dan dibatalkan otomatis jika batas waktu terlewati.
4. **Dokumentasi Kesepakatan Desain & DP Terpusat:** Bukti kesepakatan harga, ornamen, foto referensi, dan bukti transfer tersimpan rapi secara privat dan aman dari risiko komplain.

---

## 👥 Akun Uji Coba Bawaan (Demo Credentials)

Seluruh akun menggunakan kata sandi: **`password`**

| Role | Nama Pengguna | Alamat Email | Hak Akses Utama |
|---|---|---|---|
| **Pemilik** | Ibu Hj. Yorlan (Pemilik) | `pemilik@yorlancakes.com` | Dasbor Pesanan, Laporan Penjualan (PDF/CSV), Rekap Dapur, Kuota, Pengaturan Toko, dan Kontrol Akun Admin |
| **Admin** | Rian Admin | `admin@yorlancakes.com` | Dasbor Pesanan, Penetapan Harga & Poin, Verifikasi DP, Ubah Pesanan Setelah DP, Rekap Dapur, Kuota |
| **Pelanggan 1** | Budi Santoso | `budi@gmail.com` | Pemesanan Kue (Wizard), Pesanan Saya, Setujui/Tolak Harga, Unggah Bukti DP |
| **Pelanggan 2** | Citra Lestari | `citra@gmail.com` | Pemesanan Kue (Wizard), Pesanan Saya, Setujui/Tolak Harga, Unggah Bukti DP |
| **Pelanggan 3** | Dian Pratama | `dian@gmail.com` | Pemesanan Kue (Wizard), Pesanan Saya, Setujui/Tolak Harga, Unggah Bukti DP |
| **Tim Dapur & Baker** | *(Non-Akun)* | *(Penerima Cetakan)* | Menerima lembar kerja rekapitulasi harian format A4 yang dicetak oleh Admin |

---

## 🗺️ Pemetaan 24 Use Case ke Routing & Halaman

| No | Use Case | Aktor | Route / Endpoint | Tampilan / Fungsi |
|---|---|---|---|---|
| 1 | Mendaftar akun | Pelanggan | `GET/POST /register` | Halaman pendaftaran pelanggan baru |
| 2 | Login / Logout | Pelanggan, Admin, Pemilik | `GET/POST /login`, `POST /logout` | Autentikasi multi-role dan redirect sesuai peran |
| 3 | Memilih desain | Pelanggan | `GET /pelanggan/pesan-kue` | Wizard Step 1: Pilihan 3 Kue Dasar, 3 Ukuran, 2 Tinggi |
| 4 | Mengunggah referensi | Pelanggan | `GET /pelanggan/pesan-kue` | Wizard Step 2: Upload foto referensi privat (maks 5MB) |
| 5 | Mengecek kuota tanggal | Pelanggan | `GET /pelanggan/pesan-kue` | Wizard Step 3: Kalender kuota 14 hari (tersedia, sisa, penuh, H-2) |
| 6 | Membuat pesanan | Pelanggan | `POST /pelanggan/pesan-kue` | Validasi H-2, simpan berkas privat, kunci idempotency |
| 7 | Menyetujui harga | Pelanggan | `POST /pelanggan/pesanan-saya/{id}/setuju-harga` | Catat `order_agreements`, kunci kuota (`held`), batas transfer DP |
| 8 | Menolak harga | Pelanggan | `POST /pelanggan/pesanan-saya/{id}/tolak-harga` | Ubah status ke `cancelled` tanpa memotong kuota |
| 9 | Mengunggah bukti DP | Pelanggan | `POST /pelanggan/pesanan-saya/{id}/unggah-dp` | Unggah bukti transfer ke storage privat, status `waiting_dp_verification` |
| 10 | Melihat status pesanan | Pelanggan | `GET /pelanggan/pesanan-saya` & `/{id}` | Lencana status, linimasa visual, pesan status persis |
| 11 | Kelola harga | Admin | `POST /admin/pesanan/{id}/kirim-harga` | Input harga kue, biaya ornamen, dan poin kerumitan (1/2/3) |
| 12 | Kelola pembayaran DP | Admin | `POST /admin/pesanan/{id}/verifikasi-dp` & `/tolak-dp` | Verifikasi DP ke jadwal produksi atau tolak dengan alasan |
| 13 | Kelola pesanan | Admin | `GET /admin/pesanan` & `/{id}` | 3 kotak ringkasan, filter *Semua/Perlu Tindakan*, tandai siap diambil |
| 14 | Kelola kuota | Admin | `GET /admin/kuota`, `POST /admin/kuota/{date}/kapasitas` | Tambah/kurang kuota kapasitas harian (+1, +5, -1, -5) |
| 15 | Mengubah pesanan setelah DP | Admin | `POST /admin/pesanan/{id}/ubah-pesanan` | Catat `order_changes`, tampilkan lencana menonjol `[DIUBAH]` |
| 16 | Melihat rekap produksi | Admin, Pemilik | `GET /admin/rekap-produksi` | Rekapitulasi per tanggal & jam dengan versi cetak |
| 17 | Melihat rekap diambil sendiri | Admin, Pemilik | `GET /admin/rekap-produksi` | Tabel Kelompok A: Pesanan Ambil di Toko (Pickup) |
| 18 | Melihat rekap diantar | Admin, Pemilik | `GET /admin/rekap-produksi` | Tabel Kelompok B: Pesanan Diantar (Delivery) lengkap alamat |
| 19 | Kelola rekap produksi | Admin, Pemilik | `GET /admin/rekap-produksi/pdf/{date}` & `/cetak/{date}` | Cetak PDF A4 DomPDF dan mode cetak dapur ramah print |
| 20 | Memantau pesanan | Admin, Pemilik | `GET /admin/pesanan` | Monitor sisa waktu batas respon (*countdown timer*) |
| 21 | Melihat laporan penjualan | Admin, Pemilik | `GET /admin/laporan`, `/pdf`, `/csv` | Filter periode, kartu omzet, ekspor PDF A4 kop & CSV |
| 22 | Membatalkan pesanan kedaluwarsa | Sistem | `php artisan orders:expire` | Scheduler membatalkan pesanan lewat batas waktu otomatis |
| 23 | Mengembalikan kuota otomatis | Sistem | `php artisan orders:expire` | Melepaskan kuota yang sempat ditahan (`released`) |
| 24 | Kontrol akun admin | Pemilik | `POST /admin/pengaturan/admin/{id}/toggle` | Khusus Pemilik: mengaktifkan / menonaktifkan akun admin |

---

## 🗄️ Skema Database (20 Tabel MySQL)

Aplikasi dibangun di atas 20 tabel MySQL yang saling terhubung:
1. `users`: id, name, email, whatsapp, password, role (`pelanggan`, `admin`, `pemilik`), is_active, remember_token, timestamps.
2. `customer_profiles`: id, user_id, default_address, notes, timestamps.
3. `cake_bases`: id, name (Lapis Surabaya, Black Forest, Brownies), description, is_active, timestamps, softDeletes.
4. `cake_sizes`: id, name, diameter_cm, is_active, timestamps, softDeletes.
5. `cake_heights`: id, name (Standar, Tinggi), extra_cost, timestamps, softDeletes.
6. `base_prices`: id, cake_base_id, cake_size_id, price, timestamps (unik per pasangan).
7. `design_samples`: id, name, description, image_path, is_active, timestamps, softDeletes.
8. `orders`: id, order_no, user_id, cake_base_id, cake_size_id, cake_height_id, design_sample_id, text_on_cake, candle_number, pickup_date, pickup_time, method, delivery_address, customer_note, status, decor_final_stage, status_deadline_at, idempotency_key, timestamps, softDeletes.
9. `order_references`: id, order_id, path, thumbnail_path, caption, timestamps.
10. `price_offers`: id, order_id, cake_price, ornament_cost, total, complexity_points (1/2/3), status, sent_by, sent_at, answered_at, timestamps.
11. `order_agreements`: id, order_id, price_offer_id, snapshot_json, agreed_at, ip_address, timestamps.
12. `dp_payments`: id, order_id, amount, proof_path, status, reject_reason, uploaded_at, verified_by, verified_at, timestamps.
13. `daily_quotas`: id, quota_date, capacity_points, timestamps.
14. `quota_holds`: id, order_id, quota_date, points, status (`held`, `permanent`, `released`), held_at, released_at, timestamps.
15. `order_status_logs`: id, order_id, from_status, to_status, note, actor_id, created_at.
16. `order_changes`: id, order_id, summary, old_value_json, new_value_json, changed_by, changed_at.
17. `production_ornaments`: id, order_id, name, qty, note, timestamps.
18. `recap_prints`: id, recap_date, printed_by, printed_at, order_count, version, timestamps.
19. `settings`: id, key, value, timestamps.
20. `activity_logs`: id, user_id, action, module, description, ip_address, created_at.

---

## ⚙️ Petunjuk Menjalankan Aplikasi

1. **Jalankan Web Server:**
   ```powershell
   php artisan serve
   ```
   Buka peramban di: **`http://127.0.0.1:8000`**

2. **Jalankan Background Task Scheduler:**
   ```powershell
   php artisan schedule:work
   ```
   *(Atau jalankan pemeriksaan manual sewaktu-waktu: `php artisan orders:expire`)*

3. **Menjalankan Pengujian Otomatis (Feature Tests):**
   ```powershell
   php artisan test --filter=YorlanCakesOrderTest
   ```
   *(Semua 10 pengujian fitur terverifikasi berstatus `PASS`)*

---

## 📌 Asumsi Teknis
1. Nominal DP ditetapkan secara tetap (*fixed amount*) sebesar Rp 100.000 (dapat disesuaikan di menu Pengaturan Toko).
2. Kuota harian default hari kerja adalah 20 poin dan akhir pekan 30 poin.
3. Batas waktu default: Penetapan harga 4 jam, Persetujuan pelanggan 12 jam, Pembayaran DP 12 jam, dan Verifikasi DP 2 jam.
