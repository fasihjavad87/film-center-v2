<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class UserSubscriptions extends Model
{
    protected $fillable = ['user_id', 'plan_id', 'payment_id' ,  'start_date', 'end_date', 'is_active'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlans::class, 'plan_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public static function hasActiveSubscription(): bool
    {
        $user = Auth::user();

        // اگه کاربری لاگین نکرده بود
        if (!$user) {
            return false;
        }

        // آخرین اشتراک کاربر را بگیر بر اساس تاریخ شروع
        $subscription = self::where('user_id', $user->id)
            ->orderByDesc('start_date')
            ->first();

        // اگه هیچ اشتراکی نداشت
        if (!$subscription) {
            return false;
        }

        // حالا بررسی کن که فعال باشه و تاریخ پایانش نگذشته باشه
        $now = Carbon::now();

        return $subscription->is_active &&
            $subscription->end_date &&
            Carbon::parse($subscription->end_date)->isFuture();
    }

    public static function getRemainingTime($userId)
    {
        $subscription = self::where('user_id', $userId)
            ->where('is_active', true)
            ->where('end_date', '>', now())
            ->first();

        if (!$subscription) {
            return false;
        }

        $now = Carbon::now();
        $endDate = Carbon::parse($subscription->end_date);

        // اگر تاریخ پایان گذشته باشد
        if ($endDate->lte($now)) {
            $subscription->update(['is_active' => false]);
            return false;
        }

        // محاسبه تفاوت زمانی
        $diff = $now->diff($endDate);

        return [
            'days' => $diff->days,
            'hours' => $diff->h,
            'minutes' => $diff->i,
            'seconds' => $diff->s,
            'total_days' => $diff->days,
            'total_hours' => $diff->days * 24 + $diff->h,
            'end_date' => $endDate->format('Y-m-d H:i:s'),
            'end_date_jalali' => $endDate->format('Y/m/d H:i'), // اگر از جلالی استفاده می‌کنی
            'is_active' => true
        ];
    }
}

