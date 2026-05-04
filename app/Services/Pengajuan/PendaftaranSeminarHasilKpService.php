<?php

namespace App\Services\Pengajuan;

use App\Enums\AssignmentStatus;
use App\Enums\StatusKp;
use App\Enums\StatusPendaftaranSeminarHasilKp;
use App\Models\Jadwal;
use App\Models\KpCase;
use App\Models\Mahasiswa;
use App\Models\PendaftaranSeminarHasilKp;
use App\Models\PenilaianPembimbingLapangan;
use App\Models\Periode;
use App\Services\Dokumen\LaporanHistoryService;
use App\Services\Pdf\FormKp004PdfService;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PendaftaranSeminarHasilKpService
{
    public function __construct(
        protected LaporanHistoryService $laporanHistoryService,
        protected FormKp004PdfService $formKp004PdfService,
    ) {}

    public function getJadwalActive(): array
    {
        $activePeriode = Periode::aktif();

        if (! $activePeriode) {
            return $this->formatJadwalResponse(false, 'Tidak ada periode akademik yang aktif.');
        }

        $jadwal = Jadwal::where('periode_id', $activePeriode->id)
            ->where('jenis_jadwal', 'Pendaftaran Seminar Hasil KP')
            ->first();

        if (! $jadwal) {
            return $this->formatJadwalResponse(false, 'Jadwal pendaftaran Seminar Hasil KP belum dibuat.', null, $activePeriode);
        }

        if (! $jadwal->isActive()) {
            return $this->formatJadwalResponse(false, 'Masa pendaftaran Seminar Hasil KP belum dibuka atau sudah ditutup.', $jadwal, $activePeriode);
        }

        return $this->formatJadwalResponse(true, null, $jadwal, $activePeriode);
    }

    /**
     * Menyiapkan payload data untuk halaman Pendaftaran Seminar Hasil KP (Inertia Props).
     */
    public function getActiveKpCase(int $mahasiswaId, ?int $periodeId = null): ?KpCase
    {
        $queryBase = KpCase::with([
            'periode',
            'dosen.user',
            'mahasiswa.user',
            'laporanKp',
            'pendaftaranSeminarHasilKp',
            'penilaianPembimbingLapangan',
            'kpActivity' => fn ($query) => $query
                ->forActivityMahasiswa()
                ->whereIn('activity_type', ['verifikasi_laporan', 'pendaftaran_seminar_hasil_kp']),
        ])
            ->where('mahasiswa_id', $mahasiswaId)
            ->where(fn ($query) => $query->whereNull('dosen_id')
                ->orWhere('assignment_status', AssignmentStatus::PUBLISHED->value)
            );

        // 1. Jika ada periode aktif, cari case di periode tersebut
        if ($periodeId) {
            $activeCase = (clone $queryBase)->where('periode_id', $periodeId)->first();
            if ($activeCase) {
                return $activeCase;
            }
        }

        // 2. Jika tidak ada di periode aktif, ambil yang terbaru
        $latestCase = (clone $queryBase)->latest()->first();

        // Case 1: Lulus KP, tampilkan sebagai history permanen
        if ($latestCase && $latestCase->isLulusKp()) {
            return $latestCase;
        }

        // Case 2: Belum lulus/gagal di periode lama, dan ada periode baru aktif -> reset
        if ($periodeId) {
            return null;
        }

        // Jika tidak ada periode aktif, tampilkan data terakhir
        return $latestCase;
    }

    public function hasGraduatedKp(int $mahasiswaId): bool
    {
        return KpCase::where('mahasiswa_id', $mahasiswaId)
            ->where('status_kp', StatusKp::LULUS_KP->value)
            ->exists();
    }

    public function hasKonversiMagang(int $mahasiswaId): bool
    {
        return KpCase::where('mahasiswa_id', $mahasiswaId)
            ->where('is_konversi_magang', true)
            ->exists();
    }

    public function getLaporanStatus($laporanKp): array
    {
        return [
            'dosen' => $laporanKp?->status_dosen,
            'koorpro' => $laporanKp?->status_koorpro,
        ];
    }

    /**
     * Mengajukan pendaftaran Seminar Hasil KP baru.
     */
    public function createPendaftaran(array $payload, array $files, int $mahasiswaId): PendaftaranSeminarHasilKp
    {
        $jadwalCheck = $this->getJadwalActive();

        if (! $jadwalCheck['status']) {
            throw new Exception($jadwalCheck['message']);
        }

        $activePeriode = $jadwalCheck['periode'];
        $mahasiswa = Mahasiswa::findOrFail($mahasiswaId);

        return DB::transaction(function () use ($payload, $files, $mahasiswa, $activePeriode) {
            $this->validateMahasiswaEligibility($mahasiswa);

            $existingRegistration = $this->findExistingPendaftaran($mahasiswa->id, $activePeriode->id);

            if ($existingRegistration) {
                throw new Exception('Anda sudah melakukan pendaftaran di periode ini. Mohon tunggu proses verifikasi atau lakukan perbaikan pada pengajuan yang ditolak.');
            }

            return $this->createNewPendaftaran($payload, $files, $mahasiswa, $activePeriode);
        });
    }

    /**
     * Mengirim ulang pendaftaran Seminar Hasil KP yang berstatus gagal verifikasi.
     */
    public function updatePendaftaran(
        PendaftaranSeminarHasilKp $registration,
        array $payload,
        array $files,
        int $mahasiswaId
    ): PendaftaranSeminarHasilKp {
        return DB::transaction(function () use ($registration, $payload, $files, $mahasiswaId) {
            $registration->loadMissing('kpCase.mahasiswa');

            if ($registration->kpCase->mahasiswa_id !== $mahasiswaId) {
                throw new Exception('Anda tidak memiliki akses untuk memperbarui pendaftaran ini.');
            }

            $this->validateMahasiswaEligibility($registration->kpCase->mahasiswa);

            return $this->updateExistingPendaftaran($registration, $payload, $files);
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

    private function createNewPendaftaran(array $payload, array $files, Mahasiswa $mahasiswa, Periode $periode): PendaftaranSeminarHasilKp
    {
        $kpCase = KpCase::firstOrCreate(
            [
                'mahasiswa_id' => $mahasiswa->id,
                'periode_id' => $periode->id,
            ],
            [
                'status_kp' => StatusKp::BELUM_KP,
            ]
        );

        $fileLaporanPath = $this->storeUploadedFile($files, 'file_laporan_kp', 'pendaftaran-seminar-hasil-kp/laporan');

        if (! $fileLaporanPath) {
            throw new Exception('File laporan KP wajib diunggah.');
        }

        $generatedFormKp004Path = $this->formKp004PdfService->generateAndStore($kpCase);
        if (! $generatedFormKp004Path) {
            throw new Exception('Gagal membuat Form KP-004. Pastikan data KP valid dan laporan KP sudah disetujui penuh.');
        }

        $pendaftaran = PendaftaranSeminarHasilKp::create([
            'kp_case_id' => $kpCase->id,
            'judul_kp' => $payload['judul_kp'],
            'file_laporan_kp_path' => $fileLaporanPath,
            'form_kp003_path' => $this->storeUploadedFile($files, 'form_kp003', 'pendaftaran-seminar-hasil-kp/form-kp003'),
            'form_kp004_path' => $generatedFormKp004Path,
            'form_kp002_path' => $this->storeUploadedFile($files, 'form_kp002', 'pendaftaran-seminar-hasil-kp/form-kp002'),
            'form_kp007_path' => $this->storeUploadedFile($files, 'form_kp007', 'pendaftaran-seminar-hasil-kp/form-kp007'),
            'surat_selesai_kp_path' => $this->storeUploadedFile($files, 'surat_selesai_kp', 'pendaftaran-seminar-hasil-kp/surat-selesai'),
            'sertifikat_selesai_kp_path' => $this->storeUploadedFile($files, 'sertifikat_selesai_kp', 'pendaftaran-seminar-hasil-kp/sertifikat'),
            'surat_publikasi_path' => $this->storeUploadedFile($files, 'surat_publikasi', 'pendaftaran-seminar-hasil-kp/surat-publikasi'),
            'surat_orisinalitas_path' => $this->storeUploadedFile($files, 'surat_orisinalitas', 'pendaftaran-seminar-hasil-kp/surat-orisinalitas'),
            'status' => StatusPendaftaranSeminarHasilKp::MENUNGGU_VERIFIKASI,
            'catatan_penolakan' => null,
            'is_active' => true,
        ]);

        // Simpan nilai ke penilaian_pembimbing_lapangans (dalam transaction yang sama)
        $this->upsertNilaiPenilaian($kpCase->id, $payload);

        return $pendaftaran;
    }

    private function validateMahasiswaEligibility(Mahasiswa $mahasiswa): void
    {
        $hasKonversiMagang = $mahasiswa->kpCases()->where('is_konversi_magang', true)->exists();
        if ($hasKonversiMagang) {
            throw new Exception('Anda sudah memiliki konversi magang pada data KP. Alur seminar hasil KP tidak dapat dilanjutkan.');
        }

        $hasGraduated = $mahasiswa->kpCases()->where('status_kp', StatusKp::LULUS_KP)->exists();

        if ($hasGraduated) {
            throw new Exception('Anda sudah menyelesaikan KP (Lulus KP). Tidak dapat mendaftar lagi.');
        }
    }

    public function findExistingPendaftaran(int $mahasiswaId, int $periodeId): ?PendaftaranSeminarHasilKp
    {
        return PendaftaranSeminarHasilKp::whereHas('kpCase', fn ($query) => $query->where('mahasiswa_id', $mahasiswaId)
            ->where('periode_id', $periodeId)
        )
            ->where('is_active', true)
            ->first();
    }

    private function updateExistingPendaftaran(PendaftaranSeminarHasilKp $existingRegistration, array $payload, array $files): PendaftaranSeminarHasilKp
    {
        $blockingStatuses = [
            StatusPendaftaranSeminarHasilKp::MENUNGGU_VERIFIKASI->value,
            StatusPendaftaranSeminarHasilKp::LOLOS_VERIFIKASI->value,
        ];

        if (in_array($existingRegistration->status->value, $blockingStatuses, true)) {
            throw new Exception('Anda sudah melakukan pendaftaran di periode ini. Mohon tunggu proses verifikasi atau hubungi tendik.');
        }

        if ($existingRegistration->status === StatusPendaftaranSeminarHasilKp::GAGAL_VERIFIKASI) {
            $generatedFormKp004Path = $this->formKp004PdfService->generateAndStore($existingRegistration->kpCase);
            if (! $generatedFormKp004Path) {
                throw new Exception('Gagal membuat Form KP-004 saat submit ulang. Pastikan data KP valid dan laporan KP sudah disetujui penuh.');
            }

            $newLaporanPath = $this->storeUploadedFile(
                $files,
                'file_laporan_kp',
                'pendaftaran-seminar-hasil-kp/laporan',
                $existingRegistration->file_laporan_kp_path
            );

            if (! $newLaporanPath) {
                throw new Exception('File laporan KP wajib tersedia saat submit ulang.');
            }

            $newFilePaths = [
                'judul_kp' => $payload['judul_kp'],
                'file_laporan_kp_path' => $newLaporanPath,
                'form_kp003_path' => $this->storeUploadedFile($files, 'form_kp003', 'pendaftaran-seminar-hasil-kp/form-kp003', $existingRegistration->form_kp003_path),
                'form_kp004_path' => $generatedFormKp004Path,
                'form_kp002_path' => $this->storeUploadedFile($files, 'form_kp002', 'pendaftaran-seminar-hasil-kp/form-kp002', $existingRegistration->form_kp002_path),
                'form_kp007_path' => $this->storeUploadedFile($files, 'form_kp007', 'pendaftaran-seminar-hasil-kp/form-kp007', $existingRegistration->form_kp007_path),
                'surat_selesai_kp_path' => $this->storeUploadedFile($files, 'surat_selesai_kp', 'pendaftaran-seminar-hasil-kp/surat-selesai', $existingRegistration->surat_selesai_kp_path),
                'sertifikat_selesai_kp_path' => $this->storeUploadedFile($files, 'sertifikat_selesai_kp', 'pendaftaran-seminar-hasil-kp/sertifikat', $existingRegistration->sertifikat_selesai_kp_path),
                'surat_publikasi_path' => $this->storeUploadedFile($files, 'surat_publikasi', 'pendaftaran-seminar-hasil-kp/surat-publikasi', $existingRegistration->surat_publikasi_path),
                'surat_orisinalitas_path' => $this->storeUploadedFile($files, 'surat_orisinalitas', 'pendaftaran-seminar-hasil-kp/surat-orisinalitas', $existingRegistration->surat_orisinalitas_path),
                'status' => StatusPendaftaranSeminarHasilKp::MENUNGGU_VERIFIKASI,
                'catatan_penolakan' => null,
                'is_active' => true,
            ];

            $this->ensureRequiredFilesAfterResubmit($newFilePaths);

            // Arsipkan record lama
            $existingRegistration->update(['is_active' => false]);

            // Buat record baru agar riwayat submit ulang tetap tersimpan
            $newRegistration = PendaftaranSeminarHasilKp::create(array_merge(
                ['kp_case_id' => $existingRegistration->kp_case_id],
                $newFilePaths
            ));

            // Update nilai penilaian jika ada nilai baru yang dikirim
            $this->upsertNilaiPenilaian($existingRegistration->kp_case_id, $payload);

            return $newRegistration;
        }

        throw new Exception('Status pendaftaran tidak valid untuk diperbarui.');
    }

    /**
     * Simpan atau perbarui nilai_laporan_kp & nilai_kinerja ke tabel penilaian_pembimbing_lapangans.
     * Dipanggil dalam DB::transaction yang sama dengan pendaftaran.
     */
    private function upsertNilaiPenilaian(int $kpCaseId, array $payload): void
    {
        $isFinalized = KpCase::query()
            ->whereKey($kpCaseId)
            ->value('is_finalized');

        if ($isFinalized) {
            throw new Exception('Nilai KP sudah difinalisasi dan nilai pembimbing lapangan tidak dapat diubah.');
        }

        $nilaiLaporan = $payload['nilai_laporan_kp'] ?? null;
        $nilaiKinerja = $payload['nilai_kinerja'] ?? null;

        if (is_null($nilaiLaporan) && is_null($nilaiKinerja)) {
            return;
        }

        PenilaianPembimbingLapangan::updateOrCreate(
            ['kp_case_id' => $kpCaseId],
            array_filter([
                'nilai_laporan_kp' => $nilaiLaporan,
                'nilai_kinerja' => $nilaiKinerja,
            ], fn ($v) => ! is_null($v))
        );
    }

    private function storeUploadedFile(array $files, string $key, string $directory, ?string $oldPath = null): ?string
    {
        $file = $files[$key] ?? null;

        if (! $file instanceof UploadedFile) {
            return $oldPath;
        }

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return $file->store($directory, 'public');
    }

    private function ensureRequiredFilesAfterResubmit(array $data): void
    {
        $requiredFiles = [
            'file_laporan_kp_path' => 'File laporan KP',
            'form_kp003_path' => 'Form KP-003',
            'form_kp004_path' => 'Form KP-004',
            'form_kp002_path' => 'Form KP-002',
            'form_kp007_path' => 'Form KP-007',
            'surat_publikasi_path' => 'Surat publikasi',
            'surat_orisinalitas_path' => 'Surat orisinalitas',
        ];

        foreach ($requiredFiles as $key => $label) {
            if (blank($data[$key] ?? null)) {
                throw new Exception("{$label} wajib tersedia saat submit ulang.");
            }
        }
    }
}
