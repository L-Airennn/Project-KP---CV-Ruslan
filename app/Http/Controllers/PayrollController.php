<?php

// app/Http/Controllers/PayrollController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\Attendance;
use App\Models\Overtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('details')->latest()->get();
        return view('admin.payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        return view('admin.payrolls.create');
    }

    // Generate penggajian
    public function store(Request $request)
    {
        $request->validate([
            'tipe'            => 'required|in:harian,bulanan',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $tipe           = $request->tipe;
        $tanggalMulai   = Carbon::parse($request->tanggal_mulai);
        $tanggalSelesai = Carbon::parse($request->tanggal_selesai);

        // HAPUS bagian paksa tanggal yang sebelumnya — percaya input form saja

        // Cek duplikasi
        if ($tipe === 'harian') {
            $existing = Payroll::where('tipe', 'harian')
                            ->where('tanggal_mulai', $tanggalMulai->toDateString())
                            ->first();
        } else {
            $existing = Payroll::where('tipe', 'bulanan')
                            ->whereMonth('tanggal_mulai', $tanggalMulai->month)
                            ->whereYear('tanggal_mulai', $tanggalMulai->year)
                            ->first();
        }

        if ($existing) {
            $pesan = $tipe === 'harian'
                ? 'Penggajian harian untuk tanggal ini sudah pernah digenerate.'
                : 'Penggajian bulanan untuk bulan ini sudah pernah digenerate.';

            return back()->withErrors(['tanggal_mulai' => $pesan . ' Hapus data sebelumnya jika ingin generate ulang.']);
        }

        DB::transaction(function () use ($tipe, $tanggalMulai, $tanggalSelesai) {
            $payroll = Payroll::create([
                'tipe'             => $tipe,
                'tanggal_mulai'    => $tanggalMulai->toDateString(),
                'tanggal_selesai'  => $tanggalSelesai->toDateString(),
                'bulan'            => $tanggalMulai->month,
                'tahun'            => $tanggalMulai->year,
                'tanggal_generate' => Carbon::today()->toDateString(),
            ]);

            $employees = Employee::where('status', 'aktif')->get();

            foreach ($employees as $employee) {
                $totalHadir = Attendance::where('employee_id', $employee->id)
                                        ->whereBetween('tanggal', [
                                            $tanggalMulai->toDateString(),
                                            $tanggalSelesai->toDateString(),
                                        ])
                                        ->where('status', 'hadir')
                                        ->count();

                $totalLembur = Overtime::where('employee_id', $employee->id)
                                    ->whereBetween('tanggal', [
                                        $tanggalMulai->toDateString(),
                                        $tanggalSelesai->toDateString(),
                                    ])
                                    ->get()
                                    ->sum(fn($o) => $o->total_upah);

                $totalGaji = ($totalHadir * $employee->gaji_harian) + $totalLembur;

                PayrollDetail::create([
                    'payroll_id'   => $payroll->id,
                    'employee_id'  => $employee->id,
                    'total_hadir'  => $totalHadir,
                    'total_lembur' => $totalLembur,
                    'total_gaji'   => $totalGaji,
                ]);
            }
        });

        return redirect()->route('admin.payrolls.index')
                        ->with('success', 'Penggajian berhasil digenerate.');
    }
    // Admin: detail payroll
    public function show(Payroll $payroll)
    {
        $details = PayrollDetail::with('employee')
                                ->where('payroll_id', $payroll->id)
                                ->get();

        return view('admin.payrolls.show', compact('payroll', 'details'));
    }

    // Karyawan: lihat slip gaji sendiri
    public function slipGaji()
    {
        $employee = Auth::user()->employee;

        $payrolls = PayrollDetail::with('payroll')
                                 ->where('employee_id', $employee->id)
                                 ->latest()
                                 ->get();

        return view('karyawan.slip_gaji', compact('payrolls', 'employee'));
    }

    public function destroy(Payroll $payroll)
        {
            $payroll->details()->delete();
            $payroll->delete();

            return redirect()->route('admin.payrolls.index')
                            ->with('success', 'Data penggajian berhasil dihapus.');
        }
}
