<?php

namespace App\Policies;

use App\Models\LaporanKp;
use App\Models\User;

class LaporanKpPolicy
{
    public function verify(User $user, LaporanKp $laporan): bool
    {
        if ($user->isDosen()) {
            return $laporan->kpCase->dosen_id === $user->dosen->id;
        }
        
        return false;
    }

    public function downloadLembarPengesahan(User $user, LaporanKp $laporan): bool
    {
        if ($user->isMahasiswa()) {
            return $laporan->kpCase->mahasiswa_id === $user->mahasiswa->id;
        }
        if ($user->isDosen()) {
            return $laporan->kpCase->dosen_id === $user->dosen->id;
        }

        return false;
    }

    public function view(User $user, LaporanKp $laporan): bool
    {
        if ($user->isMahasiswa()) {
            return $laporan->kpCase->mahasiswa_id === $user->mahasiswa->id;
        }
        if ($user->isDosen()) {
            return $laporan->kpCase->dosen_id === $user->dosen->id;
        }
        
        return false;
    }
}
