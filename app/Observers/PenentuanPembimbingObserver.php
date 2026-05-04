<?php

namespace App\Observers;

use App\Enums\AssignmentStatus;
use App\Models\KpCase;
use App\Services\Notification\NotificationService;
use Illuminate\Support\Facades\Log;

class PenentuanPembimbingObserver
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function updated(KpCase $kpCase): void
    {
        $justPublished = 
            $kpCase->wasChanged('assignment_status')
            && $kpCase->assignment_status === AssignmentStatus::PUBLISHED
            && $kpCase->getOriginal('assignment_status') !== AssignmentStatus::PUBLISHED->value;

        if (!$justPublished) {
            return;
        }
            
        if (blank($kpCase->dosen_id)) {
            Log::warning("KpCase #{$kpCase->id} dipublish tanpa dosen_id.");
            return;
        }

        $this->handleDosenAssignment($kpCase);
    }

    private function handleDosenAssignment(KpCase $kpCase): void
    {
        $dosenId = $kpCase->dosen_id;
        $dosenName = $kpCase->dosen?->user?->name ?? 'Dosen';

        $this->notificationService->notify(
            'penentuan_pembimbing',
            'assigned',
            $kpCase,
            [
                'dosen_id' => $dosenId,
                'dosen_name' => $dosenName,
            ]
        );

        if ($dosenId) {
            $this->notificationService->notifyOrUpdate(
                'penentuan_pembimbing',
                'assigned_to_dosen', 
                $kpCase,
                ['dosen_id' => $dosenId],
                [ 
                    'dosen_id' => $dosenId,
                    'dosen_name' => $dosenName,
                    'target_role' => 'dosen',
                    'mahasiswa_name' => $kpCase->mahasiswa?->user?->name ?? 'Mahasiswa',
                ]
            );
            
            $this->notificationService->notify(
                'penentuan_pembimbing',
                'assigned_to_koorpro',
                $kpCase,
                [
                    'dosen_id' => $dosenId,
                    'dosen_name' => $dosenName,
                    'mahasiswa_name' => $kpCase->mahasiswa?->user?->name ?? 'Mahasiswa',
                ]
            );
        }
    }
}
