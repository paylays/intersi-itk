<?php

namespace App\Services\SumberDaya;

use App\Enums\StatusPanduanKp;
use App\Models\PanduanKp;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PanduanKpService
{
    public function create(array $data): PanduanKp
    {
        return DB::transaction(function () use ($data) {
            $payload = $this->buildPayload($data);
            $payload['created_by'] = Auth::id();
            $payload['published_at'] = $this->resolvePublishedAt($payload['status']);

            if (($data['file'] ?? null) instanceof UploadedFile) {
                $payload['file_path'] = $data['file']->store('panduan-kp', 'public');
            }

            return PanduanKp::create($payload);
        });
    }

    public function update(PanduanKp $panduanKp, array $data): PanduanKp
    {
        return DB::transaction(function () use ($panduanKp, $data) {
            $payload = $this->buildPayload($data);

            if (($data['file'] ?? null) instanceof UploadedFile) {
                if ($panduanKp->file_path) {
                    Storage::disk('public')->delete($panduanKp->file_path);
                }

                $payload['file_path'] = $data['file']->store('panduan-kp', 'public');
            }

            if ($payload['status'] === StatusPanduanKp::PUBLISHED->value && !$panduanKp->published_at) {
                $payload['published_at'] = now();
            }

            if ($payload['status'] !== StatusPanduanKp::PUBLISHED->value) {
                $payload['published_at'] = null;
            }

            $panduanKp->update($payload);

            return $panduanKp->fresh();
        });
    }

    public function delete(PanduanKp $panduanKp): bool
    {
        return DB::transaction(function () use ($panduanKp) {
            if ($panduanKp->file_path) {
                Storage::disk('public')->delete($panduanKp->file_path);
            }

            return $panduanKp->delete();
        });
    }

    private function buildPayload(array $data): array
    {
        return [
            'judul' => $data['judul'],
            'status' => $data['status'],
        ];
    }

    private function resolvePublishedAt(string $status)
    {
        return $status === StatusPanduanKp::PUBLISHED->value ? now() : null;
    }
}
