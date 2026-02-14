<?php

namespace App\Services\serv;

use App\Models\SubscriptionPlans;

class planManager
{
    //    public function getPlans($search = '')
//    {
//        $plans = SubscriptionPlans::query()
//            ->with('discountCodes')
//            ->when($search, function ($query) use ($search) {
//                $query->where('name', 'like', '%' . $search . '%')
//                    ->orWhere('duration_days', 'like', '%' . $search . '%');
//            })
//            ->paginate(10);
//        return $plans;
//    }

//    public function getPlans($search = '', $paginate = 10)
//    {
//        $query = SubscriptionPlans::query();
//        $query->with(['discountCodes']);
//
//        // مدیریت جستجو
//        if ($search !== false) {
//            $search = (string) $search;
//            $query->when($search !== '', function ($q) use ($search) {
//                $q->where('name', 'like', '%' . $search . '%')
//                    ->orWhere('duration_days', 'like', '%' . $search . '%');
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
    public function getPlans(string|bool $search = '', int|string|bool $paginate = 10, array|string|null $columns = null) {
        // 1. Query base
        $query = SubscriptionPlans::query();

        // 2. Select columns
        if (is_array($columns) && count($columns)) {
            $query->select($columns);
        }
        // اگر null یا 'all' بود → select نمی‌زنیم = همه ستون‌ها

        // 3. Relations
        $query->with(['discountCodes']);

        // 4. Search
        if ($search !== false && $search !== '') {
            $search = (string) $search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('duration_days', 'like', "%{$search}%");
            });
        }

        // 5. Pagination
        if ($paginate === false || $paginate === 'all') {
            return $query->get();
        }

        $paginate = is_numeric($paginate) ? (int) $paginate : 10;

        return $query->paginate($paginate);
    }
    public function editPlan(SubscriptionPlans $plan, array $data)
    {
        $plan->name = $data['name'] ?? $plan->name;
        $plan->duration_days = $data['duration_days'] ?? $plan->duration_days;
        $plan->price = $data['price'] ?? $plan->price;
        $plan->description = $data['description'] ?? $plan->description;
        $plan->is_active = $data['is_active'] ?? $plan->is_active;


        if (isset($data['remove_discount_percent']) && $data['remove_discount_percent'] === true) {
            $plan->discount_percent = null;
        } elseif (isset($data['discount_percent'])) {
            $plan->discount_percent = $data['discount_percent'];
        }

        $plan->save();

        return $plan;
    }

    public function createPlan($data)
    {
        $planData = [
            'name' => $data['name'],
            'duration_days' => $data['duration_days'],
            'price' => $data['price'],
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'],
        ];


        if (isset($data['remove_discount_percent']) && $data['remove_discount_percent'] === true) {
            $planData['discount_percent'] = null;
        } elseif (isset($data['discount_percent'])) {
            $planData['discount_percent'] = $data['discount_percent'];
        }

        $plan = SubscriptionPlans::create($planData);

        return $plan;
    }

    public function deletePlan($planId)
    {
        $plan = SubscriptionPlans::find($planId);
        if ($plan) {
            $plan->delete();
        }
        return $plan;
    }

}
