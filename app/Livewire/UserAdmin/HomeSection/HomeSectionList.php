<?php

namespace App\Livewire\UserAdmin\HomeSection;

use App\Models\HomeSection;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class HomeSectionList extends Component
{
    use WithPagination;

    public $search = '';
    public $homeSectionIdToDelete = null;
    public $homeSectionNameToDelete = '';


    public function openDeleteModal($homeSectionId, $homeSectionName)
    {
        $this->homeSectionIdToDelete = $homeSectionId;
        $this->homeSectionNameToDelete = $homeSectionName;
        $this->dispatch('show-delete-modal');
    }

    public function delete()
    {
        $homeSection = HomeSection::find($this->homeSectionIdToDelete);
        if ($homeSection) {
            $homeSection->delete();

            $this->dispatch('toast-notification', [
                'message' => 'section حذف شد.',
                'duration' => 5000
            ]);
        }
        $this->dispatch('close-delete-modal');
        $this->resetPage();
        $this->homeSectionIdToDelete = null;
        $this->homeSectionNameToDelete = '';
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $homeSections = HomeSection::query()
            ->orderBy('order')
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('order', 'like', '%' . $this->search . '%');
            })->paginate(10);
        return view('livewire.user-admin.home-section.home-section-list', ['homeSections' => $homeSections]);
    }
}
