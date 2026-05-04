<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\KpCase;
use App\Services\Pdf\FormKp005PdfService;
use Exception;

class FormKp005PdfController extends Controller
{
    public function __construct(
        protected FormKp005PdfService $service
    ) {}

    public function view(KpCase $kpCase)
    {
        try {
            return $this->service->stream($kpCase);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
