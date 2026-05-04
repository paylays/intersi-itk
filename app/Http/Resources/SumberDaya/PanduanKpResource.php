<?php

namespace App\Http\Resources\SumberDaya;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PanduanKpResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'judul'        => $this->judul,
            'file_path'    => $this->file_path,
            'file_url'     => $this->file_path ? Storage::url($this->file_path) : null,
            'status'       => $this->status?->value ?? $this->status,
            'status_label' => $this->status?->label() ?? ucfirst((string) $this->status),
            'published_at' => $this->published_at?->toISOString(),
            'creator'      => $this->whenLoaded('creator', function () {
                return [
                    'id'   => $this->creator?->id,
                    'name' => $this->creator?->name,
                ];
            }),
            'created_at'   => $this->created_at?->toISOString(),
            'updated_at'   => $this->updated_at?->toISOString(),
        ];
    }
}
