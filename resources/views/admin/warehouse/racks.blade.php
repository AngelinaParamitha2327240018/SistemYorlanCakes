@extends('layouts.app')

@section('title', 'Sistem Rak Gudang')
@section('page_title', 'Master Data Rak Gudang & Chiller')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <p class="text-xs text-gray-500">Peta penempatan fisik stok produk dan bahan baku berdasarkan rak.</p>
        <button onclick="document.getElementById('modal-add-rack').showModal()" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm transition flex items-center space-x-1.5">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Rak Baru</span>
        </button>
    </div>

    <!-- Grid Visual Rak Gudang -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($racks as $rack)
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-amber-100 flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="flex items-center justify-between border-b pb-3 mb-3">
                        <div class="flex items-center space-x-2">
                            <span class="px-2.5 py-1 rounded-lg bg-amber-900 text-white font-mono font-black text-xs">
                                {{ $rack->rack_code }}
                            </span>
                            <h4 class="font-bold text-gray-800 text-sm">{{ $rack->rack_name }}</h4>
                        </div>
                        <span class="text-[11px] text-gray-400 font-semibold">Kapasitas: {{ $rack->capacity }}</span>
                    </div>

                    <p class="text-xs text-gray-500 mb-3 flex items-center">
                        <i class="fa-solid fa-location-dot text-amber-600 mr-1.5"></i> {{ $rack->location_description ?: 'Lokasi standar' }}
                    </p>

                    <!-- Isi Produk di Rak Ini -->
                    <div class="space-y-1.5 border-t pt-3">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Produk di Rak Ini:</span>
                        @forelse($rack->stockItems as $item)
                            <div class="flex items-center justify-between text-xs py-1 px-2 rounded bg-gray-50">
                                <span class="font-medium text-gray-700 truncate pr-2">{{ $item->product->name }}</span>
                                <span class="font-bold text-amber-800 shrink-0">{{ $item->quantity }} {{ $item->product->unit }}</span>
                            </div>
                        @empty
                            <p class="text-[11px] text-gray-400 italic">Rak masih kosong.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Footer Aksi -->
                <div class="mt-4 pt-3 border-t flex items-center justify-between">
                    <span class="text-xs font-bold text-gray-700">
                        Total Isi: {{ $rack->currentQuantity() }} / {{ $rack->capacity }}
                    </span>
                    <form action="{{ route('admin.warehouse.racks.destroy', $rack->id) }}" method="POST" onsubmit="return confirm('Hapus rak ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-500 hover:text-rose-700 font-semibold">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal Tambah Rak -->
    <dialog id="modal-add-rack" class="modal p-6 rounded-2xl shadow-2xl backdrop:bg-black/50 max-w-md w-full">
        <form action="{{ route('admin.warehouse.racks.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="flex items-center justify-between border-b pb-2">
                <h4 class="font-bold text-gray-800">Tambah Rak Gudang Baru</h4>
                <button type="button" onclick="document.getElementById('modal-add-rack').close()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Kode Rak (Unik)</label>
                <input type="text" name="rack_code" placeholder="Misal: R-D1" required class="w-full border rounded-lg px-3 py-2 text-xs uppercase font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Rak</label>
                <input type="text" name="rack_name" placeholder="Misal: Rak Toples Kering D1" required class="w-full border rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Kapasitas Maksimal (Unit)</label>
                <input type="number" name="capacity" value="100" min="1" required class="w-full border rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi Lokasi Rak</label>
                <input type="text" name="location_description" placeholder="Misal: Area Dapur Belakang Sebelah Kanan" class="w-full border rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-add-rack').close()" class="px-4 py-2 text-xs font-bold text-gray-600 bg-gray-100 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 rounded-lg">Simpan Rak</button>
            </div>
        </form>
    </dialog>

</div>
@endsection
