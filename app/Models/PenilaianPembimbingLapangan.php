<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianPembimbingLapangan extends Model
{
    protected $fillable = [
        'kp_case_id',
        'nama_pembimbing_lapangan',
        'nip_pembimbing_lapangan',
        'form_kp003_path',
        'form_kp003_signed_path',
        'nilai_laporan_kp',
        'nilai_kinerja',
    ];

    protected $casts = [
        'nilai_laporan_kp' => 'integer',
        'nilai_kinerja'    => 'integer',
    ];


    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function isComplete(): bool
    {
        return !is_null($this->nilai_laporan_kp)
            && !is_null($this->nilai_kinerja);
    }

    public function getNilaiAkhirPembimbingLapanganAttribute(): ?float
    {
        if (!$this->isComplete()) {
            return null;
        }

        return round(
            ($this->nilai_laporan_kp * 0.30) +
            ($this->nilai_kinerja     * 0.70),
            2
        );
    }
}
