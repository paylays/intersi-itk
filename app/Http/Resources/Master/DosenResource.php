<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'nama_dosen'       => $this->nama_dosen, 
            'nip'              => $this->nip,
            'prodi'            => $this->prodi,
            'asal_instansi'    => $this->asal_instansi,
            'is_eksternal'     => !empty($this->asal_instansi) && $this->asal_instansi !== '-', 
            'jabatan_akademik' => $this->jabatan_akademik,
            'email'            => $this->user ? $this->user->email : null,
            'user'             => $this->whenLoaded('user', function () {
                return [
                    'id'       => $this->user->id,
                    'roles'    => $this->user->roles->map(fn($role)               => [
                        'id'   => $role->id,
                        'name' => $role->name
                    ]),
                ];
            }),
            'created_at'       => $this->created_at?->toISOString(),
            'updated_at'       => $this->updated_at?->toISOString(),
        ];
    }
}
