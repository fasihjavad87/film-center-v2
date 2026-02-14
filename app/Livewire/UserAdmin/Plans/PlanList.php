<?php

namespace App\Livewire\UserAdmin\Plans;

use App\Models\SubscriptionPlans;
use App\Services\serv\planManager;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class PlanList extends Component
{

    use WithPagination;

    public $search = '';
    public $planIdToDelete = null;
    public $planNameToDelete = '';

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
                        message: 'لیست پلن ها با موفقیت بارگذاری شد.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS
            );
        }
    }



    public function openDeleteModal($planId , $planName)
    {
        $this->planIdToDelete = $planId;
        $this->planNameToDelete = $planName;
        $this->dispatch('show-delete-modal');
    }

    public function delete()
    {
        $planManager = new planManager();
        $plan = $planManager->deletePlan($this->planIdToDelete);
        if ($plan) {
            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'اشتراک حذف شد.',
                'duration' => 5000
            ]);
        }
        $this->dispatch('close-delete-modal');
        $this->resetPage();
        $this->planIdToDelete = null;
        $this->planNameToDelete = '';
    }


    #[Layout('panel-admin.master')]
    public function render():View
    {
        $planManager = new PlanManager();
        $plans = $planManager->getPlans($this->search);
//        $plans = SubscriptionPlans::query()
//            ->with('discountCodes')
//            ->when($this->search, function ($query) {
//                $query->where('name', 'like', '%' . $this->search . '%')
//                    ->orWhere('duration_days', 'like', '%' . $this->search . '%');
//            })
//            ->paginate(10);
        return view('livewire.user-admin.plans.plan-list' , ['plans' => $plans]);
    }
}
