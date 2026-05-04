<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranSeminarHasilKp;
use App\Traits\ServesStorageFiles;

class PendaftaranSeminarHasilKpPdfController extends Controller
{
    use ServesStorageFiles;

    public function viewFile(PendaftaranSeminarHasilKp $pendaftaranSeminarHasilKp, string $type)
    {

        return $this->serveFile($pendaftaranSeminarHasilKp->getFilePathMap(), $type);
    }
}
