<?php

// app/Models/Overtime.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Overtime extends Model
{
    protected $fillable = [
        'employee_id',
        'tanggal',
        'jam_lembur',
        'upah_lembur',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Lembur milik satu karyawan
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getTotalUpahAttribute()
    {
        return $this->jam_lembur * $this->upah_lembur;
    }
}
