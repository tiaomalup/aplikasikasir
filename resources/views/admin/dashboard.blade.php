<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=yes" />
  <title>Boba Bliss - Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    /* Custom responsive adjustments */
    @media (max-width: 768px) {
      .sidebar-collapsed {
        transform: translateX(-100%);
        transition: transform 0.3s ease-in-out;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        z-index: 1000;
        overflow-y: auto;
        width: 280px !important;
        background: white;
        box-shadow: 2px 0 20px rgba(0,0,0,0.1);
      }
      .sidebar-collapsed.open {
        transform: translateX(0);
      }
      .main-content-expanded {
        width: 100% !important;
      }
      .mobile-menu-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 999;
        display: none;
      }
      .mobile-menu-overlay.active {
        display: block;
      }
    }
    @media (min-width: 769px) {
      .mobile-menu-btn {
        display: none;
      }
      .mobile-menu-overlay {
        display: none !important;
      }
    }
  </style>
</head>
<body class="bg-orange-100 min-h-screen">

  <!-- Mobile Menu Overlay -->
  <div id="mobileOverlay" class="mobile-menu-overlay" onclick="closeMobileMenu()"></div>

  <!-- Header -->
  <div class="fixed bg-white text-blue-800 px-4 sm:px-6 md:px-10 py-1 z-20 w-full shadow-md">
    <div class="flex items-center justify-between py-2">
      <!-- Mobile Menu Button -->
      <button class="mobile-menu-btn p-2 hover:bg-gray-100 rounded-full md:hidden" onclick="toggleMobileMenu()">
        <span class="material-icons-outlined text-2xl text-gray-600">menu</span>
      </button>
      
      <div class="font-bold text-blue-900 text-lg sm:text-xl">Admin<span class="text-orange-600"> Boba Bliss</span></div>
      
      <div class="flex items-center text-gray-500">
        <span class="material-icons-outlined p-2 cursor-pointer hover:bg-gray-100 rounded-full text-2xl sm:text-3xl">search</span>
        <span class="material-icons-outlined p-2 cursor-pointer hover:bg-gray-100 rounded-full text-2xl sm:text-3xl">notifications</span>
        <div class="bg-center bg-cover bg-no-repeat rounded-full h-10 w-10 sm:h-12 sm:w-12 ml-1 sm:ml-2 border-2 border-orange-500" style="background-image: url(https://i.pinimg.com/564x/de/0f/3d/de0f3d06d2c6dbf29a888cf78e4c0323.jpg)"></div>
      </div>
    </div>
  </div>

  <!-- Sidebar & Main Content -->
  <div class="flex flex-row pt-24 px-3 sm:px-6 md:px-10 pb-4 relative">
    
    <!-- Sidebar -->
    <div id="sidebar" class="w-2/12 mr-6 sidebar-collapsed">
      <div class="bg-white rounded-xl shadow-lg mb-6 px-4 sm:px-6 py-4">
        <a href="{{ url('/admin/dashboard') }}" class="inline-block text-orange-600 bg-orange-50 rounded-lg my-2 w-full p-2 text-sm sm:text-base">
          <span class="material-icons-outlined float-left pr-2">dashboard</span>
          Home
          <span class="material-icons-outlined float-right">keyboard_arrow_right</span>
        </a>
        <a href="{{ url('/admin/akun') }}" class="inline-block text-gray-600 hover:text-black hover:bg-gray-50 rounded-lg my-2 w-full p-2 text-sm sm:text-base">
          <span class="material-icons-outlined float-left pr-2">people</span>
          Kelola Akun Kasir
          <span class="material-icons-outlined float-right">keyboard_arrow_right</span>
        </a>
        <a href="{{ url('/admin/produk') }}" class="inline-block text-gray-600 hover:text-black hover:bg-gray-50 rounded-lg my-2 w-full p-2 text-sm sm:text-base">
          <span class="material-icons-outlined float-left pr-2">storefront</span>
          Kelola Produk
          <span class="material-icons-outlined float-right">keyboard_arrow_right</span>
        </a>
        <a href="{{ url('/admin/transaksi') }}" class="inline-block text-gray-600 hover:text-black hover:bg-gray-50 rounded-lg my-2 w-full p-2 text-sm sm:text-base">
          <span class="material-icons-outlined float-left pr-2">sync_alt</span>
          Pantau Transaksi
          <span class="material-icons-outlined float-right">keyboard_arrow_right</span>
        </a>
        <a href="{{ url('/admin/laporan') }}" class="inline-block text-gray-600 hover:text-black hover:bg-gray-50 rounded-lg my-2 w-full p-2 text-sm sm:text-base">
          <span class="material-icons-outlined float-left pr-2">bar_chart</span>
          Laporan Transaksi
          <span class="material-icons-outlined float-right">keyboard_arrow_right</span>
        </a>
        <a href="{{ url('/admin/log-activity') }}" class="inline-block text-gray-600 hover:text-black hover:bg-gray-50 rounded-lg my-2 w-full p-2 text-sm sm:text-base">
          <span class="material-icons-outlined float-left pr-2">history</span>
          Log Activity
          <span class="material-icons-outlined float-right">keyboard_arrow_right</span>
        </a>
      </div>

      <div class="bg-white rounded-xl shadow-lg mb-6 px-4 sm:px-6 py-4">
        <a href="{{ url('/admin/profil') }}" class="inline-block text-gray-600 hover:text-black hover:bg-gray-50 rounded-lg my-2 w-full p-2 text-sm sm:text-base">
          <span class="material-icons-outlined float-left pr-2">face</span>
          Profile
          <span class="material-icons-outlined float-right">keyboard_arrow_right</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="inline-block w-full">
          @csrf
          <button type="submit" class="text-gray-600 hover:text-black hover:bg-gray-50 rounded-lg my-2 w-full p-2 text-left text-sm sm:text-base">
            <span class="material-icons-outlined float-left pr-2">power_settings_new</span>
            Log out
            <span class="material-icons-outlined float-right">keyboard_arrow_right</span>
          </button>
        </form>
      </div>
    </div>

    <!-- Main Content -->
    <div id="mainContent" class="w-10/12 main-content-expanded">
      <h2 class="text-xl sm:text-2xl font-bold mb-4 text-gray-800">Dashboard Admin</h2>

      <!-- Ringkasan Statistik -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-3 sm:p-4 flex items-center hover:shadow-lg transition-shadow">
          <span class="material-icons-outlined text-orange-500 text-3xl sm:text-4xl mr-3 sm:mr-4">trending_up</span>
          <div>
            <p class="text-gray-500 text-xs sm:text-sm">Total Penjualan</p>
            <p class="text-lg sm:text-xl font-bold text-blue-900">{{ number_format($totalPenjualan, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400">Transaksi</p>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow p-3 sm:p-4 flex items-center hover:shadow-lg transition-shadow">
          <span class="material-icons-outlined text-green-500 text-3xl sm:text-4xl mr-3 sm:mr-4">shopping_cart</span>
          <div>
            <p class="text-gray-500 text-xs sm:text-sm">Pesanan Hari Ini</p>
            <p class="text-lg sm:text-xl font-bold text-blue-900">{{ $pesananHariIni }}</p>
            <p class="text-xs text-gray-400">Rp {{ number_format($revenueHariIni, 0, ',', '.') }}</p>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow p-3 sm:p-4 flex items-center hover:shadow-lg transition-shadow">
          <span class="material-icons-outlined text-red-500 text-3xl sm:text-4xl mr-3 sm:mr-4">star</span>
          <div>
            <p class="text-gray-500 text-xs sm:text-sm">Produk Terlaris</p>
            <p class="text-base sm:text-xl font-bold text-blue-900">
              {{ $produkTerlaris ? $produkTerlaris->name : 'Belum Ada' }}
            </p>
            <p class="text-xs text-gray-400">
              {{ $produkTerlaris ? $produkTerlaris->total_quantity . ' pcs terjual' : '' }}
            </p>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow p-3 sm:p-4 flex items-center hover:shadow-lg transition-shadow">
          <span class="material-icons-outlined text-purple-500 text-3xl sm:text-4xl mr-3 sm:mr-4">account_balance_wallet</span>
          <div>
            <p class="text-gray-500 text-xs sm:text-sm">Pendapatan Bulan Ini</p>
            <p class="text-base sm:text-xl font-bold text-blue-900">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400">{{ Carbon\Carbon::now()->format('F Y') }}</p>
          </div>
        </div>
      </div>

      <!-- Statistik Tambahan -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 mb-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow p-4 text-white">
          <div class="flex justify-between items-center">
            <div>
              <p class="text-xs sm:text-sm opacity-90">Total Produk</p>
              <p class="text-xl sm:text-2xl font-bold">{{ $statistics['total_products'] }}</p>
            </div>
            <span class="material-icons-outlined text-3xl sm:text-4xl opacity-80">inventory_2</span>
          </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow p-4 text-white">
          <div class="flex justify-between items-center">
            <div>
              <p class="text-xs sm:text-sm opacity-90">Total Kasir</p>
              <p class="text-xl sm:text-2xl font-bold">{{ $statistics['total_kasir'] }}</p>
            </div>
            <span class="material-icons-outlined text-3xl sm:text-4xl opacity-80">people</span>
          </div>
        </div>
        
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl shadow p-4 text-white">
          <div class="flex justify-between items-center">
            <div>
              <p class="text-xs sm:text-sm opacity-90">Pesanan Pending</p>
              <p class="text-xl sm:text-2xl font-bold">{{ $statistics['pending_orders'] }}</p>
            </div>
            <span class="material-icons-outlined text-3xl sm:text-4xl opacity-80">pending</span>
          </div>
        </div>
      </div>

      <!-- Grafik Penjualan -->
      <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mb-6">
        <h3 class="text-base sm:text-lg font-semibold mb-4 text-gray-800">Grafik Penjualan 2 Bulan Terakhir</h3>
        <div style="position: relative; height: auto; min-height: 250px;">
          <canvas id="salesChart" style="width: 100%; height: auto; max-height: 400px;"></canvas>
        </div>
      </div>

      <!-- Transaksi Terbaru -->
      <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
        <h3 class="text-base sm:text-lg font-semibold mb-4 text-gray-800">Transaksi Terbaru</h3>
        <div class="overflow-x-auto">
          <table class="w-full min-w-[500px] md:min-w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm font-semibold text-gray-600">ID</th>
                <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm font-semibold text-gray-600">Tanggal</th>
                <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm font-semibold text-gray-600">Items</th>
                <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm font-semibold text-gray-600">Total</th>
                <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm font-semibold text-gray-600">Metode</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentOrders as $order)
              <tr class="border-b hover:bg-gray-50">
                <td class="px-3 sm:px-4 py-2 text-xs sm:text-sm">#{{ $order->id }}</td>
                <td class="px-3 sm:px-4 py-2 text-xs sm:text-sm">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-3 sm:px-4 py-2 text-xs sm:text-sm">{{ $order->items->sum('quantity') }} item</td>
                <td class="px-3 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-green-600">
                  Rp {{ number_format($order->total, 0, ',', '.') }}
                </td>
                <td class="px-3 sm:px-4 py-2 text-xs sm:text-sm">
                  <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                    {{ strtoupper($order->payment_method ?? 'CASH') }}
                  </span>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="px-3 sm:px-4 py-4 text-center text-gray-500 text-sm">Belum ada transaksi</td>
              </tr>
              @endforelse
            </tbody>
           </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // Mobile menu functions - hanya untuk responsive, tidak mengubah fungsi original
    function toggleMobileMenu() {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('mobileOverlay');
      sidebar.classList.toggle('open');
      overlay.classList.toggle('active');
      document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
    }
    
    function closeMobileMenu() {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('mobileOverlay');
      sidebar.classList.remove('open');
      overlay.classList.remove('active');
      document.body.style.overflow = '';
    }
    
    // Tutup menu saat link di klik di mobile
    document.querySelectorAll('#sidebar a, #sidebar button').forEach(el => {
      el.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
          closeMobileMenu();
        }
      });
    });
    
    // Tutup menu saat resize ke desktop
    window.addEventListener('resize', function() {
      if (window.innerWidth > 768) {
        closeMobileMenu();
        document.getElementById('sidebar').classList.remove('open');
      }
    });
    
    // Data dari controller (TIDAK DIUBAH - fungsi original tetap)
    const chartData = @json($chartData);
    
    // Inisialisasi Chart (TIDAK DIUBAH)
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: chartData.map(item => item.month),
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: chartData.map(item => item.total),
          backgroundColor: 'rgba(255, 159, 64, 0.7)',
          borderColor: 'rgba(255, 159, 64, 1)',
          borderWidth: 2,
          borderRadius: 8,
          barPercentage: 0.7
        }, {
          label: 'Jumlah Transaksi',
          data: chartData.map(item => item.count),
          backgroundColor: 'rgba(54, 162, 235, 0.7)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 2,
          borderRadius: 8,
          barPercentage: 0.7,
          yAxisID: 'y1'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: {
            position: 'top',
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                let label = context.dataset.label || '';
                if (label === 'Pendapatan (Rp)') {
                  return label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                }
                return label + ': ' + context.raw + ' transaksi';
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Pendapatan (Rp)',
              font: {
                weight: 'bold'
              }
            },
            ticks: {
              callback: function(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
              }
            }
          },
          y1: {
            position: 'right',
            beginAtZero: true,
            title: {
              display: true,
              text: 'Jumlah Transaksi',
              font: {
                weight: 'bold'
              }
            },
            grid: {
              drawOnChartArea: false
            }
          }
        }
      }
    });
    
    // Auto refresh data setiap 30 detik (TIDAK DIUBAH - fungsi original)
    setInterval(function() {
      fetch('{{ url("/dashboard/realtime-data") }}')
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Update statistik cards
            const statCards = document.querySelectorAll('.bg-white.rounded-xl.shadow.p-3, .bg-white.rounded-xl.shadow.p-4');
            if (statCards.length >= 4) {
              const totalPenjualanEl = statCards[0].querySelector('.text-lg, .text-xl');
              if (totalPenjualanEl) totalPenjualanEl.innerText = new Intl.NumberFormat('id-ID').format(data.data.total_penjualan);
              
              const pesananHariIniEl = statCards[1].querySelector('.text-lg, .text-xl');
              if (pesananHariIniEl) pesananHariIniEl.innerText = data.data.pesanan_hari_ini;
              
              const pendapatanBulanIniEl = statCards[3].querySelector('.text-base, .text-xl');
              if (pendapatanBulanIniEl) pendapatanBulanIniEl.innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.data.pendapatan_bulan_ini);
            }
          }
        })
        .catch(error => console.error('Error:', error));
    }, 30000);
  </script>
</body>
</html>