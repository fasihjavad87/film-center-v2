<?php

namespace App\Livewire\UserAdmin\Media;

use App\Services\serv\mediaManager as mediaService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class MediaManager extends Component
{
    use WithFileUploads, WithPagination;

    protected string $paginationTheme = 'tailwind';

    public string $activeTab = 'library';
    public $uploads = [];
    public ?int $selectedMediaId = null;
    public bool $sidebarOpen = false;
    public ?string $title = null;
    public ?string $description = null;
    public string $search = '';
    public array $selectedMediaIds = [];
    public int $trashCount = 0;

    // برای ذخیره مدیا انتخاب شده
    public $selectedMedia = null;

    protected array $rules = [
        'title' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'uploads.*' => 'file|max:10240',
    ];

    public function mount(mediaService $mediaManager)
    {
        $this->selectedMediaIds = [];
        $this->trashCount = $mediaManager->getTrashedCount();
    }

    /**
     * آپلود فایل‌ها
     */
    public function saveUploads(mediaService $mediaManager): void
    {
        $this->validate(['uploads.*' => 'required|file|max:10240']);

        $mediaManager->uploadMultiple($this->uploads, auth()->id());

        $this->reset(['uploads', 'activeTab']);
        $this->resetPage();

        $this->dispatch('message', message: 'فایل‌ها با موفقیت آپلود شدند.');
    }

    /**
     * انتخاب مدیا برای ویرایش
     */
    public function selectMedia(int $id, mediaService $mediaManager): void
    {
        $media = $mediaManager->findMedia($id);

        if ($media) {
            $this->selectedMediaId = $media->id;
            $this->selectedMedia = $media; // اضافه کردن این خط
            $this->title = $media->title;
            $this->description = $media->description;
            $this->sidebarOpen = true;

            // پاک کردن انتخاب‌های چندگانه
            $this->selectedMediaIds = [];
        }
    }

    /**
     * ویرایش مدیا
     */
    public function updateMedia(mediaService $mediaManager): void
    {
        $this->validate();

        if ($this->selectedMediaId) {
            $media = $mediaManager->findMedia($this->selectedMediaId);

            if ($media) {
                $mediaManager->updateMedia($media, [
                    'title' => $this->title,
                    'description' => $this->description,
                ]);

                $this->closeSidebar();
                $this->dispatch('message', message: 'تغییرات رسانه ذخیره شد.');
                $this->resetPage();
            }
        }
    }

    /**
     * حذف تکی مدیا
     */
    public function deleteMedia(mediaService $mediaManager): void
    {
        if ($this->selectedMediaId) {
            $mediaManager->deleteMedia($this->selectedMediaId);
            $this->trashCount = $mediaManager->getTrashedCount();

            $this->closeSidebar();
            $this->dispatch('message', message: 'رسانه با موفقیت حذف شد.');
            $this->resetPage();
            $this->selectedMediaIds = [];
        }
    }

    /**
     * حذف دسته‌جمعی
     */
    public function deleteSelectedMedia(mediaService $mediaManager): void
    {
        if (empty($this->selectedMediaIds)) {
            $this->dispatch('message', message: 'هیچ فایلی برای حذف انتخاب نشده است.');
            return;
        }

        $count = $mediaManager->deleteMultipleMedia($this->selectedMediaIds);
        $this->trashCount = $mediaManager->getTrashedCount();

        $this->clearSelection();
        $this->dispatch('close-delete-selected-modal');
        $this->dispatch('message', message: "{$count} فایل با موفقیت حذف شدند.");
        $this->resetPage();
    }

    /**
     * بازیابی دسته‌جمعی
     */
    public function restoreSelectedMedia(mediaService $mediaManager): void
    {
        if (empty($this->selectedMediaIds)) {
            $this->dispatch('message', message: 'هیچ فایلی برای بازیابی انتخاب نشده است.');
            return;
        }

        $count = $mediaManager->restoreMultipleMedia($this->selectedMediaIds);
        $this->trashCount = $mediaManager->getTrashedCount();

        $this->clearSelection();
        $this->dispatch('message', message: "{$count} فایل با موفقیت بازیابی شدند.");
        $this->resetPage();
    }

    /**
     * بازیابی دسته‌جمعی از سطل زباله
     */
    public function restoreSelectedFromTrash(mediaService $mediaManager): void
    {
        if (empty($this->selectedMediaIds)) {
            $this->dispatch('message', message: 'هیچ فایلی برای بازیابی انتخاب نشده است.');
            return;
        }

        $count = $mediaManager->restoreMultipleFromTrash($this->selectedMediaIds);
        $this->trashCount = $mediaManager->getTrashedCount();

        $this->clearSelection();
        $this->dispatch('close-restore-modal');
        $this->dispatch('message', message: "{$count} فایل با موفقیت بازیابی شدند.");
        $this->resetPage();
    }

    /**
     * حذف دائمی دسته‌جمعی از سطل زباله
     */
    public function forceDeleteSelected(mediaService $mediaManager): void
    {
        if (empty($this->selectedMediaIds)) {
            $this->dispatch('message', message: 'هیچ فایلی برای حذف دائمی انتخاب نشده است.');
            return;
        }

        $count = $mediaManager->forceDeleteMultiple($this->selectedMediaIds);
        $this->trashCount = $mediaManager->getTrashedCount();

        $this->clearSelection();
        $this->dispatch('close-force-delete-modal');
        $this->dispatch('message', message: "{$count} فایل با موفقیت حذف دائمی شدند.");
        $this->resetPage();
    }

    /**
     * خالی کردن کامل سطل زباله
     */
    public function emptyTrash(mediaService $mediaManager): void
    {
        $count = $mediaManager->emptyTrash(auth()->id());

        $this->dispatch('close-empty-trash-modal');
        $this->dispatch('message', message: "سطل زباله با موفقیت خالی شد ({$count} فایل حذف شد).");
        $this->resetPage();
    }

    /**
     * مدیریت انتخاب مدیا
     */
    public function toggleMediaSelection(int $mediaId): void
    {
        $key = array_search($mediaId, $this->selectedMediaIds);

        if ($key !== false) {
            unset($this->selectedMediaIds[$key]);
            $this->selectedMediaIds = array_values($this->selectedMediaIds);

            // اگر مدیای انتخاب شده تکی، از انتخاب چندگانه حذف شد
            if ($this->selectedMediaId === $mediaId) {
                $this->selectedMediaId = null;
                $this->selectedMedia = null; // اضافه کردن این خط
                $this->sidebarOpen = false;
            }
        } else {
            $this->selectedMediaIds[] = $mediaId;
        }
    }

    /**
     * بستن سایدبار
     */
    public function closeSidebar(): void
    {
        $this->selectedMediaId = null;
        $this->selectedMedia = null; // اضافه کردن این خط
        $this->sidebarOpen = false;
        $this->reset(['title', 'description']);
    }

    /**
     * پاک کردن تمام انتخاب‌ها
     */
    public function clearSelection(): void
    {
        $this->reset(['selectedMediaIds', 'selectedMediaId', 'selectedMedia', 'sidebarOpen', 'title', 'description']);
    }

    /**
     * اعمال جستجو
     */
    public function applySearch(): void
    {
        $this->resetPage();
    }

    /**
     * رندر کامپوننت
     */
    #[Layout('panel-admin.master')]
    public function render(mediaService $mediaManager)
    {
        $files = [];
        $stats = [];

        switch ($this->activeTab) {
            case 'library':
                $files = $mediaManager->getMedia(
                    search: $this->search,
                    paginate: 30,
                );
                break;

            case 'trash':
                $files = $mediaManager->getAllTrashedMedia($this->search, 30);
                break;

            case 'stats':
                $stats = $mediaManager->getDetailedStats();
                break;
        }

        return view('livewire.user-admin.media.media-manager', [
            'files' => $files,
            'stats' => $stats,
            'trashCount' => $this->trashCount,
        ]);
    }
}