<?php

namespace App\Livewire\Panel;

use App\Models\UserSubscriptions;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Sidebar extends Component
{
    public $name;
    public $email;
    public $avatar;
    public bool $isActive = false;
    public $remaining;

    public function mount(): void
    {
        $user = Auth::user();

        if ($user) {
            $this->name = $user->name;
            $this->email = $user->email;
            $this->avatar = $user->avatar;
        }
        $this->isActive = UserSubscriptions::hasActiveSubscription();
        $this->remaining = UserSubscriptions::getRemainingTime($user->id);
    }

    public function render():View
    {
        return view('livewire.panel.sidebar');
    }
}
