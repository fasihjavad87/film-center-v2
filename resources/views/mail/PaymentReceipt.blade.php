<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $emailData['title'] }} - {{ config('app.name') }}</title>
    <style>
        body {
            font-family: 'Tahoma', 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, {{ $emailData['primary_color'] }} 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            margin-bottom: 10px;
        }
        .header-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: {{ $emailData['primary_color'] }};
            margin-bottom: 30px;
        }
        .message-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            border-right: 4px solid {{ $emailData['primary_color'] }};
        }
        .message-box p {
            margin: 0;
            font-size: 16px;
            line-height: 1.8;
        }
        .receipt-details {
            background: #ffffff;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f3f4;
        }
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .detail-label {
            font-weight: bold;
            color: #495057;
            flex: 1;
        }
        .detail-value {
            color: #212529;
            flex: 1;
            text-align: left;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }
        .status-paid { background: #d4edda; color: #155724; }
        .status-refunded { background: #fff3cd; color: #856404; }
        .status-pending { background: #cce7ff; color: #004085; }
        .status-failed { background: #f8d7da; color: #721c24; }
        .status-canceled { background: #e2e3e5; color: #383d41; }
        .next-steps {
            background: #e7f3ff;
            border-radius: 10px;
            padding: 20px;
            margin-top: 25px;
        }
        .next-steps h3 {
            color: #004085;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .next-steps ul {
            margin: 0;
            padding-right: 20px;
        }
        .next-steps li {
            margin-bottom: 8px;
            line-height: 1.6;
        }
        .footer {
            background: #f8f9fa;
            padding: 25px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #e9ecef;
        }
        .contact-info {
            background: #ffffff;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- هدر -->
    <div class="header">
        <div class="header-icon">{{ $emailData['icon'] }}</div>
        <h1>{{ $emailData['title'] }}</h1>
        <p>{{ config('app.name') }}</p>
    </div>

    <!-- محتوا -->
    <div class="content">
        <div class="greeting">
            {{ $emailData['greeting'] }}
        </div>

        <div class="message-box">
            <p>{{ $emailData['message'] }}</p>
        </div>

        <!-- جزئیات پرداخت -->
        <div class="receipt-details">
            <div class="detail-row">
                <span class="detail-label">شماره تراکنش:</span>
                <span class="detail-value">{{ $payment->transaction_id ?? '--' }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">نام کاربر:</span>
                <span class="detail-value">{{ $user->name }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">ایمیل:</span>
                <span class="detail-value">{{ $user->email }}</span>
            </div>

            @if($plan)
                <div class="detail-row">
                    <span class="detail-label">پلن:</span>
                    <span class="detail-value">{{ $plan->name }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">مدت زمان:</span>
                    <span class="detail-value">{{ $plan->duration_days }} روز</span>
                </div>
            @endif

            <div class="detail-row">
                <span class="detail-label">مبلغ:</span>
                <span class="detail-value">{{ number_format($payment->amount) }} تومان</span>
            </div>

            @if($payment->discount)
                <div class="detail-row">
                    <span class="detail-label">تخفیف:</span>
                    <span class="detail-value">{{ $payment->discount }}%</span>
                </div>
            @endif

            <div class="detail-row">
                <span class="detail-label">تاریخ:</span>
                <span class="detail-value">{{ $payment->created_at->format('Y/m/d H:i') }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">وضعیت:</span>
                <span class="detail-value">
                        <span class="status-badge status-{{ $payment->status->value }}">
                            {{ $payment->statusLabel() }}
                        </span>
                    </span>
            </div>
        </div>

        <!-- مراحل بعدی -->
        <div class="next-steps">
            <h3>📋 مراحل بعدی</h3>
            <ul>
                @if($emailType === 'receipt')
                    <li>اشتراک شما به صورت خودکار فعال شده است</li>
                    <li>می‌توانید از امکانات پلن استفاده کنید</li>
                    <li>در صورت وجود مشکل با پشتیبانی تماس بگیرید</li>
                @elseif($emailType === 'refund')
                    <li>مبلغ پرداختی طی ۲۴-۴۸ ساعت به حساب شما بازمی‌گردد</li>
                    <li>اشتراک شما غیرفعال شده است</li>
                    <li>برای خرید مجدد می‌توانید به پنل کاربری مراجعه کنید</li>
                @elseif($emailType === 'cancellation')
                    <li>اشتراک شما به پایان رسیده است</li>
                    <li>برای استفاده مجدد نیاز به خرید پلن جدید دارید</li>
                    <li>داده‌های شما تا ۳۰ روز حفظ می‌شوند</li>
                @endif
            </ul>
        </div>

        <!-- اطلاعات تماس -->
        <div class="contact-info">
            <p>📞 پشتیبانی: {{ config('app.support_phone', '۰۲۱-۱۲۳۴۵۶۷۸') }}</p>
            <p>📧 ایمیل: {{ config('mail.from.address') }}</p>
            <p>🕒 ساعت کاری: شنبه تا پنجشنبه، ۹:۰۰ تا ۱۸:۰۰</p>
        </div>
    </div>

    <!-- فوتر -->
    <div class="footer">
        <p>این ایمیل به صورت خودکار ارسال شده است. لطفاً به آن پاسخ ندهید.</p>
        <p>© {{ date('Y') }} {{ config('app.name') }}. تمام حقوق محفوظ است.</p>
    </div>
</div>
</body>
</html>
