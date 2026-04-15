<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun admin
        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@ruslan-jaya.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Contoh karyawan pertama
        $user1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@ruslan-jaya.com',
            'password' => Hash::make('password'),
            'role'     => 'karyawan',
        ]);

        Employee::create([
            'user_id'     => $user1->id,
            'nama'        => 'Budi Santoso',
            'divisi'      => 'Produksi Mie Ayam',
            'gaji_harian' => 85000,
            'no_hp'       => '081234567890',
            'status'      => 'aktif',
        ]);
    }
}