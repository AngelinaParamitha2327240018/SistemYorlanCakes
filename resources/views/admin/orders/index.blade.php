@extends('layouts.yorlan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-berry">Dasbor Pesanan Toko</h1>
            <p class="text-gray-600 mt-1">Pantau antrean pesanan custom cake, tetapkan harga, dan verifikasi DP.</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.recap.index') }}" class="bg-white border border-rose-200 text-berry hover:bg-rose-50 px-4 py-2 rounded-xl text-xs font-semibold shadow-sm">
                <i class="fa-solid fa-kitchen-set mr-1"></i> Rekap Dapur
            </a>
            <a href="{{ route('admin.quota.index') }}" class="bg-white border border-rose-200 text-berry hover:bg-rose-50 px-4 py-2 rounded-xl text-xs font-semibold shadow-sm">
                <i class="fa-solid fa-calendar-check mr-1"></i> Kuota Harian
            </a>
        </div>
    </div>

    <!-- 3 Kotak Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-amber-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-bold text-amber-600">Perlu Harga</span>
                <div class="text-3xl font-serif font-bold text-gray-900 mt-1">{{ $countWaitingPrice }}</div>
                <p class="text-xs text-gray-400 mt-1">Menunggu penetapan harga toko</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-tag"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-cyan-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-bold text-cyan-600">Perlu Verifikasi DP</span>
                <div class="text-3xl font-serif font-bold text-gray-900 mt-1">{{ $countWaitingVerify }}</div>
                <p class="text-xs text-gray-400 mt-1">Bukti transfer telah dikirim pelanggan</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-money-check-dollar"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-rose-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-bold text-berry">Dalam Produksi</span>
                <div class="text-3xl font-serif font-bold text-gray-900 mt-1">{{ $countInProduction }}</div>
                <p class="text-xs text-gray-400 mt-1">DP terverifikasi & masuk jadwal</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-berry flex items-center justify-center text-xl">
                <i class="fa-solid fa-cake-candles"></i>
            </div>
        </div>
    </div>

    <!-- Filter Tab: Perlu Tindakan vs Semua -->
    <div class="flex items-center space-x-2 border-b border-gray-200 mb-6 pb-2">
        <a href="{{ route('admin.orders.index', ['tab' => 'action_required']) }}" 
           class="px-4 py-2 rounded-xl text-sm font-bold transition {{ $tab === 'action_required' ? 'bg-berry text-white shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
            <i class="fa-solid fa-bell mr-1"></i> Perlu Tindakan
        </a>
        <a href="{{ route('admin.orders.index', ['tab' => 'all']) }}" 
           class="px-4 py-2 rounded-xl text-sm font-bold transition {{ $tab === 'all' ? 'bg-berry text-white shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
            Semua Pesanan
        </a>
    </div>

    <!-- Daftar Kartu Pesanan -->
    <div class="space-y-4">
        @forelse($orders as $order)
        <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm hover:shadow-md transition">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-3 mb-4 gap-2">
                <div class="flex items-center space-x-3">
                    <span class="font-bold text-berry text-lg">{{ $order->order_no }}</span>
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
                    <span class="text-xs px-3 py-1 rounded-full font-bold border {{ $badgeClass }}">
                        {{ $order->status_label }}
                    </span>

                    @if($order->status_deadline_at && $order->status_deadline_at->isFuture())
                        <span class="text-[11px] bg-red-50 text-red-600 border border-red-200 px-2 py-0.5 rounded-full flex items-center">
                            <i class="fa-regular fa-clock mr-1"></i> Batas: {{ $order->status_deadline_at->diffForHumans() }}
                        </span>
                    @endif
                </div>

                <div class="text-xs text-gray-400">
                    Pelanggan: <strong class="text-gray-800">{{ $order->user->name ?? '-' }}</strong> ({{ $order->user->whatsapp ?? '-' }})
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm mb-4">
                <div>
                    <span class="text-xs text-gray-400 block">Kue Dasar & Ukuran</span>
                    <span class="font-semibold text-gray-900">{{ $order->cakeBase->name ?? '-' }}</span>
                    <span class="text-xs text-gray-500 block">{{ $order->cakeSize->name ?? '-' }} &bull; {{ $order->cakeHeight->name ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-xs text-gray-400 block">Tanggal & Jam Ambil</span>
                    <span class="font-semibold text-gray-900">{{ $order->pickup_date->translatedFormat('d M Y') }}</span>
                    <span class="text-xs text-gray-500 block">{{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }} WIB ({{ $order->method === 'delivery' ? 'Antar' : 'Ambil Sendiri' }})</span>
                </div>
                <div>
                    <span class="text-xs text-gray-400 block">Tulisan Kue</span>
                    <span class="font-medium text-berry line-clamp-1">"{{ $order->text_on_cake ?: '-' }}"</span>
                    <span class="text-xs text-gray-500 block">Lilin: {{ $order->candle_number ?: 'Tanpa lilin' }}</span>
                </div>
                <div>
                    <span class="text-xs text-gray-400 block">Total Biaya</span>
                    <span class="font-bold text-gray-900">
                        {{ $order->activePriceOffer ? 'Rp ' . number_format($order->activePriceOffer->total, 0, ',', '.') : 'Belum Ditentukan' }}
                    </span>
                    @if($order->dpPayment)
                        <span class="text-[11px] block text-cyan-700 font-semibold">DP: {{ $order->dpPayment->status }}</span>
                    @endif
                </div>
            </div>

            <div class="flex justify-end items-center pt-3 border-t border-gray-100 space-x-2">
                <a href="{{ route('admin.orders.show', $order) }}" class="bg-berry hover:bg-berrydark text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                    Kelola Pesanan &rarr;
                </a>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl p-12 text-center border border-rose-100 shadow-sm text-gray-500">
            <i class="fa-solid fa-clipboard-check text-3xl text-gray-300 mb-2"></i>
            <p>Tidak ada pesanan dalam antrean ini.</p>
        </div>
        @endforelse

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
