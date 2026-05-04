<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KpActivityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $timestamp = $this->shouldUseUpdatedAt() 
            ? $this->updated_at 
            : $this->created_at;

        return [
            'id'             => $this->id,
            'activity_type'  => $this->activity_type,
            'action'         => $this->action,
            'description'    => $this->description,
            'metadata'       => $this->metadata,
            'actor_name'     => $this->user ? $this->user->name : 'Sistem',
            'actor_photo'    => $this->user ? $this->user->photo : null,
            'status_color'   => $this->mapColor($this->status_color),
            'is_read'        => (bool) $this->is_read,
            'read_at'        => $this->read_at,
            'formatted_time' => $timestamp->format('H:i'),
            'formatted_date' => $timestamp->translatedFormat('d F Y'),
            'time_ago'       => $this->created_at->diffForHumans(),
        ];
    }

    private function shouldUseUpdatedAt(): bool
    {
        $updateableActivities = [
            'penentuan_pembimbing',
        ];

        return in_array($this->activity_type, $updateableActivities);
    }

    private function mapColor($color): string
    {
        return match ($color) {
            'blue'   => 'primary',
            'green'  => 'success',
            'red'    => 'danger',
            'yellow' => 'warning',
            default  => 'primary',
        };
    }
}
