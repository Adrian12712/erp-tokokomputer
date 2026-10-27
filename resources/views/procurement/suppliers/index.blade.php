@extends('layouts.app')

@section('title', 'Kelola Supplier Distributor')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-5 rounded-xl shadow-sm border">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Daftar Supplier / Distributor</h1>
            <p class="text-xs text-gray-500 mt-0.5">Pendataan vendor pemasok unit komponen dan laptop</p>
        </div>
        <button onclick="document.getElementById('modalAddSupplier').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold transition flex items-center space-x-1">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Supplier</span>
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
                    <th class="p-3">ID</th>
                    <th class="p-3">Nama Supplier</th>
                    <th class="p-3">No. Telepon</th>
                    <th class="p-3">Alamat</th>
                    <th class="p-3 text-center">Total PO</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y text-gray-700">
                @forelse($suppliers as $s)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 font-mono text-gray-400">#{{ $s->supplier_id }}</td>
                    <td class="p-3 font-bold text-gray-800">{{ $s->supplier_name }}</td>
                    <td class="p-3 font-mono">{{ $s->phone ?? '-' }}</td>
                    <td class="p-3">{{ $s->address ?? '-' }}</td>
                    <td class="p-3 text-center font-bold">{{ $s->purchase_orders_count }} PO</td>
                    <td class="p-3 text-center">
                        <form action="{{ route('suppliers.destroy', $s->supplier_id) }}" method="POST" onsubmit="return confirm('Hapus supplier ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-400">Belum ada data supplier. Klik "Tambah Supplier" untuk memasukkan data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Supplier -->
<div id="modalAddSupplier" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 space-y-4">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 class="font-bold text-gray-800 text-base">Tambah Supplier Baru</h3>
            <button onclick="document.getElementById('modalAddSupplier').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-gray-700 mb-1">Nama Supplier / Distributor</label>
                <input type="text" name="supplier_name" placeholder="e.g. PT ASUS Indonesia Distributor" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">No. Telepon / Sales</label>
                <input type="text" name="phone" placeholder="081234567890" class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Alamat Kantor / Gudang</label>
                <textarea name="address" rows="3" placeholder="Jl. Raya Distributor No. 45, Jakarta" class="w-full border p-2 rounded-lg"></textarea>
            </div>
            <div class="flex justify-end space-x-2 pt-4 border-t">
                <button type="button" onclick="document.getElementById('modalAddSupplier').classList.add('hidden')" class="px-3 py-1.5 border rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-1.5 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700">Simpan Supplier</button>
            </div>
        </form>
    </div>
</div>
@endsection