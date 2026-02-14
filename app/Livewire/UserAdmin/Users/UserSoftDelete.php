<?php

namespace App\Livewire\UserAdmin\Users;

use App\Models\User;
use App\Services\serv\userManager;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class UserSoftDelete extends Component
{

    use WithPagination;
    public $search = '', $userIdToDelete = null, $userNameToDelete = '', $userIdToRestore = null, $userNameToRestore = '';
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
                        message: 'لیست کاربران حذف شده با موفقیت بارگذاری شد.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS
            );
        }
    }


    public function openForceDeleteModal($userId, $userName)
    {
        $this->userIdToDelete = $userId;
        $this->userNameToDelete = $userName;
        // $this->dispatch('show-delete-modal');
        $this->dispatch(
            'show-delete-modal', // نام event باید دقیقاً همین باشد
            userId: $this->userIdToDelete,
            userName: $this->userNameToDelete
        );
    }

    public function forceDelete()
    {
        $userManager = new UserManager();
        $forceDeletedUser = $userManager->forceDeleteUser($this->userIdToDelete);
        if ($forceDeletedUser) {
            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'کاربر به صورت دائمی حذف شد.',
                'duration' => 5000
            ]);
        }
        $this->dispatch('close-delete-modal');
        $this->resetPage();
        $this->userIdToDelete = null;
        $this->userNameToDelete = '';
    }

    public function openRestoreModal($userId, $userName)
    {
        $this->userIdToRestore = $userId;
        $this->userNameToRestore = $userName;
        // $this->dispatch('show-restore-modal');
        $this->dispatch(
            'show-restore-modal', // نام event باید دقیقاً همین باشد
            userId: $this->userIdToRestore,
            userName: $this->userNameToRestore
        );
    }

    public function restore()
    {
        $userManager = new UserManager();
        $restoreUser = $userManager->restoreUser($this->userIdToRestore);

        if ($restoreUser) {
            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'کاربر با موفقیت بازیابی شد.',
                'duration' => 5000
            ]);
        }
        $this->dispatch('close-restore-modal');
        $this->resetPage();
        $this->userIdToRestore = null;
        $this->userNameToRestore = '';
    }


    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $userManager = new UserManager();
        $trashedUsers = $userManager->getTrashedUsers($this->search);
        //        $trashedUsers = User::onlyTrashed()
        //            ->when($this->search, function ($query) {
        //                $query->where('name', 'like', '%' . $this->search . '%')
        //                    ->orWhere('email', 'like', '%' . $this->search . '%');
        //            })
        //            ->paginate(10);
        return view('livewire.user-admin.users.user-soft-delete', ['trashedUsers' => $trashedUsers]);
    }
}