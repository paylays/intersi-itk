<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Note: nama_mitra, alamat_mitra, & is_pengantar_requested dipindahkan ke
     * tabel pengajuan_mitra_kps. Tabel ini kini menyimpan pengajuan_mitra_kp_id
     * sebagai foreign key.
     */
    public function up(): void
    {
        Schema::create('surat_permohonan_kps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')->constrained('kp_cases')->cascadeOnDelete();
            $table->foreignId('pengajuan_mitra_kp_id')->constrained('pengajuan_mitra_kps')->cascadeOnDelete();
            $table->unsignedSmallInteger('sks_lulus');
            $table->string('form_kp001_path')->nullable();
            $table->string('transkrip_nilai_path');
            $table->string('proposal_kp_path');
            $table->string('screenshot_persetujuan_mitra_path')->nullable();
            $table->string('nomor_surat')->nullable();
            $table->string('surat_permohonan_kp_path')->nullable();
            $table->string('nomor_surat_pengantar')->nullable();
            $table->string('surat_pengantar_kp_path')->nullable();
            $table->string('status')->default('MENUNGGU_VERIFIKASI');
            $table->text('catatan_penolakan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_permohonan_kps');
    }
};
