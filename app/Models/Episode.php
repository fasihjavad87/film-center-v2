<?php

namespace App\Models;

use App\Enums\MoviesStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Episode extends Model
{
    protected $fillable = [
        'season_id',
        'title',
        'episode_number',
        //        'episode_url',
        //        'episode_file',
        'runtime',
        'is_free',
        'status',
        'publish_at',
    ];


    protected $casts = [
        'status' => MoviesStatus::class,
        'publish_at' => 'datetime',
        'is_free' => 'boolean',
    ];


    public function isFreeLabel(): string
    {
        return $this->is_really_free
            ? 'رایگان'
            : 'اشتراک';
    }

    // کلاس‌های CSS برای is_free
    public function isFreeClasses(): string
    {
        return $this->is_really_free
            ? 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form'
            : 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form';
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movies::class, 'movie_id');
    }


    public function qualities(): MorphMany
    {
        return $this->morphMany(VideoQualities::class, 'video');
    }

    /**
     * Get specific quality
     */
    public function quality($quality)
    {
        return $this->qualities()->where('quality', $quality)->first();
    }

    public function extras(): MorphMany
    {
        return $this->morphMany(MediaExtra::class, 'video');
    }


    /**
     * Get available qualities
     */
    public function availableQualities()
    {
        return $this->qualities()->pluck('quality')->toArray();
    }

    public function getIsReallyFreeAttribute(): bool
    {
        // اگر کل سریال رایگان باشد
        if ($this->movie && $this->movie->is_free) {
            return true;
        }

        // در غیر این صورت فقط اگر خود قسمت رایگان باشد
        return (bool) $this->is_free;
    }
}