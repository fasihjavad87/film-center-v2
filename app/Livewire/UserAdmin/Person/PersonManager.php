<?php

namespace App\Livewire\UserAdmin\Person;

use App\Models\Persons;
use App\Services\PersonUploaderService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PersonManager extends Component
{
    use WithFileUploads, WithPagination;

    protected string $paginationTheme = 'tailwind';

    public string $activeTab = 'library';
    public $uploadedFile = null;
    public $editUploadedFile = null; // فایل جدید برای ویرایش
    public ?Persons $selectedPerson = null;
    public bool $sidebarOpen = false;
    public string $search = '';
    public array $selectedPersonIds = [];

    // فیلدهای جدید برای آپلود
    public ?string $name = null;
    public ?string $e_name = null;
    public ?string $date_of_birth = null;

    // فیلدهای برای ویرایش
    public ?string $edit_name = null;
    public ?string $edit_e_name = null;
    public ?string $edit_date_of_birth = null;

    protected array $rules = [
        'name' => 'required|string|max:255',
        'e_name' => 'required|string|max:255',
        'date_of_birth' => 'required|date',
        'uploadedFile' => 'required|file|image|max:10240',
    ];

    protected array $editRules = [
        'edit_name' => 'required|string|max:255',
        'edit_e_name' => 'required|string|max:255',
        'edit_date_of_birth' => 'required|date',
        'editUploadedFile' => 'nullable|file|image|max:10240',
    ];

    public function updatedUploadedFile()
    {
        $this->validate(['uploadedFile' => 'file|image|max:10240']);
    }

    public function updatedEditUploadedFile()
    {
        $this->validate(['editUploadedFile' => 'file|image|max:10240']);
    }

    public function savePerson(PersonUploaderService $uploader): void
    {
        $this->validate();

        // آپلود فایل و ایجاد شخص
        $uploader->upload($this->uploadedFile, [
            'name' => $this->name,
            'e_name' => $this->e_name,
            'date_of_birth' => $this->date_of_birth,
        ], Auth::id());

        // بازنشانی فرم
        $this->reset(['uploadedFile', 'name', 'e_name', 'date_of_birth']);
        $this->activeTab = 'library';
        $this->resetPage();

        $this->dispatch('message', message: 'شخص با موفقیت اضافه شد.');
    }

    /**
     * انتخاب/لغو انتخاب برای عملیات دسته‌جمعی
     */
    public function togglePersonSelection(int $personId)
    {
        $key = array_search($personId, $this->selectedPersonIds);

        if ($key !== false) {
            unset($this->selectedPersonIds[$key]);
            $this->selectedPersonIds = array_values($this->selectedPersonIds);

            if ($this->selectedPerson && $this->selectedPerson->id === $personId) {
                $this->selectedPerson = null;
                $this->sidebarOpen = false;
            }
        } else {
            $this->selectedPersonIds[] = $personId;
        }

        if (empty($this->selectedPersonIds)) {
            $this->closeSidebar();
        }
    }

    /**
     * انتخاب یک شخص برای ویرایش
     */
    public function selectPerson(int $id): void
    {
        $person = Persons::findOrFail($id);

        $this->selectedPersonIds = [];
        $this->selectedPerson = $person;
        $this->edit_name = $person->name;
        $this->edit_e_name = $person->e_name;
        $this->edit_date_of_birth = $person->date_of_birth->format('Y-m-d');
        $this->editUploadedFile = null; // ریست کردن فایل آپلود جدید

        $this->sidebarOpen = true;
    }

    public function closeSidebar(): void
    {
        $this->selectedPerson = null;
        $this->sidebarOpen = false;
        $this->reset(['edit_name', 'edit_e_name', 'edit_date_of_birth', 'editUploadedFile']);
    }

    public function updatePerson(PersonUploaderService $uploader): void
    {
        $this->validate($this->editRules);

        if ($this->selectedPerson) {
            $data = [
                'name' => $this->edit_name,
                'e_name' => $this->edit_e_name,
                'date_of_birth' => $this->edit_date_of_birth,
            ];

            // اگر فایل جدید آپلود شده
            if ($this->editUploadedFile) {
                $uploader->updateImage($this->selectedPerson, $this->editUploadedFile);
            }

            // آپدیت اطلاعات اصلی
            $this->selectedPerson->update($data);

            $this->reset(['editUploadedFile']);
            $this->closeSidebar();
            $this->dispatch('message', message: 'اطلاعات شخص بروزرسانی شد.');
            $this->resetPage();
        }
    }

    /**
     * حذف دسته‌جمعی اشخاص
     */
    public function deleteSelectedPersons(): void
    {
        if (empty($this->selectedPersonIds)) {
            $this->dispatch('message', message: 'هیچ شخصی برای حذف انتخاب نشده است.');
            return;
        }

        $personsToDelete = Persons::whereIn('id', $this->selectedPersonIds)->get();

        foreach ($personsToDelete as $person) {
            // حذف فایل فیزیکی
            if ($person->file_path) {
                Storage::disk('filament')->delete($person->file_path);
            }
            $person->delete();
        }

        $count = count($this->selectedPersonIds);
        $this->clearSelection();
        $this->dispatch('close-delete-selected-modal');
        $this->dispatch('message', message: "{$count} شخص با موفقیت حذف شدند.");
        $this->resetPage();
    }

    /**
     * حذف تکی شخص
     */
    public function deletePerson(): void
    {
        if (!$this->selectedPerson) return;

        // حذف فایل فیزیکی
        if ($this->selectedPerson->file_path) {
            Storage::disk('filament')->delete($this->selectedPerson->file_path);
        }

        $this->selectedPerson->delete();

        $this->dispatch('close-delete-modal');
        $this->closeSidebar();
        $this->dispatch('message', message: 'شخص با موفقیت حذف شد.');
        $this->resetPage();
        $this->selectedPersonIds = [];
    }

    public function clearSelection(): void
    {
        $this->reset(['selectedPersonIds', 'selectedPerson', 'sidebarOpen']);
    }

    public function applySearch()
    {
        $this->resetPage();
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $query = Persons::latest();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('e_name', 'like', "%{$this->search}%");
            });
        }

        $persons = $query->paginate(30);

        return view('livewire.user-admin.person.person-manager', compact('persons'));
    }
}
