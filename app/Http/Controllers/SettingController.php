<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::firstOrCreate([], [
            'store_name' => 'Techstore ERP',
            'phone' => '0812-3456-7890',
            'address' => 'Jl. Utama Komputer No. 88, Bali',
            'receipt_footer' => 'Simpan nota ini sebagai bukti klaim garansi resmi produk.'
        ]);

        $logs = AuditLog::with('user')->latest('created_at')->get();

        return view('admin.settings.index', compact('setting', 'logs'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:100',
            'address' => 'required|string',
            'receipt_footer' => 'nullable|string',
        ]);

        $setting = Setting::first();
        $setting->update($request->only('store_name', 'phone', 'email', 'address', 'receipt_footer'));

        return back()->with('success', 'Pengaturan profil toko berhasil diperbarui!');
    }
}