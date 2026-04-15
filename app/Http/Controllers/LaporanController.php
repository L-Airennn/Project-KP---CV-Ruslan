<?php

// app/Http/Controllers/LaporanController.php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\Setting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // Halaman laporan absensi
    public function absensi(Request $request)
    {
        $tipe          = $request->tipe ?? 'harian';
        $tanggalMulai  = $request->tanggal_mulai ?? Carbon::now()->startOfMonth()->toDateString();
        $tanggalSelesai = $request->tanggal_selesai ?? Carbon::now()->toDateString();
        $divisi        = $request->divisi ?? '';

        $query = Attendance::with('employee')
                        ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);

        if ($divisi) {
            $query->whereHas('employee', fn($q) => $q->where('divisi', $divisi));
        }

        $attendances = $query->orderBy('tanggal')->get();
        $divisis     = Employee::distinct()->pluck('divisi');

        // Untuk laporan bulanan - rekap per karyawan
        $rekapBulanan = [];
        if ($tipe === 'bulanan') {
            $rekapBulanan = $attendances->groupBy('employee_id')->map(function ($data) {
                return [
                    'nama'         => $data->first()->employee->nama,
                    'divisi'       => $data->first()->employee->divisi,
                    'total_hadir'  => $data->where('status', 'hadir')->count(),
                    'total_tidak'  => $data->where('status', 'tidak_hadir')->count(),
                    'total_hari'   => $data->count(),
                ];
            })->values();
        }

        return view('admin.laporan.absensi', compact(
            'attendances', 'tanggalMulai', 'tanggalSelesai',
            'divisi', 'divisis', 'tipe', 'rekapBulanan'
        ));
    }

    // Export PDF laporan absensi
    public function absensiPdf(Request $request)
    {
        $tipe           = $request->tipe ?? 'harian';
        $tanggalMulai   = $request->tanggal_mulai ?? Carbon::now()->startOfMonth()->toDateString();
        $tanggalSelesai = $request->tanggal_selesai ?? Carbon::now()->toDateString();
        $divisi         = $request->divisi ?? '';

        $query = Attendance::with('employee')
                        ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);

        if ($divisi) {
            $query->whereHas('employee', fn($q) => $q->where('divisi', $divisi));
        }

        $attendances  = $query->orderBy('tanggal')->get();
        $setting      = \App\Models\Setting::getSetting(); // ← pastikan ini ada

        $rekapBulanan = collect();
        if ($tipe === 'bulanan') {
            $rekapBulanan = $attendances->groupBy('employee_id')->map(function ($data) {
                return [
                    'nama'        => $data->first()->employee->nama,
                    'divisi'      => $data->first()->employee->divisi,
                    'total_hadir' => $data->where('status', 'hadir')->count(),
                    'total_tidak' => $data->where('status', 'tidak_hadir')->count(),
                    'total_hari'  => $data->count(),
                ];
            })->values();
        }

        $pdf = Pdf::loadView('admin.laporan.absensi_pdf', [
            'attendances'    => $attendances,
            'tanggalMulai'   => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'divisi'         => $divisi,
            'setting'        => $setting,
            'tipe'           => $tipe,
            'rekapBulanan'   => $rekapBulanan,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-absensi-' . $tipe . '-' . $tanggalMulai . '.pdf');
    }
    
    // Halaman laporan penggajian
    public function penggajian(Request $request)
    {
        $tipe           = $request->tipe ?? 'harian';
        $tanggalMulai   = $request->tanggal_mulai ?? Carbon::now()->startOfMonth()->toDateString();
        $tanggalSelesai = $request->tanggal_selesai ?? Carbon::now()->toDateString();

        $payrolls = Payroll::with('details.employee')
                        ->where('tipe', $tipe) // ← tambah filter tipe
                        ->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai]) // ← ganti ke tanggal_mulai
                        ->latest()
                        ->get();

        $rekapBulanan = collect();
        if ($tipe === 'bulanan') {
            $semuaDetail  = $payrolls->flatMap->details;
            $rekapBulanan = $semuaDetail->groupBy('employee_id')->map(function ($data) {
                return [
                    'nama'         => $data->first()->employee->nama,
                    'divisi'       => $data->first()->employee->divisi,
                    'total_hadir'  => $data->sum('total_hadir'),
                    'total_lembur' => $data->sum('total_lembur'),
                    'total_gaji'   => $data->sum('total_gaji'),
                ];
            })->values();
        }

        return view('admin.laporan.penggajian', compact(
            'payrolls', 'tanggalMulai', 'tanggalSelesai', 'tipe', 'rekapBulanan'
        ));
}

    // Export PDF laporan penggajian
    public function penggajianPdf(Request $request)
        {
        $tipe           = $request->tipe ?? 'harian';
        $tanggalMulai   = $request->tanggal_mulai ?? Carbon::now()->startOfMonth()->toDateString();
        $tanggalSelesai = $request->tanggal_selesai ?? Carbon::now()->toDateString();

        $payrolls = Payroll::with('details.employee')
            ->where('tipe', $tipe)
            ->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai]) // ← sama
            ->latest()
            ->get();

        $setting = \App\Models\Setting::getSetting(); // ← pastikan ini ada

        $rekapBulanan = collect();
        if ($tipe === 'bulanan') {
            $semuaDetail  = $payrolls->flatMap->details;
            $rekapBulanan = $semuaDetail->groupBy('employee_id')->map(function ($data) {
                return [
                    'nama'         => $data->first()->employee->nama,
                    'divisi'       => $data->first()->employee->divisi,
                    'total_hadir'  => $data->sum('total_hadir'),
                    'total_lembur' => $data->sum('total_lembur'),
                    'total_gaji'   => $data->sum('total_gaji'),
                ];
            })->values();
        }

        $pdf = Pdf::loadView('admin.laporan.penggajian_pdf', [
            'payrolls'      => $payrolls,
            'tanggalMulai'  => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'setting'       => $setting,
            'tipe'          => $tipe,
            'rekapBulanan'  => $rekapBulanan,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-penggajian-' . $tipe . '-' . $tanggalMulai . '.pdf');
        }
        
}