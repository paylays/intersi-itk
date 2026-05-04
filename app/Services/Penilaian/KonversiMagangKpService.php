<?php

namespace App\Services\Penilaian;

use App\Enums\AssignmentStatus;
use App\Enums\StatusKp;
use App\Models\KpCase;
use App\Models\Mahasiswa;
use App\Models\PendaftaranSeminarHasilKp;
use App\Models\Periode;
use App\Models\ProposalKp;
use App\Models\SuratPermohonanKp;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class KonversiMagangKpService
{
    public function getList(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return KpCase::query()
            ->with(['mahasiswa', 'periode', 'dosen'])
            ->where('is_konversi_magang', true)
            ->when($filters['search'] ?? null, function ($query, $search) {
                $term = '%' . $search . '%';

                $query->where(function ($subQuery) use ($term) {
                    $subQuery->whereHas('mahasiswa', function ($q) use ($term) {
                        $q->where('nama', 'like', $term)
                            ->orWhere('nim', 'like', $term);
                    })->orWhereHas('periode', function ($q) use ($term) {
                        $q->where('tahun_akademik', 'like', $term)
                            ->orWhere('semester', 'like', $term);
                    });
                });
            })
            ->when($filters['periode_id'] ?? null, function ($query, $periodeId) {
                if ($periodeId !== '' && $periodeId !== null) {
                    $query->where('periode_id', (int) $periodeId);
                }
            })
            ->orderByDesc('konversi_magang_at')
            ->orderByDesc('updated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getPeriodes()
    {
        return Periode::query()
            ->orderByDesc('tahun_akademik')
            ->orderByDesc('semester')
            ->get();
    }

    public function convert(array $payload, int $actorUserId): KpCase
    {
        return DB::transaction(function () use ($payload, $actorUserId) {
            $nim = trim((string) $payload['nim']);
            $periodeId = (int) $payload['periode_id'];

            $mahasiswa = Mahasiswa::query()
                ->where('nim', $nim)
                ->first();

            if (!$mahasiswa instanceof Mahasiswa) {
                throw new Exception('Mahasiswa dengan NIM ' . $nim . ' tidak ditemukan.');
            }

            $activeKpCase = KpCase::query()
                ->with('periode')
                ->where('mahasiswa_id', $mahasiswa->id)
                ->where('is_finalized', false)
                ->whereHas('pendaftaranKp')
                ->latest('id')
                ->first();

            if ($activeKpCase instanceof KpCase && $activeKpCase->periode_id !== $periodeId) {
                $periodeLabel = $activeKpCase->periode?->nama_periode
                    ?? ('ID ' . $activeKpCase->periode_id);

                throw new Exception(
                    'Mahasiswa ini telah terdaftar pada periode '
                    . $periodeLabel
                    . '. Konversi magang wajib menggunakan periode yang sama.'
                );
            }

            $kpCase = KpCase::query()->firstOrNew([
                'mahasiswa_id' => $mahasiswa->id,
                'periode_id' => $periodeId,
            ]);

            if ($kpCase->exists && $kpCase->is_finalized && !$kpCase->isKonversiMagang()) {
                throw new Exception('KP Case sudah finalisasi reguler. Konversi magang tidak dapat mengganti hasil finalisasi reguler.');
            }

            $kpCase->status_kp = StatusKp::from((string) $payload['status_kp']);
            $kpCase->is_finalized = true;
            $kpCase->finalized_at = now();
            $kpCase->is_konversi_magang = true;
            $kpCase->konversi_magang_at = now();
            $kpCase->konversi_magang_note = trim((string) ($payload['konversi_magang_note'] ?? '')) ?: null;
            $kpCase->konversi_magang_by_user_id = $actorUserId;
            $kpCase->assignment_status = $kpCase->assignment_status ?? AssignmentStatus::DRAFT;
            $kpCase->save();

            // Tutup proses aktif alur reguler agar tidak dilanjutkan setelah konversi.
            ProposalKp::query()
                ->where('kp_case_id', $kpCase->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            SuratPermohonanKp::query()
                ->where('kp_case_id', $kpCase->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            PendaftaranSeminarHasilKp::query()
                ->where('kp_case_id', $kpCase->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            return $kpCase->fresh(['mahasiswa', 'periode']);
        });
    }
}
