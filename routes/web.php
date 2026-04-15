<?php

// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------
| AUTH ROUTES (public)
|--------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // Karyawan
    Route::resource('employees', EmployeeController::class);

    // Absensi
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');

    // Lembur
    Route::resource('overtimes', OvertimeController::class);

    // Izin
    Route::get('/izins', [IzinController::class, 'adminIndex'])->name('izins.index');
    Route::patch('/izins/{izin}/approve', [IzinController::class, 'approve'])->name('izins.approve');
    Route::patch('/izins/{izin}/reject', [IzinController::class, 'reject'])->name('izins.reject');

    // Penggajian
    Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
    Route::get('/payrolls/create', [PayrollController::class, 'create'])->name('payrolls.create');
    Route::post('/payrolls', [PayrollController::class, 'store'])->name('payrolls.store');
    Route::get('/payrolls/{payroll}', [PayrollController::class, 'show'])->name('payrolls.show');
    Route::delete('/payrolls/{payroll}', [PayrollController::class, 'destroy'])->name('payrolls.destroy');

    // Laporan
    Route::get('/laporan/absensi', [LaporanController::class, 'absensi'])->name('laporan.absensi');
    Route::get('/laporan/absensi/pdf', [LaporanController::class, 'absensiPdf'])->name('laporan.absensi.pdf');
    Route::get('/laporan/penggajian', [LaporanController::class, 'penggajian'])->name('laporan.penggajian');
    Route::get('/laporan/penggajian/pdf', [LaporanController::class, 'penggajianPdf'])->name('laporan.penggajian.pdf');

    // Pengaturan
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});

/*
|--------------------------------------------------
| KARYAWAN ROUTES
|--------------------------------------------------
*/
Route::middleware(['auth', 'role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'karyawan'])->name('dashboard');

    // Absensi pribadi
    Route::get('/attendances', [AttendanceController::class, 'myAttendance'])->name('attendances');

    // Izin pribadi
    Route::get('/izin', [IzinController::class, 'index'])->name('izin.index');
    Route::get('/izin/create', [IzinController::class, 'create'])->name('izin.create');
    Route::post('/izin', [IzinController::class, 'store'])->name('izin.store');

    // cetak surat
    Route::get('/izin/{izin}/surat', [IzinController::class, 'cetakSurat'])->name('izin.surat');

    // Slip gaji
    Route::get('/slip-gaji', [PayrollController::class, 'slipGaji'])->name('slip_gaji');
});
