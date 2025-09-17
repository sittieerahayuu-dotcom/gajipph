<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehadirans', function (Blueprint $table) {
            $table->id(); // Kolom id sebagai primary key
            $table->date('tanggal'); // Tanggal rekap kehadiran
            $table->foreignId('karyawan_id')->nullable()->constrained('karyawans')->onDelete('set null'); // Relasi ke karyawan
            $table->string('nik', 16); // NIK Karyawan
            $table->string('nama_karyawan'); // Nama Karyawan
            $table->string('nama_jabatan'); // Nama Jabatan
            $table->integer('jumlah_masuk')->default(0); // Jumlah masuk
            $table->integer('jumlah_alpha')->default(0); // Jumlah alpha
            $table->integer('jumlah_sakit')->default(0); // Jumlah sakit
            $table->integer('jumlah_izin')->default(0); // Jumlah izin
            $table->integer('jumlah_cuti')->default(0); // Jumlah cuti
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadirans');
    }
};
