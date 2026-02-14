<?php

namespace App\Livewire\UserAdmin\ActiveSubscriptions;

use App\Models\User;
use App\Models\SubscriptionPlans;
use App\Models\Payment;
use App\Models\UserSubscriptions;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

class ActiveSubscriptionsList extends Component
{
    use WithPagination;

//    public $searchQuery = '';
    public $filterStartDateFrom = '';
    public $filterStartDateTo = '';
    public $filterUser = '';
    public $filterPlan = '';
    public bool $initialLoaded = false;

    // برای مودال ویرایش
    public $subscriptionToEdit = null;
    public $editSubscriptionId = null;
    public $editUserId = '';
    public $editPlanId = '';
    public $editPlanDuration = 0;
    public $editStartDate = '';
    public $editEndDate = '';
    public $editIsActive = true;
    public $editPaymentId = '';
    public $editExtraDays = 0;

    // برای مودال افزودن
    public $addSubscription = false;
    public $addUserId = '';
    public $addPlanId = '';
    public $addPlanDuration = 0;
    public $addStartDate = '';
    public $addEndDate = '';
    public $addIsActive = true;
    public $addPaymentId = '';
    public $addManualEndDate = false;

    // برای مودال حذف
    public $subscriptionIdToDelete = null;
    public $subscriptionNameToDelete = '';

    // برای مودال غیرفعال‌سازی
    public $subscriptionIdToToggle = null;
    public $subscriptionNameToToggle = '';
    public $currentSubscriptionStatus = null;

    public $activeSubscriptionsDetails = null;


    public function mount()
    {
        $this->loadSubscriptions();
    }

    public function rendered()
    {
        if (!$this->initialLoaded) {
            $this->initialLoaded = true;

            $this->js(<<<'JS'
            setTimeout(() => {
                window.dispatchEvent(new CustomEvent('toast-notification', {
                    detail: [{
                        title: 'موفق',
                        message: 'لیست اشتراک های فعال با موفقیت بارگذاری شد.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS
            );
        }
    }

    public function loadSubscriptions()
    {
        // برای compatibility با ایونت‌ها
    }

    // باز کردن مودال حذف
    public function openDeleteModal($subscriptionId, $subscriptionName)
    {
        $this->subscriptionIdToDelete = $subscriptionId;
        $this->subscriptionNameToDelete = $subscriptionName;
    }

    // حذف اشتراک
    public function deleteSubscription()
    {
        DB::beginTransaction();
        try {
            $subscription = UserSubscriptions::find($this->subscriptionIdToDelete);

            if ($subscription) {
                $subscription->delete();

                DB::commit();

                $this->dispatch('toast-notification', [
                    'type' => 'success',
                    'title' => 'موفق',
                    'message' => 'اشتراک با موفقیت حذف شد.',
                    'duration' => 5000
                ]);

                $this->resetPage();
            }

        } catch (\Exception $e) {
            DB::rollBack();

            $this->dispatch('toast-notification', [
                'type' => 'error',
                'title' => 'خطا',
                'message' => 'خطا در حذف اشتراک.',
                'duration' => 5000
            ]);
        }

        // ریست کردن stateها
        $this->subscriptionIdToDelete = null;
        $this->subscriptionNameToDelete = '';
    }

    // باز کردن مودال تغییر وضعیت
    public function openToggleStatusModal($subscriptionId)
    {
        $subscription = UserSubscriptions::with(['user'])->find($subscriptionId);

        if (!$subscription) {
            $this->dispatch('toast-notification', [
                'type' => 'error',
                'title' => 'خطا',
                'message' => 'اشتراک پیدا نشد.',
                'duration' => 5000
            ]);
            return;
        }

        $this->subscriptionIdToToggle = $subscriptionId;
        $this->subscriptionNameToToggle = $subscription->user->name ?? 'نامشخص';
        $this->currentSubscriptionStatus = $subscription->is_active;
    }

// تغییر وضعیت اشتراک
    public function toggleSubscriptionStatus()
    {
        DB::beginTransaction();
        try {
            $subscription = UserSubscriptions::find($this->subscriptionIdToToggle);

            if ($subscription) {
                $newStatus = !$subscription->is_active;
                $subscription->update([
                    'is_active' => $newStatus,
                ]);

                DB::commit();

                $statusText = $newStatus ? 'فعال' : 'غیرفعال';

                $this->dispatch('toast-notification', [
                    'type' => 'success',
                    'title' => 'موفق',
                    'message' => "اشتراک کاربر «{$this->subscriptionNameToToggle}» با موفقیت {$statusText} شد.",
                    'duration' => 5000
                ]);

                $this->subscriptionIdToToggle = null;
                $this->subscriptionNameToToggle = '';
                $this->currentSubscriptionStatus = null;

                $this->resetPage();
            }

        } catch (\Exception $e) {
            DB::rollBack();

            $this->dispatch('toast-notification', [
                'type' => 'error',
                'title' => 'خطا',
                'message' => 'خطا در تغییر وضعیت اشتراک.',
                'duration' => 5000
            ]);

            $this->subscriptionIdToToggle = null;
            $this->subscriptionNameToToggle = '';
            $this->currentSubscriptionStatus = null;
        }
    }

// بستن مودال تغییر فعالیت
    public function closeToggleStatusModal()
    {
        $this->subscriptionIdToToggle = null;
        $this->subscriptionNameToToggle = '';
        $this->currentSubscriptionStatus = null;
    }

    // دکمه افزودن اشتراک جدید
    public function openAddSubscriptionModal()
    {
        $this->resetAddForm();
        $this->addStartDate = now()->format('Y-m-d\TH:i');
        $this->calculateAddEndDate();
    }

    // محاسبه تاریخ پایان بر اساس پلن در حالت افزودن
    public function calculateAddEndDate()
    {
        if (!$this->addManualEndDate) {
            if ($this->addPlanId) {
                $plan = SubscriptionPlans::find($this->addPlanId);
                if ($plan) {
                    $this->addPlanDuration = $plan->duration_days ?? 30;
                } else {
                    $this->addPlanDuration = 30;
                }
            } else {
                $this->addPlanDuration = 30;
            }

            if ($this->addStartDate) {
                $startDate = Carbon::parse($this->addStartDate);
                $this->addEndDate = $startDate->copy()->addDays($this->addPlanDuration)->format('Y-m-d\TH:i');
            }
        }
    }

    // وقتی پلن تغییر کرد در حالت افزودن
    public function updatedAddPlanId($value)
    {
        if ($value) {
            $this->addManualEndDate = false;
        }
        $this->calculateAddEndDate();
    }

    // وقتی تاریخ شروع تغییر کرد در حالت افزودن
    public function updatedAddStartDate($value)
    {
        if ($value && !$this->addManualEndDate) {
            $this->calculateAddEndDate();
        }
    }

    // وقتی تاریخ پایان دستی تغییر کرد در حالت افزودن
    public function updatedAddEndDate($value)
    {
        if ($value) {
            // اگر تاریخ پایان با تاریخ محاسبه شده متفاوت باشد، یعنی دستی تغییر کرده
            if ($this->addStartDate && !$this->addManualEndDate) {
                $calculatedEndDate = Carbon::parse($this->addStartDate)->addDays($this->addPlanDuration)->format('Y-m-d\TH:i');
                if ($value !== $calculatedEndDate) {
                    $this->addManualEndDate = true;
                }
            }
        }
    }
    // بازگشت به محاسبه خودکار
    public function resetToAutoCalculation()
    {
        $this->addManualEndDate = false;
        $this->calculateAddEndDate();
    }

    // وقتی تعداد روز اضافه شده تغییر کرد در حالت ویرایش
    public function updatedEditExtraDays($value)
    {
        if ($this->editStartDate && $value >= 0) {
            $startDate = Carbon::parse($this->editStartDate);
            $totalDays = $this->editPlanDuration + $value;
            $this->editEndDate = $startDate->copy()->addDays($totalDays)->format('Y-m-d\TH:i');
        }
    }

    // وقتی پلن در حالت ویرایش تغییر کرد
    public function updatedEditPlanId($value)
    {
        if ($value) {
            $plan = SubscriptionPlans::find($value);
            if ($plan) {
                $this->editPlanDuration = $plan->duration_days ?? 30;
                // محاسبه مجدد تاریخ پایان
                if ($this->editStartDate) {
                    $startDate = Carbon::parse($this->editStartDate);
                    $totalDays = $this->editPlanDuration + $this->editExtraDays;
                    $this->editEndDate = $startDate->copy()->addDays($totalDays)->format('Y-m-d\TH:i');
                }
            }
        }
    }

    // افزودن اشتراک دستی
    public function addManualSubscription()
    {
        $validated = $this->validate([
            'addUserId' => 'required|exists:users,id',
            'addPlanId' => 'required|exists:subscription_plans,id',
            'addStartDate' => 'required|date_format:Y-m-d\TH:i',
            'addEndDate' => 'required|date_format:Y-m-d\TH:i|after:addStartDate',
            'addIsActive' => 'boolean',
            'addPaymentId' => 'nullable|exists:payments,id',
        ]);
//        dd([
//             'addUserId' => $this->addUserId,
//             'addPlanId' => $this->addPlanId,
//             'addStartDate' => $this->addStartDate,
//             'addEndDate' => $this->addEndDate,
//             'addIsActive' => $this->addIsActive,
//             'addPaymentId' => $this->addPaymentId,
//         ]);
        try {

            DB::beginTransaction();

            // بررسی اگر پرداخت انتخاب شده، آیا متعلق به همین کاربر هست
            if ($validated['addPaymentId']) {
                $payment = Payment::find($validated['addPaymentId']);
                if ($payment && $payment->user_id != $validated['addUserId']) {
                    throw new \Exception('پرداخت انتخاب شده متعلق به کاربر انتخاب شده نمی‌باشد.');
                }
            }

            // تبدیل فرمت تاریخ برای ذخیره در دیتابیس
            $startDate = Carbon::createFromFormat('Y-m-d\TH:i', $validated['addStartDate']);
            $endDate = Carbon::createFromFormat('Y-m-d\TH:i', $validated['addEndDate']);

            // ایجاد اشتراک جدید
            UserSubscriptions::create([
                'user_id' => $validated['addUserId'],
                'plan_id' => $validated['addPlanId'],
                'payment_id' => $validated['addPaymentId'] ?: null,
                'start_date' => $startDate->format('Y-m-d H:i:s'),
                'end_date' => $endDate->format('Y-m-d H:i:s'),
                'is_active' => $validated['addIsActive'],
            ]);

            DB::commit();

            $this->resetAddForm();

            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'اشتراک جدید با موفقیت اضافه شد.',
                'duration' => 5000
            ]);

            $this->dispatch('close-add-modal');
            $this->resetPage();

        } catch (\Illuminate\Validation\ValidationException $e) {
            // خطای ولیدیشن
            throw $e; // Livewire خودش خطای ولیدیشن رو هندل می‌کنه
        } catch (\Exception $e) {
            DB::rollBack();

            $this->dispatch('toast-notification', [
                'type' => 'error',
                'title' => 'خطا',
                'message' => $e->getMessage() ?: 'خطا در ایجاد اشتراک جدید.',
                'duration' => 5000
            ]);
        }
    }

    // باز کردن مودال ویرایش
    public function openEditSubscriptionModal($subscriptionId)
    {
        $this->subscriptionToEdit = UserSubscriptions::with(['user', 'plan', 'payment'])
            ->find($subscriptionId);

        if (!$this->subscriptionToEdit) {
            $this->dispatch('toast-notification', [
                'type' => 'error',
                'title' => 'خطا',
                'message' => 'اشتراک پیدا نشد.',
                'duration' => 5000
            ]);
            return;
        }

        $this->editSubscriptionId = $subscriptionId;
        $this->editUserId = $this->subscriptionToEdit->user_id;
        $this->editPlanId = $this->subscriptionToEdit->plan_id;

        // گرفتن مدت زمان پلن
        $plan = SubscriptionPlans::find($this->editPlanId);
        $this->editPlanDuration = $plan->duration_days ?? 30;

        // تبدیل تاریخ از دیتابیس به فرمت datetime-local
        $this->editStartDate = $this->subscriptionToEdit->start_date instanceof \Carbon\Carbon
            ? $this->subscriptionToEdit->start_date->format('Y-m-d\TH:i')
            : Carbon::parse($this->subscriptionToEdit->start_date)->format('Y-m-d\TH:i');

        $this->editEndDate = $this->subscriptionToEdit->end_date instanceof \Carbon\Carbon
            ? $this->subscriptionToEdit->end_date->format('Y-m-d\TH:i')
            : Carbon::parse($this->subscriptionToEdit->end_date)->format('Y-m-d\TH:i');

        $this->editIsActive = $this->subscriptionToEdit->is_active;
        $this->editPaymentId = $this->subscriptionToEdit->payment_id ?: '';

        // محاسبه تعداد روز اضافی (کل روزها - روزهای پلن اصلی)
        $startDate = Carbon::parse($this->subscriptionToEdit->start_date);
        $endDate = Carbon::parse($this->subscriptionToEdit->end_date);
        $totalDays = $startDate->diffInDays($endDate);
        $this->editExtraDays = max(0, $totalDays - $this->editPlanDuration);
    }

    // ذخیره ویرایش
    public function updateSubscription()
    {
        try {
            // ولیدیشن کامل با $this->validate()
            $validated = $this->validate([
                'editUserId' => 'required|exists:users,id',
                'editPlanId' => 'required|exists:subscription_plans,id',
                'editStartDate' => 'required|date_format:Y-m-d\TH:i',
                'editEndDate' => 'required|date_format:Y-m-d\TH:i|after:editStartDate',
                'editIsActive' => 'boolean',
                'editPaymentId' => 'nullable|exists:payments,id',
                'editExtraDays' => 'nullable|integer|min:0',
            ]);

            DB::beginTransaction();

            // بررسی اگر پرداخت تغییر کرده
            if ($validated['editPaymentId']) {
                $payment = Payment::find($validated['editPaymentId']);
                if ($payment && $payment->user_id != $validated['editUserId']) {
                    throw new \Exception('پرداخت انتخاب شده متعلق به کاربر انتخاب شده نمی‌باشد.');
                }
            }

            $subscription = UserSubscriptions::find($this->editSubscriptionId);

            // تبدیل فرمت تاریخ برای ذخیره در دیتابیس
            $startDate = Carbon::createFromFormat('Y-m-d\TH:i', $validated['editStartDate']);
            $endDate = Carbon::createFromFormat('Y-m-d\TH:i', $validated['editEndDate']);

            $subscription->update([
                'user_id' => $validated['editUserId'],
                'plan_id' => $validated['editPlanId'],
                'payment_id' => $validated['editPaymentId'] ?: null,
                'start_date' => $startDate->format('Y-m-d H:i:s'),
                'end_date' => $endDate->format('Y-m-d H:i:s'),
                'is_active' => $validated['editIsActive'],
            ]);

            DB::commit();

            $this->resetEditForm();

            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'اشتراک با موفقیت به‌روزرسانی شد.',
                'duration' => 5000
            ]);

            $this->dispatch('close-edit-modal');
            $this->resetPage();

        } catch (\Illuminate\Validation\ValidationException $e) {
            // خطای ولیدیشن
            throw $e; // Livewire خودش خطای ولیدیشن رو هندل می‌کنه
        } catch (\Exception $e) {
            DB::rollBack();

            $this->dispatch('toast-notification', [
                'type' => 'error',
                'title' => 'خطا',
                'message' => $e->getMessage() ?: 'خطا در به‌روزرسانی اشتراک.',
                'duration' => 5000
            ]);
        }
    }

    // بستن مودال افزودن
    public function closeAddModal()
    {
        $this->resetAddForm();
    }

    // بستن مودال ویرایش
    public function closeEditModal()
    {
        $this->resetEditForm();
    }

    // ریست فرم افزودن
    public function resetAddForm()
    {
        $this->addUserId = '';
        $this->addPlanId = '';
        $this->addPlanDuration = 0;
        $this->addStartDate = now()->format('Y-m-d\TH:i');
        $this->addEndDate = now()->addDays(30)->format('Y-m-d\TH:i');
        $this->addIsActive = true;
        $this->addPaymentId = '';
        $this->addManualEndDate = false;
        $this->resetErrorBag();
    }

    // ریست فرم ویرایش
    public function resetEditForm()
    {
        $this->subscriptionToEdit = null;
        $this->editSubscriptionId = null;
        $this->editUserId = '';
        $this->editPlanId = '';
        $this->editPlanDuration = 0;
        $this->editStartDate = '';
        $this->editEndDate = '';
        $this->editIsActive = true;
        $this->editPaymentId = '';
        $this->editExtraDays = 0;
        $this->resetErrorBag();
    }


    public function getSubscriptionsProperty()
    {
        $query = UserSubscriptions::with(['user', 'plan', 'payment']);
//            ->where('is_active', true)
//            ->where('end_date', '>', now());

        // فیلتر تاریخ شروع از
        if ($this->filterStartDateFrom) {
            $query->whereDate('start_date', '>=', $this->filterStartDateFrom);
        }

        // فیلتر تاریخ شروع تا
        if ($this->filterStartDateTo) {
            $query->whereDate('start_date', '<=', $this->filterStartDateTo);
        }

        // فیلتر کاربر
        if ($this->filterUser) {
            $query->where('user_id', $this->filterUser);
        }

        // فیلتر پلن
        if ($this->filterPlan) {
            $query->where('plan_id', $this->filterPlan);
        }

        // جستجو
//        if ($this->searchQuery) {
//            $query->where(function ($q) {
//                $q->whereHas('user', function ($userQuery) {
//                    $userQuery->where('name', 'like', '%' . $this->searchQuery . '%')
//                        ->orWhere('email', 'like', '%' . $this->searchQuery . '%');
//                })
//                    ->orWhereHas('plan', function ($planQuery) {
//                        $planQuery->where('name', 'like', '%' . $this->searchQuery . '%');
//                    });
//            });
//        }

        return $query->orderBy('start_date', 'desc')->paginate(10);
    }

    // لیست کاربران برای دراپ‌داون
    public function getUsersProperty()
    {
        return User::orderBy('name')->get(['id', 'name', 'email']);
    }

    // لیست پلن‌ها برای دراپ‌داون
    public function getPlansProperty()
    {
        return SubscriptionPlans::orderBy('name')->get(['id', 'name', 'duration_days']);
    }

    // لیست پرداخت‌های مرتبط با کاربر
    public function getUserPayments($userId)
    {
        return Payment::where('user_id', $userId)
            ->where('status', 'paid')
            ->orderBy('created_at', 'desc')
            ->get(['id', 'transaction_id', 'amount', 'created_at']);
    }

    public function clearDateFilters()
    {
        $this->filterStartDateFrom = '';
        $this->filterStartDateTo = '';
        $this->resetPage();
    }
    public function clearAllFilters()
    {
        $this->filterStartDateFrom = '';
        $this->filterStartDateTo = '';
        $this->filterUser = '';
        $this->filterPlan = '';
        $this->resetPage();
    }

    // وقتی هر پراپرتی در حالت افزودن تغییر کرد
    public function updated($property, $value)
    {
        if (in_array($property, ['filterUser', 'filterPlan'])) {
            $this->resetPage();
        }

        // اگر در حالت افزودن هستیم و پلن یا تاریخ شروع تغییر کرد
        if (str_starts_with($property, 'add') && !$this->addManualEndDate) {
            if ($property === 'addPlanId' || $property === 'addStartDate') {
                // کمی تاخیر برای اینکه Livewire بتونه مقادیر رو آپدیت کنه
                $this->dispatch('calculate-end-date');
            }
        }
    }

    public function viewActiveSubscriptionsDetails($Id)
    {
        $this->activeSubscriptionsDetails = UserSubscriptions::with(['user', 'plan' , 'payment'])->find($Id);

        if (!$this->activeSubscriptionsDetails) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'اشتراک پیدا نشد.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return;
        }

        $this->dispatch('show-active-subscriptions-details-modal');
    }

    public function closeActiveSubscriptionsDetails()
    {
        $this->activeSubscriptionsDetails = null;
        $this->dispatch('close-active-subscriptions-details-modal');
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $this->dispatch('init-custom-select');
        return view('livewire.user-admin.active-subscriptions.active-subscriptions-list', [
            'subscriptions' => $this->subscriptions,
            'users' => $this->users,
            'plans' => $this->plans,
        ]);
    }
}
