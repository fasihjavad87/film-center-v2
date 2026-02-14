<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserFavoriteList extends Model
{
    protected $fillable = ['user_id','name','show_all_users'];


    protected static function boot(): void
    {
        parent::boot();

        static::deleting(function ($list) {
            // حذف تمام آیتم‌های لیست
            $list->items()->each(function ($item) {
                $item->delete();
            });
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(UserFavoriteItem::class, 'list_id');
    }

    public function limitedItems()
    {
        return $this->hasMany(UserFavoriteItem::class, 'list_id')
            ->latest()
            ->limit(4)
            ->with([
                'movie.primaryMedia',
                'series.primaryMedia'
            ]);
    }

}

