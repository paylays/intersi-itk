<?php

namespace App\Observers;

use App\Models\KpCase;
use App\Services\Notification\NotificationService;

class KpCaseObserver
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function updated(KpCase $kpCase): void
    {
        // Reserved for other future KpCase update events (e.g. status_kp changes, dll).
    }
}
