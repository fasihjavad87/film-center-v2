<?php

namespace App\Livewire\Panel\Payments;

use App\Enums\PaymentStatus;
use App\Mail\PaymentReceiptMail;
use App\Models\UserSubscriptions;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Shetabit\Payment\Facade\Payment as ShetabitPayment;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use App\Models\Payment as PaymentModel;

class Payment extends Component
{
    #[Url]
    public $Authority;

    #[Url]
    public $Status;

    public $payment;
    public $isSuccessful = false;
    public $message = 'در حال بررسی وضعیت پرداخت...';

    public function mount(): void
    {
        if (!$this->Authority || !$this->Status) {
            $this->message = 'خطا: پارامترهای بازگشتی از درگاه ناقص هستند.';
            $this->isSuccessful = false;
            return;
        }

        $this->payment = PaymentModel::query()
            ->with(['user', 'plan'])
            ->where('transaction_id', $this->Authority)
            ->first();

        if (!$this->payment) {
            $this->message = 'خطا: سابقه تراکنش با کد پیگیری ' . $this->Authority . ' یافت نشد.';
            $this->isSuccessful = false;
            return;
        }

        if ($this->payment->status === PaymentStatus::Paid->value) {
            $this->message = 'این تراکنش قبلاً با موفقیت تایید و پردازش شده است.';
            $this->isSuccessful = true;
            return;
        }

        if ($this->Status === 'OK') {
            $this->handleSuccess();
        } else {
            $this->handleFailure(PaymentStatus::Canceled);
        }
    }

    protected function handleSuccess(): void
    {
        DB::beginTransaction();
        try {
            $transactionId = $this->payment->transaction_id ?? $this->Authority;

            ShetabitPayment::amount($this->payment->amount)
                ->transactionId($transactionId)
                ->verify();

            // به‌روزرسانی وضعیت پرداخت
            $this->payment->update([
                'status' => PaymentStatus::Paid->value,
            ]);

            // فعال‌سازی اشتراک کاربر
            $this->activateSubscription($this->payment);

            DB::commit();

            // 🔥 ارسال ایمیل پس از پرداخت موفق
            $this->sendSuccessEmail($this->payment);

            $this->isSuccessful = true;
            $this->message = 'پرداخت با موفقیت انجام شد و اشتراک شما فعال گردید.';

        } catch (InvalidPaymentException $exception) {
            DB::rollBack();
            $this->handleFailure(PaymentStatus::Failed);

            Log::error('Payment Verification Failed: ' . $exception->getMessage(), ['authority' => $this->Authority]);
            $this->message = 'تأیید پرداخت توسط درگاه با خطا مواجه شد. (کد خطا: ' . $exception->getCode() . '). مبلغ به حساب شما برمی‌گردد.';

        } catch (\Exception $e) {
            DB::rollBack();
            $this->handleFailure(PaymentStatus::Failed);
            Log::error('Subscription Activation Failed: ' . $e->getMessage(), ['authority' => $this->Authority]);
            $this->message = 'خطای سیستمی در فعال‌سازی اشتراک رخ داد. لطفاً با پشتیبانی تماس بگیرید.';
        }
    }

    protected function activateSubscription(PaymentModel $payment): void
    {
        // چک کردن آیا اشتراک فعال برای این کاربر وجود دارد
        $activeSubscription = UserSubscriptions::where('user_id', $payment->user_id)
            ->where('is_active', true)
            ->where('end_date', '>', now())
            ->first();

        $plan = $payment->plan;

        if ($activeSubscription) {
            // اگر اشتراک فعال وجود دارد، به مدت زمان آن اضافه می‌کنیم
            $newEndDate = calculate_end_date($activeSubscription->end_date, $plan->duration_days);

            $activeSubscription->update([
                'end_date' => $newEndDate,
                'payment_id' => $payment->id, // آپدیت payment_id به پرداخت جدید
            ]);

            Log::info('Subscription extended for user', [
                'user_id' => $payment->user_id,
                'payment_id' => $payment->id,
                'previous_end_date' => $activeSubscription->getOriginal('end_date'),
                'new_end_date' => $newEndDate,
                'added_days' => $plan->duration_days
            ]);

        } else {
            // اگر اشتراک فعال وجود ندارد، اشتراک جدید ایجاد می‌کنیم
            $startDate = now();
            $endDate = calculate_end_date($startDate, $plan->duration_days);

            UserSubscriptions::create([
                'user_id' => $payment->user_id,
                'plan_id' => $plan->id,
                'payment_id' => $payment->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'is_active' => true,
            ]);

            Log::info('New subscription created for user', [
                'user_id' => $payment->user_id,
                'payment_id' => $payment->id,
                'start_date' => $startDate,
                'end_date' => $endDate
            ]);
        }
    }

    /**
     * ارسال ایمیل موفقیت پرداخت
     */
    protected function sendSuccessEmail(PaymentModel $payment): void
    {
        try {
            Mail::to($payment->user->email)
                ->send(new PaymentReceiptMail($payment, 'receipt'));

            Log::info('Payment success email sent', [
                'payment_id' => $payment->id,
                'user_email' => $payment->user->email,
                'amount' => $payment->amount
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send payment success email', [
                'payment_id' => $payment->id,
                'user_email' => $payment->user->email,
                'error' => $e->getMessage()
            ]);

            // خطای ایمیل نباید پرداخت رو مختل کنه، فقط لاگ می‌کنیم
        }
    }

    protected function handleFailure(PaymentStatus $status = PaymentStatus::Failed): void
    {
        $this->payment->update([
            'status' => $status->value,
        ]);

        $this->isSuccessful = false;

        // ❌ هیچ ایمیلی برای پرداخت ناموفق ارسال نمی‌شود

        if ($status === PaymentStatus::Failed && $this->message !== 'در حال بررسی وضعیت پرداخت...') {
            return;
        }

        $this->message = 'عملیات پرداخت لغو شد یا ناموفق بود. برای خرید مجدد تلاش کنید.';
    }

    #[Layout('panel.master')]
    public function render(): View
    {
        return view('livewire.panel.payments.payment');
    }
}
