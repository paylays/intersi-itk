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
        Schema::table('surat_permohonan_kps', function (Blueprint $table) {
            $table->dropColumn('sks_lulus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_permohonan_kps', function (Blueprint $table) {
            $table->unsignedSmallInteger('sks_lulus')->after('pengajuan_mitra_kp_id');
        });
    }
};
