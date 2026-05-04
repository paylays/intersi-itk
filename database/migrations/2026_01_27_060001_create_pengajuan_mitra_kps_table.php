<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel ini merekam riwayat siklus pengajuan mitra oleh mahasiswa.
     * 1 kp_case bisa memiliki banyak pengajuan_mitra_kps (jika ditolak & mencoba ke mitra baru).
     */
    public function up(): void
    {
        Schema::create('pengajuan_mitra_kps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')->constrained('kp_cases')->onDelete('cascade');
            $table->string('nama_mitra');
            $table->text('alamat_mitra');
            $table->enum('status_penerimaan', ['pending', 'rejected', 'accepted'])->default('pending');
            $table->boolean('is_pengantar_requested')->default(false);
            $table->timestamps();

            // Index untuk query performance
            $table->index(['kp_case_id', 'status_penerimaan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_mitra_kps');
    }
};
