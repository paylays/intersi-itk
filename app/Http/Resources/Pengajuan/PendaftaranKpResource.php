<?php

namespace App\Http\Resources\Pengajuan;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PendaftaranKpResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'kp_case_id'            => $this->kp_case_id,
            'pengajuan_mitra_kp_id' => $this->pengajuan_mitra_kp_id,
            'sks_lulus'             => $this->sks_lulus,
            'jenis_bidang'          => $this->jenis_bidang,
            'nama_mitra'            => $this->pengajuanMitraKp?->nama_mitra,
            'alamat_mitra'          => $this->pengajuanMitraKp?->alamat_mitra,
            'status_penerimaan'     => $this->pengajuanMitraKp?->status_penerimaan,
            'status'                => $this->status->value,
            'status_label'          => $this->status->label(),
            'status_color'          => $this->status->color(),
            'catatan_penolakan'     => $this->catatan_penolakan,
            'can_edit'              => $this->canBeEdited(),
            'can_delete'            => $this->canBeDeleted(),
            'created_at'            => $this->created_at?->toISOString(),
            'updated_at'            => $this->updated_at?->toISOString(),
        ];
    }
}
