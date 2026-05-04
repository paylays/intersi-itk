<?php

namespace App\Http\Resources\SumberDaya;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KatalogKpResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'kp_case_id'     => $this->kp_case_id,
            'mahasiswa_id'   => $this->whenLoaded('kpCase') ? $this->kpCase->mahasiswa_id : null,
            'nama_mahasiswa' => $this->whenLoaded('kpCase') ? $this->kpCase->mahasiswa->nama ?? '-' : '-',
            'nim'            => $this->whenLoaded('kpCase') ? $this->kpCase->mahasiswa->nim ?? '-' : '-',
            'mitra_kp'       => $this->whenLoaded('kpCase') ? ($this->kpCase->finalPengajuanMitra->nama_mitra ?? $this->kpCase->mitra_final) ?? '-' : '-',
            'judul_kp'       => $this->whenLoaded('kpCase') ? $this->kpCase->pendaftaranSeminarHasilKp->judul_kp ?? '-' : '-',
            'jenis_bidang'   => $this->whenLoaded('kpCase') ? $this->kpCase->pendaftaranKp->jenis_bidang ?? '-' : '-',
            'status'         => $this->status?->value ?? $this->status,
            'status_label'   => $this->status?->label() ?? ucfirst((string) $this->status),
            'synced_at'      => $this->synced_at?->toISOString(),
            'created_at'     => $this->created_at?->toISOString(),
            'updated_at'     => $this->updated_at?->toISOString(),
        ];
    }
}
