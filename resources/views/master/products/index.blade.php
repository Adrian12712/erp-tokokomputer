@extends('layouts.app')

@section('title', 'Master Data Produk')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-emerald-600"></i>
                <span>Master Data Produk & Komponen</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Kelola katalog barang, penetapan harga modal/jual, dan metode pelacakan Serial Number</p>
        </div>
        <button onclick="document.getElementById('modalAddProduct').classList.remove('hidden')" 
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm flex items-center space-x-2">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Tambah Produk Baru</span>
        </button>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center space-x-2">
            <i class="fa-solid fa-circle-check text-sm flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                        <th class="p-4">Kode SKU</th>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4 text-right">Harga Beli</th>
                        <th class="p-4 text-right">Harga Jual</th>
                        <th class="p-4 text-center">Stok Min</th>
                        <th class="p-4 text-center">Fitur SN</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($products as $p)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono font-bold text-emerald-600">{{ $p->product_code }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $p->product_name }}</td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] bg-slate-100 text-slate-700 font-medium">
                                {{ $p->category->category_name ?? '-' }}
                            </span>
                        </td>
                        <td class="p-4 text-right font-mono">Rp {{ number_format($p->buy_price, 0, ',', '.') }}</td>
                        <td class="p-4 text-right font-mono font-bold text-emerald-700">Rp {{ number_format($p->sell_price, 0, ',', '.') }}</td>
                        <td class="p-4 text-center font-bold text-slate-600">{{ $p->min_stock }} Unit</td>
                        <td class="p-4 text-center">
                            @if($p->has_sn)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                    <i class="fa-solid fa-barcode mr-1"></i> LACAK SN
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                    NON-SN
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <form action="{{ route('products.destroy', $p->product_id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-slate-400">Belum ada data produk. Klik "Tambah Produk Baru" untuk menambahkan barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form Tambah Produk -->
<div id="modalAddProduct" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-lg p-6 space-y-5">
        <div class="flex justify-between items-center border-b border-slate-100 pb-4">
            <h3 class="font-bold text-slate-800 text-sm flex items-center space-x-2">
                <i class="fa-solid fa-box-open text-emerald-600"></i>
                <span>Tambah Produk Baru</span>
            </h3>
            <button onclick="document.getElementById('modalAddProduct').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form action="{{ route('products.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Kode SKU Produk</label>
                    <input type="text" name="product_code" placeholder="e.g. CPU-INTEL-13400F" required 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl font-mono text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Kategori</label>
                    <select name="category_id" required 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs font-semibold focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->category_id }}">{{ $c->category_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Nama Produk / Hardware</label>
                <input type="text" name="product_name" placeholder="e.g. Intel Core i5-13400F Box" required 
                    class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Harga Beli (Modal)</label>
                    <input type="number" name="buy_price" placeholder="0" required 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl font-mono text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Harga Jual</label>
                    <input type="number" name="sell_price" placeholder="0" required 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl font-mono text-xs font-bold text-emerald-700 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Stok Minimum</label>
                    <input type="number" name="min_stock" value="2" required 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>
            </div>

            <div class="pt-2">
                <label class="flex items-center space-x-2.5 cursor-pointer">
                    <input type="checkbox" name="has_sn" value="1" class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500">
                    <span class="font-bold text-slate-700 text-xs">Produk Ber-Serial Number (SN Fisik Ditembak Saat Masuk Gudang)</span>
                </label>
            </div>

            <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalAddProduct').classList.add('hidden')" 
                    class="px-4 py-2 border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 rounded-xl font-semibold transition">Batal</button>
                <button type="submit" 
                    class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm transition">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection