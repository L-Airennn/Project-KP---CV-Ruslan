<?php

// app/Models/Employee.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Izin; 

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'divisi',
        'gaji_harian',
        'no_hp',
        'status',
    ];

    // Karyawan milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Karyawan punya banyak absensi
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Karyawan punya banyak lembur
    public function overtimes()
    {
        return $this->hasMany(Overtime::class);
    }

    // Karyawan punya banyak detail penggajian
    public function payrollDetails()
    {
        return $this->hasMany(PayrollDetail::class);
    }

    // Tambahkan di app/Models/Employee.php

    public function izins()
    {
        return $this->hasMany(Izin::class);
    }
}
