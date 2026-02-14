<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MediaExtra extends Model
{
    protected $fillable = [
        'video_id',
        'video_type',
        'type',
        'language',
        'title',
        'file_url',
        'file_path',
        'format',
        'is_active'
    ];


    public function typeLabel(): string
    {
        return match($this->type) {
            'subtitle' => 'زیرنویس',
            'dub' => 'دوبله',
            default => 'نامشخص',
        };
    }

    public function isActiveLabel(): string
    {
        return $this->is_active
            ? 'فعال'
            : 'غیر فعال';
    }

// کلاس‌های CSS برای is_free
    public function isActiveClasses(): string
    {
        return $this->is_dub
            ? 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form'
            : 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form' ;
    }

    /**
     * این فایل مربوط به فیلم یا قسمت سریال است
     * رابطه morphTo
     */
    public function video(): MorphTo
    {
        return $this->morphTo();
    }

}
