<?php

namespace App\Observers;

use App\Enums\StatusPendaftaranSeminarHasilKp;
use App\Models\PendaftaranSeminarHasilKp;
use App\Services\Notification\NotificationService;

class PendaftaranSeminarHasilKpObserver
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function created(PendaftaranSeminarHasilKp $pendaftaranSeminarHasilKp): void
    {
        $isResubmit = PendaftaranSeminarHasilKp::where('kp_case_id', $pendaftaranSeminarHasilKp->kp_case_id)
            ->where('id', '!=', $pendaftaranSeminarHasilKp->id)
            ->where('is_active', false)
            ->where('status', StatusPendaftaranSeminarHasilKp::GAGAL_VERIFIKASI)
            ->exists();

        $action = $isResubmit ? 'resubmitted' : 'created';

        $this->notificationService->notify(
            'pendaftaran_seminar_hasil_kp',
            $action,
            $pendaftaranSeminarHasilKp,
            $this->buildMetadata($pendaftaranSeminarHasilKp)
        );
    }

    public function updated(PendaftaranSeminarHasilKp $pendaftaranSeminarHasilKp): void
    {
        if ($pendaftaranSeminarHasilKp->isDirty('status')) {
            $this->handleStatusChange($pendaftaranSeminarHasilKp);

            return;
        }

        if ($pendaftaranSeminarHasilKp->isDirty(['judul_kp', 'file_laporan_kp_path', 'form_kp002_path', 'form_kp003_path', 'form_kp004_path', 'form_kp007_path', 'surat_selesai_kp_path', 'sertifikat_selesai_kp_path', 'surat_publikasi_path', 'surat_orisinalitas_path'])) {
            $this->notificationService->notify(
                'pendaftaran_seminar_hasil_kp',
                'updated',
                $pendaftaranSeminarHasilKp,
                $this->buildMetadata($pendaftaranSeminarHasilKp)
            );
        }
    }

    private function handleStatusChange(PendaftaranSeminarHasilKp $pendaftaranSeminarHasilKp): void
    {
        $oldStatus = $pendaftaranSeminarHasilKp->getOriginal('status');
        $newStatus = $pendaftaranSeminarHasilKp->status;

        $metadata = array_merge($this->buildMetadata($pendaftaranSeminarHasilKp), [
            'status_lama' => $oldStatus instanceof StatusPendaftaranSeminarHasilKp ? $oldStatus->value : $oldStatus,
            'status_baru' => $newStatus instanceof StatusPendaftaranSeminarHasilKp ? $newStatus->value : $newStatus,
            'status' => $newStatus->label(),
            'note' => $pendaftaranSeminarHasilKp->catatan_penolakan ?? '(tanpa catatan)',
            'mahasiswa_name' => $pendaftaranSeminarHasilKp->kpCase?->mahasiswa?->user?->name ?? 'Mahasiswa',
        ]);

        if ($newStatus === StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI) {
            $this->notificationService->notify(
                'pendaftaran_seminar_hasil_kp',
                'approved',
                $pendaftaranSeminarHasilKp,
                $metadata
            );

            $this->notificationService->notify(
                'pendaftaran_seminar_hasil_kp',
                'approved_to_koorpro',
                $pendaftaranSeminarHasilKp,
                $metadata
            );

            return;
        }

        if ($newStatus === StatusPendaftaranSeminarHasilKp::GAGAL_VERIFIKASI) {
            $this->notificationService->notify(
                'pendaftaran_seminar_hasil_kp',
                'rejected',
                $pendaftaranSeminarHasilKp,
                $metadata
            );

            $this->notificationService->notify(
                'pendaftaran_seminar_hasil_kp',
                'rejected_to_koorpro',
                $pendaftaranSeminarHasilKp,
                $metadata
            );

            return;
        }

        $this->notificationService->notify(
            'pendaftaran_seminar_hasil_kp',
            'status_changed',
            $pendaftaranSeminarHasilKp,
            $metadata
        );
    }

    private function buildMetadata(PendaftaranSeminarHasilKp $pendaftaranSeminarHasilKp): array
    {
        return [
            'pendaftaran_id' => $pendaftaranSeminarHasilKp->id,
            'judul_kp' => $pendaftaranSeminarHasilKp->judul_kp,
            'mitra' => $pendaftaranSeminarHasilKp->kpCase?->finalPengajuanMitra?->nama_mitra ?? '-',
            'status' => $pendaftaranSeminarHasilKp->status instanceof StatusPendaftaranSeminarHasilKp
                ? $pendaftaranSeminarHasilKp->status->value
                : (string) $pendaftaranSeminarHasilKp->status,
            'has_laporan' => ! empty($pendaftaranSeminarHasilKp->file_laporan_kp_path),
            'has_form_kp002' => ! empty($pendaftaranSeminarHasilKp->form_kp002_path),
            'has_form_kp003' => ! empty($pendaftaranSeminarHasilKp->form_kp003_path),
            'has_form_kp004' => ! empty($pendaftaranSeminarHasilKp->form_kp004_path),
            'has_form_kp007' => ! empty($pendaftaranSeminarHasilKp->form_kp007_path),
            'has_surat_selesai' => ! empty($pendaftaranSeminarHasilKp->surat_selesai_kp_path),
            'has_sertifikat_selesai' => ! empty($pendaftaranSeminarHasilKp->sertifikat_selesai_kp_path),
            'has_surat_publikasi' => ! empty($pendaftaranSeminarHasilKp->surat_publikasi_path),
            'has_surat_orisinalitas' => ! empty($pendaftaranSeminarHasilKp->surat_orisinalitas_path),
        ];
    }
}
