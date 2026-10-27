@extends('layouts.app')

@section('title', 'Cek Garansi Unit (Serial Number)')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm border text-center space-y-4">
        <h1 class="text-xl font-bold text-gray-800">Pencarian Garansi Resmi Unit</h1>
        <p class="text-xs text-gray-500">Masukkan Nomor Seri (Serial Number) fisik barang yang tertera di kardus atau unit produk</p>

        <form action="{{ route('warranty.index') }}" method="GET" class="flex max-w-md mx-auto space-x-2">
            <input type="text" name="sn" value="{{ $searchSn }}" placeholder="Scan / Ketik Serial Number (e.g. SN12345)" required class="flex-1 border p-2.5 rounded-lg text-xs font-mono font-bold">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-xs transition">
                Cek SN
            </button>
        </form>
    </div>

    @if($searchSn)
        @if($serialData)
            <div class="bg-white p-6 rounded-xl shadow-sm border space-y-4">
                <div class="flex justify-between items-center border-b pb-3">
                    <div>
                        <span class="text-xs font-bold text-gray-400 block">STATUS BARANG:</span>
                        <span class="bg-green-100 text-green-800 font-bold px-3 py-1 rounded text-xs uppercase">{{ $serialData->status }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-bold text-gray-400 block">SERIAL NUMBER:</span>
                        <span class="font-mono font-bold text-blue-600 text-sm">{{ $serialData->serial_number }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-gray-400 block font-bold">NAMA PRODUK:</span>
                        <span class="font-bold text-gray-800 text-sm">{{ $serialData->product->product_name }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block font-bold">KODE PRODUK:</span>
                        <span class="font-mono font-bold text-gray-700">{{ $serialData->product->product_code }}</span>
                    </div>
                </div>

                @if($serialData->salesOrderItem)
                    <div class="border-t pt-4 grid grid-cols-3 gap-4 text-xs bg-gray-50 p-4 rounded-lg border">
                        <div>
                            <span class="text-gray-400 block font-bold">NO. FAKTUR NOTA:</span>
                            <span class="font-mono font-bold text-blue-600">{{ $serialData->salesOrderItem->salesOrder->invoice_number }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block font-bold">TANGGAL PEMBELIAN:</span>
                            <span class="font-bold text-gray-800">{{ $serialData->salesOrderItem->salesOrder->sales_date }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block font-bold">NAMA PELANGGAN:</span>
                            <span class="font-bold text-gray-800">{{ $serialData->salesOrderItem->salesOrder->customer_name }}</span>
                        </div>
                    </div>
                @else
                    <div class="border-t pt-4 text-xs text-yellow-700 bg-yellow-50 p-3 rounded-lg border border-yellow-200">
                        <b>Informasi:</b> Serial Number ini terdaftar di gudang tetapi belum pernah terikat transaksi penjualan (Stok Ready).
                    </div>
                @endif
            </div>
        @else
            <div class="bg-red-50 border border-red-200 text-red-700 p-6 rounded-xl text-center text-xs font-bold">
                Serial Number "<code>{{ $searchSn }}</code>" tidak ditemukan di dalam sistem database toko.
            </div>
        @endif
    @endif
</div>
@endsection