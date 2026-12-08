@extends('layouts.app')

@section('title', 'Customer Relationship Management (CRM)')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-address-book text-emerald-600"></i>
                <span>Database Pelanggan (CRM)</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Kelola profil pembeli retail, corporate/instansi, serta riwayat transaksi dan garansi unit</p>
        </div>
        <button onclick="document.getElementById('modalAddCustomer').classList.remove('hidden')"
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm flex items-center space-x-2">
            <i class="fa-solid fa-user-plus text-xs"></i>
            <span>Tambah Pelanggan</span>
        </button>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center space-x-2">
            <i class="fa-solid fa-circle-check text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Filter & Search -->
    <form method="GET" action="{{ route('customers.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap gap-3 text-xs">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode CUST, atau nomor HP..."
            class="flex-1 min-w-[220px] border border-slate-300 rounded-xl px-3.5 py-2 focus:outline-none focus:border-emerald-600">
        <select name="segment" class="border border-slate-300 rounded-xl px-3.5 py-2 font-semibold focus:outline-none focus:border-emerald-600">
            <option value="">Semua Segmen</option>
            <option value="Retail" {{ request('segment') === 'Retail' ? 'selected' : '' }}>Retail</option>
            <option value="Corporate" {{ request('segment') === 'Corporate' ? 'selected' : '' }}>Corporate</option>
            <option value="Instansi/Sekolah" {{ request('segment') === 'Instansi/Sekolah' ? 'selected' : '' }}>Instansi/Sekolah</option>
        </select>
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-xl font-bold transition">
            <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
        </button>
    </form>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama & Kontak</th>
                        <th class="p-4">Segmen</th>
                        <th class="p-4 text-center">Aktivitas</th>
                        <th class="p-4 text-right">Total Nilai Belanja (LTV)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($customers as $c)
                    @php
                        $ltv = ($c->sales_orders_sum_total_amount ?? 0) + ($c->service_orders_sum_total_fee ?? 0);
                        $segBadge = match($c->segment) {
                            'Corporate' => 'bg-purple-50 text-purple-700 border-purple-200',
                            'Instansi/Sekolah' => 'bg-blue-50 text-blue-700 border-blue-200',
                            default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono font-bold text-emerald-600">{{ $c->customer_code }}</td>
                        <td class="p-4">
                            <span class="font-bold text-slate-800 block">{{ $c->name }}</span>
                            <span class="text-slate-500 font-mono text-[11px]">{{ $c->phone ?? '-' }} {{ $c->email ? '• ' . $c->email : '' }}</span>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold border {{ $segBadge }}">
                                {{ $c->segment }}
                            </span>
                        </td>
                        <td class="p-4 text-center font-semibold">
                            {{ $c->sales_orders_count }} POS • {{ $c->service_orders_count }} Servis
                        </td>
                        <td class="p-4 text-right font-mono font-bold text-slate-900">
                            Rp {{ number_format($ltv, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-400">Belum ada data pelanggan terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $customers->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah Pelanggan -->
<div id="modalAddCustomer" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-md p-6 space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-user-plus text-emerald-600"></i>
                <span>Registrasi Pelanggan Baru</span>
            </h3>
            <button onclick="document.getElementById('modalAddCustomer').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form action="{{ route('customers.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap / Instansi</label>
                <input type="text" name="name" required class="w-full border border-slate-300 p-2.5 rounded-xl focus:outline-none focus:border-emerald-600">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">No. WhatsApp / HP</label>
                    <input type="text" name="phone" class="w-full border border-slate-300 p-2.5 rounded-xl font-mono focus:outline-none focus:border-emerald-600">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Segmen</label>
                    <select name="segment" class="w-full border border-slate-300 p-2.5 rounded-xl font-bold focus:outline-none focus:border-emerald-600">
                        <option value="Retail">Retail</option>
                        <option value="Corporate">Corporate</option>
                        <option value="Instansi/Sekolah">Instansi/Sekolah</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Email (Opsional)</label>
                <input type="email" name="email" class="w-full border border-slate-300 p-2.5 rounded-xl focus:outline-none focus:border-emerald-600">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Alamat</label>
                <textarea name="address" rows="2" class="w-full border border-slate-300 p-2.5 rounded-xl focus:outline-none focus:border-emerald-600"></textarea>
            </div>
            <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalAddCustomer').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl font-semibold text-slate-600">Batal</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Simpan Pelanggan</button>
            </div>
        </form>
    </div>
</div>
@endsection