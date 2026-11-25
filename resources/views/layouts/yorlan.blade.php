<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Yorlan Cakes' }} - Pemesanan Custom Cake Palembang</title>

    <!-- Tailwind CSS CDN & Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        berry: '#8E2B52',
                        berrydark: '#5B1A37',
                        gold: '#C9A24B',
                        cream: '#FFF8F0',
                        textdark: '#2A1B22',
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2A1B22;
            background-color: #FFF8F0;
        }
        h1, h2, h3, .font-serif {
            font-family: 'Playfair Display', serif;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-cream text-textdark antialiased">
    <!-- Navbar -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-rose-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-3">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <span class="w-10 h-10 rounded-full bg-berry flex items-center justify-center text-gold text-xl shadow-md">
                            <i class="fa-solid fa-cake-candles"></i>
                        </span>
                        <div>
                            <span class="text-xl font-bold font-serif text-berry">Yorlan Cakes</span>
                            <span class="hidden sm:inline-block text-xs text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full ml-1 border border-amber-200">Palembang</span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        @if(auth()->user()->isPelanggan())
                            <a href="{{ route('customer.orders.create') }}" class="text-sm font-medium text-berry hover:text-berrydark px-3 py-1.5 rounded-lg hover:bg-rose-50 transition">
                                <i class="fa-solid fa-plus-circle mr-1 text-gold"></i> Pesan Kue
                            </a>
                            <a href="{{ route('customer.orders.index') }}" class="text-sm font-medium text-berry hover:text-berrydark px-3 py-1.5 rounded-lg hover:bg-rose-50 transition">
                                <i class="fa-solid fa-receipt mr-1"></i> Pesanan Saya
                            </a>
                        @else
                            <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-berry hover:text-berrydark px-3 py-1.5 rounded-lg hover:bg-rose-50 transition">
                                <i class="fa-solid fa-clipboard-list mr-1"></i> Kelola Pesanan
                            </a>
                            <a href="{{ route('admin.recap.index') }}" class="text-sm font-medium text-berry hover:text-berrydark px-3 py-1.5 rounded-lg hover:bg-rose-50 transition">
                                <i class="fa-solid fa-kitchen-set mr-1"></i> Rekap Dapur
                            </a>
                        @endif

                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-sm bg-rose-50 text-berry px-3 py-1.5 rounded-full border border-rose-200 hover:bg-rose-100 transition">
                                <span class="font-semibold">{{ auth()->user()->name }}</span>
                                <span class="text-xs bg-berry text-white px-2 py-0.5 rounded-full capitalize">{{ auth()->user()->role }}</span>
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </button>
                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-rose-100 py-1 z-50">
                                @if(auth()->user()->isAdminOrPemilik())
                                    <a href="{{ route('admin.quota.index') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-rose-50">Atur Kuota</a>
                                    <a href="{{ route('admin.reports.index') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-rose-50">Laporan Penjualan</a>
                                    <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-rose-50">Pengaturan Toko</a>
                                    <hr class="my-1 border-gray-100">
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-xs text-rose-700 hover:bg-rose-50">
                                        <i class="fa-solid fa-arrow-right-from-bracket mr-1"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-berry hover:text-berrydark">Masuk</a>
                        <a href="{{ route('register') }}" class="text-sm font-semibold bg-berry hover:bg-berrydark text-white px-4 py-2 rounded-xl shadow-sm transition">Daftar Akun</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Alerts Flash Message -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between mb-4 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-500 hover:text-emerald-700"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between mb-4 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button @click="show = false" class="text-rose-500 hover:text-rose-700"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
        @if(session('info'))
            <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl flex items-center justify-between mb-4 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-circle-info text-amber-600"></i>
                    <span class="text-sm font-medium">{{ session('info') }}</span>
                </div>
                <button @click="show = false" class="text-amber-500 hover:text-amber-700"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow pb-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-rose-100 py-6 mt-auto text-center text-xs text-gray-500">
        <div class="max-w-7xl mx-auto px-4">
            <p class="font-serif text-berry font-bold text-sm">Yorlan Cakes Palembang</p>
            <p class="mt-1 text-gray-600">Kue Custom Istimewa &bull; Lapis Surabaya &bull; Black Forest &bull; Brownies</p>
            <p class="mt-2 text-gray-400">&copy; {{ date('Y') }} Yorlan Cakes. Hak Cipta Dilindungi.</p>
        </div>
    </footer>
</body>
</html>
