<?php

namespace App\Models;

use App\Enums\ContentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'e_name', 'slug'];

    // تابعی که می‌خوایم برای ساخت خودکار اسلاگ
    public static function generateSlug($eName)
    {
        return Str::slug($eName);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = self::generateSlug($model->e_name);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('e_name') && empty($model->slug)) {
                $model->slug = self::generateSlug($model->e_name);
            }
        });
    }

    // public function movies(): MorphToMany
    // {
    //     return $this->morphedByMany(Movies::class, 'movieable', 'categorizables');
    // }
    // در مدل Category
    // public function allContents(): MorphToMany
    // {
    //     return $this->morphedByMany(
    //         Movies::class,
    //         'movieable',
    //         'categorizables',
    //         'category_id',
    //         'movie_id',
    //         'id',
    //         'id',
    //         'movie_type'
    //     );
    // }

    public function movies(): MorphToMany
    {
        return $this->morphedByMany(
            Movies::class,
            'movieable',      // morph name
            'categorizables', // pivot table
            'category_id',    // foreignPivotKey روی جدول واسط
            'movieable_id'    // relatedPivotKey روی جدول واسط
        )->withPivot('movie_type')
            ->withTimestamps();
    }



    // public function movies()
    // {
    //     return $this->allContents()->where('content_type', ContentType::Movie->value);
    // }

    // public function series()
    // {
    //     return $this->allContents()->where('content_type', ContentType::Series->value);
    // }
}