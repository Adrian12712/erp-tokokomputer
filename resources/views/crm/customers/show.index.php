@extends('layouts.app')

@section('title', 'Detail Pelanggan - ' . $customer->name)

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <span class="font-mono text-xs font-bold text-emerald-600">{{ $customer->customer_code }} • {{ $customer->segment }}</span>
            <h1 class="text-xl font-bold text-slate-900 mt-1">{{ $customer->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ $customer->phone ?? '-' }} • {{ $customer->email ?? '-' }} • {{ $customer->address ?? 'Alamat belum diisi' }}</p>
        </div>
        <a href="{{ route('customers.index') }}" class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50">
            &larr; Kembali ke CRM
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Riwayat Pembelian POS -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-2">Riwayat Pembelian POS</h3>
            @forelse($customer->salesOrders as $so)
                <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/60 flex justify-between items-center text-xs">
                    <div>
                        <a href="{{ route('pos.invoice', $so->sales_id) }}" class="font-mono font-bold text-blue-600 hover:underline">{{ $so->invoice_number }}</a>
                        <span class="block text-[11px] text-slate-400">{{ $so->sales_date }} ({{ $so->payment_method }})</span>
                    </div>
                    <span class="font-mono font-bold text-emerald-700">Rp {{ number_format($so->total_amount, 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">Belum ada riwayat pembelian POS.</p>
            @endforelse
        </div>

        <!-- Riwayat Servis -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-2">Riwayat Servis & Perbaikan</h3>
            @forelse($customer->serviceOrders as $srv)
                <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/60 flex justify-between items-center text-xs">
                    <div>
                        <a href="{{ route('service.show', $srv->service_id) }}" class="font-mono font-bold text-purple-600 hover:underline">{{ $srv->sttp_number }}</a>
                        <span class="font-semibold text-slate-800 block">{{ $srv->unit_description }}</span>
                    </div>
                    <div class="text-right">
                        <span class="font-mono font-bold text-slate-800 block">Rp {{ number_format($srv->total_fee, 0, ',', '.') }}</span>
                        <span class="text-[10px] font-bold text-slate-500">{{ $srv->status }}</span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4 text-center">Belum ada riwayat servis.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection