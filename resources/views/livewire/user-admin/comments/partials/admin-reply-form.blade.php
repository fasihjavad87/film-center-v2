<!-- resources/views/livewire/user-admin/comments/partials/admin-reply-form.blade.php -->
@php
    $indentClass = match($level) {
        1 => 'bg-blue-50 border-r-4 border-blue-200',
        2 => 'bg-green-50 border-r-4 border-green-200',
        default => 'bg-gray-50'
    };

    $indentPadding = match($level) {
        1 => 'pr-8',
        2 => 'pr-16',
        default => ''
    };
@endphp

    <!-- فرم پاسخ ادمین - با شرط نمایش -->
<tr class="{{ $indentClass }} transition duration-150"
    x-show="showReplyForms['{{ $comment->id }}']"
    x-transition:enter.duration.300ms
    x-transition:leave.duration.200ms
    wire:key="reply-form-{{ $comment->id }}" x-cloak>
    <td colspan="4" class="px-6 py-4 {{ $indentPadding }}">
        <div class="flex items-start gap-x-1.5">
            <div class="flex-shrink-0">
                <div class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-22px h-22px fill-transparent text-blue-600">
                        <use xlink:href="#icon-chat-square-line-chat-line-bold-duotone"></use>
                    </svg>
                </div>
            </div>
            <div class="flex-1 pt-1" x-data="{ text: '' }">
                <div class="">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        پاسخ ادمین به کامنت {{ $comment->user->name }}
                    </label>
                    <textarea
                        x-model="text"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 resize-none"
                        rows="3"
                        placeholder="پاسخ ادمین را وارد کنید..."
                    ></textarea>
                </div>
                <div class="flex items-center justify-between mt-3">
                    <div class="flex items-center text-xs text-black gap-x-0.5 bg-orange-100 py-1.5 px-1 rounded-sm">
                        <svg class="w-5 h-5 fill-transparent text-orange-500">
                            <use xlink:href="#icon-danger-triangle-bold-duotone"></use>
                        </svg>
                        <span class="font-medium pt-0.5">حداکثر ۳ سطح پاسخ مجاز است</span>
                    </div>
                    <div class="flex items-center gap-x-2">
                        <button
                            x-on:click="
                                showReplyForms['{{ $comment->id }}'] = false;
                                text = '';
                            "
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition duration-150 cursor-pointer"
                        >
                            <span>انصراف</span>
                        </button>
                        <button
                            x-on:click="
                                if (text.trim()) {
                                    $wire.adminReply({{ $comment->id }}, text);
                                    text = '';
                                    showReplyForms['{{ $comment->id }}'] = false;
                                }
                            "
                            x-bind:disabled="!text.trim()"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition duration-150 cursor-pointer disabled:bg-indigo-400 disabled:cursor-not-allowed"
                        >
                            <span>ارسال پاسخ</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </td>
</tr>
