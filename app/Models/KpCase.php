<?php

namespace App\Models;

use App\Enums\AssignmentStatus;
use App\Enums\StatusKp;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpCase extends Model
{
    protected $fillable = [
        'periode_id',
        'mahasiswa_id',
        'dosen_id',
        'final_pengajuan_mitra_kp_id',
        'mitra_final',
        'status_kp',
        'nilai_akhir_kp',
        'is_finalized',
        'is_konversi_magang',
        'finalized_at',
        'konversi_magang_at',
        'konversi_magang_note',
        'konversi_magang_by_user_id',
        'assignment_status',
        'published_at',
    ];

    protected $casts = [
        'status_kp'         => StatusKp::class,
        'nilai_akhir_kp'    => 'float',
        'is_finalized'      => 'boolean',
        'is_konversi_magang' => 'boolean',
        'finalized_at'      => 'datetime',
        'konversi_magang_at' => 'datetime',
        'assignment_status' => AssignmentStatus::class,
        'published_at'      => 'datetime',
    ];


    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    public function pendaftaranKp(): HasOne
    {
        return $this->hasOne(PendaftaranKp::class, 'kp_case_id');
    }

    public function pengajuanMitraKps(): HasMany
    {
        return $this->hasMany(PengajuanMitraKp::class, 'kp_case_id')->latest();
    }

    public function pengajuanMitraAktif(): HasOne
    {
        return $this->hasOne(PengajuanMitraKp::class, 'kp_case_id')
            ->where('status_penerimaan', 'pending')
            ->latest();
    }

    public function finalPengajuanMitra(): BelongsTo
    {
        return $this->belongsTo(PengajuanMitraKp::class, 'final_pengajuan_mitra_kp_id');
    }

    public function proposalKp(): HasOne
    {
        return $this->hasOne(ProposalKp::class, 'kp_case_id')->where('is_active', true);
    }

    public function suratPermohonanKp(): HasMany
    {
        return $this->hasMany(SuratPermohonanKp::class, 'kp_case_id')->latest();
    }

    public function activeSuratPermohonanKp(): HasOne
    {
        return $this->hasOne(SuratPermohonanKp::class, 'kp_case_id')
            ->where('is_active', true)
            ->latest();
    }

    public function laporanKp(): HasOne
    {
        return $this->hasOne(LaporanKp::class, 'kp_case_id');
    }

    public function bimbingans(): HasMany
    {
        return $this->hasMany(Bimbingan::class, 'kp_case_id')->latest('tanggal_bimbingan');
    }

    public function pendaftaranSeminarHasilKp(): HasOne
    {
        return $this->hasOne(PendaftaranSeminarHasilKp::class, 'kp_case_id')
            ->where('is_active', true)
            ->latest();
    }

    public function kpActivity(): HasMany
    {
        return $this->hasMany(KpActivity::class, 'kp_case_id')->latest();
    }

    public function penilaianPembimbingLapangan(): HasOne
    {
        return $this->hasOne(PenilaianPembimbingLapangan::class, 'kp_case_id');
    }

    public function penilaianDosen(): HasOne
    {
        return $this->hasOne(PenilaianDosen::class, 'kp_case_id');
    }

    public function konversiBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'konversi_magang_by_user_id');
    }

    // ========== BUSINESS LOGIC ==========

    public function isLulusKp(): bool
    {
        return $this->status_kp === StatusKp::LULUS_KP;
    }

    public function isTidakLulusKp(): bool
    {
        return $this->status_kp === StatusKp::TIDAK_LULUS_KP;
    }

    public function hasDosen(): bool
    {
        return $this->dosen_id !== null;
    }

    public function isAssignmentPublished(): bool
    
    {
        return $this->assignment_status === AssignmentStatus::PUBLISHED;
    }

    public function hasMitraFinal(): bool
    {
        return $this->final_pengajuan_mitra_kp_id !== null;
    }

    public function canChangeDosen(): bool
    {
        return $this->status_kp !== StatusKp::LULUS_KP;
    }

    public function isFinalized(): bool
    {
        return (bool) $this->is_finalized;
    }

    public function isKonversiMagang(): bool
    {
        return (bool) $this->is_konversi_magang;
    }

    public function canInputPenilaian(): bool
    {
        return !$this->isFinalized();
    }

    public function resolveStatusKpFromFinalScore(float $nilaiAkhirKp): StatusKp
    {
        return $nilaiAkhirKp >= 51
            ? StatusKp::LULUS_KP
            : StatusKp::TIDAK_LULUS_KP;
    }
}
