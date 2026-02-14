<!-- resources/views/livewire/user-admin/comments/partials/comment-row.blade.php -->
@php
    $indentClass = match($level) {
        1 => 'bg-blue-50 border-r-4 border-blue-200',
        2 => 'bg-green-50 border-r-4 border-green-200',
        default => ''
    };

    $indentIcon = match($level) {
        1 => 'send-square',
        2 => 'send-twice-square',
        default => ''
    };
@endphp

<tr class="hover:bg-gray-50 transition duration-150 {{ $indentClass }}"
    wire:key="comment-{{ $comment->id }}-level-{{ $level }}">
    <!-- ستون کاربر -->
    <td class="p-4 whitespace-nowrap">
        <div class="flex items-center">
            @if($level > 0)
                <span class="text-gray-400 ml-1">
                <svg class="w-22px h-22px fill-transparent">
                    <use xlink:href="#icon-{{ $indentIcon }}"></use>
                </svg>
            </span>
            @endif
            <div class="{{ $level > 0 ? 'mr-2' : 'ml-4' }}">
                <div class="text-sm font-medium text-gray-900 flex items-center gap-2">
                    <!-- چک کردن لود شدن user -->
                    @if($comment->user)
                        {{ $comment->user->name }}
                        @if($comment->user->isAdmin())
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">ادمین</span>
                        @endif
                    @else
                        <span class="text-gray-400">کاربر حذف شده</span>
                    @endif
                </div>
                <div class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</div>
                <div class="text-xs text-gray-400 mt-1.5">
                    <span class="bg-gray-100 px-2 py-1 rounded">{{ $comment->commentable_type_name }}</span>
                    <!-- چک کردن لود شدن commentable -->
                    @if($comment->commentable)
                        <span class="text-gray-600">{{ $comment->commentable->title ?? 'بدون عنوان' }}</span>
                    @else
                        <span class="text-gray-400">محتوا حذف شده</span>
                    @endif
                </div>
            </div>
        </div>
    </td>

    <!-- ستون محتوا -->
    <td class="px-6 py-4">
        <div class="text-sm text-gray-900 max-w-md">
            {{ Str::limit($comment->content, 60) }}
            @if($comment->is_spoiler)
                <span
                    class="inline-flex items-center gap-x-1 px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800 mr-2">
                    <svg class="w-4 h-4 fill-transparent">
                        <use xlink:href="#icon-siren-rounded-bold-duotone"></use>
                    </svg>
                    <span class="pt-0.5">اسپویل</span>
                </span>
            @endif
            @if($comment->parent_id)
                <div class="text-xs text-gray-500 mt-1">💬 پاسخ به کامنت #{{ $comment->parent_id }}</div>
            @endif
        </div>
    </td>

    <!-- ستون وضعیت -->
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex flex-col space-y-2">
            <button
                x-on:click="
        selectedCommentDetails = {
            likes_count: {{ $comment->likes_count ?? 0 }},
            dislikes_count: {{ $comment->dislikes_count ?? 0 }},
            is_approved: {{ $comment->is_approved ? 'true' : 'false' }},
            is_visible: {{ $comment->is_visible ? 'true' : 'false' }},
            content: @js($comment->content)
        };
        showDetailsModal = true;
        document.body.style.overflow = 'hidden';
    "
                class="inline-flex items-center gap-x-0.5 px-3 py-1 rounded text-xs font-medium bg-purple-100 text-purple-800 hover:bg-purple-200 transition duration-200 cursor-pointer"
            >
                <svg class="w-3.5 h-3.5 fill-transparent">
                    <use xlink:href="#icon-eye-bold"></use>
                </svg>
                {{--                <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20">--}}
                {{--                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>--}}
                {{--                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>--}}
                {{--                </svg>--}}
                جزئیات
            </button>

            <div class="flex space-x-1">
{{--                <template x-if="activeTab === 'comments' || activeTab === 'license'" x-cloak>--}}
                    <span
                        class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $comment->is_approved ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
{{--                    {{ $comment->is_approved ? '✅' : '⏳' }}--}}
                            @if($comment->is_approved)
                                <svg class="w-4 h-4 fill-transparent">
                                    <use xlink:href="#icon-lock-password-bold-duotone"></use>
                                </svg>
                            @else
                                <svg class="w-4 h-4 fill-transparent">
                                    <use xlink:href="#icon-lock-password-unlocked-bold-duotone"></use>
                                </svg>
                             @endif
                    </span>
{{--                </template>--}}
{{--                <template x-if="activeTab === 'comments' || activeTab === 'hiddens'" x-cloak>--}}
                    <span
                        class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $comment->is_visible ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800' }}">
{{--                    {{ $comment->is_visible ? '👁️' : '🙈' }}--}}
                            @if($comment->is_visible)
                                <svg class="w-4 h-4 fill-transparent">
                                    <use xlink:href="#icon-eye-closed-bold-duotone"></use>
                                </svg>
                            @else
                                <svg class="w-4 h-4 fill-transparent">
                                    <use xlink:href="#icon-eye-bold-duotone"></use>
                                </svg>
                          @endif
                    </span>
{{--                </template>--}}
                @if($comment->is_spoiler)
                    <span
                        class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-500">
{{--                        🚨--}}
                         <svg class="w-4 h-4 fill-transparent">
                    <use xlink:href="#icon-siren-rounded-bold-duotone"></use>
                </svg>
                    </span>
                @endif
            </div>
        </div>
    </td>

    <!-- ستون عملیات -->
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center gap-x-1">
            <!-- دکمه پاسخ ادمین -->
            @if($comment->canReply())
                <button
                    x-on:click="showReplyForms['{{ $comment->id }}'] = !showReplyForms['{{ $comment->id }}']"
                    class="flex items-center cursor-pointer text-blue-600 hover:text-blue-700 transition duration-200 p-2 rounded-lg hover:bg-blue-50"
                    title="پاسخ ادمین"
                >
                    <svg class="w-22px h-22px fill-transparent">
                        <use xlink:href="#icon-reply"></use>
                    </svg>
                    {{--                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">--}}
                    {{--                        <path fill-rule="evenodd" d="M7.707 3.293a1 1 0 010 1.414L5.414 7H11a7 7 0 017 7v2a1 1 0 11-2 0v-2a5 5 0 00-5-5H5.414l2.293 2.293a1 1 0 11-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>--}}
                    {{--                    </svg>--}}
                </button>
            @endif

            <!-- دکمه تایید/لغو تایید -->
{{--            <template x-if="activeTab === 'comments' || activeTab === 'license'" x-cloak>--}}
                <button
                    x-on:click="window.dispatchEvent(new CustomEvent('open-confirm-modal', {
    detail: {
        type: 'approval', {{-- نوع عملیات --}}
        commentId: {{ $comment->id }}, {{-- آی‌دی کامنت --}}
        userName: '{{ $comment->user->name ?? 'کاربر حذف شده' }}', {{-- اسم کاربر --}}
        currentStatus: '{{ $comment->is_approved ? 'تایید نشده' : 'تایید شده' }}', {{-- وضعیت فعلی --}}
        newStatus: '{{ $comment->is_approved ? 'تایید شده' : 'تایید نشده' }}' {{-- وضعیت بعد از تغییر --}}
    }
}))"
{{--                    x-on:click="openApprovalModal({{ $comment->id }}, '{{ $comment->user->name ?? 'کاربر حذف شده' }}', '{{ $comment->is_approved ? 'تایید نشده' : 'تایید شده' }}', '{{ $comment->is_approved ? 'تایید شده' : 'تایید نشده' }}')"--}}
{{--                    wire:click="toggleApproval({{ $comment->id }})"--}}
                    class="flex items-center cursor-pointer {{ $comment->is_approved ? 'text-green-600 hover:text-green-700' : 'text-yellow-600 hover:text-yellow-700' }} transition duration-200 p-2 rounded-lg {{ $comment->is_approved ? 'hover:bg-yellow-50' : 'hover:bg-green-50' }}"
                    title="{{ $comment->is_approved ? 'لغو تایید' : 'تایید' }}"
                >
                    @if($comment->is_approved)
                        <svg class="w-22px h-22px fill-transparent">
                            <use xlink:href="#icon-lock-password-unlocked"></use>
                        </svg>
                    @else
                        <svg class="w-22px h-22px fill-transparent">
                            <use xlink:href="#icon-lock-password"></use>
                        </svg>
                    @endif
                </button>
{{--            </template>--}}

            <!-- دکمه نمایش/مخفی -->
{{--            <template x-if="activeTab === 'comments' || activeTab === 'hiddens'" x-cloak>--}}
                <button
                    x-on:click="window.dispatchEvent(new CustomEvent('open-confirm-modal', {
    detail: {
        type: 'visibility', {{-- نوع عملیات --}}
        commentId: {{ $comment->id }}, {{-- آی‌دی کامنت --}}
        userName: '{{ $comment->user->name ?? 'کاربر حذف شده' }}', {{-- اسم کاربر --}}
        currentStatus: '{{ $comment->is_approved ? 'قابل مشاهده' : 'مخفی' }}', {{-- وضعیت فعلی --}}
        newStatus: '{{ $comment->is_approved ? 'مخفی' : 'قابل مشاهده' }}' {{-- وضعیت بعد از تغییر --}}
    }
}))"
{{--                    x-on:click="openVisibilityModal({{ $comment->id }}, '{{ $comment->user->name ?? 'کاربر حذف شده' }}', '{{ $comment->is_visible ? 'مخفی' : 'قابل مشاهده' }}', '{{ $comment->is_visible ? 'قابل مشاهده' : 'مخفی' }}')"--}}
{{--                    wire:click="toggleVisibility({{ $comment->id }})"--}}
                    class="flex items-center cursor-pointer text-blue-600 hover:text-blue-700 transition duration-200 p-2 rounded-lg hover:bg-blue-50"
                    title="{{ $comment->is_visible ? 'مخفی کردن' : 'نمایش' }}"
                >

                    @if($comment->is_visible)
                        <svg class="w-22px h-22px fill-transparent">
                            <use xlink:href="#icon-eye"></use>
                        </svg>
                        {{--                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">--}}
                        {{--                        <path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd"></path>--}}
                        {{--                        <path d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.741L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.065 7 9.542 7 .847 0 1.669-.105 2.454-.303z"></path>--}}
                        {{--                    </svg>--}}
                    @else
                        <svg class="w-22px h-22px fill-transparent">
                            <use xlink:href="#icon-eye-closed"></use>
                        </svg>
                        {{--                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">--}}
                        {{--                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>--}}
                        {{--                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>--}}
                        {{--                    </svg>--}}
                    @endif
                </button>
{{--            </template>--}}

            <!-- دکمه اسپویل -->
            <button
                x-on:click="window.dispatchEvent(new CustomEvent('open-confirm-modal', {
    detail: {
        type: 'visibility', {{-- نوع عملیات --}}
        commentId: {{ $comment->id }}, {{-- آی‌دی کامنت --}}
        userName: '{{ $comment->user->name ?? 'کاربر حذف شده' }}', {{-- اسم کاربر --}}
        currentStatus: '{{ $comment->is_approved ? 'بدون اسپویل' : 'دارای اسپویل' }}', {{-- وضعیت فعلی --}}
        newStatus: '{{ $comment->is_approved ? 'دارای اسپویل' : 'بدون اسپویل' }}' {{-- وضعیت بعد از تغییر --}}
    }
}))"
{{--                x-on:click="openSpoilerModal({{ $comment->id }}, '{{ $comment->user->name ?? 'کاربر حذف شده' }}', '{{ $comment->is_spoiler ? 'دارای اسپویل' : 'بدون اسپویل' }}', '{{ $comment->is_spoiler ? 'بدون اسپویل' : 'دارای اسپویل' }}')"--}}
{{--                wire:click="toggleSpoiler({{ $comment->id }})"--}}
                class="flex items-center cursor-pointer {{ $comment->is_spoiler ? 'text-gray-600 hover:text-gray-700' : 'text-red-600 hover:text-red-700' }} transition duration-200 p-2 rounded-lg {{ $comment->is_spoiler ? 'hover:bg-gray-100' : 'hover:bg-red-50' }}"
                title="{{ $comment->is_spoiler ? 'حذف اسپویل' : 'علامت اسپویل' }}"
            >
                @if($comment->is_spoiler)
                    <svg class="w-22px h-22px fill-transparent">
                        <use xlink:href="#icon-danger"></use>
                    </svg>
                @else
                    <svg class="w-22px h-22px fill-transparent">
                        <use xlink:href="#icon-danger-bold"></use>
                    </svg>
                @endif
                {{--                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">--}}
                {{--                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>--}}
                {{--                </svg>--}}
            </button>

            <!-- دکمه حذف -->
            <button
{{--                x-on:click="openDeleteModal({{ $comment->id }}, '{{ $comment->user->name ?? 'کاربر حذف شده' }}')"--}}
{{--                wire:click="deleteComment({{ $comment->id }})"--}}
x-on:click="window.dispatchEvent(new CustomEvent('open-confirm-modal', {
                detail: {
                    type: 'delete',
                    commentId: {{ $comment->id }},
                    userName: '{{ $comment->user->name ?? 'کاربر حذف شده' }}',
                    currentStatus: '',
                    newStatus: ''
                }
            }))"
                class="flex items-center cursor-pointer text-red-600 hover:text-red-700 transition duration-200 p-2 rounded-lg hover:bg-red-50"
                title="حذف کامنت"
            >
                <svg class="w-22px h-22px fill-transparent">
                    <use xlink:href="#icon-trash-bin-minimalistic"></use>
                </svg>
                {{--                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">--}}
                {{--                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>--}}
                {{--                </svg>--}}
            </button>
        </div>
    </td>
</tr>
