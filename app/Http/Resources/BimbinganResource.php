<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BimbinganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                          => $this->id,
            'kp_case_id'                  => $this->kp_case_id,
            'tanggal_bimbingan'           => $this->tanggal_bimbingan->format('Y-m-d'),
            'tanggal_bimbingan_formatted' => $this->tanggal_bimbingan->isoFormat('D MMMM YYYY'),
            'rangkuman'                   => $this->rangkuman,
            'keterangan'                  => $this->keterangan,
            'status'                      => $this->status->value,
            'status_label'                => $this->status->label(),
            'status_color'                => $this->status->color(),
            'can_edit'                    => $this->canBeEditedOrDeleted(),
            'can_delete'                  => $this->canBeEditedOrDeleted(),
            'created_at'                  => $this->created_at->toISOString(),
            'updated_at'                  => $this->updated_at->toISOString(),
        ];
    }
}