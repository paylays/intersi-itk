<?php

namespace App\Http\Resources\Pengajuan;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PendaftaranSeminarHasilKpResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                         => $this->id,
            'kp_case_id'                 => $this->kp_case_id,
            'judul_kp'                   => $this->judul_kp,
            'file_laporan_kp_path'       => $this->file_laporan_kp_path,
            'form_kp002_path'            => $this->form_kp002_path,
            'form_kp003_path'            => $this->form_kp003_path,
            'form_kp004_path'            => $this->form_kp004_path,
            'form_kp007_path'            => $this->form_kp007_path,
            'surat_selesai_kp_path'      => $this->surat_selesai_kp_path,
            'sertifikat_selesai_kp_path' => $this->sertifikat_selesai_kp_path,
            'surat_publikasi_path'       => $this->surat_publikasi_path,
            'surat_orisinalitas_path'    => $this->surat_orisinalitas_path,
            'status'                     => $this->status->value,
            'status_label'               => $this->status->label(),
            'status_color'               => $this->status->color(),
            'catatan_penolakan'          => $this->catatan_penolakan,
            'is_active'                  => (bool) $this->is_active,
            'can_edit'                   => $this->canBeEdited(),
            'can_delete'                 => $this->canBeDeleted(),
            'created_at'                 => $this->created_at?->toISOString(),
            'updated_at'                 => $this->updated_at?->toISOString(),
        ];
    }
}
