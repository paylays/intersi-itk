<?php

namespace App\Observers;

use App\Models\ProposalKp;
use App\Services\Notification\NotificationService;

class VerifikasiProposalObserver
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function created(ProposalKp $proposalKp): void
    {
        $this->notificationService->notify(
            'verifikasi_proposal',
            'created',
            $proposalKp,
            [
                'mahasiswa_name' => $proposalKp->kpCase?->mahasiswa?->user?->name ?? 'Mahasiswa'
            ]
        );
    }

    public function updated(ProposalKp $proposalKp): void
    {
        if ($proposalKp->isDirty('status_dosen') && $proposalKp->status_dosen === 'approved') {
            $this->notificationService->notify(
                'verifikasi_proposal',
                'approved_by_dosen',
                $proposalKp,
                [
                    'dosen_name' => $proposalKp->kpCase?->dosen?->user?->name ?? 'Dosen Pembimbing'
                ]
            );
        }

        if ($proposalKp->isDirty('status_koorpro') && $proposalKp->status_koorpro === 'approved') {
            $this->notificationService->notify(
                'verifikasi_proposal',
                'approved_by_koorpro',
                $proposalKp,
                [
                    'koorpro_name' => $proposalKp->kpCase?->periode?->koorpro?->user?->name ?? 'Koordinator Program Studi'
                ]
            );
        }
    }
}
