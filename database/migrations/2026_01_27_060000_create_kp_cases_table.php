<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Note: final_pengajuan_mitra_kp_id tidak didefinisikan di sini karena
     * tabel pengajuan_mitra_kps belum ada. Foreign key-nya ditambahkan
     * di file migration 2026_01_27_060002_add_final_pengajuan_to_kp_cases_table.php
     */
    public function up(): void
    {
        Schema::create('kp_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_kps')->onDelete('cascade');
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->onDelete('cascade');
            $table->foreignId('dosen_id')->nullable()->constrained('dosens')->onDelete('set null');
            $table->string('mitra_final')->nullable();
            $table->enum('status_kp', ['BELUM_KP', 'LULUS_KP', 'TIDAK_LULUS_KP'])->default('BELUM_KP');
            $table->decimal('nilai_akhir_kp', 5, 2)->nullable();
            $table->boolean('is_finalized')->default(false);
            $table->timestamp('finalized_at')->nullable();
            $table->enum('assignment_status', ['draft', 'published'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            // Unique constraint: 1 mahasiswa hanya 1 case per periode
            $table->unique(['mahasiswa_id', 'periode_id'], 'unique_mahasiswa_periode');

            // Index untuk query performance
            $table->index(['periode_id', 'status_kp']);
            $table->index(['periode_id', 'is_finalized', 'status_kp'], 'kp_cases_periode_finalized_status_idx');
            $table->index('dosen_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kp_cases');
    }
};
