<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kp_cases', function (Blueprint $table) {
            $table->boolean('is_konversi_magang')->default(false)->after('is_finalized');
            $table->timestamp('konversi_magang_at')->nullable()->after('finalized_at');
            $table->text('konversi_magang_note')->nullable()->after('konversi_magang_at');
            $table->foreignId('konversi_magang_by_user_id')
                ->nullable()
                ->after('konversi_magang_note')
                ->constrained('users')
                ->nullOnDelete();

            $table->index(['is_konversi_magang', 'status_kp'], 'kp_cases_konversi_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('kp_cases', function (Blueprint $table) {
            $table->dropIndex('kp_cases_konversi_status_idx');
            $table->dropConstrainedForeignId('konversi_magang_by_user_id');
            $table->dropColumn([
                'is_konversi_magang',
                'konversi_magang_at',
                'konversi_magang_note',
            ]);
        });
    }
};
