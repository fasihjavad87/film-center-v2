<?php

namespace App\Livewire\UserAdmin\Users;

use App\Enums\UserStatus;
use App\Models\User;
use App\Services\serv\userManager;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;

    // #[Url('st', true , false)]
    public $sortBy = 'created_at';

    // #[Url('stD', true, false)]
    public $sortDir = 'ASC';

    #[Url('search', true, false)]
    public $search = '';

    // #[Url('admin', true, false)]
    public $admin = '';

    #[Url('status', false, false)]
    public $status = '';

    public $perPage = 10, $userIdToDelete = null, $userNameToDelete = '';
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
                        message: 'لیست کاربران با موفقیت بارگذاری شد.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS
            );
        }
    }

    public function getStatusesProperty()
    {
        return UserStatus::cases();
    }


    // public function openDeleteModal($userId , $userName)
    // {
    //     $this->userIdToDelete = $userId;
    //     $this->userNameToDelete = $userName;
    //     $this->dispatch('show-delete-modal');
    // }
    // در فایل Component
    // public function openDeleteModal($userId, $userName)
    // {
    //     $this->userIdToDelete = $userId;
    //     $this->userNameToDelete = $userName;

    //     // ارسال داده‌ها به Alpine.js
    //     // $this->dispatch(
    //     //     'show-delete-modal',
    //     //     userId: $this->userIdToDelete,
    //     //     userName: $this->userNameToDelete
    //     // );
    //     $this->dispatch('open-delete-user-modal', [
    //         'itemId' => $userId,
    //         'itemName' => $userName,
    //         'actionParams' => ['userId' => $userId] // پارامترهای متد deleteUser
    //     ]);
    // }

    // public function delete()
    // {
    //     $userManager = new UserManager();
    //     $deletedUser = $userManager->deleteUser($this->userIdToDelete);
    //     if ($deletedUser) {
    //         $this->dispatch('toast-notification', [
    //             'type' => 'success',
    //             'title' => 'موفق',
    //             'message' => 'کاربر به صورت موقت حذف شد.',
    //             'duration' => 5000
    //         ]);
    //     }
    //     $this->dispatch('close-delete-modal');
    //     $this->resetPage();
    //     $this->userIdToDelete = null;
    //     $this->userNameToDelete = '';
    // }
    // public function deleteUser($userId)
    // {
    //     $userManager = new UserManager();
    //     $deletedUser = $userManager->deleteUser($userId);

    //     if ($deletedUser) {
    //         $this->dispatch('toast-notification', [
    //             'type' => 'success',
    //             'title' => 'موفق',
    //             'message' => 'کاربر به صورت موقت حذف شد.',
    //             'duration' => 5000
    //         ]);
    //     }

    //     $this->dispatch('close-delete-user-modal');
    //     $this->resetPage();
    //     $this->userIdToDelete = null;
    //     $this->userNameToDelete = '';
    // }

    public function openDeleteModal($userId, $userName)
    {
        // استفاده از dispatchBrowserEvent
        // $this->dispatch('open-delete-user-modal', [
        //     'itemId' => $userId,
        //     'itemName' => $userName,
        //     'actionParams' => ['userId' => $userId]
        // ]);
        $this->dispatch(
            'open-delete-user-modal',
            itemId: $userId,
            itemName: $userName,
            actionParams: ['userId' => $userId]
        );
        // dd($this->dispatch('open-delete-user-modal', [
        //     'itemId' => $userId,
        //     'itemName' => $userName,
        //     'actionParams' => ['userId' => $userId]
        // ]));
    }

    public function deleteUser($userId)
    {
        $userManager = new UserManager();
        $deletedUser = $userManager->deleteUser($userId);

        if ($deletedUser) {
            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'کاربر به صورت موقت حذف شد.',
                'duration' => 5000
            ]);
        }

        // بستن مودال از طریق event
        $this->dispatch('close-delete-user-modal');
        $this->resetPage();
    }

    public function setSortBy($sortByField)
    {
        if ($this->sortBy === $sortByField) {
            $this->sortDir = ($this->sortDir == "DESC") ? 'ASC' : 'DESC';
        } else {
            $this->sortBy = $sortByField;
            $this->sortDir = 'ASC';
        }
    }

    public function setAdminSort()
    {
        $this->setSortBy('is_admin');
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        //        $users = User::query()
        //            ->with('roles')
        //            ->when($this->search, function ($query) {
        //                $query->where('name', 'like', '%' . $this->search . '%')
        //                    ->orWhere('email', 'like', '%' . $this->search . '%');
        //            })
        //            ->paginate(10);
        $userManager = new userManager();
        //        $users = $userManager->getUsers($this->search);
        $users = $userManager->getUsers(
            search: $this->search,
            paginate: $this->perPage,
            columns: ['id', 'name', 'email', 'status', 'is_admin', 'avatar', 'created_at'],
            sortBy: $this->sortBy,
            sortDir: $this->sortDir,
            admin: $this->admin,
            status: $this->status
        );
        return view('livewire.user-admin.users.user-list', [
            'users' => $users,
            'statuses' => $this->statuses
        ]);
    }
}