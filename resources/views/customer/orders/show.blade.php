@extends('layouts.yorlan')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ showRejectModal: false }">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('customer.orders.index') }}" class="text-xs text-gray-500 hover:text-berry flex items-center mb-2">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Pesanan Saya
            </a>
            <h1 class="text-2xl font-serif font-bold text-berry">Detail Pesanan {{ $order->order_no }}</h1>
        </div>

        @php
            $badgeClass = match($order->status) {
                'waiting_price' => 'bg-amber-100 text-amber-800 border-amber-200',
                'waiting_price_approval' => 'bg-purple-100 text-purple-800 border-purple-200',
                'waiting_dp' => 'bg-blue-100 text-blue-800 border-blue-200',
                'waiting_dp_verification' => 'bg-cyan-100 text-cyan-800 border-cyan-200',
                'in_production' => 'bg-rose-100 text-berry font-bold border-rose-200',
                'ready' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'cancelled' => 'bg-gray-100 text-gray-600 border-gray-200',
                'expired' => 'bg-red-100 text-red-800 border-red-200',
                default => 'bg-gray-100 text-gray-700',
            };
        @endphp
        <span class="text-xs px-4 py-1.5 rounded-full font-bold border {{ $badgeClass }}">
            {{ $order->status_label }}
        </span>
    </div>

    <!-- Alert Pesan Status Persis Sesuai Spesifikasi -->
    <div class="bg-white rounded-2xl p-5 border border-rose-100 shadow-sm mb-6 flex items-start space-x-3">
        <div class="text-berry text-xl mt-0.5">
            <i class="fa-solid fa-circle-info"></i>
        </div>
        <div>
            <h4 class="text-xs uppercase font-bold tracking-wider text-gray-400">Status Saat Ini</h4>
            <p class="text-sm font-medium text-gray-800 mt-1">
                {{ $order->customer_status_message }}
            </p>
        </div>
    </div>

    <!-- SIKLUS TINDAKAN 1: PERSETUJUAN HARGA -->
    @if($order->status === 'waiting_price_approval' && $order->activePriceOffer)
    <div class="bg-gradient-to-r from-purple-50 to-rose-50 border-2 border-purple-200 rounded-2xl p-6 shadow-sm mb-6">
        <h3 class="text-lg font-serif font-bold text-purple-900 mb-2">Penawaran Harga dari Toko</h3>
        <p class="text-xs text-purple-700 mb-4">Admin telah menghitung biaya kue dasar dan ornamen berdasarkan detail desain yang kamu ajukan.</p>

        <div class="bg-white rounded-xl p-4 border border-purple-100 space-y-2 text-sm mb-4">
            <div class="flex justify-between">
                <span class="text-gray-600">Harga Kue Dasar:</span>
                <span class="font-semibold">Rp {{ number_format($order->activePriceOffer->cake_price, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Biaya Ornamen & Custom:</span>
                <span class="font-semibold">Rp {{ number_format($order->activePriceOffer->ornament_cost, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between border-t pt-2 font-bold text-base text-berry">
                <span>Total Harga:</span>
                <span>Rp {{ number_format($order->activePriceOffer->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-xs text-gray-500 italic mb-4">
            * "Persetujuanmu dicatat sebagai kesepakatan. Desain di kue bisa sedikit berbeda dari gambar referensi."
        </div>

        <div class="flex items-center space-x-3">
            <form action="{{ route('customer.orders.accept-price', $order) }}" method="POST">
                @csrf
                <button type="submit" class="bg-berry hover:bg-berrydark text-white px-6 py-2.5 rounded-xl font-bold text-sm shadow-md transition">
                    <i class="fa-solid fa-check mr-1"></i> Setujui Harga Ini
                </button>
            </form>
            <button type="button" @click="showRejectModal = true" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-medium text-sm transition">
                Tolak Harga
            </button>
        </div>
    </div>
    @endif

    <!-- SIKLUS TINDAKAN 2: TRANSFER & UNGGAH BUKTI DP -->
    @if($order->status === 'waiting_dp')
    <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-6 shadow-sm mb-6">
        <h3 class="text-lg font-serif font-bold text-blue-900 mb-2">Instruksi Pembayaran DP</h3>
        <p class="text-xs text-blue-700 mb-4">Silakan transfer uang muka (DP) agar jadwal pesananmu dapat dikunci dan diproduksi.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="bg-white p-4 rounded-xl border border-blue-100">
                <span class="text-xs text-gray-400 block">Rekening Pembayaran Toko</span>
                <div class="font-bold text-gray-900 text-base mt-1">{{ $settings['bank_name'] }}</div>
                <div class="text-lg font-mono font-bold text-berry tracking-wider my-1 flex items-center justify-between">
                    <span>{{ $settings['bank_account_no'] }}</span>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $settings['bank_account_no'] }}'); alert('Nomor rekening disalin!')" class="text-xs text-gold hover:text-amber-700 underline font-sans">Salin</button>
                </div>
                <div class="text-xs text-gray-600">a.n. {{ $settings['bank_account_holder'] }}</div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-blue-100 flex flex-col justify-between">
                <div>
                    <span class="text-xs text-gray-400 block">Nominal Uang Muka (DP)</span>
                    <div class="text-2xl font-extrabold text-blue-900 mt-1">Rp {{ number_format($settings['dp_amount'], 0, ',', '.') }}</div>
                </div>
                <p class="text-[11px] text-gray-500 mt-2">Batas waktu dihitung sampai bukti DP diunggah.</p>
            </div>
        </div>

        <form action="{{ route('customer.orders.upload-dp', $order) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded-xl border border-blue-100">
            @csrf
            <label class="block text-sm font-semibold text-gray-800 mb-1">Unggah Foto Bukti Transfer</label>
            <p class="text-xs text-gray-500 mb-3">Format JPG, PNG, WEBP, atau PDF (Maksimal 5 MB).</p>
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="file" name="dp_proof" accept="image/*,.pdf" required class="text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-100 file:text-blue-900 border border-gray-200 rounded-xl p-1.5 flex-1">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm shadow-md transition">
                    <i class="fa-solid fa-cloud-arrow-up mr-1"></i> Kirim Bukti DP
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- DETAIL KUE & SPESIFIKASI -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm">
                <h3 class="text-lg font-serif font-bold text-berry border-b pb-3 border-gray-100 mb-4">Rincian Kue & Pesanan</h3>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-xs text-gray-400 block">Kue Dasar</span>
                        <span class="font-bold text-gray-900">{{ $order->cakeBase->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Ukuran & Varian Tinggi</span>
                        <span class="font-bold text-gray-900">{{ $order->cakeSize->name ?? '-' }} ({{ $order->cakeHeight->name ?? '-' }})</span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Desain Dipilih</span>
                        <span class="font-semibold text-gray-800">{{ $order->designSample ? $order->designSample->name : 'Desain Custom Sendiri' }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Angka Lilin</span>
                        <span class="font-semibold text-gray-800">{{ $order->candle_number ?: 'Tanpa lilin' }}</span>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-400 block">Tulisan di Atas Kue</span>
                        <span class="font-bold text-berry text-base">"{{ $order->text_on_cake ?: '-' }}"</span>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-400 block">Catatan Pelanggan</span>
                        <p class="text-gray-700 bg-gray-50 p-3 rounded-xl border border-gray-100 mt-1">{{ $order->customer_note ?: 'Tidak ada catatan khusus.' }}</p>
                    </div>
                </div>

                @if($order->references->isNotEmpty())
                <div class="mt-6 border-t pt-4">
                    <span class="text-xs text-gray-400 block mb-2">Foto Referensi Desain</span>
                    <div class="flex flex-wrap gap-3">
                        @foreach($order->references as $ref)
                        <a href="{{ route('private.reference', $ref) }}" target="_blank" class="border border-rose-200 rounded-xl p-2 hover:bg-rose-50 flex items-center space-x-2 text-xs text-berry font-medium">
                            <i class="fa-solid fa-image"></i>
                            <span>{{ $ref->caption ?: 'Lihat Foto' }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Riwayat Status & Kesepakatan -->
            <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm">
                <h3 class="text-lg font-serif font-bold text-berry border-b pb-3 border-gray-100 mb-4">Linimasa Riwayat Pesanan</h3>
                <div class="space-y-4">
                    @foreach($order->statusLogs as $log)
                    <div class="flex items-start space-x-3 text-sm">
                        <div class="w-2.5 h-2.5 rounded-full bg-berry mt-1.5"></div>
                        <div>
                            <span class="text-xs text-gray-400">{{ $log->created_at->format('d/m/Y H:i') }} WIB</span>
                            <p class="font-medium text-gray-800">{{ $log->note }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Jadwal & Pembayaran -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm space-y-4">
                <h3 class="text-lg font-serif font-bold text-berry border-b pb-3 border-gray-100">Jadwal & Pengambilan</h3>
                <div>
                    <span class="text-xs text-gray-400 block">Tanggal Ambil</span>
                    <span class="text-lg font-bold text-gray-900">{{ $order->pickup_date->translatedFormat('d F Y') }}</span>
                </div>
                <div>
                    <span class="text-xs text-gray-400 block">Jam</span>
                    <span class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }} WIB</span>
                </div>
                <div>
                    <span class="text-xs text-gray-400 block">Metode</span>
                    <span class="font-bold text-berry capitalize">{{ $order->method === 'delivery' ? 'Diantar ke Alamat' : 'Ambil Sendiri di Toko' }}</span>
                </div>
                @if($order->method === 'delivery')
                <div>
                    <span class="text-xs text-gray-400 block">Alamat Tujuan</span>
                    <p class="text-xs text-gray-700 bg-gray-50 p-2.5 rounded-xl border border-gray-100 mt-1">{{ $order->delivery_address }}</p>
                </div>
                @endif
            </div>

            <!-- Ringkasan Biaya -->
            <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm space-y-3">
                <h3 class="text-lg font-serif font-bold text-berry border-b pb-3 border-gray-100">Ringkasan Biaya</h3>
                @if($order->activePriceOffer)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Harga Kue:</span>
                        <span class="font-semibold">Rp {{ number_format($order->activePriceOffer->cake_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Ornamen & Custom:</span>
                        <span class="font-semibold">Rp {{ number_format($order->activePriceOffer->ornament_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-gray-900 border-t pt-2">
                        <span>Total:</span>
                        <span class="text-berry">Rp {{ number_format($order->activePriceOffer->total, 0, ',', '.') }}</span>
                    </div>
                    @if($order->dpPayment)
                    <div class="flex justify-between text-xs text-emerald-700 border-t pt-2">
                        <span>DP Dibayar:</span>
                        <span class="font-semibold">Rp {{ number_format($order->dpPayment->amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold text-gray-800">
                        <span>Sisa Pelunasan:</span>
                        <span>Rp {{ number_format(max(0, $order->activePriceOffer->total - $order->dpPayment->amount), 0, ',', '.') }}</span>
                    </div>
                    @endif
                @else
                    <p class="text-xs text-gray-500 italic">Harga belum ditetapkan oleh admin toko.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Tolak Harga -->
    <div x-show="showRejectModal" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-xl">
            <h3 class="text-lg font-serif font-bold text-gray-900 mb-2">Konfirmasi Tolak Harga</h3>
            <p class="text-xs text-gray-600 mb-4">Apakah kamu yakin ingin menolak harga ini? Menolak harga akan membatalkan pesanan ini dan kamu dapat membuat pesanan baru kapan saja.</p>
            <div class="flex justify-end space-x-3">
                <button type="button" @click="showRejectModal = false" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-xl">Batal</button>
                <form action="{{ route('customer.orders.reject-price', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 text-xs font-bold rounded-xl shadow-sm">
                        Ya, Tolak & Batalkan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
