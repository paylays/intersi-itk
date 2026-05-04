<?php

namespace App\Services\Pengajuan;

use App\Enums\StatusKp;
use App\Enums\StatusPendaftaranKp;
use App\Models\Jadwal;
use App\Models\KpCase;
use App\Models\Mahasiswa;
use App\Models\PendaftaranKp;
use App\Models\PengajuanMitraKp;
use App\Models\Periode;
use Exception;
use Illuminate\Support\Facades\DB;

class PendaftaranKpService
{
    public function getPeriodeActive(): ?Periode
    {
        return Periode::aktif();
    }

    public function getJadwalActive(): array
    {
        $activePeriode = $this->getPeriodeActive();

        if (! $activePeriode) {
            return $this->formatJadwalResponse(false, 'Tidak ada periode akademik yang aktif');
        }

        $jadwal = Jadwal::where('periode_id', $activePeriode->id)
            ->where('jenis_jadwal', 'Pendaftaran KP')
            ->first();

        if (! $jadwal) {
            return $this->formatJadwalResponse(false, 'Jadwal pendaftaran KP belum dibuat.', null, $activePeriode);
        }

        if (! $jadwal->isActive()) {
            return $this->formatJadwalResponse(false, 'Masa pendaftaran KP belum dibuka atau sudah ditutup.', $jadwal, $activePeriode);
        }

        return $this->formatJadwalResponse(true, null, $jadwal, $activePeriode);
    }

    public function getActiveKpCase(int $mahasiswaId, ?int $periodeId = null): ?KpCase
    {
        $queryBase = KpCase::with([
            'periode',
            'dosen.user',
            'mahasiswa.user',
            'pengajuanMitraAktif',
            'kpActivity' => fn ($query) => $query
                ->forActivityMahasiswa()
                ->whereIn('activity_type', ['pendaftaran_kp', 'penentuan_pembimbing']),
        ])->where('mahasiswa_id', $mahasiswaId);

        // 1. Jika ada periode aktif, coba cari case di periode tersebut
        if ($periodeId) {
            $activeCase = (clone $queryBase)->where('periode_id', $periodeId)->first();
            if ($activeCase) {
                return $activeCase;
            }
        }

        // 2. Jika tidak ada di periode aktif, ambil yang terbaru secara keseluruhan
        $latestCase = (clone $queryBase)->latest()->first();

        // Case 1: Jika sudah lulus KP, tampilkan datanya sebagai riwayat sukses (meskipun periode sudah lewat)
        if ($latestCase && $latestCase->isLulusKp()) {
            return $latestCase;
        }

        // Case 2: Jika belum lulus/gagal di periode lama, dan ada periode baru yang aktif,
        // kembalikan null (reset) agar bisa daftar baru di periode aktif.
        if ($periodeId) {
            return null;
        }

        // Jika tidak ada periode aktif, tampilkan saja data terakhir yang ada sebagai history.
        return $latestCase;
    }

    public function hasGraduatedKp(int $mahasiswaId): bool
    {
        return KpCase::where('mahasiswa_id', $mahasiswaId)
            ->where('status_kp', StatusKp::LULUS_KP->value)
            ->exists();
    }

    public function createPendaftaran(array $payload, int $mahasiswaId): PendaftaranKp
    {
        $jadwalCheck = $this->getJadwalActive();

        if (! $jadwalCheck['status']) {
            throw new Exception($jadwalCheck['message']);
        }

        $activePeriode = $jadwalCheck['periode'];
        $mahasiswa = Mahasiswa::findOrFail($mahasiswaId);

        return DB::transaction(function () use ($payload, $mahasiswa, $activePeriode) {
            $this->validateMahasiswaEligibility($mahasiswa);

            $existingRegistration = $this->findExistingPendaftaran($mahasiswa->id, $activePeriode->id);

            if ($existingRegistration) {
                throw new Exception('Anda telah terdaftar di periode ini. Mohon mendaftar di periode selanjutnya');
            }

            return $this->createNewPendaftaran($payload, $mahasiswa, $activePeriode);
        });
    }

    public function updatePendaftaran(PendaftaranKp $pendaftaran, array $payload): PendaftaranKp
    {
        return DB::transaction(function () use ($pendaftaran, $payload) {
            return $this->updateExistingPendaftaran($pendaftaran, $payload);
        });
    }

    private function formatJadwalResponse(bool $isValid, ?string $message = null, ?Jadwal $jadwal = null, ?Periode $periode = null): array
    {
        return [
            'status' => $isValid,
            'message' => $message,
            'jadwal' => $jadwal,
            'periode' => $periode,
        ];
    }

    private function createNewPendaftaran(array $payload, Mahasiswa $mahasiswa, Periode $periode): PendaftaranKp
    {
        // 1. Buat atau temukan kp_case untuk mahasiswa di periode ini
        $kpCase = KpCase::firstOrCreate(
            [
                'mahasiswa_id' => $mahasiswa->id,
                'periode_id' => $periode->id,
            ],
            [
                'status_kp' => StatusKp::BELUM_KP,
            ]
        );

        // 2. Gunakan pengajuan mitra pending yang sama jika sudah ada.
        $pengajuanMitra = $this->resolvePendingPengajuanMitra(
            $kpCase,
            $payload['nama_mitra'],
            $payload['alamat_mitra']
        );

        // 3. Buat pendaftaran_kp yang terhubung ke pengajuan mitra
        return PendaftaranKp::create([
            'kp_case_id' => $kpCase->id,
            'pengajuan_mitra_kp_id' => $pengajuanMitra->id,
            'sks_lulus' => $payload['sks_lulus'],
            'jenis_bidang' => $payload['jenis_bidang'],
            'status' => StatusPendaftaranKp::MENUNGGU_VERIFIKASI,
        ]);
    }

    private function validateMahasiswaEligibility(Mahasiswa $mahasiswa): void
    {
        $hasKonversiMagang = $mahasiswa->kpCases()->where('is_konversi_magang', true)->exists();

        if ($hasKonversiMagang) {
            throw new Exception('Anda sudah memiliki konversi magang pada data KP. Pendaftaran KP regular tidak dapat dilakukan.');
        }

        $hasGraduated = $mahasiswa->kpCases()->where('status_kp', StatusKp::LULUS_KP)->exists();

        if ($hasGraduated) {
            throw new Exception('Anda sudah menyelesaikan KP (Lulus KP). Tidak dapat mendaftar lagi.');
        }
    }

    public function findExistingPendaftaran(int $mahasiswaId, int $periodeId): ?PendaftaranKp
    {
        return PendaftaranKp::whereHas('kpCase', fn ($query) => $query->where('mahasiswa_id', $mahasiswaId)
            ->where('periode_id', $periodeId)
        )->first();
    }

    private function updateExistingPendaftaran(PendaftaranKp $existingRegistration, array $payload): PendaftaranKp
    {
        $blockingStatuses = [
            StatusPendaftaranKp::MENUNGGU_VERIFIKASI->value,
            StatusPendaftaranKp::LOLOS_VERIFIKASI->value,
        ];

        if (in_array($existingRegistration->status->value, $blockingStatuses)) {
            throw new Exception('Anda sudah melakukan pendaftaran di periode ini. Mohon tunggu proses verifikasi atau hubungi tendik.');
        }

        if ($existingRegistration->status === StatusPendaftaranKp::GAGAL_VERIFIKASI) {
            $pengajuanMitra = $this->resolvePendingPengajuanMitra(
                $existingRegistration->kpCase,
                $payload['nama_mitra'],
                $payload['alamat_mitra']
            );

            $existingRegistration->update([
                'pengajuan_mitra_kp_id' => $pengajuanMitra->id,
                'sks_lulus' => $payload['sks_lulus'],
                'jenis_bidang' => $payload['jenis_bidang'],
                'status' => StatusPendaftaranKp::MENUNGGU_VERIFIKASI,
                'catatan_penolakan' => null,
            ]);

            return $existingRegistration->fresh();
        }

        throw new Exception('Status pendaftaran tidak valid untuk diperbarui.');
    }

    private function resolvePendingPengajuanMitra(KpCase $kpCase, string $namaMitra, string $alamatMitra): PengajuanMitraKp
    {
        $existingPending = PengajuanMitraKp::where('kp_case_id', $kpCase->id)
            ->where('status_penerimaan', 'pending')
            ->where('nama_mitra', $namaMitra)
            ->where('alamat_mitra', $alamatMitra)
            ->latest()
            ->first();

        if ($existingPending) {
            return $existingPending;
        }

        return PengajuanMitraKp::create([
            'kp_case_id' => $kpCase->id,
            'nama_mitra' => $namaMitra,
            'alamat_mitra' => $alamatMitra,
            'status_penerimaan' => 'pending',
        ]);
    }
}
