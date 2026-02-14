<?php

namespace App\Models;

use App\Enums\MoviesStatus;
use App\Enums\SeriesStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Series extends Model
{
    protected $fillable = [
        'title',
        'description',
        'e_name',
        'slug',
        'is_free'
    ];

//    public function statusLabel(): string
//    {
//        return SeriesStatus::from($this->status)->label();
//    }


    public function isFreeLabel(): string
    {
        return $this->is_free
            ? 'رایگان'
            : 'اشتراک';
    }

// کلاس‌های CSS برای is_free
    public function isFreeClasses(): string
    {
        return $this->is_free
            ? 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form'
            : 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form';
    }

    // تابعی که می‌خوایم برای ساخت خودکار اسلاگ
    public static function generateSlug($eName): string
    {
        return Str::slug($eName);
    }

    protected static function boot(): void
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

        static::updated(function ($series) {
            // فقط اگر رابطه details لود شده باشد
            if ($series->relationLoaded('details') && $series->details) {
                $currentPoster = $series->details->poster;
                $originalDetails = $series->details->getOriginal();

                if (isset($originalDetails['poster']) &&
                    $originalDetails['poster'] !== $currentPoster &&
                    $originalDetails['poster']) {
                    Storage::disk('filament')->delete($originalDetails['poster']);
                }
            }
        });

        static::deleting(function ($series) {
            if ($series->details) {
                // حذف پوستر از storage
                if ($series->details->poster) {
                    Storage::disk('filament')->delete($series->details->poster);
                }

                // حذف رکورد جزئیات
                $series->details->delete();
            }

            // حذف تریلرها
            $series->trailers()->each(function ($trailer) {
                $trailer->delete();
            });

            // حذف رکوردهای pivot از کشورها
            $series->countries()->detach();

            // حذف رکوردهای pivot از دسته‌بندی‌ها
            $series->categories()->detach();
        });

    }


    public function seasons()
    {
        return $this->hasMany(Season::class);
    }

    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'movieable', 'categorizables');
    }

    public function details(): MorphOne
    {
        return $this->morphOne(MovieDetail::class, 'movieable');
    }

    public function trailers(): MorphMany
    {
        return $this->morphMany(Trailers::class, 'trailerable');
    }

    public function countries(): MorphToMany
    {
        return $this->morphToMany(Countries::class, 'movieable', 'country_moviedetail', 'movieable_id', 'country_id');
    }

    public function media(): MorphToMany
    {
        return $this->morphToMany(Media::class, 'mediaable')
            ->withPivot('index')
            ->withTimestamps();
    }
    public function primaryMedia()
    {
        return $this->belongsToMany(Media::class, 'mediaables', 'mediaable_id', 'media_id')
            ->wherePivot('mediaable_type', self::class)
            ->wherePivot('index', true)
            ->withTimestamps();
    }

    public function persons()
    {
        return $this->morphToMany(Persons::class, 'personable', 'personables', 'personable_id', 'person_id')
            ->withPivot('role', 'index')
            ->withTimestamps();
    }

    // بازیگران
    public function actors()
    {
        return $this->persons()->wherePivot('role', 'actor');
    }

    // بازیگران اصلی (index = 1)
    public function mainActors()
    {
        return $this->persons()->wherePivot('role', 'actor')
            ->wherePivot('index', 1);
    }

    // بازیگران فرعی (index = 0)
    public function secondaryActors()
    {
        return $this->persons()->wherePivot('role', 'actor')
            ->wherePivot('index', 0);
    }

    public function directors()
    {
        return $this->persons()->wherePivot('role', 'director');
    }

    public function authors()
    {
        return $this->persons()->wherePivot('role', 'author');
    }

    public function doublers()
    {
        return $this->persons()->wherePivot('role', 'doubler');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comments::class, 'commentable')
            ->whereNull('parent_id')
            ->where('is_approved', true)
            ->where('is_visible', true)
            ->with('user', 'replies.user', 'replies.replies.user', 'likes')
            ->orderBy('created_at', 'desc');
    }

    public function allComments(): MorphMany
    {
        return $this->morphMany(Comments::class, 'commentable');
    }

    public function getCommentableTypeNameAttribute()
    {
        return 'سریال';
    }

    public function favoriteItems()
    {
        return $this->hasMany(UserFavoriteItem::class,'item_id');
    }



}
