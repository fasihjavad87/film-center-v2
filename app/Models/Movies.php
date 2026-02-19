<?php

namespace App\Models;

use App\Enums\ContentType;
use App\Enums\MoviesStatus;
use App\Enums\SeriesStatus;
use App\Enums\PersonRoles;
use Illuminate\Database\Eloquent\Model;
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

    // -----------------------------
    // LABEL & CSS HELPERS
    // -----------------------------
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
        return $this->is_free ? 'رایگان' : 'اشتراک';
    }

    public function isFreeClasses(): string
    {
        return $this->is_free
            ? 'bg-green-100 text-green-800 border-green-400/30 px-2 badge-custom-panel-form'
            : 'bg-red-100 text-red-800 border-red-400/30 px-2 badge-custom-panel-form';
    }

    public static function generateSlug($eName): string
    {
        return Str::slug($eName);
    }

    // -----------------------------
    // BOOT
    // -----------------------------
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
                if ($movie->details->poster) {
                    Storage::disk('filament')->delete($movie->details->poster);
                }
                $movie->details->delete();
            }

            $movie->trailers()->each(fn($trailer) => $trailer->delete());
            $movie->countries()->detach();
            $movie->categories()->detach();
            $movie->media()->detach();
            $movie->persons()->detach();
        });
    }

    // -----------------------------
    // CATEGORIES
    // -----------------------------
    public function categories(): MorphToMany
    {
        return $this->morphToMany(
            Category::class,
            'movieable',
            'categorizables',
            'movieable_id',
            'category_id'
        )->withTimestamps();
    }

    // -----------------------------
    // COUNTRIES
    // -----------------------------
    public function countries(): MorphToMany
    {
        return $this->morphToMany(
            Countries::class,
            'movieable',
            'country_moviedetail',
            'movieable_id',
            'country_id'
        )->withTimestamps();
    }

    // -----------------------------
    // MEDIA
    // -----------------------------
    public function media(): MorphToMany
    {
        return $this->morphToMany(
            Media::class,
            'mediaable',
            'mediaables',
            'mediaable_id',
            'media_id'
        )->withPivot('index')
            ->withTimestamps();
    }

    public function primaryMedia()
    {
        return $this->media()->wherePivot('index', true);
    }

    // -----------------------------
    // PERSONS
    // -----------------------------
    public function persons(): MorphToMany
    {
        return $this->morphToMany(
            Persons::class,
            'personable',
            'personables',
            'personable_id',
            'person_id'
        )->withPivot('role', 'index')
            ->withTimestamps();
    }

    public function actors()
    {
        return $this->persons()->wherePivot('role', PersonRoles::Actor->value);
    }

    public function mainActors()
    {
        return $this->actors()->wherePivot('index', true);
    }

    public function secondaryActors()
    {
        return $this->actors()->wherePivot('index', false);
    }

    public function directors()
    {
        return $this->persons()->wherePivot('role', PersonRoles::Director->value);
    }

    public function authors()
    {
        return $this->persons()->wherePivot('role', PersonRoles::Author->value);
    }

    public function doublers()
    {
        return $this->persons()->wherePivot('role', PersonRoles::Doubler->value);
    }

    // -----------------------------
    // DETAILS
    // -----------------------------
    public function details(): MorphOne
    {
        return $this->morphOne(MovieDetail::class, 'movieable');
    }

    // -----------------------------
    // TRAILERS
    // -----------------------------
    public function trailers(): MorphMany
    {
        return $this->morphMany(Trailers::class, 'trailerable');
    }

    // -----------------------------
    // VIDEO QUALITIES
    // -----------------------------
    public function qualities(): MorphMany
    {
        return $this->morphMany(VideoQualities::class, 'video');
    }

    public function quality($quality)
    {
        return $this->qualities()->where('quality', $quality)->first();
    }

    public function availableQualities(): array
    {
        return $this->qualities()->pluck('quality')->toArray();
    }

    // -----------------------------
    // MEDIA EXTRAS
    // -----------------------------
    public function extras(): MorphMany
    {
        return $this->morphMany(MediaExtra::class, 'video');
    }

    // -----------------------------
    // COMMENTS
    // -----------------------------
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
        return $this->content_type == ContentType::Movie ? 'فیلم' : 'سریال';
    }

    // -----------------------------
    // FAVORITE ITEMS
    // -----------------------------
    public function favoriteItems(): MorphMany
    {
        return $this->morphMany(UserFavoriteItem::class, 'item', 'item_type', 'item_id');
    }

    // -----------------------------
    // SCOPES
    // -----------------------------
    public function scopeMovies($query)
    {
        return $query->where('content_type', ContentType::Movie->value);
    }

    public function scopeSeries($query)
    {
        return $query->where('content_type', ContentType::Series->value);
    }

    // -----------------------------
    // EPISODES (SERIES)
    // -----------------------------
    public function episodes()
    {
        return $this->hasMany(Episode::class, 'movie_id')
            ->orderBy('episode_number');
    }

    public function lastEpisode()
    {
        return $this->hasOne(Episode::class, 'movie_id')
            ->latest('episode_number');
    }

    public function episodesCount()
    {
        return $this->episodes()->count();
    }

    public function seriesEpisodes()
    {
        return $this->episodes()->where('content_type', ContentType::Series->value);
    }
}