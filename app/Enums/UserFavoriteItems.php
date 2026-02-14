<?php

namespace App\Enums;

enum UserFavoriteItems:string
{
    case Movies = 'movies';
    case Series = 'series';

    public function label(): string
    {
        return match($this) {
            self::Movies => 'فیلم',
            self::Series => 'سریال',
        };
    }
}
