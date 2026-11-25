@extends('layouts.yorlan')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ showPriceModal: false, showVerifyModal: false, showRejectDpModal: false, showEditModal: false }">
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-gray-500 hover:text-berry flex items-center mb-2">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Daftar Pesanan
            </a>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-serif font-bold text-berry">Pesanan #{{ $order->order_no }}</h1>
                @if($order->changes->isNotEmpty())
                    <span class="bg-red-500 text-white font-extrabold text-[11px] px-2.5 py-0.5 rounded-full uppercase tracking-wider shadow-sm animate-pulse">
                        [DIUBAH]
                    </span>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($order->status === 'waiting_price')
                <button type="button" @click="showPriceModal = true" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm">
                    <i class="fa-solid fa-tag mr-1"></i> Input Harga & Poin
                </button>
            @endif

            @if($order->status === 'waiting_dp_verification')
                <button type="button" @click="showVerifyModal = true" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm">
                    <i class="fa-solid fa-check mr-1"></i> Verifikasi DP & Jadwalkan
                </button>
                <button type="button" @click="showRejectDpModal = true" class="bg-rose-100 hover:bg-rose-200 text-rose-700 px-4 py-2 rounded-xl text-xs font-bold">
                    Tolak Bukti DP
                </button>
            @endif

            @if($order->status === 'in_production')
                @if(!$order->decor_final_stage)
                    <button type="button" @click="showEditModal = true" class="bg-amber-100 hover:bg-amber-200 text-amber-800 px-3 py-2 rounded-xl text-xs font-bold">
                        <i class="fa-solid fa-pen mr-1"></i> Ubah Pesanan Setelah DP
                    </button>
                    <form action="{{ route('admin.orders.decor-final', $order) }}" method="POST" onsubmit="return confirm('Kunci perubahan pesanan untuk tahap dekorasi akhir?')">
                        @csrf
                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded-xl text-xs font-bold shadow-sm">
                            <i class="fa-solid fa-lock mr-1"></i> Tandai Dekorasi Akhir
                        </button>
                    </form>
                @endif

                <form action="{{ route('admin.orders.mark-ready', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-berry hover:bg-berrydark text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm">
                        <i class="fa-solid fa-box mr-1"></i> Tandai Siap Diambil / Diantar
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Rincian Pesanan & Pelanggan -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm">
                <h3 class="text-base font-serif font-bold text-berry border-b pb-3 mb-4">Informasi Spesifikasi Kue</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-xs text-gray-400 block">Kue Dasar</span>
                        <span class="font-bold text-gray-900">{{ $order->cakeBase->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Ukuran & Tinggi</span>
                        <span class="font-bold text-gray-900">{{ $order->cakeSize->name ?? '-' }} ({{ $order->cakeHeight->name ?? '-' }})</span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Desain Dipilih</span>
                        <span class="font-semibold text-gray-800">{{ $order->designSample ? $order->designSample->name : 'Desain Custom Sendiri' }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Angka Lilin</span>
                        <span class="font-semibold text-gray-800">{{ $order->candle_number ?: '-' }}</span>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-400 block">Tulisan di Atas Kue</span>
                        <span class="font-bold text-berry text-base">"{{ $order->text_on_cake ?: '-' }}"</span>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs text-gray-400 block">Catatan Pelanggan</span>
                        <p class="text-xs text-gray-700 bg-gray-50 p-2.5 rounded-xl border border-gray-100 mt-1">{{ $order->customer_note ?: '-' }}</p>
                    </div>
                </div>

                @if($order->references->isNotEmpty())
                <div class="mt-4 border-t pt-3">
                    <span class="text-xs text-gray-400 block mb-2">Foto Referensi Desain</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach($order->references as $ref)
                        <a href="{{ route('private.reference', $ref) }}" target="_blank" class="border border-rose-200 text-berry px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-rose-50 flex items-center space-x-1">
                            <i class="fa-solid fa-paperclip"></i>
                            <span>{{ $ref->caption ?: 'Lihat Berkas' }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Riwayat Perubahan Setelah DP (Jika Ada) -->
            @if($order->changes->isNotEmpty())
            <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-5 shadow-sm">
                <h3 class="text-sm font-bold text-red-800 uppercase tracking-wider mb-2 flex items-center">
                    <i class="fa-solid fa-triangle-exclamation mr-1.5"></i> Riwayat Perubahan Pesanan Setelah DP [DIUBAH]
                </h3>
                <div class="space-y-3">
                    @foreach($order->changes as $change)
                    <div class="bg-white p-3 rounded-xl border border-red-100 text-xs">
                        <div class="flex justify-between font-semibold text-gray-900 mb-1">
                            <span>{{ $change->summary }}</span>
                            <span class="text-gray-400">{{ $change->changed_at->format('d/m/Y H:i') }} WIB</span>
                        </div>
                        <div class="text-[11px] text-gray-500">Oleh: {{ $change->changer->name ?? 'Admin' }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Riwayat Status & Kesepakatan -->
            <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm">
                <h3 class="text-base font-serif font-bold text-berry border-b pb-3 mb-4">Linimasa Riwayat Audit</h3>
                <div class="space-y-3">
                    @foreach($order->statusLogs as $log)
                    <div class="flex items-start space-x-2 text-xs">
                        <div class="w-2 h-2 rounded-full bg-berry mt-1"></div>
                        <div>
                            <span class="text-gray-400">{{ $log->created_at->format('d/m/Y H:i') }} &bull; {{ $log->actor ? $log->actor->name : 'Sistem Otomatis' }}</span>
                            <p class="font-medium text-gray-800">{{ $log->note }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Detail Pelanggan, Pembayaran & Bukti DP -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm space-y-3 text-sm">
                <h3 class="text-base font-serif font-bold text-berry border-b pb-3">Pelanggan & Pengiriman</h3>
                <div>
                    <span class="text-xs text-gray-400 block">Nama Pelanggan</span>
                    <span class="font-bold text-gray-900">{{ $order->user->name ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-xs text-gray-400 block">Nomor WhatsApp</span>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->user->whatsapp ?? '') }}" target="_blank" class="text-emerald-600 font-semibold hover:underline">
                        <i class="fa-brands fa-whatsapp"></i> {{ $order->user->whatsapp ?? '-' }}
                    </a>
                </div>
                <div>
                    <span class="text-xs text-gray-400 block">Jadwal Ambil / Kirim</span>
                    <span class="font-bold text-berry">{{ $order->pickup_date->translatedFormat('d F Y') }}</span>
                    <span class="text-xs text-gray-600 block">{{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }} WIB ({{ $order->method === 'delivery' ? 'Diantar' : 'Ambil di Toko' }})</span>
                </div>
                @if($order->method === 'delivery')
                <div>
                    <span class="text-xs text-gray-400 block">Alamat Kirim</span>
                    <p class="text-xs text-gray-700 bg-gray-50 p-2 rounded-lg border border-gray-100 mt-1">{{ $order->delivery_address }}</p>
                </div>
                @endif
            </div>

            <!-- Detail Biaya & DP -->
            <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm space-y-3 text-sm">
                <h3 class="text-base font-serif font-bold text-berry border-b pb-3">Penetapan Biaya & DP</h3>
                @if($order->activePriceOffer)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Harga Kue:</span>
                        <span class="font-semibold">Rp {{ number_format($order->activePriceOffer->cake_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ornamen & Custom:</span>
                        <span class="font-semibold">Rp {{ number_format($order->activePriceOffer->ornament_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-berry border-t pt-2">
                        <span>Total:</span>
                        <span>Rp {{ number_format($order->activePriceOffer->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-xs text-gray-400">Poin Kerumitan: <strong>{{ $order->activePriceOffer->complexity_points }} Poin</strong></div>
                @else
                    <p class="text-xs text-amber-700 bg-amber-50 p-2.5 rounded-xl border border-amber-200">
                        Harga belum ditetapkan. Klik tombol "Input Harga & Poin" di atas.
                    </p>
                @endif

                @if($order->dpPayment)
                <div class="border-t pt-3">
                    <span class="text-xs text-gray-400 block mb-1">Bukti Transfer DP (Rp {{ number_format($order->dpPayment->amount, 0, ',', '.') }})</span>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase px-2 py-0.5 rounded {{ $order->dpPayment->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : 'bg-cyan-100 text-cyan-800' }}">
                            {{ $order->dpPayment->status }}
                        </span>
                        <a href="{{ route('private.proof', $order->dpPayment) }}" target="_blank" class="text-xs text-berry font-bold hover:underline">
                            <i class="fa-solid fa-file-image"></i> Buka Bukti DP
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Input Harga -->
    <div x-show="showPriceModal" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-xl">
            <h3 class="text-lg font-serif font-bold text-berry mb-3">Tetapkan Harga & Poin Kerumitan</h3>
            <form action="{{ route('admin.orders.set-price', $order) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Harga Kue Dasar (Rp)</label>
                    <input type="number" name="cake_price" required min="0" placeholder="Contoh: 250000" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Biaya Ornamen & Custom (Rp)</label>
                    <input type="number" name="ornament_cost" required min="0" placeholder="Contoh: 40000" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Poin Kerumitan Produksi</label>
                    <select name="complexity_points" required class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                        <option value="1">1 Poin (Sederhana)</option>
                        <option value="2">2 Poin (Sedang)</option>
                        <option value="3">3 Poin (Rumit)</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" @click="showPriceModal = false" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-xl">Batal</button>
                    <button type="submit" class="bg-berry hover:bg-berrydark text-white px-5 py-2 text-xs font-bold rounded-xl shadow-md">Kirim Penawaran Harga</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Verifikasi DP -->
    <div x-show="showVerifyModal" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-xl">
            <h3 class="text-lg font-serif font-bold text-gray-900 mb-2">Verifikasi Pembayaran DP</h3>
            <p class="text-xs text-gray-600 mb-4">Pastikan transfer DP sebesar Rp 100.000 telah masuk ke rekening toko. Verifikasi akan memasukkan pesanan ini ke lembar rekapitulasi dapur.</p>
            <div class="flex justify-end space-x-3">
                <button type="button" @click="showVerifyModal = false" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-xl">Batal</button>
                <form action="{{ route('admin.orders.verify-dp', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 text-xs font-bold rounded-xl shadow-sm">
                        Ya, Verifikasi & Masukkan ke Rekap
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tolak DP -->
    <div x-show="showRejectDpModal" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-xl">
            <h3 class="text-lg font-serif font-bold text-gray-900 mb-2">Tolak Bukti Pembayaran DP</h3>
            <form action="{{ route('admin.orders.reject-dp', $order) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Penolakan</label>
                    <textarea name="reject_reason" required rows="3" placeholder="Contoh: Bukti transfer tidak jelas / mutasi bank belum masuk..." class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none"></textarea>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="showRejectDpModal = false" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-xl">Batal</button>
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 text-xs font-bold rounded-xl shadow-md">Tolak Bukti</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ubah Pesanan Setelah DP -->
    <div x-show="showEditModal" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 max-w-lg w-full shadow-xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-serif font-bold text-berry mb-2">Ubah Pesanan Setelah DP</h3>
            <p class="text-xs text-gray-500 mb-4">Setiap perubahan akan dicatat ke riwayat dan otomatis menandai pesanan dengan label <strong>[DIUBAH]</strong> pada rekapitulasi dapur.</p>

            <form action="{{ route('admin.orders.update-after-dp', $order) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Ringkasan Perubahan (Wajib)</label>
                    <input type="text" name="summary" required placeholder="Contoh: Ubah jam pengambilan & koreksi nama di tulisan kue" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tulisan di Atas Kue</label>
                    <input type="text" name="text_on_cake" value="{{ $order->text_on_cake }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Angka Lilin</label>
                    <input type="text" name="candle_number" value="{{ $order->candle_number }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jam Ambil</label>
                    <input type="time" name="pickup_time" value="{{ $order->pickup_time }}" required class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Metode</label>
                    <select name="method" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                        <option value="pickup" {{ $order->method === 'pickup' ? 'selected' : '' }}>Ambil di Toko</option>
                        <option value="delivery" {{ $order->method === 'delivery' ? 'selected' : '' }}>Diantar ke Alamat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Antar (Bila Diantar)</label>
                    <textarea name="delivery_address" rows="2" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none">{{ $order->delivery_address }}</textarea>
                </div>
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" @click="showEditModal = false" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-xl">Batal</button>
                    <button type="submit" class="bg-berry hover:bg-berrydark text-white px-5 py-2 text-xs font-bold rounded-xl shadow-md">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
