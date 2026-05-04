<?php

namespace App\Traits;

use App\Models\KpActivity;
use Illuminate\Support\Facades\Auth;

trait RecordsKpActivity
{
    public function recordActivity(string $type, string $action, string $description, array $metadata = [], string $color = 'blue')
    {
        $kpCaseId = $this->kp_case_id ?? $this->kpCase?->id;

        if (!$kpCaseId) {
            return;
        }

        KpActivity::create([
            'kp_case_id' => $kpCaseId,
            'user_id' => Auth::id(),
            'activity_type' => $type,
            'action' => $action,
            'description' => $description,
            'metadata' => $metadata,
            'status_color' => $color,
        ]);
    }
}
