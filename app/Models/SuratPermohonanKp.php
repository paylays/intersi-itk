<?php

namespace App\Models;

use App\Enums\StatusSuratPermohonanKp;
use App\Traits\RecordsKpActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratPermohonanKp extends Model
{
    use RecordsKpActivity;

    protected $table = 'surat_permohonan_kps';

    protected $fillable = [
        'kp_case_id',
        'pengajuan_mitra_kp_id',
        'form_kp001_path',
        'transkrip_nilai_path',
        'proposal_kp_path',
        'screenshot_persetujuan_mitra_path',
        'status',
        'catatan_penolakan',
        'is_active',
        'nomor_surat',
        'surat_permohonan_kp_path',
        'nomor_surat_pengantar',
        'surat_pengantar_kp_path',
        'is_pengantar_requested',
    ];

    protected $casts = [
        'status' => StatusSuratPermohonanKp::class,
        'is_pengantar_requested' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function pengajuanMitraKp(): BelongsTo
    {
        return $this->belongsTo(PengajuanMitraKp::class, 'pengajuan_mitra_kp_id');
    }

    public function getMahasiswaAttribute()
    {
        return $this->kpCase?->mahasiswa;
    }

    public function getPeriodeAttribute()
    {
        return $this->kpCase?->periode;
    }

    public function getSksLulusAttribute()
    {
        return $this->kpCase?->pendaftaranKp?->sks_lulus;
    }

    public function canBeResubmitted(): bool
    {
        return $this->status === StatusSuratPermohonanKp::DITOLAK;
    }

    public function isDiterima(): bool
    {
        return $this->status === StatusSuratPermohonanKp::DITERIMA;
    }

    public function isMenunggu(): bool
    {
        return $this->status === StatusSuratPermohonanKp::MENUNGGU_VERIFIKASI;
    }

    public function getFilePathMap(): array
    {
        return [
            'transkrip' => $this->transkrip_nilai_path,
            'proposal' => $this->proposal_kp_path,
            'form_kp001' => $this->form_kp001_path,
            'screenshot' => $this->screenshot_persetujuan_mitra_path,
            'surat_permohonan' => $this->surat_permohonan_kp_path,
            'surat_pengantar' => $this->surat_pengantar_kp_path,
        ];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $term = '%'.$search.'%';

                $q->whereHas('pengajuanMitraKp', function ($sq) use ($term) {
                    $sq->where('nama_mitra', 'like', $term)
                        ->orWhere('alamat_mitra', 'like', $term);
                })
                    ->orWhereHas('kpCase.mahasiswa', function ($sq) use ($term) {
                        $sq->where('nama', 'like', $term)
                            ->orWhere('nim', 'like', $term);
                    })
                    ->orWhereHas('kpCase.dosen', function ($sq) use ($term) {
                        $sq->where('nama_dosen', 'like', $term);
                    });
            });
        });

        $query->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status)
        );

        $query->when($filters['tahun_akademik'] ?? null, function ($query, $tahun) {
            $query->whereHas('kpCase.periode', function ($q) use ($tahun) {
                $q->where('tahun_akademik', $tahun);
            });
        });

        $query->when($filters['semester'] ?? null, function ($query, $semester) {
            $query->whereHas('kpCase.periode', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
        });
    }
}
