@extends('layouts.app')

@section('title', 'Master Data Kategori')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-tags text-emerald-600"></i>
                <span>Master Data Kategori Produk</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Kelola pengelompokan komponen hardware, periferal, dan perangkat komputer</p>
        </div>
        <button onclick="document.getElementById('modalAddCategory').classList.remove('hidden')" 
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm flex items-center space-x-2">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Tambah Kategori</span>
        </button>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center space-x-2">
            <i class="fa-solid fa-circle-check text-sm flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden max-w-3xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                        <th class="p-4">ID</th>
                        <th class="p-4">Nama Kategori</th>
                        <th class="p-4 text-center">Jumlah Item Produk</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($categories as $c)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono text-slate-400">#{{ $c->category_id }}</td>
                        <td class="p-4 font-bold text-slate-800">{{ $c->category_name }}</td>
                        <td class="p-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $c->products_count }} Item
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <form action="{{ route('categories.destroy', $c->category_id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')" class="inline">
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
                        <td colspan="4" class="p-8 text-center text-slate-400">Belum ada data kategori. Klik "Tambah Kategori" untuk menginput.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form Tambah Kategori -->
<div id="modalAddCategory" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-md p-6 space-y-5">
        <div class="flex justify-between items-center border-b border-slate-100 pb-4">
            <h3 class="font-bold text-slate-800 text-sm flex items-center space-x-2">
                <i class="fa-solid fa-folder-plus text-emerald-600"></i>
                <span>Tambah Kategori Baru</span>
            </h3>
            <button onclick="document.getElementById('modalAddCategory').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form action="{{ route('categories.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Nama Kategori</label>
                <input type="text" name="category_name" placeholder="e.g. Liquid Cooler / Fan / RAM" required 
                    class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>
            <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalAddCategory').classList.add('hidden')" 
                    class="px-4 py-2 border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 rounded-xl font-semibold transition">Batal</button>
                <button type="submit" 
                    class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm transition">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection