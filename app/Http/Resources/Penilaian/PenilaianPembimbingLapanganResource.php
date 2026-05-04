<?php

namespace App\Http\Resources\Penilaian;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PenilaianPembimbingLapanganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                              => $this->id,
            'kp_case_id'                      => $this->kp_case_id,
            'nama_pembimbing_lapangan'        => $this->nama_pembimbing_lapangan,
            'nip_pembimbing_lapangan'         => $this->nip_pembimbing_lapangan,
            'nilai_laporan_kp'                => $this->nilai_laporan_kp,
            'nilai_kinerja'                   => $this->nilai_kinerja,
            'is_complete'                     => $this->isComplete(),
            'nilai_akhir_pembimbing_lapangan' => $this->nilai_akhir_pembimbing_lapangan,
            'created_at'                      => $this->created_at?->toISOString(),
            'updated_at'                      => $this->updated_at?->toISOString(),
        ];
    }
}
