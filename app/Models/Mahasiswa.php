<?php

namespace App\Models;

use App\Enums\StatusPeriode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kpCases(): HasMany // NEW
    {
        return $this->hasMany(KpCase::class, 'mahasiswa_id');
    }

    public function getActiveKpCase(?int $periodeId = null): ?KpCase
    {
        $query = $this->kpCases();
        
        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        } else {
            $query->whereHas('periode', function ($q) {
                $q->where('status_periode', StatusPeriode::AKTIF);
            });
        }
        
        return $query->first();
    }

    public function hasLolosKp(?int $periodeId = null): bool
    {
        $kpCase = $this->getActiveKpCase($periodeId);

        return $kpCase?->isLulusKp() ?? false;
    }

    public function canRegisterKp(int $periodeId): bool
    {
        $existingCase = $this->kpCases()
            ->where('periode_id', $periodeId)
            ->exists();
        
        return !$existingCase;
    }

    public function getStatusKp(?int $periodeId = null): ?string
    {
        $kpCase = $this->getActiveKpCase($periodeId);

        return $kpCase?->status_kp->value;
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $term = '%' . $search . '%'; 
                
                $q->where('nama', 'like', $term)
                  ->orWhere('nim', 'like', $term);
            });
        });
    }
}
