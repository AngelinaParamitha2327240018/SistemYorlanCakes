@extends('layouts.customer')

@section('title', 'Pesan Custom Cake')

@section('content')
<div class="max-w-4xl mx-auto space-y-8" x-data="orderWizard()">

    <!-- Header Judul -->
    <div class="text-center space-y-2">
        <h2 class="text-3xl font-extrabold text-amber-950">Rancang & Pesan Custom Cake Impianmu</h2>
        <p class="text-sm text-gray-600 max-w-xl mx-auto">
            Pilih kue dasar favorit, tentukan ukuran dan desain, lalu tentukan jadwal pengambilan. Tim Yorlan Cakes siap mewujudkan momen spesial Anda.
        </p>
    </div>

    <!-- Wizard Stepper Indicator -->
    <div class="flex items-center justify-between max-w-md mx-auto">
        <div class="flex items-center space-x-2">
            <div :class="step >= 1 ? 'bg-amber-600 text-white' : 'bg-gray-200 text-gray-500'" class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shadow-sm">1</div>
            <span class="text-xs font-bold text-gray-700 hidden sm:inline">Pilih Kue</span>
        </div>
        <div class="flex-1 h-0.5 mx-2 bg-gray-200">
            <div class="h-full bg-amber-600 transition-all duration-300" :style="'width: ' + ((step - 1) / 2 * 100) + '%'"></div>
        </div>
        <div class="flex items-center space-x-2">
            <div :class="step >= 2 ? 'bg-amber-600 text-white' : 'bg-gray-200 text-gray-500'" class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shadow-sm">2</div>
            <span class="text-xs font-bold text-gray-700 hidden sm:inline">Detail Pesanan</span>
        </div>
        <div class="flex-1 h-0.5 mx-2 bg-gray-200"></div>
        <div class="flex items-center space-x-2">
            <div :class="step >= 3 ? 'bg-amber-600 text-white' : 'bg-gray-200 text-gray-500'" class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shadow-sm">3</div>
            <span class="text-xs font-bold text-gray-700 hidden sm:inline">Ringkasan</span>
        </div>
    </div>

    <!-- Form Wizard -->
    <form action="{{ route('customer.order.submit') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-amber-100">
        @csrf

        <!-- LANGKAH 1: PILIH KUE, UKURAN, TINGGI, DESAIN -->
        <div x-show="step === 1" class="space-y-6">
            <h3 class="text-lg font-bold text-gray-900 border-b pb-3 flex items-center">
                <i class="fa-solid fa-cake-candles text-amber-600 mr-2"></i> Langkah 1: Karakteristik & Desain Kue
            </h3>

            <!-- 1. Kue Dasar -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-3">1. Pilih Kue Dasar</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($cakeBases as $base)
                        <label class="border-2 rounded-2xl p-4 cursor-pointer transition flex flex-col justify-between hover:border-amber-400"
                               :class="selectedBaseId == {{ $base->id }} ? 'border-amber-600 bg-amber-50/50 shadow-sm' : 'border-gray-200'">
                            <input type="radio" name="cake_base_id" value="{{ $base->id }}" x-model="selectedBaseId" class="hidden" @change="onBaseChange({{ $base->id }})">
                            <div>
                                <h4 class="font-bold text-sm text-gray-900">{{ $base->name }}</h4>
                                <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $base->description }}</p>
                            </div>
                            <div class="mt-3 text-right">
                                <span class="text-xs font-bold text-amber-700" x-show="selectedBaseId == {{ $base->id }}"><i class="fa-solid fa-circle-check"></i> Dipilih</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- 2. Ukuran Kue -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">2. Pilih Ukuran Kue (Diameter / Porsi)</label>
                <select name="cake_size_id" x-model="selectedSizeId" required class="w-full border rounded-xl px-4 py-2.5 text-sm focus:ring-amber-500">
                    <template x-for="sz in currentSizes" :key="sz.id">
                        <option :value="sz.id" x-text="sz.size_label + ' (Mulai Rp' + Number(sz.base_price).toLocaleString('id-ID') + ')'"></option>
                    </template>
                </select>
            </div>

            <!-- 3. Tinggi Kue -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-3">3. Tinggi / Tingkat Kue</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach($cakeHeights as $h)
                        <label class="border-2 rounded-xl p-3 cursor-pointer text-xs transition"
                               :class="selectedHeightId == {{ $h->id }} ? 'border-amber-600 bg-amber-50 font-bold text-amber-900' : 'border-gray-200 text-gray-700'">
                            <input type="radio" name="cake_height_id" value="{{ $h->id }}" x-model="selectedHeightId" class="hidden">
                            <span>{{ $h->label }}</span>
                            @if($h->extra_price > 0)
                                <span class="block text-[11px] text-amber-700 font-normal mt-0.5">+ Rp{{ number_format($h->extra_price, 0, ',', '.') }}</span>
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- 4. Desain Katalog / Unggah Referensi Sendiri -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">4. Pilihan Desain & Referensi Gambar</label>
                <p class="text-xs text-gray-500 mb-3">Pilih tema desain dari galeri kami atau unggah gambar referensi dari Pinterest / Instagram Anda.</p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
                    <template x-for="des in currentDesigns" :key="des.id">
                        <label class="border-2 rounded-xl p-2.5 cursor-pointer text-xs transition flex flex-col justify-between"
                               :class="selectedDesignId == des.id ? 'border-amber-600 bg-amber-50 font-bold' : 'border-gray-200'">
                            <input type="radio" name="cake_design_id" :value="des.id" x-model="selectedDesignId" class="hidden">
                            <span x-text="des.design_name" class="line-clamp-2"></span>
                            <span class="text-[10px] text-amber-700 mt-2 font-bold" x-show="selectedDesignId == des.id">✓ Tema Dipilih</span>
                        </label>
                    </template>
                </div>

                <div class="border-2 border-dashed border-gray-300 rounded-2xl p-4 bg-gray-50/50">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Unggah Gambar Referensi Sendiri (Opsional):</label>
                    <input type="file" name="reference_image" accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-800 hover:file:bg-amber-200">
                    <p class="text-[11px] text-gray-400 mt-1">Format gambar: JPG, PNG maksimal 3MB.</p>
                </div>
            </div>

            <!-- Tombol Lanjut -->
            <div class="flex justify-end pt-4 border-t">
                <button type="button" @click="step = 2" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition">
                    Lanjut: Detail & Jadwal →
                </button>
            </div>
        </div>

        <!-- LANGKAH 2: DETAIL PESANAN, KUOTA TANGGAL H-2 -->
        <div x-show="step === 2" class="space-y-6" x-cloak>
            <h3 class="text-lg font-bold text-gray-900 border-b pb-3 flex items-center">
                <i class="fa-solid fa-calendar-day text-amber-600 mr-2"></i> Langkah 2: Jadwal Penyerahan & Pesan Khusus
            </h3>

            <!-- Pengecekan Kuota Tanggal H-2 -->
            <div class="bg-amber-50/60 p-4 rounded-2xl border border-amber-200">
                <div class="flex items-center space-x-2 text-xs font-bold text-amber-900 mb-2">
                    <i class="fa-solid fa-circle-info text-amber-600"></i>
                    <span>Kebijakan Kuota Toko: Pemesanan Minimal H-2 (Dua hari sebelum acara).</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Tanggal Acara / Pengambilan</label>
                        <input type="date" name="pickup_date" min="{{ $minDate }}" max="{{ $maxDate }}" x-model="pickupDate" @change="checkQuota()" required class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-amber-500 font-bold text-gray-800">
                        <div x-show="quotaInfo" class="mt-2 text-xs">
                            <span :class="isQuotaFull ? 'text-rose-600 font-black' : 'text-emerald-700 font-bold'" x-text="quotaInfo"></span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Jam Pengambilan / Pengantaran</label>
                        <input type="time" name="pickup_time" x-model="pickupTime" required class="w-full border rounded-xl px-3 py-2 text-sm font-bold text-gray-800">
                        <p class="text-[11px] text-gray-400 mt-1">Operasional toko: 09:00 - 18:00 WIB</p>
                    </div>
                </div>
            </div>

            <!-- Tulisan di Kue & Angka Lilin -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tulisan / Ucapan di Atas Kue</label>
                    <input type="text" name="cake_text" x-model="cakeText" placeholder="Contoh: Happy 17th Birthday Aurel" class="w-full border rounded-xl px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Lilin Angka (Opsional)</label>
                    <input type="text" name="candle_number" x-model="candleNumber" placeholder="Contoh: 17 atau 25" class="w-full border rounded-xl px-3 py-2 text-sm">
                </div>
            </div>

            <!-- Metode Pengambilan (Ambil di toko / Antar) -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Metode Penyerahan</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="border-2 rounded-xl p-3 cursor-pointer text-xs transition"
                           :class="deliveryMethod === 'pickup' ? 'border-amber-600 bg-amber-50 font-bold text-amber-900' : 'border-gray-200 text-gray-700'">
                        <input type="radio" name="delivery_method" value="pickup" x-model="deliveryMethod" class="hidden">
                        <i class="fa-solid fa-store mr-1 text-amber-600"></i> Ambil Sendiri di Toko
                    </label>
                    <label class="border-2 rounded-xl p-3 cursor-pointer text-xs transition"
                           :class="deliveryMethod === 'delivery' ? 'border-amber-600 bg-amber-50 font-bold text-amber-900' : 'border-gray-200 text-gray-700'">
                        <input type="radio" name="delivery_method" value="delivery" x-model="deliveryMethod" class="hidden">
                        <i class="fa-solid fa-motorcycle mr-1 text-amber-600"></i> Diantar Kurir (Ongkir ditanggung pelanggan)
                    </label>
                </div>
            </div>

            <div x-show="deliveryMethod === 'delivery'" class="space-y-1">
                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Lengkap Pengantaran</label>
                <textarea name="delivery_address" x-model="deliveryAddress" rows="2" placeholder="Nama jalan, nomor rumah, kelurahan, patokan..." class="w-full border rounded-xl px-3 py-2 text-xs"></textarea>
            </div>

            <!-- Identitas Kontak Pemesan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pemesan</label>
                    <input type="text" name="customer_name" x-model="customerName" required class="w-full border rounded-xl px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp Aktif</label>
                    <input type="text" name="customer_phone" x-model="customerPhone" required class="w-full border rounded-xl px-3 py-2 text-sm">
                </div>
            </div>

            <!-- Tombol Navigasi -->
            <div class="flex justify-between pt-4 border-t">
                <button type="button" @click="step = 1" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-5 py-2.5 rounded-xl text-sm transition">
                    ← Kembali
                </button>
                <button type="button" @click="step = 3" :disabled="isQuotaFull" class="bg-amber-600 hover:bg-amber-700 disabled:opacity-50 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition">
                    Lanjut: Ringkasan & Konfirmasi →
                </button>
            </div>
        </div>

        <!-- LANGKAH 3: RINGKASAN & SUBMIT -->
        <div x-show="step === 3" class="space-y-6" x-cloak>
            <h3 class="text-lg font-bold text-gray-900 border-b pb-3 flex items-center">
                <i class="fa-solid fa-list-check text-amber-600 mr-2"></i> Langkah 3: Periksa Kembali Rincian Pesanan
            </h3>

            <div class="bg-amber-50/40 rounded-2xl p-5 border border-amber-200 space-y-3 text-sm">
                <div class="grid grid-cols-2 gap-2 pb-3 border-b">
                    <div>
                        <span class="text-xs text-gray-400 block">Nama Pemesan</span>
                        <strong x-text="customerName"></strong>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">WhatsApp</span>
                        <strong x-text="customerPhone"></strong>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 pb-3 border-b">
                    <div>
                        <span class="text-xs text-gray-400 block">Jadwal Tanggal & Jam</span>
                        <strong class="text-amber-900" x-text="pickupDate + ' pukul ' + pickupTime + ' WIB'"></strong>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Metode Penyerahan</span>
                        <strong x-text="deliveryMethod === 'pickup' ? 'Ambil di Toko' : 'Diantar Kurir'"></strong>
                    </div>
                </div>

                <div>
                    <span class="text-xs text-gray-400 block">Tulisan di Kue & Lilin</span>
                    <strong x-text="'\"' + (cakeText || '-') + '\" (Lilin: ' + (candleNumber || '-') + ')'"></strong>
                </div>
            </div>

            <!-- SOP Notifikasi -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-xl text-xs text-blue-900 space-y-1">
                <strong>Alur Selanjutnya Setelah Tombol Kirim Ditekan:</strong>
                <ol class="list-decimal list-inside space-y-0.5 text-blue-800">
                    <li>Tim dapur & admin akan meninjau desain untuk menetapkan harga final kue & ornamen (maks. 4 jam).</li>
                    <li>Anda akan menerima penawaran harga di halaman <strong>"Pesanan Saya"</strong>.</li>
                    <li>Setelah Anda setujui harga, kuota tanggal pesanan Anda otomatis diamankan dan Anda dapat mentransfer DP.</li>
                </ol>
            </div>

            <!-- Tombol Submit Akhir -->
            <div class="flex justify-between pt-4 border-t">
                <button type="button" @click="step = 2" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-5 py-2.5 rounded-xl text-sm transition">
                    ← Ubah Data
                </button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black px-8 py-3 rounded-xl text-sm shadow-lg transition flex items-center space-x-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim Pesanan Custom Cake</span>
                </button>
            </div>
        </div>

    </form>

</div>

<script>
    function orderWizard() {
        const bases = {!! json_encode($cakeBases) !!};
        return {
            step: 1,
            selectedBaseId: bases[0]?.id || 1,
            selectedSizeId: bases[0]?.sizes[0]?.id || null,
            selectedHeightId: 1,
            selectedDesignId: bases[0]?.designs[0]?.id || null,
            pickupDate: '{{ $minDate }}',
            pickupTime: '13:00',
            cakeText: '',
            candleNumber: '',
            deliveryMethod: 'pickup',
            deliveryAddress: '',
            customerName: '{{ auth()->user()->name ?? "" }}',
            customerPhone: '{{ auth()->user()->phone ?? "" }}',
            quotaInfo: '',
            isQuotaFull: false,

            get currentSizes() {
                const b = bases.find(item => item.id == this.selectedBaseId);
                return b ? b.sizes : [];
            },

            get currentDesigns() {
                const b = bases.find(item => item.id == this.selectedBaseId);
                return b ? b.designs : [];
            },

            onBaseChange(baseId) {
                this.selectedBaseId = baseId;
                const b = bases.find(item => item.id == baseId);
                if (b && b.sizes.length > 0) {
                    this.selectedSizeId = b.sizes[0].id;
                }
                if (b && b.designs.length > 0) {
                    this.selectedDesignId = b.designs[0].id;
                }
            },

            async checkQuota() {
                if (!this.pickupDate) return;
                try {
                    const res = await fetch('/api/kuota/' + this.pickupDate);
                    const data = await res.json();
                    if (data.is_full) {
                        this.quotaInfo = '❌ Kuota produksi pada tanggal ini sudah PENUH. Silakan pilih tanggal lain.';
                        this.isQuotaFull = true;
                    } else {
                        this.quotaInfo = '✓ Kuota Tersedia: Masih ada sisa ' + data.remaining + ' poin kapasitas.';
                        this.isQuotaFull = false;
                    }
                } catch(e) {
                    this.quotaInfo = '';
                    this.isQuotaFull = false;
                }
            },

            init() {
                this.checkQuota();
            }
        }
    }
</script>
@endsection
