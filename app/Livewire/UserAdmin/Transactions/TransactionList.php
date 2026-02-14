<?php

namespace App\Livewire\UserAdmin\Transactions;

use App\Mail\PaymentReceiptMail;
use App\Models\Payment;
use App\Models\UserSubscriptions;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class TransactionList extends Component
{
    use WithPagination;

    public $filterType = 'all';
    public $searchQuery = '';
    public bool $initialLoaded = false;
    public $paymentToRefund = null;
    public $paymentDetails = null;
    public $paymentToDelete = null; // ✅ تغییر نام
    public $paymentNameToDelete = '';

    protected $listeners = [
        'refreshPayments' => 'loadPayments'
    ];

    public function mount()
    {
        $this->loadPayments();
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
                        message: 'سوابق پرداخت با موفقیت بارگذاری شدند.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS
            );
        }
    }

    public function loadPayments()
    {
        // برای compatibility با ایونت‌ها
    }

    public function openDeletePaymentModal($paymentId, $userName)
    {
        $this->paymentToDelete = $paymentId;
        $this->paymentNameToDelete = $userName;
        $this->dispatch('show-delete-modal');
    }

    // ✅ تغییر نام متد به deletePayment
    public function deletePayment()
    {
        $payment = Payment::find($this->paymentToDelete);

        if (!$payment) {
            $this->dispatch('toast-notification', [
                'type' => 'error',
                'title' => 'خطا',
                'message' => 'پرداخت پیدا نشد.',
                'duration' => 5000
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            // حذف اشتراک مرتبط اگر وجود دارد
//            UserSubscriptions::where('payment_id', $payment->id)->delete();

            // حذف پرداخت
            $payment->delete();

            DB::commit();

            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'پرداخت و اطلاعات مرتبط با موفقیت حذف شد.',
                'duration' => 5000
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            $this->dispatch('toast-notification', [
                'type' => 'error',
                'title' => 'خطا',
                'message' => 'خطا در حذف پرداخت.',
                'duration' => 5000
            ]);
        }

        $this->dispatch('close-delete-modal');
        $this->resetPage();
        $this->paymentToDelete = null;
        $this->paymentNameToDelete = '';
    }

    public function getPaymentsProperty()
    {
        $query = Payment::with(['user', 'plan']);

        if ($this->filterType !== 'all') {
            $query->where('status', $this->filterType);
        }

        if ($this->searchQuery) {
            $query->where(function ($q) {
                $q->where('transaction_id', 'like', '%' . $this->searchQuery . '%')
                    ->orWhere('ref_id', 'like', '%' . $this->searchQuery . '%')
                    ->orWhereHas('user', function ($userQuery) {
                        $userQuery->where('name', 'like', '%' . $this->searchQuery . '%')
                            ->orWhere('email', 'like', '%' . $this->searchQuery . '%');
                    });
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate(10);
    }

    public function updated($property)
    {
        if (in_array($property, ['filterType', 'searchQuery'])) {
            $this->resetPage();
        }
    }

    public function getStatusTypesProperty()
    {
        return [
            'all' => 'همه وضعیت‌ها',
            'paid' => 'پرداخت شده',
            'pending' => 'در انتظار',
            'failed' => 'ناموفق',
            'canceled' => 'لغو شده',
            'refunded' => 'بازگشت داده شده'
        ];
    }


    public function viewPaymentDetails($paymentId)
    {
        $this->paymentDetails = Payment::with(['user', 'plan'])->find($paymentId);

        if (!$this->paymentDetails) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'پرداخت پیدا نشد.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return;
        }

        $this->dispatch('show-payment-details-modal');
    }

    public function closePaymentDetails()
    {
        $this->paymentDetails = null;
        $this->dispatch('close-payment-details-modal');
    }

    public function refundPayment($paymentId)
    {
        $this->paymentToRefund = Payment::with(['user', 'plan'])->find($paymentId);

        if (!$this->paymentToRefund) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'پرداخت پیدا نشد.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return;
        }

        if ($this->paymentToRefund->status->value !== 'paid') {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'فقط پرداخت‌های موفق قابل بازگشت هستند.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return;
        }

        $this->dispatch('show-refund-modal');
    }

    public function confirmRefund()
    {
        if (!$this->paymentToRefund) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'پرداخت معتبر نیست.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            $this->processRefund($this->paymentToRefund);

            DB::commit();

            $this->dispatch('close-refund-modal');
            $this->resetPage();

            $this->dispatch('toast-notification', [
                'title' => 'موفق',
                'message' => 'پرداخت با موفقیت بازگشت داده شد.',
                'type' => 'success',
                'duration' => 5000
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'عملیات بازگشت پرداخت ناموفق بود.',
                'type' => 'error',
                'duration' => 5000
            ]);
        }

        $this->paymentToRefund = null;
    }

    private function processRefund(Payment $payment)
    {
        DB::beginTransaction();
        try {
            // 1. غیرفعال کردن اشتراک کاربر
            $this->deactivateSubscription($payment);

            // 2. تغییر وضعیت پرداخت به refunded
            $payment->update([
                'status' => 'refunded'
            ]);

            // 3. ارسال ایمیل بازگشت وجه
            $this->sendRefundEmail($payment);

            DB::commit();

            \Log::info('Payment refund processed', [
                'payment_id' => $payment->id,
                'user_id' => $payment->user_id,
                'amount' => $payment->amount
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function deactivateSubscription(Payment $payment)
    {
        $subscription = UserSubscriptions::where('payment_id', $payment->id)->first();

        if ($subscription) {
            $subscription->update([
                'is_active' => false,
                'end_date' => now()
            ]);

            \Log::info('Subscription deactivated due to refund', [
                'subscription_id' => $subscription->id,
                'user_id' => $subscription->user_id
            ]);
        }
    }

    /**
     * ارسال ایمیل هوشمند بر اساس وضعیت پرداخت
     */
    private function sendReceiptEmail(Payment $payment)
    {
        try {
            // تشخیص نوع ایمیل بر اساس وضعیت
            $emailType = match($payment->status->value) {
                'paid' => 'receipt',
                'refunded' => 'refund',
                'canceled' => 'cancellation',
                default => 'receipt'
            };

            // ارسال ایمیل هوشمند
            Mail::to($payment->user->email)
                ->send(new PaymentReceiptMail($payment, $emailType));

            \Log::info('Payment email sent successfully', [
                'payment_id' => $payment->id,
                'user_email' => $payment->user->email,
                'email_type' => $emailType,
                'amount' => $payment->amount
            ]);

            return true;

        } catch (\Exception $e) {
            \Log::error('Failed to send payment email', [
                'payment_id' => $payment->id,
                'user_email' => $payment->user->email,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * ارسال ایمیل بازگشت وجه
     */
    private function sendRefundEmail(Payment $payment)
    {
        try {
            Mail::to($payment->user->email)
                ->send(new PaymentReceiptMail($payment, 'refund'));

            \Log::info('Refund email sent successfully', [
                'payment_id' => $payment->id,
                'user_email' => $payment->user->email
            ]);

            return true;

        } catch (\Exception $e) {
            \Log::error('Failed to send refund email', [
                'payment_id' => $payment->id,
                'user_email' => $payment->user->email,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    public function resendReceipt($paymentId)
    {
        $payment = Payment::with(['user', 'plan'])->find($paymentId);

        if (!$payment) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'پرداخت پیدا نشد.',
                'type' => 'error',
                'duration' => 5000
            ]);
            return;
        }

        try {
            // ارسال ایمیل بر اساس وضعیت فعلی
            $emailSent = $this->sendReceiptEmail($payment);

            if ($emailSent) {
                $this->dispatch('toast-notification', [
                    'title' => 'موفق',
                    'message' => 'ایمیل با موفقیت ارسال شد.',
                    'type' => 'success',
                    'duration' => 5000
                ]);
            } else {
                $this->dispatch('toast-notification', [
                    'title' => 'خطا',
                    'message' => 'ارسال ایمیل با مشکل مواجه شد.',
                    'type' => 'error',
                    'duration' => 5000
                ]);
            }

        } catch (\Exception $e) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'ارسال ایمیل ناموفق بود.',
                'type' => 'error',
                'duration' => 5000
            ]);
        }
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        return view('livewire.user-admin.transactions.transaction-list', [
            'payments' => $this->payments
        ]);
    }
}
