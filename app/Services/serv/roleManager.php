<?php

namespace App\Services\serv;

use Spatie\Permission\Models\Role;

class roleManager
{
//    public function getRoles($search = '')
//    {
//        $roles = Role::query()
//            ->with('permissions')
//            ->when($search, function ($query) use ($search) {
//                $query->where('name', 'like', '%' . $search . '%');
//            })
//            ->paginate(10);
//        return $roles;
//    }

//    public function getRoles($search = '', $paginate = 10)
//    {
//        $query = Role::query();
//        $query->with(['permissions']);
//
//        // مدیریت جستجو
//        if ($search !== false) {
//            $search = (string) $search;
//            $query->when($search !== '', function ($q) use ($search) {
//                $q->where('name', 'like', '%' . $search . '%');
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

    public function getRoles(string|bool $search = '', int|string|bool $paginate = 10, array|string|null $columns = null) {
        // 1. Query base
        $query = Role::query();

        // 2. Select columns
        if (is_array($columns) && count($columns)) {
            $query->select($columns);
        }
        // اگر null یا 'all' بود → select نمی‌زنیم = همه ستون‌ها

        // 3. Relations
        $query->with(['permissions:id,name']);

        // 4. Search
        if ($search !== false && $search !== '') {
            $search = (string) $search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // 5. Pagination
        if ($paginate === false || $paginate === 'all') {
            return $query->get();
        }

        $paginate = is_numeric($paginate) ? (int) $paginate : 10;

        return $query->paginate($paginate);
    }
    public function editRole(Role $role, array $data)
    {
        $role->name = $data['name'] ?? $role->name;

        $role->syncPermissions($data['selectedPermissions']);

        $role->save();

        return $role;
    }

    public function createRole($data)
    {
        $role = Role::create([
            'name' => $data['name'],
        ]);

        return $role;
    }

    public function deleteRole($roleId)
    {
        $role = Role::find($roleId);
        if ($role) {
            $role->delete();
        }
        return $role;
    }

}
