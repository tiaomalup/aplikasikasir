<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=yes, viewport-fit=cover" />
    <title>Boba Bliss - Menu Kasir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            min-height: 100vh;
        }
        
        /* Custom scrollbar */
        .custom-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: #fbbf24;
            border-radius: 10px;
        }
        
        /* Active service button */
        .active-service {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%) !important;
            color: white !important;
            border-color: transparent !important;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }
        
        /* Card hover effect */
        .menu-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
        }
        
        /* Button ripple effect */
        .btn-ripple {
            position: relative;
            overflow: hidden;
        }
        .btn-ripple:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: translate(-50%, -50%);
            transition: width 0.4s, height 0.4s;
        }
        .btn-ripple:active:after {
            width: 200px;
            height: 200px;
            opacity: 0;
        }
        
        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .cart-item {
            animation: slideIn 0.3s ease-out;
        }
        
        /* Mobile menu styles */
        @media (max-width: 768px) {
            .sidebar-mobile-open {
                transform: translateX(0) !important;
            }
        }
        
        /* Loading skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>

    <script>
        const produkData = JSON.parse(`@json($produk)`);
    </script>
</head>

<body class="min-h-screen">
    <!-- Floating Action Buttons for Mobile -->
    <div class="fixed bottom-6 left-4 right-4 flex justify-between md:hidden z-30 gap-3">
        <button onclick="toggleSidebar('menu')" class="bg-amber-500 text-white rounded-full w-14 h-14 shadow-lg hover:bg-amber-600 transition-all active:scale-95 flex items-center justify-center">
            <i class="fas fa-bars text-2xl"></i>
        </button>
        <button onclick="toggleSidebar('service')" class="bg-blue-500 text-white rounded-full w-14 h-14 shadow-lg hover:bg-blue-600 transition-all active:scale-95 flex items-center justify-center">
            <i class="fas fa-concierge-bell text-2xl"></i>
        </button>
        <button onclick="toggleSidebar('cart')" class="bg-green-500 text-white rounded-full w-14 h-14 shadow-lg hover:bg-green-600 transition-all active:scale-95 flex items-center justify-center relative">
            <i class="fas fa-shopping-cart text-2xl"></i>
            <span id="mobile-cart-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center">0</span>
        </button>
    </div>

    <!-- Mobile Overlay -->
    <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden transition-all duration-300" onclick="closeAllSidebars()"></div>

    <!-- Main Flex Container -->
    <div class="flex min-h-screen relative">
        
        <!-- ========== SIDEBAR KIRI (MENU NAVIGASI) ========== -->
        <aside id="menuSidebar" class="fixed md:relative left-0 top-0 h-full w-20 bg-white shadow-2xl md:shadow-md z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">
            <div class="flex flex-col items-center py-6 space-y-6 h-full">
                <!-- Logo kecil -->
                <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center mb-4 shadow-lg">
                    <span class="text-2xl">🧋</span>
                </div>
                
                <!-- Menu -->
                <a href="{{ route('kasir.menus') }}" class="group flex flex-col items-center justify-center w-12 h-12 rounded-xl text-gray-500 hover:bg-amber-50 hover:text-amber-500 transition-all duration-200" title="Menu">
                    <i class="fas fa-utensils text-xl"></i>
                    <span class="text-[10px] mt-1 hidden md:block">Menu</span>
                </a>
                
                <!-- Kasir / Dashboard -->
                <a href="{{ route('kasir.dashboard') }}" class="group flex flex-col items-center justify-center w-12 h-12 rounded-xl text-gray-500 hover:bg-amber-50 hover:text-amber-500 transition-all duration-200" title="Kasir">
                    <i class="fas fa-cash-register text-xl"></i>
                    <span class="text-[10px] mt-1 hidden md:block">Kasir</span>
                </a>
                
                <!-- Riwayat Transaksi -->
                <a href="{{ route('kasir.riwayat') }}" class="group flex flex-col items-center justify-center w-12 h-12 rounded-xl text-gray-500 hover:bg-amber-50 hover:text-amber-500 transition-all duration-200" title="Riwayat">
                    <i class="fas fa-history text-xl"></i>
                    <span class="text-[10px] mt-1 hidden md:block">Riwayat</span>
                </a>
                
                <!-- Spacer -->
                <div class="flex-1"></div>
                
                <!-- Logout -->
                <form method="POST" action="{{ route('kasir.logout') }}" id="logoutForm">
                    @csrf
                    <button type="button" 
                            onclick="if(confirm('Yakin ingin logout?')) this.closest('form').submit();"
                            class="group flex flex-col items-center justify-center w-12 h-12 rounded-xl text-gray-500 hover:bg-red-50 hover:text-red-500 transition-all duration-200">
                        <i class="fas fa-sign-out-alt text-xl"></i>
                        <span class="text-[10px] mt-1 hidden md:block">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ========== SIDEBAR KEDUA (TIPE LAYANAN) ========== -->
        <aside id="serviceSidebar" class="fixed md:relative left-0 md:left-20 top-0 h-full w-72 bg-white shadow-2xl md:shadow-md z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-lg">B</span>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-800">Boba <span class="text-amber-500">Bliss</span></h1>
                            <p class="text-xs text-gray-500">Kasir Panel</p>
                        </div>
                    </div>
                    <button class="md:hidden text-gray-400 hover:text-gray-600" onclick="toggleSidebar('service')">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="mt-8">
                    <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Tipe Layanan</h2>
                    <div class="space-y-3">
                        <button id="dinein-btn" onclick="selectServiceType('Dine In')"
                            class="w-full flex items-center space-x-4 px-5 py-4 rounded-xl border-2 border-gray-200 transition-all duration-200 hover:border-amber-400 text-gray-700 font-medium group">
                            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center group-hover:bg-amber-200 transition">
                                <i class="fas fa-utensils text-amber-600"></i>
                            </div>
                            <span class="flex-1 text-left">Dine In</span>
                            <i class="fas fa-chevron-right text-gray-300 text-sm"></i>
                        </button>

                        <button id="takeaway-btn" onclick="selectServiceType('Take Away')"
                            class="w-full flex items-center space-x-4 px-5 py-4 rounded-xl border-2 border-gray-200 transition-all duration-200 hover:border-amber-400 text-gray-700 font-medium group">
                            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center group-hover:bg-amber-200 transition">
                                <i class="fas fa-shopping-bag text-amber-600"></i>
                            </div>
                            <span class="flex-1 text-left">Take Away</span>
                            <i class="fas fa-chevron-right text-gray-300 text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ========== MAIN CONTENT (MENU PRODUK) ========== -->
        <main class="flex-1 p-4 md:p-8 pb-24 md:pb-8 transition-all duration-300">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Daftar Menu</h2>
                <p class="text-gray-600 text-sm">Pilih minuman favorit pelanggan</p>
            </div>

            <!-- Menu Grid -->
            <div id="menu-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                <!-- Loading skeleton -->
                <div class="skeleton rounded-2xl h-80"></div>
                <div class="skeleton rounded-2xl h-80"></div>
                <div class="skeleton rounded-2xl h-80"></div>
                <div class="skeleton rounded-2xl h-80"></div>
            </div>
        </main>

        <!-- ========== SIDEBAR KANAN (KERANJANG) ========== -->
        <aside id="cartSidebar" class="fixed md:relative right-0 top-0 h-full w-full sm:w-96 bg-white shadow-2xl md:shadow-md z-40 transform translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
            <!-- Header Keranjang -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Keranjang</h3>
                            <p class="text-xs text-gray-500">Pesanan saat ini</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span id="cart-count" class="bg-amber-100 text-amber-700 text-sm font-bold px-3 py-1 rounded-full">0</span>
                        <button class="md:hidden text-gray-400 hover:text-gray-600" onclick="toggleSidebar('cart')">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Info Service Type -->
            <div id="selected-service-info" class="hidden m-4 p-3 bg-gradient-to-r from-amber-50 to-yellow-50 rounded-xl border border-amber-200">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-map-marker-alt text-amber-600"></i>
                    <p class="text-sm text-amber-800 font-semibold" id="selected-service-text"></p>
                </div>
            </div>

            <!-- Empty State -->
            <div id="cart-empty" class="flex-1 flex flex-col items-center justify-center text-gray-400 space-y-3 py-10">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-shopping-basket text-4xl text-gray-300"></i>
                </div>
                <p class="text-sm font-medium text-gray-500">Keranjang Kosong</p>
                <p class="text-xs text-gray-400">Belum ada item yang dipilih</p>
            </div>

            <!-- Cart Items List -->
            <ul id="cart-items" class="flex-1 overflow-y-auto custom-scroll px-4 hidden divide-y divide-gray-100"></ul>

            <!-- Footer Total -->
            <div class="border-t border-gray-100 p-6 bg-white">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-600 font-medium">Total Pesanan</span>
                    <span class="text-2xl font-bold text-gray-800">Rp <span id="cart-total">0</span></span>
                </div>

                <button onclick="confirmOrder()"
                    class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white py-4 rounded-xl font-bold transition-all hover:shadow-lg hover:scale-[1.02] active:scale-95 flex items-center justify-center space-x-2 btn-ripple">
                    <i class="fas fa-check-circle"></i>
                    <span>Konfirmasi Pesanan</span>
                </button>
            </div>
        </aside>
    </div>

    <script>
        let cart = [];
        let serviceType = "";

        // Responsive sidebar functions
        function toggleSidebar(type) {
            const menuSidebar = document.getElementById('menuSidebar');
            const serviceSidebar = document.getElementById('serviceSidebar');
            const cartSidebar = document.getElementById('cartSidebar');
            const overlay = document.getElementById('mobileOverlay');
            
            // Close all first
            menuSidebar.classList.remove('translate-x-0');
            serviceSidebar.classList.remove('translate-x-0');
            cartSidebar.classList.remove('translate-x-0');
            
            if (type === 'menu') {
                menuSidebar.classList.add('translate-x-0');
            } else if (type === 'service') {
                serviceSidebar.classList.add('translate-x-0');
            } else if (type === 'cart') {
                cartSidebar.classList.add('translate-x-0');
            }
            
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeAllSidebars() {
            document.getElementById('menuSidebar').classList.remove('translate-x-0');
            document.getElementById('serviceSidebar').classList.remove('translate-x-0');
            document.getElementById('cartSidebar').classList.remove('translate-x-0');
            document.getElementById('mobileOverlay').classList.add('hidden');
            document.body.style.overflow = '';
        }
        
        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeAllSidebars();
        });

        const menuItems = (produkData || []).map(item => ({
            id: item.id,
            nama: item.nama_produk,
            harga: parseInt(item.harga),
            gambar: item.gambar,
            stok: item.stok
        }));

        function selectServiceType(type) {
            serviceType = type;
            const infoBox = document.getElementById("selected-service-info");
            const infoText = document.getElementById("selected-service-text");
            
            infoBox.classList.remove("hidden");
            infoText.innerHTML = `<i class="fas fa-${type === 'Dine In' ? 'utensils' : 'shopping-bag'} mr-1"></i> ${type}`;

            document.getElementById("dinein-btn").classList.remove("active-service");
            document.getElementById("takeaway-btn").classList.remove("active-service");

            if (type === "Dine In") {
                document.getElementById("dinein-btn").classList.add("active-service");
            } else {
                document.getElementById("takeaway-btn").classList.add("active-service");
            }
            
            // Auto close on mobile
            if (window.innerWidth < 768) {
                setTimeout(() => closeAllSidebars(), 300);
            }
        }

        function loadMenu() {
            const menuContainer = document.getElementById("menu-container");
            if (!menuItems.length) {
                menuContainer.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Belum ada menu tersedia</p>
                    </div>
                `;
                return;
            }

            menuContainer.innerHTML = "";
            menuItems.forEach(item => {
                const isOutOfStock = item.stok == 0;
                menuContainer.innerHTML += `
                    <div class="menu-card bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                        <div class="relative h-48 overflow-hidden bg-gradient-to-br from-amber-50 to-orange-50">
                            <img src="/storage/${item.gambar}" 
                                 onerror="this.src='https://via.placeholder.com/300x200?text=Boba'"
                                 class="w-full h-full object-cover ${isOutOfStock ? 'grayscale opacity-40' : ''} hover:scale-110 transition-transform duration-500" />
                            ${isOutOfStock ? '<div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center"><span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">STOK HABIS</span></div>' : ''}
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-gray-800 text-base mb-1 line-clamp-1">${item.nama}</h3>
                            <p class="text-amber-600 font-bold text-lg mb-3">Rp ${item.harga.toLocaleString("id-ID")}</p>
                            
                            ${isOutOfStock ? `
                                <div class="text-center py-2">
                                    <span class="text-xs text-red-500 font-medium">Stok tersisa: ${item.stok}</span>
                                </div>
                            ` : `
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-400">Stok: ${item.stok}</span>
                                    <div class="flex items-center bg-gray-100 rounded-xl p-1">
                                        <button onclick="updateCart(${item.id}, -1)" class="w-8 h-8 flex items-center justify-center bg-white rounded-lg shadow-sm text-gray-500 hover:text-red-500 transition-colors">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>
                                        <span id="qty-${item.id}" class="mx-3 font-bold text-gray-700 text-sm min-w-[20px] text-center">0</span>
                                        <button onclick="updateCart(${item.id}, 1)" class="w-8 h-8 flex items-center justify-center bg-amber-400 rounded-lg shadow-sm text-white hover:bg-amber-500 transition-colors">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            `}
                        </div>
                    </div>
                `;
            });
        }

        function updateCart(id, change) {
            const product = menuItems.find(p => p.id === id);
            let found = cart.find(item => item.id === id);

            if (change > 0 && found && found.quantity >= product.stok) {
                alert("⚠️ Stok tidak mencukupi!");
                return;
            }

            if (found) {
                found.quantity += change;
                if (found.quantity <= 0) {
                    cart = cart.filter(item => item.id !== id);
                }
            } else if (change > 0) {
                cart.push({ id: product.id, name: product.nama, price: product.harga, quantity: 1, stok: product.stok });
            }

            renderCart();
        }

        function renderCart() {
            const cartItemsEl = document.getElementById("cart-items");
            const cartTotal = document.getElementById("cart-total");
            const cartCount = document.getElementById("cart-count");
            const emptyState = document.getElementById("cart-empty");
            const mobileCartBadge = document.getElementById("mobile-cart-badge");

            if (cart.length === 0) {
                cartItemsEl.classList.add("hidden");
                emptyState.classList.remove("hidden");
            } else {
                cartItemsEl.classList.remove("hidden");
                emptyState.classList.add("hidden");
            }

            cartItemsEl.innerHTML = "";
            let total = 0;
            let totalItems = 0;

            cart.forEach((item, idx) => {
                total += item.price * item.quantity;
                totalItems += item.quantity;
                cartItemsEl.innerHTML += `
                    <li class="cart-item py-3 flex justify-between items-center">
                        <div class="flex-1 pr-3">
                            <p class="font-semibold text-gray-800 text-sm">${item.name}</p>
                            <p class="text-xs text-gray-500">${item.quantity} x Rp ${item.price.toLocaleString("id-ID")}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-gray-700 text-sm">Rp ${(item.price * item.quantity).toLocaleString("id-ID")}</span>
                            <button onclick="updateCart(${item.id}, -1)" class="w-7 h-7 bg-red-50 rounded-lg text-red-500 hover:bg-red-100 transition">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </div>
                    </li>
                `;
                
                const qtyEl = document.getElementById(`qty-${item.id}`);
                if (qtyEl) qtyEl.textContent = item.quantity;
            });

            menuItems.forEach(mi => {
                if (!cart.find(c => c.id === mi.id)) {
                    const el = document.getElementById(`qty-${mi.id}`);
                    if (el) el.textContent = "0";
                }
            });

            cartTotal.textContent = total.toLocaleString("id-ID");
            cartCount.textContent = totalItems;
            if (mobileCartBadge) mobileCartBadge.textContent = totalItems;
        }

        function confirmOrder() {
            if (!serviceType) { 
                alert("⚠️ Silakan pilih tipe layanan terlebih dahulu!");
                if (window.innerWidth < 768) toggleSidebar('service');
                return; 
            }
            if (cart.length === 0) { 
                alert("⚠️ Keranjang masih kosong!");
                return; 
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            const confirmBtn = event.target.closest('button');
            const originalText = confirmBtn.innerHTML;
            confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            confirmBtn.disabled = true;

            fetch("/orders", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrfToken },
                body: JSON.stringify({
                    customerId: "CUST-" + Math.floor(Math.random() * 100000),
                    cart: cart,
                    total: total,
                    serviceType: serviceType,
                    status: "pending"
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(`✅ Pesanan #${data.order_id} berhasil dikirim ke kasir!`);
                    window.location.href = "/kasir/dashboard";
                } else {
                    alert("❌ Gagal memproses pesanan. Silakan coba lagi.");
                    confirmBtn.innerHTML = originalText;
                    confirmBtn.disabled = false;
                }
            })
            .catch(err => {
                console.error(err);
                alert("❌ Terjadi kesalahan jaringan. Pastikan server menyala.");
                confirmBtn.innerHTML = originalText;
                confirmBtn.disabled = false;
            });
        }

        // Initialize
        document.addEventListener("DOMContentLoaded", () => {
            loadMenu();
            
            // Close sidebars on window resize to desktop
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    if (window.innerWidth >= 768) {
                        closeAllSidebars();
                    }
                }, 250);
            });
        });
    </script>
</body>
</html>