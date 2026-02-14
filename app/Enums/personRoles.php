<?php

namespace App\Enums;

enum personRoles:string
{
    case Actor = 'actor';
    case Director = 'director';
    case Author = 'author';
    case Doubler = 'doubler';

    public function label(): string
    {
        return match ($this) {
            self::Author => 'نویسنده',
            self::Doubler => 'دوبلور',
            self::Actor => 'بازیگر',
            self::Director => 'کارگردان',
        };
    }
}
