<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Services\Pdf\FormKp007PdfService;
use Exception;

class FormKp007PdfController extends Controller
{
    public function __construct(
        protected FormKp007PdfService $service
    ) {}

    public function view()
    {
        try {
            $mahasiswa = $this->mahasiswa();

            return $this->service->stream($mahasiswa);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
