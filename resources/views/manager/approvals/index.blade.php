@extends('layouts.app')

@section('title', 'Otorisasi & Persetujuan')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-square-check text-emerald-600"></i>
                <span>Otorisasi & Persetujuan</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Validasi otorisasi diskon khusus kasir, retur nota, dan penyesuaian stok rusak</p>
        </div>
        <div class="text-xs font-mono font-semibold text-slate-400">
            <i class="fa-regular fa-calendar mr-1"></i> {{ date('d F Y') }}
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center space-x-2">
            <i class="fa-solid fa-circle-check text-sm flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Tab Filter Kategori Sesuai Figma -->
    <div class="flex flex-wrap items-center gap-2 bg-white p-3 rounded-2xl border border-slate-200 shadow-sm">
        @php
            $filters = ['Semua', 'Diskon', 'Retur', 'Stok'];
            $currentFilter = $filter ?? 'Semua';
        @endphp
        @foreach($filters as $f)
            <a href="{{ route('manager.approvals', ['filter' => $f]) }}" 
                class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $currentFilter === $f ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                {{ $f }} 
                @if($f !== 'Semua')
                    ({{ \App\Models\Approval::where('type', $f)->count() }})
                @else
                    ({{ \App\Models\Approval::count() }})
                @endif
            </a>
        @endforeach
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                        <th class="p-4">Jenis Otorisasi</th>
                        <th class="p-4">Pemohon</th>
                        <th class="p-4">Referensi</th>
                        <th class="p-4">Keterangan / Alasan</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($approvals as $item)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-bold">
                            @php
                                $typeBadge = match($item->type) {
                                    'Diskon' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'Retur' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'Stok' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    default => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold border {{ $typeBadge }}">
                                {{ $item->type }}
                            </span>
                        </td>
                        <td class="p-4 font-semibold text-slate-800">{{ $item->requester_name }}</td>
                        <td class="p-4 font-mono font-bold text-emerald-600">{{ $item->reference_code }}</td>
                        <td class="p-4 text-slate-600">{{ $item->description }}</td>
                        <td class="p-4 text-center">
                            @if($item->status === 'Approved')
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-full text-[10px] font-bold">DISETUJUI</span>
                            @elseif($item->status === 'Rejected')
                                <span class="bg-rose-50 text-rose-700 border border-rose-200 px-2.5 py-1 rounded-full text-[10px] font-bold">DITOLAK</span>
                            @else
                                <span class="bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-full text-[10px] font-bold">PENDING</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            @if($item->status === 'Pending')
                                <div class="flex items-center justify-center space-x-2">
                                    <form action="{{ route('manager.approvals.update', $item->approval_id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-xl font-bold transition shadow-sm">
                                            Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('manager.approvals.update', $item->approval_id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="Rejected">
                                        <button type="submit" class="bg-rose-100 hover:bg-rose-200 text-rose-700 px-3 py-1.5 rounded-xl font-bold transition">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-slate-400 italic">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-2xl mb-2 block"></i>
                            Tidak ada pengajuan otorisasi tertunda saat ini. Seluruh transaksi kasir & gudang berjalan sesuai prosedur.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection