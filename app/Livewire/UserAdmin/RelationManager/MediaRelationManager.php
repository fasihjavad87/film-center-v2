<?php

namespace App\Livewire\UserAdmin\RelationManager;

use App\Models\Media;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Modelable;
use Livewire\Attributes\On;
use Livewire\Component;

class MediaRelationManager extends Component
{
    #[Modelable]
    public array $selectedMediaIds = [];

    // #[Modelable]
    public ?int $primaryMediaId = null;

    public $mediaIdToDelete = null;
    public string $search = '';

    public Collection $availableMedia;
    public Collection $selectedMediaItems;

    public function mount($primaryMediaId = null): void
    {
        if ($primaryMediaId !== null) {
            $this->primaryMediaId = (int) $primaryMediaId;
        }

        $this->loadMedia();
        $this->loadSelectedItems();
    }

    #[On('set-primary-media')]
    public function setPrimaryMedia($mediaId): void
    {
        if ($mediaId !== null) {
            $this->primaryMediaId = (int) $mediaId;
        }
    }

    public function loadMedia(): void
    {
        $query = Media::latest();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('title', 'like', "%{$this->search}%");
            });
        }
        $this->availableMedia = $query->limit(50)->get();
        // dd($this->availableMedia);
        // $this->dispatch('media-loaded');
    }

    public function applySearch(): void
    {
        $this->loadMedia();
        // $this->dispatch('search-applied');
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->loadMedia();
    }

    /**
     * آبجکت‌های رسانه (مدل‌ها) را بر اساس IDهای موجود در $selectedMediaIds لود می‌کند.
     */
    private function loadSelectedItems(): void
    {
        if (empty($this->selectedMediaIds)) {
            $this->selectedMediaItems = new Collection();
        } else {
            // اطمینان از حفظ ترتیب IDها در Collection
            $this->selectedMediaItems = Media::whereIn('id', $this->selectedMediaIds)
                ->orderByRaw('FIELD(id, ' . implode(',', $this->selectedMediaIds) . ')')
                ->get();
        }
    }

    /**
     * باز کردن مودال انتخاب رسانه با Dispatch کردن یک رویداد.
     */
    public function openSelectionModal(): void
    {
        // ارسال مقادیر فعلی به مودال
        $this->dispatch(
            'open-media-modal',
            selectedIds: $this->selectedMediaIds,
            primaryId: $this->primaryMediaId
        );
    }

    /**
     * تأیید انتخاب و بستن مودال.
     */
    public function confirmSelection($selectedIds, $primaryId): void
    {
        // به‌روزرسانی مقادیر نهایی
        $this->selectedMediaIds = $selectedIds;
        $this->primaryMediaId = $primaryId;

        // ارسال به والد (MovieCreate)
        $this->dispatch('primaryMediaChanged', mediaId: $primaryId)->to('user-admin.movies.movie-create');

        // لود مجدد آیتم‌های انتخاب شده
        $this->loadSelectedItems();

        // بستن مودال
        $this->dispatch('close-media-modal');
    }

    public function openDeleteMediaModal($id)
    {
        $this->mediaIdToDelete = $id;
        $this->dispatch('show-media-delete-modal', mediaId: $id);
    }

    public function confirmDeleteMedia(): void
    {
        if (!$this->mediaIdToDelete) {
            return;
        }

        // حذف رسانه از آرایه انتخاب‌شده‌ها
        $this->selectedMediaIds = array_values(array_filter(
            $this->selectedMediaIds,
            fn($id) => $id !== $this->mediaIdToDelete
        ));

        // اگر رسانه اصلی حذف شد، یکی دیگه رو جایگزین کن
        if ($this->primaryMediaId === $this->mediaIdToDelete) {
            $this->primaryMediaId = $this->selectedMediaIds[0] ?? null;

            // اطلاع به والد
            $this->dispatch('primaryMediaChanged', mediaId: $this->primaryMediaId)->to('user-admin.movies.movie-create');
        }

        // به‌روزرسانی لیست انتخاب‌شده‌ها
        $this->loadSelectedItems();
        $this->dispatch('close-media-delete-modal');
        $this->mediaIdToDelete = null;
    }

    public function setPrimary(int $mediaId): void
    {
        if (in_array($mediaId, $this->selectedMediaIds)) {
            $this->primaryMediaId = $mediaId;

            // ارسال به والد (MovieCreate)
            $this->dispatch('primaryMediaChanged', mediaId: $mediaId)->to('user-admin.movies.movie-create');

            // مرتب‌سازی مجدد آرایه
            $this->selectedMediaIds = array_values(array_filter(
                $this->selectedMediaIds,
                fn($id) => $id !== $mediaId
            ));
            array_unshift($this->selectedMediaIds, $mediaId);

            $this->loadSelectedItems();
        }
    }

    public function render()
    {
        $this->loadSelectedItems();

        return view('livewire.user-admin.relation-manager.media-relation-manager');
    }
}