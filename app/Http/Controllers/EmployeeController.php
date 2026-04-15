<?php

// app/Http/Controllers/EmployeeController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('user')->latest()->get();
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|min:6',
            'nama'        => 'required|string|max:255',
            'divisi'      => 'required|string|max:255',
            'gaji_harian' => 'required|numeric|min:0',
            'no_hp'       => 'nullable|string|max:15',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        // Gunakan DB transaction agar user & employee tersimpan bersamaan
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'karyawan',
            ]);

            Employee::create([
                'user_id'     => $user->id,
                'nama'        => $request->nama,
                'divisi'      => $request->divisi,
                'gaji_harian' => $request->gaji_harian,
                'no_hp'       => $request->no_hp,
                'status'      => $request->status,
            ]);
        });

        return redirect()->route('admin.employees.index')
                         ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $employee->user_id,
            'nama'        => 'required|string|max:255',
            'divisi'      => 'required|string|max:255',
            'gaji_harian' => 'required|numeric|min:0',
            'no_hp'       => 'nullable|string|max:15',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($request, $employee) {
            // Update tabel users
            $employee->user->update([
                'name'  => $request->name,
                'email' => $request->email,
            ]);

            // Update password hanya jika diisi
            if ($request->filled('password')) {
                $employee->user->update([
                    'password' => Hash::make($request->password),
                ]);
            }

            // Update tabel employees
            $employee->update([
                'nama'        => $request->nama,
                'divisi'      => $request->divisi,
                'gaji_harian' => $request->gaji_harian,
                'no_hp'       => $request->no_hp,
                'status'      => $request->status,
            ]);
        });

        return redirect()->route('admin.employees.index')
                         ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        DB::transaction(function () use ($employee) {
            $employee->delete();
            $employee->user->delete();
        });

        return redirect()->route('admin.employees.index')
                         ->with('success', 'Karyawan berhasil dihapus.');
    }
}
