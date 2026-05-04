<?php

namespace App\Models;

use App\Enums\StatusBimbingan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bimbingan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kp_case_id',
        'tanggal_bimbingan',
        'rangkuman',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'tanggal_bimbingan' => 'date',
        'status' => StatusBimbingan::class,
    ];

    public function kpCase(): BelongsTo
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function isDisetujui(): bool
    {
        return $this->status === StatusBimbingan::DISETUJUI;
    }

    public function canBeEditedOrDeleted(): bool
    {
        return $this->status === StatusBimbingan::MENUNGGU_PERSETUJUAN;
    }
}