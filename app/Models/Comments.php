<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comments extends Model
{
    protected $fillable = [
        'user_id',
        'commentable_id',
        'commentable_type',
        'parent_id',
        'content',
        'is_spoiler',
        'is_approved',
        'is_visible'
    ];

    protected $casts = [
        'is_spoiler'   => 'boolean',
        'is_approved'  => 'boolean',
        'is_visible'   => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(CommentLike::class, 'comment_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(CommentReport::class, 'comment_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Nested Replies – Up To 3 Levels
    |--------------------------------------------------------------------------
    */

    public function scopeWithNestedReplies($query, $levels = 3)
    {
        // سطح 1
        $query->with([
            'user',
            'commentable',
            'replies.user',
            'replies.commentable',
            'replies.likes',
        ]);

        // سطح 2
        if ($levels >= 2) {
            $query->with([
                'replies.replies.user',
                'replies.replies.commentable',
                'replies.replies.likes',
            ]);
        }

        // سطح 3
        if ($levels >= 3) {
            $query->with([
                'replies.replies.replies.user',
                'replies.replies.replies.commentable',
                'replies.replies.replies.likes',
            ]);
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getUserReactionAttribute()
    {
        if (!auth()->check()) return null;

        $reaction = $this->likes->firstWhere('user_id', auth()->id());

        return $reaction
            ? ($reaction->is_like ? 'like' : 'dislike')
            : null;
    }

    public function getLikesCountAttribute()
    {
        return $this->likes->where('is_like', true)->count();
    }

    public function getDislikesCountAttribute()
    {
        return $this->likes->where('is_like', false)->count();
    }


    public function canReply(): bool
    {
        $level = 0;
        $current = $this;

        while ($current->parent) {
            $level++;
            $current = $current->parent;

            if ($level >= 2) {
                return false;
            }
        }

        return true;
    }

    public function isForMovie(): bool
    {
        return $this->commentable_type === Movies::class;
    }

    public function isForSeries(): bool
    {
        return $this->commentable_type === Series::class;
    }

    public function getCommentableTitleAttribute()
    {
        return $this->commentable->title ?? 'حذف شده';
    }

    public function getCommentableTypeNameAttribute()
    {
        return match ($this->commentable_type) {
            Movies::class => 'فیلم',
            Series::class => 'سریال',
            default => class_basename($this->commentable_type),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Admin Query Builder
    |--------------------------------------------------------------------------
    */

    public static function getAdminCommentsQuery($conditions = [], $filterType = 'all', $searchTitle = '')
    {
        $query = self::with(self::getNestedRelations())
            ->withCount([
                'likes as likes_count' => fn($q) => $q->where('is_like', true),
                'likes as dislikes_count' => fn($q) => $q->where('is_like', false),
            ])
            ->whereNull('parent_id')
            ->where($conditions);

        if ($filterType !== 'all') {
            $query->where('commentable_type', $filterType);
        }

        if ($searchTitle && $filterType !== 'all') {
            $query->whereHas('commentable', function ($q) use ($searchTitle) {
                $q->where('title', 'like', "%{$searchTitle}%");
            });
        }

        return $query->orderBy('created_at', 'desc');
    }

    /*
    |--------------------------------------------------------------------------
    | Static Relations Utility
    |--------------------------------------------------------------------------
    */

    public static function getNestedRelations(): array
    {
        return [
            'user',
            'likes',
            'commentable',
            'parent', // اضافه کردن این خط
            'replies.user',
            'replies.commentable',
            'replies.parent', // اضافه کردن این خط
            'replies.likes',
            'replies.replies.user',
            'replies.replies.commentable',
            'replies.replies.parent', // اضافه کردن این خط
            'replies.replies.likes',
            'replies.replies.replies.user',
            'replies.replies.replies.commentable',
            'replies.replies.replies.parent', // اضافه کردن این خط
            'replies.replies.replies.likes',
        ];
    }
}
