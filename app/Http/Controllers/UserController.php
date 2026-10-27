<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB as FacadesDB;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        $roles = FacadesDB::table('roles')->get();
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'full_name' => 'required|string|max:150',
            'role_code' => 'required|exists:roles,role_code',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'username' => strtolower($request->username),
            'full_name' => $request->full_name,
            'role_code' => $request->role_code,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        return back()->with('success', 'Akun pengguna baru berhasil dibuat!');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'Status keaktifan akun berhasil diperbarui!');
    }

    public function resetPassword(Request $request, $id)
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