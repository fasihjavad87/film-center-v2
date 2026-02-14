<?php

// namespace App\Models;

// use App\Enums\ContentType;
// use App\Enums\MoviesStatus;
// use App\Enums\SeriesStatus;
// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\BelongsToMany;
// use Illuminate\Database\Eloquent\Relations\MorphMany;
// use Illuminate\Database\Eloquent\Relations\MorphOne;
// use Illuminate\Database\Eloquent\Relations\MorphToMany;
// use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Str;

// class Movies extends Model
// {
// protected $fillable = [
// 'title',
// 'description',
// 'e_name',
// 'slug',
// 'content_type',
// 'playback_status',
// 'status',
// 'runtime',
// 'is_free',
// 'publish_at'
// // 'movie_url',
// // 'movie_file'
// ];

// protected $casts = [
// 'content_type' => ContentType::class,
// 'status' => MoviesStatus::class,
// 'playback_status' => SeriesStatus::class,
// 'scheduled_publish_at' => 'datetime',
// 'publish_at' => 'datetime',
// 'is_free' => 'boolean',
// ];


// public function statusLabel(): string
// {
// return MoviesStatus::from($this->status)->label();
// }

// public function statusLabel(): string
// {
// return match ($this->status->value) {
// // 'active' => 'فعال',
// // 'inactive' => 'غیر فعال',
// 'publish' => 'منتشر شده',
// 'future_date' => 'انتشار زمان‌بندی‌شده',
// 'future' => 'انتشار در آینده',
// 'pending' => 'منتظر تأیید',
// 'inactive' => 'غیر فعال',
// default => 'نامشخص',
// };
// }

// // متد برای کلاس CSS وضعیت
// public function statusClasses(): string
// {
// return match ($this->status->value) {
// // 'active' => 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form',
// // 'inactive' => 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form',
// 'publish' => 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form',
// 'future_date' => 'bg-blue-100 text-blue-800 border-blue-400/30 px-2 badge-custom-panel-form',
// 'future' => 'bg-yellow-100 text-yellow-800 border-yellow-400/30 px-2 badge-custom-panel-form',
// 'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-400/30 px-2 badge-custom-panel-form',
// 'inactive' => 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form',
// default => 'bg-gray-200 text-gray-600 px-2 badge-custom-panel-form',
// };
// }

// public function statusLabel(): string
// {
// return $this->status->label();
// }

// public function statusClasses(): string
// {
// return $this->status->classes();
// }

// public function isFreeLabel(): string
// {
// return $this->is_free
// ? 'رایگان'
// : 'اشتراک';
// }

// // کلاس‌های CSS برای is_free
// public function isFreeClasses(): string
// {
// return $this->is_free
// ? 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form'
// : 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form';
// }


// // تابعی که می‌خوایم برای ساخت خودکار اسلاگ
// public static function generateSlug($eName): string
// {
// return Str::slug($eName);
// }

// protected static function boot(): void
// {
// parent::boot();

// static::creating(function ($model) {
// if (empty($model->slug)) {
// $model->slug = self::generateSlug($model->e_name);
// }
// });

// static::updating(function ($model) {
// if ($model->isDirty('e_name') && empty($model->slug)) {
// $model->slug = self::generateSlug($model->e_name);
// }
// });

// static::updated(function ($movie) {
// // فقط اگر رابطه details لود شده باشد
// if ($movie->relationLoaded('details') && $movie->details) {
// $currentPoster = $movie->details->poster;
// $originalDetails = $movie->details->getOriginal();

// if (
// isset($originalDetails['poster']) &&
// $originalDetails['poster'] !== $currentPoster &&
// $originalDetails['poster']
// ) {
// Storage::disk('filament')->delete($originalDetails['poster']);
// }
// }
// });

// static::deleting(function ($movie) {
// if ($movie->details) {
// // حذف پوستر از storage
// if ($movie->details->poster) {
// Storage::disk('filament')->delete($movie->details->poster);
// }

// // حذف رکورد جزئیات
// $movie->details->delete();
// }

// // حذف تریلرها
// $movie->trailers()->each(function ($trailer) {
// $trailer->delete();
// });

// // حذف رکوردهای pivot از کشورها
// $movie->countries()->detach();

// // حذف رکوردهای pivot از دسته‌بندی‌ها
// $movie->categories()->detach();
// });
// }


// public function categories(): MorphToMany
// {
// return $this->morphToMany(Category::class, 'movieable', 'categorizables');
// }

// public function details(): MorphOne
// {
// return $this->morphOne(MovieDetail::class, 'movieable');
// }

// public function trailers(): MorphMany
// {
// return $this->morphMany(Trailers::class, 'trailerable');
// }

// public function countries(): MorphToMany
// {
// return $this->morphToMany(Countries::class, 'movieable', 'country_moviedetail', 'movieable_id', 'country_id');
// }

// // در فایل app/Models/Movie.php
// public function media(): MorphToMany
// {
// return $this->morphToMany(Media::class, 'mediaable')
// ->withPivot('index')
// ->withTimestamps();
// }
// // در مدل Movies
// public function primaryMedia()
// {
// return $this->belongsToMany(Media::class, 'mediaables', 'mediaable_id', 'media_id')
// ->wherePivot('mediaable_type', self::class)
// ->wherePivot('index', true)
// ->withTimestamps();
// }

// public function persons()
// {
// return $this->morphToMany(Persons::class, 'personable', 'personables', 'personable_id', 'person_id')
// ->withPivot('role', 'index')
// ->withTimestamps();
// }

// // بازیگران
// public function actors()
// {
// return $this->persons()->wherePivot('role', 'actor');
// }

// // بازیگران اصلی (index = 1)
// public function mainActors()
// {
// return $this->persons()->wherePivot('role', 'actor')
// ->wherePivot('index', 1);
// }

// // بازیگران فرعی (index = 0)
// public function secondaryActors()
// {
// return $this->persons()->wherePivot('role', 'actor')
// ->wherePivot('index', 0);
// }

// public function directors()
// {
// return $this->persons()->wherePivot('role', 'director');
// }

// public function authors()
// {
// return $this->persons()->wherePivot('role', 'author');
// }

// public function doublers()
// {
// return $this->persons()->wherePivot('role', 'doubler');
// }

// public function comments(): MorphMany
// {
// return $this->morphMany(Comments::class, 'commentable')
// ->whereNull('parent_id')
// ->where('is_approved', true)
// ->where('is_visible', true)
// ->with('user', 'replies.user', 'replies.replies.user', 'likes')
// ->orderBy('created_at', 'desc');
// }

// public function allComments(): MorphMany
// {
// return $this->morphMany(Comments::class, 'commentable');
// }

// public function getCommentableTypeNameAttribute()
// {
// return 'فیلم';
// }


// public function qualities(): MorphMany
// {
// return $this->morphMany(VideoQualities::class, 'video');
// }

// /**
// * Get specific quality
// */
// public function quality($quality)
// {
// return $this->qualities()->where('quality', $quality)->first();
// }

// /**
// * Get available qualities
// */
// public function availableQualities(): array
// {
// return $this->qualities()->pluck('quality')->toArray();
// }

// public function extras(): MorphMany
// {
// return $this->morphMany(MediaExtra::class, 'video');
// }


// public function favoriteItems()
// {
// return $this->hasMany(UserFavoriteItem::class, 'item_id');
// }

// public function scopeMovies($query)
// {
// return $query->where('content_type', ContentType::Movie->value);
// }

// // اسکوپ برای سریال‌ها
// public function scopeSeries($query)
// {
// return $query->where('content_type', ContentType::Series->value);
// }

// public function episodes()
// {
// return $this->hasMany(Episode::class, 'movie_id')
// ->orderBy('episode_number');
// }

// // برای دسترسی آسان‌تر به آخرین قسمت
// public function lastEpisode()
// {
// return $this->hasOne(Episode::class, 'movie_id')
// ->latest('episode_number');
// }

// // برای تعداد قسمتها
// public function episodesCount()
// {
// return $this->episodes()->count();
// }

// اگر نیاز به محدود کردن فقط سریال‌ها دارید
// public function seriesEpisodes()
// {
// return $this->episodes()->where('content_type', ContentType::Series->value);
// }
// }




// <?php

namespace App\Models;

use App\Enums\ContentType;
use App\Enums\MoviesStatus;
use App\Enums\SeriesStatus;
use App\Enums\PersonRoles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Movies extends Model
{
    protected $table = 'movies';
    
    protected $fillable = [
        'title',
        'description',
        'e_name',
        'slug',
        'content_type',
        'playback_status',
        'status',
        'runtime',
        'is_free',
        'publish_at',
        'scheduled_publish_at'
    ];

    protected $casts = [
        'content_type' => ContentType::class,
        'status' => MoviesStatus::class,
        'playback_status' => SeriesStatus::class,
        'scheduled_publish_at' => 'datetime',
        'publish_at' => 'datetime',
        'is_free' => 'boolean',
    ];

    public function statusLabel(): string
    {
        return $this->status->label();
    }

    public function statusClasses(): string
    {
        return $this->status->classes();
    }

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

        static::updated(function ($movie) {
            // فقط اگر رابطه details لود شده باشد
            if ($movie->relationLoaded('details') && $movie->details) {
                $currentPoster = $movie->details->poster;
                $originalDetails = $movie->details->getOriginal();

                if (
                    isset($originalDetails['poster']) &&
                    $originalDetails['poster'] !== $currentPoster &&
                    $originalDetails['poster']
                ) {
                    Storage::disk('filament')->delete($originalDetails['poster']);
                }
            }
        });

        static::deleting(function ($movie) {
            if ($movie->details) {
                // حذف پوستر از storage
                if ($movie->details->poster) {
                    Storage::disk('filament')->delete($movie->details->poster);
                }

                // حذف رکورد جزئیات
                $movie->details->delete();
            }

            // حذف تریلرها
            $movie->trailers()->each(function ($trailer) {
                $trailer->delete();
            });

            // حذف رکوردهای pivot از کشورها
            $movie->countries()->detach();

            // حذف رکوردهای pivot از دسته‌بندی‌ها
            $movie->categories()->detach();
            
            // حذف رکوردهای pivot از رسانه‌ها
            $movie->media()->detach();
            
            // حذف رکوردهای pivot از اشخاص
            $movie->persons()->detach();
        });
    }

    /**
     * رابطه با دسته‌بندی‌ها - با فیلدهای سفارشی
     */
    public function categories(): MorphToMany
    {
        return $this->morphToMany(
            Category::class,
            'movieable', // name
            'categorizables', // table
            'movie_id', // foreignPivotKey
            'category_id', // relatedPivotKey
            'id', // parentKey
            'id' // relatedKey
        )->where('movie_type', static::class); // اضافه کردن شرط movie_type
    }

    /**
     * رابطه با کشورها - با فیلدهای سفارشی
     */
    public function countries(): MorphToMany
    {
        return $this->morphToMany(
            Countries::class,
            'movieable', // name
            'country_moviedetail', // table
            'movie_id', // foreignPivotKey
            'country_id', // relatedPivotKey
            'id', // parentKey
            'id' // relatedKey
        )->where('movie_type', static::class); // اضافه کردن شرط movie_type
    }

    /**
     * رابطه با رسانه‌ها - با فیلدهای سفارشی
     */
    public function media(): MorphToMany
    {
        return $this->morphToMany(
            Media::class,
            'mediaable', // name
            'mediaables', // table
            'movie_id', // foreignPivotKey
            'media_id', // relatedPivotKey
            'id', // parentKey
            'id' // relatedKey
        )->withPivot('index')
         ->withTimestamps()
         ->where('movie_type', static::class); // اضافه کردن شرط movie_type
    }

    /**
     * رسانه اصلی (index = true)
     */
    public function primaryMedia()
    {
        return $this->media()->wherePivot('index', true);
    }

    /**
     * رابطه با اشخاص - با فیلدهای سفارشی
     */
    public function persons(): MorphToMany
    {
        return $this->morphToMany(
            Persons::class,
            'personable', // name
            'personables', // table
            'movie_id', // foreignPivotKey
            'person_id', // relatedPivotKey
            'id', // parentKey
            'id' // relatedKey
        )->withPivot('role', 'index')
         ->withTimestamps()
         ->where('movie_type', static::class); // اضافه کردن شرط movie_type
    }

    /**
     * بازیگران
     */
    public function actors()
    {
        return $this->persons()->wherePivot('role', PersonRoles::Actor->value);
    }

    /**
     * بازیگران اصلی (index = 1)
     */
    public function mainActors()
    {
        return $this->persons()
            ->wherePivot('role', PersonRoles::Actor->value)
            ->wherePivot('index', true);
    }

    /**
     * بازیگران فرعی (index = 0)
     */
    public function secondaryActors()
    {
        return $this->persons()
            ->wherePivot('role', PersonRoles::Actor->value)
            ->wherePivot('index', false);
    }

    /**
     * کارگردانان
     */
    public function directors()
    {
        return $this->persons()->wherePivot('role', PersonRoles::Director->value);
    }

    /**
     * نویسندگان
     */
    public function authors()
    {
        return $this->persons()->wherePivot('role', PersonRoles::Author->value);
    }

    /**
     * صداپیشگان/دوبلورها
     */
    public function doublers()
    {
        return $this->persons()->wherePivot('role', PersonRoles::Doubler->value);
    }

    /**
     * جزئیات فیلم
     */
    public function details(): MorphOne
    {
        return $this->morphOne(MovieDetail::class, 'movieable');
    }

    /**
     * تریلرها
     */
    public function trailers(): MorphMany
    {
        return $this->morphMany(Trailers::class, 'trailerable');
    }

    /**
     * کیفیت‌های ویدیو
     */
    public function qualities(): MorphMany
    {
        return $this->morphMany(VideoQualities::class, 'video');
    }

    /**
     * دریافت کیفیت مشخص
     */
    public function quality($quality)
    {
        return $this->qualities()->where('quality', $quality)->first();
    }

    /**
     * دریافت کیفیت‌های موجود
     */
    public function availableQualities(): array
    {
        return $this->qualities()->pluck('quality')->toArray();
    }

    /**
     * محتوای اضافی
     */
    public function extras(): MorphMany
    {
        return $this->morphMany(MediaExtra::class, 'video');
    }

    /**
     * کامنت‌های تایید شده و قابل مشاهده
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comments::class, 'commentable', 'movie_type', 'movie_id')
            ->whereNull('parent_id')
            ->where('is_approved', true)
            ->where('is_visible', true)
            ->with('user', 'replies.user', 'replies.replies.user', 'likes')
            ->orderBy('created_at', 'desc');
    }

    /**
     * همه کامنت‌ها
     */
    public function allComments(): MorphMany
    {
        return $this->morphMany(Comments::class, 'commentable', 'movie_type', 'movie_id');
    }

    /**
     * نام نوع محتوا برای کامنت‌ها
     */
    public function getCommentableTypeNameAttribute()
    {
        return $this->content_type == ContentType::Movie ? 'فیلم' : 'سریال';
    }

    /**
     * آیتم‌های مورد علاقه
     */
    public function favoriteItems()
    {
        return $this->hasMany(UserFavoriteItem::class, 'item_id');
    }

    /**
     * اسکوپ برای فیلم‌ها
     */
    public function scopeMovies($query)
    {
        return $query->where('content_type', ContentType::Movie->value);
    }

    /**
     * اسکوپ برای سریال‌ها
     */
    public function scopeSeries($query)
    {
        return $query->where('content_type', ContentType::Series->value);
    }

    /**
     * قسمت‌های سریال
     */
    public function episodes()
    {
        return $this->hasMany(Episode::class, 'movie_id')
            ->orderBy('episode_number');
    }

    /**
     * آخرین قسمت سریال
     */
    public function lastEpisode()
    {
        return $this->hasOne(Episode::class, 'movie_id')
            ->latest('episode_number');
    }

    /**
     * تعداد قسمت‌ها
     */
    public function episodesCount()
    {
        return $this->episodes()->count();
    }

    /**
     * قسمت‌های سریال (محدود به سریال)
     */
    public function seriesEpisodes()
    {
        return $this->episodes()->where('content_type', ContentType::Series->value);
    }
}