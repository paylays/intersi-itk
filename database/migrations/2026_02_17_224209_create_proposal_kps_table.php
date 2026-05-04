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
        Schema::create('proposal_kps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')->constrained('kp_cases')->onDelete('cascade');
            $table->foreignId('pengajuan_mitra_kp_id')->constrained('pengajuan_mitra_kps')->onDelete('cascade');
            $table->string('file_path');
            $table->enum('status_dosen', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('dosen_verified_at')->nullable();
            $table->enum('status_koorpro', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('koorpro_verified_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposal_kps');
    }
};
