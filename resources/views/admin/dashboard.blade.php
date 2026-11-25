@extends('layouts.app')

@section('title', 'Ringkasan Dashboard')
@section('page_title', 'Dashboard Toko & Produksi')

@section('content')
<div class="space-y-6">

    <!-- 4 Kartu Statistik Atas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Kartu 1: Pesanan Hari Ini -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-amber-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pesanan Masuk Hari Ini</p>
                <h3 class="text-2xl font-black text-amber-900 mt-1">{{ $ordersTodayCount }}</h3>
                <p class="text-[11px] text-gray-400 mt-1">Custom Cake</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-cake-candles"></i>
            </div>
        </div>

        <!-- Kartu 2: Butuh Tindakan -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-amber-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-rose-600 uppercase tracking-wider font-bold">Perlu Tindakan Admin</p>
                <h3 class="text-2xl font-black text-rose-700 mt-1">{{ $ordersActionNeededCount }}</h3>
                <p class="text-[11px] text-gray-400 mt-1">Cek Harga / Verif DP</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-bell"></i>
            </div>
        </div>

        <!-- Kartu 3: Sedang Diproduksi -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-amber-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Dalam Jadwal Produksi</p>
                <h3 class="text-2xl font-black text-indigo-900 mt-1">{{ $ordersInProductionCount }}</h3>
                <p class="text-[11px] text-gray-400 mt-1">Tim Dapur & Baker</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-kitchen-set"></i>
            </div>
        </div>

        <!-- Kartu 4: Transaksi POS Hari Ini -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-amber-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider font-bold">Pendapatan POS Hari Ini</p>
                <h3 class="text-xl font-black text-emerald-800 mt-1">Rp{{ number_format($posTodayRevenue, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-gray-400 mt-1">Kasir Etalase Toko</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-cash-register"></i>
            </div>
        </div>
    </div>

    <!-- Grafik Analisis 7 Hari Terakhir -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-amber-100">
            <h4 class="font-bold text-gray-800 text-base mb-4 flex items-center">
                <i class="fa-solid fa-chart-line text-amber-600 mr-2"></i> Tren Pesanan Custom Cake (7 Hari)
            </h4>
            <div class="h-64">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-amber-100">
            <h4 class="font-bold text-gray-800 text-base mb-4 flex items-center">
                <i class="fa-solid fa-chart-column text-emerald-600 mr-2"></i> Pendapatan POS Kasir (7 Hari)
            </h4>
            <div class="h-64">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 2 Tabel Informasi Cepat: Pesanan Terbaru & Peringatan Stok Minimum -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: 5 Pesanan Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-amber-100">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-bold text-gray-800 text-base">Pesanan Custom Cake Terbaru</h4>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-amber-700 hover:underline">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-xs text-gray-400 uppercase border-b border-gray-100 pb-2">
                            <th class="py-2">No. Pesanan</th>
                            <th class="py-2">Pelanggan</th>
                            <th class="py-2">Kue Dasar</th>
                            <th class="py-2">Tgl Ambil</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-amber-50/40">
                                <td class="py-3 font-bold text-amber-900">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="py-3 text-gray-700">{{ $order->customer_name }}</td>
                                <td class="py-3 text-gray-600">{{ $order->cakeBase->name }} ({{ $order->cakeSize->size_label }})</td>
                                <td class="py-3 text-gray-600">{{ $order->pickup_date->format('d/m/Y') }} {{ substr($order->pickup_time, 0, 5) }}</td>
                                <td class="py-3">
                                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-full border {{ $order->status_color }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-400">Belum ada pesanan terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kolom Kanan: Peringatan Stok Hampir Habis -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-amber-100">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-bold text-gray-800 text-base flex items-center text-rose-700">
                    <i class="fa-solid fa-triangle-exclamation mr-2"></i> Peringatan Stok Tipis
                </h4>
                <a href="{{ route('admin.warehouse.stock') }}" class="text-xs font-bold text-amber-700 hover:underline">Gudang →</a>
            </div>

            @if($lowStockProducts->count() > 0)
                <div class="space-y-3">
                    @foreach($lowStockProducts as $prod)
                        <div class="p-3 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-between">
                            <div>
                                <h5 class="text-sm font-bold text-gray-800">{{ $prod->name }}</h5>
                                <p class="text-xs text-gray-500">Min. Stok: {{ $prod->min_stock }} {{ $prod->unit }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2.5 py-1 text-xs font-black rounded-lg bg-rose-600 text-white">
                                    Sisa {{ $prod->stock_quantity }} {{ $prod->unit }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-gray-400">
                    <i class="fa-solid fa-circle-check text-3xl text-emerald-400 mb-2"></i>
                    <p class="text-xs">Semua stok produk dan bahan baku dalam batas aman.</p>
                </div>
            @endif
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Orders Chart
        const ctxOrders = document.getElementById('ordersChart').getContext('2d');
        new Chart(ctxOrders, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Pesanan Custom Cake',
                    data: {!! json_encode($chartOrdersData) !!},
                    borderColor: '#d97706',
                    backgroundColor: 'rgba(217, 119, 6, 0.1)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 2,
                    pointBackgroundColor: '#d97706',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // Revenue Chart
        const ctxRev = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctxRev, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Pendapatan POS (Rp)',
                    data: {!! json_encode($chartRevenueData) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return 'Rp' + value.toLocaleString('id-ID'); }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
