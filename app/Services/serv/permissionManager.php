<?php

namespace App\Services\serv;

use Spatie\Permission\Models\Permission;

class permissionManager
{
//    public function getPermission($search = '')
//    {
//        $permissions = Permission::query()
//            ->when($search, function ($query) use ($search) {
//                $query->where('name', 'like', '%' . $search . '%');
//            })
//            ->paginate(20);
//        return $permissions;
//    }

//    public function getPermission($search = '', $paginate = 10)
//    {
//        $query = Permission::query();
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

    public function getPermission(string|bool $search = '', int|string|bool $paginate = 10, array|string|null $columns = null) {
        // 1. Query base
        $query = Permission::query();

        // 2. Select columns
        if (is_array($columns) && count($columns)) {
            $query->select($columns);
        }
        // اگر null یا 'all' بود → select نمی‌زنیم = همه ستون‌ها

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
    public function editPermission(Permission $permission, array $data)
    {
        $permission->name = $data['name'] ?? $permission->name;

        $permission->save();

        return $permission;
    }

    public function createPermission($data)
    {
        $permission = Permission::create([
            'name' => $data['name'],
        ]);

        return $permission;
    }

    public function deletePermission($permissionId)
    {
        $permission = Permission::find($permissionId);
        if ($permission) {
            $permission->delete();
        }
        return $permission;
    }
}
