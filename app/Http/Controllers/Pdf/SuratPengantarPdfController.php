<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\SuratPermohonanKp;
use App\Services\Pdf\SuratPengantarKpPdfService;
use Exception;
use Illuminate\Http\Request;

class SuratPengantarPdfController extends Controller
{
    public function __construct(
        protected SuratPengantarKpPdfService $suratPengantarService
    ) {}

    public function generate(Request $request, SuratPermohonanKp $suratPermohonanKp)
    {
        $request->validate([
            'nomor_surat_pengantar' => 'required|string|max:255',
        ]);

        try {
            $this->suratPengantarService->generateAndStore($suratPermohonanKp, $request->nomor_surat_pengantar);

            return back()->with('success', 'Surat Pengantar KP berhasil dibuat.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
