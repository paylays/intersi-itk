<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan final_pengajuan_mitra_kp_id ke kp_cases.
     * File ini dipisah dari create_kp_cases_table.php untuk menghindari
     * circular dependency (kp_cases <-> pengajuan_mitra_kps).
     */
    public function up(): void
    {
        Schema::table('kp_cases', function (Blueprint $table) {
            $table->foreignId('final_pengajuan_mitra_kp_id')
                ->nullable()
                ->after('dosen_id')
                ->constrained('pengajuan_mitra_kps')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kp_cases', function (Blueprint $table) {
            $table->dropForeign(['final_pengajuan_mitra_kp_id']);
            $table->dropColumn('final_pengajuan_mitra_kp_id');
        });
    }
};
