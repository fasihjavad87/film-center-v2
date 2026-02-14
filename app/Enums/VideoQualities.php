<?php

namespace App\Enums;

enum VideoQualities:string
{
    case LD = '360';
    case SD = '480';
    case HD = '720';
    case FHD = '1080';
    case UHD = '2160';

    public function label(): string
    {
        return match ($this) {
            self::LD => '360',
            self::SD => '480',
            self::HD => '720',
            self::FHD => '1080',
            self::UHD => '2160',
        };
    }
}
