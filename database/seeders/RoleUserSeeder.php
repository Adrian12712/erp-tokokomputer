<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Inisialisasi 5 Peran ERP Toko Komputer
        $roles = [
            ['role_code' => 'ADMIN', 'role_name' => 'Admin Sistem', 'description' => 'Akses penuh kelola akun, peran, dan audit log'],
            ['role_code' => 'MANAGER', 'role_name' => 'Manajer / Pemilik', 'description' => 'Akses dashboard KPI, laporan laba rugi, dan approval'],
            ['role_code' => 'KASIR', 'role_name' => 'Kasir / Sales', 'description' => 'Melayani POS ritel, rakit PC, dan input Serial Number'],
            ['role_code' => 'TEKNISI', 'role_name' => 'Teknisi Servis', 'description' => 'Kelola surat penerimaan unit (STTP) dan pengerjaan servis'],
            ['role_code' => 'GUDANG', 'role_name' => 'Staf Gudang & PO', 'description' => 'Membuat PO ke distributor, terima barang, dan entry SN'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(['role_code' => $role['role_code']], $role);
        }

        // 2. Buat 5 Akun Penguji (Default Password: password123)
        $users = [
            ['username' => 'admin', 'full_name' => 'Administrator Utama', 'role_code' => 'ADMIN'],
            ['username' => 'manajer', 'full_name' => 'Budi (Owner Toko)', 'role_code' => 'MANAGER'],
            ['username' => 'kasir', 'full_name' => 'Siti (Kasir Depan)', 'role_code' => 'KASIR'],
            ['username' => 'teknisi', 'full_name' => 'Agus (Teknisi Hardware)', 'role_code' => 'TEKNISI'],
            ['username' => 'gudang', 'full_name' => 'Dedi (Staf Logistik)', 'role_code' => 'GUDANG'],
        ];

        foreach ($users as $u) {
            DB::table('users')->updateOrInsert(
                ['username' => $u['username']],
                [
                    'full_name' => $u['full_name'],
                    'password' => Hash::make('password123'),
                    'role_code' => $u['role_code'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}