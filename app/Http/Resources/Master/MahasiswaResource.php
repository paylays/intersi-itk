<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'nama'             => $this->nama,
            'nim'              => $this->nim,
            'nomor_telepon'    => $this->nomor_telepon,
            'email'            => $this->user ? $this->user->email : null, 
            'user'             => $this->whenLoaded('user', function () {
                return [
                    'id'       => $this->user->id,
                    'name'     => $this->user->name,
                    'email'    => $this->user->email,
                    'username' => $this->user->username,
                    'photo'    => $this->user->photo,
                    'roles'    => $this->user->roles->map(fn($role)=> [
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
