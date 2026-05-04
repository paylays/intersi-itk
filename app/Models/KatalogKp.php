<?php

namespace App\Models;

use App\Enums\StatusKatalogKp;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KatalogKp extends Model
{
    use HasFactory;

    protected $fillable = [
        'kp_case_id',
        'status',
        'synced_at',
    ];

    protected $casts = [
        'status' => StatusKatalogKp::class,
        'synced_at' => 'datetime',
    ];

    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($subQuery) use ($search) {
                $term = '%' . $search . '%';

                $subQuery->whereHas('kpCase.mahasiswa', function ($q) use ($term) {
                        $q->where('nama', 'like', $term)
                            ->orWhere('nim', 'like', $term);
                    })
                    ->orWhereHas('kpCase.pendaftaranKp', function ($q) use ($term) {
                        $q->where('jenis_bidang', 'like', $term);
                    })
                    ->orWhereHas('kpCase.pendaftaranSeminarHasilKp', function ($q) use ($term) {
                        $q->where('judul_kp', 'like', $term);
                    })
                    ->orWhereHas('kpCase.finalPengajuanMitra', function ($q) use ($term) {
                        $q->where('nama_mitra', 'like', $term);
                    })
                    ->orWhereHas('kpCase', function ($q) use ($term) {
                        $q->where('mitra_final', 'like', $term);
                    });
            });
        });

        $query->when($filters['status'] ?? null, function ($query, $status) {
            if ($status !== '' && $status !== null) {
                $query->where('status', $status);
            }
        });
    }
}
