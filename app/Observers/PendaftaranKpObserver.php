<?php

namespace App\Observers;

use App\Enums\StatusPendaftaranKp;
use App\Models\PendaftaranKp;
use App\Services\Notification\NotificationService;

class PendaftaranKpObserver
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function created(PendaftaranKp $pendaftaranKp): void
    {
        $this->notificationService->notify(
            'pendaftaran_kp', 
            'created', 
            $pendaftaranKp, 
            [
                'sks' => $pendaftaranKp->sks_lulus,
                'jenis_bidang' => $pendaftaranKp->jenis_bidang,
                'mitra' => $pendaftaranKp->pengajuanMitraKp?->nama_mitra,
                'alamat' => $pendaftaranKp->pengajuanMitraKp?->alamat_mitra,
            ]
        );
    }

    public function updated(PendaftaranKp $pendaftaranKp): void
    {
        $isResubmit = $pendaftaranKp->isDirty('status') 
                      && $pendaftaranKp->getOriginal('status') === StatusPendaftaranKp::GAGAL_VERIFIKASI
                      && $pendaftaranKp->status === StatusPendaftaranKp::MENUNGGU_VERIFIKASI;

        if ($isResubmit) {
            $this->notificationService->notify(
                'pendaftaran_kp', 
                'resubmitted', 
                $pendaftaranKp, 
                [
                    'sks_baru' => $pendaftaranKp->sks_lulus,
                    'jenis_bidang_baru' => $pendaftaranKp->jenis_bidang,
                    'mitra_baru' => $pendaftaranKp->pengajuanMitraKp?->nama_mitra,
                    'alamat_baru' => $pendaftaranKp->pengajuanMitraKp?->alamat_mitra,
                ]
            );
            return;
        }

        if ($pendaftaranKp->isDirty('status')) {
            $this->handleStatusChange($pendaftaranKp);
        }
        
        elseif ($pendaftaranKp->isDirty(['jenis_bidang', 'sks_lulus', 'pengajuan_mitra_kp_id', 'alamat_mitra'])) {
            $this->notificationService->notify(
                'pendaftaran_kp', 
                'updated', 
                $pendaftaranKp, 
                [
                    'sks_baru' => $pendaftaranKp->sks_lulus,
                    'jenis_bidang_baru' => $pendaftaranKp->jenis_bidang,
                    'mitra_baru' => $pendaftaranKp->pengajuanMitraKp?->nama_mitra,
                    'alamat_baru' => $pendaftaranKp->pengajuanMitraKp?->alamat_mitra,
                ]
            );
        }
    }

    private function handleStatusChange(PendaftaranKp $pendaftaranKp): void
    {
        $oldStatus = $pendaftaranKp->getOriginal('status');
        $newStatus = $pendaftaranKp->status;

        $metadata = [
            'status_lama' => $oldStatus instanceof StatusPendaftaranKp ? $oldStatus->value : $oldStatus,
            'status_baru' => $newStatus instanceof StatusPendaftaranKp ? $newStatus->value : $newStatus,
            'status' => $newStatus->label(),
            'note' => $pendaftaranKp->catatan_penolakan ?? '(tanpa catatan)',
            'mahasiswa_name' => $pendaftaranKp->kpCase?->mahasiswa?->user?->name ?? 'Mahasiswa'
        ];

        if ($newStatus === StatusPendaftaranKp::LOLOS_VERIFIKASI) {
            $this->notificationService->notify(
                'pendaftaran_kp', 
                'approved', 
                $pendaftaranKp, 
                $metadata
            );
        } 
        
        elseif ($newStatus === StatusPendaftaranKp::GAGAL_VERIFIKASI) {
            $this->notificationService->notify(
                'pendaftaran_kp', 
                'rejected', 
                $pendaftaranKp, 
                $metadata
            );
        }
        
        else {
            $this->notificationService->notify(
                'pendaftaran_kp', 
                'status_changed', 
                $pendaftaranKp, 
                $metadata
            );
        }
    }
}
