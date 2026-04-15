<?php

// app/Http/Controllers/AttendanceController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Admin: lihat semua absensi
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?? Carbon::today()->toDateString();

        $attendances = Attendance::with('employee')
                                 ->where('tanggal', $tanggal)
                                 ->latest()
                                 ->get();

        $employees = Employee::where('status', 'aktif')->get();

        return view('admin.attendances.index', compact('attendances', 'employees', 'tanggal'));
    }

    // Admin: form input absensi
    public function create()
    {
        $employees  = Employee::where('status', 'aktif')->get();
        $tanggal    = Carbon::today()->toDateString();

        // Cek karyawan yang sudah absen hari ini
        $sudahAbsen = Attendance::where('tanggal', $tanggal)
                                ->pluck('employee_id')
                                ->toArray();

        return view('admin.attendances.create', compact('employees', 'tanggal', 'sudahAbsen'));
    }

    // Admin: simpan absensi
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'      => 'required|date',
            'kehadiran'    => 'required|array',
            'kehadiran.*' => 'in:hadir,tidak_hadir',
        ]);

        foreach ($request->kehadiran as $employee_id => $status) {
            Attendance::updateOrCreate(
                [
                    'employee_id' => $employee_id,
                    'tanggal'     => $request->tanggal,
                ],
                [
                    'status'     => $status,
                    'jam_masuk'  => $status === 'hadir' ? Carbon::parse($request->jam_masuk)->format('H:i') : null,
                    'jam_keluar' => $status === 'hadir' ? Carbon::parse($request->jam_keluar)->format('H:i') : null,
                ]
            );
        }

        return redirect()->route('admin.attendances.index')
                        ->with('success', 'Absensi berhasil disimpan.');
    }
    // Karyawan: lihat absensi sendiri
    public function myAttendance(Request $request)
    {
        $employee = Auth::user()->employee;
        $bulan    = $request->bulan ?? Carbon::now()->month;
        $tahun    = $request->tahun ?? Carbon::now()->year;

        $attendances = Attendance::where('employee_id', $employee->id)
                                 ->whereMonth('tanggal', $bulan)
                                 ->whereYear('tanggal', $tahun)
                                 ->orderBy('tanggal')
                                 ->get();

        return view('karyawan.attendances', compact('attendances', 'bulan', 'tahun'));
    }
}
