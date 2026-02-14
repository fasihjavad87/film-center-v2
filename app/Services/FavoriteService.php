<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserFavoriteList;
use App\Models\UserFavoriteItem;
use Illuminate\Support\Collection;

class FavoriteService
{
    public function getUserLists(User $user = null): Collection
    {
        if (!$user) {
            return collect();
        }

        return UserFavoriteList::where('user_id', $user->id)
            ->with(['limitedItems']) // فقط آیتم‌های محدود شده را لود کن
            ->withCount('items') // تعداد کل آیتم‌ها
            ->get();
    }

    public function toggleItem($listId, $itemId, $itemType, User $user = null)
    {
        if (!$user) {
            return false;
        }

        $list = UserFavoriteList::where('id', $listId)
            ->where('user_id', $user->id)
            ->first();

        if (!$list) {
            return false;
        }

        $exists = UserFavoriteItem::where([
            'list_id' => $listId,
            'item_id' => $itemId,
            'item_type' => $itemType
        ])->first();

        if($exists){
            $exists->delete();
            return 'removed';
        } else {
            UserFavoriteItem::create([
                'list_id' => $listId,
                'item_id' => $itemId,
                'item_type' => $itemType,
            ]);
            return 'added';
        }
    }

    public function isItemInAnyList($itemId, $itemType, User $user = null): bool
    {
        if (!$user) {
            return false;
        }

        return UserFavoriteItem::where('item_id', $itemId)
            ->where('item_type', $itemType)
            ->whereHas('list', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->exists();
    }
}
