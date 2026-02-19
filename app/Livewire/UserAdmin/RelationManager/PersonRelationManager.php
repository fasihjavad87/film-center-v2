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

    public bool $showIndexControls = true;

    protected $listeners = [
        'refreshAvailablePersons' => 'loadPersons'
    ];

    public function mount($role = 'actor', $componentId = null, $showIndexControls = true, $initialIndexPersonIds = [])
    {
        $this->role = $role;
        $this->showIndexControls = $showIndexControls;
        $this->componentId = $componentId ?? 'person-relation-' . uniqid();

        // مقداردهی اولیه indexPersonIds
        if (!empty($initialIndexPersonIds)) {
            $this->indexPersonIds = $initialIndexPersonIds;
        }

        $this->loadPersons();
        $this->loadSelectedItems();
    }

    /**
     * لود اشخاص با قابلیت جستجو
     */
    public function loadPersons(): void
    {
        // dd('load persons');

        $query = Persons::latest();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('e_name', 'like', "%{$this->search}%");
            });
        }

        $this->availablePersons = $query->limit(50)->get();

        // dispatch به Alpine برای خاموش کردن لودینگ
        // $this->dispatch('persons-loaded-' . $this->componentId);
        $this->dispatch('persons-loaded-' . $this->componentId, persons: $this->availablePersons->toArray());
    }

    /**
     * اعمال جستجو با Enter
     */
    public function applySearch(): void
    {
        $this->loadPersons();
    }

    /**
     * پاک کردن جستجو
     */
    public function clearSearch(): void
    {
        $this->search = '';
        $this->loadPersons();
    }

    /**
     * لود آیتم‌های انتخاب شده
     */
    // private function loadSelectedItems(): void
    // {
    //     if (empty($this->selectedPersonIds)) {
    //         $this->selectedPersonItems = new Collection();
    //     } else {
    //         $this->selectedPersonItems = Persons::whereIn('id', $this->selectedPersonIds)
    //             ->orderByRaw('FIELD(id, ' . implode(',', $this->selectedPersonIds) . ')')
    //             ->get();
    //     }
    // }

    /**
     * لود آیتم‌های انتخاب شده
     */
    private function loadSelectedItems(): void
    {
        if (empty($this->selectedPersonIds)) {
            $this->selectedPersonItems = new Collection();
            return;
        }

        // اول اشخاص اصلی رو جدا می‌کنیم
        $primaryIds = array_intersect($this->selectedPersonIds, $this->indexPersonIds);
        $otherIds = array_diff($this->selectedPersonIds, $this->indexPersonIds);

        // مرتب‌سازی: اول اصلی‌ها، بعد بقیه
        $sortedIds = array_merge($primaryIds, $otherIds);

        $this->selectedPersonItems = Persons::whereIn('id', $sortedIds)
            ->orderByRaw('FIELD(id, ' . implode(',', $sortedIds) . ')')
            ->get();
    }

    /**
     * بررسی انتخاب بودن شخص
     */
    public function isSelected(int $personId): bool
    {
        return in_array($personId, $this->selectedPersonIds);
    }

    /**
     * بررسی اصلی بودن شخص
     */
    public function isIndex(int $personId): bool
    {
        return in_array($personId, $this->indexPersonIds);
    }

    /**
     * باز کردن مودال انتخاب شخص
     */
    // public function openSelectionModal(): void
    // {
    //     // اول مودال رو باز کن
    //     $this->dispatch(
    //         'open-person-modal-' . $this->componentId,
    //         selectedIds: $this->selectedPersonIds,
    //         primaryIds: $this->indexPersonIds,
    //         showIndexControls: $this->showIndexControls
    //     );

    //     // بعد دیتا رو لود کن
    //     $this->loadPersons();
    // }

    public function openSelectionModal(): void
    {
        // اول مودال رو باز کن (این رویداد فوراً اجرا می‌شه)
        $this->dispatch(
            'open-person-modal-' . $this->componentId,
            selectedIds: $this->selectedPersonIds,
            primaryIds: $this->indexPersonIds,
            showIndexControls: $this->showIndexControls
        );

        // بعد دیتا رو لود کن (این یک درخواست جداگانه به سرور می‌زنه)
        // dd('load persons');
        $this->loadPersons();
    }


    /**
     * باز کردن مودال حذف شخص
     */
    public function openDeletePersonModal($id)
    {
        $this->personIdToDelete = $id;
        $this->dispatch('show-person-delete-modal-' . $this->componentId, personId: $id);
    }

    /**
     * تأیید حذف شخص
     */
    // public function confirmDeletePerson(): void
    // {
    //     if (!$this->personIdToDelete) {
    //         return;
    //     }

    //     // حذف شخص از آرایه انتخاب‌شده‌ها
    //     $this->selectedPersonIds = array_values(array_filter(
    //         $this->selectedPersonIds,
    //         fn($id) => $id !== $this->personIdToDelete
    //     ));

    //     // حذف شخص از آرایه indexها اگر وجود داشت
    //     $this->indexPersonIds = array_values(array_filter(
    //         $this->indexPersonIds,
    //         fn($id) => $id !== $this->personIdToDelete
    //     ));

    //     // به‌روزرسانی لیست انتخاب‌شده‌ها
    //     $this->loadSelectedItems();

    //     // ارسال به والد برای آپدیت
    //     $this->dispatchIndexIdsToParent();

    //     $this->dispatch('close-person-delete-modal-' . $this->componentId);
    //     $this->personIdToDelete = null;
    // }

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

        // به‌روزرسانی لیست انتخاب‌شده‌ها با مرتب‌سازی جدید
        $this->loadSelectedItems();

        // ارسال به والد برای آپدیت
        $this->dispatchIndexIdsToParent();

        $this->dispatch('close-person-delete-modal-' . $this->componentId);
        $this->personIdToDelete = null;
    }


    /**
     * تأیید انتخاب از داخل مودال (از Alpine صدا زده می‌شه)
     */
    // public function confirmSelection($selectedIds, $primaryIds): void
    // {
    //     // به‌روزرسانی آرایه‌ها با مقادیر دریافتی از Alpine
    //     $this->selectedPersonIds = $selectedIds;

    //     if ($this->showIndexControls) {
    //         $this->indexPersonIds = $primaryIds;
    //         $this->dispatchIndexIdsToParent();
    //     }

    //     // به‌روزرسانی آیتم‌های انتخاب شده
    //     $this->loadSelectedItems();

    //     // بستن مودال
    //     $this->dispatch('close-person-modal-' . $this->componentId);
    // }

    /**
     * تأیید انتخاب از داخل مودال (از Alpine صدا زده می‌شه)
     */
    public function confirmSelection($selectedIds, $primaryIds): void
    {
        // به‌روزرسانی آرایه‌ها با مقادیر دریافتی از Alpine
        $this->selectedPersonIds = $selectedIds;

        if ($this->showIndexControls) {
            $this->indexPersonIds = $primaryIds;
            $this->dispatchIndexIdsToParent();
        }

        // به‌روزرسانی آیتم‌های انتخاب شده با مرتب‌سازی جدید
        $this->loadSelectedItems();

        // بستن مودال
        $this->dispatch('close-person-modal-' . $this->componentId);
    }


    /**
     * تغییر وضعیت اصلی بودن یک شخص (از طریق دکمه ستاره در کارت‌ها)
     */
    // public function togglePrimary(int $personId): void
    // {
    //     if (!$this->showIndexControls || !in_array($personId, $this->selectedPersonIds)) {
    //         return;
    //     }

    //     if ($this->isIndex($personId)) {
    //         $this->indexPersonIds = array_values(array_filter(
    //             $this->indexPersonIds,
    //             fn($id) => $id !== $personId
    //         ));
    //     } else {
    //         $this->indexPersonIds[] = $personId;
    //     }

    //     // ارسال به والد
    //     $this->dispatchIndexIdsToParent();

    //     // به‌روزرسانی نمایش
    //     $this->loadSelectedItems();
    // }

    /**
     * تغییر وضعیت اصلی بودن یک شخص (از طریق دکمه ستاره در کارت‌ها)
     */
    public function togglePrimary(int $personId): void
    {
        if (!$this->showIndexControls || !in_array($personId, $this->selectedPersonIds)) {
            return;
        }

        if ($this->isIndex($personId)) {
            $this->indexPersonIds = array_values(array_filter(
                $this->indexPersonIds,
                fn($id) => $id !== $personId
            ));
        } else {
            $this->indexPersonIds[] = $personId;
        }

        // ارسال به والد
        $this->dispatchIndexIdsToParent();

        // به‌روزرسانی نمایش با مرتب‌سازی جدید
        $this->loadSelectedItems();
    }




    /**
     * ارسال indexهای به‌روز شده به والد
     */
    private function dispatchIndexIdsToParent(): void
    {
        $this->dispatch(
            'indexIdsUpdated',
            role: $this->role,
            indexIds: $this->indexPersonIds
        );
    }

    public function render(): View
    {
        $this->loadSelectedItems();

        return view('livewire.user-admin.relation-manager.person-relation-manager', [
            'componentId' => $this->componentId,
            'role' => $this->role,
            'showIndexControls' => $this->showIndexControls
        ]);
    }
}