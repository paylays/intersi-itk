<?php

namespace App\Services\Pengajuan;

use App\Enums\StatusKp;
use App\Enums\StatusPeriode;
use App\Enums\StatusSuratPermohonanKp;
use App\Models\KpCase;
use App\Models\Mahasiswa;
use App\Models\PengajuanMitraKp;
use App\Models\Periode;
use App\Models\SuratPermohonanKp;
use App\Services\Pdf\FormKp001PdfService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SuratPermohonanKpService
{
    public function __construct(
        protected FormKp001PdfService $formKp001PdfService
    ) {}

    public function getKpCaseWithRelations(int $mahasiswaId, ?int $periodeId = null): ?KpCase
    {
        $queryBase = KpCase::with([
            'periode',
            'pendaftaranKp.pengajuanMitraKp',
            'proposalKp.pengajuanMitraKp',
            'pengajuanMitraAktif',
            'dosen',
        ])->where('mahasiswa_id', $mahasiswaId);

        // 1. Jika ada periode aktif, cari di periode tersebut
        if ($periodeId) {
            $activeCase = (clone $queryBase)->where('periode_id', $periodeId)->first();
            if ($activeCase) {
                return $activeCase;
            }
        }

        // 2. Ambil yang terbaru
        $latestCase = (clone $queryBase)->latest()->first();

        // Case 1: Lulus KP -> tampilkan history
        if ($latestCase && $latestCase->isLulusKp()) {
            return $latestCase;
        }

        // Case 2: Belum lulus/gagal di periode lama, dan ada periode baru aktif -> reset
        if ($periodeId) {
            return null;
        }

        return $latestCase;
    }

    public function getActiveSurat(int $kpCaseId): ?SuratPermohonanKp
    {
        return SuratPermohonanKp::with(['pengajuanMitraKp', 'kpCase.pendaftaranKp'])
            ->where('kp_case_id', $kpCaseId)
            ->where('is_active', true)
            ->latest()
            ->first();
    }

    public function getSuratHistory(int $kpCaseId)
    {
        return SuratPermohonanKp::with(['pengajuanMitraKp', 'kpCase.pendaftaranKp'])
            ->where('kp_case_id', $kpCaseId)
            ->where('is_active', false)
            ->latest()
            ->get();
    }

    public function getProposalUploadStatus(?KpCase $kpCase, ?SuratPermohonanKp $activeSurat): array
    {
        $canUploadProposal = false;
        $uploadProposalBlockReason = '';

        if (! $kpCase || ! $kpCase->hasDosen()) {
            $uploadProposalBlockReason = 'Anda belum memiliki Dosen Pembimbing.';
        } else {
            if ($activeSurat && $activeSurat->status !== StatusSuratPermohonanKp::DITERIMA) {
                $uploadProposalBlockReason =
                    'Selesaikan pengajuan Surat Permohonan KP Anda sebelumnya '
                    .'hingga status DITERIMA sebelum mengajukan proposal baru.';
            } else {
                $canUploadProposal = true;
            }
        }

        return [
            'canUploadProposal' => $canUploadProposal,
            'uploadProposalBlockReason' => $uploadProposalBlockReason,
        ];
    }

    public function getMitraReference(?KpCase $kpCase): ?PengajuanMitraKp
    {
        return $kpCase?->proposalKp?->pengajuanMitraKp
            ?? $kpCase?->pengajuanMitraAktif
            ?? $kpCase?->pendaftaranKp?->pengajuanMitraKp;
    }

    public function canSubmitNew(?KpCase $kpCase, ?Periode $aktivePeriode): bool
    {
        if (! $kpCase || ! $aktivePeriode) {
            return false;
        }

        if ($kpCase->isKonversiMagang()) {
            return false;
        }

        if ($aktivePeriode->status_periode !== StatusPeriode::AKTIF) {
            return false;
        }

        $proposal = $kpCase->proposalKp;
        if (! $proposal || ! $proposal->isFullyApproved()) {
            return false;
        }

        $activeSurat = $kpCase->suratPermohonanKp()->where('is_active', true)->first();
        if ($activeSurat instanceof SuratPermohonanKp && $activeSurat->isMenunggu()) {
            return false;
        }

        return true;
    }

    public function store(array $validated, array $files, Mahasiswa $mahasiswa): SuratPermohonanKp
    {
        $kpCase = KpCase::with([
            'pendaftaranKp.pengajuanMitraKp',
            'proposalKp.pengajuanMitraKp',
            'pengajuanMitraAktif',
            'suratPermohonanKp',
        ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->firstOrFail();

        $aktivePeriode = Periode::aktif();

        if (! $this->canSubmitNew($kpCase, $aktivePeriode)) {
            throw new Exception(
                'Anda belum memenuhi syarat untuk mengajukan surat permohonan KP. '
                .'Pastikan proposal sudah disetujui penuh.'
            );
        }

        if ($kpCase->isKonversiMagang()) {
            throw new Exception('KP Case ini sudah dikonversi dari magang. Alur surat permohonan KP dinonaktifkan.');
        }

        $pengajuanMitra = $this->resolvePendingPengajuanMitra(
            $kpCase->id,
            $validated['nama_mitra'],
            $validated['alamat_mitra']
        );

        $overrides = [
            'mitra_kp' => $validated['nama_mitra'],
            'alamat_mitra' => $validated['alamat_mitra'],
        ];

        $generatedLembarPath = $this->formKp001PdfService->generateAndStore($kpCase, $overrides);

        if (! $generatedLembarPath) {
            throw new Exception('Gagal membuat Form KP-001. Pastikan Anda telah memiliki Dosen Pembimbing.');
        }

        $data = [
            'kp_case_id' => $kpCase->id,
            'pengajuan_mitra_kp_id' => $pengajuanMitra->id,
            'status' => StatusSuratPermohonanKp::MENUNGGU_VERIFIKASI,
            'catatan_penolakan' => null,
            'form_kp001_path' => $generatedLembarPath,
            'is_active' => true,
        ];

        $data['transkrip_nilai_path'] = $files['transkrip_nilai']
            ->store('surat-permohonan-kp/transkrip', 'public');

        $data['proposal_kp_path'] = $files['proposal_kp']
            ->store('surat-permohonan-kp/proposal', 'public');

        if (! empty($files['screenshot_persetujuan_mitra'])) {
            $data['screenshot_persetujuan_mitra_path'] = $files['screenshot_persetujuan_mitra']
                ->store('surat-permohonan-kp/screenshot-mitra', 'public');
        }

        return SuratPermohonanKp::create($data);
    }

    public function resubmit(SuratPermohonanKp $surat, array $validated, array $files): SuratPermohonanKp
    {
        if ($surat->kpCase?->isKonversiMagang()) {
            throw new Exception('KP Case ini sudah dikonversi dari magang. Revisi surat permohonan dinonaktifkan.');
        }

        if (! $surat->canBeResubmitted()) {
            throw new Exception(
                'Surat permohonan ini tidak dapat direvisi. '
                .'Hanya surat berstatus Ditolak yang bisa diajukan ulang.'
            );
        }

        $surat->loadMissing('pengajuanMitraKp');

        $isMitraChanged =
            $surat->pengajuanMitraKp?->nama_mitra !== $validated['nama_mitra'] ||
            $surat->pengajuanMitraKp?->alamat_mitra !== $validated['alamat_mitra'];

        $pengajuanMitra = $this->resolvePendingPengajuanMitra(
            $surat->kp_case_id,
            $validated['nama_mitra'],
            $validated['alamat_mitra']
        );

        if ($isMitraChanged) {
            $overrides = [
                'mitra_kp' => $validated['nama_mitra'],
                'alamat_mitra' => $validated['alamat_mitra'],
            ];
            $generatedLembarPath = $this->formKp001PdfService->generateAndStore($surat->kpCase, $overrides);

            if (! $generatedLembarPath) {
                throw new Exception('Gagal membuat Form KP-001.');
            }
        } else {
            $generatedLembarPath = $surat->form_kp001_path;
        }

        $data = [
            'kp_case_id' => $surat->kp_case_id,
            'pengajuan_mitra_kp_id' => $pengajuanMitra->id,
            'status' => StatusSuratPermohonanKp::MENUNGGU_VERIFIKASI,
            'catatan_penolakan' => null,
            'form_kp001_path' => $generatedLembarPath,
            'is_active' => true,
            'transkrip_nilai_path' => $surat->transkrip_nilai_path,
            'proposal_kp_path' => $surat->proposal_kp_path,
            'screenshot_persetujuan_mitra_path' => $surat->screenshot_persetujuan_mitra_path,
        ];

        if (! empty($files['transkrip_nilai'])) {
            $data['transkrip_nilai_path'] = $files['transkrip_nilai']
                ->store('surat-permohonan-kp/transkrip', 'public');
        }

        if (! empty($files['proposal_kp'])) {
            $data['proposal_kp_path'] = $files['proposal_kp']
                ->store('surat-permohonan-kp/proposal', 'public');
        }

        if (! empty($files['screenshot_persetujuan_mitra'])) {
            $data['screenshot_persetujuan_mitra_path'] = $files['screenshot_persetujuan_mitra']
                ->store('surat-permohonan-kp/screenshot-mitra', 'public');
        }

        SuratPermohonanKp::where('id', $surat->id)->update(['is_active' => false]);

        return SuratPermohonanKp::create($data);
    }

    public function requestSuratPengantarKp(SuratPermohonanKp $surat): void
    {
        if ($surat->kpCase?->isKonversiMagang()) {
            throw new Exception('KP Case ini sudah dikonversi dari magang. Pengajuan surat pengantar dinonaktifkan.');
        }

        if ($surat->status !== StatusSuratPermohonanKp::DITERIMA) {
            throw new Exception('Hanya Surat Permohonan berstatus DITERIMA yang dapat diajukan Surat Pengantarnya.');
        }

        if (empty($surat->surat_permohonan_kp_path)) {
            throw new Exception('Surat Permohonan KP belum diproses oleh Tendik FSTI.');
        }

        $surat->loadMissing(['pengajuanMitraKp', 'kpCase']);

        if ($surat->is_pengantar_requested) {
            throw new Exception('Surat Pengantar sudah diajukan.');
        }

        if (! $surat->pengajuanMitraKp) {
            throw new Exception('Data pengajuan mitra tidak ditemukan.');
        }

        if (! $surat->kpCase) {
            throw new Exception('Data KP Case tidak ditemukan.');
        }

        DB::transaction(function () use ($surat): void {
            $surat->update([
                'is_pengantar_requested' => true,
            ]);

            $surat->pengajuanMitraKp->update([
                'status_penerimaan' => 'accepted',
            ]);

            $surat->kpCase->update([
                'final_pengajuan_mitra_kp_id' => $surat->pengajuanMitraKp->id,
                'mitra_final' => $surat->pengajuanMitraKp->nama_mitra,
            ]);
        });
    }

    private function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function resolvePendingPengajuanMitra(int $kpCaseId, string $namaMitra, string $alamatMitra): PengajuanMitraKp
    {
        $existingPending = PengajuanMitraKp::where('kp_case_id', $kpCaseId)
            ->where('status_penerimaan', 'pending')
            ->where('nama_mitra', $namaMitra)
            ->where('alamat_mitra', $alamatMitra)
            ->latest()
            ->first();

        if ($existingPending) {
            return $existingPending;
        }

        return PengajuanMitraKp::create([
            'kp_case_id' => $kpCaseId,
            'nama_mitra' => $namaMitra,
            'alamat_mitra' => $alamatMitra,
            'status_penerimaan' => 'pending',
        ]);
    }
}
