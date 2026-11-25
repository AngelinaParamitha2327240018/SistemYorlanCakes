@extends('layouts.yorlan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="orderWizard()">
    <div class="mb-8">
        <h1 class="text-3xl font-serif font-bold text-berry">Pesan Custom Cake</h1>
        <p class="text-gray-600 mt-1">Buat momen bahagiamu makin manis dengan kue spesial buatan Yorlan Cakes.</p>
    </div>

    <!-- Progress Steps Bar -->
    <div class="mb-8 bg-white p-4 rounded-2xl shadow-sm border border-rose-100 flex items-center justify-between overflow-x-auto">
        <div class="flex items-center space-x-2" :class="step >= 1 ? 'text-berry font-bold' : 'text-gray-400'">
            <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm" :class="step >= 1 ? 'bg-berry text-white' : 'bg-gray-100'">1</span>
            <span class="text-sm hidden sm:inline">Kue & Ukuran</span>
        </div>
        <div class="h-0.5 w-12 bg-gray-200" :class="step >= 2 ? 'bg-berry' : ''"></div>
        <div class="flex items-center space-x-2" :class="step >= 2 ? 'text-berry font-bold' : 'text-gray-400'">
            <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm" :class="step >= 2 ? 'bg-berry text-white' : 'bg-gray-100'">2</span>
            <span class="text-sm hidden sm:inline">Desain & Ucapan</span>
        </div>
        <div class="h-0.5 w-12 bg-gray-200" :class="step >= 3 ? 'bg-berry' : ''"></div>
        <div class="flex items-center space-x-2" :class="step >= 3 ? 'text-berry font-bold' : 'text-gray-400'">
            <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm" :class="step >= 3 ? 'bg-berry text-white' : 'bg-gray-100'">3</span>
            <span class="text-sm hidden sm:inline">Jadwal & Pengambilan</span>
        </div>
    </div>

    <form action="{{ route('customer.orders.store') }}" method="POST" enctype="multipart/form-data" @submit="submitOrder">
        @csrf
        <input type="hidden" name="idempotency_key" value="{{ Str::uuid()->toString() }}">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Form Steps -->
            <div class="lg:col-span-2 space-y-6">

                <!-- STEP 1: BASIS KUE, UKURAN, TINGGI -->
                <div x-show="step === 1" class="bg-white p-6 rounded-2xl shadow-sm border border-rose-100 space-y-6">
                    <div>
                        <h2 class="text-xl font-serif font-bold text-berry mb-3">1. Pilih Basis Kue</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @foreach($cakeBases as $base)
                            <label class="cursor-pointer border-2 rounded-2xl p-4 flex flex-col justify-between transition hover:border-gold"
                                   :class="selectedBaseId == {{ $base->id }} ? 'border-berry bg-rose-50/50 shadow-sm' : 'border-gray-200'">
                                <input type="radio" name="cake_base_id" value="{{ $base->id }}" class="hidden" 
                                       @change="selectBase({{ $base->id }}, '{{ $base->name }}')">
                                <div>
                                    <div class="font-bold text-gray-900">{{ $base->name }}</div>
                                    <p class="text-xs text-gray-500 mt-1">{{ $base->description }}</p>
                                </div>
                                <div class="mt-4 flex items-center text-xs text-berry font-semibold">
                                    <span x-show="selectedBaseId == {{ $base->id }}"><i class="fa-solid fa-circle-check text-berry mr-1"></i> Terpilih</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h2 class="text-xl font-serif font-bold text-berry mb-3">2. Pilih Ukuran Kue</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @foreach($cakeSizes as $size)
                            <label class="cursor-pointer border-2 rounded-2xl p-4 transition hover:border-gold"
                                   :class="selectedSizeId == {{ $size->id }} ? 'border-berry bg-rose-50/50 shadow-sm' : 'border-gray-200'">
                                <input type="radio" name="cake_size_id" value="{{ $size->id }}" class="hidden" 
                                       @change="selectSize({{ $size->id }}, '{{ $size->name }}')">
                                <div class="font-bold text-gray-900">{{ $size->name }}</div>
                                <div class="text-xs text-gray-500 mt-1">Diameter {{ $size->diameter_cm }} cm</div>
                                <div class="mt-2 text-xs font-semibold text-amber-800">
                                    Estimasi: <span x-text="getPriceLabel({{ $size->id }})"></span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h2 class="text-xl font-serif font-bold text-berry mb-3">3. Pilih Varian Tinggi / Layer</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($cakeHeights as $height)
                            <label class="cursor-pointer border-2 rounded-2xl p-4 transition hover:border-gold"
                                   :class="selectedHeightId == {{ $height->id }} ? 'border-berry bg-rose-50/50 shadow-sm' : 'border-gray-200'">
                                <input type="radio" name="cake_height_id" value="{{ $height->id }}" class="hidden" 
                                       @change="selectHeight({{ $height->id }}, '{{ $height->name }}', {{ $height->extra_cost }})">
                                <div class="font-bold text-gray-900">{{ $height->name }}</div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $height->extra_cost > 0 ? '+ Rp ' . number_format($height->extra_cost, 0, ',', '.') : 'Harga standar' }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="button" @click="nextStep(2)" :disabled="!canGoStep2"
                                class="bg-berry hover:bg-berrydark disabled:opacity-50 text-white px-6 py-2.5 rounded-xl font-semibold shadow-md transition">
                            Lanjut: Desain & Ucapan <i class="fa-solid fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: DESAIN & UCAPAN -->
                <div x-show="step === 2" class="bg-white p-6 rounded-2xl shadow-sm border border-rose-100 space-y-6">
                    <div>
                        <h2 class="text-xl font-serif font-bold text-berry mb-2">Pilih Contoh Desain (Opsional)</h2>
                        <p class="text-xs text-gray-500 mb-4">Pilih dari katalog inspirasi kami atau kosongkan jika punya desain sendiri.</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <label class="cursor-pointer border-2 rounded-xl p-3 text-center transition"
                                   :class="selectedDesignId === null ? 'border-berry bg-rose-50/50' : 'border-gray-200'">
                                <input type="radio" name="design_sample_id" value="" class="hidden" @change="selectedDesignId = null; selectedDesignName = 'Desain Custom Sendiri'">
                                <div class="w-12 h-12 mx-auto rounded-full bg-gray-100 flex items-center justify-center text-gray-400 mb-2">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                                </div>
                                <div class="text-xs font-bold text-gray-800">Custom Sendiri</div>
                            </label>
                            @foreach($designSamples as $design)
                            <label class="cursor-pointer border-2 rounded-xl p-3 text-center transition hover:border-gold"
                                   :class="selectedDesignId == {{ $design->id }} ? 'border-berry bg-rose-50/50' : 'border-gray-200'">
                                <input type="radio" name="design_sample_id" value="{{ $design->id }}" class="hidden" 
                                       @change="selectedDesignId = {{ $design->id }}; selectedDesignName = '{{ $design->name }}'">
                                <div class="w-12 h-12 mx-auto rounded-full bg-rose-100 text-berry flex items-center justify-center mb-2">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                                <div class="text-xs font-bold text-gray-800 line-clamp-1">{{ $design->name }}</div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h2 class="text-xl font-serif font-bold text-berry mb-2">Unggah Foto Referensi (Maks 5 Berkas)</h2>
                        <p class="text-xs text-gray-500 mb-3">Kirim gambar contoh kue atau sketsa ide yang kamu inginkan (JPG, PNG, WEBP maks 5 MB per foto).</p>
                        <input type="file" name="references[]" multiple accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-rose-50 file:text-berry hover:file:bg-rose-100 border border-gray-200 rounded-xl p-2">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-1">Tulisan di Atas Kue</label>
                            <input type="text" name="text_on_cake" x-model="textOnCake" placeholder="Contoh: Happy Birthday Sarah ke-20" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-1">Angka Lilin (Opsional)</label>
                            <input type="text" name="candle_number" x-model="candleNumber" placeholder="Contoh: 20 atau kosongkan" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-1">Catatan Khusus untuk Tim Toko</label>
                        <textarea name="customer_note" x-model="customerNote" rows="2" placeholder="Sebutkan nuansa warna, tema ornamen, atau pesan khusus..." class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none"></textarea>
                    </div>

                    <div class="flex justify-between pt-4">
                        <button type="button" @click="step = 1" class="text-gray-600 hover:text-gray-800 px-4 py-2 font-medium">
                            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
                        </button>
                        <button type="button" @click="step = 3" class="bg-berry hover:bg-berrydark text-white px-6 py-2.5 rounded-xl font-semibold shadow-md transition">
                            Lanjut: Jadwal & Lokasi <i class="fa-solid fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: JADWAL & LOKASI -->
                <div x-show="step === 3" class="bg-white p-6 rounded-2xl shadow-sm border border-rose-100 space-y-6">
                    <div>
                        <h2 class="text-xl font-serif font-bold text-berry mb-1">Pilih Tanggal Pengambilan (Kalender Kuota 14 Hari)</h2>
                        <p class="text-xs text-amber-700 mb-3 bg-amber-50 p-2.5 rounded-xl border border-amber-200">
                            <i class="fa-solid fa-circle-info mr-1"></i> Pemesanan minimal <strong>H-{{ $minLeadDays }}</strong> agar tim kami dapat menyiapkan bahan segar & dekorasi terbaik.
                        </p>

                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2">
                            @foreach($calendarQuota as $day)
                            <div class="border rounded-xl p-2.5 text-center text-xs flex flex-col justify-between transition
                                 {{ $day['is_below_lead'] ? 'bg-gray-100 border-gray-200 text-gray-400 cursor-not-allowed opacity-60' : '' }}
                                 {{ $day['is_full'] ? 'bg-rose-50 border-rose-200 text-rose-500 cursor-not-allowed' : '' }}
                                 {{ $day['is_selectable'] ? 'hover:border-gold cursor-pointer bg-white' : '' }}"
                                 :class="selectedDate === '{{ $day['date'] }}' ? 'ring-2 ring-berry border-berry bg-rose-50 font-bold' : ''"
                                 @if($day['is_selectable'])
                                 @click="selectedDate = '{{ $day['date'] }}'; selectedDateFormatted = '{{ $day['formatted_date'] }}'"
                                 @endif>
                                <div class="font-bold text-gray-700">{{ $day['day_name'] }}</div>
                                <div class="text-sm font-extrabold my-1 text-gray-900">{{ \Carbon\Carbon::parse($day['date'])->format('d/m') }}</div>
                                <div>
                                    @if($day['is_below_lead'])
                                        <span class="text-[9px] bg-gray-200 text-gray-600 px-1 py-0.5 rounded">H-{{ $minLeadDays }}</span>
                                    @elseif($day['is_full'])
                                        <span class="text-[9px] bg-rose-200 text-rose-800 font-bold px-1.5 py-0.5 rounded">Penuh</span>
                                    @else
                                        <span class="text-[9px] text-emerald-700 bg-emerald-50 px-1 py-0.5 rounded font-medium">Sisa {{ $day['remaining'] }}p</span>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <input type="hidden" name="pickup_date" :value="selectedDate" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-1">Jam Pengambilan / Jam Kirim Siap</label>
                            <input type="time" name="pickup_time" x-model="pickupTime" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-1">Metode Penerimaan</label>
                            <select name="method" x-model="method" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
                                <option value="pickup">Ambil Sendiri di Toko (Jl. Mayor Ruslan No. 45)</option>
                                <option value="delivery">Diantar ke Alamat Tujuan</option>
                            </select>
                        </div>
                    </div>

                    <div x-show="method === 'delivery'" class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-800 mb-1">Alamat Lengkap Pengiriman</label>
                        <textarea name="delivery_address" x-model="deliveryAddress" rows="2" placeholder="Nama jalan, nomor rumah, kelurahan, dan patokan alamat..." class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-berry focus:outline-none"></textarea>
                    </div>

                    <div class="flex justify-between pt-4">
                        <button type="button" @click="step = 2" class="text-gray-600 hover:text-gray-800 px-4 py-2 font-medium">
                            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
                        </button>
                    </div>
                </div>

            </div>

            <!-- Right Sticky Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-2xl shadow-md border border-rose-100 sticky top-24 space-y-4">
                    <h3 class="text-lg font-serif font-bold text-berry border-b pb-3 border-rose-100">Ringkasan Pesananmu</h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Basis Kue:</span>
                            <span class="font-semibold text-gray-900" x-text="selectedBaseName || '- Belum dipilih -'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Ukuran:</span>
                            <span class="font-semibold text-gray-900" x-text="selectedSizeName || '- Belum dipilih -'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tinggi:</span>
                            <span class="font-semibold text-gray-900" x-text="selectedHeightName || '- Belum dipilih -'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Desain:</span>
                            <span class="font-semibold text-gray-900 line-clamp-1" x-text="selectedDesignName"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal Ambil:</span>
                            <span class="font-semibold text-berry" x-text="selectedDateFormatted || '- Belum dipilih -'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Jam:</span>
                            <span class="font-semibold text-gray-900" x-text="pickupTime ? pickupTime + ' WIB' : '-'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Metode:</span>
                            <span class="font-semibold text-gray-900 capitalize" x-text="method === 'delivery' ? 'Diantar' : 'Ambil Sendiri'"></span>
                        </div>
                    </div>

                    <div class="border-t border-rose-100 pt-3">
                        <div class="text-xs text-amber-800 bg-amber-50 p-2.5 rounded-xl border border-amber-200">
                            <strong>Catatan Harga:</strong> Harga akhir kue dan ornamen akan ditentukan oleh tim toko setelah melihat detail desainmu.
                        </div>
                    </div>

                    <button type="submit" :disabled="!canSubmit || isSubmitting"
                            class="w-full bg-berry hover:bg-berrydark disabled:opacity-50 text-white py-3 rounded-xl font-bold shadow-md transition flex items-center justify-center space-x-2">
                        <span x-show="!isSubmitting">Ajukan Pesanan Sekarang</span>
                        <span x-show="isSubmitting"><i class="fa-solid fa-spinner fa-spin mr-1"></i> Mengirim...</span>
                    </button>
                    <p class="text-[11px] text-gray-400 text-center">Data pesananmu akan langsung kami tinjau secepatnya.</p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function orderWizard() {
        const basePrices = @json($basePrices);
        return {
            step: 1,
            selectedBaseId: null,
            selectedBaseName: '',
            selectedSizeId: null,
            selectedSizeName: '',
            selectedHeightId: null,
            selectedHeightName: '',
            selectedHeightExtra: 0,
            selectedDesignId: null,
            selectedDesignName: 'Desain Custom Sendiri',
            textOnCake: '',
            candleNumber: '',
            customerNote: '',
            selectedDate: '',
            selectedDateFormatted: '',
            pickupTime: '10:00',
            method: 'pickup',
            deliveryAddress: '',
            isSubmitting: false,

            selectBase(id, name) {
                this.selectedBaseId = id;
                this.selectedBaseName = name;
            },
            selectSize(id, name) {
                this.selectedSizeId = id;
                this.selectedSizeName = name;
            },
            selectHeight(id, name, extra) {
                this.selectedHeightId = id;
                this.selectedHeightName = name;
                this.selectedHeightExtra = extra;
            },
            getPriceLabel(sizeId) {
                if (!this.selectedBaseId) return 'Pilih basis kue dulu';
                const item = basePrices.find(p => p.cake_base_id == this.selectedBaseId && p.cake_size_id == sizeId);
                return item ? 'Mulai Rp ' + new Intl.NumberFormat('id-ID').format(item.price) : '-';
            },
            get canGoStep2() {
                return this.selectedBaseId && this.selectedSizeId && this.selectedHeightId;
            },
            get canSubmit() {
                if (!this.canGoStep2 || !this.selectedDate || !this.pickupTime) return false;
                if (this.method === 'delivery' && !this.deliveryAddress) return false;
                return true;
            },
            nextStep(s) {
                this.step = s;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            submitOrder(e) {
                this.isSubmitting = true;
            }
        }
    }
</script>
@endsection
