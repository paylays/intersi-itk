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
        Schema::create('periode_kps', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_akademik');
            $table->enum('semester', ['ganjil', 'genap']);
            $table->enum('status_periode', ['aktif', 'nonaktif'])->default('nonaktif');
            $table->timestamps();
            
            $table->unique(['tahun_akademik', 'semester']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periodes_kp');
    }
};
