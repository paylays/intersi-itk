<?php

namespace App\Http\Resources;

use App\Enums\AssignmentStatus;
use App\Http\Resources\Master\MahasiswaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KpCaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status_kp' => $this->status_kp,
            'mitra_final' => [
                'id' => $this->final_pengajuan_mitra_kp_id,
                'nama_mitra' => $this->finalPengajuanMitra->nama_mitra ?? $this->mitra_final ?? '-',
                'alamat_mitra' => $this->finalPengajuanMitra->alamat_mitra ?? '-',
            ],
            'pengajuan_mitra_aktif' => $this->whenLoaded('pengajuanMitraAktif', function () {
                return $this->pengajuanMitraAktif ? [
                    'id' => $this->pengajuanMitraAktif->id,
                    'nama_mitra' => $this->pengajuanMitraAktif->nama_mitra,
                    'alamat_mitra' => $this->pengajuanMitraAktif->alamat_mitra,
                    'status_penerimaan' => $this->pengajuanMitraAktif->status_penerimaan,
                ] : null;
            }),
            'mahasiswa' => MahasiswaResource::make($this->mahasiswa)->resolve(),
            'dosen' => ($this->dosen && $this->assignment_status === AssignmentStatus::PUBLISHED) ? [
                'id' => $this->dosen->id,
                'nama_dosen' => $this->dosen->user->name ?? $this->dosen->nama_dosen,
                'photo' => $this->dosen->user->photo ?? null,
            ] : null,
            'periode' => [
                'id' => $this->periode->id,
                'semester' => $this->periode->semester,
                'tahun_akademik' => $this->periode->tahun_akademik,
                'status_periode' => $this->periode->status_periode,
            ],
        ];
    }
}
