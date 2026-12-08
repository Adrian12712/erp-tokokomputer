@extends('layouts.app')

@section('title', 'Laporan Keuangan & Laba Rugi')

@section('content')
<div class="space-y-6">
    <!-- Header & Filter Periode -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-emerald-600"></i>
                <span>Laporan Keuangan & Laba Rugi (FI-CO)</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Ringkasan pendapatan POS & servis, total HPP modal, beban operasional (OPEX), serta laba bersih</p>
        </div>

        <form action="{{ route('manager.reports') }}" method="GET" class="flex items-center space-x-2">
            <input type="date" name="start_date" value="{{ $startDate }}" class="bg-white border border-slate-300 text-slate-800 p-2 rounded-xl text-xs font-bold focus:outline-none focus:border-emerald-600">
            <span class="text-xs text-slate-400 font-bold">s/d</span>
            <input type="date" name="end_date" value="{{ $endDate }}" class="bg-white border border-slate-300 text-slate-800 p-2 rounded-xl text-xs font-bold focus:outline-none focus:border-emerald-600">
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition shadow-sm">
                Filter
            </button>
        </form>
    </div>

    <!-- Baris 1: Ringkasan Pendapatan & Laba Kotor -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Omset Penjualan POS</span>
                <span class="text-lg font-extrabold text-blue-600 mt-1 block font-mono">
                    Rp {{ number_format($salesTotal, 0, ',', '.') }}
                </span>
            </div>
            <div class="w-10 h-10 bg-blue-50 border border-blue-200 text-blue-600 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-cash-register"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Omset Servis Selesai</span>
                <span class="text-lg font-extrabold text-purple-600 mt-1 block font-mono">
                    Rp {{ number_format($serviceTotal, 0, ',', '.') }}
                </span>
            </div>
            <div class="w-10 h-10 bg-purple-50 border border-purple-200 text-purple-600 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total HPP (Modal)</span>
                <span class="text-lg font-extrabold text-rose-600 mt-1 block font-mono">
                    Rp {{ number_format($totalHpp, 0, ',', '.') }}
                </span>
            </div>
            <div class="w-10 h-10 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Laba Kotor (Gross)</span>
                <span class="text-lg font-extrabold text-slate-800 mt-1 block font-mono">
                    Rp {{ number_format($grossProfit, 0, ',', '.') }}
                </span>
            </div>
            <div class="w-10 h-10 bg-slate-100 border border-slate-200 text-slate-700 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>
        </div>
    </div>

    <!-- Baris 2: OPEX, Laba Bersih & Accounts Payable -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Beban Operasional (OPEX)</span>
                <span class="text-xl font-extrabold text-rose-600 mt-1 block font-mono">
                    Rp {{ number_format($totalOpex, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-slate-400 mt-1 block">Listrik, sewa, gaji & operasional</span>
            </div>
            <div class="w-11 h-11 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <div class="bg-emerald-50/60 p-5 rounded-2xl border border-emerald-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider block">Laba Bersih (Net Profit)</span>
                <span class="text-2xl font-extrabold {{ $netProfit >= 0 ? 'text-emerald-700' : 'text-rose-700' }} mt-1 block font-mono">
                    Rp {{ number_format($netProfit, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-emerald-600 mt-1 block font-semibold">Laba Kotor - Beban OPEX</span>
            </div>
            <div class="w-11 h-11 bg-emerald-100 border border-emerald-300 text-emerald-700 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Utang Supplier Berjalan</span>
                <span class="text-xl font-extrabold text-amber-600 mt-1 block font-mono">
                    Rp {{ number_format($accountsPayable, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-slate-400 mt-1 block">Sisa tagihan PO belum lunas</span>
            </div>
            <div class="w-11 h-11 bg-amber-50 border border-amber-200 text-amber-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
        </div>
    </div>

    <!-- Tabel Breakdown Metode Pembayaran & Breakdown OPEX -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Rekapitulasi Pembayaran Shift Kasir -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-cash-register text-emerald-600"></i>
                <span>Rekapitulasi Metode Pembayaran Kasir</span>
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                            <th class="p-3">Metode</th>
                            <th class="p-3 text-center">Nota</th>
                            <th class="p-3 text-right">Uang Masuk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($paymentBreakdown as $pay)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-3 font-bold text-slate-800">{{ $pay->payment_method }}</td>
                            <td class="p-3 text-center font-bold">{{ $pay->count }}</td>
                            <td class="p-3 text-right font-mono font-bold text-emerald-700">Rp {{ number_format($pay->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-6 text-center text-slate-400">Belum ada transaksi pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rincian Beban Operasional per Kategori -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-receipt text-rose-600"></i>
                <span>Rincian Pengeluaran Operasional (OPEX)</span>
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                            <th class="p-3">Kategori Beban</th>
                            <th class="p-3 text-right">Total Pengeluaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($expenseBreakdown as $exp)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-3 font-bold text-slate-800">{{ str_replace('_', ' ', $exp->category) }}</td>
                            <td class="p-3 text-right font-mono font-bold text-rose-600">Rp {{ number_format($exp->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="p-6 text-center text-slate-400">Belum ada pengeluaran operasional pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection