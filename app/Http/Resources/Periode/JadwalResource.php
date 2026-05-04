<?php

namespace App\Http\Resources\Periode;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'periode_id'    => $this->periode_id,
            'jenis_jadwal'  => $this->jenis_jadwal,
            'tgl_buka'      => $this->tgl_buka ? $this->tgl_buka->format('Y-m-d') : null,
            'tgl_tutup'     => $this->tgl_tutup ? $this->tgl_tutup->format('Y-m-d') : null,
            'status_jadwal' => $this->status_jadwal,
            'is_active'     => $this->isActive(),
            'created_at'    => $this->created_at?->toISOString(),
            'updated_at'    => $this->updated_at?->toISOString(),
        ];
    }
}
