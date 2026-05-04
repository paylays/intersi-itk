<?php

namespace App\Policies;

use App\Models\PendaftaranKp;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PendaftaranKpPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isMahasiswa() || $user->isKoorpro() || $user->isTendik();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PendaftaranKp $pendaftaran): bool
    {
        if ($user->isKoorpro() || $user->isTendik()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return $pendaftaran->kpCase->mahasiswa_id === $user->mahasiswa?->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isMahasiswa();
    }

    /**
     * Determine whether the user can verify models.
     */
    public function verify(User $user): bool
    {
        return $user->isKoorpro() || $user->isTendik();
    }

    /**
     * Determine whether the user can update models.
     */
    public function update(User $user, PendaftaranKp $pendaftaran): bool
    {
        if ($user->isKoorpro() || $user->isTendik()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return $pendaftaran->kpCase->mahasiswa_id === $user->mahasiswa?->id && $pendaftaran->canBeEdited();
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PendaftaranKp $pendaftaran): bool
    {
        return $user->isKoorpro() || $user->isTendik();
    }
}
