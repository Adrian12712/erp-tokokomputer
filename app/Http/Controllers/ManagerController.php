<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function approvals(Request $request)
    {
        $filter = $request->query('filter', 'Semua');

        $query = Approval::latest();

        if ($filter === 'Diskon') {
            $query->where('type', 'Diskon');
        } elseif ($filter === 'Retur') {
            $query->where('type', 'Retur');
        } elseif ($filter === 'Stok') {
            $query->where('type', 'Stok');
        }

        $approvals = $query->get();

        // Hitung statistik per jenis persetujuan
        $counts = [
            'Semua'  => Approval::count(),
            'Diskon' => Approval::where('type', 'Diskon')->count(),
            'Retur'  => Approval::where('type', 'Retur')->count(),
            'Stok'   => Approval::where('type', 'Stok')->count(),
        ];

        // Pastikan $approvals dimasukkan ke dalam compact()
        return view('manager.approvals.index', compact('approvals', 'filter', 'counts'));
    }

    public function updateStatus(Request $request, $id)
    {
        $approval = Approval::findOrFail($id);
        $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        $approval->update(['status' => $request->status]);

        return back()->with('success', 'Status otorisasi berhasil diperbarui!');
    }
}