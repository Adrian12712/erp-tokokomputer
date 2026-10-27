@extends('layouts.app')

@section('title', 'Detail & Penerimaan PO ' . $po->po_number)

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-5 rounded-xl shadow-sm border">
        <div>
            <div class="flex items-center space-x-2">
                <h1 class="text-xl font-bold text-gray-800">Detail PO: {{ $po->po_number }}</h1>
                <span class="bg-blue-100 text-blue-800 font-bold text-xs px-2.5 py-0.5 rounded">{{ $po->status }}</span>
            </div>
            <p class="text-xs text-gray-500 mt-1">Supplier: <b>{{ $po->supplier->supplier_name }}</b> | Tanggal: {{ $po->po_date }}</p>
        </div>
        <a href="{{ route('po.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-bold border">
            &larr; Kembali ke Daftar PO
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded-lg text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('po.receive', $po->po_id) }}" method="POST" class="space-y-6">
        @csrf
        <div class="bg-white rounded-xl shadow-sm border p-5 space-y-4">
            <h3 class="font-bold text-sm text-gray-800 border-b pb-2">Form Penerimaan Barang & Entry Serial Number</h3>

            @foreach($po->items as $idx => $item)
            <div class="border p-4 rounded-lg bg-gray-50 space-y-3">
                <div class="flex justify-between items-center">
                    <div>
                        <b class="text-gray-800 text-sm">{{ $item->product->product_name }}</b>
                        <span class="text-xs font-mono text-blue-600 ml-2">({{ $item->product->product_code }})</span>
                    </div>
                    <div class="text-xs font-semibold text-gray-600">
                        Ordered: <b>{{ $item->qty_ordered }}</b> | Received: <b class="text-green-700">{{ $item->qty_received }}</b>
                    </div>
                </div>

                <input type="hidden" name="items[{{ $idx }}][po_item_id]" value="{{ $item->po_item_id }}">

                @if($item->qty_received < $item->qty_ordered)
                    <div class="flex items-center space-x-4 pt-2 border-t">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600">Jumlah Unit Datang Saat Ini:</label>
                            <input type="number" name="items[{{ $idx }}][qty_receive_now]" value="{{ $item->qty_ordered - $item->qty_received }}" max="{{ $item->qty_ordered - $item->qty_received }}" min="0" class="border p-1.5 rounded w-28 text-xs font-bold text-center">
                        </div>

                        @if($item->product->has_sn)
                            <div class="flex-1">
                                <label class="block text-[11px] font-bold text-blue-700">Scan / Input Serial Number (SN) Fisik:</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mt-1">
                                    @for($s = 0; $s < ($item->qty_ordered - $item->qty_received); $s++)
                                        <input type="text" name="serials[{{ $item->product_id }}][]" placeholder="SN Unit #{{ $s+1 }}" class="border p-1.5 rounded text-xs font-mono bg-white">
                                    @endfor
                                </div>
                            </div>
                        @else
                            <div class="text-[11px] text-gray-400 italic pt-4">
                                * Produk ini tidak memerlukan lacak Serial Number (Non-SN).
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-xs text-green-700 font-bold pt-2 border-t flex items-center space-x-1">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Seluruh kuantitas barang ini telah diterima lengkap di gudang.</span>
                    </div>
                @endif
            </div>
            @endforeach

            @if($po->status !== 'Received')
                <div class="flex justify-end border-t pt-4">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-2 rounded-lg text-xs transition flex items-center space-x-2">
                        <i class="fa-solid fa-boxes-packing"></i>
                        <span>Simpan Penerimaan Barang & SN</span>
                    </button>
                </div>
            @endif
        </div>
    </form>
</div>
@endsection