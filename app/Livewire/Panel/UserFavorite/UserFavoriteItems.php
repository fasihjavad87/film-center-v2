<?php

namespace App\Livewire\Panel\UserFavorite;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use App\Models\UserFavoriteItem;
use App\Models\UserFavoriteList;
use Livewire\Component;

class UserFavoriteItems extends Component
{
    #[Url]
    public $listId;

    public $list;
    public $items;
    public bool $isLoading = true;

    // متغیرهای مربوط به مودال‌ها
    public $listNameInput = '';
    public $itemToDelete = null; // برای حذف آیتم
    public $showDeleteItemModal = false;
    public $itemNameToDelete = '';
    public $itemTypeToDelete = '';

    public function mount($listId = null)
    {
        $this->listId = $listId;

        if ($this->listId) {
            $this->loadList($this->listId);

            if ($this->list) {
                $this->listNameInput = $this->list->name;
            }
        } else {
            $this->isLoading = false;
        }
    }

    public function loadList($id = null)
    {
        $this->isLoading = true;

        // اگر id ارسال نشده، از listId فعلی استفاده کن
        $id = $id ?? $this->listId;

        if (!$id) {
            $this->isLoading = false;
            return;
        }

        $this->list = UserFavoriteList::where('user_id', auth()->id())
            ->with([
                'items' => function($query) {
                    $query->with([
                        'movie.details',
                        'movie.primaryMedia',
                        'series.details',
                        'series.primaryMedia'
                    ]);
                }
            ])
            ->find($id);

        if ($this->list) {
            $this->items = $this->list->items;
            $this->listNameInput = $this->list->name;
            $this->isLoading = false;
        } else {
            // اگر لیست پیدا نشد، ریدایرکت کن به صفحه لیست‌ها
            $this->redirectRoute('panel.user-favorite-lists', navigate: true);
        }
    }

    public function updatedListId($value)
    {
        if ($value) {
            $this->loadList($value);
        } else {
            $this->list = null;
            $this->items = collect();
            $this->isLoading = false;
        }
    }

    // باز کردن مودال حذف آیتم
    public function openDeleteItemModal($itemId)
    {
        $item = UserFavoriteItem::with(['movie', 'series'])
            ->where('id', $itemId)
            ->whereHas('list', fn($q) => $q->where('user_id', auth()->id()))
            ->first();

        if (!$item) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'آیتم پیدا نشد یا دسترسی ندارید',
                'type' => 'error'
            ]);
            return;
        }

        $this->itemToDelete = $itemId;

        // تعیین نام آیتم برای نمایش در مودال
        if ($item->item_type === 'movie' && $item->movie) {
            $this->itemNameToDelete = $item->movie->title;
        } elseif ($item->item_type === 'series' && $item->series) {
            $this->itemNameToDelete = $item->series->title;
        } else {
            $this->itemNameToDelete = 'آیتم ناشناخته';
        }

        $this->itemTypeToDelete = $item->item_type === 'movie' ? 'فیلم' : 'سریال';
        $this->showDeleteItemModal = true;
        $this->dispatch('show-delete-item-modal');
    }

    // حذف آیتم
    public function deleteItem()
    {
        $item = UserFavoriteItem::where('id', $this->itemToDelete)
            ->whereHas('list', fn($q) => $q->where('user_id', auth()->id()))
            ->first();

        if (!$item) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'آیتم پیدا نشد یا دسترسی ندارید',
                'type' => 'error'
            ]);
            return;
        }

        try {
            $item->delete();

            $this->dispatch('close-delete-item-modal');

            $this->dispatch('toast-notification', [
                'title' => 'موفق',
                'message' => 'آیتم با موفقیت حذف شد',
                'type' => 'success'
            ]);

            $this->loadList(); // رفرش لیست

            // ارسال event برای آپدیت لیست‌ها در صفحه اصلی
            $this->dispatch('item-removed');

            $this->closeDeleteItemModal();

        } catch (\Exception $e) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'خطا در حذف آیتم: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    // بستن مودال حذف آیتم
    public function closeDeleteItemModal()
    {
        $this->showDeleteItemModal = false;
        $this->itemToDelete = null;
        $this->itemNameToDelete = '';
        $this->itemTypeToDelete = '';
        $this->dispatch('close-delete-item-modal');
    }

    // باز کردن مودال حذف لیست
    public function openDeleteListModal()
    {
        if (!$this->list) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'لیست پیدا نشد یا دسترسی ندارید',
                'type' => 'error'
            ]);
            return;
        }

        $this->dispatch('show-delete-list-modal');
    }

    // حذف لیست
    public function deleteList()
    {
        $list = UserFavoriteList::where('user_id', auth()->id())
            ->find($this->listId);

        if (!$list) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'لیست پیدا نشد یا دسترسی ندارید',
                'type' => 'error'
            ]);
            return;
        }

        try {
            $list->delete();

            $this->dispatch('close-delete-list-modal');

            $this->dispatch('toast-notification', [
                'title' => 'موفق',
                'message' => 'لیست با موفقیت حذف شد',
                'type' => 'success'
            ]);

            // ریدایرکت به صفحه لیست‌ها
            $this->redirectRoute('panel.user-favorite-lists', navigate: true);

        } catch (\Exception $e) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'خطا در حذف لیست: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    // ذخیره ویرایش لیست
    public function saveList()
    {
        $this->validate([
            'listNameInput' => 'required|min:3|max:50|string'
        ]);

        try {
            $list = UserFavoriteList::where('user_id', auth()->id())
                ->find($this->listId);

            if ($list) {
                $list->update(['name' => $this->listNameInput]);

                // آپدیت لیست محلی
                $this->list->name = $this->listNameInput;

                $this->dispatch('toast-notification', [
                    'title' => 'موفق',
                    'message' => 'نام لیست با موفقیت ویرایش شد',
                    'type' => 'success'
                ]);

                // ارسال event برای بستن مودال
                $this->dispatch('list-updated');

                // ارسال event برای آپدیت لیست‌ها در صفحه اصلی
                $this->dispatch('list-name-changed');
            }

        } catch (\Exception $e) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'عملیات با خطا مواجه شد: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    // گوش دادن به eventهای خارجی
    public function getListeners()
    {
        return [
            'list-updated' => 'loadList',
            'item-removed' => 'loadList',
            'list-name-changed' => 'loadList',
        ];
    }

    #[Title('جزئیات لیست علاقه‌مندی')]
    #[Layout('panel.master')]
    public function render(): View
    {
        return view('livewire.panel.user-favorite.user-favorite-items');
    }
}
