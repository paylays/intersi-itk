<?php

namespace App\Services\Penilaian;

use App\Enums\StatusPendaftaranSeminarHasilKp;
use App\Models\KpCase;
use App\Models\PenilaianDosen;
use Exception;
use Illuminate\Support\Facades\DB;

class PenilaianDosenService
{
    public function getKpCaseByIdForDosen(int $dosenId, int $kpCaseId): KpCase
    {
        return KpCase::with([
            'pendaftaranSeminarHasilKp',
        ])->where('id', $kpCaseId)
            ->where('dosen_id', $dosenId)
            ->firstOrFail();
    }

    public function upsertNilaiPenilaian(KpCase $kpCase, int $dosenId, array $data): PenilaianDosen
    {
        if ($kpCase->dosen_id !== $dosenId) {
            throw new Exception('Anda tidak memiliki akses untuk mengisi nilai mahasiswa ini.');
        }

        if ($kpCase->isFinalized()) {
            throw new Exception('Nilai KP mahasiswa ini sudah difinalisasi dan tidak dapat diubah.');
        }

        $seminar = $kpCase->pendaftaranSeminarHasilKp;

        if (!$seminar || $seminar->status !== StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI) {
            throw new Exception('Penilaian belum dapat diisi. Seminar Hasil KP mahasiswa belum lolos verifikasi.');
        }

        return DB::transaction(fn () => PenilaianDosen::updateOrCreate(
            ['kp_case_id' => $kpCase->id],
            [
                'nilai_laporan_kp'  => $data['nilai_laporan_kp'],
                'nilai_poster'      => $data['nilai_poster'],
                'nilai_presentasi'  => $data['nilai_presentasi'],
            ]
        ));
    }

}
