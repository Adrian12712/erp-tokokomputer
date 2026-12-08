@extends('layouts.app')

@section('title', 'HR, Absensi & Kinerja Pegawai')

@section('content')
<div class="space-y-6">
    <!-- Header & Clock-In/Out Card -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-id-card-clip text-emerald-600"></i>
                <span>Human Resources (HR), Absensi & KPI Staf</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Pencatatan kehadiran harian, evaluasi kinerja kasir/teknisi, dan estimasi kompensasi</p>
        </div>

        <!-- Panel Absensi Mandiri Hari Ini -->
        <div class="flex flex-wrap items-center gap-3 bg-slate-50 px-4 py-3 rounded-xl border border-slate-200">
            <div class="text-xs">
                <span class="block text-slate-400 font-semibold">Absensi Hari Ini ({{ now()->format('d M Y') }})</span>
                @if(!$todayAttendance)
                    <span class="font-bold text-amber-600">Belum Clock-In</span>
                @elseif(!$todayAttendance->clock_out)
                    <span class="font-bold text-emerald-600 font-mono">Masuk: {{ $todayAttendance->clock_in }}</span>
                @else
                    <span class="font-bold text-blue-600 font-mono">{{ $todayAttendance->clock_in }} - {{ $todayAttendance->clock_out }}</span>
                @endif
            </div>

            @if(!$todayAttendance)
                <form action="{{ route('hr.clockIn') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Clock-In Masuk</span>
                    </button>
                </form>
            @elseif(!$todayAttendance->clock_out)
                <form action="{{ route('hr.clockOut') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Clock-Out Pulang</span>
                    </button>
                </form>
            @else
                <span class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold">
                    <i class="fa-solid fa-check-double mr-1"></i> Selesai Shift
                </span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center space-x-2">
            <i class="fa-solid fa-circle-check text-sm flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Filter Periode Bulan -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('hr.index') }}" class="flex items-center gap-3 text-xs">
            <label class="font-bold text-slate-700">Periode Rekap Bulan:</label>
            <input type="month" name="month" value="{{ $month }}" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-mono focus:outline-none focus:border-emerald-600">
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-xl font-bold transition">
                Filter
            </button>
        </form>
        <div class="text-xs text-slate-500">
            Menampilkan data kinerja & kehadiran periode <span class="font-mono font-bold text-slate-800">{{ $month }}</span>
        </div>
    </div>

    <!-- Tabel Rekap Kinerja & Kompensasi Staf -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-bold tracking-wider">
                        <th class="p-4">NIP / Pegawai</th>
                        <th class="p-4">Jabatan & Role</th>
                        <th class="p-4 text-center">Kehadiran</th>
                        <th class="p-4 text-center">KPI Transaksi / Servis</th>
                        @if(in_array(Auth::user()->role_code, ['ADMIN', 'MANAGER']))
                            <th class="p-4 text-right">Gaji Pokok</th>
                            <th class="p-4 text-right">Est. Komisi & Total</th>
                            <th class="p-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($employees as $emp)
                    @php
                        $volume = ($emp->sales_volume ?? 0) + ($emp->service_labor_volume ?? 0);
                        $commission = $volume * (($emp->commission_rate ?? 0) / 100);
                        $totalTakeHome = ($emp->base_salary ?? 0) + $commission;
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4">
                            <span class="font-mono text-[10px] font-bold text-emerald-600 block">{{ $emp->employee_code ?? 'EMP-' . str_pad($emp->user_id, 3, '0', STR_PAD_LEFT) }}</span>
                            <span class="font-bold text-slate-800 text-sm">{{ $emp->full_name }}</span>
                            <span class="block text-[11px] text-slate-400">{{ $emp->phone ?? '-' }}</span>
                        </td>
                        <td class="p-4">
                            <span class="font-semibold text-slate-800 block">{{ $emp->position ?? 'Staf Operasional' }}</span>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono text-[10px] font-bold text-slate-600">
                                {{ $emp->role_code }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ $emp->present_days }} Hari Hadir
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="space-y-1">
                                <span class="block font-semibold text-slate-700">{{ $emp->total_sales_tx }} POS | {{ $emp->completed_services }} Servis</span>
                                <span class="block font-mono text-[11px] text-slate-500">Omset: Rp {{ number_format($volume, 0, ',', '.') }}</span>
                            </div>
                        </td>
                        @if(in_array(Auth::user()->role_code, ['ADMIN', 'MANAGER']))
                            <td class="p-4 text-right font-mono text-slate-700">
                                Rp {{ number_format($emp->base_salary, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-right font-mono">
                                <span class="block text-[11px] text-emerald-600">+ Komisi ({{ $emp->commission_rate }}%): Rp {{ number_format($commission, 0, ',', '.') }}</span>
                                <span class="font-bold text-slate-900">Rp {{ number_format($totalTakeHome, 0, ',', '.') }}</span>
                            </td>
                            <td class="p-4 text-center">
                                <button onclick="openHrModal({{ $emp->user_id }}, '{{ addslashes($emp->full_name) }}', '{{ addslashes($emp->position ?? '') }}', '{{ $emp->phone ?? '' }}', '{{ $emp->base_salary }}', '{{ $emp->commission_rate }}')"
                                    class="bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-3 py-1.5 rounded-lg font-bold text-xs transition">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i> Atur HR
                                </button>
                            </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(in_array(Auth::user()->role_code, ['ADMIN', 'MANAGER']))
<!-- Modal Edit Jabatan & Kompensasi -->
<div id="modalEditHr" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-md p-6 space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-user-tie text-emerald-600"></i>
                <span>Pengaturan HR - <span id="hrEmpName" class="text-emerald-600"></span></span>
            </h3>
            <button onclick="document.getElementById('modalEditHr').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form id="formEditHr" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Jabatan / Posisi</label>
                <input type="text" name="position" id="hrPosition" placeholder="e.g. Teknisi Senior / Kepala Kasir"
                    class="w-full border border-slate-300 p-2.5 rounded-xl focus:outline-none focus:border-emerald-600">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                <input type="text" name="phone" id="hrPhone" placeholder="0812..."
                    class="w-full border border-slate-300 p-2.5 rounded-xl font-mono focus:outline-none focus:border-emerald-600">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Gaji Pokok (Rp)</label>
                    <input type="number" name="base_salary" id="hrSalary" min="0" required
                        class="w-full border border-slate-300 p-2.5 rounded-xl font-mono focus:outline-none focus:border-emerald-600">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Komisi Omset (%)</label>
                    <input type="number" step="0.1" name="commission_rate" id="hrCommission" min="0" max="100" required
                        class="w-full border border-slate-300 p-2.5 rounded-xl font-mono focus:outline-none focus:border-emerald-600">
                </div>
            </div>
            <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalEditHr').classList.add('hidden')"
                    class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-xl font-semibold">Batal</button>
                <button type="submit"
                    class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openHrModal(id, name, pos, phone, salary, comm) {
    document.getElementById('hrEmpName').innerText = name;
    document.getElementById('hrPosition').value = pos;
    document.getElementById('hrPhone').value = phone;
    document.getElementById('hrSalary').value = salary;
    document.getElementById('hrCommission').value = comm;
    document.getElementById('formEditHr').action = '/hr/employees/' + id + '/compensation';
    document.getElementById('modalEditHr').classList.remove('hidden');
}
</script>
@endif
@endsection