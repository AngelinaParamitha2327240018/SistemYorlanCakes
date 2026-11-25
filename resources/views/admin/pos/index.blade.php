<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS Kasir - Yorlan Cakes Palembang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans h-screen flex flex-col overflow-hidden" x-data="posApp()">

    <!-- Topbar Kasir POS -->
    <header class="bg-amber-900 text-white px-6 py-3 flex items-center justify-between shadow-md shrink-0">
        <div class="flex items-center space-x-3">
            <div class="w-9 h-9 rounded-xl bg-amber-500 flex items-center justify-center font-bold text-lg text-white">
                <i class="fa-solid fa-cash-register"></i>
            </div>
            <div>
                <h1 class="font-extrabold text-base tracking-wide leading-tight">YORLAN CAKES — TERMINAL POS KASIR</h1>
                <p class="text-[11px] text-amber-200">Kasir: {{ auth()->user()->name }} | Tanggal: {{ date('d M Y') }}</p>
            </div>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.pos.history') }}" target="_blank" class="text-xs bg-amber-800 hover:bg-amber-700 px-3 py-1.5 rounded-lg font-semibold transition">
                <i class="fa-solid fa-clock-rotate-left mr-1"></i> Riwayat Penjualan
            </a>
            <a href="{{ route('admin.dashboard') }}" class="text-xs bg-amber-700 hover:bg-amber-600 px-3 py-1.5 rounded-lg font-semibold transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Admin
            </a>
        </div>
    </header>

    <!-- Main Workspace (Split Screen: Kiri Produk, Kanan Keranjang) -->
    <div class="flex-1 flex min-h-0 overflow-hidden">

        <!-- KIRI: GRID KATALOG PRODUK -->
        <div class="flex-1 flex flex-col p-4 bg-gray-50 border-r border-gray-200 overflow-hidden">
            <!-- Filter Kategori & Search Bar -->
            <div class="mb-4 flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="flex items-center space-x-2 overflow-x-auto w-full sm:w-auto pb-1">
                    <button @click="selectedCategory = 'all'" :class="selectedCategory === 'all' ? 'bg-amber-700 text-white' : 'bg-white text-gray-700 hover:bg-amber-50'" class="px-3 py-1.5 rounded-xl text-xs font-bold shadow-sm whitespace-nowrap transition">
                        Semua Produk
                    </button>
                    @foreach($categories as $cat)
                        <button @click="selectedCategory = {{ $cat->id }}" :class="selectedCategory === {{ $cat->id }} ? 'bg-amber-700 text-white' : 'bg-white text-gray-700 hover:bg-amber-50'" class="px-3 py-1.5 rounded-xl text-xs font-bold shadow-sm whitespace-nowrap transition">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>

                <div class="relative w-full sm:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-gray-400 text-xs"></i>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama / kode produk..." class="w-full pl-8 pr-3 py-1.5 bg-white border border-gray-300 rounded-xl text-xs focus:ring-amber-500 focus:outline-none">
                </div>
            </div>

            <!-- Grid Kartu Produk -->
            <div class="flex-1 overflow-y-auto pr-1">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                    <template x-for="product in filteredProducts" :key="product.id">
                        <div @click="addToCart(product)" class="bg-white rounded-xl p-3 border border-gray-200 hover:border-amber-500 hover:shadow-md cursor-pointer transition flex flex-col justify-between select-none">
                            <div>
                                <div class="w-full h-20 bg-amber-50 rounded-lg flex items-center justify-center text-amber-700 font-bold text-xl mb-2">
                                    <i class="fa-solid fa-cake-candles"></i>
                                </div>
                                <span class="text-[10px] text-gray-400 font-mono" x-text="product.product_code"></span>
                                <h4 class="text-xs font-bold text-gray-800 line-clamp-2" x-text="product.name"></h4>
                            </div>
                            <div class="mt-2 pt-2 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-xs font-black text-amber-900" x-text="'Rp' + Number(product.selling_price).toLocaleString('id-ID')"></span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-gray-100 text-gray-600 font-semibold" x-text="'Stok: ' + product.stock_quantity"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- KANAN: KERANJANG BELANJA & PEMBAYARAN -->
        <div class="w-96 bg-white flex flex-col shadow-xl z-10 shrink-0">
            <!-- Header Keranjang -->
            <div class="p-4 border-b flex items-center justify-between bg-amber-50/50">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-bag-shopping text-amber-700"></i>
                    <h3 class="font-bold text-sm text-gray-800">Keranjang Transaksi</h3>
                </div>
                <button @click="clearCart()" class="text-xs text-rose-600 hover:underline font-semibold" x-show="cart.length > 0">
                    Reset
                </button>
            </div>

            <!-- Customer Name Input -->
            <div class="p-3 border-b bg-white">
                <input type="text" x-model="customerName" placeholder="Nama Pelanggan (opsional / walk-in)" class="w-full border rounded-lg px-3 py-1.5 text-xs">
            </div>

            <!-- List Item di Keranjang -->
            <div class="flex-1 overflow-y-auto p-3 space-y-2">
                <template x-for="(item, index) in cart" :key="item.product_id">
                    <div class="p-2.5 rounded-xl border border-gray-100 bg-gray-50 flex items-center justify-between text-xs">
                        <div class="flex-1 pr-2">
                            <h5 class="font-bold text-gray-800 leading-tight" x-text="item.name"></h5>
                            <span class="text-[11px] text-gray-500" x-text="'Rp' + Number(item.price).toLocaleString('id-ID')"></span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button @click="decrementQty(index)" class="w-6 h-6 rounded bg-gray-200 hover:bg-gray-300 font-bold text-gray-700">-</button>
                            <span class="font-bold text-sm w-5 text-center" x-text="item.quantity"></span>
                            <button @click="incrementQty(index)" class="w-6 h-6 rounded bg-gray-200 hover:bg-gray-300 font-bold text-gray-700">+</button>
                            <button @click="removeFromCart(index)" class="text-rose-500 hover:text-rose-700 ml-1"><i class="fa-solid fa-trash-can text-xs"></i></button>
                        </div>
                    </div>
                </template>
                <div x-show="cart.length === 0" class="py-16 text-center text-gray-300 text-xs">
                    <i class="fa-solid fa-cart-shopping text-3xl mb-2"></i>
                    <p>Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambah.</p>
                </div>
            </div>

            <!-- Panel Total & Kalkulasi Bayar -->
            <div class="p-4 border-t bg-amber-50/30 space-y-3">
                <div class="space-y-1.5 text-xs text-gray-600">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span class="font-bold" x-text="'Rp' + subtotal.toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Diskon (Rp):</span>
                        <input type="number" x-model.number="discount" min="0" class="w-24 border rounded px-2 py-0.5 text-right text-xs">
                    </div>
                    <div class="flex justify-between font-black text-gray-900 text-base pt-2 border-t border-gray-200">
                        <span>Total Bayar:</span>
                        <span class="text-amber-900" x-text="'Rp' + grandTotal.toLocaleString('id-ID')"></span>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1">Metode Bayar:</label>
                    <div class="grid grid-cols-3 gap-1.5">
                        <button type="button" @click="paymentMethod = 'cash'; updateAmountPaid()" :class="paymentMethod === 'cash' ? 'bg-amber-700 text-white font-bold' : 'bg-gray-100 text-gray-700'" class="py-1.5 rounded-lg text-xs transition">
                            Tunai
                        </button>
                        <button type="button" @click="paymentMethod = 'transfer'; updateAmountPaid()" :class="paymentMethod === 'transfer' ? 'bg-amber-700 text-white font-bold' : 'bg-gray-100 text-gray-700'" class="py-1.5 rounded-lg text-xs transition">
                            Transfer
                        </button>
                        <button type="button" @click="paymentMethod = 'qris'; updateAmountPaid()" :class="paymentMethod === 'qris' ? 'bg-amber-700 text-white font-bold' : 'bg-gray-100 text-gray-700'" class="py-1.5 rounded-lg text-xs transition">
                            QRIS
                        </button>
                    </div>
                </div>

                <!-- Input Uang Diterima & Kembalian (Khusus Tunai) -->
                <div x-show="paymentMethod === 'cash'" class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-gray-700">Uang Diterima:</span>
                        <input type="number" x-model.number="amountPaid" class="w-32 border rounded-lg px-2 py-1 text-right text-sm font-bold focus:ring-amber-500">
                    </div>
                    <div class="flex justify-between text-xs font-bold text-emerald-700 bg-emerald-50 p-2 rounded-lg">
                        <span>Kembalian:</span>
                        <span x-text="'Rp' + changeAmount.toLocaleString('id-ID')"></span>
                    </div>
                </div>

                <!-- Tombol Proses Transaksi -->
                <button @click="processPayment()" :disabled="cart.length === 0 || isProcessing" class="w-full bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white font-black py-3 rounded-xl shadow-md text-sm transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-check-circle" x-show="!isProcessing"></i>
                    <i class="fa-solid fa-spinner fa-spin" x-show="isProcessing"></i>
                    <span x-text="isProcessing ? 'Memproses Transaksi...' : 'Bayar & Selesaikan (F9)'"></span>
                </button>
            </div>
        </div>

    </div>

    <!-- Modal Struk Sukses -->
    <div x-show="showSuccessModal" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4" x-cloak>
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full shadow-2xl text-center space-y-4">
            <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-2xl mx-auto">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-lg text-gray-800">Transaksi Berhasil!</h4>
                <p class="text-xs text-gray-500 mt-1" x-text="'No. Transaksi: ' + lastTransactionNumber"></p>
                <p class="text-xs text-emerald-700 font-bold mt-1" x-text="'Kembalian: Rp' + lastChange.toLocaleString('id-ID')"></p>
            </div>
            <div class="flex flex-col space-y-2 pt-2">
                <a :href="'/pos/transaksi/' + lastTransactionId + '/struk'" target="_blank" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 rounded-xl text-xs transition flex items-center justify-center space-x-1">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Struk Thermal (PDF)</span>
                </a>
                <button @click="resetAfterSuccess()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 rounded-xl text-xs transition">
                    Transaksi Baru (ESC)
                </button>
            </div>
        </div>
    </div>

    <script>
        function posApp() {
            return {
                products: {!! json_encode($products) !!},
                selectedCategory: 'all',
                searchQuery: '',
                cart: [],
                customerName: '',
                discount: 0,
                paymentMethod: 'cash',
                amountPaid: 0,
                isProcessing: false,
                showSuccessModal: false,
                lastTransactionId: null,
                lastTransactionNumber: '',
                lastChange: 0,

                get filteredProducts() {
                    return this.products.filter(p => {
                        const matchCat = (this.selectedCategory === 'all') || (p.category_id === this.selectedCategory);
                        const matchQuery = (p.name.toLowerCase().includes(this.searchQuery.toLowerCase())) ||
                                           (p.product_code.toLowerCase().includes(this.searchQuery.toLowerCase()));
                        return matchCat && matchQuery;
                    });
                },

                get subtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                },

                get grandTotal() {
                    return Math.max(0, this.subtotal - (this.discount || 0));
                },

                get changeAmount() {
                    if (this.paymentMethod !== 'cash') return 0;
                    return Math.max(0, (this.amountPaid || 0) - this.grandTotal);
                },

                addToCart(product) {
                    const existing = this.cart.find(c => c.product_id === product.id);
                    if (existing) {
                        if (existing.quantity < product.stock_quantity) {
                            existing.quantity++;
                        } else {
                            alert('Stok produk telah mencapai batas maksimum tersedia!');
                        }
                    } else {
                        this.cart.push({
                            product_id: product.id,
                            name: product.name,
                            price: parseFloat(product.selling_price),
                            quantity: 1,
                            max_stock: product.stock_quantity,
                        });
                    }
                    this.updateAmountPaid();
                },

                incrementQty(index) {
                    if (this.cart[index].quantity < this.cart[index].max_stock) {
                        this.cart[index].quantity++;
                        this.updateAmountPaid();
                    } else {
                        alert('Stok di rak etalase tidak mencukupi.');
                    }
                },

                decrementQty(index) {
                    if (this.cart[index].quantity > 1) {
                        this.cart[index].quantity--;
                    } else {
                        this.cart.splice(index, 1);
                    }
                    this.updateAmountPaid();
                },

                removeFromCart(index) {
                    this.cart.splice(index, 1);
                    this.updateAmountPaid();
                },

                clearCart() {
                    this.cart = [];
                    this.discount = 0;
                    this.amountPaid = 0;
                },

                updateAmountPaid() {
                    if (this.paymentMethod === 'cash') {
                        // Bulatkan ke kelipatan 10.000 terdekat
                        this.amountPaid = Math.ceil(this.grandTotal / 10000) * 10000;
                    } else {
                        this.amountPaid = this.grandTotal;
                    }
                },

                async processPayment() {
                    if (this.cart.length === 0) return;
                    if (this.paymentMethod === 'cash' && this.amountPaid < this.grandTotal) {
                        alert('Nominal uang tunai kurang dari total tagihan!');
                        return;
                    }

                    this.isProcessing = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const response = await fetch("{{ route('pos.process') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                            },
                            body: JSON.stringify({
                                customer_name: this.customerName,
                                payment_method: this.paymentMethod,
                                discount: this.discount,
                                amount_paid: this.amountPaid,
                                items: this.cart.map(c => ({ product_id: c.product_id, quantity: c.quantity }))
                            })
                        });

                        const res = await response.json();
                        if (res.success) {
                            this.lastTransactionId = res.transaction_id;
                            this.lastTransactionNumber = res.transaction_number;
                            this.lastChange = res.change_amount;
                            this.showSuccessModal = true;
                        } else {
                            alert(res.message || 'Terjadi kesalahan saat memproses.');
                        }
                    } catch (e) {
                        alert('Gagal menghubungi server: ' + e.message);
                    } finally {
                        this.isProcessing = false;
                    }
                },

                resetAfterSuccess() {
                    this.showSuccessModal = false;
                    this.clearCart();
                    this.customerName = '';
                    window.location.reload(); // Segarkan stok terbaru
                }
            }
        }
    </script>
</body>
</html>
