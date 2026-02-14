<?php

namespace App\Services\serv;

use App\Models\Category;

class categoryManager
{
//    public function getCategories($search = '', $paginate = 10)
//    {
//        $query = Category::query();
//
//        // مدیریت جستجو
//        if ($search !== false) {
//            $search = (string) $search;
//            $query->when($search !== '', function ($q) use ($search) {
//                $q->where('name', 'like', '%' . $search . '%')
//                    ->orWhere('e_name', 'like', '%' . $search . '%');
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

    public function getCategories(string|bool $search = '', int|string|bool $paginate = 10, array|string|null $columns = null) {
        // 1. Query base
        $query = Category::query();

        // 2. Select columns
        if (is_array($columns) && count($columns)) {
            $query->select($columns);
        }
        // اگر null یا 'all' بود → select نمی‌زنیم = همه ستون‌ها

        // 4. Search
        if ($search !== false && $search !== '') {
            $search = (string) $search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('e_name', 'like', "%{$search}%");
            });
        }

        // 5. Pagination
        if ($paginate === false || $paginate === 'all') {
            return $query->get();
        }

        $paginate = is_numeric($paginate) ? (int) $paginate : 10;

        return $query->paginate($paginate);
    }
    public function editCategory(Category $category, array $data)
    {
        $category->name = $data['name'] ?? $category->name;
        $category->e_name = $data['e_name'] ?? $category->e_name;
        $category->slug = $data['slug'] ?? $category->slug;

        $category->save();

        return $category;
    }

    public function createCategory($data)
    {
        $category = Category::create([
            'name' => $data['name'],
            'e_name' => $data['e_name'],
            'slug' => $data['slug'],
        ]);

        return $category;
    }

    public function deleteCategory($categoryId)
    {
        $category = Category::find($categoryId);
        if ($category) {
            $category->delete();
        }
        return $category;
    }
}
