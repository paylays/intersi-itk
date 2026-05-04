<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class LaporanKpFormResource extends JsonResource
{
    public function toArray($request): array
    {
        $data = $this->resource;

        return [
            'kpCase'                  => $data['kpCase'],
            'laporan'                 => $data['laporan'] ? [
                'id'                  => $data['laporan']->id,
                'file_url'            => Storage::url($data['laporan']->file_path),
                'status_dosen'        => $data['laporan']->status_dosen,
                'status_koorpro'      => $data['laporan']->status_koorpro,
                'dosen_verified_at'   => $data['laporan']->dosen_verified_at,
                'koorpro_verified_at' => $data['laporan']->koorpro_verified_at,
            ] : null,
            'canUploadLaporan'         => $data['canUploadLaporan'],
            'uploadLaporanBlockReason' => $data['uploadLaporanBlockReason'],
            'dosenName'                => $data['dosenName'],
            'isLaporanApproved'        => $data['isLaporanApproved'],
            'laporanStatus'            => $data['laporanStatus'],
        ];
    }
}
