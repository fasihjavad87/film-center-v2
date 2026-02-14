<?php

namespace App\Enums;

enum TypeSection:string
{
    case Movies = 'movies';
    case Series = 'series';

    public function label(): string
    {
        return match ($this) {
            self::Movies => 'فیلم',
            self::Series => 'سریال',
        };
    }
}
