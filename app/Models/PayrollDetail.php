<?php

// app/Models/PayrollDetail.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollDetail extends Model
{
    protected $fillable = [
        'payroll_id',
        'employee_id',
        'total_hadir',
        'total_lembur',
        'total_gaji',
    ];

    // Detail milik satu payroll
    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    // Detail milik satu karyawan
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}