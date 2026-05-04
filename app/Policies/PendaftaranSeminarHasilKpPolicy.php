<?php

namespace App\Policies;

use App\Models\PendaftaranSeminarHasilKp;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PendaftaranSeminarHasilKpPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->isMahasiswa() || $user->isKoorpro() || $user->isTendik() || $user->isDosen();
    }

    public function view(User $user, PendaftaranSeminarHasilKp $pendaftaran): bool
    {
        if ($user->isKoorpro() || $user->isTendik()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return $pendaftaran->kpCase->mahasiswa_id === $user->mahasiswa?->id;
        }

        if ($user->isDosen()) {
            return $pendaftaran->kpCase->dosen_id === $user->dosen?->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isMahasiswa();
    }

    public function update(User $user, PendaftaranSeminarHasilKp $pendaftaran): bool
    {
        if ($user->isKoorpro() || $user->isTendik()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return $pendaftaran->kpCase->mahasiswa_id === $user->mahasiswa?->id && $pendaftaran->canBeEdited();
        }

        return false;
    }

    public function delete(User $user, PendaftaranSeminarHasilKp $pendaftaran): bool
    {
        return $user->isKoorpro() || $user->isTendik();
    }

    public function verify(User $user): bool
    {
        return $user->isKoorpro() || $user->isTendik();
    }
}
