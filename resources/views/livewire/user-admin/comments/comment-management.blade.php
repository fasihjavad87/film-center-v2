<!-- resources/views/livewire/admin/comment-management.blade.php -->
<div class="p-6" x-data="{
    activeTab: 'comments',
    showDetailsModal: false,
    selectedComment: null,
    selectedCommentDetails: {},
    showReplyForms: {},

    // توابع جدید برای مودال‌ها
    openDeleteModal(commentId, userName) {
        const event = new CustomEvent('open-confirm-modal', {
            detail: {
                type: 'delete',
                commentId: commentId,
                userName: userName
            }
        });
        window.dispatchEvent(event);
    },

    openApprovalModal(commentId, userName, currentStatus, newStatus) {
        const event = new CustomEvent('open-confirm-modal', {
            detail: {
                type: 'approval',
                commentId: commentId,
                userName: userName,
                currentStatus: currentStatus,
                newStatus: newStatus
            }
        });
        window.dispatchEvent(event);
    },

    openVisibilityModal(commentId, userName, currentStatus, newStatus) {
        const event = new CustomEvent('open-confirm-modal', {
            detail: {
                type: 'visibility',
                commentId: commentId,
                userName: userName,
                currentStatus: currentStatus,
                newStatus: newStatus
            }
        });
        window.dispatchEvent(event);
    },

    openSpoilerModal(commentId, userName, currentStatus, newStatus) {
        const event = new CustomEvent('open-confirm-modal', {
            detail: {
                type: 'spoiler',
                commentId: commentId,
                userName: userName,
                currentStatus: currentStatus,
                newStatus: newStatus
            }
        });
        window.dispatchEvent(event);
    },

    init() {
        const urlParams = new URLSearchParams(window.location.search);
        const tabFromUrl = urlParams.get('activeTab');

        if (tabFromUrl && ['comments', 'reports', 'hiddens', 'license'].includes(tabFromUrl)) {
            this.activeTab = tabFromUrl;
        }

        this.$watch('activeTab', (value) => {
            this.updateUrlTab(value);
        });
    },

    updateUrlTab(tab) {
        const url = new URL(window.location);

        if (tab === 'comments') {
            url.searchParams.delete('activeTab');
        } else {
            url.searchParams.set('activeTab', tab);
        }

        window.history.replaceState({}, '', url.toString());
    },

    setActiveTab(tab) {
        this.activeTab = tab;
    }
}">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white">مدیریت کامنت‌ها</h1>

    <!-- فیلتر نوع و جستجو -->
    <div class="mb-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 border border-gray-100 dark:border-gray-600">
        <div class="flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
            <div class="flex items-center gap-x-2">
                <select wire:model.live="filterType"
                        class="border border-gray-200 dark:border-gray-400 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent min-w-[160px] bg-gray-50 dark:bg-gray-700 transition duration-200">
                    @foreach($this->commentableTypes as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>

                <div
                    class="flex gap-x-1 text-sm text-blue-600 dark:text-white whitespace-nowrap bg-blue-50 dark:bg-gray-700 px-3 py-1.5 rounded-lg border border-blue-100 dark:border-gray-400">
                    <svg class="w-4 h-4 fill-transparent">
                        <use xlink:href="#icon-chart-bold-duotone"></use>
                    </svg>
                    <div>
                    <span x-text="
                        activeTab === 'comments' ? '{{ $comments->count() }}' :
                        activeTab === 'reports' ? '{{ $reports->count() }}' :
                        activeTab === 'hiddens' ? '{{ $hiddenComments->count() }}' :
                        '{{ $licenseComments->count() }}'
                    "></span>
                        <span x-text="
                        activeTab === 'comments' ? 'کامنت' :
                        activeTab === 'reports' ? 'گزارش' :
                        activeTab === 'hiddens' ? 'بررسی شده' :
                        'رد مجوز'
                    "></span>
                    </div>
                </div>
            </div>

            <!-- فیلد جستجوی عنوان -->
            @if($this->showSearchField)
                <div class="flex items-center">
                    <div class="relative">
                        <input
                            type="text"
                            wire:model.live.debounce.500ms="searchTitle"
                            placeholder="جستجو در {{ $filterType === \App\Models\Movies::class ? 'فیلم‌ها' : 'سریال‌ها' }}..."
                            class="border border-gray-200 dark:border-gray-400 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent min-w-[320px] bg-gray-50 dark:bg-gray-700 transition duration-200"
                        >
                        @if($searchTitle)
                            <button
                                wire:click="$set('searchTitle', '')"
                                class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition duration-200"
                            >
                                {{--                                <i class="fa-regular fa-xmark"></i>--}}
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
                                {{--                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
                                {{--                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
                                {{--                                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>--}}
                                {{--                                </svg>--}}
                            </div>
                        @endif
                    </div>

                    {{--                    @if($searchTitle)--}}
                    {{--                        <span--}}
                    {{--                            class="text-sm text-blue-600 bg-blue-100 px-3 py-1.5 rounded-full border border-blue-200 transition duration-200">--}}
                    {{--                            🔍 "{{ $searchTitle }}"--}}
                    {{--                        </span>--}}
                    {{--                    @endif--}}
                </div>
            @endif
        </div>
    </div>

    <!-- تب‌ها -->
    <div class="mb-6">
        <div class="border-hidden">
            <nav class="-mb-px flex bg-gray-100 dark:bg-gray-800 rounded-md overflow-hidden *:m-1.5 *:cursor-pointer">
                <button
                    @click="setActiveTab('comments')"
                    :class="activeTab === 'comments' ? 'bg-blue-100 dark:bg-gray-600 text-blue-600 dark:text-white' : 'bg-transparent text-gray-500 dark:text-gray-300 hover:text-blue-600 dark:hover:text-white hover:bg-blue-100 dark:hover:bg-gray-600'"
                    class="flex gap-x-1 whitespace-nowrap rounded-md py-3 px-2 font-medium text-sm transition duration-200 border-hidden"
                >
                    <svg class="w-4 h-4 fill-transparent">
                        <use xlink:href="#icon-chat-round-dots-bold-duotone"></use>
                    </svg>
                    <span>همه کامنت‌ها</span>
                </button>
                <button
                    @click="setActiveTab('reports')"
                    :class="activeTab === 'reports' ? 'bg-blue-100 dark:bg-gray-600 text-blue-600 dark:text-white' : 'bg-transparent text-gray-500 dark:text-gray-300 hover:text-blue-600 dark:hover:text-white hover:bg-blue-100 dark:hover:bg-gray-600'"
                    class="flex gap-x-1 whitespace-nowrap rounded-md py-3 px-2 font-medium text-sm transition duration-200 border-hidden"
                >
                    <svg class="w-4 h-4 fill-transparent">
                        <use xlink:href="#icon-siren-rounded-bold-duotone"></use>
                    </svg>
                    <span>گزارش ها({{ $reports->count() }})</span>
                </button>
                <button
                    @click="setActiveTab('hiddens')"
                    :class="activeTab === 'hiddens' ? 'bg-blue-100 dark:bg-gray-600 text-blue-600 dark:text-white' : 'bg-transparent text-gray-500 dark:text-gray-300 hover:text-blue-600 dark:hover:text-white hover:bg-blue-100 dark:hover:bg-gray-600'"
                    class="flex gap-x-1 items-center whitespace-nowrap rounded-md py-3 px-2 font-medium text-sm transition duration-200 border-hidden"
                >
                    <svg class="w-4 h-4 fill-transparent">
                        <use xlink:href="#icon-eye-bold-duotone"></use>
                    </svg>
                    <span>بررسی شده ها({{ $hiddenComments->count() }})</span>
                </button>
                <button
                    @click="setActiveTab('license')"
                    :class="activeTab === 'license' ? 'bg-blue-100 dark:bg-gray-600 text-blue-600 dark:text-white' : 'bg-transparent text-gray-500 dark:text-gray-300 hover:text-blue-600 dark:hover:text-white hover:bg-blue-100 dark:hover:bg-gray-600'"
                    class="flex gap-x-1 items-center whitespace-nowrap rounded-md py-3 px-2 font-medium text-sm transition duration-200 border-hidden"
                >
                    <svg class="w-4 h-4 fill-transparent">
                        <use xlink:href="#icon-lock-password-bold-duotone"></use>
                    </svg>
                    <span>رد مجوز({{ $licenseComments->count() }})</span>
                </button>
            </nav>
        </div>
    </div>

    <!-- کامنت‌ها -->
    <div x-show="activeTab === 'comments'" x-transition:enter.duration.300ms>
        @if($comments->count() > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-600 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                کاربر
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                محتوا
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                وضعیت
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                عملیات
                            </th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($comments as $comment)
                            @include('livewire.user-admin.comments.partials.comment-with-replies', [
                                'comment' => $comment,
                                'level' => 0
                            ])
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
{{--            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center border border-gray-100 dark:border-gray-600">--}}
{{--                <div class="text-gray-400 text-6xl mb-4">💬</div>--}}
{{--                <p class="text-gray-500 text-lg">--}}
{{--                    @if($searchTitle)--}}
{{--                        🔍 هیچ کامنتی برای "{{ $searchTitle }}" یافت نشد.--}}
{{--                    @elseif($filterType !== 'all')--}}
{{--                        📝 هیچ کامنتی برای این نوع محتوا یافت نشد.--}}
{{--                    @else--}}
{{--                        💬 هیچ کامنتی یافت نشد.--}}
{{--                    @endif--}}
{{--                </p>--}}
{{--            </div>--}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center border border-gray-100 dark:border-gray-600">
                <div class="text-gray-400 text-6xl mb-4 flex justify-center">
                    <svg class="w-16 h-16 fill-transparent text-green-500">
                        <use xlink:href="#icon-chat-round-dots-bold-duotone"></use>
                    </svg>
                </div>
                <p class="text-gray-500 text-lg">هیچ کامنتی یافت نشد.</p>
            </div>
        @endif
    </div>

    <!-- گزارش‌ها -->
    <div x-show="activeTab === 'reports'" x-transition:enter.duration.300ms>
        @if($reports->count() > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-600 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                کاربر گزارش‌دهنده
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                کامنت
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                عملیات
                            </th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($reports as $report)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="ml-4">
                                            <div
                                                class="text-sm font-medium text-gray-900">{{ $report->user->name }}</div>
                                            <div
                                                class="text-xs text-gray-500">{{ $report->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 max-w-md">
                                        "{{ Str::limit($report->comment->content, 120) }}"
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        از: {{ $report->comment->user->name }} |
                                        {{ $report->comment->commentable_type_name }}
                                        : {{ $report->comment->commentable_title }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <button
                                            wire:click="resolveReport({{ $report->id }})"
                                            class="flex items-center space-x-1 text-green-600 hover:text-green-700 transition duration-200 p-2 rounded-lg hover:bg-green-50"
                                            title="حل شده"
                                        >
                                            <svg class="w-22px h-22px fill-transparent">
                                                <use xlink:href="#icon-check-square"></use>
                                            </svg>
                                        </button>
                                        <button
                                            wire:click="toggleSpoiler({{ $report->comment->id }})"
                                            class="flex items-center space-x-1 text-red-600 hover:text-red-700 transition duration-200 p-2 rounded-lg hover:bg-red-50"
                                            title="{{ $report->comment->is_spoiler ? 'حذف اسپویل' : 'علامت اسپویل' }}"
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
                                        </button>
                                        <button
{{--                                            wire:click="deleteComment({{ $report->comment->id }})"--}}
                                            class="flex items-center space-x-1 text-red-600 hover:text-red-700 transition duration-200 p-2 rounded-lg hover:bg-red-50"
                                            title="حذف کامنت"
                                            x-on:click="window.dispatchEvent(new CustomEvent('open-confirm-modal', {
                detail: {
                    type: 'delete',
                    commentId: {{ $report->comment->id }},
                    userName: '{{ $comment->user->name ?? 'کاربر حذف شده' }}',
                    currentStatus: '',
                    newStatus: ''
                }
            }))"
                                        >
                                            <svg class="w-22px h-22px fill-transparent">
                                                <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center border border-gray-100 dark:border-gray-600">
                <div class="text-gray-400 text-6xl mb-4 flex justify-center">
                    <svg class="w-16 h-16 fill-transparent text-red-500">
                        <use xlink:href="#icon-siren-rounded-bold-duotone"></use>
                    </svg>
                </div>
                <p class="text-gray-500 text-lg">هیچ گزارش جدیدی وجود ندارد.</p>
            </div>
        @endif
    </div>

    <!-- بررسی شده‌ها -->
    <div x-show="activeTab === 'hiddens'" x-transition:enter.duration.300ms>
        @if($hiddenComments->count() > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-600 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                کاربر
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                محتوا
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                وضعیت
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                عملیات
                            </th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($hiddenComments as $comment)
                            @include('livewire.user-admin.comments.partials.comment-with-replies', [
                                'comment' => $comment,
                                'level' => 0
                            ])
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center border border-gray-100 dark:border-gray-600">
                <div class="text-gray-400 text-6xl mb-4 flex justify-center">
                    <svg class="w-16 h-16 fill-transparent text-blue-500">
                        <use xlink:href="#icon-eye-bold-duotone"></use>
                    </svg>
                </div>
                <p class="text-gray-500 text-lg">
                    @if($searchTitle)
                        🔍 هیچ کامنت بررسی شده‌ای برای "{{ $searchTitle }}" یافت نشد.
                    @elseif($filterType !== 'all')
                        📝 هیچ کامنت بررسی شده‌ای برای این نوع محتوا یافت نشد.
                    @else
                        💬 هیچ کامنت بررسی شده‌ای یافت نشد.
                    @endif
                </p>
            </div>
        @endif
    </div>

    <!-- رد مجوز -->
    <div x-show="activeTab === 'license'" x-transition:enter.duration.300ms>
        @if($licenseComments->count() > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-600 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                کاربر
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                محتوا
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                وضعیت
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                عملیات
                            </th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($licenseComments as $comment)
                            @include('livewire.user-admin.comments.partials.comment-with-replies', [
                                'comment' => $comment,
                                'level' => 0
                            ])
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center border border-gray-100 dark:border-gray-600">
                <div class="text-gray-400 text-6xl mb-4 flex justify-center">
                    <svg class="w-16 h-16 fill-transparent text-yellow-500">
                        <use xlink:href="#icon-lock-password-bold-duotone"></use>
                    </svg>
                </div>
                <p class="text-gray-500 text-lg">
                    @if($searchTitle)
                        🔍 هیچ کامنت رد مجوزی برای "{{ $searchTitle }}" یافت نشد.
                    @elseif($filterType !== 'all')
                        📝 هیچ کامنت رد مجوزی برای این نوع محتوا یافت نشد.
                    @else
                        💬 هیچ کامنت رد مجوزی یافت نشد.
                    @endif
                </p>
            </div>
        @endif
    </div>

    <!-- مودال جزئیات کامنت -->
    <div x-show="showDetailsModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-start justify-center bg-black/50 z-50 p-4 overflow-y-auto">

        <div x-show="showDetailsModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-lg w-full transform transition-all duration-300 mt-10 sm:mt-20">

            <!-- هدر مودال -->
            <h4 class="flex gap-x-1 text-xl font-semibold text-indigo-700  border-b pb-3 mb-4">
                <svg class="w-[26px] h-[26px] fill-transparent">
                    <use xlink:href="#icon-chart-square-bold-duotone"></use>
                </svg>
                <span>جزئیات کامنت</span>
            </h4>

            <!-- محتوای مودال -->
            <template x-if="selectedCommentDetails">
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <div class="text-sm text-blue-600 flex items-center gap-x-0.5">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-like-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold -mb-1.5">لایک‌ها</span>
                            </div>
                            <div class="text-xl pt-1 font-bold text-blue-800"
                                 x-text="selectedCommentDetails.likes_count"></div>
                        </div>
                        <div class="bg-red-50 p-3 rounded-lg">
                            <div class="text-sm text-red-600 flex items-center gap-x-0.5">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-dislike-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold -mb-1">دیسلایک‌ها</span>
                            </div>
                            <div class="text-xl pt-1 font-bold text-red-800"
                                 x-text="selectedCommentDetails.dislikes_count"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-green-50 p-3 rounded-lg">
                            <div class="text-sm text-green-600 flex items-center gap-x-0.5">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-check-square-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold">وضعیت تایید</span>
                            </div>
                            <div class="text-base pt-1 font-bold text-green-800"
                                 x-text="selectedCommentDetails.is_approved ? 'در انتظار' : 'تایید شده'"></div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <div class="text-sm text-purple-600 flex items-center gap-x-0.5">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-eye-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold -mb-px">وضعیت نمایش</span>
                            </div>
                            <div class="text-base pt-1 font-bold text-purple-800"
                                 x-text="selectedCommentDetails.is_visible ? 'مخفی' : 'قابل مشاهده'"></div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-3 rounded-lg">
                        <div class="text-sm text-gray-600 flex items-center gap-x-0.5">
                            <svg class="w-[19px] h-[19px] fill-transparent">
                                <use xlink:href="#icon-document-add-bold-duotone"></use>
                            </svg>
                            <span class="font-semibold">محتوا</span>
                        </div>
                        <div class="text-gray-800 mt-1 wrap-anywhere" x-text="selectedCommentDetails.content"></div>
                    </div>
                </div>
            </template>

            <!-- دکمه بستن -->
            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <button
                    x-on:click="showDetailsModal = false; document.body.style.overflow = 'auto';"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-xl transition duration-200 shadow-lg shadow-indigo-500/50 cursor-pointer"
                >
                    بستن
                </button>
            </div>
        </div>
    </div>


    {{--    --}}{{-- مودال تأیید داینامیک --}}
    {{--    <div x-data="confirmModal()"--}}
    {{--         x-show="showConfirmModal" x-cloak--}}
    {{--         x-transition:enter="transition ease-out duration-300"--}}
    {{--         x-transition:enter-start="opacity-0"--}}
    {{--         x-transition:enter-end="opacity-100"--}}
    {{--         x-transition:leave="transition ease-in duration-200"--}}
    {{--         x-transition:leave-start="opacity-100"--}}
    {{--         x-transition:leave-end="opacity-0"--}}
    {{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

    {{--        <div x-show="showConfirmModal"--}}
    {{--             x-transition:enter="transition ease-out duration-300"--}}
    {{--             x-transition:enter-start="opacity-0 scale-95"--}}
    {{--             x-transition:enter-end="opacity-100 scale-100"--}}
    {{--             x-transition:leave="transition ease-in duration-200"--}}
    {{--             x-transition:leave-start="opacity-100 scale-100"--}}
    {{--             x-transition:leave-end="opacity-0 scale-95"--}}
    {{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md flex flex-col transform transition-all duration-300">--}}

    {{--            <div class="w-full">--}}
    {{--                --}}{{-- ساختار هدر --}}
    {{--                <div class="flex flex-col">--}}
    {{--                    --}}{{-- ردیف ۱: آیکون و عنوان --}}
    {{--                    <div class="flex items-center gap-x-1.5">--}}
    {{--                        <!-- آیکون داینامیک -->--}}
    {{--                        <div class="p-2 rounded-full flex-shrink-0"--}}
    {{--                             :class="{--}}
    {{--                             'bg-red-100': modalType === 'delete',--}}
    {{--                             'bg-yellow-100': modalType === 'approval',--}}
    {{--                             'bg-blue-100': modalType === 'visibility',--}}
    {{--                             'bg-orange-100': modalType === 'spoiler'--}}
    {{--                         }">--}}
    {{--                            <svg x-show="modalType === 'delete'" class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
    {{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>--}}
    {{--                            </svg>--}}
    {{--                            <svg x-show="modalType === 'approval'" class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
    {{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>--}}
    {{--                            </svg>--}}
    {{--                            <svg x-show="modalType === 'visibility'" class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
    {{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>--}}
    {{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>--}}
    {{--                            </svg>--}}
    {{--                            <svg x-show="modalType === 'spoiler'" class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
    {{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>--}}
    {{--                            </svg>--}}
    {{--                        </div>--}}

    {{--                        <!-- عنوان داینامیک -->--}}
    {{--                        <h3 class="text-lg leading-6 font-bold"--}}
    {{--                            :class="{--}}
    {{--                            'text-red-600 dark:text-red-400': modalType === 'delete',--}}
    {{--                            'text-yellow-600 dark:text-yellow-400': modalType === 'approval',--}}
    {{--                            'text-blue-600 dark:text-blue-400': modalType === 'visibility',--}}
    {{--                            'text-orange-600 dark:text-orange-400': modalType === 'spoiler'--}}
    {{--                        }"--}}
    {{--                            x-text="getModalTitle()">--}}
    {{--                        </h3>--}}
    {{--                    </div>--}}

    {{--                    --}}{{-- ردیف ۲: متن اصلی --}}
    {{--                    <div class="mt-3 mr-4">--}}
    {{--                        <p class="text-sm text-gray-700 dark:text-gray-300" x-text="getModalContent()"></p>--}}
    {{--                    </div>--}}
    {{--                </div>--}}

    {{--                --}}{{-- فوتر و دکمه‌ها --}}
    {{--                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
    {{--                    <button x-on:click="closeModal()"--}}
    {{--                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
    {{--                        لغو--}}
    {{--                    </button>--}}
    {{--                    <button x-on:click="confirmAction()"--}}
    {{--                            class="px-4 py-2 text-sm font-medium text-white rounded-lg hover:opacity-90 transition duration-150 shadow-md cursor-pointer"--}}
    {{--                            :class="{--}}
    {{--                            'bg-red-600 shadow-red-500/50': modalType === 'delete',--}}
    {{--                            'bg-yellow-600 shadow-yellow-500/50': modalType === 'approval',--}}
    {{--                            'bg-blue-600 shadow-blue-500/50': modalType === 'visibility',--}}
    {{--                            'bg-orange-600 shadow-orange-500/50': modalType === 'spoiler'--}}
    {{--                        }"--}}
    {{--                            x-text="getConfirmButtonText()">--}}
    {{--                    </button>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}

    {{--    <script>--}}
    {{--        function confirmModal() {--}}
    {{--            return {--}}
    {{--                showConfirmModal: false,--}}
    {{--                modalType: '',--}}
    {{--                modalCommentId: null,--}}
    {{--                modalUserName: '',--}}
    {{--                modalCurrentStatus: '',--}}
    {{--                modalNewStatus: '',--}}

    {{--                init() {--}}
    {{--                    // گوش دادن به ایونت باز کردن مودال--}}
    {{--                    window.addEventListener('open-confirm-modal', (event) => {--}}
    {{--                        this.openModal(event.detail);--}}
    {{--                    });--}}
    {{--                },--}}

    {{--                openModal(detail) {--}}
    {{--                    this.modalType = detail.type;--}}
    {{--                    this.modalCommentId = detail.commentId;--}}
    {{--                    this.modalUserName = detail.userName || 'کاربر حذف شده';--}}
    {{--                    this.modalCurrentStatus = detail.currentStatus || '';--}}
    {{--                    this.modalNewStatus = detail.newStatus || '';--}}
    {{--                    this.showConfirmModal = true;--}}
    {{--                    document.body.style.overflow = 'hidden';--}}
    {{--                },--}}

    {{--                closeModal() {--}}
    {{--                    this.showConfirmModal = false;--}}
    {{--                    document.body.style.overflow = 'auto';--}}
    {{--                    this.resetModal();--}}
    {{--                },--}}

    {{--                resetModal() {--}}
    {{--                    this.modalType = '';--}}
    {{--                    this.modalCommentId = null;--}}
    {{--                    this.modalUserName = '';--}}
    {{--                    this.modalCurrentStatus = '';--}}
    {{--                    this.modalNewStatus = '';--}}
    {{--                },--}}

    {{--                getModalTitle() {--}}
    {{--                    const titles = {--}}
    {{--                        'delete': 'تأیید حذف کامنت',--}}
    {{--                        'approval': 'تغییر وضعیت تایید',--}}
    {{--                        'visibility': 'تغییر وضعیت نمایش',--}}
    {{--                        'spoiler': 'تغییر وضعیت اسپویل'--}}
    {{--                    };--}}
    {{--                    return titles[this.modalType] || 'تأیید عملیات';--}}
    {{--                },--}}

    {{--                getModalContent() {--}}
    {{--                    const contents = {--}}
    {{--                        'delete': `آیا مطمئن هستید که می‌خواهید کامنت کاربر «${this.modalUserName}» را حذف کنید؟ این عمل غیرقابل بازگشت است.`,--}}
    {{--                        'approval': `آیا می‌خواهید وضعیت تایید کامنت کاربر «${this.modalUserName}» را از «${this.modalCurrentStatus}» به «${this.modalNewStatus}» تغییر دهید؟`,--}}
    {{--                        'visibility': `آیا می‌خواهید وضعیت نمایش کامنت کاربر «${this.modalUserName}» را از «${this.modalCurrentStatus}» به «${this.modalNewStatus}» تغییر دهید؟`,--}}
    {{--                        'spoiler': `آیا می‌خواهید وضعیت اسپویل کامنت کاربر «${this.modalUserName}» را از «${this.modalCurrentStatus}» به «${this.modalNewStatus}» تغییر دهید؟`--}}
    {{--                    };--}}
    {{--                    return contents[this.modalType] || 'آیا از انجام این عمل مطمئن هستید؟';--}}
    {{--                },--}}

    {{--                getConfirmButtonText() {--}}
    {{--                    const texts = {--}}
    {{--                        'delete': 'حذف کامنت',--}}
    {{--                        'approval': 'تغییر وضعیت',--}}
    {{--                        'visibility': 'تغییر وضعیت',--}}
    {{--                        'spoiler': 'تغییر وضعیت'--}}
    {{--                    };--}}
    {{--                    return texts[this.modalType] || 'تأیید';--}}
    {{--                },--}}

    {{--                confirmAction() {--}}
    {{--                    if (this.modalCommentId && this.modalType) {--}}
    {{--                        // ارسال ایونت به Livewire برای اجرای عملیات--}}
    {{--                        Livewire.dispatch('executeCommentAction', {--}}
    {{--                            type: this.modalType,--}}
    {{--                            commentId: this.modalCommentId--}}
    {{--                        });--}}
    {{--                    }--}}
    {{--                    this.closeModal();--}}
    {{--                }--}}
    {{--            }--}}
    {{--        }--}}
    {{--    </script>--}}
    <x-confirm-modal/>

    <!-- پیام‌های فلش -->
    @if (session()->has('message'))
        <div
            class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition duration-300">
            ✅ {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div
            class="fixed bottom-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition duration-300">
            ❌ {{ session('error') }}
        </div>
    @endif
</div>

