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
        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // Relasi ke tabel users
            $table->string('nama_dosen');
            $table->string('email')->unique();
            $table->string('nip')->unique();
            $table->string('prodi')->nullable();
            $table->string('jabatan_akademik')->nullable();
            $table->string('asal_instansi')->nullable();
            $table->boolean('is_eksternal')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosens');
    }
};
