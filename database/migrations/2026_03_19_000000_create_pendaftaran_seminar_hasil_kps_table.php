<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pendaftaran_seminar_hasil_kps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')
                ->constrained('kp_cases')
                ->cascadeOnDelete();

            $table->string('judul_kp');
            $table->string('file_laporan_kp_path');
            $table->string('form_kp002_path');
            $table->string('form_kp003_path');
            $table->string('form_kp004_path')->nullable();
            $table->string('form_kp007_path');
            $table->string('surat_publikasi_path');
            $table->string('surat_orisinalitas_path');
            $table->string('surat_selesai_kp_path')->nullable();
            $table->string('sertifikat_selesai_kp_path')->nullable();

            $table->enum('status', [
                'MENUNGGU_VERIFIKASI',
                'LOLOS_VERIFIKASI',
                'GAGAL_VERIFIKASI',
            ])->default('MENUNGGU_VERIFIKASI');
            $table->text('catatan_penolakan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['kp_case_id', 'is_active'], 'pendaftaran_semhasil_kp_case_active_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_seminar_hasil_kps');
    }
};
