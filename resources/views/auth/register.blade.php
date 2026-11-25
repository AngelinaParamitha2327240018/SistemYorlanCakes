@extends('layouts.yorlan')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white rounded-3xl p-8 border border-rose-100 shadow-md">
        <div class="text-center mb-6">
            <span class="w-12 h-12 rounded-full bg-rose-50 text-berry flex items-center justify-center mx-auto text-2xl mb-2">
                <i class="fa-solid fa-user-plus"></i>
            </span>
            <h2 class="text-2xl font-serif font-bold text-berry">Daftar Akun Pelanggan</h2>
            <p class="text-xs text-gray-500 mt-1">Buat akun agar dapat mengajukan dan memantau pesanan kue.</p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp Aktif</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="Contoh: 081278901234" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-berry focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-berry hover:bg-berrydark text-white py-3 rounded-xl font-bold text-sm shadow-md transition">
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-gray-100 text-center text-xs text-gray-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-berry font-bold hover:underline">Masuk di Sini</a>
        </div>
    </div>
</div>
@endsection
