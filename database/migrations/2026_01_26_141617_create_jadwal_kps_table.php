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
        Schema::create('jadwal_kps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_kps')->onDelete('cascade');
            $table->string('jenis_jadwal');
            $table->date('tgl_buka')->nullable();
            $table->date('tgl_tutup')->nullable();
            $table->enum('status_jadwal', ['aktif', 'nonaktif'])->default('nonaktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_kps');
    }
};
