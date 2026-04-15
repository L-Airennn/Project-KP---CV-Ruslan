<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'alamat',
        'telepon',
        'nama_penandatangan',
        'jabatan_penandatangan',
        'tanda_tangan',
    ];

    // Helper untuk ambil setting, kalau belum ada buat baru
    public static function getSetting()
    {
        return static::firstOrCreate([], [
            'nama_perusahaan'      => 'CV. Ruslan Jaya Indonesia',
            'alamat'               => 'Jl. Contoh No. 123, Kota Contoh',
            'telepon'              => '(021) 1234567',
            'nama_penandatangan'   => 'Administrator',
            'jabatan_penandatangan' => 'Manager',
            'tanda_tangan'         => null,
        ]);
    }
}