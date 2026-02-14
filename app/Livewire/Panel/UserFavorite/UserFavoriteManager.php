<?php

namespace App\Livewire\Panel\UserFavorite;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use App\Models\UserFavoriteList;
use Livewire\Component;

class UserFavoriteManager extends Component
{
    public $lists;

    // متغیرهای مربوط به مودال (فقط ایجاد)
    public $listNameInput = '';

    public function mount()
    {
        $this->loadLists();
    }

    public function loadLists()
    {
        $this->lists = auth()
            ->user()
            ->favoriteLists()
            ->with(['items' => function($query) {
                $query->latest()
                    ->take(4)
                    ->with([
                        'movie.details',
                        'movie.primaryMedia',
                        'series.details',
                        'series.primaryMedia'
                    ]);
            }])
            ->withCount('items')
            ->latest()
            ->get();
    }

    public function saveList()
    {
        $this->validate([
            'listNameInput' => 'required|min:3|max:50|string'
        ]);

        try {
            // ایجاد لیست جدید
            $list = UserFavoriteList::create([
                'user_id' => auth()->id(),
                'name' => $this->listNameInput
            ]);

            $this->dispatch('toast-notification', [
                'title' => 'موفق',
                'message' => 'لیست با موفقیت ایجاد شد',
                'type' => 'success'
            ]);

            // پاک کردن فیلد و ارسال event برای بستن مودال
            $this->listNameInput = '';
            $this->dispatch('list-created');

            $this->loadLists();

        } catch (\Exception $e) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'عملیات با خطا مواجه شد: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    // گوش دادن به event حذف آیتم
    public function getListeners()
    {
        return [
            'item-removed' => 'loadLists',
        ];
    }

    #[Layout('panel.master')]
    public function render(): View
    {
        return view('livewire.panel.user-favorite.user-favorite-manager');
    }
}
