@extends('layouts.yorlan')

@section('content')
<div class="space-y-16">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-b from-rose-50/60 to-cream py-16 sm:py-24 border-b border-rose-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-block text-xs uppercase tracking-widest font-bold text-berry bg-rose-100 px-4 py-1.5 rounded-full border border-rose-200">
                Custom Cake Spesial Palembang
            </span>
            <h1 class="text-4xl sm:text-6xl font-serif font-bold text-berrydark leading-tight max-w-4xl mx-auto">
                Wujudkan Kue Impianmu untuk Momen Paling Berharga
            </h1>
            <p class="text-base sm:text-lg text-gray-600 max-w-2xl mx-auto">
                Pilih basis kue lezat, tentukan desain favoritmu, pantau kuota secara transparan, dan nikmati kemudahan pemesanan tanpa bolak-balik chat manual.
            </p>
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('customer.orders.create') }}" class="w-full sm:w-auto bg-berry hover:bg-berrydark text-white px-8 py-3.5 rounded-2xl font-bold text-base shadow-lg transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-cake-candles text-gold"></i>
                    <span>Pesan Kue Sekarang</span>
                </a>
                <a href="#cara-pesan" class="w-full sm:w-auto bg-white hover:bg-rose-50 text-berry border border-rose-200 px-6 py-3.5 rounded-2xl font-semibold text-base shadow-sm transition">
                    Lihat Cara Pesan
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Langkah Cara Memesan -->
    <div id="cara-pesan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-12">
            <h2 class="text-3xl font-serif font-bold text-berry">Cara Memesan dalam 4 Langkah</h2>
            <p class="text-gray-500 text-sm mt-2">Alur terstruktur dari pemilihan desain hingga kue siap dinikmati.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm relative">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-berry font-serif font-bold text-xl flex items-center justify-center mb-4">1</div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Pilih Kue & Desain</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Tentukan basis (Lapis Surabaya, Black Forest, atau Brownies), ukuran, susunan layer, serta referensi fotomu.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm relative">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-berry font-serif font-bold text-xl flex items-center justify-center mb-4">2</div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Kesepakatan Harga</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Admin menghitung estimasi biaya secara transparan. Kamu bebas menyetujui atau menolak penawaran tanpa komitmen.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm relative">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-berry font-serif font-bold text-xl flex items-center justify-center mb-4">3</div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Kunci Kuota & DP</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Transfer DP tetap Rp 100.000 ke rekening toko dan unggah bukti transfer untuk mengamankan slot produksi.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm relative">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-berry font-serif font-bold text-xl flex items-center justify-center mb-4">4</div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Produksi & Pengambilan</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Kue dipanggang segar oleh tim baker dan siap diambil di etalase toko atau diantar ke alamatmu sesuai jadwal.</p>
            </div>
        </div>
    </div>

    <!-- 3 Basis Kue Unggulan -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="text-center max-w-xl mx-auto mb-10">
            <h2 class="text-3xl font-serif font-bold text-berry">Pilihan Basis Kue Istimewa</h2>
            <p class="text-gray-500 text-sm mt-2">Dibuat menggunakan bahan mentega dan cokelat premium pilihan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-3xl overflow-hidden border border-rose-100 shadow-sm">
                <div class="h-44 bg-gradient-to-tr from-amber-800 to-amber-600 flex items-center justify-center text-white text-5xl">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div class="p-6">
                    <h3 class="font-serif font-bold text-xl text-gray-900">Lapis Surabaya</h3>
                    <p class="text-xs text-gray-500 mt-2">Kue lapis kuning dan cokelat dengan aroma butter khas wangi dan selai stroberi lembut yang legit.</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden border border-rose-100 shadow-sm">
                <div class="h-44 bg-gradient-to-tr from-zinc-900 to-neutral-700 flex items-center justify-center text-white text-5xl">
                    <i class="fa-solid fa-cake-candles"></i>
                </div>
                <div class="p-6">
                    <h3 class="font-serif font-bold text-xl text-gray-900">Black Forest</h3>
                    <p class="text-xs text-gray-500 mt-2">Sponge cokelat pekat klasik berpadu krim vanila ringan dan buah dark cherry manis segar.</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden border border-rose-100 shadow-sm">
                <div class="h-44 bg-gradient-to-tr from-yellow-950 to-amber-900 flex items-center justify-center text-white text-5xl">
                    <i class="fa-solid fa-cookie-bite"></i>
                </div>
                <div class="p-6">
                    <h3 class="font-serif font-bold text-xl text-gray-900">Fudgy Brownies</h3>
                    <p class="text-xs text-gray-500 mt-2">Tekstur padat lembut dengan rasa cokelat pekat lumer di mulut dan crust berkilau menggoda.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
