@extends('layouts.app')

@section('title', 'Manajemen Pengguna & Hak Akses')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-users-gear text-emerald-600"></i>
                <span>Manajemen Pengguna (User Management)</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Kelola akun staf toko, pengaturan peranan (RBAC), dan status hak akses sistem</p>
        </div>
        <button onclick="document.getElementById('modalAddUser').classList.remove('hidden')" 
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm flex items-center space-x-2">
            <i class="fa-solid fa-user-plus text-xs"></i>
            <span>Tambah User Baru</span>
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
                        <th class="p-4">ID</th>
                        <th class="p-4">Username</th>
                        <th class="p-4">Nama Lengkap</th>
                        <th class="p-4">Role / Peran</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Aksi & Reset</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($users as $u)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono text-slate-400">#{{ $u->user_id }}</td>
                        <td class="p-4 font-mono font-bold text-emerald-600">
                            <span class="flex items-center space-x-2">
                                <i class="fa-solid fa-user-tag text-slate-400 text-[10px]"></i>
                                <span>{{ $u->username }}</span>
                            </span>
                        </td>
                        <td class="p-4 font-semibold text-slate-800">{{ $u->full_name }}</td>
                        <td class="p-4">
                            @php
                                $roleBadge = match($u->role_code) {
                                    'ADMIN' => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'MANAGER' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'KASIR' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'TEKNISI' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'GUDANG' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    default => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold border {{ $roleBadge }}">
                                {{ $u->role_code }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            @if($u->is_active)
                                <span class="inline-flex items-center space-x-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-full text-[10px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>AKTIF</span>
                                </span>
                            @else
                                <span class="inline-flex items-center space-x-1.5 bg-rose-50 text-rose-700 border border-rose-200 px-2.5 py-1 rounded-full text-[10px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    <span>NON-AKTIF</span>
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <!-- Toggle Status -->
                                <form action="{{ route('users.toggle', $u->user_id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                        class="px-2.5 py-1 rounded-lg text-xs font-bold transition border {{ $u->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-700 border-amber-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border-emerald-200' }}">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <span class="text-slate-200">|</span>

                                <!-- Reset Password Trigger -->
                                <button onclick="openResetModal({{ $u->user_id }}, '{{ $u->username }}')" 
                                    class="bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-lg font-bold text-xs transition flex items-center space-x-1">
                                    <i class="fa-solid fa-key text-[10px]"></i>
                                    <span>Reset Password</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div id="modalAddUser" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-md p-6 space-y-5">
        <div class="flex justify-between items-center border-b border-slate-100 pb-4">
            <h3 class="font-bold text-slate-800 text-sm flex items-center space-x-2">
                <i class="fa-solid fa-user-plus text-emerald-600"></i>
                <span>Tambah Akun Pengguna Baru</span>
            </h3>
            <button onclick="document.getElementById('modalAddUser').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form action="{{ route('users.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Username</label>
                <input type="text" name="username" placeholder="e.g. kasir2" required 
                    class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl font-mono text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="full_name" placeholder="e.g. Rina Kasir" required 
                    class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Peran (Role)</label>
                <select name="role_code" required 
                    class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl font-bold text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
                    <option value="">-- Pilih Peran --</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->role_code }}">{{ $r->role_name }} ({{ $r->role_code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Password Awal</label>
                <input type="password" name="password" required placeholder="••••••••" 
                    class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>
            <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalAddUser').classList.add('hidden')" 
                    class="px-4 py-2 border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 rounded-xl font-semibold transition">Batal</button>
                <button type="submit" 
                    class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm transition">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reset Password -->
<div id="modalResetPassword" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xl w-full max-w-sm p-6 space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-800 text-xs flex items-center space-x-2">
                <i class="fa-solid fa-key text-blue-600"></i>
                <span>Reset Password - <span id="resetUsername" class="text-emerald-600 font-mono"></span></span>
            </h3>
            <button onclick="document.getElementById('modalResetPassword').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>
        <form id="formResetPassword" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Password Baru</label>
                <input type="password" name="new_password" required placeholder="Masukkan password baru" 
                    class="w-full bg-white border border-slate-300 text-slate-800 p-2.5 rounded-xl text-xs focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>
            <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalResetPassword').classList.add('hidden')" 
                    class="px-4 py-2 border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 rounded-xl font-semibold transition">Batal</button>
                <button type="submit" 
                    class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-sm transition">Update Password</button>
            </div>
        </form>
    </div>
</div>

<script>
function openResetModal(userId, username) {
    document.getElementById('resetUsername').innerText = username;
    document.getElementById('formResetPassword').action = '/admin/users/' + userId + '/reset-password';
    document.getElementById('modalResetPassword').classList.remove('hidden');
}
</script>
@endsection