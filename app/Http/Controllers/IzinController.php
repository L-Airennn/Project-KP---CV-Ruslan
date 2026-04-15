<?php

// app/Http/Controllers/IzinController.php

namespace App\Http\Controllers;

use App\Models\Izin;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class IzinController extends Controller
{
    // Karyawan: form pengajuan izin
    public function create()
    {
        return view('karyawan.izin.create');
    }

    // Karyawan: simpan pengajuan izin
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'tipe'        => 'required|in:izin,sakit',
            'keterangan'  => 'nullable|string|max:500',
            'foto_surat'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'foto_bukti'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $employee = Auth::user()->employee;

        $existing = Izin::where('employee_id', $employee->id)
                        ->where('tanggal', $request->tanggal)
                        ->first();

        if ($existing) {
            return back()->withErrors([
                'tanggal' => 'Kamu sudah mengajukan izin/sakit di tanggal ini.',
            ]);
        }

        // Upload foto surat (wajib)
        $fotoSurat = $request->file('foto_surat')
                            ->store('izin/surat', 'public');

        // Upload foto bukti (opsional)
        $fotoBukti = null;
        if ($request->hasFile('foto_bukti')) {
            $fotoBukti = $request->file('foto_bukti')
                                ->store('izin/bukti', 'public');
        }

        Izin::create([
            'employee_id' => $employee->id,
            'tanggal'     => $request->tanggal,
            'tipe'        => $request->tipe,
            'keterangan'  => $request->keterangan,
            'foto_surat'  => $fotoSurat,
            'foto_bukti'  => $fotoBukti,
            'status'      => 'pending',
        ]);

        return redirect()->route('karyawan.izin.index')
                        ->with('success', 'Pengajuan izin berhasil dikirim.');
    }

    // Karyawan: list izin sendiri
    public function index()
    {
        $employee = Auth::user()->employee;

        $izins = Izin::where('employee_id', $employee->id)
                     ->latest()
                     ->get();

        return view('karyawan.izin.index', compact('izins'));
    }

    // Karyawan: cetak surat izin
        public function cetakSurat(Izin $izin)
        {
            $employee = Auth::user()->employee;

            if ($izin->employee_id !== $employee->id) {
                abort(403, 'Akses ditolak.');
            }

            if ($izin->status !== 'disetujui') {
                return back()->with('error', 'Surat hanya bisa dicetak jika izin sudah disetujui.');
            }

            $setting = \App\Models\Setting::getSetting();

            $pdf = Pdf::loadView('karyawan.izin.surat', compact('izin', 'employee', 'setting'))
                    ->setPaper('a4', 'portrait');

            return $pdf->download('surat-' . $izin->tipe . '-' . $employee->nama . '.pdf');
        }

    // Admin: list semua pengajuan izin
    public function adminIndex()
    {
        $izins = Izin::with('employee')->latest()->get();
        return view('admin.izins.index', compact('izins'));
    }

    // Admin: setujui izin
    public function approve(Izin $izin)
    {
        $izin->update(['status' => 'disetujui']);

        return back()->with('success', 'Izin berhasil disetujui.');
    }

    // Admin: tolak izin
    public function reject(Izin $izin)
    {
        $izin->update(['status' => 'ditolak']);

        return back()->with('success', 'Izin berhasil ditolak.');
    }
}