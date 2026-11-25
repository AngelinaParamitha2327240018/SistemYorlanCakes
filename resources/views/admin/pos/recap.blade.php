@extends('layouts.app')

@section('title', 'Rekapitulasi Penjualan POS')
@section('page_title', 'Rekapitulasi Transaksi POS Per Periode')

@section('content')
<div class="space-y-6">

    <!-- Filter Periode & Cetak PDF -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-amber-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.pos.recap') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1">Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="border rounded-xl px-3 py-1.5 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1">Sampai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="border rounded-xl px-3 py-1.5 text-xs">
            </div>
            <div class="self-end">
                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition">
                    Tampilkan Rekap
                </button>
            </div>
        </form>

        <a href="{{ route('admin.pos.recap.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-md transition flex items-center space-x-2">
            <i class="fa-solid fa-file-pdf"></i>
            <span>Cetak PDF Rekapitulasi POS</span>
        </a>
    </div>

    <!-- Ringkasan Angka Rekap POS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-emerald-100">
            <span class="text-xs text-gray-400 font-semibold uppercase">Total Omset Kasir</span>
            <h3 class="text-2xl font-black text-emerald-800 mt-1">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <p class="text-[11px] text-gray-500 mt-1">{{ $totalTransactions }} Struk Penjualan</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <span class="text-xs text-gray-400 font-semibold uppercase">Pembayaran Tunai (Cash)</span>
            <h3 class="text-xl font-black text-gray-800 mt-1">Rp{{ number_format($breakdown['cash'], 0, ',', '.') }}</h3>
            <p class="text-[11px] text-gray-400 mt-1">Kas laci kasir</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-blue-100">
            <span class="text-xs text-gray-400 font-semibold uppercase">Transfer Bank</span>
            <h3 class="text-xl font-black text-blue-800 mt-1">Rp{{ number_format($breakdown['transfer'], 0, ',', '.') }}</h3>
            <p class="text-[11px] text-gray-400 mt-1">Rekening BCA toko</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-purple-100">
            <span class="text-xs text-gray-400 font-semibold uppercase">QRIS Dinamis / Statis</span>
            <h3 class="text-xl font-black text-purple-800 mt-1">Rp{{ number_format($breakdown['qris'], 0, ',', '.') }}</h3>
            <p class="text-[11px] text-gray-400 mt-1">Dompet digital</p>
        </div>
    </div>

    <!-- 5 Produk Terlaris -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6">
        <h4 class="font-bold text-gray-800 text-sm mb-4 flex items-center">
            <i class="fa-solid fa-trophy text-amber-500 mr-2"></i> 5 Produk Terlaris di Etalase (Periode Ini)
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            @foreach($topProducts as $idx => $tp)
                <div class="p-3 rounded-xl border border-gray-100 bg-amber-50/30 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-black px-1.5 py-0.5 rounded bg-amber-600 text-white">#{{ $idx + 1 }}</span>
                        <h5 class="text-xs font-bold text-gray-800 mt-2 line-clamp-2">{{ $tp->product_name }}</h5>
                    </div>
                    <div class="mt-2 pt-2 border-t text-[11px]">
                        <span class="font-bold text-amber-900">{{ $tp->total_qty }} Terjual</span>
                        <p class="text-gray-400">Rp{{ number_format($tp->total_sales, 0, ',', '.') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
