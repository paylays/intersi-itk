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
        Schema::create('laporan_kps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')->constrained('kp_cases')->onDelete('cascade');
            $table->string('file_path');
            $table->enum('status_dosen', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('dosen_verified_at')->nullable();
            $table->enum('status_koorpro', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('koorpro_verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kps');
    }
};
