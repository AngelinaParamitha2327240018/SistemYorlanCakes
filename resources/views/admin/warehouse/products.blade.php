@extends('layouts.app')

@section('title', 'Katalog Produk Master')
@section('page_title', 'Katalog Produk & Bahan Baku')

@section('content')
<div class="space-y-6">

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-amber-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.warehouse.products') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode..." class="border rounded-xl px-3 py-1.5 text-xs">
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

        <button onclick="document.getElementById('modal-add-product').showModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm transition flex items-center space-x-1.5">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk Master</span>
        </button>
    </div>

    <!-- Tabel Master Produk -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-amber-50/50 text-xs text-gray-400 uppercase border-b">
                    <tr>
                        <th class="py-3 px-6">Kode</th>
                        <th class="py-3 px-6">Nama Produk</th>
                        <th class="py-3 px-6">Kategori</th>
                        <th class="py-3 px-6">Harga Jual</th>
                        <th class="py-3 px-6">Harga Modal</th>
                        <th class="py-3 px-6">Total Stok</th>
                        <th class="py-3 px-6">Batas Min</th>
                        <th class="py-3 px-6">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($products as $p)
                        <tr class="hover:bg-amber-50/30">
                            <td class="py-3 px-6 font-mono text-xs font-bold text-amber-900">{{ $p->product_code }}</td>
                            <td class="py-3 px-6 font-bold text-gray-800">{{ $p->name }}</td>
                            <td class="py-3 px-6 text-gray-600 text-xs">{{ $p->category->name }}</td>
                            <td class="py-3 px-6 font-semibold text-gray-900">Rp{{ number_format($p->selling_price, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 text-gray-500 text-xs">Rp{{ number_format($p->cost_price, 0, ',', '.') }}</td>
                            <td class="py-3 px-6 font-bold text-gray-800">{{ $p->stock_quantity }} {{ $p->unit }}</td>
                            <td class="py-3 px-6 text-gray-500 text-xs">{{ $p->min_stock }} {{ $p->unit }}</td>
                            <td class="py-3 px-6">
                                @if($p->isLowStock())
                                    <span class="px-2.5 py-0.5 text-[11px] font-black rounded-full bg-rose-100 text-rose-700 animate-pulse">
                                        Stok Tipis
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-emerald-50 text-emerald-700">
                                        Aman
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $products->links() }}
    </div>

    <!-- Modal Tambah Produk -->
    <dialog id="modal-add-product" class="modal p-6 rounded-2xl shadow-2xl backdrop:bg-black/50 max-w-md w-full">
        <form action="{{ route('admin.warehouse.products.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="flex items-center justify-between border-b pb-2">
                <h4 class="font-bold text-gray-800">Tambah Produk Baru</h4>
                <button type="button" onclick="document.getElementById('modal-add-product').close()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kode Produk</label>
                    <input type="text" name="product_code" placeholder="P-031" required class="w-full border rounded-lg px-3 py-1.5 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full border rounded-lg px-3 py-1.5 text-xs">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Produk</label>
                <input type="text" name="name" required class="w-full border rounded-lg px-3 py-1.5 text-xs">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Satuan</label>
                    <input type="text" name="unit" value="Pcs" required class="w-full border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Harga Jual</label>
                    <input type="number" name="selling_price" required class="w-full border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Stok Min</label>
                    <input type="number" name="min_stock" value="5" required class="w-full border rounded-lg px-3 py-1.5 text-xs">
                </div>
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-add-product').close()" class="px-4 py-2 text-xs font-bold text-gray-600 bg-gray-100 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan</button>
            </div>
        </form>
    </dialog>

</div>
@endsection
