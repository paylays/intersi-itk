<?php

namespace App\Models;

use App\Enums\StatusPendaftaranKp;
use App\Traits\RecordsKpActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class PendaftaranKp extends Model
{
    use RecordsKpActivity;

    protected $table = 'pendaftaran_kps';

    protected $fillable = [
        'kp_case_id',
        'pengajuan_mitra_kp_id',
        'sks_lulus',
        'jenis_bidang',
        'status',
        'catatan_penolakan',
    ];

    protected $casts = [
        'status' => StatusPendaftaranKp::class,
    ];

    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function pengajuanMitraKp(): BelongsTo
    {
        return $this->belongsTo(PengajuanMitraKp::class, 'pengajuan_mitra_kp_id');
    }

    public function canBeEdited(): bool
    {
        return $this->status === StatusPendaftaranKp::GAGAL_VERIFIKASI;
    }

    public function canBeDeleted(): bool
    {
        return $this->status !== StatusPendaftaranKp::LOLOS_VERIFIKASI;
    }

    public function isLolosVerifikasi(): bool
    {
        return $this->status === StatusPendaftaranKp::LOLOS_VERIFIKASI;
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $term = '%' . $search . '%';

                $q->where('sks_lulus', 'like', $term)
                    ->orWhere('catatan_penolakan', 'like', $term)

                    ->orWhereHas('pengajuanMitraKp', function ($sq) use ($term) {
                        $sq->where('nama_mitra', 'like', $term)
                            ->orWhere('alamat_mitra', 'like', $term);
                    })

                    ->orWhereHas('kpCase.mahasiswa', function ($sq) use ($term) {
                        $sq->where('nama', 'like', $term)
                            ->orWhere('nim', 'like', $term);
                    })

                    ->orWhereHas('kpCase.periode', function ($sq) use ($term) {
                        $sq->where('semester', 'like', $term)
                            ->orWhere('tahun_akademik', 'like', $term);
                    });
            });
        });

        $query->when($filters['status'] ?? null, function ($query, $status) {
            if ($status !== '' && $status !== null) {
                $query->where('status', $status);
            }
        });

        $query->when($filters['semester'] ?? null, function ($query, $semester) {
            if ($semester !== '' && $semester !== null) {
                $query->whereHas('kpCase.periode', fn($q) => $q->where('semester', $semester));
            }
        });

        $query->when($filters['tahun_akademik'] ?? null, function ($query, $tahun_akademik) {
            if ($tahun_akademik !== '' && $tahun_akademik !== null) {
                $query->whereHas('kpCase.periode', fn($q) => $q->where('tahun_akademik', $tahun_akademik));
            }
        });
    }
}
