<?php

// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\PayrollDetail;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Dashboard admin
    public function admin()
    {
        $today = Carbon::today()->toDateString();

        $data = [
            'total_karyawan' => Employee::where('status', 'aktif')->count(),
            'hadir_hari_ini' => Attendance::where('tanggal', $today)
                                          ->where('status', 'hadir')
                                          ->count(),
            'total_gaji_bulan_ini' => PayrollDetail::whereHas('payroll', function ($q) {
                                          $q->where('bulan', Carbon::now()->month)
                                            ->where('tahun', Carbon::now()->year);
                                      })->sum('total_gaji'),
        ];

        return view('admin.dashboard', compact('data'));
    }

    // Dashboard karyawan
    public function karyawan()
    {
        $employee = Auth::user()->employee;
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $data = [
            'total_hadir' => Attendance::where('employee_id', $employee->id)
                                       ->whereMonth('tanggal', $bulanIni)
                                       ->whereYear('tanggal', $tahunIni)
                                       ->where('status', 'hadir')
                                       ->count(),
            'total_gaji' => PayrollDetail::where('employee_id', $employee->id)
                                         ->whereHas('payroll', function ($q) use ($bulanIni, $tahunIni) {
                                             $q->where('bulan', $bulanIni)
                                               ->where('tahun', $tahunIni);
                                         })->value('total_gaji') ?? 0,
        ];

        return view('karyawan.dashboard', compact('data', 'employee'));
    }
}