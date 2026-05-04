<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\ProposalKp;
use App\Services\Pdf\LembarPengesahanProposalPdfService;
use App\Traits\ServesStorageFiles;
use Exception;
use Illuminate\Support\Facades\Auth;

class ProposalPdfController extends Controller
{
    use ServesStorageFiles;

    public function __construct(
        protected LembarPengesahanProposalPdfService $pengesahanService
    ) {}

    public function view(ProposalKp $proposal)
    {
        $this->authorize('view', $proposal);

        $filePath = storage_path('app/public/' . $proposal->file_path);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File proposal tidak ditemukan.');
        }

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function downloadLembarPengesahan(ProposalKp $proposal)
    {
        $this->authorize('downloadLembarPengesahan', $proposal);

        try {
            return $this->pengesahanService->generatePdf($proposal, Auth::user());
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
