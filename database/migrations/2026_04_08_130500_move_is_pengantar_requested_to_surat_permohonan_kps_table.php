<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('surat_permohonan_kps', function (Blueprint $table) {
            $table->boolean('is_pengantar_requested')->default(false)->after('surat_pengantar_kp_path');
        });

        DB::table('surat_permohonan_kps')
            ->select(['id', 'pengajuan_mitra_kp_id'])
            ->orderBy('id')
            ->chunkById(200, function ($rows): void {
                $mitraIds = $rows->pluck('pengajuan_mitra_kp_id')->filter()->unique()->values();

                if ($mitraIds->isEmpty()) {
                    return;
                }

                $flagMap = DB::table('pengajuan_mitra_kps')
                    ->whereIn('id', $mitraIds)
                    ->pluck('is_pengantar_requested', 'id');

                foreach ($rows as $row) {
                    $flag = (bool) ($flagMap[$row->pengajuan_mitra_kp_id] ?? false);

                    DB::table('surat_permohonan_kps')
                        ->where('id', $row->id)
                        ->update(['is_pengantar_requested' => $flag]);
                }
            });

        Schema::table('pengajuan_mitra_kps', function (Blueprint $table) {
            $table->dropColumn('is_pengantar_requested');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_mitra_kps', function (Blueprint $table) {
            $table->boolean('is_pengantar_requested')->default(false)->after('status_penerimaan');
        });

        DB::table('surat_permohonan_kps')
            ->select(['pengajuan_mitra_kp_id', 'is_pengantar_requested'])
            ->where('is_pengantar_requested', true)
            ->orderBy('pengajuan_mitra_kp_id')
            ->chunk(200, function ($rows): void {
                $mitraIds = $rows->pluck('pengajuan_mitra_kp_id')->filter()->unique()->values();

                if ($mitraIds->isEmpty()) {
                    return;
                }

                DB::table('pengajuan_mitra_kps')
                    ->whereIn('id', $mitraIds)
                    ->update(['is_pengantar_requested' => true]);
            });

        Schema::table('surat_permohonan_kps', function (Blueprint $table) {
            $table->dropColumn('is_pengantar_requested');
        });
    }
};
