<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class UserFavoriteItem extends Model
{
    protected $fillable = ['list_id', 'item_id', 'item_type'];

    public function list(): BelongsTo
    {
        return $this->belongsTo(UserFavoriteList::class, 'list_id');
    }

    public function item(): MorphTo
    {
        return $this->morphTo();
    }
}