@extends('layouts.app')

@section('title', 'Keuangan, Beban Operasional & Utang Supplier')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-wallet text-emerald-600"></i>
                <span>Financial Accounting (FI-CO): OPEX & Accounts Payable</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Pencatatan pengeluaran operasional toko dan pelunasan utang pembelian (PO) ke supplier</p>
        </div>
        <button onclick="document.getElementById('modalAddExpense').classList.remove('hidden')"
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm flex items-center space-x-2">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Catat Pengeluaran (OPEX)</span>
        </button>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center space-x-2">
            <i class="fa-solid fa-circle-check text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Ringkasan KPI Keuangan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase">Total OPEX Periode Ini</span>
                <p class="text-2xl font-bold font-mono text-rose-600 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase">Sisa Utang Supplier (Accounts Payable)</span>
                <p class="text-2xl font-bold font-mono text-amber-600 mt-1">Rp {{ number_format($totalPayable, 0, ',', '.') }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
        </div>
    </div>

    <!-- Tabel Utang PO Supplier (Accounts Payable) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-700 uppercase tracking-wider">
            Daftar Utang Purchase Order (Belum Lunas)
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 uppercase font-bold">
                        <th class="p-4">No. PO</th>
                        <th class="p-4">Supplier</th>
                        <th class="p-4 text-right">Total Tagihan</th>
                        <th class="p-4 text-right">Sisa Utang</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Pelunasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($unpaidOrders as $po)
                    @php $sisa = $po->total_amount - $po->paid_amount; @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-blue-600">{{ $po->po_number }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $po->supplier->supplier_name ?? '-' }}</td>
                        <td class="p-4 text-right font-mono">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                        <td class="p-4 text-right font-mono font-bold text-rose-600">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                        <td class="p-4 text-center">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                {{ $po->payment_status }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <form action="{{ route('finance.po.pay', $po->po_id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                @csrf
                                <input type="number" name="pay_amount" max="{{ $sisa }}" value="{{ $sisa }}" required
                                    class="w-28 border border-slate-300 rounded-lg px-2 py-1 font-mono text-xs">
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 rounded-lg font-bold text-xs">
                                    Bayar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">Tidak ada utang PO yang belum lunas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Pengeluaran Operasional (OPEX) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 bg-slate-50 border-b border-slate-200 font-bold text-xs text-slate-700 uppercase tracking-wider">
            Riwayat Pengeluaran Operasional (OPEX)
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 uppercase font-bold">
                        <th class="p-4">Kode & Tanggal</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Keterangan</th>
                        <th class="p-4">Metode</th>
                        <th class="p-4 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($expenses as $exp)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4">
                            <span class="font-mono font-bold text-slate-800 block">{{ $exp->expense_code }}</span>
                            <span class="text-[11px] text-slate-400">{{ $exp->expense_date }}</span>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ str_replace('_', ' ', $exp->category) }}
                            </span>
                        </td>
                        <td class="p-4 text-slate-700">{{ $exp->description }}</td>
                        <td class="p-4 font-mono">{{ $exp->payment_method }}</td>
                        <td class="p-4 text-right font-mono font-bold text-rose-600">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-slate-400">Belum ada catatan pengeluaran operasional pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Catat OPEX -->
<div id="modalAddExpense" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-md p-6 space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-receipt text-emerald-600"></i>
                <span>Catat Beban Operasional Baru</span>
            </h3>
            <button onclick="document.getElementById('modalAddExpense').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form action="{{ route('finance.expenses.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Kategori Beban</label>
                <select name="category" required class="w-full border border-slate-300 p-2.5 rounded-xl font-bold focus:outline-none focus:border-emerald-600">
                    <option value="Listrik_Air_Internet">Listrik, Air & Internet</option>
                    <option value="Sewa_Tempat">Sewa Tempat / Ruko</option>
                    <option value="Gaji_Bonus">Gaji & Bonus Staf</option>
                    <option value="Operasional_Toko">Perlengkapan & Operasional Toko</option>
                    <option value="Pemasaran">Pemasaran & Iklan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Keterangan</label>
                <input type="text" name="description" required placeholder="e.g. Tagihan Listrik & IndiHome Bulan Desember"
                    class="w-full border border-slate-300 p-2.5 rounded-xl focus:outline-none focus:border-emerald-600">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="amount" min="1" required class="w-full border border-slate-300 p-2.5 rounded-xl font-mono focus:outline-none focus:border-emerald-600">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Metode Bayar</label>
                    <select name="payment_method" class="w-full border border-slate-300 p-2.5 rounded-xl font-bold focus:outline-none focus:border-emerald-600">
                        <option value="Transfer">Transfer</option>
                        <option value="Cash">Cash</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Tanggal Transaksi</label>
                <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required
                    class="w-full border border-slate-300 p-2.5 rounded-xl font-mono focus:outline-none focus:border-emerald-600">
            </div>
            <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalAddExpense').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl font-semibold text-slate-600">Batal</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Simpan Pengeluaran</button>
            </div>
        </form>
    </div>
</div>
@endsection