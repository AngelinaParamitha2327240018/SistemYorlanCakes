@extends('layouts.yorlan')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-serif font-bold text-berry">Pengaturan Sistem & Toko</h1>
        <p class="text-gray-600 mt-1">Konfigurasi parameter operasional toko, rekening bank, batas waktu, dan kelola akun.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Form Pengaturan Toko -->
        <div class="md:col-span-2 bg-white rounded-2xl p-6 border border-rose-100 shadow-sm space-y-6">
            <h3 class="text-lg font-serif font-bold text-berry border-b pb-3">Parameter Operasional & Rekening</h3>
            <form action="{{ route('admin.settings.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Toko</label>
                        <input type="text" name="nama_toko" value="{{ $settings['nama_toko'] ?? '' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-berry focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Telepon Toko</label>
                        <input type="text" name="telepon_toko" value="{{ $settings['telepon_toko'] ?? '' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-berry focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Toko (Kop Laporan PDF)</label>
                    <textarea name="alamat_toko" rows="2" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-berry focus:outline-none">{{ $settings['alamat_toko'] ?? '' }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t pt-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Bank</label>
                        <input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nomor Rekening</label>
                        <input type="text" name="bank_account_no" value="{{ $settings['bank_account_no'] ?? '' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Atas Nama Rekening</label>
                        <input type="text" name="bank_account_holder" value="{{ $settings['bank_account_holder'] ?? '' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t pt-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nominal Tetap Uang Muka DP (Rp)</label>
                        <input type="number" name="dp_amount" value="{{ $settings['dp_amount'] ?? '100000' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Batas Minimal Hari Pemesanan (Hari)</label>
                        <input type="number" name="min_lead_days" value="{{ $settings['min_lead_days'] ?? '2' }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm">
                    </div>
                </div>

                <!-- Parameter Batas Waktu (Disclaimer Nilai Awal) -->
                <div class="border-t pt-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-gray-700">Parameter Batas Waktu Respon (Jam)</label>
                        <span class="text-[11px] text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">Nilai awal, sesuaikan dengan kebijakan toko</span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div>
                            <span class="text-gray-500 block">Penetapan Harga</span>
                            <input type="number" name="deadline_price_hours" value="{{ $settings['deadline_price_hours'] ?? '4' }}" class="w-full border border-gray-200 rounded-lg p-1.5 mt-1">
                        </div>
                        <div>
                            <span class="text-gray-500 block">Persetujuan Pelanggan</span>
                            <input type="number" name="deadline_answer_hours" value="{{ $settings['deadline_answer_hours'] ?? '12' }}" class="w-full border border-gray-200 rounded-lg p-1.5 mt-1">
                        </div>
                        <div>
                            <span class="text-gray-500 block">Transfer DP</span>
                            <input type="number" name="deadline_dp_hours" value="{{ $settings['deadline_dp_hours'] ?? '12' }}" class="w-full border border-gray-200 rounded-lg p-1.5 mt-1">
                        </div>
                        <div>
                            <span class="text-gray-500 block">Verifikasi DP</span>
                            <input type="number" name="deadline_verify_hours" value="{{ $settings['deadline_verify_hours'] ?? '2' }}" class="w-full border border-gray-200 rounded-lg p-1.5 mt-1">
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="bg-berry hover:bg-berrydark text-white px-6 py-2.5 rounded-xl text-xs font-bold shadow-md transition">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Kelola Akun Admin (Khusus Pemilik) -->
        <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm space-y-4">
            <h3 class="text-base font-serif font-bold text-berry border-b pb-3">Kelola Akun Admin</h3>
            <p class="text-xs text-gray-500">Khusus akun Pemilik dapat mengaktifkan atau menonaktifkan hak akses admin toko.</p>

            <div class="space-y-3 pt-2">
                @foreach($admins as $adm)
                <div class="border border-gray-100 rounded-xl p-3 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-gray-900">{{ $adm->name }}</div>
                        <div class="text-[10px] text-gray-400">{{ $adm->email }}</div>
                        <span class="text-[9px] font-bold uppercase px-1.5 py-0.5 rounded {{ $adm->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ $adm->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    @if(auth()->user()->role === 'pemilik')
                    <form action="{{ route('admin.settings.toggle-admin', $adm) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-bold px-3 py-1.5 rounded-lg border {{ $adm->is_active ? 'border-red-200 text-red-600 hover:bg-red-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }}">
                            {{ $adm->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
