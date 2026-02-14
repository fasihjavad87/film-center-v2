<div x-data="{
    showRefundModal: false,
    showPaymentDetailsModal: false,
     showDeleteModal: false,
}"
     x-on:show-refund-modal.window="showRefundModal = true; document.body.style.overflow = 'hidden';"
     x-on:close-refund-modal.window="showRefundModal = false; document.body.style.overflow = 'auto';"
     x-on:show-payment-details-modal.window="showPaymentDetailsModal = true; document.body.style.overflow = 'hidden';"
     x-on:close-payment-details-modal.window="showPaymentDetailsModal = false; document.body.style.overflow = 'auto';"
     x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"
     x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';">

    <!-- فیلتر نوع و جستجو -->
    <div class="mb-6 bg-white rounded-xl shadow-sm p-4 border border-gray-100">
        <div class="flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
            <div class="flex items-center gap-x-2">
                <select wire:model.live="filterType"
                        class="border border-gray-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent min-w-[160px] bg-gray-50 transition duration-200">
                    @foreach($this->statusTypes as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>

                <div
                    class="flex gap-x-1 text-sm text-blue-600 whitespace-nowrap bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-100">
                    <svg class="w-4 h-4 fill-transparent">
                        <use xlink:href="#icon-chart-bold-duotone"></use>
                    </svg>
                    <div>
                        <span>{{ $payments->count() }}</span>
                        <span>پرداخت</span>
                    </div>
                </div>
            </div>

            <!-- فیلد جستجو -->
            <div class="flex items-center">
                <div class="relative">
                    <input
                        type="text"
                        wire:model.live.debounce.500ms="searchQuery"
                        placeholder="جستجو بر اساس شماره تراکنش، نام یا ایمیل کاربر..."
                        class="border border-gray-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent min-w-[320px] bg-gray-50 transition duration-200"
                    >
                    @if($searchQuery)
                        <button
                            wire:click="$set('searchQuery', '')"
                            class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition duration-200"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    @else
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <svg class="w-5 h-5 fill-transparent">
                                <use xlink:href="#icon-search"></use>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex justify-center items-center">
                @if($payments->isEmpty())
                    <span class="text-red-500 px-3.5 py-1.5 border-[1.4px] border-red-500 rounded-md">
                        هیچ پرداختی یافت نشد!
                    </span>
                @else
                    <div class="overflow-x-auto w-full">
                        <div class="parent-table w-max md:w-full overflow-auto md:overflow-hidden"
                             wire:key="payment-list-table">
                            <table class="box-table">
                                <thead class="table-head">
                                <tr>
                                    <th>کاربر</th>
                                    <th>مبلغ</th>
                                    <th>وضعیت</th>
                                    <th>تاریخ</th>
                                    <th>عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($payments as $payment)
                                    <tr class="table-item">
                                        <td>
                                            <span class="font-normal">{{ $payment->user->name }}</span>
                                            <br>
                                            <span class="text-xs text-gray-500">{{ $payment->user->email }}</span>
                                        </td>
                                        <td>
                                            <span class="font-normal">
                                                {{ number_format($payment->amount) }} تومان
                                            </span>
                                        </td>
                                        <td>
                                            <span class="{{ $payment->statusClasses() }}">
                                                {{ $payment->statusLabel() }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="font-normal">
                                                {{ $payment->created_at->format('Y/m/d H:i') }}
                                            </span>
                                        </td>
                                        <td class="flex items-end gap-x-2.5">
                                            <button
                                                wire:click="viewPaymentDetails({{ $payment->id }})"
                                                class="text-blue-400 hover:text-blue-500 cursor-pointer"
                                                title="مشاهده جزئیات">
                                                <svg class="w-22px h-22px fill-transparent">
                                                    <use xlink:href="#icon-eye"></use>
                                                </svg>
                                            </button>

                                            <button
                                                wire:click="resendReceipt({{ $payment->id }})"
                                                class="text-green-400 hover:text-green-500 cursor-pointer"
                                                title="ارسال مجدد رسید">
                                                <svg class="w-22px h-22px fill-transparent">
                                                    <use xlink:href="#icon-plain"></use>
                                                </svg>
                                            </button>

{{--                                            @if(auth()->user()->isAdmin('delete-plan'))--}}
                                            <button
                                                wire:click="openDeletePaymentModal({{ $payment->id }}, '{{ $payment->user->name }}')"
                                                x-on:click="$dispatch('show-delete-modal')"
                                                class="text-red-400 hover:text-red-500 cursor-pointer"
                                                title="حذف پرداخت">
                                                <svg class="w-22px h-22px fill-transparent">
                                                    <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                                </svg>
                                            </button>
{{--                                            @endif--}}

                                            <!-- ✅ تغییر شرط برای Enum -->
                                            @if($payment->status->value === 'paid')
                                                <button
                                                    wire:click="refundPayment({{ $payment->id }})"
                                                    class="text-orange-400 hover:text-orange-500 cursor-pointer"
                                                    title="بازگشت پرداخت">
                                                    <svg class="w-22px h-22px fill-transparent">
                                                        <use xlink:href="#icon-refresh-linear"></use>
                                                    </svg>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <!-- صفحه‌بندی -->
            <div class="flex justify-center mt-10">
                <div class="flex space-x-2 rtl:space-x-reverse">
                    {{ $payments->links('vendor.pagination.custom-pagination-panel-tailwind') }}
                </div>
            </div>
        </div>
    </div>

    <!-- مودال جزئیات پرداخت -->
    <div x-show="showPaymentDetailsModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-start justify-center bg-black/50 z-50 p-4 overflow-y-auto">

        <div x-show="showPaymentDetailsModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-lg w-full transform transition-all duration-300 mt-10 sm:mt-20">

            <!-- هدر مودال -->
            <h4 class="flex gap-x-1 text-xl font-semibold text-indigo-700 border-b pb-3 mb-4">
                <svg class="w-[26px] h-[26px] fill-transparent">
                    <use xlink:href="#icon-chart-square-bold-duotone"></use>
                </svg>
                <span>جزئیات پرداخت</span>
            </h4>

            <!-- محتوای مودال -->
            @if($paymentDetails)
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <div class="text-sm text-blue-600 flex items-center gap-x-0.5">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-user-rounded-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold">کاربر</span>
                            </div>
                            <div class="text-base pt-1 font-bold text-blue-800">
                                {{ $paymentDetails->user->name }}
                            </div>
                            <div class="text-sm text-blue-600">
                                {{ $paymentDetails->user->email }}
                            </div>
                        </div>
                        <div class="bg-green-50 p-3 rounded-lg">
                            <div class="text-sm text-green-600 flex items-center gap-x-0.5">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-dollar-minimalistic-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold">مبلغ</span>
                            </div>
                            <div class="text-xl pt-1 font-bold text-green-800">
                                {{ number_format($paymentDetails->amount) }} تومان
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <div class="text-sm text-purple-600 flex items-center gap-x-0.5">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-check-square-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold">وضعیت</span>
                            </div>
                            <div class="text-base pt-1 font-bold text-purple-800">
                                {{ $paymentDetails->statusLabel() }}
                            </div>
                        </div>
                        <div class="bg-orange-50 p-3 rounded-lg">
                            <div class="text-sm text-orange-600 flex items-center gap-x-0.5">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-calendar-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold -mb-0.5">تاریخ</span>
                            </div>
                            <div class="text-base pt-1 font-bold text-orange-800">
                                {{ $paymentDetails->created_at->format('Y/m/d H:i') }}
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-3 rounded-lg">
                        <div class="text-sm text-gray-600 flex items-center gap-x-0.5">
                            <svg class="w-[19px] h-[19px] fill-transparent">
                                <use xlink:href="#icon-document-add-bold-duotone"></use>
                            </svg>
                            <span class="font-semibold">شماره تراکنش</span>
                        </div>
                        <div class="text-gray-800 mt-1 font-mono">
                            {{ $paymentDetails->transaction_id ?? '--' }}
                        </div>
                    </div>

                    @if($paymentDetails->plan)
                        <div class="bg-indigo-50 p-3 rounded-lg">
                            <div class="text-sm text-indigo-600 flex items-center gap-x-0.5">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-crown-line-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold -mb-3px">پلن</span>
                            </div>
                            <div class="text-base pt-1 font-bold text-indigo-800">
                                {{ $paymentDetails->plan->name }}
                            </div>
                            <div class="text-sm text-indigo-600">
                                مدت: {{ $paymentDetails->plan->duration_days }} روز
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- دکمه بستن -->
            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <button
                    wire:click="closePaymentDetails"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-xl transition duration-200 shadow-lg shadow-indigo-500/50 cursor-pointer"
                >
                    بستن
                </button>
            </div>
        </div>
    </div>

    <!-- مودال بازگشت پرداخت -->
    <div x-show="showRefundModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showRefundModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md flex flex-col transform transition-all duration-300">

            <div wire:loading wire:target="refundPayment"
                 class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            <div wire:loading.remove wire:target="refundPayment" class="w-full">
                <div class="flex flex-col">
                    <div class="flex items-center gap-x-1.5">
                        <div class="p-2 bg-orange-100 rounded-full flex-shrink-0">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg leading-6 font-bold text-orange-600 dark:text-orange-400">
                            تأیید بازگشت پرداخت
                        </h3>
                    </div>

                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می‌خواهید پرداخت شماره
                            <span class="text-orange-600 dark:text-orange-400 font-medium">
                                {{ $paymentToRefund->transaction_id ?? '' }}
                            </span>
                            را بازگشت دهید؟ این عمل ممکن است غیرقابل بازگشت باشد.
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showRefundModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="confirmRefund"
                            class="px-4 py-2 text-sm font-medium text-white bg-orange-600 rounded-lg hover:bg-orange-700 transition duration-150 shadow-md shadow-orange-500/50 cursor-pointer">
                        بازگشت پرداخت
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- 🆕 مودال حذف پرداخت -->
    <div x-show="showDeleteModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showDeleteModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md flex flex-col transform transition-all duration-300">

            <div wire:loading wire:target="deletePayment"
                 class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            <div wire:loading.remove wire:target="deletePayment" class="w-full">
                <div class="flex flex-col">
                    <div class="flex items-center gap-x-1.5">
                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">
                            تأیید حذف پرداخت
                        </h3>
                    </div>

                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می‌خواهید پرداخت کاربر
                            <span class="text-red-600 dark:text-red-400 font-medium">
                                {{ $paymentNameToDelete }}
                            </span>
                            را حذف کنید؟ این عمل غیرقابل بازگشت است و اطلاعات مرتبط با این پرداخت نیز حذف خواهند شد.
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showDeleteModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="deletePayment"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        حذف پرداخت
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
