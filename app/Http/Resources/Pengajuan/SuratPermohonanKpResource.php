<?php

namespace App\Http\Resources\Pengajuan;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SuratPermohonanKpResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kp_case_id' => $this->kp_case_id,
            'pengajuan_mitra_kp_id' => $this->pengajuan_mitra_kp_id,
            'sks_lulus' => $this->sks_lulus,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'status_color' => $this->status->color(),
            'catatan_penolakan' => $this->catatan_penolakan,
            'is_active' => $this->is_active,
            'nomor_surat' => $this->nomor_surat,
            'nomor_surat_pengantar' => $this->nomor_surat_pengantar,
            'is_pengantar_requested' => $this->is_pengantar_requested,

            // Paths (using storage URL helpers if needed, but here we just pass the path)
            'form_kp001_path' => $this->form_kp001_path,
            'transkrip_nilai_path' => $this->transkrip_nilai_path,
            'proposal_kp_path' => $this->proposal_kp_path,
            'screenshot_persetujuan_mitra_path' => $this->screenshot_persetujuan_mitra_path,
            'surat_permohonan_kp_path' => $this->surat_permohonan_kp_path,
            'surat_pengantar_kp_path' => $this->surat_pengantar_kp_path,

            // Relations
            'kp_case' => $this->whenLoaded('kpCase'),
            'pengajuan_mitra_kp' => $this->whenLoaded('pengajuanMitraKp'),
            'mahasiswa' => $this->whenLoaded('kpCase', fn () => $this->kpCase->mahasiswa),
            'periode' => $this->whenLoaded('kpCase', fn () => $this->kpCase->periode),

            // Helpers
            'can_resubmit' => $this->canBeResubmitted(),
            'is_diterima' => $this->isDiterima(),
            'is_menunggu' => $this->isMenunggu(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
