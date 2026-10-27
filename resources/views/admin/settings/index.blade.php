@extends('layouts.app')

@section('title', 'Pengaturan Toko & Audit Log')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-sliders text-emerald-600"></i>
                <span>Pengaturan Toko & Audit Log</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Kelola identitas toko, cetakan nota, serta pantau riwayat aktivitas staf/pengguna</p>
        </div>
        <div class="text-xs font-mono font-semibold text-slate-400">
            <i class="fa-regular fa-calendar mr-1"></i> {{ date('d F Y') }}
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center space-x-2">
            <i class="fa-solid fa-circle-check text-sm flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Layout Grid 2 Kolom (Kiri: Form Pengaturan, Kanan: Audit Trail) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Sisi Kiri: Form Pengaturan Toko (4 Kolom) -->
        <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-store text-emerald-600"></i>
                <span>Profil Identitas Toko</span>
            </h3>

            <form action="{{ route('settings.update') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Nama Toko</label>
                    <input type="text" name="store_name" value="{{ old('store_name', $setting->store_name) }}" required 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs font-semibold focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">No. Telepon / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" required 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs font-mono focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Email Toko (Opsional)</label>
                    <input type="email" name="email" value="{{ old('email', $setting->email) }}" placeholder="info@tokokomputer.com" 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Alamat Lengkap Toko</label>
                    <textarea name="address" rows="3" required 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">{{ old('address', $setting->address) }}</textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Pesan Footer Nota Struk / Garansi</label>
                    <textarea name="receipt_footer" rows="2" 
                        class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">{{ old('receipt_footer', $setting->receipt_footer) }}</textarea>
                    <p class="text-[10px] text-slate-400 mt-1">* Pesan ini akan otomatis dicetak pada bagian paling bawah nota POS Kasir & STTP Servis.</p>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <button type="submit" 
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Sisi Kanan: Tabel Audit Trail (7 Kolom) -->
        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-clock-rotate-left text-emerald-600"></i>
                <span>Audit Trail (Catatan Aktivitas Staf)</span>
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                            <th class="p-3">Waktu Log</th>
                            <th class="p-3">Pengguna</th>
                            <th class="p-3">Aksi</th>
                            <th class="p-3">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-3 font-mono text-slate-400 whitespace-nowrap">{{ $log->created_at }}</td>
                            <td class="p-3 font-semibold text-slate-800">
                                {{ $log->user->full_name ?? 'Sistem' }}
                                <span class="block text-[10px] font-mono text-slate-400">{{ $log->user->role_code ?? '-' }}</span>
                            </td>
                            <td class="p-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="p-3 text-slate-600">{{ $log->details ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-slate-400">Belum ada catatan aktivitas staf yang terekam.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection