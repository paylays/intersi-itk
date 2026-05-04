<?php

namespace App\Enums;

enum StatusSuratPermohonanKp: string
{
    case MENUNGGU_VERIFIKASI = 'MENUNGGU_VERIFIKASI';
    case DITERIMA             = 'DITERIMA';
    case DITOLAK              = 'DITOLAK';

    public function label(): string
    {
        return match($this) {
            self::MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::DITERIMA            => 'Diterima',
            self::DITOLAK             => 'Ditolak',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::MENUNGGU_VERIFIKASI => 'warning',
            self::DITERIMA            => 'success',
            self::DITOLAK             => 'danger',
        };
    }
}
