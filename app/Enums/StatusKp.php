<?php

namespace App\Enums;

enum StatusKp: string
{
    case BELUM_KP = 'BELUM_KP';
    case LULUS_KP = 'LULUS_KP';
    case TIDAK_LULUS_KP = 'TIDAK_LULUS_KP';
    
    public function label(): string
    {
        return match($this) {
            self::BELUM_KP => 'Belum KP',
            self::LULUS_KP => 'Lulus KP',
            self::TIDAK_LULUS_KP => 'Tidak Lulus KP',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::BELUM_KP => 'warning',
            self::LULUS_KP => 'success',
            self::TIDAK_LULUS_KP => 'danger',
        };
    }
}
