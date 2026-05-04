<?php

namespace App\Services\Notification;

use App\Http\Resources\KpActivityResource;
use App\Models\KpActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class KpActivityService
{
    public function getKpActivities(int $kpCaseId, ?array $types = null): array
    {
        return $this->getActivitiesByQuery(KpActivity::where('kp_case_id', $kpCaseId), $types);
    }

    public function getKpActivitiesByMahasiswa(int $mahasiswaId, ?array $types = null): array
    {
        $query = KpActivity::whereHas('kpCase', function ($q) use ($mahasiswaId) {
            $q->where('mahasiswa_id', $mahasiswaId);
        });

        return $this->getActivitiesByQuery($query, $types);
    }

    private function getActivitiesByQuery(Builder $query, ?array $types = null): array
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isKoorpro()) {
            $query->forActivityKoorpro();
        } elseif ($user->isTendik()) {
            $query->forActivityTendik();
        } elseif ($user->isDosen()) {
            $query->forActivityDosen();
        } elseif ($user->hasRole('mahasiswa')) {
            $query->forActivityMahasiswa();
        } else {
            return [];
        }

        if ($types) {
            $query->whereIn('activity_type', $types);
        }

        $activities = $query->with('user')->orderByDesc('created_at')->get();

        return KpActivityResource::collection($activities)->resolve();
    }
}
