@extends('layouts.app')

@section('title', 'Layanan Servis & Perbaikan')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-5 rounded-xl shadow-sm border">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Daftar Service Order (STTP)</h1>
            <p class="text-xs text-gray-500 mt-0.5">Penerimaan unit perbaikan, monitoring progres, dan pemakaian sparepart</p>
        </div>
        <button onclick="document.getElementById('modalNewService').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold transition flex items-center space-x-1">
            <i class="fa-solid fa-plus"></i>
            <span>Terima Unit Baru (STTP)</span>
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded-lg text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <table class="w-full text-left border-collapse text-xs">
            <thead class="bg-slate-50 border-b text-gray-600 uppercase font-bold">
                <tr>
                    <th class="p-3">No. STTP</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Unit Laptop/PC</th>
                    <th class="p-3">Keluhan</th>
                    <th class="p-3 text-center">Status</th>
                    <th class="p-3 text-right">Total Tagihan</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y text-gray-700">
                @forelse($services as $s)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 font-mono font-bold text-blue-600">{{ $s->sttp_number }}</td>
                    <td class="p-3">
                        <div class="font-bold text-gray-800">{{ $s->customer_name }}</div>
                        <div class="text-[10px] text-gray-400 font-mono">{{ $s->customer_phone }}</div>
                    </td>
                    <td class="p-3 font-semibold">{{ $s->unit_description }}</td>
                    <td class="p-3 max-w-xs truncate">{{ $s->complaint }}</td>
                    <td class="p-3 text-center">
                        @if($s->status === 'Selesai')
                            <span class="bg-green-100 text-green-800 font-bold px-2 py-0.5 rounded text-[10px]">SELESAI</span>
                        @elseif($s->status === 'Proses_Perbaikan')
                            <span class="bg-blue-100 text-blue-800 font-bold px-2 py-0.5 rounded text-[10px]">PROSES</span>
                        @elseif($s->status === 'Menunggu_Part')
                            <span class="bg-yellow-100 text-yellow-800 font-bold px-2 py-0.5 rounded text-[10px]">BUTUH PART</span>
                        @elseif($s->status === 'Batal')
                            <span class="bg-red-100 text-red-800 font-bold px-2 py-0.5 rounded text-[10px]">BATAL</span>
                        @else
                            <span class="bg-gray-100 text-gray-600 font-bold px-2 py-0.5 rounded text-[10px]">PEMERIKSAAN</span>
                        @endif
                    </td>
                    <td class="p-3 text-right font-mono font-bold text-green-700">
                        Rp {{ number_format($s->total_fee, 0, ',', '.') }}
                    </td>
                    <td class="p-3 text-center space-x-1">
                        <a href="{{ route('service.show', $s->service_id) }}" class="bg-slate-700 hover:bg-slate-800 text-white px-2.5 py-1 rounded text-[11px] font-bold">
                            Work Order
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-gray-400">Belum ada unit servis masuk. Klik "Terima Unit Baru (STTP)" untuk menerbitkan surat servis.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Penerimaan Unit Baru (STTP) -->
<div id="modalNewService" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg p-6 space-y-4">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 class="font-bold text-gray-800 text-base">Terima Unit Servis Baru (STTP)</h3>
            <button onclick="document.getElementById('modalNewService').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form action="{{ route('service.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nama Pelanggan</label>
                    <input type="text" name="customer_name" placeholder="e.g. Ahmad" required class="w-full border p-2 rounded-lg">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">No. HP / WA</label>
                    <input type="text" name="customer_phone" placeholder="081234567890" required class="w-full border p-2 rounded-lg">
                </div>
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Tipe Unit Laptop / PC</label>
                <input type="text" name="unit_description" placeholder="e.g. Laptop ASUS TUF Gaming FX506 (Charger Ada)" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Keluhan & Kerusakan</label>
                <textarea name="complaint" rows="3" placeholder="e.g. Nyala tapi tidak tampil gambar / bluescreen" required class="w-full border p-2 rounded-lg"></textarea>
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Estimasi Biaya Jasa Awal (Rp)</label>
                <input type="number" name="labor_fee" value="50000" class="w-full border p-2 rounded-lg font-mono">
            </div>
            <div class="flex justify-end space-x-2 pt-4 border-t">
                <button type="button" onclick="document.getElementById('modalNewService').classList.add('hidden')" class="px-3 py-1.5 border rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-1.5 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700">Terbitkan STTP</button>
            </div>
        </form>
    </div>
</div>
@endsection