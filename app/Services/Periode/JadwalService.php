<?php

namespace App\Services\Periode;

use App\Models\Periode;
use App\Models\Jadwal;
use Illuminate\Support\Facades\DB;

class JadwalService
{

    public function addJadwal(Periode $periode, array $data): Jadwal
    {
        return DB::transaction(function () use ($periode, $data) {
            return $periode->jadwalKps()->create($data);
        });
    }

    public function updateJadwal(Jadwal $jadwal, array $data): Jadwal
    {
        return DB::transaction(function () use ($jadwal, $data) {
            $jadwal->update($data);
            return $jadwal->fresh();
        });
    }

    public function deleteJadwal(Jadwal $jadwal): bool
    {
        return $jadwal->delete();
    }
}