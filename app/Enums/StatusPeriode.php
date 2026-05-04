<?php

namespace App\Enums;

enum StatusPeriode: string
{
    case AKTIF = 'aktif';
    case NONAKTIF = 'nonaktif';

    public function label(): string
    {
        return match($this) {
            self::AKTIF => 'Aktif',
            self::NONAKTIF => 'Non-Aktif',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
