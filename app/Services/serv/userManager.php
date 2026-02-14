<?php

namespace App\Services\serv;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class userManager
{
//    public function getUsers($search = '')
//    {
//        $users = User::query()
//            ->with('roles')
//            ->when($search, function ($query) use ($search) {
//                $query->where('name', 'like', '%' . $search . '%')
//                    ->orWhere('email', 'like', '%' . $search . '%');
//            })
//            ->paginate(10);
//        return $users;
//    }

//    public function getUsers($search = '', $paginate = 10)
//    {
//        $query = User::query();
//        $query->with(['roles']);
//
//        // مدیریت جستجو
//        if ($search !== false) {
//            $search = (string) $search;
//            $query->when($search !== '', function ($q) use ($search) {
//                $q->where('name', 'like', '%' . $search . '%')
//                ->orWhere('email', 'like', '%' . $search . '%');
//            });
//        }
//
//        // مدیریت صفحه‌بندی
//        if ($paginate === false || $paginate === 'all') {
//            return $query->get();
//        }
//
//        $paginate = is_numeric($paginate) ? (int) $paginate : 10;
//        return $query->paginate($paginate);
//    }

    public function getUsers(string|bool $search = '', int|string|bool $paginate = 10, array|string|null $columns = null , string|bool $sortBy , string|bool $sortDir , string|bool $admin , string|bool $status) {
        // 1. Query base
        $query = User::query();

        // 2. Select columns
        if (is_array($columns) && count($columns)) {
            $query->select($columns);
        }
        // اگر null یا 'all' بود → select نمی‌زنیم = همه ستون‌ها

        // 3. Relations
        $query->with(['roles:id,name']);

        // 4. Search
        if ($search !== false && $search !== '') {
            $search = (string) $search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($admin !== null && $admin !== false && $admin !== '') {
            $admin = (string)$admin;
            if ($admin === 'admin') {
                $query->where('is_admin' , true);
            }elseif ($admin === 'user') {
                $query->where('is_admin', false);
            }
        }

        if ($status !== null && $status !== false && $status !== '' && $status !== 'all') {
            $status = (string)$status;
            $query->where('status', $status);
        }
        
        
        if($sortBy !== false && $sortBy !== '' && $sortDir !== false && $sortDir !== '') {
            $sortBy = (string) $sortBy;
            $sortDir = (string) $sortDir;
            $query->orderBy($sortBy, $sortDir);
        }

        // 5. Pagination
        if ($paginate === false || $paginate === 'all') {
            return $query->get();
        }

        $paginate = is_numeric($paginate) ? (int) $paginate : 10;

        return $query->paginate($paginate);
    }


    public function editUser(User $user, array $data)
    {
        $user->name = $data['name'] ?? $user->name;
        $user->email = $data['email'] ?? $user->email;
        $user->status = $data['status'] ?? $user->status;
        $user->is_admin = $data['is_admin'] ?? $user->is_admin;

        // رمز
        if (isset($data['remove_password']) && $data['remove_password']) {
            $user->password = null;
        } elseif (isset($data['password']) && $data['password']) {
            $user->password = Hash::make($data['password']);
        }

        // آواتار
        if (isset($data['avatar']) && $data['avatar'] instanceof \Illuminate\Http\UploadedFile) {
            $path = $data['avatar']->store('avatars', 'filament');
            $user->avatar = $path;
        } elseif (isset($data['avatar']) && empty($data['avatar'])) {
            // اگر آواتار قبلی باشد
            $user->avatar = $data['currentAvatar'];
        }

        $user->syncRoles($data['selectedRoles']);

        $user->save();

        return $user;
    }

    public function createUser($data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => $data['status'],
            'is_admin' => $data['is_admin'],
            'password' => $data['password'] ? Hash::make($data['password']) : null,
        ]);

        if (isset($data['avatar'])) {
            $path = $data['avatar']->store('avatars', 'filament');
            $user->update(['avatar' => $path]);
        }

        return $user;
    }

    public function deleteUser($userId)
    {
        $user = User::find($userId);
        if ($user) {
            $user->delete();
        }
        return $user;
    }

    public function getTrashedUsers($search = '')
    {
        $users = User::onlyTrashed()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            })
            ->paginate(10);
        return $users;
    }

    public function forceDeleteUser($userId)
    {
        $user = User::onlyTrashed()->find($userId);
        if ($user) {
            $user->forceDelete();
        }
        return $user;
    }

    public function restoreUser($userId)
    {
        $user = User::onlyTrashed()->find($userId);
        if ($user) {
            $user->restore();
        }
        return $user;
    }

}