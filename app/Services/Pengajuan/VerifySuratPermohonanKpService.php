<?php

namespace App\Services\Pengajuan;

use App\Enums\StatusSuratPermohonanKp;
use App\Http\Resources\Pengajuan\SuratPermohonanKpResource;
use App\Models\Periode;
use App\Models\ProposalKp;
use App\Models\SuratPermohonanKp;
use Exception;
use Illuminate\Support\Collection;

class VerifySuratPermohonanKpService
{
    public function getList(array $filters, int $perPage = 10)
    {
        $paginator = SuratPermohonanKp::with([
            'kpCase.mahasiswa',
            'kpCase.dosen',
            'kpCase.periode',
            'kpCase.pendaftaranKp',
            'pengajuanMitraKp',
        ])
            ->active()
            ->select('surat_permohonan_kps.*')
            ->addSelect([
                'jumlah_pengajuan' => ProposalKp::selectRaw('count(*)')
                    ->whereColumn('kp_case_id', 'surat_permohonan_kps.kp_case_id'),
            ])
            ->filter($filters)
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $paginator->getCollection()->transform(fn ($surat) => SuratPermohonanKpResource::make($surat)->resolve());

        return $paginator;
    }

    public function getAllPeriodes(): Collection
    {
        return Periode::orderByDesc('tahun_akademik')
            ->orderByDesc('semester')
            ->get();
    }

    public function getActivePeriode(): ?Periode
    {
        return Periode::aktif();
    }

    public function getSummaryStats(): array
    {
        $activePeriode = $this->getActivePeriode();

        $summaryStats = [
            'periode_label' => $activePeriode ? $activePeriode->nama_periode : 'Tidak Ada Periode Aktif',
            'total' => 0,
            'menunggu' => 0,
            'diterima' => 0,
            'ditolak' => 0,
        ];

        if ($activePeriode) {
            $stats = SuratPermohonanKp::active()
                ->whereHas('kpCase', fn ($q) => $q->where('periode_id', $activePeriode->id))
                ->selectRaw("
                    count(*) as total,
                    sum(case when status = 'MENUNGGU_VERIFIKASI' then 1 else 0 end) as menunggu,
                    sum(case when status = 'DITERIMA' then 1 else 0 end) as diterima,
                    sum(case when status = 'DITOLAK' then 1 else 0 end) as ditolak
                ")
                ->first();

            if ($stats) {
                $summaryStats['total'] = (int) $stats->total;
                $summaryStats['menunggu'] = (int) $stats->menunggu;
                $summaryStats['diterima'] = (int) $stats->diterima;
                $summaryStats['ditolak'] = (int) $stats->ditolak;
            }
        }

        return $summaryStats;
    }

    /**
     * Tendik: terima atau tolak pengajuan.
     */
    public function verify(
        SuratPermohonanKp $surat,
        string $status,
        ?string $catatan
    ): void {
        $statusEnum = StatusSuratPermohonanKp::from($status);

        if ($statusEnum === StatusSuratPermohonanKp::DITOLAK && blank($catatan)) {
            throw new Exception('Catatan penolakan wajib diisi saat menolak pengajuan.');
        }

        $surat->update([
            'status' => $statusEnum,
            'catatan_penolakan' => $statusEnum === StatusSuratPermohonanKp::DITOLAK
                ? $catatan
                : null,
        ]);
    }
}
