<?php

namespace App\Http\Resources\Penilaian;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PenilaianDosenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'kp_case_id'        => $this->kp_case_id,
            'nilai_laporan_kp'  => $this->nilai_laporan_kp,
            'nilai_poster'      => $this->nilai_poster,
            'nilai_presentasi'  => $this->nilai_presentasi,
            'is_complete'       => $this->isComplete(),
            'nilai_akhir_dosen' => $this->nilai_akhir_dosen,
            'created_at'        => $this->created_at?->toISOString(),
            'updated_at'        => $this->updated_at?->toISOString(),
        ];
    }
}
