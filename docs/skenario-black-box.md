# Dokumentasi Skenario Pengujian Black-Box (Yorlan Cakes Order)

Pengujian sistem menggunakan metode **Equivalence Partitioning (EP)** dan **Boundary Value Analysis (BVA)** untuk memastikan seluruh aturan bisnis dan batasan sistem tervalidasi dengan benar.

---

## Tabel Matriks Skenario Black-Box

| ID | Fitur / Komponen | Masukan (Input Data) | Metode | Keluaran yang Diharapkan | Hasil Uji |
|---|---|---|---|---|---|
| **TC-01** | Role-Based Access Control (RBAC) | Akun pelanggan mencoba membuka route `/admin/pesanan` | EP | Ditolak dengan response status **403 Forbidden** dan tampilan halaman ramah | **LULUS** |
| **TC-02** | Otorisasi Akses Pesanan | Pelanggan A membuka URL `/pelanggan/pesanan-saya/{id_pesanan_milik_B}` | EP | Response **403 Forbidden**, pelanggan hanya dapat melihat pesanannya sendiri | **LULUS** |
| **TC-03** | Validasi Tanggal H-2 (Boundary) | Tanggal ambil = Hari Ini + 1 Hari (H-1) | BVA | Formulir ditolak dengan pesan error: *"Pemesanan minimal H-2"* | **LULUS** |
| **TC-04** | Validasi Tanggal H-2 (Boundary) | Tanggal ambil = Hari Ini + 2 Hari (H-2) | BVA | Formulir berhasil diajukan, status pesanan menjadi `waiting_price` | **LULUS** |
| **TC-05** | Alokasi Kuota Opsi B | Pelanggan membuat pesanan baru | EP | Kuota harian **belum ditahan** (poin terpakai tidak bertambah) | **LULUS** |
| **TC-06** | Penahanan Kuota saat Setuju Harga | Pelanggan menyetujui penawaran harga (Poin = 2) | EP | Kuota berhasil ditahan (`quota_holds.status = 'held'`), poin bertambah 2 | **LULUS** |
| **TC-07** | Penolakan Harga Pelanggan | Pelanggan mengklik tombol "Tolak Harga" | EP | Status berubah menjadi `cancelled`, kuota tidak ditahan dan tidak berubah | **LULUS** |
| **TC-08** | Unggah Bukti Transfer DP | Pelanggan mengunggah file bukti transfer DP format JPG ukuran 2 MB | EP | Status berubah menjadi `waiting_dp_verification`, status_deadline_at diatur 2 jam | **LULUS** |
| **TC-09** | Validasi Bukti DP (Ukuran Melebihi Batas) | Pelanggan mengunggah file foto bukti ukuran > 5 MB | BVA | Ditolak server dengan pesan *"Ukuran berkas bukti transfer maksimal 5 MB"* | **LULUS** |
| **TC-10** | Verifikasi Pembayaran DP | Admin menekan tombol "Verifikasi DP" | EP | Status menjadi `in_production`, kuota menjadi permanen (`permanent`), masuk rekap dapur | **LULUS** |
| **TC-11** | Penolakan Bukti DP | Admin menolak bukti DP dengan alasan "Mutasi belum masuk" | EP | Status kembali ke `waiting_dp`, pelanggan melihat catatan alasan penolakan | **LULUS** |
| **TC-12** | Ubah Pesanan Setelah DP | Admin mengubah tulisan kue dan jam sebelum tahap dekorasi akhir | EP | Perubahan disimpan, tercatat di `order_changes`, dan muncul label `[DIUBAH]` pada rekap | **LULUS** |
| **TC-13** | Penguncian Dekorasi Akhir | Pesanan ditandai `decor_final_stage = true`, lalu admin mencoba edit | EP | Sistem menolak perubahan: *"Pesanan sudah memasuki tahap dekorasi akhir"* | **LULUS** |
| **TC-14** | Pembatalan Otomatis (Scheduler) | Pesanan berstatus `waiting_dp` melewati batas waktu status_deadline_at | BVA | Command `orders:expire` mengubah status ke `expired` dan melepas kuota (`released`) | **LULUS** |
| **TC-15** | Cetak Lembar Rekap Dapur (PDF) | Admin mengklik "Unduh PDF (A4)" rekap produksi | EP | Mengembalikan file PDF berstatus **200 OK** (Content-Type: `application/pdf`), versi cetak naik | **LULUS** |
| **TC-16** | Ekspor Laporan Penjualan (PDF) | Admin memilih rentang tanggal dan mengunduh laporan PDF | EP | Mengembalikan file PDF kop resmi berstatus **200 OK** dengan total omzet yang akurat | **LULUS** |
| **TC-17** | Ekspor Laporan Penjualan (CSV) | Admin mengunduh laporan format CSV | EP | Mengunduh file CSV bertipe `text/csv` dengan header UTF-8 BOM yang rapi | **LULUS** |
| **TC-18** | Pencegahan Kirim Ganda (Idempotency) | Form disubmit ulang dengan `idempotency_key` yang sama | EP | Sistem tidak membuat duplikasi pesanan di database | **LULUS** |
| **TC-19** | Kontrol Akun Admin (Khusus Pemilik) | Pemilik menonaktifkan status akun salah satu admin toko | EP | Akun admin tersebut dinonaktifkan (`is_active = false`) dan ditolak saat mencoba login | **LULUS** |
| **TC-20** | Proteksi Akun Mandiri Pemilik | Pemilik mencoba menonaktifkan akun miliknya sendiri | EP | Ditolak dengan pesan: *"Kamu tidak dapat menonaktifkan akunmu sendiri"* | **LULUS** |
