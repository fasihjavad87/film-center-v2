<?php

namespace App\Services\serv;

use App\Models\Countries;

class countryManager
{
//    public function getCountries($search = '', $paginate = 10)
//    {
//        $query = Countries::query();
//
//        // مدیریت جستجو
//        if ($search !== false) {
//            $search = (string) $search;
//            $query->when($search !== '', function ($q) use ($search) {
//                $q->where('name_en', 'like', '%' . $search . '%')
//                    ->orWhere('name_fa', 'like', '%' . $search . '%');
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
    public function getCountries(string|bool $search = '', int|string|bool $paginate = 10, array|string|null $columns = null) {
        // 1. Query base
        $query = Countries::query();

        // 2. Select columns
        if (is_array($columns) && count($columns)) {
            $query->select($columns);
        }
        // اگر null یا 'all' بود → select نمی‌زنیم = همه ستون‌ها

        // 4. Search
        if ($search !== false && $search !== '') {
            $search = (string) $search;
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                    ->orWhere('name_fa', 'like', "%{$search}%");
            });
        }

        // 5. Pagination
        if ($paginate === false || $paginate === 'all') {
            return $query->get();
        }

        $paginate = is_numeric($paginate) ? (int) $paginate : 10;

        return $query->paginate($paginate);
    }
    public function editCountry(Countries $country, array $data)
    {
        $country->name_en = $data['name_en'] ?? $country->name_en;
        $country->name_fa = $data['name_fa'] ?? $country->name_fa;
        $country->code = $data['code'] ?? $country->code;

        $country->save();

        return $country;
    }

    public function createCountry($data)
    {
        $country = Countries::create([
            'name_en' => $data['name_en'],
            'name_fa' => $data['name_fa'],
            'code' => $data['code'],
        ]);

        return $country;
    }

    public function deleteCountry($countryId)
    {
        $country = Countries::find($countryId);
        if ($country) {
            $country->delete();
        }
        return $country;
    }

}
