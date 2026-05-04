<?php

namespace App\Observers;

use App\Enums\StatusSuratPermohonanKp;
use App\Models\SuratPermohonanKp;
use App\Services\Notification\NotificationService;

class SuratPermohonanKpObserver
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function created(SuratPermohonanKp $suratPermohonanKp): void
    {
        $isResubmit = SuratPermohonanKp::where('kp_case_id', $suratPermohonanKp->kp_case_id)
            ->where('id', '!=', $suratPermohonanKp->id)
            ->where('is_active', false)
            ->where('status', StatusSuratPermohonanKp::DITOLAK)
            ->exists();

        $action = $isResubmit ? 'resubmitted' : 'created';

        $this->notificationService->notify(
            'pengajuan_surat_permohonan_kp',
            $action,
            $suratPermohonanKp,
            $this->buildMetadata($suratPermohonanKp)
        );

        // Notifikasi jika sekaligus meminta surat pengantar
        if ($suratPermohonanKp->is_pengantar_requested) {
            $this->notificationService->notify(
                'pengajuan_surat_pengantar_kp',
                'created',
                $suratPermohonanKp,
                $this->buildMetadata($suratPermohonanKp)
            );
        }
    }

    public function updated(SuratPermohonanKp $suratPermohonanKp): void
    {
        if ($suratPermohonanKp->isDirty('status') &&
            $suratPermohonanKp->getOriginal('status') === StatusSuratPermohonanKp::DITOLAK &&
            $suratPermohonanKp->status === StatusSuratPermohonanKp::MENUNGGU_VERIFIKASI
        ) {
            $this->notificationService->notify(
                'pengajuan_surat_permohonan_kp',
                'resubmitted',
                $suratPermohonanKp,
                $this->buildMetadata($suratPermohonanKp)
            );
            return;
        }

        // Notifikasi jika mahasiswa baru saja meminta surat pengantar (lewat update)
        if ($suratPermohonanKp->isDirty('is_pengantar_requested') &&
            $suratPermohonanKp->is_pengantar_requested
        ) {
            $this->notificationService->notify(
                'pengajuan_surat_pengantar_kp',
                'created',
                $suratPermohonanKp,
                $this->buildMetadata($suratPermohonanKp)
            );
        }

        if ($suratPermohonanKp->isDirty('status')) {
            $this->handleStatusChange($suratPermohonanKp);
        }
    }

    private function handleStatusChange(SuratPermohonanKp $suratPermohonanKp): void
    {
        $newStatus = $suratPermohonanKp->status;

        $metadata = array_merge($this->buildMetadata($suratPermohonanKp), [
            'note'           => $suratPermohonanKp->catatan_penolakan ?? '(tanpa catatan)',
            'mahasiswa_name' => $suratPermohonanKp->kpCase?->mahasiswa?->user?->name ?? 'Mahasiswa',
        ]);

        if ($newStatus === StatusSuratPermohonanKp::DITERIMA) {
            $this->notificationService->notify(
                'pengajuan_surat_permohonan_kp',
                'approved',
                $suratPermohonanKp,
                $metadata
            );
        } elseif ($newStatus === StatusSuratPermohonanKp::DITOLAK) {
            $this->notificationService->notify(
                'pengajuan_surat_permohonan_kp',
                'rejected',
                $suratPermohonanKp,
                $metadata
            );
        }
    }

    private function buildMetadata(SuratPermohonanKp $suratPermohonanKp): array
    {
        $suratPermohonanKp->loadMissing('pengajuanMitraKp');

        return [
            'surat_id'       => $suratPermohonanKp->id,
            'is_active'      => (bool) $suratPermohonanKp->is_active,
            'mitra'          => $suratPermohonanKp->pengajuanMitraKp?->nama_mitra ?? '-',
            'status'         => $suratPermohonanKp->status instanceof StatusSuratPermohonanKp
                                    ? $suratPermohonanKp->status->value
                                    : $suratPermohonanKp->status,
            'has_transkrip'  => !empty($suratPermohonanKp->transkrip_nilai_path),
            'has_proposal'   => !empty($suratPermohonanKp->proposal_kp_path),
            'has_form'       => !empty($suratPermohonanKp->form_kp001_path),
            'has_screenshot' => !empty($suratPermohonanKp->screenshot_persetujuan_mitra_path),
        ];
    }
}
