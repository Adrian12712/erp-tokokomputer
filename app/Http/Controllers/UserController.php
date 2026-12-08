<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        $roles = DB::table('roles')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'full_name' => 'required|string|max:150',
            'role_code' => 'required|exists:roles,role_code',
            'password' => 'required|string|min:6',
            'position' => 'nullable|string|max:80',
            'phone' => 'nullable|string|max:30',
            'base_salary' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'join_date' => 'nullable|date',
        ]);

        $lastId = User::max('user_id') ?? 0;
        $employeeCode = 'EMP-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        User::create([
            'employee_code' => $employeeCode,
            'username' => strtolower($request->username),
            'full_name' => $request->full_name,
            'role_code' => $request->role_code,
            'password' => Hash::make($request->password),
            'position' => $request->position,
            'phone' => $request->phone,
            'base_salary' => $request->base_salary ?? 0,
            'commission_rate' => $request->commission_rate ?? 0,
            'join_date' => $request->join_date ?? now()->toDateString(),
            'is_active' => true,
        ]);

        return back()->with('success', "Akun pengguna baru ({$employeeCode}) berhasil dibuat!");
    }

    public function toggleStatus(int|string $id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'Status keaktifan akun berhasil diperbarui!');
    }

    public function resetPassword(Request $request, int|string $id)
    {
        $request->validate([
            'new_password' => 'required|string|min:6',
        ]);

        $user = User::findOrFail($id);
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password pengguna berhasil di-reset!');
    }
}