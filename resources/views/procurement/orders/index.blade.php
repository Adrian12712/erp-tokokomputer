@extends('layouts.app')

@section('title', 'Purchase Order (PO)')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-5 rounded-xl shadow-sm border">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Purchase Order (PO) Gudang</h1>
            <p class="text-xs text-gray-500 mt-0.5">Pembuatan pesanan barang ke distributor & penerimaan unit</p>
        </div>
        <button onclick="document.getElementById('modalCreatePO').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold transition flex items-center space-x-1">
            <i class="fa-solid fa-plus"></i>
            <span>Buat PO Baru</span>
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
                    <th class="p-3">No. PO</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Supplier</th>
                    <th class="p-3">Dibuat Oleh</th>
                    <th class="p-3 text-center">Status</th>
                    <th class="p-3 text-center">Detail & Terima</th>
                </tr>
            </thead>
            <tbody class="divide-y text-gray-700">
                @forelse($orders as $po)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 font-mono font-bold text-blue-600">{{ $po->po_number }}</td>
                    <td class="p-3">{{ $po->po_date }}</td>
                    <td class="p-3 font-semibold">{{ $po->supplier->supplier_name }}</td>
                    <td class="p-3">{{ $po->user->full_name }}</td>
                    <td class="p-3 text-center">
                        @if($po->status === 'Received')
                            <span class="bg-green-100 text-green-800 font-bold px-2 py-0.5 rounded text-[10px]">SELESAI (RECEIVED)</span>
                        @elseif($po->status === 'Ordered')
                            <span class="bg-yellow-100 text-yellow-800 font-bold px-2 py-0.5 rounded text-[10px]">PROSES DIKIRIM</span>
                        @else
                            <span class="bg-gray-100 text-gray-600 font-bold px-2 py-0.5 rounded text-[10px]">DRAFT</span>
                        @endif
                    </td>
                    <td class="p-3 text-center">
                        <a href="{{ route('po.show', $po->po_id) }}" class="bg-slate-700 hover:bg-slate-800 text-white px-3 py-1 rounded text-[11px] font-bold">
                            Proses / Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-400">Belum ada Purchase Order. Klik "Buat PO Baru" untuk membuat pesanan ke distributor.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form Buat PO -->
<div id="modalCreatePO" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl p-6 space-y-4">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 class="font-bold text-gray-800 text-base">Buat Purchase Order (PO) Baru</h3>
            <button onclick="document.getElementById('modalCreatePO').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form action="{{ route('po.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Pilih Supplier</label>
                    <select name="supplier_id" required class="w-full border p-2 rounded-lg">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->supplier_id }}">{{ $s->supplier_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Tanggal PO</label>
                    <input type="date" name="po_date" value="{{ date('Y-m-d') }}" required class="w-full border p-2 rounded-lg">
                </div>
            </div>

            <div class="border-t pt-3">
                <label class="block font-bold text-gray-700 mb-2">Item Produk Yang Dipesan</label>
                <div id="poItemsContainer" class="space-y-2">
                    <div class="flex space-x-2 items-center">
                        <select name="products[0][product_id]" required class="flex-1 border p-2 rounded-lg">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $p)
                                <option value="{{ $p->product_id }}">{{ $p->product_code }} - {{ $p->product_name }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="products[0][qty_ordered]" placeholder="Qty" min="1" required class="w-24 border p-2 rounded-lg">
                    </div>
                </div>
                <button type="button" onclick="addPoRow()" class="mt-2 text-blue-600 font-bold text-[11px] hover:underline">+ Tambah Baris Produk</button>
            </div>

            <div class="flex justify-end space-x-2 pt-4 border-t">
                <button type="button" onclick="document.getElementById('modalCreatePO').classList.add('hidden')" class="px-3 py-1.5 border rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-1.5 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700">Terbitkan PO</button>
            </div>
        </form>
    </div>
</div>

<script>
let rowIdx = 1;
function addPoRow() {
    const container = document.getElementById('poItemsContainer');
    const div = document.createElement('div');
    div.className = 'flex space-x-2 items-center';
    div.innerHTML = `
        <select name="products[${rowIdx}][product_id]" required class="flex-1 border p-2 rounded-lg">
            <option value="">-- Pilih Produk --</option>
            @foreach($products as $p)
                <option value="{{ $p->product_id }}">{{ $p->product_code }} - {{ $p->product_name }}</option>
            @endforeach
        </select>
        <input type="number" name="products[${rowIdx}][qty_ordered]" placeholder="Qty" min="1" required class="w-24 border p-2 rounded-lg">
        <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold px-1">&times;</button>
    `;
    container.appendChild(div);
    rowIdx++;
}
</script>
@endsection