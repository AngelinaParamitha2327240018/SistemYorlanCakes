<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Yorlan Cakes Palembang</title>
    <!-- Tailwind CSS CDN -->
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
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-amber-50 text-gray-800 font-sans antialiased flex min-h-screen" x-data="{ sidebarOpen: true }">

    <!-- Sidebar Navigasi -->
    <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="bg-amber-900 text-amber-50 flex flex-col transition-all duration-300 shadow-xl z-30 fixed inset-y-0 left-0 lg:static">
        <!-- Logo / Brand -->
        <div class="p-4 flex items-center justify-between border-b border-amber-800/60">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 overflow-hidden">
                <div class="w-10 h-10 rounded-xl bg-amber-500 flex items-center justify-center text-white font-bold text-xl shadow-md shrink-0">
                    <i class="fa-solid fa-cake-candles"></i>
                </div>
                <div x-show="sidebarOpen" class="leading-tight">
                    <h1 class="font-extrabold text-lg tracking-wide text-white">YORLAN CAKES</h1>
                    <p class="text-xs text-amber-200">POS & Bakery System</p>
                </div>
            </a>
            <button @click="sidebarOpen = !sidebarOpen" class="text-amber-200 hover:text-white lg:block hidden">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <!-- Menu Navigasi -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <div class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-amber-300" x-show="sidebarOpen">Utama</div>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                <span x-show="sidebarOpen">Dashboard</span>
            </a>

            <div class="px-3 pt-4 pb-2 text-[10px] font-bold uppercase tracking-wider text-amber-300" x-show="sidebarOpen">Custom Cake</div>

            <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-clipboard-list w-5 text-center"></i>
                <span x-show="sidebarOpen">Pesanan Masuk</span>
            </a>

            <a href="{{ route('admin.quota.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.quota.*') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-calendar-check w-5 text-center"></i>
                <span x-show="sidebarOpen">Kuota Produksi</span>
            </a>

            <a href="{{ route('admin.recap.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.recap.*') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-print w-5 text-center"></i>
                <span x-show="sidebarOpen">Rekap Produksi Dapur</span>
            </a>

            <div class="px-3 pt-4 pb-2 text-[10px] font-bold uppercase tracking-wider text-amber-300" x-show="sidebarOpen">Kasir & Etalase</div>

            <a href="{{ route('pos.index') }}" target="_blank" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition bg-amber-500 hover:bg-amber-400 text-amber-950 font-bold shadow-md">
                <i class="fa-solid fa-cash-register w-5 text-center"></i>
                <span x-show="sidebarOpen">Terminal POS (Kasir) <i class="fa-solid fa-arrow-up-right-from-square text-xs ml-1"></i></span>
            </a>

            <a href="{{ route('admin.pos.history') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.pos.history') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-receipt w-5 text-center"></i>
                <span x-show="sidebarOpen">Riwayat Transaksi POS</span>
            </a>

            <a href="{{ route('admin.pos.recap') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.pos.recap') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-file-invoice-dollar w-5 text-center"></i>
                <span x-show="sidebarOpen">Rekapitulasi POS</span>
            </a>

            <div class="px-3 pt-4 pb-2 text-[10px] font-bold uppercase tracking-wider text-amber-300" x-show="sidebarOpen">Gudang & Rak</div>

            <a href="{{ route('admin.warehouse.racks') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.warehouse.racks*') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-boxes-stacked w-5 text-center"></i>
                <span x-show="sidebarOpen">Sistem Rak Gudang</span>
            </a>

            <a href="{{ route('admin.warehouse.products') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.warehouse.products*') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-tag w-5 text-center"></i>
                <span x-show="sidebarOpen">Katalog Produk</span>
            </a>

            <a href="{{ route('admin.warehouse.stock') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.warehouse.stock*') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-layer-group w-5 text-center"></i>
                <span x-show="sidebarOpen">Stok Per Rak</span>
            </a>

            <a href="{{ route('admin.warehouse.movements') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.warehouse.movements*') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-dolly w-5 text-center"></i>
                <span x-show="sidebarOpen">Pergerakan Stok (Mutasi)</span>
            </a>

            <div class="px-3 pt-4 pb-2 text-[10px] font-bold uppercase tracking-wider text-amber-300" x-show="sidebarOpen">Laporan & Eksekutif</div>

            <a href="{{ route('admin.reports.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-amber-600 text-white shadow' : 'hover:bg-amber-800 text-amber-100' }}">
                <i class="fa-solid fa-file-pdf w-5 text-center"></i>
                <span x-show="sidebarOpen">Laporan Penjualan (PDF)</span>
            </a>
        </nav>

        <!-- User Profile Card -->
        <div class="p-3 border-t border-amber-800/60 bg-amber-950/40">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3 overflow-hidden">
                    <div class="w-9 h-9 rounded-full bg-amber-700 flex items-center justify-center font-bold text-white text-sm shrink-0">
                        {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                    </div>
                    <div x-show="sidebarOpen" class="truncate">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <span class="inline-block px-1.5 py-0.5 text-[10px] font-bold uppercase rounded bg-amber-600 text-white">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" x-show="sidebarOpen">
                    @csrf
                    <button type="submit" title="Logout" class="text-amber-300 hover:text-rose-400 p-1.5 transition">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Topbar Header -->
        <header class="bg-white border-b border-amber-100 px-6 py-4 flex items-center justify-between shadow-sm sticky top-0 z-20">
            <div class="flex items-center space-x-4">
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-amber-700 lg:hidden block">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">@yield('page_title', 'Dashboard')</h2>
                    <p class="text-xs text-gray-500">Jl. Mayor Ruslan No. 1590, Palembang | Telp: +62 877-8536-0169</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('home') }}" target="_blank" class="text-xs bg-amber-100 hover:bg-amber-200 text-amber-800 px-3 py-1.5 rounded-full font-medium transition flex items-center space-x-1">
                    <i class="fa-solid fa-globe"></i>
                    <span>Lihat Web Pelanggan</span>
                </a>
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-semibold text-gray-700">{{ now()->translatedFormat('l, d F Y') }}</div>
                    <div class="text-xs text-emerald-600 font-bold"><i class="fa-solid fa-circle text-[8px]"></i> Server Online</div>
                </div>
            </div>
        </header>

        <!-- Flash Message Alerts -->
        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm flex items-center justify-between">
                    <div class="flex items-center space-x-3 text-emerald-800">
                        <i class="fa-solid fa-circle-check text-xl text-emerald-600"></i>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-emerald-500 hover:text-emerald-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" class="mb-4 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg shadow-sm flex items-center justify-between">
                    <div class="flex items-center space-x-3 text-rose-800">
                        <i class="fa-solid fa-triangle-exclamation text-xl text-rose-600"></i>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-rose-500 hover:text-rose-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if(session('warning'))
                <div x-data="{ show: true }" x-show="show" class="mb-4 bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-lg shadow-sm flex items-center justify-between">
                    <div class="flex items-center space-x-3 text-amber-800">
                        <i class="fa-solid fa-bell text-xl text-amber-600"></i>
                        <span class="text-sm font-medium">{{ session('warning') }}</span>
                    </div>
                    <button @click="show = false" class="text-amber-500 hover:text-amber-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
