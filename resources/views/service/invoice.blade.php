<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pelunasan Servis - {{ $service->sttp_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@media print { .no-print { display: none; } }</style>
</head>
<body class="bg-gray-100 p-6 flex justify-center">
    <div class="bg-white p-8 rounded-xl shadow-md border w-full max-w-xl text-gray-800 space-y-6">
        <div class="flex justify-between items-start border-b pb-4">
            <div>
                <h1 class="font-extrabold text-xl tracking-tight">ERP TOKO KOMPUTER</h1>
                <p class="text-xs text-gray-500">Nota Pelunasan Perbaikan Unit</p>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold text-gray-400 block">FAKTUR SERVIS</span>
                <span class="font-mono font-bold text-green-700 text-sm">{{ $service->sttp_number }}</span>
            </div>
        </div>

        <div class="text-xs space-y-1 border-b pb-4">
            <p><b>Pelanggan:</b> {{ $service->customer_name }} ({{ $service->customer_phone }})</p>
            <p><b>Unit:</b> {{ $service->unit_description }}</p>
        </div>

        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b text-gray-400 uppercase font-bold">
                    <th class="py-2">Item Rincian Servis</th>
                    <th class="py-2 text-center">Qty</th>
                    <th class="py-2 text-right">Biaya</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <tr>
                    <td class="py-2.5 font-bold">Biaya Jasa Servis & Perbaikan</td>
                    <td class="py-2.5 text-center font-bold">1</td>
                    <td class="py-2.5 text-right font-mono">Rp {{ number_format($service->labor_fee, 0, ',', '.') }}</td>
                </tr>
                @foreach($service->partsUsed as $part)
                <tr>
                    <td class="py-2.5">
                        <div class="font-bold text-gray-800">{{ $part->product->product_name }}</div>
                        @if($part->serial)
                            <div class="text-[10px] font-mono text-purple-700">SN: {{ $part->serial->serial_number }}</div>
                        @endif
                    </td>
                    <td class="py-2.5 text-center font-bold">{{ $part->qty }}</td>
                    <td class="py-2.5 text-right font-mono">Rp {{ number_format($part->price * $part->qty, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t pt-4 flex justify-between items-center text-sm font-bold">
            <span>TOTAL PELUNASAN:</span>
            <span class="text-green-700 text-lg font-mono">Rp {{ number_format($service->total_fee, 0, ',', '.') }}</span>
        </div>

        <div class="no-print pt-4 flex justify-between">
            <button onclick="window.close()" class="bg-gray-200 text-gray-800 font-bold px-4 py-2 rounded-lg text-xs">Tutup</button>
            <button onclick="window.print()" class="bg-green-600 text-white font-bold px-6 py-2 rounded-lg text-xs">Cetak Faktur</button>
        </div>
    </div>
</body>
</html>