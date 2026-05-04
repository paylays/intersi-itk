<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengajuanMitraKp extends Model
{
    protected $table = 'pengajuan_mitra_kps';

    protected $fillable = [
        'kp_case_id',
        'nama_mitra',
        'alamat_mitra',
        'status_penerimaan',
    ];

    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function pendaftaranKp(): HasOne
    {
        return $this->hasOne(PendaftaranKp::class, 'pengajuan_mitra_kp_id');
    }

    public function proposalKp(): HasOne
    {
        return $this->hasOne(ProposalKp::class, 'pengajuan_mitra_kp_id');
    }

    public function suratPermohonanKp(): HasOne
    {
        return $this->hasOne(SuratPermohonanKp::class, 'pengajuan_mitra_kp_id');
    }


    public function isPending(): bool
    {
        return $this->status_penerimaan === 'pending';
    }

    public function isAccepted(): bool
    {
        return $this->status_penerimaan === 'accepted';
    }

    public function isRejected(): bool
    {
        return $this->status_penerimaan === 'rejected';
    }

    public function markAsAccepted(): void
    {
        $this->update(['status_penerimaan' => 'accepted']);
    }

    public function markAsRejected(): void
    {
        $this->update(['status_penerimaan' => 'rejected']);
    }
}
