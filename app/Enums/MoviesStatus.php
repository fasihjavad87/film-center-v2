<?php

namespace App\Enums;

enum MoviesStatus: string
{
    // case Active = 'active';
    case Publish = 'publish';
    case FutureDate = 'future_date';
    case Future = 'future';
    case Pending = 'pending';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            // self::Active => 'فعال',
            self::Publish => 'منتشر شده',
            self::FutureDate => 'انتشار زمان‌بندی‌شده',
            self::Future => 'انتشار در آینده',
            self::Pending => 'منتظر تأیید',
            self::Inactive => 'غیر فعال',
        };
    }

    public function classes(): string
    {
        return match ($this) {
            self::Publish => 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form',
            self::FutureDate => 'bg-blue-100 text-blue-800 border-blue-400/30 px-2 badge-custom-panel-form',
            self::Future => 'bg-pink-100 text-pink-800 border-pink-400/30 px-2 badge-custom-panel-form',
            self::Pending => 'bg-yellow-100 text-yellow-800 border-yellow-400/30 px-2 badge-custom-panel-form',
            self::Inactive => 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form',
        };
    }
}