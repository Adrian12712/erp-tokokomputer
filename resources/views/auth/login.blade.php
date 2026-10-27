<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Techstore ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- Sisi Kiri: Branding Banner -->
        <div class="bg-gradient-to-br from-emerald-900 via-emerald-950 to-slate-950 p-8 flex flex-col justify-between border-b md:border-b-0 md:border-r border-slate-800 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="flex items-center space-x-3 z-10">
                <div class="w-10 h-10 bg-emerald-500 text-slate-950 rounded-xl flex items-center justify-center font-bold text-xl shadow-lg">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div>
                    <span class="font-extrabold text-lg tracking-wider text-white block leading-none">TECHSTORE</span>
                    <span class="text-[10px] text-emerald-400 font-mono">ENTERPRISE SYSTEM</span>
                </div>
            </div>

            <div class="my-8 space-y-3 z-10">
                <h1 class="text-2xl font-bold text-white">Sistem Manajemen Toko Komputer & Servis</h1>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Akses terpadu untuk pengadaan barang, transaksi POS ritel & rakit PC, manajemen garansi, hingga laporan laba rugi.
                </p>
            </div>

            <div class="text-[11px] text-slate-500 z-10">
                &copy; {{ date('Y') }} Techstore ERP. Hak Cipta Dilindungi.
            </div>
        </div>

        <!-- Sisi Kanan: Form Login -->
        <div class="p-8 flex flex-col justify-between bg-slate-900">
            <div>
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-white">Selamat Datang Kembali</h2>
                    <p class="text-xs text-slate-400 mt-1">Masukkan kredensial akun staf Anda untuk masuk</p>
                </div>

                @if($errors->any())
                    <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 px-4 py-2.5 rounded-xl mb-5 text-xs flex items-center space-x-2">
                        <i class="fa-solid fa-circle-exclamation text-sm flex-shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 text-xs">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" name="username" value="{{ old('username') }}" required autofocus
                                placeholder="Masukkan username"
                                class="w-full bg-slate-950 border border-slate-800 text-slate-100 pl-9 pr-3 py-2 rounded-xl text-xs focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 text-xs">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" name="password" required
                                placeholder="••••••••"
                                class="w-full bg-slate-950 border border-slate-800 text-slate-100 pl-9 pr-3 py-2 rounded-xl text-xs focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold py-2.5 rounded-xl text-xs transition shadow-lg shadow-emerald-500/20 flex justify-center items-center space-x-2 mt-2">
                        <span>Masuk System</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>
            </div>

            <!-- Petunjuk Pengujian Role -->
            <div class="mt-6 pt-4 border-t border-slate-800">
                <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider block mb-2">Akun Penguji (Password: password123)</span>
                <div class="grid grid-cols-3 gap-1.5 text-[11px] font-mono text-slate-400">
                    <span class="bg-slate-950 px-2 py-1 rounded border border-slate-800 text-center">admin</span>
                    <span class="bg-slate-950 px-2 py-1 rounded border border-slate-800 text-center">manajer</span>
                    <span class="bg-slate-950 px-2 py-1 rounded border border-slate-800 text-center">kasir</span>
                    <span class="bg-slate-950 px-2 py-1 rounded border border-slate-800 text-center">teknisi</span>
                    <span class="bg-slate-950 px-2 py-1 rounded border border-slate-800 text-center">gudang</span>
                </div>
            </div>
        </div>

    </div>

</body>
</html>