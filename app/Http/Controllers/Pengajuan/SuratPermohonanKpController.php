<?php

namespace App\Http\Controllers\Pengajuan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajuan\StoreSuratPermohonanKpRequest;
use App\Http\Requests\Pengajuan\UpdateSuratPermohonanKpRequest;
use App\Http\Resources\Pengajuan\SuratPermohonanKpResource;
use App\Models\Periode;
use App\Models\SuratPermohonanKp;
use App\Services\Dokumen\ProposalHistoryService;
use App\Services\Notification\KpActivityService;
use App\Services\Pengajuan\SuratPermohonanKpService;
use App\Traits\ServesStorageFiles;
use Exception;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class SuratPermohonanKpController extends Controller
{
    use ServesStorageFiles;

    public function __construct(
        protected SuratPermohonanKpService $service,
        protected ProposalHistoryService $proposalHistoryService,
        protected KpActivityService $activityService
    ) {
        $this->authorizeResource(SuratPermohonanKp::class, 'suratPermohonanKp');
    }

    public function index(): Response
    {
        $user = Auth::user();
        $mahasiswa = $this->mahasiswa();
        $aktivePeriode = Periode::aktif();

        $kpCase = $this->service->getKpCaseWithRelations($mahasiswa->id, $aktivePeriode?->id);

        $activeSurat = $kpCase ? $this->service->getActiveSurat($kpCase->id) : null;
        $suratHistory = $kpCase ? $this->service->getSuratHistory($kpCase->id) : collect();

        $uploadStatus = $this->service->getProposalUploadStatus($kpCase, $activeSurat);
        $mitraRef = $this->service->getMitraReference($kpCase);

        return Inertia::render('Pendaftaran/SuratPermohonanKp/Index', [
            'kpCase' => $kpCase,
            'mahasiswa' => $mahasiswa,
            'aktivePeriode' => $aktivePeriode,
            'canSubmitNew' => $this->service->canSubmitNew($kpCase, $aktivePeriode),
            'activeSurat' => $activeSurat ? SuratPermohonanKpResource::make($activeSurat)->resolve() : null,
            'suratHistory' => SuratPermohonanKpResource::collection($suratHistory)->resolve(),
            'suratPermohonanList' => $activeSurat ? collect([SuratPermohonanKpResource::make($activeSurat)->resolve()]) : collect(),
            'defaultMitra' => [
                'nama_mitra' => $mitraRef?->nama_mitra,
                'alamat_mitra' => $mitraRef?->alamat_mitra,
                'sks_lulus' => $kpCase?->pendaftaranKp?->sks_lulus,
            ],
            'isLembarAvailable' => $kpCase && $kpCase->hasDosen(),
            'canUploadProposal' => $uploadStatus['canUploadProposal'],
            'uploadProposalBlockReason' => $uploadStatus['uploadProposalBlockReason'],
            'proposal' => $kpCase?->proposalKp,
            'proposalStatus' => [
                'dosen' => $kpCase?->proposalKp?->status_dosen,
                'koorpro' => $kpCase?->proposalKp?->status_koorpro,
            ],
            'isProposalApproved' => $kpCase?->proposalKp?->isFullyApproved() ?? false,
            'proposalHistory' => $this->proposalHistoryService->getHistory($user),
            'kpActivity' => $this->activityService->getKpActivitiesByMahasiswa($mahasiswa->id, [
                'verifikasi_proposal',
                'pengajuan_surat_permohonan_kp',
                'pengajuan_surat_pengantar_kp',
            ]),
        ]);
    }

    public function store(StoreSuratPermohonanKpRequest $request)
    {
        try {
            $this->service->store(
                $request->validated(),
                $request->allFiles(),
                $this->mahasiswa()
            );

            return back()->with('success', 'Surat Permohonan KP berhasil diajukan. Menunggu verifikasi oleh Tendik FSTI.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengajukan Surat Permohonan KP: '.$e->getMessage());
        }
    }

    public function update(UpdateSuratPermohonanKpRequest $request, SuratPermohonanKp $suratPermohonanKp)
    {
        try {
            $this->service->resubmit(
                $suratPermohonanKp,
                $request->validated(),
                $request->allFiles()
            );

            return back()->with('success', 'Surat Permohonan KP berhasil diperbarui. Menunggu verifikasi oleh Tendik FSTI.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui Surat Permohonan KP: '.$e->getMessage());
        }
    }

    public function request(SuratPermohonanKp $suratPermohonanKp)
    {
        $this->authorize('request', $suratPermohonanKp);

        try {
            $this->service->requestSuratPengantarKp($suratPermohonanKp);

            return back()->with('success', 'Berhasil mengajukan Surat Pengantar KP. Surat Anda sedang diproses oleh Tendik FSTI.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengajukan Surat Pengantar KP: '.$e->getMessage());
        }
    }
}
