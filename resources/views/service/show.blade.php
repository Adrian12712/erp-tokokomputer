@extends('layouts.app')

@section('title', 'Work Order Servis - ' . $service->sttp_number)

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-center bg-white p-5 rounded-xl shadow-sm border">
        <div>
            <div class="flex items-center space-x-2">
                <h1 class="text-xl font-bold text-gray-800">Work Order: {{ $service->sttp_number }}</h1>
                <span class="bg-blue-100 text-blue-800 font-bold text-xs px-2.5 py-0.5 rounded">{{ $service->status }}</span>
            </div>
            <p class="text-xs text-gray-500 mt-1">Pelanggan: <b>{{ $service->customer_name }}</b> ({{ $service->customer_phone }})</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('service.printSttp', $service->service_id) }}" target="_blank" class="bg-slate-700 hover:bg-slate-800 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center space-x-1">
                <i class="fa-solid fa-print"></i>
                <span>Cetak STTP</span>
            </a>
            <a href="{{ route('service.invoice', $service->service_id) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center space-x-1">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Nota Pelunasan</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded-lg text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Form Update Status & Jasa (Kiri) -->
        <div class="bg-white p-5 rounded-xl shadow-sm border space-y-4">
            <h3 class="font-bold text-sm text-gray-800 border-b pb-2">Status & Biaya Jasa</h3>
            <form action="{{ route('service.updateStatus', $service->service_id) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Status Pengerjaan</label>
                    <select name="status" class="w-full border p-2 rounded-lg font-bold">
                        <option value="Pemeriksaan" {{ $service->status == 'Pemeriksaan' ? 'selected' : '' }}>Pemeriksaan</option>
                        <option value="Menunggu_Part" {{ $service->status == 'Menunggu_Part' ? 'selected' : '' }}>Menunggu Sparepart</option>
                        <option value="Proses_Perbaikan" {{ $service->status == 'Proses_Perbaikan' ? 'selected' : '' }}>Proses Perbaikan</option>
                        <option value="Selesai" {{ $service->status == 'Selesai' ? 'selected' : '' }}>Selesai & Siap Diambil</option>
                        <option value="Batal" {{ $service->status == 'Batal' ? 'selected' : '' }}>Batal / Tidak Bisa Dibiayai</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Biaya Jasa Servis (Rp)</label>
                    <input type="number" name="labor_fee" value="{{ $service->labor_fee }}" class="w-full border p-2 rounded-lg font-mono font-bold">
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-xs transition">
                    Update Status & Jasa
                </button>
            </form>

            <div class="border-t pt-3 text-xs space-y-1 text-gray-600">
                <span class="block font-bold text-gray-400 uppercase">RINCIAN UNIT:</span>
                <p><b>Unit:</b> {{ $service->unit_description }}</p>
                <p><b>Keluhan:</b> {{ $service->complaint }}</p>
            </div>
        </div>

        <!-- Pemakaian Sparepart dari Gudang (Kanan) -->
        <div class="md:col-span-2 bg-white p-5 rounded-xl shadow-sm border space-y-4">
            <div class="flex justify-between items-center border-b pb-2">
                <h3 class="font-bold text-sm text-gray-800">Sparepart & Komponen Yang Digunakan</h3>
                <button onclick="document.getElementById('modalAddPart').classList.remove('hidden')" class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white px-3 py-1 rounded text-xs font-bold transition">
                    + Ambil Sparepart Gudang
                </button>
            </div>

            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b text-gray-400 uppercase font-bold">
                        <th class="py-2">Part</th>
                        <th class="py-2 text-center">Qty</th>
                        <th class="py-2 text-right">Harga</th>
                        <th class="py-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($service->partsUsed as $part)
                    <tr>
                        <td class="py-2.5">
                            <div class="font-bold text-gray-800">{{ $part->product->product_name }}</div>
                            @if($part->serial)
                                <div class="text-[10px] font-mono text-purple-700">SN: {{ $part->serial->serial_number }}</div>
                            @endif
                        </td>
                        <td class="py-2.5 text-center font-bold">{{ $part->qty }}</td>
                        <td class="py-2.5 text-right font-mono">Rp {{ number_format($part->price, 0, ',', '.') }}</td>
                        <td class="py-2.5 text-right font-mono font-bold">Rp {{ number_format($part->price * $part->qty, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-gray-400">Belum ada sparepart yang digunakan dalam servis ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="border-t pt-4 space-y-1 text-xs text-right">
                <p class="text-gray-500">Biaya Jasa: <b>Rp {{ number_format($service->labor_fee, 0, ',', '.') }}</b></p>
                <p class="text-gray-500">Biaya Sparepart: <b>Rp {{ number_format($service->partsUsed->sum(fn($p) => $p->price * $p->qty), 0, ',', '.') }}</b></p>
                <p class="text-base font-extrabold text-green-700 pt-1 border-t">TOTAL TAGIHAN: Rp {{ number_format($service->total_fee, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ambil Sparepart Gudang -->
<div id="modalAddPart" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 space-y-4">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 class="font-bold text-gray-800 text-base">Ambil Sparepart dari Gudang</h3>
            <button onclick="document.getElementById('modalAddPart').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form action="{{ route('service.addPart', $service->service_id) }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-gray-700 mb-1">Pilih Komponen / Part</label>
                <select name="product_id" id="partProductSelect" required onchange="togglePartSn()" class="w-full border p-2 rounded-lg">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $p)
                        <option value="{{ $p->product_id }}" data-has-sn="{{ $p->has_sn ? '1' : '0' }}" data-serials="{{ json_encode($p->serials) }}">
                            {{ $p->product_name }} (Rp {{ number_format($p->sell_price, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Jumlah (Qty)</label>
                <input type="number" name="qty" value="1" min="1" required class="w-full border p-2 rounded-lg">
            </div>
            <div id="partSnContainer" class="hidden">
                <label class="block font-bold text-purple-700 mb-1">Pilih Serial Number (SN) Part Baru</label>
                <select name="serial_id" id="partSerialSelect" class="w-full border p-2 rounded-lg font-mono bg-purple-50">
                </select>
            </div>
            <div class="flex justify-end space-x-2 pt-4 border-t">
                <button type="button" onclick="document.getElementById('modalAddPart').classList.add('hidden')" class="px-3 py-1.5 border rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-1.5 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700">Pasang Sparepart</button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePartSn() {
    const select = document.getElementById('partProductSelect');
    const selected = select.options[select.selectedIndex];
    const hasSn = selected.dataset.hasSn === '1';
    const container = document.getElementById('partSnContainer');
    const serialSelect = document.getElementById('partSerialSelect');

    if (hasSn && selected.value) {
        const serials = JSON.parse(selected.dataset.serials || '[]');
        serialSelect.innerHTML = '<option value="">-- Pilih SN Unit --</option>';
        serials.forEach(s => {
            serialSelect.innerHTML += `<option value="${s.serial_id}">${s.serial_number}</option>`;
        });
        container.classList.remove('hidden');
    } else {
        container.classList.add('hidden');
        serialSelect.innerHTML = '';
    }
}
</script>
@endsection