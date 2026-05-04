<?php

namespace App\Enums;

enum Semester: string
{
    case GANJIL = 'ganjil';
    case GENAP = 'genap';

    public function label(): string
    {
        return match($this) {
            self::GANJIL => 'Ganjil',
            self::GENAP => 'Genap',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
