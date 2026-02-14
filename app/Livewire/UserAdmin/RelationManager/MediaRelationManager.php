<?php

namespace App\Livewire\UserAdmin\RelationManager;

use App\Models\Media;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Modelable;
use Livewire\Component;

class MediaRelationManager extends Component
{
    /**
     * آرایه IDهای رسانه که از طریق wire:model با کامپوننت والد همگام‌سازی می‌شود.
     * این ویژگی، قلب سیستم انتخاب چندتایی است.
     */
    #[Modelable]
    public array $selectedMediaIds = [];

    /**
     * ID رسانه‌ای که به عنوان "اصلی" (Primary) انتخاب شده است.
     * در اینجا به صورت داخلی مدیریت می‌شود، اما در صورت نیاز می‌توانید آن را نیز Modelable کنید.
     */

    public ?int $primaryMediaId = null;
    public $mediaIdToDelete = null ;
    public string $search = '';

    /**
     * مجموعه‌ای از تمام رسانه‌های موجود که در مودال نمایش داده می‌شوند.
     */
    public Collection $availableMedia;

    /**
     * مجموعه‌ای از آبجکت‌های رسانه که قبلاً در والد انتخاب شده‌اند (برای نمایش پیش‌نمایش).
     */
    public Collection $selectedMediaItems;

    // پراپرتی جدید برای دریافت از والد
    public ?int $initialPrimaryMediaId = null;

    public function mount($primaryMediaId = null): void
    {
        // لود تمام رسانه‌ها (شما می‌توانید در اینجا Pagination و فیلتر اضافه کنید)
//        $this->availableMedia = Media::latest()->limit(50)->get();

        // مقدار اولیه رو از والد بگیر
        $this->initialPrimaryMediaId = $primaryMediaId;

        // اگر از والد primaryMediaId اومده، از اون استفاده کن
        if ($this->initialPrimaryMediaId !== null) {
            $this->primaryMediaId = $this->initialPrimaryMediaId;
        }
        // اگر نه و selectedMediaIds خالی نیست، اولین آیتم رو انتخاب کن
        elseif (!empty($this->selectedMediaIds)) {
            $this->primaryMediaId = $this->selectedMediaIds[0];
        }

        // لود آبجکت‌های رسانه برای نمایش در بخش پیش‌نمایش
        $this->loadMedia();
        $this->loadSelectedItems();
    }

    public function loadMedia(): void
    {
        $query = Media::latest();

        if (!empty($this->search)) {
            $query->where(function ($q){
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('title', 'like', "%{$this->search}%");
            });
        }
        $this->availableMedia = $query->limit(50)->get();
    }

    public function applySearch():void
    {
        $this->loadMedia();
    }

    public function clearSearch():void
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
     * بررسی می‌کند که آیا یک رسانه انتخاب شده است یا خیر.
     */
    public function isSelected(int $mediaId): bool
    {
        return in_array($mediaId, $this->selectedMediaIds);
    }

    /**
     * باز کردن مودال انتخاب رسانه با Dispatch کردن یک رویداد.
     */
    public function openSelectionModal(): void
    {
        $this->dispatch('open-media-modal');
    }

    /**
     * افزودن یا حذف یک رسانه از آرایه انتخاب شده‌ها.
     */
    public function openDeleteMediaModal($id)
    {
        $this->mediaIdToDelete = $id;
        $this->dispatch('show-media-delete-modal');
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
        }

        // به‌روزرسانی لیست انتخاب‌شده‌ها
        $this->loadSelectedItems();
        $this->dispatch('close-media-delete-modal');
        $this->mediaIdToDelete = null;
    }


    public function toggleSelection(int $mediaId): void
    {
        if ($this->isSelected($mediaId)) {
            // حذف ID از آرایه
            $this->selectedMediaIds = array_values(array_filter($this->selectedMediaIds, fn($id) => $id !== $mediaId));

            // اگر آیتمی که حذف شد، Primary بود، Primary را به اولین آیتم (اگر وجود داشت) تغییر دهید.
            if ($this->primaryMediaId === $mediaId) {
                $this->primaryMediaId = $this->selectedMediaIds[0] ?? null;
                // وقتی primary به صورت خودکار تغییر کرد، به والد اطلاع بده
                if ($this->primaryMediaId !== null) {
                    $this->dispatch('primaryMediaChanged', mediaId: $this->primaryMediaId);
                }
            }

        } else {
            // افزودن ID به آرایه
            $this->selectedMediaIds[] = $mediaId;

            // اگر Primary هنوز تنظیم نشده، این را به عنوان Primary تنظیم کنید.
            if ($this->primaryMediaId === null) {
                $this->primaryMediaId = $mediaId;
                // وقتی primary برای اولین بار تنظیم شد، به والد اطلاع بده
                $this->dispatch('primaryMediaChanged', mediaId: $mediaId);
            }
        }

        // پس از تغییر، آبجکت‌های انتخاب شده را دوباره لود کنید تا بخش پیش‌نمایش به‌روز شود.
        $this->loadSelectedItems();
    }

    /**
     * تنظیم یک رسانه به عنوان رسانه اصلی (Primary).
     * این رسانه باید حتماً قبلاً انتخاب شده باشد.
     */
    public function setPrimary(int $mediaId): void
    {
        if ($this->isSelected($mediaId)) {
            $this->primaryMediaId = $mediaId;

            // وقتی primary تغییر کرد، به والد اطلاع بده
            $this->dispatch('primaryMediaChanged', mediaId: $mediaId);

            // بقیه کد...
            $this->selectedMediaIds = array_values(array_filter($this->selectedMediaIds, fn($id) => $id !== $mediaId));
            array_unshift($this->selectedMediaIds, $mediaId);
            $this->loadSelectedItems();
        }
    }

    /**
     * تأیید انتخاب و بستن مودال.
     */
    public function confirmSelection(): void
    {
        // در صورت نیاز، می‌توانید عملیات نهایی سازی را در اینجا انجام دهید.
        // مثلاً اطمینان حاصل کنید که primaryMediaId حتماً در selectedMediaIds وجود دارد.

        // بستن مودال با Dispatch کردن یک رویداد.
        $this->dispatch('close-media-modal');
    }


    public function render()
    {
        // همیشه مطمئن شوید که آیتم‌های لود شده به روز هستند.
        $this->loadSelectedItems();

        return view('livewire.user-admin.relation-manager.media-relation-manager', [
            // $availableMedia و $selectedMediaItems به صورت Public Property/Property Accessor در دسترس هستند.
        ]);
    }
}
