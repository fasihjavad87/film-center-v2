<?php

namespace App\Livewire\UserAdmin\Permissions;

use App\Services\serv\permissionManager;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;

class PermissionsList extends Component
{
    use WithPagination;

    public $search = '';
    public $permissionIdToDelete = null;
    public $permissionNameToDelete = '';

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
                        message: 'لیست مجوز ها با موفقیت بارگذاری شد.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS
            );
        }
    }


    public function openDeleteModal($permissionId , $permissionName)
    {
        $this->permissionIdToDelete = $permissionId;
        $this->permissionNameToDelete = $permissionName;
        // $this->dispatch('show-delete-modal');
        $this->dispatch(
            'show-delete-modal',
            permissionId: $this->permissionIdToDelete,  // توجه: پارامترها تغییر کرده
            permissionName: $this->permissionNameToDelete
        );
    }

    public function delete()
    {
        $permissionManager = new permissionManager();
        $permission = $permissionManager->deletePermission($this->permissionIdToDelete);
        if ($permission) {
            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'مجوز حذف شد.',
                'duration' => 5000
            ]);
        }
        $this->dispatch('close-delete-modal');
        $this->resetPage();
        $this->permissionIdToDelete = null;
        $this->permissionNameToDelete = '';
    }


    #[Layout('panel-admin.master')]
    public function render():View
    {
        $permissionManager = new PermissionManager();
        $permissions = $permissionManager->getPermission($this->search);
//        $permissions = Permission::query()
//            ->when($this->search, function ($query) {
//                $query->where('name', 'like', '%' . $this->search . '%');
//            })->paginate(20);
        return view('livewire.user-admin.permissions.permissions-list', ['permissions' => $permissions]);
    }
}