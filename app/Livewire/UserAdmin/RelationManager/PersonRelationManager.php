<?php

namespace App\Livewire\UserAdmin\RelationManager;

use App\Models\Persons;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Modelable;
use Livewire\Component;

class PersonRelationManager extends Component
{
    /**
     * آرایه IDهای اشخاص که از طریق wire:model با کامپوننت والد همگام‌سازی می‌شود.
     */
    #[Modelable]
    public array $selectedPersonIds = [];

    /**
     * آرایه IDهای اشخاص که به عنوان "اصلی" (Index) انتخاب شده‌اند.
     * می‌توانند چند نفر باشند.
     */

    public array $indexPersonIds = [];

    /**
     * نقش فعلی (مثلاً actor, director, author, doubler)
     */
    public string $componentId; // شناسه منحصر به فرد
    public string $role = 'actor';
    // اضافه کردن فیلد جستجو
    public string $search = '';
    public $personIdToDelete = null;

    /**
     * مجموعه‌ای از تمام اشخاص موجود که در مودال نمایش داده می‌شوند.
     */
    public Collection $availablePersons;

    /**
     * مجموعه‌ای از آبجکت‌های اشخاص که قبلاً در والد انتخاب شده‌اند.
     */
    public Collection $selectedPersonItems;
    public $initialIndexPersonIds = [];
    public $showIndexControls = true; // پیش‌فرض true
    protected $listeners = ['syncIndexIds'];

    public function mount($role = 'actor', $componentId = null, $showIndexControls = true, $initialIndexPersonIds = [])
    {
        $this->role = $role;
        $this->showIndexControls = $showIndexControls;
        $this->componentId = $componentId ?? 'person-relation-' . uniqid();
        $this->initialIndexPersonIds = $initialIndexPersonIds;
        $this->indexPersonIds = $this->initialIndexPersonIds;

        $this->loadPersons();
        $this->loadSelectedItems();
    }
    // متد جدید برای لود اشخاص با قابلیت جستجو
    // متد برای لود اشخاص با قابلیت جستجو
    private function loadPersons(): void
    {
        $query = Persons::latest();

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('e_name', 'like', "%{$this->search}%");
            });
        }

        $this->availablePersons = $query->limit(50)->get();
    }

    // متد برای اعمال جستجو با Enter
    public function applySearch(): void
    {
        $this->loadPersons();
    }

    // متد برای پاک کردن جستجو
    public function clearSearch(): void
    {
        $this->search = '';
        $this->loadPersons();
    }


    // متد جدید برای sync indexها از والد
    public function syncIndexIds($indexIds)
    {
        $this->indexPersonIds = $indexIds;
    }


    /**
     * آبجکت‌های اشخاص را بر اساس IDهای موجود در $selectedPersonIds لود می‌کند.
     */
    private function loadSelectedItems(): void
    {
        if (empty($this->selectedPersonIds)) {
            $this->selectedPersonItems = new Collection();
        } else {
            $this->selectedPersonItems = Persons::whereIn('id', $this->selectedPersonIds)
                ->orderByRaw('FIELD(id, ' . implode(',', $this->selectedPersonIds) . ')')
                ->get();
        }
    }

    /**
     * بررسی می‌کند که آیا یک شخص انتخاب شده است یا خیر.
     */
    public function isSelected(int $personId): bool
    {
        return in_array($personId, $this->selectedPersonIds);
    }

    /**
     * بررسی می‌کند که آیا یک شخص به عنوان index انتخاب شده است یا خیر.
     */
    public function isIndex(int $personId): bool
    {
        return in_array($personId, $this->indexPersonIds);
    }

    /**
     * باز کردن مودال انتخاب شخص
     */
    public function openSelectionModal(): void
    {
        $this->dispatch('open-person-modal-' . $this->componentId);
    }

    /**
     * باز کردن مودال حذف شخص
     */
    public function openDeletePersonModal($id)
    {
        $this->personIdToDelete = $id;
        $this->dispatch('show-person-delete-modal-' . $this->componentId);
    }

    /**
     * تأیید حذف شخص
     */
    public function confirmDeletePerson(): void
    {
        if (!$this->personIdToDelete) {
            return;
        }

        // حذف شخص از آرایه انتخاب‌شده‌ها
        $this->selectedPersonIds = array_values(array_filter(
            $this->selectedPersonIds,
            fn($id) => $id !== $this->personIdToDelete
        ));

        // حذف شخص از آرایه indexها اگر وجود داشت
        $this->indexPersonIds = array_values(array_filter(
            $this->indexPersonIds,
            fn($id) => $id !== $this->personIdToDelete
        ));

        // به‌روزرسانی لیست انتخاب‌شده‌ها
        $this->loadSelectedItems();
        $this->dispatch('close-person-delete-modal-' . $this->componentId);
        $this->personIdToDelete = null;
    }

    /**
     * افزودن یا حذف یک شخص از آرایه انتخاب شده‌ها.
     */
    public function toggleSelection(int $personId): void
    {
        if ($this->isSelected($personId)) {
            // حذف ID از آرایه
            $this->selectedPersonIds = array_values(array_filter(
                $this->selectedPersonIds,
                fn($id) => $id !== $personId
            ));

            // حذف از indexها اگر وجود داشت
            $this->indexPersonIds = array_values(array_filter(
                $this->indexPersonIds,
                fn($id) => $id !== $personId
            ));

        } else {
            // افزودن ID به آرایه
            $this->selectedPersonIds[] = $personId;
        }

        // پس از تغییر، آبجکت‌های انتخاب شده را دوباره لود کنید
        $this->loadSelectedItems();
    }

    /**
     * افزودن یا حذف یک شخص از آرایه indexها.
     */
    public function toggleIndex(int $personId): void
    {
        if ($this->isIndex($personId)) {
            // حذف از indexها
            $this->indexPersonIds = array_values(array_filter(
                $this->indexPersonIds,
                fn($id) => $id !== $personId
            ));
        } else {
            // افزودن به indexها
            $this->indexPersonIds[] = $personId;
        }

        // ارسال indexهای به‌روز شده به والد
        $this->dispatch('indexIdsUpdated',
            role: $this->role,
            indexIds: $this->indexPersonIds
        );
    }

    /**
     * تأیید انتخاب و بستن مودال.
     */
    public function confirmSelection(): void
    {
        // بستن مودال
        $this->dispatch('close-person-modal-' . $this->componentId);
    }

    public function render():View
    {
        // همیشه مطمئن شوید که آیتم‌های لود شده به روز هستند.
        $this->loadSelectedItems();

        return view('livewire.user-admin.relation-manager.person-relation-manager');
    }
}
