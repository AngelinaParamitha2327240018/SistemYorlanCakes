@extends('layouts.yorlan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ showOrnamentModal: false, selectedOrderId: null }">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-berry">Rekapitulasi Produksi Dapur</h1>
            <p class="text-gray-600 mt-1">Daftar pesanan dengan DP terverifikasi untuk disiapkan tim dapur & baker.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('admin.recap.index') }}" method="GET" class="flex items-center space-x-2">
                <input type="date" name="date" value="{{ $selected_date }}" onchange="this.form.submit()" class="border border-rose-200 rounded-xl px-3 py-1.5 text-xs text-gray-800 focus:ring-berry focus:outline-none">
            </form>

            <a href="{{ route('admin.recap.print', $selected_date) }}" target="_blank" class="bg-gray-800 hover:bg-black text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-print mr-1"></i> Mode Cetak Dapur
            </a>

            <a href="{{ route('admin.recap.pdf', $selected_date) }}" class="bg-berry hover:bg-berrydark text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-file-pdf mr-1 text-gold"></i> Unduh PDF (A4)
            </a>
        </div>
    </div>

    <!-- Informasi Versi Cetak Terakhir -->
    <div class="bg-white rounded-2xl p-4 border border-rose-100 shadow-sm mb-6 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-600 gap-2">
        <div>
            Tanggal Produksi: <strong class="text-gray-900 text-sm">{{ \Carbon\Carbon::parse($selected_date)->translatedFormat('l, d F Y') }}</strong> &bull; Total Pesanan: <strong>{{ $total_count }}</strong>
        </div>
        <div>
            @if($latest_print)
                Cetak Terakhir: <strong>Versi {{ $latest_print->version }}</strong> ({{ $latest_print->printed_at->format('d/m/Y H:i') }} oleh {{ $latest_print->printer->name ?? 'Admin' }})
            @else
                <span class="text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">Belum pernah dicetak</span>
            @endif
        </div>
    </div>

    <!-- KELOMPOK 1: AMBIL SENDIRI DI TOKO (PICKUP) -->
    <div class="mb-8">
        <div class="bg-amber-100 text-amber-900 font-bold px-4 py-2.5 rounded-xl mb-3 flex items-center justify-between">
            <span><i class="fa-solid fa-store mr-1.5"></i> A. PESANAN AMBIL DI TOKO (PICKUP) &mdash; {{ $pickup_orders->count() }} Pesanan</span>
            <span class="text-xs font-normal">Diurutkan berdasarkan jam pengambilan</span>
        </div>

        @if($pickup_orders->isEmpty())
            <div class="bg-white rounded-xl p-6 text-center text-xs text-gray-400 border border-gray-100">Tidak ada pesanan ambil di toko pada tanggal ini.</div>
        @else
            <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-rose-50/50 text-gray-700 border-b border-rose-100">
                        <tr>
                            <th class="p-3">Jam</th>
                            <th class="p-3">No. Order / Pelanggan</th>
                            <th class="p-3">Basis & Ukuran</th>
                            <th class="p-3">Tulisan & Lilin</th>
                            <th class="p-3">Ornamen yang Perlu Disiapkan</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pickup_orders as $order)
                        <tr class="{{ $order->changes->isNotEmpty() ? 'bg-red-50/30' : '' }}">
                            <td class="p-3 font-bold text-berry whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }} WIB
                            </td>
                            <td class="p-3">
                                <div class="font-bold text-gray-900">{{ $order->order_no }}</div>
                                <div class="text-[11px] text-gray-500">{{ $order->user->name ?? '-' }} ({{ $order->user->whatsapp ?? '-' }})</div>
                                @if($order->changes->isNotEmpty())
                                    <span class="text-[10px] bg-red-600 text-white font-extrabold px-1.5 py-0.5 rounded mt-1 inline-block">[DIUBAH]</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <strong>{{ $order->cakeBase->name ?? '-' }}</strong><br>
                                {{ $order->cakeSize->name ?? '-' }} &bull; {{ $order->cakeHeight->name ?? '-' }}<br>
                                <em class="text-gray-500">{{ $order->designSample ? $order->designSample->name : 'Custom Desain' }}</em>
                            </td>
                            <td class="p-3">
                                <div class="bg-amber-50 p-1.5 rounded font-bold text-gray-900">"{{ $order->text_on_cake ?: '-' }}"</div>
                                <div class="text-[11px] text-gray-500 mt-1">Lilin: <strong>{{ $order->candle_number ?: 'Tanpa lilin' }}</strong></div>
                            </td>
                            <td class="p-3">
                                @foreach($order->ornaments as $orn)
                                    <div class="text-[11px] text-gray-800 flex items-center justify-between mb-1">
                                        <span>&bull; {{ $orn->name }} (x{{ $orn->qty }})</span>
                                        <form action="{{ route('admin.recap.delete-ornament', $orn) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-400 hover:text-rose-600 text-[10px]"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                @endforeach
                                <button type="button" @click="selectedOrderId = {{ $order->id }}; showOrnamentModal = true" class="text-[10px] text-berry font-bold hover:underline mt-1 block">
                                    + Tambah Ornamen
                                </button>
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs text-berry hover:underline">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- KELOMPOK 2: DIANTAR KE ALAMAT (DELIVERY) -->
    <div>
        <div class="bg-purple-100 text-purple-900 font-bold px-4 py-2.5 rounded-xl mb-3 flex items-center justify-between">
            <span><i class="fa-solid fa-truck-fast mr-1.5"></i> B. PESANAN DIANTAR (DELIVERY) &mdash; {{ $delivery_orders->count() }} Pesanan</span>
            <span class="text-xs font-normal">Diurutkan berdasarkan jam pengantaran</span>
        </div>

        @if($delivery_orders->isEmpty())
            <div class="bg-white rounded-xl p-6 text-center text-xs text-gray-400 border border-gray-100">Tidak ada pesanan antar pada tanggal ini.</div>
        @else
            <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-purple-50/50 text-gray-700 border-b border-purple-100">
                        <tr>
                            <th class="p-3">Jam Siap</th>
                            <th class="p-3">No. Order / Pelanggan</th>
                            <th class="p-3">Basis & Ukuran</th>
                            <th class="p-3">Tulisan & Alamat Pengiriman</th>
                            <th class="p-3">Ornamen yang Perlu Disiapkan</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($delivery_orders as $order)
                        <tr class="{{ $order->changes->isNotEmpty() ? 'bg-red-50/30' : '' }}">
                            <td class="p-3 font-bold text-purple-800 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }} WIB
                            </td>
                            <td class="p-3">
                                <div class="font-bold text-gray-900">{{ $order->order_no }}</div>
                                <div class="text-[11px] text-gray-500">{{ $order->user->name ?? '-' }} ({{ $order->user->whatsapp ?? '-' }})</div>
                                @if($order->changes->isNotEmpty())
                                    <span class="text-[10px] bg-red-600 text-white font-extrabold px-1.5 py-0.5 rounded mt-1 inline-block">[DIUBAH]</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <strong>{{ $order->cakeBase->name ?? '-' }}</strong><br>
                                {{ $order->cakeSize->name ?? '-' }} &bull; {{ $order->cakeHeight->name ?? '-' }}
                            </td>
                            <td class="p-3">
                                <div class="bg-amber-50 p-1.5 rounded font-bold text-gray-900">"{{ $order->text_on_cake ?: '-' }}"</div>
                                <div class="text-[11px] text-blue-900 bg-blue-50 p-1.5 rounded mt-1">
                                    <strong>Alamat:</strong> {{ $order->delivery_address }}
                                </div>
                            </td>
                            <td class="p-3">
                                @foreach($order->ornaments as $orn)
                                    <div class="text-[11px] text-gray-800 flex items-center justify-between mb-1">
                                        <span>&bull; {{ $orn->name }} (x{{ $orn->qty }})</span>
                                        <form action="{{ route('admin.recap.delete-ornament', $orn) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-400 hover:text-rose-600 text-[10px]"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                @endforeach
                                <button type="button" @click="selectedOrderId = {{ $order->id }}; showOrnamentModal = true" class="text-[10px] text-berry font-bold hover:underline mt-1 block">
                                    + Tambah Ornamen
                                </button>
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs text-berry hover:underline">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Modal Tambah Ornamen Dapur -->
    <div x-show="showOrnamentModal" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full shadow-xl">
            <h3 class="text-base font-serif font-bold text-berry mb-3">Tambah Ornamen Pesanan</h3>
            <form :action="'/admin/rekap-produksi/' + selectedOrderId + '/ornamen'" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Ornamen / Aksesoris</label>
                    <input type="text" name="name" required placeholder="Contoh: Topper Akrilik Emas..." class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-berry focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jumlah (Qty)</label>
                    <input type="number" name="qty" value="1" min="1" required class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-berry focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Tambahan</label>
                    <input type="text" name="note" placeholder="Posisi atau warna..." class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-berry focus:outline-none">
                </div>
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" @click="showOrnamentModal = false" class="px-3 py-1.5 text-xs text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="bg-berry hover:bg-berrydark text-white px-4 py-1.5 text-xs font-bold rounded-lg shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
