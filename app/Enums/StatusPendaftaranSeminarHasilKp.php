<?php

namespace App\Enums;

enum StatusPendaftaranSeminarHasilKp: string
{
    case MENUNGGU_VERIFIKASI = 'MENUNGGU_VERIFIKASI';
    case LOLOS_VERIFIKASI = 'LOLOS_VERIFIKASI';
    case GAGAL_VERIFIKASI = 'GAGAL_VERIFIKASI';

    public function label(): string
    {
        return match ($this) {
            self::MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::LOLOS_VERIFIKASI => 'Lolos Verifikasi',
            self::GAGAL_VERIFIKASI => 'Gagal Verifikasi',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::MENUNGGU_VERIFIKASI => 'warning',
            self::LOLOS_VERIFIKASI => 'success',
            self::GAGAL_VERIFIKASI => 'danger',
        };
    }
}
