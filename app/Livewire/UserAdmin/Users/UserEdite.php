<?php

namespace App\Livewire\UserAdmin\Users;

use App\Enums\UserStatus;
use App\Models\User;
use App\Services\serv\userManager;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

class UserEdite extends Component
{

    use WithFileUploads;

    public User $user;
    public $name , $email , $status , $is_admin , $password , $remove_password , $avatar , $currentAvatar , $selectedRoles;

    public function mount(User $user): void
    {
        $this->user   = $user;
        $this->name   = $user->name;
        $this->email  = $user->email;
        $this->status = $user->status;
        $this->is_admin  = (bool) $user->is_admin;
        // آواتار موجود
//        $this->avatar = $user->avatar;
        $this->currentAvatar = $user->avatar;
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
    }

    protected function rules()
    {
        return [
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $this->user->id,
            'status' => 'required|in:' . implode(',', array_map(fn($case) => $case->value, UserStatus::cases())),
            'is_admin' => 'boolean',
            'password' => $this->remove_password ? 'nullable' : 'nullable|min:8',
            'avatar'   => 'nullable|image|max:2048',
            'selectedRoles' => 'array',
        ];
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'status' => $this->status,
            'is_admin' => $this->is_admin,
            'remove_password' => $this->remove_password,
            'password' => $this->password,
            'avatar' => $this->avatar,
            'currentAvatar' => $this->currentAvatar,
            'selectedRoles' => $this->selectedRoles,
        ];

        $userManager = new UserManager();
        $userManager->editUser($this->user, $data);

        session()->flash('success', 'کاربر با موفقیت ویرایش شد.');
        return redirect()->route('panelAdmin.users.index');
    }

    #[Layout('panel-admin.master')]
    public function render():View
    {
        $this->dispatch('init-custom-select');
        return view('livewire.user-admin.users.user-edite',[
            'allRoles' => Role::all(),
        ]);
    }
}
