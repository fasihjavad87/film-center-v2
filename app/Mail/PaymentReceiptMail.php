<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $payment;
    public $subject;
    public $emailType; // receipt, refund, cancellation, etc.

    public function __construct(Payment $payment, $emailType = 'receipt', $subject = null)
    {
        $this->payment = $payment;
        $this->emailType = $emailType;
        $this->subject = $subject ?? $this->getDefaultSubject();
    }

    /**
     * موضوع پیش‌فرض بر اساس نوع ایمیل
     */
    private function getDefaultSubject()
    {
        return match($this->emailType) {
            'receipt' => 'رسید پرداخت شما - ' . config('app.name'),
            'refund' => 'بازگشت وجه پرداخت - ' . config('app.name'),
            'cancellation' => 'لغو اشتراک - ' . config('app.name'),
            'renewal' => 'تمدید اشتراک - ' . config('app.name'),
            default => 'اطلاعات پرداخت - ' . config('app.name')
        };
    }

    public function build()
    {
        return $this->subject($this->subject)
            ->view('mail.PaymentReceipt')
            ->with([
                'payment' => $this->payment,
                'user' => $this->payment->user,
                'plan' => $this->payment->plan,
                'emailType' => $this->emailType,
                'emailData' => $this->getEmailData()
            ]);
    }

    /**
     * داده‌های داینامیک بر اساس نوع ایمیل
     */
    private function getEmailData()
    {
        return match($this->emailType) {
            'receipt' => [
                'title' => '✅ پرداخت موفق',
                'greeting' => 'با تشکر از پرداخت شما',
                'message' => 'پرداخت شما با موفقیت انجام شد و اشتراک شما فعال گردید.',
                'primary_color' => '#10b981',
                'icon' => '✅'
            ],
            'refund' => [
                'title' => '🔄 بازگشت وجه',
                'greeting' => 'بازگشت وجه پرداخت شما',
                'message' => 'مبلغ پرداختی شما به حسابتان بازگشت داده شد و اشتراک مربوطه غیرفعال گردید.',
                'primary_color' => '#f59e0b',
                'icon' => '🔄'
            ],
            'cancellation' => [
                'title' => '❌ لغو اشتراک',
                'greeting' => 'اشتراک شما لغو شد',
                'message' => 'اشتراک شما به درخواست شما لغو گردید.',
                'primary_color' => '#ef4444',
                'icon' => '❌'
            ],
            'renewal' => [
                'title' => '🔄 تمدید اشتراک',
                'greeting' => 'اشتراک شما تمدید شد',
                'message' => 'اشتراک شما با موفقیت تمدید گردید.',
                'primary_color' => '#3b82f6',
                'icon' => '🔄'
            ],
            default => [
                'title' => '📧 اطلاع‌رسانی پرداخت',
                'greeting' => 'وضعیت پرداخت شما',
                'message' => 'وضعیت پرداخت شما تغییر کرد.',
                'primary_color' => '#6b7280',
                'icon' => '📧'
            ]
        };
    }
}
