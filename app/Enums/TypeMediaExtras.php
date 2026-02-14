<?php

namespace App\Enums;

enum TypeMediaExtras:string
{
    case Subtitle = 'subtitle';
    case Dub = 'dub';

    public function label(): string
    {
        return match($this) {
            self::Dub => 'دوبله',
            self::Subtitle => 'زیرنویس',
        };
    }
}
