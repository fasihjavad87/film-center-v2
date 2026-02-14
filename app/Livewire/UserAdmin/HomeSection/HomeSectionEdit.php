<?php

namespace App\Livewire\UserAdmin\HomeSection;

use App\Models\Category;
use App\Models\HomeSection;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class HomeSectionEdit extends Component
{
    public $homeSection;
    public $title , $type , $filter_type , $filter_value = null , $limit , $order , $is_active;
    public $type_imdb, $type_category;
    public $allCategories = [];

    public function mount(HomeSection $homeSection)
    {
        $this->homeSection = $homeSection;
        $this->title = $homeSection->title;
        $this->type = $homeSection->type;
        $this->filter_type = $homeSection->filter_type;
        $this->filter_value = $homeSection->filter_value;
        $this->limit = $homeSection->limit;
        $this->order = $homeSection->order;
        $this->is_active = (bool) $homeSection->is_active;
        $this->allCategories = Category::all();
        if ($this->filter_type == 'category') {
            $this->type_category = $homeSection->filter_value;
        }elseif($this->filter_type == 'high_imdb'){
            $this->type_imdb = $homeSection->filter_value;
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

        $this->homeSection->update([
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
    public function render():View
    {
        return view('livewire.user-admin.home-section.home-section-edit');
    }
}
