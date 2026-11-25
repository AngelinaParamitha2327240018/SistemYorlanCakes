@extends('layouts.yorlan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-berry">Laporan Penjualan</h1>
            <p class="text-gray-600 mt-1">Rekapitulasi penjualan pesanan custom cake dengan DP terverifikasi.</p>
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.reports.csv', ['start_date' => $start_date, 'end_date' => $end_date]) }}" class="bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-file-csv mr-1"></i> Ekspor CSV
            </a>
            <a href="{{ route('admin.reports.pdf', ['start_date' => $start_date, 'end_date' => $end_date]) }}" class="bg-berry hover:bg-berrydark text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-file-pdf mr-1 text-gold"></i> Ekspor PDF (A4 Kop)
            </a>
        </div>
    </div>

    <!-- Filter Periode Cepat -->
    <div class="bg-white p-4 rounded-2xl border border-rose-100 shadow-sm mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.reports.index', ['period' => 'today']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $period === 'today' ? 'bg-berry text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Hari Ini</a>
            <a href="{{ route('admin.reports.index', ['period' => '7_days']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $period === '7_days' ? 'bg-berry text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">7 Hari Terakhir</a>
            <a href="{{ route('admin.reports.index', ['period' => 'this_month']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $period === 'this_month' ? 'bg-berry text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Bulan Ini</a>
        </div>

        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex items-center space-x-2">
            <input type="hidden" name="period" value="custom">
            <input type="date" name="start_date" value="{{ $start_date }}" class="border border-gray-200 rounded-lg px-2.5 py-1 text-xs">
            <span class="text-xs text-gray-400">s/d</span>
            <input type="date" name="end_date" value="{{ $end_date }}" class="border border-gray-200 rounded-lg px-2.5 py-1 text-xs">
            <button type="submit" class="bg-berry text-white px-3 py-1 rounded-lg text-xs font-semibold">Filter</button>
        </form>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm">
            <span class="text-xs uppercase font-bold text-gray-400">Total Pesanan Selesai / Produksi</span>
            <div class="text-3xl font-serif font-bold text-gray-900 mt-1">{{ $total_orders }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm">
            <span class="text-xs uppercase font-bold text-gray-400">Total Nilai Penjualan (Omzet)</span>
            <div class="text-3xl font-serif font-bold text-berry mt-1">Rp {{ number_format($total_revenue, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm">
            <span class="text-xs uppercase font-bold text-gray-400">Total DP Masuk</span>
            <div class="text-3xl font-serif font-bold text-emerald-600 mt-1">Rp {{ number_format($total_dp, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Tabel Rincian Pesanan -->
    <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-rose-50/50 text-gray-700 border-b border-rose-100">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">No. Pesanan</th>
                    <th class="p-3">Tgl Ambil</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Basis & Ukuran</th>
                    <th class="p-3">Metode</th>
                    <th class="p-3 text-right">DP (Rp)</th>
                    <th class="p-3 text-right">Total (Rp)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($orders as $idx => $order)
                <tr>
                    <td class="p-3">{{ $idx + 1 }}</td>
                    <td class="p-3 font-bold text-berry">{{ $order->order_no }}</td>
                    <td class="p-3">{{ $order->pickup_date->format('d/m/Y') }}</td>
                    <td class="p-3">
                        <div class="font-semibold text-gray-900">{{ $order->user->name ?? '-' }}</div>
                        <div class="text-[10px] text-gray-400">{{ $order->user->whatsapp ?? '-' }}</div>
                    </td>
                    <td class="p-3">
                        <strong>{{ $order->cakeBase->name ?? '-' }}</strong> ({{ $order->cakeSize->name ?? '-' }})
                    </td>
                    <td class="p-3 uppercase font-medium text-[11px]">{{ $order->method }}</td>
                    <td class="p-3 text-right font-medium text-emerald-700">Rp {{ number_format($order->dpPayment ? $order->dpPayment->amount : 0, 0, ',', '.') }}</td>
                    <td class="p-3 text-right font-bold text-gray-900">Rp {{ number_format($order->activePriceOffer ? $order->activePriceOffer->total : 0, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="p-8 text-center text-gray-400">Tidak ada transaksi pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
