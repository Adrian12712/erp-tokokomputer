@extends('layouts.app')

@section('title', 'Audit Log Aktivitas System')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 rounded-xl shadow-sm border">
        <h1 class="text-xl font-bold text-gray-800">Audit Log & Catatan Aktivitas</h1>
        <p class="text-xs text-gray-500 mt-0.5">Pemantauan rekam jejak aktivitas penting seluruh staf dalam sistem ERP</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <table class="w-full text-left border-collapse text-xs">
            <thead class="bg-slate-50 border-b text-gray-600 uppercase font-bold">
                <tr>
                    <th class="p-3">Waktu Log</th>
                    <th class="p-3">Pengguna</th>
                    <th class="p-3">Aksi / Aktivitas</th>
                    <th class="p-3">Rincian Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y text-gray-700">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 font-mono text-gray-400">{{ $log->created_at }}</td>
                    <td class="p-3 font-bold text-gray-800">{{ $log->user->full_name }} ({{ $log->user->role_code }})</td>
                    <td class="p-3 font-semibold text-blue-600">{{ $log->action }}</td>
                    <td class="p-3">{{ $log->details ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-6 text-center text-gray-400">Belum ada data catatan audit log yang terekam.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection