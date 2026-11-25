@extends('layouts.app')

@section('title', 'Stok Per Rak Gudang')
@section('page_title', 'Stok Produk Terdistribusi di Setiap Rak')

@section('content')
<div class="space-y-6">

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-amber-100 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.warehouse.stock') }}" class="flex flex-wrap items-center gap-3">
            <select name="rack_id" class="border rounded-xl px-3 py-1.5 text-xs">
                <option value="">Semua Rak</option>
                @foreach($racks as $rk)
                    <option value="{{ $rk->id }}" {{ request('rack_id') == $rk->id ? 'selected' : '' }}>
                        {{ $rk->rack_code }} - {{ $rk->rack_name }}
                    </option>
                @endforeach
            </select>
            <select name="category_id" class="border rounded-xl px-3 py-1.5 text-xs">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-4 py-1.5 rounded-xl text-xs transition">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.warehouse.movements') }}" class="bg-amber-800 hover:bg-amber-900 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm transition flex items-center space-x-1.5">
            <i class="fa-solid fa-dolly"></i>
            <span>Catat Mutasi / Pergerakan Stok</span>
        </a>
    </div>

    <!-- Tabel Rincian Stok di Rak -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-amber-50/50 text-xs text-gray-400 uppercase border-b">
                    <tr>
                        <th class="py-3 px-6">Lokasi Rak</th>
                        <th class="py-3 px-6">Kode Produk</th>
                        <th class="py-3 px-6">Nama Produk</th>
                        <th class="py-3 px-6">Kategori</th>
                        <th class="py-3 px-6">Batch No.</th>
                        <th class="py-3 px-6">Tgl Terima</th>
                        <th class="py-3 px-6 text-right">Kuantitas di Rak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($stockItems as $si)
                        <tr class="hover:bg-amber-50/30">
                            <td class="py-3 px-6">
                                <span class="px-2.5 py-1 text-xs font-mono font-black bg-amber-100 text-amber-900 rounded-lg">
                                    {{ $si->rack->rack_code }}
                                </span>
                                <span class="text-xs text-gray-500 block mt-0.5">{{ $si->rack->rack_name }}</span>
                            </td>
                            <td class="py-3 px-6 font-mono text-xs text-gray-500">{{ $si->product->product_code }}</td>
                            <td class="py-3 px-6 font-bold text-gray-800">{{ $si->product->name }}</td>
                            <td class="py-3 px-6 text-xs text-gray-500">{{ $si->product->category->name }}</td>
                            <td class="py-3 px-6 text-xs font-mono text-gray-400">{{ $si->batch_number ?: '-' }}</td>
                            <td class="py-3 px-6 text-xs text-gray-500">{{ $si->received_date ? $si->received_date->format('d/m/Y') : '-' }}</td>
                            <td class="py-3 px-6 text-right font-black text-amber-900 text-base">
                                {{ $si->quantity }} {{ $si->product->unit }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">Tidak ada stok produk yang terdaftar pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $stockItems->links() }}
    </div>

</div>
@endsection
