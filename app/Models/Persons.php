<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Storage;

class Persons extends Model
{
    protected $fillable = [
        'name',
        'e_name',
        'slug',
        'file_name',
        'file_hash_name',
        'file_path',
        'file_url',
        'date_of_birth'
    ];

    // اضافه کردن این قسمت
    protected $casts = [
        'date_of_birth' => 'date'
    ];

    protected static function booted(): void
    {
        parent::booted();

        // هنگام بروزرسانی عکس، عکس قبلی رو حذف کن
        static::updating(function ($person) {
            // اگر file_path تغییر کرده و فایل قبلی وجود داره
            if ($person->isDirty('file_path')) {
                $originalPath = $person->getOriginal('file_path');
                if ($originalPath && Storage::disk('filament')->exists($originalPath)) {
                    Storage::disk('filament')->delete($originalPath);
                }
            }
        });

        // هنگام حذف شخص، عکسش رو هم حذف کن
        static::deleting(function ($person) {
            if ($person->file_path && Storage::disk('filament')->exists($person->file_path)) {
                Storage::disk('filament')->delete($person->file_path);
            }
        });
    }


    public function movies()
    {
        return $this->morphedByMany(Movies::class, 'personable', 'personables', 'person_id', 'personable_id')
            ->withPivot('role', 'index')
            ->withTimestamps();
    }

    public function series()
    {
        return $this->morphedByMany(Series::class, 'personable', 'personables', 'person_id', 'personable_id')
            ->withPivot('role', 'index')
            ->withTimestamps();
    }

    /**
     * نقش‌ها
     */

    public function asActor()
    {
        return $this->movies()->wherePivot('role', 'actor');
    }

    public function asMainActor()
    {
        return $this->movies()
            ->wherePivot('role', 'actor')
            ->wherePivot('index', 1);
    }

    public function asSecondaryActor()
    {
        return $this->movies()
            ->wherePivot('role', 'actor')
            ->wherePivot('index', 0);
    }

    public function asDirector()
    {
        return $this->movies()->wherePivot('role', 'director');
    }

    public function asAuthor()
    {
        return $this->movies()->wherePivot('role', 'author');
    }

    public function asDoubler()
    {
        return $this->movies()->wherePivot('role', 'doubler');
    }

}
