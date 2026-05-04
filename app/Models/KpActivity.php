<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class KpActivity extends Model
{
    protected $table = 'kp_activities';

    protected $fillable = [
        'kp_case_id',
        'user_id',
        'activity_type',
        'action',
        'description',
        'metadata',
        'status_color',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function kpCase()
    {
        return $this->belongsTo(KpCase::class, 'kp_case_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function scopeForNotificationMahasiswa(Builder $query, int $mahasiswaId): Builder
    {
        $currentUserId = Auth::id();

        return $query->whereHas('kpCase', function ($q) use ($mahasiswaId) {
            $q->where('mahasiswa_id', $mahasiswaId);
        })
            ->whereNotNull('user_id')
            ->where('user_id', '!=', $currentUserId)
            ->where(function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('activity_type', 'pendaftaran_kp')
                        ->whereIn('action', ['created', 'resubmitted', 'approved', 'rejected', 'updated', 'status_changed']);
                })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'penentuan_pembimbing')
                            ->where('action', 'assigned');
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'verifikasi_proposal')
                            ->whereIn('action', ['approved_by_dosen', 'approved_by_koorpro']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pengajuan_surat_permohonan_kp')
                            ->whereIn('action', ['rejected', 'approved']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'verifikasi_laporan')
                            ->whereIn('action', ['approved_by_dosen', 'approved_by_koorpro']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pendaftaran_seminar_hasil_kp')
                            ->whereIn('action', ['created', 'resubmitted', 'approved', 'rejected', 'updated', 'status_changed']);
                    });
            })
            ->latest('created_at');
    }

    public function scopeForNotificationDosen(Builder $query, int $dosenId): Builder
    {
        $currentUserId = Auth::id();

        return $query->whereNotNull('user_id')
            ->where('user_id', '!=', $currentUserId)
            ->where(function ($q) use ($dosenId) {
                $q->where(function ($subQ) use ($dosenId) {
                    $subQ->where('activity_type', 'penentuan_pembimbing')
                        ->where('action', 'assigned_to_dosen')
                        ->where('metadata->dosen_id', $dosenId);
                })
                    ->orWhere(function ($subQ) use ($dosenId) {
                        $subQ->where('activity_type', 'verifikasi_proposal')
                            ->where('action', 'created')
                            ->whereHas('kpCase', function ($k) use ($dosenId) {
                                $k->where('dosen_id', $dosenId);
                            });
                    })
                    ->orWhere(function ($subQ) use ($dosenId) {
                        $subQ->where('activity_type', 'verifikasi_laporan')
                            ->where('action', 'created')
                            ->whereHas('kpCase', function ($k) use ($dosenId) {
                                $k->where('dosen_id', $dosenId);
                            });
                    });
            })
            ->latest('created_at');
    }

    public function scopeForNotificationKoorpro(Builder $query): Builder
    {
        $currentUserId = Auth::id();

        return $query->whereNotNull('user_id')
            ->where('user_id', '!=', $currentUserId)
            ->where(function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('activity_type', 'verifikasi_proposal')
                        ->whereIn('action', ['created']);
                })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'verifikasi_laporan')
                            ->whereIn('action', ['created']);
                    });
            })
            ->latest('created_at');
    }

    public function scopeForNotificationTendik(Builder $query): Builder
    {
        return $query->where(function ($q) {
            // Notifikasi pendaftaran_kp lama
            $q->where(function ($subQ) {
                $subQ->where('activity_type', 'pendaftaran_kp')
                    ->whereIn('action', ['created', 'resubmitted', 'updated', 'status_changed']);
            })
                ->orWhere(function ($subQ) {
                    $subQ->where('activity_type', 'pendaftaran_seminar_hasil_kp')
                        ->whereIn('action', ['created', 'resubmitted', 'updated', 'status_changed']);
                })
                ->orWhere(function ($subQ) {
                    $subQ->where('activity_type', 'pengajuan_surat_permohonan_kp')
                        ->whereIn('action', ['created', 'resubmitted']);
                })
                ->orWhere(function ($subQ) {
                    $subQ->where('activity_type', 'pengajuan_surat_pengantar_kp')
                        ->whereIn('action', ['created']);
                });
        })
            ->latest('created_at');
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForActivityMahasiswa(Builder $query): Builder
    {
        return $query->whereNotNull('user_id')
            ->where(function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('activity_type', 'pendaftaran_kp')
                        ->whereIn('action', ['created', 'resubmitted', 'approved', 'rejected', 'updated', 'status_changed']);
                })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'penentuan_pembimbing')
                            ->where('action', 'assigned');
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'verifikasi_proposal')
                            ->whereIn('action', ['created', 'approved_by_dosen', 'approved_by_koorpro']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pengajuan_surat_permohonan_kp')
                            ->whereIn('action', ['created', 'rejected', 'resubmitted', 'approved']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pengajuan_surat_pengantar_kp')
                            ->whereIn('action', ['created']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'verifikasi_laporan')
                            ->whereIn('action', ['created', 'approved_by_dosen', 'approved_by_koorpro']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pendaftaran_seminar_hasil_kp')
                            ->whereIn('action', ['created', 'resubmitted', 'approved', 'rejected', 'updated', 'status_changed']);
                    });
            })
            ->latest('created_at');
    }

    public function scopeForActivityTendik(Builder $query): Builder
    {
        return $query->whereNotNull('user_id')
            ->where(function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('activity_type', 'pendaftaran_kp')
                        ->whereIn('action', ['created', 'resubmitted', 'approved', 'rejected', 'updated', 'status_changed']);
                })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pengajuan_surat_permohonan_kp')
                            ->whereIn('action', ['created', 'rejected', 'resubmitted', 'approved']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pengajuan_surat_pengantar_kp')
                            ->whereIn('action', ['created']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pendaftaran_seminar_hasil_kp')
                            ->whereIn('action', ['created', 'resubmitted', 'approved', 'rejected', 'updated', 'status_changed']);
                    });
            })
            ->latest('created_at');
    }

    public function scopeForActivityKoorpro(Builder $query): Builder
    {
        return $query->whereNotNull('user_id')
            ->where(function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('activity_type', 'pendaftaran_kp')
                        ->whereIn('action', ['created', 'resubmitted', 'approved', 'rejected']);
                })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'penentuan_pembimbing')
                            ->where('action', 'assigned_to_koorpro');
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'verifikasi_proposal')
                            ->whereIn('action', ['created', 'approved_by_dosen', 'approved_by_koorpro']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pengajuan_surat_permohonan_kp')
                            ->whereIn('action', ['created', 'rejected', 'resubmitted', 'approved']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pengajuan_surat_pengantar_kp')
                            ->whereIn('action', ['created']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'verifikasi_laporan')
                            ->whereIn('action', ['created', 'approved_by_dosen', 'approved_by_koorpro']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pendaftaran_seminar_hasil_kp')
                            ->whereIn('action', ['created', 'resubmitted', 'approved', 'rejected']);
                    });
            })
            ->latest('created_at');
    }

    public function scopeForActivityDosen(Builder $query): Builder
    {
        return $query->whereNotNull('user_id')
            ->where(function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('activity_type', 'pendaftaran_kp')
                        ->whereIn('action', ['approved']);
                })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'penentuan_pembimbing')
                            ->whereIn('action', ['assigned']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'verifikasi_proposal')
                            ->whereIn('action', ['created', 'approved_by_dosen', 'approved_by_koorpro']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'verifikasi_laporan')
                            ->whereIn('action', ['created', 'approved_by_dosen', 'approved_by_koorpro']);
                    })
                    ->orWhere(function ($subQ) {
                        $subQ->where('activity_type', 'pendaftaran_seminar_hasil_kp')
                            ->whereIn('action', ['created', 'resubmitted', 'approved', 'rejected']);
                    });
            })
            ->latest('created_at');
    }
}
