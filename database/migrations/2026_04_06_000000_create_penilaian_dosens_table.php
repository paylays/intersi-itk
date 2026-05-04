<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel penilaian dari dosen pembimbing.
     * Diisi oleh dosen setelah seminar hasil KP (status LOLOS_VERIFIKASI).
     * Tidak perlu kolom dosen_id karena sudah tersimpan di kp_cases.
     *
     * Bobot:
     *   - nilai_laporan_kp  : 70%
     *   - nilai_poster      : 15%
     *   - nilai_presentasi  : 15%
     */
    public function up(): void
    {
        Schema::create('penilaian_dosens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')
                  ->constrained('kp_cases')
                  ->cascadeOnDelete();

            $table->unsignedTinyInteger('nilai_laporan_kp')->nullable();
            $table->unsignedTinyInteger('nilai_poster')->nullable();
            $table->unsignedTinyInteger('nilai_presentasi')->nullable();

            $table->timestamps();

            // 1 kp_case hanya punya 1 record penilaian dosen
            $table->unique('kp_case_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_dosens');
    }
};
