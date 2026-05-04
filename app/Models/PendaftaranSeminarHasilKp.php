<?php

namespace App\Models;

use App\Enums\StatusPendaftaranSeminarHasilKp;
use App\Traits\RecordsKpActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranSeminarHasilKp extends Model
{
    use RecordsKpActivity;

    protected $table = 'pendaftaran_seminar_hasil_kps';

    protected $fillable = [
        'kp_case_id',
        'judul_kp',
        'file_laporan_kp_path',
        'form_kp002_path',
        'form_kp003_path',
        'form_kp004_path',
        'form_kp007_path',
        'surat_selesai_kp_path',
        'sertifikat_selesai_kp_path',
        'surat_publikasi_path',
        'surat_orisinalitas_path',
        'status',
        'catatan_penolakan',
        'is_active',
    ];

    protected $casts = [
        'status' => StatusPendaftaranSeminarHasilKp::class,
        'is_active' => 'boolean',
    ];

    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function canBeEdited(): bool
    {
        return $this->status === StatusPendaftaranSeminarHasilKp::GAGAL_VERIFIKASI;
    }

    public function canBeDeleted(): bool
    {
        return $this->status !== StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI;
    }

    public function isLolosVerifikasi(): bool
    {
        return $this->status === StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI;
    }

    public function getFilePathMap(): array
    {
        return [
            'laporan' => $this->file_laporan_kp_path,
            'form_kp002' => $this->form_kp002_path,
            'form_kp003' => $this->form_kp003_path,
            'form_kp004' => $this->form_kp004_path,
            'form_kp007' => $this->form_kp007_path,
            'surat_publikasi' => $this->surat_publikasi_path,
            'surat_orisinalitas' => $this->surat_orisinalitas_path,
            'surat_selesai' => $this->surat_selesai_kp_path,
            'sertifikat_selesai' => $this->sertifikat_selesai_kp_path,
        ];
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $term = '%'.$search.'%';

                $q->where('judul_kp', 'like', $term)
                    ->orWhere('catatan_penolakan', 'like', $term)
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
                $query->whereHas('kpCase.periode', fn ($q) => $q->where('semester', $semester));
            }
        });

        $query->when($filters['tahun_akademik'] ?? null, function ($query, $tahunAkademik) {
            if ($tahunAkademik !== '' && $tahunAkademik !== null) {
                $query->whereHas('kpCase.periode', fn ($q) => $q->where('tahun_akademik', $tahunAkademik));
            }
        });
    }
}
