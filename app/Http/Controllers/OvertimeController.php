<?php

// app/Http/Controllers/OvertimeController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Overtime;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OvertimeController extends Controller
{
    public function index()
    {
        $overtimes = Overtime::with('employee')->latest()->get();
        return view('admin.overtimes.index', compact('overtimes'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'aktif')->get();
        return view('admin.overtimes.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'tanggal'     => 'required|date',
            'jam_lembur'  => 'required|numeric|min:0.5|max:12',
            'upah_lembur' => 'required|numeric|min:0',
        ]);

        Overtime::create($request->all());

        return redirect()->route('admin.overtimes.index')
                         ->with('success', 'Data lembur berhasil disimpan.');
    }

    public function edit(Overtime $overtime)
    {
        $employees = Employee::where('status', 'aktif')->get();
        return view('admin.overtimes.edit', compact('overtime', 'employees'));
    }

    public function update(Request $request, Overtime $overtime)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'tanggal'     => 'required|date',
            'jam_lembur'  => 'required|numeric|min:0.5|max:12',
            'upah_lembur' => 'required|numeric|min:0',
        ]);

        $overtime->update($request->all());

        return redirect()->route('admin.overtimes.index')
                         ->with('success', 'Data lembur berhasil diperbarui.');
    }

    public function destroy(Overtime $overtime)
    {
        $overtime->delete();

        return redirect()->route('admin.overtimes.index')
                         ->with('success', 'Data lembur berhasil dihapus.');
    }
}
