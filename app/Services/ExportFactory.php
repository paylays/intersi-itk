<?php

namespace App\Services;

use Exception;
use Illuminate\Container\Container;
use App\Contracts\Exportable;

class ExportFactory
{
    /**
     * @var array<string, class-string<Exportable>>
     */
    protected static $handlers = [
        'pendaftaran_kp_pdf'   => \App\Exports\Handlers\PendaftaranKpPdfHandler::class,
        'pendaftaran_kp_excel' => \App\Exports\Handlers\PendaftaranKpExcelHandler::class,
    ];

    /**
     * @param string $type Tipe export (key dari array handlers)
     * @return Exportable Instance class yang implement interface Exportable
     * @throws Exception Jika tipe export tidak terdaftar
     */
    public static function make(string $type): Exportable
    {
        if (!array_key_exists($type, self::$handlers)) {
            throw new Exception("Tipe export '$type' tidak ditemukan.");
        }
        return Container::getInstance()->make(self::$handlers[$type]);
    }
}
