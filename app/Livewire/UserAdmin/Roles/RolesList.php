<?php

namespace App\Livewire\UserAdmin\Roles;

use App\Services\serv\roleManager;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class RolesList extends Component
{
    use WithPagination;

    public $search = '';
    public $roleIdToDelete = null;
    public $roleNameToDelete = '';

    public bool $initialLoaded = false;
    public function rendered()
    {
        if (!$this->initialLoaded) {
            $this->initialLoaded = true;

            $this->js(
                <<<'JS'
            setTimeout(() => {
                window.dispatchEvent(new CustomEvent('toast-notification', {
                    detail: [{
                        title: 'موفق',
                        message: 'لیست نقش ها با موفقیت بارگذاری شد.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS
            );
        }
    }


    public function openDeleteModal($roleId, $roleName)
    {
        $this->roleIdToDelete = $roleId;
        $this->roleNameToDelete = $roleName;
        $this->dispatch(
            'show-delete-modal',
            roleId: $this->roleIdToDelete,  // توجه: پارامترها تغییر کرده
            roleName: $this->roleNameToDelete
        );
    }


    public function delete()
    {
        $roleManager = new roleManager();
        $deletedRole = $roleManager->deleteRole($this->roleIdToDelete);
        if ($deletedRole) {
            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'نقش حذف شد.',
                'duration' => 5000
            ]);
        }
        $this->dispatch('close-delete-modal');
        $this->resetPage();
        $this->roleIdToDelete = null;
        $this->roleNameToDelete = '';
    }


    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $roleManager = new roleManager();
        $roles = $roleManager->getRoles($this->search);
        //        $roles = Role::query()
        //            ->with('permissions')
        //            ->when($this->search, function ($query) {
        //                $query->where('name', 'like', '%' . $this->search . '%');
        //            })->paginate(10);
        return view('livewire.user-admin.roles.roles-list', ['roles' => $roles]);
    }
}
