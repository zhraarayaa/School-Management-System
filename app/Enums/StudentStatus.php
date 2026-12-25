<?php

namespace App\Enums;

enum StudentStatus: string
{
    case Aktif = 'Aktif';
    case Pindah = 'Pindah';
    case Lulus = 'Lulus';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
