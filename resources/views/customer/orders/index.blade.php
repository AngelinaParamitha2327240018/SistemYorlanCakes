@extends('layouts.yorlan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-berry">Pesanan Saya</h1>
            <p class="text-gray-600 mt-1">Pantau status, kesepakatan harga, dan pembayaran DP pesanan custom cake-mu.</p>
        </div>
        <a href="{{ route('customer.orders.create') }}" class="bg-berry hover:bg-berrydark text-white px-5 py-2.5 rounded-xl font-semibold shadow-md transition flex items-center space-x-2">
            <i class="fa-solid fa-plus text-gold"></i>
            <span>Pesan Kue Baru</span>
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-rose-100 shadow-sm">
            <div class="w-16 h-16 bg-rose-50 text-berry rounded-full flex items-center justify-center mx-auto text-2xl mb-4">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="text-lg font-serif font-bold text-gray-900">Belum Ada Pesanan</h3>
            <p class="text-gray-500 text-sm mt-1 mb-6">Kamu belum pernah membuat pesanan custom cake di Yorlan Cakes.</p>
            <a href="{{ route('customer.orders.create') }}" class="inline-flex items-center space-x-2 bg-berry hover:bg-berrydark text-white px-6 py-2.5 rounded-xl font-semibold shadow-sm transition">
                <span>Mulai Pesan Sekarang</span>
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
            <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm hover:shadow-md transition">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-4 mb-4 gap-2">
                    <div>
                        <div class="flex items-center space-x-3">
                            <span class="font-bold text-berry text-lg">{{ $order->order_no }}</span>
                            <!-- Lencana Status -->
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
                            <span class="text-xs px-3 py-1 rounded-full font-semibold border {{ $badgeClass }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Dibuat pada: {{ $order->created_at->translatedFormat('d F Y H:i') }} WIB</p>
                    </div>

                    <a href="{{ route('customer.orders.show', $order) }}" class="text-sm font-semibold text-berry hover:text-berrydark flex items-center space-x-1">
                        <span>Lihat Rincian</span>
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm mb-4">
                    <div>
                        <span class="text-xs text-gray-400 block">Kue Dasar & Ukuran</span>
                        <span class="font-semibold text-gray-900">{{ $order->cakeBase->name ?? '-' }} ({{ $order->cakeSize->name ?? '-' }})</span>
                        <span class="text-xs text-gray-500 block">{{ $order->cakeHeight->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Jadwal Pengambilan</span>
                        <span class="font-semibold text-berry">{{ $order->pickup_date->translatedFormat('d M Y') }}</span>
                        <span class="text-xs text-gray-500 block">{{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }} WIB ({{ $order->method === 'delivery' ? 'Diantar' : 'Ambil di Toko' }})</span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Total Biaya</span>
                        <span class="font-bold text-gray-900 text-base">
                            {{ $order->activePriceOffer ? 'Rp ' . number_format($order->activePriceOffer->total, 0, ',', '.') : 'Menunggu Penetapan' }}
                        </span>
                        @if($order->dpPayment && $order->dpPayment->status === 'verified')
                            <span class="text-[11px] text-emerald-600 font-medium block"><i class="fa-solid fa-circle-check"></i> DP Rp100.000 Terverifikasi</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Pesan Status</span>
                        <p class="text-xs text-gray-700 italic line-clamp-2">"{{ $order->customer_status_message }}"</p>
                    </div>
                </div>

                <!-- Tombol Aksi Cepat Sesuai Status -->
                <div class="pt-3 border-t border-gray-100 flex justify-end">
                    @if($order->status === 'waiting_price_approval')
                        <a href="{{ route('customer.orders.show', $order) }}" class="bg-berry hover:bg-berrydark text-white px-4 py-1.5 rounded-xl text-xs font-bold shadow-sm">
                            Tinjau & Setujui Harga
                        </a>
                    @elseif($order->status === 'waiting_dp')
                        <a href="{{ route('customer.orders.show', $order) }}" class="bg-gold hover:bg-amber-600 text-white px-4 py-1.5 rounded-xl text-xs font-bold shadow-sm">
                            Transfer & Unggah Bukti DP
                        </a>
                    @else
                        <a href="{{ route('customer.orders.show', $order) }}" class="text-xs text-gray-500 hover:text-berry">
                            Detail Selengkapnya &rarr;
                        </a>
                    @endif
                </div>
            </div>
            @endforeach

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
