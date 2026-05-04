<?php

namespace App\Services\Penilaian;

use App\Enums\StatusKp;
use App\Models\KpCase;
use App\Services\SumberDaya\KatalogKpService;
use Exception;
use Illuminate\Support\Facades\DB;

class KpFinalizationService
{
    public function __construct(
        protected KatalogKpService $katalogKpService
    ) {}

    /**
     * Finalisasi nilai KP secara atomik.
     */
    public function finalize(int $kpCaseId): KpCase
    {
        return DB::transaction(function () use ($kpCaseId) {
            $kpCase = KpCase::query()
                ->whereKey($kpCaseId)
                ->lockForUpdate()
                ->with(['penilaianDosen', 'penilaianPembimbingLapangan'])
                ->firstOrFail();

            if ($kpCase->isFinalized()) {
                throw new Exception('Nilai KP sudah difinalisasi dan tidak dapat diubah.');
            }

            $nilaiAkhir = $this->calculateFinalScore($kpCase);
            if ($nilaiAkhir === null) {
                throw new Exception('Nilai akhir belum bisa ditetapkan karena penilaian belum lengkap.');
            }

            $kpCase->nilai_akhir_kp = $nilaiAkhir;
            $kpCase->status_kp = $kpCase->resolveStatusKpFromFinalScore($nilaiAkhir);
            $kpCase->is_finalized = true;
            $kpCase->finalized_at = now();
            $kpCase->save();

            $this->katalogKpService->syncFromKpCase($kpCase);

            return $kpCase;
        });
    }

    /**
     * Hitung nilai akhir KP dengan bobot dosen 40% dan pembimbing lapangan 60%.
     */
    public function calculateFinalScore(KpCase $kpCase): ?float
    {
        $penilaianDosen = $kpCase->penilaianDosen;
        $penilaianPembimbingLapangan = $kpCase->penilaianPembimbingLapangan;

        if (! $penilaianDosen?->isComplete() || ! $penilaianPembimbingLapangan?->isComplete()) {
            return null;
        }

        return round(
            ($penilaianDosen->nilai_akhir_dosen * 0.4) +
            ($penilaianPembimbingLapangan->nilai_akhir_pembimbing_lapangan * 0.6),
            2
        );
    }

    /**
     * Membatalkan finalisasi nilai KP.
     */
    public function unfinalize(int $kpCaseId): KpCase
    {
        return DB::transaction(function () use ($kpCaseId) {
            $kpCase = KpCase::query()
                ->whereKey($kpCaseId)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $kpCase->isFinalized()) {
                throw new Exception('Nilai KP belum difinalisasi.');
            }

            $kpCase->nilai_akhir_kp = null;
            $kpCase->status_kp = StatusKp::BELUM_KP->value;
            $kpCase->is_finalized = false;
            $kpCase->finalized_at = null;
            $kpCase->save();

            $this->katalogKpService->syncFromKpCase($kpCase);

            return $kpCase;
        });
    }
}
