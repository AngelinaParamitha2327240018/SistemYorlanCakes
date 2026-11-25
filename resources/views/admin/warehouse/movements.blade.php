@extends('layouts.app')

@section('title', 'Pergerakan Stok Gudang')
@section('page_title', 'Riwayat & Mutasi Pergerakan Stok (In / Out / Transfer)')

@section('content')
<div class="space-y-6">

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-amber-100">
        <h4 class="font-bold text-gray-800 text-sm mb-4 flex items-center">
            <i class="fa-solid fa-pen-to-square text-amber-600 mr-2"></i> Formulir Pencatatan Pergerakan Stok
        </h4>

        <form action="{{ route('admin.warehouse.movements.store') }}" method="POST" x-data="{ type: 'in' }" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Pergerakan</label>
                    <select name="movement_type" x-model="type" required class="w-full border rounded-xl px-3 py-2 text-xs font-bold bg-amber-50/50">
                        <option value="in">Barang Masuk (In)</option>
                        <option value="out">Barang Keluar (Out)</option>
                        <option value="transfer">Transfer Antar Rak</option>
                        <option value="adjustment">Penyesuaian (Opname)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Produk</label>
                    <select name="product_id" required class="w-full border rounded-xl px-3 py-2 text-xs">
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->product_code }} - {{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Rak Asal / Penempatan</label>
                    <select name="rack_id" required class="w-full border rounded-xl px-3 py-2 text-xs">
                        @foreach($racks as $rk)
                            <option value="{{ $rk->id }}">{{ $rk->rack_code }} - {{ $rk->rack_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="type === 'transfer'">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Rak Tujuan Transfer</label>
                    <select name="target_rack_id" class="w-full border rounded-xl px-3 py-2 text-xs">
                        @foreach($racks as $rk)
                            <option value="{{ $rk->id }}">{{ $rk->rack_code }} - {{ $rk->rack_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jumlah (Kuantitas)</label>
                    <input type="number" name="quantity" min="1" value="1" required class="w-full border rounded-xl px-3 py-2 text-xs font-bold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">No. Referensi (PO / Surat)</label>
                    <input type="text" name="reference_number" placeholder="PO-202611-001" class="w-full border rounded-xl px-3 py-2 text-xs">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Catatan / Keterangan</label>
                    <input type="text" name="notes" placeholder="Misal: Restok mingguan dari suplier" class="w-full border rounded-xl px-3 py-2 text-xs">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-6 py-2.5 rounded-xl text-xs shadow-md transition flex items-center space-x-2">
                    <i class="fa-solid fa-save"></i>
                    <span>Simpan Mutasi Stok</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Riwayat Pergerakan Stok -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden">
        <div class="p-5 border-b flex items-center justify-between">
            <h4 class="font-bold text-gray-800 text-sm">Log Mutasi Terakhir</h4>
            <span class="text-xs text-gray-400">Tercatat di tabel stock_movements</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-amber-50/50 text-xs text-gray-400 uppercase border-b">
                    <tr>
                        <th class="py-3 px-6">Waktu Mutasi</th>
                        <th class="py-3 px-6">Tipe</th>
                        <th class="py-3 px-6">Produk</th>
                        <th class="py-3 px-6">Lokasi Rak</th>
                        <th class="py-3 px-6">Qty</th>
                        <th class="py-3 px-6">No. Referensi</th>
                        <th class="py-3 px-6">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($movements as $m)
                        <tr class="hover:bg-amber-50/30">
                            <td class="py-3 px-6 text-xs text-gray-500">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-6">
                                <span class="px-2 py-0.5 text-[10px] font-black uppercase rounded-full {{ $m->movement_type === 'in' ? 'bg-emerald-100 text-emerald-800' : ($m->movement_type === 'out' ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ $m->movement_type }}
                                </span>
                            </td>
                            <td class="py-3 px-6 font-bold text-gray-800 text-xs">{{ $m->product->name }}</td>
                            <td class="py-3 px-6 font-mono text-xs text-gray-600">{{ $m->rack ? $m->rack->rack_code : '-' }}</td>
                            <td class="py-3 px-6 font-black text-xs {{ $m->movement_type === 'out' ? 'text-rose-600' : 'text-emerald-700' }}">
                                {{ $m->movement_type === 'out' ? '-' : '+' }}{{ $m->quantity }} {{ $m->product->unit }}
                            </td>
                            <td class="py-3 px-6 text-xs text-gray-500 font-mono">{{ $m->reference_number ?: '-' }}</td>
                            <td class="py-3 px-6 text-xs text-gray-600">{{ $m->performer ? $m->performer->name : 'Sistem' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-gray-400">Belum ada riwayat mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $movements->links() }}
    </div>

</div>
@endsection
