<?php

namespace App\Enums;

enum StatusBimbingan: string
{
    case MENUNGGU_PERSETUJUAN = 'menunggu_persetujuan';
    case DISETUJUI = 'disetujui';

    public function label(): string
    {
        return match($this) {
            self::MENUNGGU_PERSETUJUAN => 'Menunggu Persetujuan',
            self::DISETUJUI => 'Disetujui',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::MENUNGGU_PERSETUJUAN => 'warning',
            self::DISETUJUI => 'success',
        };
    }
}