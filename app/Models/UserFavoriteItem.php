<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserFavoriteItem extends Model
{
    protected $fillable = ['list_id','item_id','item_type'];

    public function list(): BelongsTo
    {
        return $this->belongsTo(UserFavoriteList::class, 'list_id');
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movies::class, 'item_id');
    }

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class, 'item_id');
    }
}
