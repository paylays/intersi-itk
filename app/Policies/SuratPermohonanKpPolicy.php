<?php

namespace App\Policies;

use App\Models\SuratPermohonanKp;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SuratPermohonanKpPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->isMahasiswa() || $user->isKoorpro() || $user->isTendik();
    }

    public function view(User $user, SuratPermohonanKp $surat): bool
    {
        if ($user->isKoorpro() || $user->isTendik()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return $surat->kpCase->mahasiswa_id === $user->mahasiswa?->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isMahasiswa();
    }

    public function update(User $user, SuratPermohonanKp $surat): bool
    {
        if ($user->isKoorpro() || $user->isTendik()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return $surat->kpCase->mahasiswa_id === $user->mahasiswa?->id && $surat->canBeResubmitted();
        }

        return false;
    }

    public function delete(User $user, SuratPermohonanKp $surat): bool
    {
        return $user->isKoorpro() || $user->isTendik();
    }

    public function request(User $user, SuratPermohonanKp $surat): bool
    {
        return $user->isMahasiswa() && $surat->kpCase->mahasiswa_id === $user->mahasiswa?->id;
    }

    public function verify(User $user): bool
    {
        return $user->isKoorpro() || $user->isTendik();
    }
}
