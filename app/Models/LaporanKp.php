<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LaporanKp extends Model
{
    use HasFactory;

    protected $table = 'laporan_kps';

    protected $fillable = [
        'kp_case_id',
        'file_path',
        'status_dosen',
        'dosen_verified_at',
        'status_koorpro',
        'koorpro_verified_at',
    ];

    protected $casts = [
        'dosen_verified_at'   => 'datetime',
        'koorpro_verified_at' => 'datetime',
    ];

    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function isApprovedByDosen(): bool
    {
        return $this->status_dosen === 'approved';
    }

    public function isApprovedByKoorpro(): bool
    {
        return $this->status_koorpro === 'approved';
    }

    public function isFullyApproved(): bool
    {
        return $this->isApprovedByDosen() && $this->isApprovedByKoorpro();
    }

    public function isPending(): bool
    {
        return $this->status_dosen === 'pending' || $this->status_koorpro === 'pending';
    }

    public function toFormattedArray(): array
    {
        return [
            'id'                  => $this->id,
            'file_path'           => $this->file_path,
            'file_url'            => Storage::url($this->file_path),
            'created_at'          => $this->created_at,
            'updated_at'          => $this->updated_at,
            'status_dosen'        => $this->status_dosen,
            'status_koorpro'      => $this->status_koorpro,
            'dosen_verified_at'   => $this->dosen_verified_at,
            'koorpro_verified_at' => $this->koorpro_verified_at,
        ];
    }
}
