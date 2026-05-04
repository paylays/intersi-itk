<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Note: nama_mitra & alamat_mitra dipindahkan ke tabel pengajuan_mitra_kps.
     * Tabel ini kini menyimpan pengajuan_mitra_kp_id sebagai foreign key.
     */
    public function up(): void
    {
        Schema::create('pendaftaran_kps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')->constrained('kp_cases')->onDelete('cascade');
            $table->foreignId('pengajuan_mitra_kp_id')->constrained('pengajuan_mitra_kps')->onDelete('cascade');
            $table->integer('sks_lulus');
            $table->string('jenis_bidang');
            $table->enum('status', [
                'MENUNGGU_VERIFIKASI',
                'LOLOS_VERIFIKASI',
                'GAGAL_VERIFIKASI'
            ])->default('MENUNGGU_VERIFIKASI');
            $table->text('catatan_penolakan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_kps');
    }
};
