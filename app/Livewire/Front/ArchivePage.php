<?php

namespace App\Livewire\Front;

use App\Models\HomeSection;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ArchivePage extends Component
{

    public $section;
    public $items = [];

    public function mount($section)
    {
        $this->section = HomeSection::findOrFail($section);

        // کامل‌ترین حالت فراخوانی
        $this->items = $this->section->getAllItems();
    }

    #[Layout('front.master')]
    public function render(): View
    {
        return view('livewire.front.archive-page');
    }
}
