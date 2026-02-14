<?php

namespace App\Livewire\Front;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class Footer extends Component
{
    public function render():View
    {
        return view('livewire.front.footer');
    }
}
