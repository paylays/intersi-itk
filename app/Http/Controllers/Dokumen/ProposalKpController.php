<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProposalKp\StoreProposalKpRequest;
use App\Http\Requests\ProposalKp\VerifyProposalKpRequest;
use App\Http\Resources\ProposalKpFormResource;
use App\Models\ProposalKp;
use App\Services\Dokumen\ProposalHistoryService;
use App\Services\Dokumen\ProposalKpService;
use App\Services\Dokumen\ProposalVerificationService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProposalKpController extends Controller
{
    public function __construct(
        protected ProposalKpService $proposalService,
        protected ProposalVerificationService $verificationService,
        protected ProposalHistoryService $historyService
    ) {}

    public function index()
    {
        $user = Auth::user();

        $formData = $this->proposalService->getFormData($user);
        $proposalHistory = $this->historyService->getHistory($user);

        $responseData = ProposalKpFormResource::make($formData)->resolve();
        $responseData['proposalHistory'] = $proposalHistory;

        return Inertia::render('Proposal/Index', $responseData);
    }

    public function store(StoreProposalKpRequest $request)
    {
        try {
            $this->proposalService->uploadProposal($request->validated(), Auth::user());

            return back()->with('success', 'Proposal KP berhasil diajukan. Menunggu persetujuan dari Dosen Pembimbing dan Koordinator Program Studi.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengajukan Proposal KP. '.$e->getMessage());
        }
    }

    public function verify(VerifyProposalKpRequest $request, ProposalKp $proposal)
    {
        $this->authorize('verify', $proposal);

        try {
            $this->verificationService->verifyProposal(
                $proposal,
                $request->validated()['status'],
                Auth::user()
            );

            return back()->with('success', 'Proposal KP berhasil disetujui.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyetujui Proposal KP. '.$e->getMessage());
        }
    }
}
