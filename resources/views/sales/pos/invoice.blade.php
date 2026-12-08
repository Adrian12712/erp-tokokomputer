<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Penjualan - {{ $order->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6 flex justify-center">
    <div class="bg-white p-8 rounded-xl shadow-md border w-full max-w-xl text-gray-800 space-y-6">
        <div class="flex justify-between items-start border-b pb-4">
            <div>
                <h1 class="font-extrabold text-xl tracking-tight">ERP TOKO KOMPUTER</h1>
                <p class="text-xs text-gray-500">Jl. Utama Komputer No. 88, Bali</p>
                <p class="text-xs text-gray-500">Telp/WA: 0812-3456-7890</p>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold text-gray-400 block">FAKTUR PENJUALAN</span>
                <span class="font-mono font-bold text-blue-600 text-sm">{{ $order->invoice_number }}</span>
                <p class="text-[11px] text-gray-500 mt-1">{{ $order->sales_date }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 text-xs border-b pb-4">
            <div>
                <span class="text-gray-400 block font-bold">PELANGGAN:</span>
                <span class="font-bold text-gray-800">{{ $order->customer_name }}</span>
            </div>
            <div class="text-right">
                <span class="text-gray-400 block font-bold">KASIR / METODE:</span>
                <span class="font-bold text-gray-800">{{ $order->user->full_name }} ({{ $order->payment_method }})</span>
            </div>
        </div>

        <!-- Tabel Barang & Serial Number -->
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b text-gray-400 uppercase font-bold">
                    <th class="py-2">Deskripsi Produk</th>
                    <th class="py-2 text-center">Qty</th>
                    <th class="py-2 text-right">Harga</th>
                    <th class="py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($order->items as $item)
                <tr>
                    <td class="py-2.5">
                        <div class="font-bold text-gray-800">{{ $item->product->product_name }}</div>
                        @if($item->serial)
                            <div class="text-[10px] font-mono text-purple-700">S/N: {{ $item->serial->serial_number }}</div>
                        @endif
                    </td>
                    <td class="py-2.5 text-center font-bold">{{ $item->qty }}</td>
                    <td class="py-2.5 text-right font-mono">Rp {{ number_format($item->sell_price, 0, ',', '.') }}</td>
                    <td class="py-2.5 text-right font-mono font-bold">Rp {{ number_format($item->sell_price * $item->qty, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @php
            $subtotal = $order->items->sum(fn($item) => $item->sell_price * $item->qty);
            $discountAmount = max(0, $subtotal - $order->total_amount);
            $discountPercent = $subtotal > 0 ? round(($discountAmount / $subtotal) * 100, 1) : 0;
        @endphp

        <div class="border-t pt-4 space-y-2">
            @if($discountAmount > 0)
                <div class="flex justify-between items-center text-xs text-gray-500">
                    <span class="font-semibold">SUBTOTAL:</span>
                    <span class="font-mono font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-xs text-rose-600">
                    <span class="font-semibold">DISKON ({{ $discountPercent }}%):</span>
                    <span class="font-mono font-semibold">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                </div>
            @endif

            <div class="flex justify-between items-center text-sm font-bold {{ $discountAmount > 0 ? 'border-t pt-2' : '' }}">
                <span>TOTAL PEMBAYARAN:</span>
                <span class="text-green-700 text-lg font-mono">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="border-t pt-4 text-[10px] text-gray-400 text-center space-y-1">
            <p>* Simpan nota ini sebagai bukti klaim garansi resmi produk.</p>
            <p>Terima kasih atas kunjungan Anda!</p>
        </div>

        <div class="no-print pt-4 flex justify-between">
            <a href="{{ route('pos.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold px-4 py-2 rounded-lg text-xs">
                &larr; Kembali ke POS
            </a>
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg text-xs">
                Cetak Struk / PDF
            </button>
        </div>
    </div>
</body>
</html>