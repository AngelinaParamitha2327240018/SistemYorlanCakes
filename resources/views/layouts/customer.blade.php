<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pesan Custom Cake') - Yorlan Cakes Palembang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        amber: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-amber-50/50 text-gray-800 font-sans min-h-screen flex flex-col">

    <!-- Header / Navbar Pelanggan -->
    <header class="bg-white border-b border-amber-100 shadow-sm sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-amber-600 flex items-center justify-center text-white font-bold text-xl shadow-md">
                    <i class="fa-solid fa-cake-candles"></i>
                </div>
                <div>
                    <span class="font-extrabold text-lg text-amber-900 tracking-wide">YORLAN CAKES</span>
                    <span class="hidden sm:inline-block text-xs bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full ml-2 font-medium">Custom Cake Palembang</span>
                </div>
            </a>

            <nav class="flex items-center space-x-4">
                <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-amber-700 transition">Beranda</a>
                <a href="{{ route('customer.order') }}" class="text-sm font-bold text-amber-700 hover:text-amber-800 transition">Pesan Custom Cake</a>
                <a href="{{ route('customer.orders') }}" class="text-sm font-medium text-gray-600 hover:text-amber-700 transition">Pesanan Saya</a>

                @auth
                    <div class="flex items-center space-x-3 pl-2 border-l border-gray-200">
                        <span class="text-xs text-gray-600 font-semibold hidden md:inline">Halo, {{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs bg-rose-50 text-rose-600 hover:bg-rose-100 px-3 py-1.5 rounded-lg font-medium transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-xs bg-amber-600 hover:bg-amber-700 text-white font-semibold px-4 py-2 rounded-lg shadow-sm transition">
                        Masuk / Daftar
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm flex items-center justify-between">
                <div class="flex items-center space-x-3 text-emerald-800">
                    <i class="fa-solid fa-circle-check text-xl text-emerald-600"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg shadow-sm flex items-center justify-between">
                <div class="flex items-center space-x-3 text-rose-800">
                    <i class="fa-solid fa-triangle-exclamation text-xl text-rose-600"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-amber-950 text-amber-200 py-6 border-t border-amber-900 mt-auto">
        <div class="max-w-6xl mx-auto px-4 text-center text-xs">
            <p class="font-bold text-white mb-1">Yorlan Cakes Palembang (Rumah Kue Yulie)</p>
            <p>Jl. Mayor Ruslan No. 1590, 20 Ilir D. 1, Kec. Ilir Timur I, Kota Palembang, Sumatera Selatan</p>
            <p class="mt-2 text-amber-400">Pemesanan Custom Cake Minimal H-2 • Kontak WhatsApp: +62 877-8536-0169</p>
        </div>
    </footer>

</body>
</html>
