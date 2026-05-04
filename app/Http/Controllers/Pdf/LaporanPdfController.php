<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\LaporanKp;
use App\Services\Pdf\LembarPengesahanLaporanPdfService;
use App\Traits\ServesStorageFiles;
use Exception;
use Illuminate\Support\Facades\Auth;

class LaporanPdfController extends Controller
{
    use ServesStorageFiles;

    public function __construct(
        protected LembarPengesahanLaporanPdfService $pengesahanService
    ) {}

    public function view(LaporanKp $laporan)
    {
        $this->authorize('view', $laporan);

        $filePath = storage_path('app/public/' . $laporan->file_path);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File laporan tidak ditemukan.');
        }

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function downloadLembarPengesahan(LaporanKp $laporan)
    {
        $this->authorize('downloadLembarPengesahan', $laporan);

        try {
            return $this->pengesahanService->generatePdf($laporan, Auth::user());
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
