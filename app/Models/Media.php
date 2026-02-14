<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Media extends Model
{

    use softDeletes;

    protected $fillable = [
        'name','file_name', 'slug', 'path', 'url', 'mime_type', 'extension', 'title', 'description', 'size', 'user_id',
    ];

    public function mediaables(): MorphToMany
    {
        return $this->morphedByMany(self::class, 'mediaable');
    }
    public function movies(): MorphToMany
    {
        return $this->morphedByMany(Movies::class, 'mediaable')
            ->withPivot('index')
            ->withTimestamps();
    }
    public function series(): MorphToMany
    {
        return $this->morphedByMany(Series::class, 'mediaable')
            ->withPivot('index')
            ->withTimestamps();
    }


    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
