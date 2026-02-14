<?php

namespace App\Livewire\UserAdmin\Countries;

use App\Models\Category;
use App\Models\Countries;
use App\Services\serv\countryManager;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class CountryEdite extends Component
{

    public Countries $country;

    public $name_en;
    public $name_fa;
    public $code;

    public function mount(Countries $country): void
    {
        $this->country = $country;
        $this->name_en     = $country->name_en;
        $this->name_fa   = $country->name_fa;
        $this->code     = $country->code;
    }

    protected function rules()
    {
        return [
            'name_en'   => 'required|string|max:255|unique:countries,name_en,' . $this->country->id,
            'name_fa' => 'required|string|max:255|unique:countries,name_fa,' . $this->country->id,
            'code'   => 'required|string|max:255|unique:countries,code,' . $this->country->id,
        ];
    }


    public function save()
    {
        $this->validate();
        $data = [
            'name_en'   => $this->name_en,
            'name_fa'   => $this->name_fa,
            'code'   => $this->code,
        ];
        $countryManager = new countryManager();
        $editCountry = $countryManager->editCountry($this->country, $data);

        session()->flash('success', 'کشور با موفقیت ویرایش شد.');
        $this->redirect(route('panelAdmin.countries.index'));
//        return $this->redirect(route('panelAdmin.countries.index'), navigate: true);
    }

    #[Layout('panel-admin.master')]
    public function render():View
    {
        return view('livewire.user-admin.countries.country-edite');
    }
}
