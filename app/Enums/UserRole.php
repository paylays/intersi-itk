<?php

namespace App\Enums;

enum UserRole: string {
    case KOORPRO = 'koorpro';
    case DOSEN = 'dosen';
    case TENDIK = 'tendik';
    case MAHASISWA = 'mahasiswa';

    public function label(): string
    {
        return match($this) {
            self::KOORPRO => 'Koordinator Program Studi',
            self::DOSEN => 'Dosen',
            self::TENDIK => 'Tenaga Kependidikan',
            self::MAHASISWA => 'Mahasiswa',
        };
    }
}
