<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>STTP - {{ $service->sttp_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@media print { .no-print { display: none; } }</style>
</head>
<body class="bg-gray-100 p-6 flex justify-center">
    <div class="bg-white p-8 rounded-xl shadow-md border w-full max-w-xl text-gray-800 space-y-6">
        <div class="flex justify-between items-start border-b pb-4">
            <div>
                <h1 class="font-extrabold text-xl tracking-tight">ERP TOKO KOMPUTER</h1>
                <p class="text-xs text-gray-500">Layanan Servis & Garansi Hardware</p>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold text-gray-400 block">TANDA TERIMA SERVIS</span>
                <span class="font-mono font-bold text-blue-600 text-sm">{{ $service->sttp_number }}</span>
            </div>
        </div>

        <div class="space-y-3 text-xs border-b pb-4">
            <div class="grid grid-cols-2">
                <span class="text-gray-400 font-bold">NAMA PELANGGAN:</span>
                <span class="font-bold text-gray-800">{{ $service->customer_name }} ({{ $service->customer_phone }})</span>
            </div>
            <div class="grid grid-cols-2">
                <span class="text-gray-400 font-bold">TIPE UNIT:</span>
                <span class="font-bold text-gray-800">{{ $service->unit_description }}</span>
            </div>
            <div class="grid grid-cols-2">
                <span class="text-gray-400 font-bold">KELUHAN / KERUSAKAN:</span>
                <span class="text-gray-800">{{ $service->complaint }}</span>
            </div>
        </div>

        <div class="border-t pt-4 text-[10px] text-gray-500 space-y-1">
            <p>1. Surat Tanda Terima ini wajib dibawa saat pengambilan unit servis.</p>
            <p>2. Barang servis yang tidak diambil dalam 30 hari di luar tanggung jawab toko.</p>
        </div>

        <div class="no-print pt-4 flex justify-between">
            <button onclick="window.close()" class="bg-gray-200 text-gray-800 font-bold px-4 py-2 rounded-lg text-xs">Tutup</button>
            <button onclick="window.print()" class="bg-blue-600 text-white font-bold px-6 py-2 rounded-lg text-xs">Cetak STTP</button>
        </div>
    </div>
</body>
</html>