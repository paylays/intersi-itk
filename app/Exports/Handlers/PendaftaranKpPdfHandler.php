<?php

namespace App\Exports\Handlers;

use App\Contracts\Exportable;
use App\Services\Pendaftaran\VerifyPendaftaranKpService;
use App\Models\Periode;
use Barryvdh\DomPDF\Facade\Pdf;

class PendaftaranKpPdfHandler implements Exportable
{
    public function __construct(
        protected VerifyPendaftaranKpService $service
    ) {}

    public function download(array $filters)
    {
        $data = $this->service->getFilteredData($filters);
        
        $periode = isset($filters['periode_id']) ? Periode::find($filters['periode_id']) : null;

        $pdf = Pdf::loadView('exports.pendaftaran-kp-pdf', compact('data', 'periode'));

        $filename = 'Laporan-Pendaftaran-KP-' . now()->format('YmdHis') . '.pdf';
        
        return $pdf->download($filename);
    }
}
