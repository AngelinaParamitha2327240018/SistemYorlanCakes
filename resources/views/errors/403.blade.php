@extends('layouts.yorlan')

@section('content')
<div class="min-h-[60vh] flex items-center justify-center py-12 px-4 text-center">
    <div class="max-w-md w-full bg-white rounded-3xl p-8 border border-rose-100 shadow-sm space-y-4">
        <div class="w-16 h-16 bg-rose-50 text-berry rounded-full flex items-center justify-center mx-auto text-2xl">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <h2 class="text-2xl font-serif font-bold text-gray-900">Akses Terbatas (403)</h2>
        <p class="text-xs text-gray-500 leading-relaxed">
            {{ $message ?? 'Maaf, kamu tidak memiliki hak akses untuk membuka halaman ini. Silakan kembali ke halaman utama atau masuk menggunakan akun dengan peran yang sesuai.' }}
        </p>
        <div class="pt-2">
            <a href="{{ route('home') }}" class="bg-berry hover:bg-berrydark text-white px-6 py-2.5 rounded-xl font-bold text-xs shadow-sm inline-block">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
