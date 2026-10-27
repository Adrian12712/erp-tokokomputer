@extends('layouts.app')

@section('title', 'Laporan Keuangan & Laba Rugi')

@section('content')
<div class="space-y-6">
    <!-- Header & Filter Periode -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-emerald-600"></i>
                <span>Laporan Keuangan & Laba Rugi</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Ringkasan pendapatan POS & servis, total HPP modal, serta estimasi keuntungan bersih</p>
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

    <!-- Metrics Card Ringkasan Keuangan (4 Kolom) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Omset Penjualan POS -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Omset Penjualan POS</span>
                <span class="text-xl font-extrabold text-blue-600 mt-1 block font-mono">
                    Rp {{ number_format($salesTotal, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-slate-400 mt-1 block">Transaksi ritel & rakit PC</span>
            </div>
            <div class="w-11 h-11 bg-blue-50 border border-blue-200 text-blue-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-cash-register"></i>
            </div>
        </div>

        <!-- Card 2: Omset Servis & Part -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Omset Servis & Part</span>
                <span class="text-xl font-extrabold text-purple-600 mt-1 block font-mono">
                    Rp {{ number_format($serviceTotal, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-slate-400 mt-1 block">Jasa perbaikan & sparepart</span>
            </div>
            <div class="w-11 h-11 bg-purple-50 border border-purple-200 text-purple-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
        </div>

        <!-- Card 3: Total HPP -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total HPP (Modal)</span>
                <span class="text-xl font-extrabold text-rose-600 mt-1 block font-mono">
                    Rp {{ number_format($totalHpp, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-slate-400 mt-1 block">Biaya modal unit & sparepart</span>
            </div>
            <div class="w-11 h-11 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
        </div>

        <!-- Card 4: Estimasi Laba Kotor -->
        <div class="bg-emerald-50/50 p-5 rounded-2xl border border-emerald-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-emerald-700 uppercase tracking-wider block">Estimasi Laba Kotor</span>
                <span class="text-2xl font-extrabold text-emerald-700 mt-1 block font-mono">
                    Rp {{ number_format($grossProfit, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-emerald-600 mt-1 block font-semibold">Total Pendapatan - HPP</span>
            </div>
            <div class="w-11 h-11 bg-emerald-100 border border-emerald-300 text-emerald-700 rounded-xl flex items-center justify-center text-lg">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>
    </div>

    <!-- Rekapitulasi Pembayaran Shift Kasir -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 max-w-3xl">
        <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3 flex items-center space-x-2">
            <i class="fa-solid fa-receipt text-emerald-600"></i>
            <span>Rekapitulasi Metode Pembayaran Shift Kasir</span>
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                        <th class="p-4">Metode Pembayaran</th>
                        <th class="p-4 text-center">Jumlah Transaksi</th>
                        <th class="p-4 text-right">Total Uang Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($paymentBreakdown as $pay)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-bold text-slate-800">{{ $pay->payment_method }}</td>
                        <td class="p-4 text-center font-bold">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] bg-slate-100 text-slate-700">
                                {{ $pay->count }} Nota
                            </span>
                        </td>
                        <td class="p-4 text-right font-mono font-bold text-emerald-700">Rp {{ number_format($pay->total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-8 text-center text-slate-400">Belum ada transaksi pada periode tanggal ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection