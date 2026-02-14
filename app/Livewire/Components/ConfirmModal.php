<?php

namespace App\Livewire\Components;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class ConfirmModal extends Component
{

    public $modalId;
    public $show = false;
    public $title;
    public $content;
    public $icon = 'danger';
    public $confirmButtonText = 'تأیید';
    public $cancelButtonText = 'لغو';
    public $confirmButtonColor = 'red';
    public $eventName;
    public $eventData = [];

    public function mount($modalId = 'default-confirm-modal')
    {
        $this->modalId = $modalId;
    }

    protected $listeners = [
        'openConfirmModal' => 'open',
        'closeConfirmModal' => 'close'
    ];

    public function open($params = [])
    {
        // فقط اگر modalId مطابقت داشت باز بشه
        if (($params['modalId'] ?? 'default') !== $this->modalId) {
            return;
        }

        $this->title = $params['title'] ?? 'تأیید عملیات';
        $this->content = $params['content'] ?? 'آیا از انجام این عمل مطمئن هستید؟';
        $this->icon = $params['icon'] ?? 'danger';
        $this->confirmButtonText = $params['confirmButtonText'] ?? 'تأیید';
        $this->cancelButtonText = $params['cancelButtonText'] ?? 'لغو';
        $this->confirmButtonColor = $params['confirmButtonColor'] ?? 'red';
        $this->eventName = $params['eventName'] ?? null;
        $this->eventData = $params['eventData'] ?? [];

        $this->show = true;
    }

    public function close($modalId = null)
    {
        if ($modalId && $modalId !== $this->modalId) {
            return;
        }

        $this->show = false;
    }

    public function confirm()
    {
        if ($this->eventName) {
            $this->dispatch($this->eventName, ...$this->eventData);
        }

        $this->close();
    }

    public function getIconBgColor()
    {
        return match($this->icon) {
            'danger' => 'bg-red-100',
            'warning' => 'bg-yellow-100',
            'success' => 'bg-green-100',
            'info' => 'bg-blue-100',
            default => 'bg-red-100'
        };
    }

    public function getTitleColor()
    {
        return match($this->icon) {
            'danger' => 'text-red-600 dark:text-red-400',
            'warning' => 'text-yellow-600 dark:text-yellow-400',
            'success' => 'text-green-600 dark:text-green-400',
            'info' => 'text-blue-600 dark:text-blue-400',
            default => 'text-red-600 dark:text-red-400'
        };
    }

    public function getConfirmButtonColor()
    {
        return match($this->confirmButtonColor) {
            'red' => 'bg-red-600 shadow-red-500/50 hover:bg-red-700',
            'blue' => 'bg-blue-600 shadow-blue-500/50 hover:bg-blue-700',
            'green' => 'bg-green-600 shadow-green-500/50 hover:bg-green-700',
            'yellow' => 'bg-yellow-600 shadow-yellow-500/50 hover:bg-yellow-700',
            'purple' => 'bg-purple-600 shadow-purple-500/50 hover:bg-purple-700',
            default => 'bg-red-600 shadow-red-500/50 hover:bg-red-700'
        };
    }

    public function render():View
    {
        return view('livewire.components.confirm-modal');
    }
}
