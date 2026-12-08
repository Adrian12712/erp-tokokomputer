<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\EmployeeAttendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HrController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', date('Y-m'));
        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        $employees = User::withCount([
            'attendances as present_days' => fn ($q) => $q->whereBetween('attendance_date', [$startDate, $endDate])->where('status', 'Hadir'),
            'salesOrders as total_sales_tx' => fn ($q) => $q->whereBetween('sales_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']),
            'serviceOrders as completed_services' => fn ($q) => $q->where('status', 'Selesai')->whereBetween('updated_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']),
        ])->withSum([
            'salesOrders as sales_volume' => fn ($q) => $q->whereBetween('sales_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']),
        ], 'total_amount')
          ->withSum([
            'serviceOrders as service_labor_volume' => fn ($q) => $q->where('status', 'Selesai')->whereBetween('updated_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']),
        ], 'labor_fee')->get();

        $todayAttendance = EmployeeAttendance::where('user_id', Auth::id())
            ->where('attendance_date', today()->toDateString())
            ->first();

        return view('hr.index', compact('employees', 'month', 'todayAttendance'));
    }

    public function clockIn()
    {
        EmployeeAttendance::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'attendance_date' => today()->toDateString(),
            ],
            [
                'clock_in' => now()->format('H:i:s'),
                'status' => 'Hadir',
            ]
        );

        return back()->with('success', 'Absensi masuk (Clock-In) berhasil dicatat!');
    }

    public function clockOut()
    {
        $attendance = EmployeeAttendance::where('user_id', Auth::id())
            ->where('attendance_date', today()->toDateString())
            ->first();

        if (!$attendance) {
            return back()->withErrors(['attendance' => 'Anda belum melakukan Clock-In hari ini.']);
        }

        if ($attendance->clock_out) {
            return back()->with('success', 'Anda sudah melakukan Clock-Out sebelumnya.');
        }

        $attendance->update([
            'clock_out' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Absensi pulang (Clock-Out) berhasil dicatat!');
    }

    public function updateCompensation(Request $request, int|string $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'position' => 'nullable|string|max:80',
            'phone' => 'nullable|string|max:30',
            'base_salary' => 'required|numeric|min:0',
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);

        $user->update($request->only(['position', 'phone', 'base_salary', 'commission_rate']));

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_HR_COMPENSATION',
            'description' => "Memperbarui jabatan & kompensasi pegawai {$user->full_name} ({$user->employee_code})",
        ]);

        return back()->with('success', "Data kompensasi & jabatan {$user->full_name} diperbarui!");
    }
}