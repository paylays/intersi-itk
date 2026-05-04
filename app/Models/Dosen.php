<?php

namespace App\Models;

use App\Enums\StatusPeriode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Dosen extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kpCases(): HasMany // NEW
    {
        return $this->hasMany(KpCase::class, 'dosen_id');
    }


    public function getMahasiswaBimbingan(?int $periodeId = null)
    {
        $query = $this->kpCases()->with('mahasiswa', 'pendaftaranKp');
        
        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        } else {
            $query->whereHas('periode', function ($q) {
                $q->where('status_periode', StatusPeriode::AKTIF);
            });
        }
        
        return $query->get();
    }

    public function getTotalBimbingan(?int $periodeId = null): int
    {
        $query = $this->kpCases();
        
        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        }
        
        return $query->count();
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $term = '%' . $search . '%';
                
                $q->where('nama_dosen', 'like', $term)
                  ->orWhere('nip', 'like', $term)
                  ->orWhere('prodi', 'like', $term)
                  ->orWhere('asal_instansi', 'like', $term);
            });
        });

        $query->when($filters['role'] ?? null, function ($query, $role) {
            if ($role !== '' && $role !== null) {
                $query->whereHas('user.roles', function ($q) use ($role) {
                    $q->where('name', $role);
                });
            }
        });
    }
}
