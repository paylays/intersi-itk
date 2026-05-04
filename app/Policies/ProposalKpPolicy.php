<?php

namespace App\Policies;

use App\Models\ProposalKp;
use App\Models\User;

class ProposalKpPolicy
{
    public function verify(User $user, ProposalKp $proposal): bool
    {
        if ($user->isDosen()) {
            return $proposal->kpCase->dosen_id === $user->dosen->id;
        }

        return false;
    }

    public function downloadLembarPengesahan(User $user, ProposalKp $proposal): bool
    {
        if ($user->isMahasiswa()) {
            return $proposal->kpCase->mahasiswa_id === $user->mahasiswa->id;
        }

        if ($user->isDosen()) {
            return $proposal->kpCase->dosen_id === $user->dosen->id;
        }

        return false;
    }

    public function view(User $user, ProposalKp $proposal): bool
    {
        if ($user->isMahasiswa()) {
            return $proposal->kpCase->mahasiswa_id === $user->mahasiswa->id;
        }

        if ($user->isDosen()) {
            return $proposal->kpCase->dosen_id === $user->dosen->id;
        }

        return false;
    }
}
