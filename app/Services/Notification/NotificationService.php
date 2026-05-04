<?php

namespace App\Services\Notification;

use App\Http\Resources\KpActivityResource;
use App\Models\KpActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    protected array $templates = [
        'pendaftaran_kp' => [
            'created' => [
                'description' => 'Telah mendaftar Kerja Praktik',
                'color' => 'blue',
            ],
            'resubmitted' => [
                'description' => 'Telah mendaftar ulang Kerja Praktik (Revisi)',
                'color' => 'blue',
            ],
            'approved' => [
                'description' => 'Telah menyetujui Pendaftaran Kerja Praktik Anda',
                'color' => 'green',
            ],

            'rejected' => [
                'description' => 'Telah memberikan revisi Pendaftaran Kerja Praktik Anda: :note',
                'color' => 'red',
            ],
            'updated' => [
                'description' => 'Telah memperbarui data Pendaftaran Kerja Praktik',
                'color' => 'blue',
            ],
            'status_changed' => [
                'description' => 'Status pendaftaran diperbarui menjadi :status',
                'color' => 'yellow',
            ],
        ],

        'penentuan_pembimbing' => [
            'assigned' => [
                'description' => 'Telah menetapkan :dosen_name sebagai Dosen Pembimbing Kerja Praktik Anda',
                'color' => 'green',
            ],
            'assigned_to_dosen' => [
                'description' => 'Telah menetapkan :mahasiswa_name sebagai mahasiswa bimbingan Anda',
                'color' => 'blue',
            ],
            'assigned_to_koorpro' => [
                'description' => 'Telah menetapkan :dosen_name sebagai Dosen Pembimbing Kerja Praktik',
                'color' => 'green',
            ],
        ],

        'verifikasi_proposal' => [
            'created' => [
                'description' => 'Telah mengajukan persetujuan Proposal KP',
                'color' => 'blue',
            ],
            'approved_by_dosen' => [
                'description' => 'Telah menyetujui Proposal KP Anda',
                'color' => 'green',
            ],
            'approved_by_koorpro' => [
                'description' => 'Telah menyetujui Proposal KP Anda',
                'color' => 'green',
            ],
        ],

        'pengajuan_surat_permohonan_kp' => [
            'created' => [
                'description' => 'Telah mengajukan Surat Permohonan KP',
                'color' => 'blue',
            ],
            'rejected' => [
                'description' => 'Telah memberikan revisi Pengajuan Surat Permohonan KP Anda: :note',
                'color' => 'red',
            ],
            'resubmitted' => [
                'description' => 'Telah mengajukan ulang Surat Permohonan KP (Revisi)',
                'color' => 'blue',
            ],
            'approved' => [
                'description' => 'Telah menyetujui Pengajuan Surat Permohonan KP Anda',
                'color' => 'green',
            ],
            'updated' => [
                'description' => 'Telah memperbarui data Pengajuan Surat Permohonan KP',
                'color' => 'blue',
            ],
            'status_changed' => [
                'description' => 'Status pengajuan surat permohonan diperbarui menjadi :status',
                'color' => 'yellow',
            ],
        ],

        'pengajuan_surat_pengantar_kp' => [
            'created' => [
                'description' => 'Telah mengajukan Surat Pengantar KP',
                'color' => 'blue',
            ],
        ],

        'verifikasi_laporan' => [
            'created' => [
                'description' => 'Telah mengajukan persetujuan Laporan KP',
                'color' => 'blue',
            ],
            'approved_by_dosen' => [
                'description' => 'Telah menyetujui Laporan KP Anda',
                'color' => 'green',
            ],
            'approved_by_koorpro' => [
                'description' => 'Telah menyetujui Laporan KP Anda',
                'color' => 'green',
            ],
        ],

        'pendaftaran_seminar_hasil_kp' => [
            'created' => [
                'description' => 'Telah mendaftar Seminar Hasil KP',
                'color' => 'blue',
            ],
            'resubmitted' => [
                'description' => 'Telah mendaftar ulang Seminar Hasil KP (Revisi)',
                'color' => 'blue',
            ],
            'approved' => [
                'description' => 'Telah menyetujui Pendaftaran Seminar Hasil KP Anda',
                'color' => 'green',
            ],
            'rejected' => [
                'description' => 'Telah memberikan revisi Pendaftaran Seminar Hasil KP Anda: :note',
                'color' => 'red',
            ],
            'updated' => [
                'description' => 'Telah memperbarui data Pendaftaran Seminar Hasil KP',
                'color' => 'blue',
            ],
            'status_changed' => [
                'description' => 'Status pendaftaran seminar hasil diperbarui menjadi :status',
                'color' => 'yellow',
            ],
        ],

        // 'penilaian_kp' => [
        //     'finalized' => [
        //         'description' => 'Telah memfinalisasi kelulusan Anda',
        //         'color' => 'green',
        //     ],
        // ],
    ];

    /**
     * Centralized notification method.
     */
    public function notify(string $context, string $event, Model $model, array $metadata = []): void
    {
        if (! isset($this->templates[$context][$event])) {
            return;
        }

        $template = $this->templates[$context][$event];

        $description = $template['description'];

        foreach ($metadata as $key => $value) {
            if (is_scalar($value)) {
                $description = str_replace(":$key", $value, $description);
            }
        }

        $userId = Auth::id();
        $kpCaseId = $model->kp_case_id ?? $model->id;

        KpActivity::create([
            'kp_case_id' => $kpCaseId,
            'user_id' => $userId,
            'activity_type' => $context,
            'action' => $event,
            'description' => $description,
            'metadata' => $metadata,
            'status_color' => $template['color'] ?? 'blue',
        ]);
    }

    public function notifyOrUpdate(string $context, string $event, Model $model, array $criteria = [], array $metadata = []): void
    {
        if (! isset($this->templates[$context][$event])) {
            return;
        }

        $template = $this->templates[$context][$event];
        $description = $template['description'];

        foreach ($metadata as $key => $value) {
            if (is_scalar($value)) {
                $description = str_replace(":$key", $value, $description);
            }
        }

        $userId = Auth::id();
        $kpCaseId = $model->kp_case_id ?? $model->id;

        $query = KpActivity::where('activity_type', $context)
            ->where('action', $event)
            ->where('is_read', false);

        foreach ($criteria as $key => $value) {
            $query->where("metadata->$key", (string) $value);
        }

        $idsToDelete = $query->pluck('id')->toArray();

        if (! empty($idsToDelete)) {
            KpActivity::whereIn('id', $idsToDelete)->delete();
        }

        // 3. Buat Notifikasi Baru
        KpActivity::create([
            'kp_case_id' => $kpCaseId,
            'user_id' => $userId,
            'activity_type' => $context,
            'action' => $event,
            'description' => $description,
            'metadata' => $metadata,
            'status_color' => $template['color'] ?? 'blue',
        ]);
    }

    public function getUserNotifications(User $user, int $limit = 10): array
    {
        $query = KpActivity::query();
        $unreadCountQuery = KpActivity::query()->unread();

        if (! $this->applyRoleScope($query, $user) || ! $this->applyRoleScope($unreadCountQuery, $user)) {
            return ['notifications' => [], 'unread_count' => 0];
        }

        $notifications = $query->with(['user', 'kpCase.mahasiswa.user'])
            ->latest('created_at')
            ->limit($limit)
            ->get();

        return [
            'notifications' => KpActivityResource::collection($notifications)->resolve(),
            'unread_count' => $unreadCountQuery->count(),
        ];
    }

    public function markAsRead(int $activityId, User $user): bool
    {
        $activity = KpActivity::find($activityId);
        if (! $activity) {
            return false;
        }
        $activity->markAsRead();

        return true;
    }

    public function markAllAsRead(User $user): bool
    {
        $query = KpActivity::query()->unread();
        if (! $this->applyRoleScope($query, $user)) {
            return false;
        }
        $query->update(['is_read' => true, 'read_at' => now()]);

        return true;
    }

    private function applyRoleScope($query, User $user): bool
    {
        if ($user->hasRole('koorpro')) {
            $query->forNotificationKoorpro();

            return true;
        }

        if ($user->hasRole('tendik')) {
            $query->forNotificationTendik();

            return true;
        }

        if ($user->dosen) {
            $query->forNotificationDosen($user->dosen->id);

            return true;
        }

        if ($user->mahasiswa) {
            $query->forNotificationMahasiswa($user->mahasiswa->id);

            return true;
        }

        return false;
    }
}
