<?php

namespace App\Observers;

use App\Models\LaporanKp;
use App\Models\ProposalKp;
use App\Services\Notification\NotificationService;

class VerifikasiLaporanObserver
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function created(LaporanKp $laporanKp): void
    {
        $this->notificationService->notify(
            'verifikasi_laporan',
            'created',
            $laporanKp,
            [
                'mahasiswa_name' => $laporanKp->kpCase?->mahasiswa?->user?->name ?? 'Mahasiswa'
            ]
        );
    }

    public function updated(LaporanKp $laporanKp): void
    {
        if ($laporanKp->isDirty('status_dosen') && $laporanKp->status_dosen === 'approved') {
            $this->notificationService->notify(
                'verifikasi_laporan',
                'approved_by_dosen',
                $laporanKp,
                [
                    'dosen_name' => $laporanKp->kpCase?->dosen?->user?->name ?? 'Dosen Pembimbing'
                ]
            );
        }

        if ($laporanKp->isDirty('status_koorpro') && $laporanKp->status_koorpro === 'approved') {
            $this->notificationService->notify(
                'verifikasi_laporan',
                'approved_by_koorpro',
                $laporanKp,
                [
                    'koorpro_name' => $laporanKp->kpCase?->periode?->koorpro?->user?->name ?? 'Koordinator Program Studi'
                ]
            );
        }
    }
}
