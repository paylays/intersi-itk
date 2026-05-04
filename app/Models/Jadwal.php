<?php

namespace App\Models;

use App\Enums\StatusPeriode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $table = 'jadwal_kps';

    protected $fillable = [
        'periode_id',
        'jenis_jadwal',
        'tgl_buka',
        'tgl_tutup',
        'status_jadwal',
    ];

    protected $casts = [
        'status_jadwal' => StatusPeriode::class,
        'tgl_buka' => 'date:Y-m-d',
        'tgl_tutup' => 'date:Y-m-d',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class);
    }

    public function isActive(): bool
    {
        if (! $this->tgl_buka || ! $this->tgl_tutup) {
            return false;
        }

        $now = now()->startOfDay();

        return $now->between($this->tgl_buka, $this->tgl_tutup)
                && $this->status_jadwal === StatusPeriode::AKTIF;
    }
}
