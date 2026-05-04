<?php

namespace App\Http\Resources\Periode;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PeriodeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'tahun_akademik' => $this->tahun_akademik,
            'semester'       => $this->semester,
            'status_periode' => $this->status_periode,
            'is_active'      => $this->status_periode === \App\Enums\StatusPeriode::AKTIF,
            'name'           => $this->nama_periode ?? ($this->tahun_akademik . ' ' . $this->semester),
            'nama_periode'   => $this->nama_periode,
            'jadwal_kps'     => JadwalResource::collection($this->whenLoaded('jadwalKps')),
            'created_at'     => $this->created_at?->toISOString(),
            'updated_at'     => $this->updated_at?->toISOString(),
        ];
    }
}
