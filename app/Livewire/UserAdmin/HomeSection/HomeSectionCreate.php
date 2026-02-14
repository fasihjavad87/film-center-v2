<?php

namespace App\Livewire\UserAdmin\HomeSection;

use App\Models\Category;
use App\Models\HomeSection;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class HomeSectionCreate extends Component
{
    public $title, $type, $filter_type, $filter_value = null, $limit, $order, $is_active = true;
    public $type_imdb, $type_category;
    public $allCategories = [];


    public function mount()
    {
        $this->allCategories = Category::all();
    }

    public function updatedFilterType()
    {
        if ($this->filter_type === 'category') {
            $this->allCategories = Category::all();
        }
    }


    protected $rules = [
        'title' => 'required|string|max:255',
        'type' => 'required',
        'filter_type' => 'required',
        'type_imdb' => 'nullable|string',
        'type_category' => 'nullable|string',
        'limit' => 'integer|required',
        'order' => 'required|integer',
        'is_active' => 'required|boolean',
    ];

    public function save()
    {
        $this->validate();

        if ($this->filter_type === 'high_imdb' && $this->type_imdb) {
            $this->filter_value = $this->type_imdb;
        } elseif ($this->filter_type === 'category' && $this->type_category) {
            $this->filter_value = $this->type_category;
        }

//        dd([
//            'title' => $this->title,
//            'type' => $this->type,
//            'filter_type' => $this->filter_type,
//            'filter_value' => $this->filter_value,
//            'limit' => $this->limit,
//            'order' => $this->order,
//            'is_active' => $this->is_active,
//        ]);
        $user = HomeSection::create([
            'title' => $this->title,
            'type' => $this->type,
            'filter_type' => $this->filter_type,
            'filter_value' => $this->filter_value,
            'limit' => $this->limit,
            'order' => $this->order,
            'is_active' => $this->is_active,
        ]);


        return redirect()->route("panelAdmin.homeSections.index");
//        return $this->redirect(route('panelAdmin.homeSections.index'), navigate: true);
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $this->dispatch('init-custom-select');
        return view('livewire.user-admin.home-section.home-section-create');
    }
}
