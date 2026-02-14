<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class VideoQualities extends Model
{
    protected $fillable = [
        'video_id',
        'video_type',
        'quality',
        'file_url',
        'file_size',
        'is_dub',
        'is_sub'
    ];

    public function isDubLabel(): string
    {
        return $this->is_dub
            ? 'دارد'
            : 'ندارد';
    }

// کلاس‌های CSS برای is_free
    public function isDubClasses(): string
    {
        return $this->is_dub
            ? 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form'
            : 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form';
    }

    public function isSubLabel(): string
    {
        return $this->is_Sub
            ?'ندارد'
            : 'دارد' ;
    }

// کلاس‌های CSS برای is_free
    public function isSubClasses(): string
    {
        return $this->is_sub
            ? 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form'
            : 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form';
    }

    public function video(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'video_type', 'video_id');
    }

    /**
     * Scope for movies
     */
    public function scopeMovies($query)
    {
        return $query->where('video_type', 'movie');
    }

    /**
     * Scope for episodes
     */
    public function scopeEpisodes($query)
    {
        return $query->where('video_type', 'episode');
    }

}
