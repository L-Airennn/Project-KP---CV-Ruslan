<?php

// app/Models/Payroll.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
protected $fillable = [
    'tipe',              
    'tanggal_mulai',     
    'tanggal_selesai',  
    'bulan',
    'tahun',
    'tanggal_generate',
];

    protected $casts = [
        'tanggal_generate' => 'date',
    ];

    // Payroll punya banyak detail
    public function details()
    {
        return $this->hasMany(PayrollDetail::class);
    }

    // Helper nama bulan
    public function getNamaBulanAttribute()
    {
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $bulan[$this->bulan];
    }
}
