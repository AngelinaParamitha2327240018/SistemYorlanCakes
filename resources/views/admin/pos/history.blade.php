@extends('layouts.app')

@section('title', 'Riwayat Transaksi POS')
@section('page_title', 'Riwayat Transaksi Kasir POS')

@section('content')
<div class="space-y-6">

    <!-- Filter Riwayat -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-amber-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.pos.history') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ $date }}" class="border rounded-xl px-3 py-1.5 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1">Metode Bayar</label>
                <select name="payment_method" class="border rounded-xl px-3 py-1.5 text-xs">
                    <option value="">Semua Metode</option>
                    <option value="cash" {{ $paymentMethod === 'cash' ? 'selected' : '' }}>Tunai (Cash)</option>
                    <option value="transfer" {{ $paymentMethod === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="qris" {{ $paymentMethod === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
            <div class="self-end">
                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition">
                    Filter
                </button>
            </div>
        </form>

        <div class="text-right">
            <span class="text-xs text-gray-400 block font-semibold">Total Omset Filter:</span>
            <span class="text-xl font-black text-emerald-700">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-amber-50/50 text-xs text-gray-400 uppercase border-b">
                    <tr>
                        <th class="py-3 px-6">No. Transaksi</th>
                        <th class="py-3 px-6">Waktu</th>
                        <th class="py-3 px-6">Kasir</th>
                        <th class="py-3 px-6">Pelanggan</th>
                        <th class="py-3 px-6">Metode</th>
                        <th class="py-3 px-6 text-right">Total Belanja</th>
                        <th class="py-3 px-6 text-center">Aksi Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-amber-50/30">
                            <td class="py-3 px-6 font-bold text-amber-900">{{ $trx->transaction_number }}</td>
                            <td class="py-3 px-6 text-gray-600">{{ $trx->created_at->format('H:i:s') }}</td>
                            <td class="py-3 px-6 text-gray-700 font-semibold">{{ $trx->cashier->name }}</td>
                            <td class="py-3 px-6 text-gray-600">{{ $trx->customer_name ?: 'Pelanggan Walk-in' }}</td>
                            <td class="py-3 px-6">
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full uppercase bg-gray-100 text-gray-800">
                                    {{ $trx->payment_method }}
                                </span>
                            </td>
                            <td class="py-3 px-6 text-right font-black text-gray-800">
                                Rp{{ number_format($trx->total, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-6 text-center">
                                <a href="{{ route('pos.receipt', $trx->id) }}" target="_blank" class="bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold px-3 py-1.5 rounded-lg text-xs transition inline-flex items-center space-x-1">
                                    <i class="fa-solid fa-print"></i>
                                    <span>Cetak Struk</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">Belum ada riwayat transaksi POS pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $transactions->links() }}
    </div>

</div>
@endsection
