<?php

namespace App\Services\Periode;

use App\Enums\StatusPeriode;
use App\Models\Periode;
use Illuminate\Support\Facades\DB;

class PeriodeService
{
    const DEFAULT_JADWAL = [
        'Pendaftaran KP',
        'Pendaftaran Seminar Hasil KP',
        'Pelaksanaan Seminar Hasil KP',
    ];

    public function createNewPeriode(array $data): Periode
    {
        return DB::transaction(function () use ($data) {
            $periode = Periode::create($data);

            foreach (self::DEFAULT_JADWAL as $jenis) {
                $periode->jadwalKps()->create([
                    'jenis_jadwal' => $jenis,
                    'tgl_buka' => null,
                    'tgl_tutup' => null,
                    'status_jadwal' => StatusPeriode::NONAKTIF->value,
                ]);
            }

            if ($data['status_periode'] === StatusPeriode::AKTIF->value) {
                $periode->activate();
            }

            return $periode;
        });
    }

    public function updateExistingPeriode(Periode $periode, array $data): Periode
    {
        return DB::transaction(function () use ($periode, $data) {
            $periode->update($data);

            if ($data['status_periode'] === StatusPeriode::AKTIF->value) {
                $periode->activate();
            }

            return $periode->fresh();
        });
    }

    public function deleteExistingPeriode(Periode $periode): bool
    {
        return DB::transaction(function () use ($periode) {
            $periode->delete();

            return true;
        });
    }
}
