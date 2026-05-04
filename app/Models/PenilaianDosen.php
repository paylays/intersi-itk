<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianDosen extends Model
{
    protected $fillable = [
        'kp_case_id',
        'nilai_laporan_kp',
        'nilai_poster',
        'nilai_presentasi',
    ];

    protected $casts = [
        'nilai_laporan_kp'  => 'integer',
        'nilai_poster'      => 'integer',
        'nilai_presentasi'  => 'integer',
    ];

    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function isComplete(): bool
    {
        return !is_null($this->nilai_laporan_kp)
            && !is_null($this->nilai_poster)
            && !is_null($this->nilai_presentasi);
    }

    public function getNilaiAkhirDosenAttribute(): ?float
    {
        if (!$this->isComplete()) {
            return null;
        }

        return round(
            ($this->nilai_laporan_kp * 0.70) +
            ($this->nilai_poster     * 0.15) +
            ($this->nilai_presentasi * 0.15),
            2
        );
    }
}
