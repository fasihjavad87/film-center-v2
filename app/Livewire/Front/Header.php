<?php

namespace App\Livewire\Front;

use App\Models\UserSubscriptions;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Header extends Component
{

    public $name;
    public $email;
    public $avatar;
    public bool $isActive = false;

    public function mount(): void
    {
        $user = Auth::user(); // گرفتن اطلاعات کاربر لاگین شده

        if ($user) {
            $this->name = $user->name;
            $this->email = $user->email;
            $this->avatar = $user->avatar;
        }
        $this->isActive = UserSubscriptions::hasActiveSubscription();
    }

    public function render():View
    {
        return view('livewire.front.header');
    }
}
