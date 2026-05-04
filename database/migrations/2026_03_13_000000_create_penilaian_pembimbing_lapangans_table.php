<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel ini menyimpan data pembimbing lapangan yang diisi manual oleh mahasiswa.
     * Nilai (nilai_laporan_kp & nilai_kinerja) diisi saat submit PendaftaranSeminarHasilKp (Fase 2).
     */
    public function up(): void
    {
        Schema::create('penilaian_pembimbing_lapangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')
                  ->constrained('kp_cases')
                  ->cascadeOnDelete();

            $table->string('nama_pembimbing_lapangan');
            $table->string('nip_pembimbing_lapangan')->nullable();

            $table->unsignedTinyInteger('nilai_laporan_kp')->nullable();
            $table->unsignedTinyInteger('nilai_kinerja')->nullable();

            $table->timestamps();

            // 1 kp_case hanya punya 1 record penilaian pembimbing lapangan
            $table->unique('kp_case_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_pembimbing_lapangans');
    }
};
