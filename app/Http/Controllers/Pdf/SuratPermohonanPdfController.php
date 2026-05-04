<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\SuratPermohonanKp;
use App\Services\Pdf\SuratPermohonanKpPdfService;
use Exception;
use Illuminate\Http\Request;

class SuratPermohonanPdfController extends Controller
{
    public function __construct(
        protected SuratPermohonanKpPdfService $suratPermohonanService
    ) {}

    public function generate(Request $request, SuratPermohonanKp $suratPermohonanKp)
    {
        $request->validate([
            'nomor_surat' => 'required|string|max:255',
        ]);

        try {
            $this->suratPermohonanService->generateAndStore($suratPermohonanKp, $request->nomor_surat);

            return back()->with('success', 'Surat Permohonan KP berhasil dibuat.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
