<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProposalKp extends Model
{
    use HasFactory;

    protected $table = 'proposal_kps';

    protected $fillable = [
        'kp_case_id',
        'pengajuan_mitra_kp_id',
        'file_path',
        'status_dosen',
        'dosen_verified_at',
        'status_koorpro',
        'koorpro_verified_at',
        'is_active',
    ];

    protected $casts = [
        'dosen_verified_at'   => 'datetime',
        'koorpro_verified_at' => 'datetime',
        'is_active'           => 'boolean',
    ];

    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function pengajuanMitraKp(): BelongsTo
    {
        return $this->belongsTo(PengajuanMitraKp::class, 'pengajuan_mitra_kp_id');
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

    public function scopeProposalActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeProposalHistory($query)
    {
        return $query->where('is_active', false);
    }
}
