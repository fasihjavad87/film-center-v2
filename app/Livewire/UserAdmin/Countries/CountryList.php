<?php

namespace App\Livewire\UserAdmin\Countries;

use App\Models\Countries;
use App\Services\serv\countryManager;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class CountryList extends Component
{

    use WithPagination;

    public $search = '';
    public $countryIdToDelete = null;
    public $countryNameToDelete = '';

    public bool $initialLoaded = false;
    public function rendered()
    {
        if (!$this->initialLoaded) {
            $this->initialLoaded = true;

            $this->js(<<<'JS'
            setTimeout(() => {
                window.dispatchEvent(new CustomEvent('toast-notification', {
                    detail: [{
                        title: 'موفق',
                        message: 'لیست کشور ها با موفقیت بارگذاری شد.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS
            );
        }
    }


    public function openDeleteModal($countryId, $countryName)
    {
        $this->countryIdToDelete = $countryId;
        $this->countryNameToDelete = $countryName;
        $this->dispatch('show-delete-modal');
    }

    public function delete()
    {
        $countryManager = new countryManager();
        $country = $countryManager->deleteCountry($this->countryIdToDelete);
        if ($country) {
            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'کشور حذف شد.',
                'duration' => 5000
            ]);
        }
        $this->dispatch('close-delete-modal');
        $this->resetPage();
        $this->countryIdToDelete = null;
        $this->countryNameToDelete = '';
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $countryManager = new countryManager();
        $countries = $countryManager->getCountries($this->search);
//        $countries = Countries::query()
//            ->when($this->search, function ($query) {
//                $query->where('name_en', 'like', '%' . $this->search . '%')
//                    ->orWhere('name_fa', 'like', '%' . $this->search . '%');
//            })->paginate(10);
        return view('livewire.user-admin.countries.country-list', [
            'countries' => $countries,
        ]);
    }
}
