<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\SuratPermohonanKp;
use App\Traits\ServesStorageFiles;

class SuratPermohonanKpPdfController extends Controller
{
    use ServesStorageFiles;

    public function viewFile(SuratPermohonanKp $suratPermohonanKp, string $type)
    {
        return $this->serveFile($suratPermohonanKp->getFilePathMap(), $type);
    }
}
