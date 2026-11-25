@extends('layouts.customer')

@section('title', 'Pesanan Saya')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row items-center justify-between border-b pb-4 gap-3">
        <div>
            <h2 class="text-2xl font-extrabold text-amber-950">Riwayat & Status Pesanan Saya</h2>
            <p class="text-xs text-gray-500">Pantau proses penetapan harga, persetujuan, transfer DP, dan perkembangan produksi kue Anda.</p>
        </div>
        <a href="{{ route('customer.order') }}" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow transition">
            + Pesan Kue Baru
        </a>
    </div>

    <!-- Daftar Kartu Pesanan -->
    <div class="space-y-6">
        @forelse($orders as $ord)
            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-amber-100 flex flex-col md:flex-row gap-6 justify-between">
                <!-- Sisi Kiri: Informasi Pesanan & Riwayat -->
                <div class="flex-1 space-y-4">
                    <div class="flex flex-wrap items-center gap-3 border-b pb-3">
                        <span class="font-black text-amber-900 text-base">{{ $ord->order_number }}</span>
                        <span class="px-3 py-1 text-xs font-bold rounded-full border {{ $ord->status_color }}">
                            {{ $ord->status_label }}
                        </span>
                        <span class="text-xs text-gray-400">Dibuat: {{ $ord->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <!-- Detail Spesifikasi Kue -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <span class="text-gray-400 block">Kue Dasar & Ukuran</span>
                            <strong class="text-gray-800 text-sm">{{ $ord->cakeBase->name }}</strong>
                            <p class="text-gray-600">{{ $ord->cakeSize->size_label }} • {{ $ord->cakeHeight->label }}</p>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Jadwal Penyerahan</span>
                            <strong class="text-amber-900 text-sm">{{ $ord->pickup_date->format('d F Y') }}</strong>
                            <p class="text-gray-600">Pukul {{ substr($ord->pickup_time, 0, 5) }} WIB ({{ $ord->delivery_method === 'pickup' ? 'Ambil di Toko' : 'Diantar' }})</p>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-gray-400 block">Tulisan di Kue & Lilin</span>
                            <p class="text-gray-800 font-medium">"{{ $ord->cake_text ?: 'Tanpa tulisan' }}" (Lilin: {{ $ord->candle_number ?: '-' }})</p>
                        </div>
                    </div>

                    <!-- Pesan Status & Petunjuk Bagi Pelanggan (Sesuai Proposal Hal 12) -->
                    <div class="p-4 rounded-2xl border text-xs leading-relaxed {{ $ord->status_color }}">
                        @if($ord->status === 'menunggu_harga')
                            <p><strong><i class="fa-solid fa-clock mr-1"></i> Toko sedang melihat desainmu untuk menetapkan harga.</strong> Kamu akan melihat rincian harga final di sini.</p>
                        @elseif($ord->status === 'menunggu_persetujuan')
                            <p><strong><i class="fa-solid fa-handshake mr-1"></i> Penawaran Harga dari Toko Siap:</strong> Rincian harga telah ditetapkan oleh toko. Persetujuanmu dicatat sebagai kesepakatan resmi. <em>Desain di kue bisa sedikit berbeda dari gambar referensi.</em></p>
                        @elseif($ord->status === 'menunggu_dp')
                            <p><strong><i class="fa-solid fa-credit-card mr-1"></i> Harga telah disetujui!</strong> Kuota produksi tanggal tersebut telah diamankan untuk Anda. Silakan transfer uang muka (DP) sebesar <strong>Rp{{ number_format($ord->dp_amount, 0, ',', '.') }}</strong> dan unggah foto bukti transfer di bawah ini.</p>
                        @elseif($ord->status === 'menunggu_verifikasi_dp')
                            <p><strong><i class="fa-solid fa-hourglass-half mr-1"></i> Bukti DP sudah terkirim.</strong> Toko akan memverifikasinya dalam maksimal 2 jam.</p>
                        @elseif($ord->status === 'dalam_produksi')
                            <p><strong><i class="fa-solid fa-check-circle mr-1"></i> DP terverifikasi!</strong> Pesananmu telah masuk jadwal meja produksi. Sisa pelunasan sebesar <strong>Rp{{ number_format(max(0, $ord->total_price - $ord->dp_amount), 0, ',', '.') }}</strong> diselesaikan saat pengambilan/pengantaran kue.</p>
                        @elseif($ord->status === 'siap_diambil')
                            <p><strong><i class="fa-solid fa-cake-candles mr-1"></i> Kue pesananmu sudah selesai disiapkan!</strong> Silakan diambil di toko sesuai jadwal atau menunggu kurir tiba.</p>
                        @elseif($ord->status === 'dibatalkan')
                            <p class="text-rose-700">Pesanan dibatalkan karena penawaran harga tidak disetujui. Kamu dapat membuat pesanan baru kapan saja.</p>
                        @elseif($ord->status === 'kedaluwarsa')
                            <p class="text-gray-600">Pesanan kedaluwarsa karena batas waktu pembayaran atau konfirmasi terlewati. Kuota pada tanggal yang kamu pilih sudah dikembalikan.</p>
                        @endif
                    </div>
                </div>

                <!-- Sisi Kanan: Aksi Pelanggan (Setuju/Tolak, Unggah Bukti DP) -->
                <div class="w-full md:w-80 border-t md:border-t-0 md:border-l md:pl-6 flex flex-col justify-between shrink-0 space-y-4">
                    <!-- Rincian Biaya -->
                    <div class="bg-gray-50 rounded-2xl p-4 text-xs space-y-2">
                        <div class="flex justify-between text-gray-500">
                            <span>Harga Dasar Kue:</span>
                            <span>{{ $ord->cake_price > 0 ? 'Rp' . number_format($ord->cake_price, 0, ',', '.') : 'Menunggu' }}</span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Biaya Ornamen & Custom:</span>
                            <span>{{ $ord->ornament_price > 0 ? 'Rp' . number_format($ord->ornament_price, 0, ',', '.') : 'Menunggu' }}</span>
                        </div>
                        <div class="flex justify-between font-black text-gray-900 text-sm pt-2 border-t">
                            <span>Total Harga Final:</span>
                            <span class="text-amber-900">{{ $ord->total_price > 0 ? 'Rp' . number_format($ord->total_price, 0, ',', '.') : '-' }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-emerald-700 pt-1">
                            <span>Uang Muka (DP):</span>
                            <span>Rp{{ number_format($ord->dp_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Status: menunggu_persetujuan -->
                    @if($ord->status === 'menunggu_persetujuan')
                        <div class="space-y-2">
                            <form action="{{ route('customer.orders.accept', $ord) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Apakah Anda menyetujui harga final ini? Kuota produksi akan langsung ditahan untuk Anda.')" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs shadow transition">
                                    ✓ Setujui Harga
                                </button>
                            </form>
                            <form action="{{ route('customer.orders.reject', $ord) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')" class="w-full bg-gray-100 hover:bg-rose-50 text-gray-600 hover:text-rose-700 font-bold py-2 rounded-xl text-xs transition">
                                    ✕ Tolak Harga
                                </button>
                            </form>
                        </div>

                    <!-- Tombol Aksi Status: menunggu_dp -->
                    @elseif($ord->status === 'menunggu_dp')
                        <div class="space-y-3">
                            <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-[11px] text-amber-950">
                                <strong>Rekening Resmi Toko:</strong><br>
                                Bank BCA: <strong>021-3456-7890</strong><br>
                                a.n. Rumah Kue Yulie / Yorlan Cakes
                            </div>

                            <form action="{{ route('customer.orders.upload-dp', $ord) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                                @csrf
                                <label class="block text-[11px] font-bold text-gray-700">Unggah Bukti Transfer:</label>
                                <input type="file" name="dp_proof" accept="image/*" required class="w-full text-xs text-gray-500">
                                <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-2.5 rounded-xl text-xs shadow transition">
                                    <i class="fa-solid fa-upload mr-1"></i> Kirim Bukti Transfer DP
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="py-16 text-center bg-white rounded-3xl border border-dashed border-gray-300">
                <i class="fa-solid fa-cake-candles text-4xl text-gray-300 mb-2"></i>
                <h4 class="font-bold text-gray-700">Belum Ada Pesanan Custom Cake</h4>
                <p class="text-xs text-gray-400 mt-1 mb-4">Anda belum pernah melakukan pemesanan kue kustom.</p>
                <a href="{{ route('customer.order') }}" class="bg-amber-600 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow">
                    Mulai Pesan Sekarang
                </a>
            </div>
        @endforelse
    </div>

</div>
@endsection
