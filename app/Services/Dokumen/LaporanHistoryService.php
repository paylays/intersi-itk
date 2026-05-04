<?php

namespace App\Services\Dokumen;

use App\Models\KpCase;
use App\Models\LaporanKp;
use App\Models\User;

class LaporanHistoryService
{
    public function getHistory(User $user): array
    {
        $kpCase = KpCase::where('mahasiswa_id', $user->mahasiswa->id)
            ->latest()
            ->first();

        if (!$kpCase) return [];

        $laporan = LaporanKp::where('kp_case_id', $kpCase->id)->first();

        return $laporan ? [$laporan->toFormattedArray()] : [];
    }
}
