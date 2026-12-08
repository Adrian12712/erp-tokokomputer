<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ERP Toko Komputer')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-800">

    <div class="min-h-screen flex flex-col">
        <!-- Top Navigation Bar -->
        <header class="bg-slate-900 text-white shadow-md z-10 flex justify-between items-center px-6 py-3">
            <div class="flex items-center space-x-3">
                <i class="fa-solid fa-desktop text-blue-400 text-xl"></i>
                <span class="font-bold text-lg tracking-wide">ERP Toko Komputer</span>
            </div>
            <div class="flex items-center space-x-4 text-sm">
                <div class="text-right">
                    <span class="block font-semibold">{{ Auth::user()->full_name }}</span>
                    <span class="inline-block bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">
                        {{ Auth::user()->role_code }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1.5 rounded-lg transition font-medium flex items-center space-x-1">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <div class="flex flex-1">
            <!-- Sidebar Navigasi Dinamis -->
            <aside class="w-64 bg-slate-800 text-slate-300 flex-shrink-0 p-4 space-y-6">
                <div class="text-xs uppercase font-bold text-slate-500 tracking-wider px-3">Menu Utama</div>
                <nav class="space-y-1 text-sm">
                    <!-- Dashboard (Semua Role) -->
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                        <i class="fa-solid fa-chart-line w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('hr.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('hr.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                    <i class="fa-solid fa-id-card-clip w-5"></i>
                    <span>HR & Absensi</span>
                    </a>

                    @php $role = Auth::user()->role_code; @endphp

                    <!-- Menu ADMIN -->
                    @if($role === 'ADMIN')
                        <div class="pt-4 text-xs uppercase font-bold text-slate-500 tracking-wider px-3">Administrasi</div>
                        <a href="{{ route('users.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-users w-5"></i>
                            <span>Kelola Pengguna</span>
                        </a>
                        <a href="{{ route('settings.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-slate-200' }}">
                            <i class="fa-solid fa-sliders w-4 text-center"></i>
                            <span>Pengaturan Toko</span>
                        </a>
                        <a href="{{ route('audit.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('audit.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-clock-rotate-left w-5"></i>
                            <span>Audit Log Sistem</span>
                        </a>
                    @endif

                    <!-- Menu MANAGER -->
                    @if($role === 'MANAGER' || $role === 'ADMIN')
                        <div class="pt-4 text-xs uppercase font-bold text-slate-500 tracking-wider px-3">Manajemen</div>
                        <a href="{{ route('manager.reports') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('manager.reports') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-file-invoice-dollar w-5"></i>
                            <span>Laporan Laba Rugi</span>
                        </a>
                        <a href="{{ route('manager.approvals') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('manager.approvals') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-user-check w-5"></i>
                            <span>Persetujuan (Approval)</span>
                        </a>
                        <a href="{{ route('finance.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('finance.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                        <i class="fa-solid fa-wallet w-5"></i>
                        <span>Keuangan & Utang PO</span>
                        </a>
                    @endif

                    <!-- Menu KASIR -->
                    @if($role === 'KASIR' || $role === 'ADMIN')
                        <div class="pt-4 text-xs uppercase font-bold text-slate-500 tracking-wider px-3">Penjualan</div>
                        <a href="{{ route('pos.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('pos.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-cash-register w-5"></i>
                            <span>POS & Rakit PC</span>
                        </a>
                        <a href="{{ route('warranty.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('warranty.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-barcode w-5"></i>
                            <span>Cek Garansi (SN)</span>
                        </a>
                        <a href="{{ route('customers.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('customers.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-address-book w-5"></i>
                            <span>Pelanggan (CRM)</span>
                        </a>
                    @endif

                    <!-- Menu TEKNISI -->
                    @if($role === 'TEKNISI' || $role === 'ADMIN')
                        <div class="pt-4 text-xs uppercase font-bold text-slate-500 tracking-wider px-3">Layanan Servis</div>
                        <a href="{{ route('service.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('service.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-screwdriver-wrench w-5"></i>
                            <span>Servis & STTP</span>
                        </a>
                    @endif

                    <!-- Menu GUDANG / ADMIN -->
                    @if($role === 'GUDANG' || $role === 'ADMIN')
                        <div class="pt-4 text-xs uppercase font-bold text-slate-500 tracking-wider px-3">Inventaris & PO</div>
                        <a href="{{ route('products.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-boxes-stacked w-5"></i>
                            <span>Master Produk</span>
                        </a>
                        <a href="{{ route('categories.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-tags w-5"></i>
                            <span>Kategori Produk</span>
                        </a>
                        <a href="{{ route('suppliers.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('suppliers.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-truck-field w-5"></i>
                            <span>Supplier & PO</span>
                        </a>
                        <a href="{{ route('po.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-slate-700 hover:text-white transition {{ request()->routeIs('po.*') ? 'bg-blue-600 text-white font-semibold' : '' }}">
                            <i class="fa-solid fa-warehouse w-5"></i>
                            <span>Terima Barang & SN</span>
                        </a>
                    @endif
                </nav>
            </aside>

            <!-- Content Body Main -->
            <main class="flex-1 p-6 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>