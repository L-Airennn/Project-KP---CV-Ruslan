<?php

// database/migrations/2024_01_01_000005_create_payrolls_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       // Ubah migration create_payrolls_table

        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['harian','bulanan']);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->tinyInteger('bulan')->nullable();
            $table->year('tahun')->nullable();
            $table->date('tanggal_generate');
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};