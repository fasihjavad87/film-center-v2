@php
    $isCommentByAdmin = $comment->user->isAdmin();
    $userReaction = $comment->userReaction;
    $likesCount = $comment->likes_count ?? 0;
    $dislikesCount = $comment->dislikes_count ?? 0;
     $isOwner = auth()->check() && auth()->id() === $comment->user_id;

    $replyIndentClass = $level > 0 ? 'pr-4 md:pr-6' : '';
    $commentBgClass = $level % 2 === 0 ? 'bg-gray-900 dark:bg-gray-800' : 'bg-gray-800';
@endphp

<div class="comment-item {{ $commentBgClass }} rounded-xl shadow-md transition-all duration-300 p-2.5 md:p-6 {{ $replyIndentClass }}"
     wire:key="comment-{{ $comment->id }}-level-{{ $level }}"
     x-data="{ showReplies: false }">

    <div class="flex items-start justify-between">
        <div class="flex items-center gap-x-2">
            <div class="relative w-11 h-11 rounded-full overflow-hidden {{ $isCommentByAdmin ? 'flex items-center justify-center border-[1.4px] border-gray-200 bg-gray-900' : '' }}">
                @if($comment->user->avatar)
                    @if($isCommentByAdmin)
                        <div class="text-red-500 font-bold pt-[5px] text-2xl">F</div>
                    @else
                        <img src="{{ asset('uploads/' . $comment->user->avatar) }}" alt="" class="w-full h-full object-cover">
                    @endif
                @else
                    <img src="{{ asset('Auth/images/user.svg') }}" alt="avatar-user" class="w-full h-full object-cover">
                @endif
            </div>
            <div class="flex flex-col text-xs">
                @if(!$isCommentByAdmin)
                    <span class="text-base text-gray-300 font-medium select-none">{{ $comment->user->name }}</span>
                @endif
                @if($isCommentByAdmin)
                    <span class="text-base text-gray-300 font-medium select-none">مدیر سایت</span>
                @endif
                <span class="font-normal text-gray-400 select-none" title="{{ $comment->created_at->format('Y/m/d H:i') }}">
                    {{ $comment->created_at->diffForHumans() }}
                </span>
            </div>
        </div>

        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 gap-x-1.5">
            <div class="flex items-center py-1 px-2 gap-x-2 rounded-md {{ $level % 2 === 0 ? 'bg-gray-800' : 'bg-gray-900' }}">
                <button wire:click="toggleLike({{ $comment->id }})"
                        class="flex items-center transition duration-200 p-0 cursor-pointer gap-x-0.5 {{ $userReaction === 'like' ? 'text-green-600 ' : 'text-gray-300 hover:text-green-600' }}"
                        title="لایک">
                    <svg class="w-5 h-5 md:w-22px md:h-22px fill-transparent">
                        <use xlink:href="#icon-like"></use>
                    </svg>
                    <span class="font-bold -mb-1.5">{{ $likesCount }}</span>
                </button>
                <div class="h-5 w-[1.4px] bg-white"></div>
                <button wire:click="toggleDislike({{ $comment->id }})"
                        class="flex items-center transition duration-200 p-0 cursor-pointer gap-x-0.5 {{ $userReaction === 'dislike' ? 'text-red-600' : 'text-gray-300 hover:text-red-600' }}"
                        title="دیسلایک">
                    <svg class="w-5 h-5 md:w-22px md:h-22px fill-transparent">
                        <use xlink:href="#icon-dislike"></use>
                    </svg>
                    <span class="font-bold -mt-1">{{ $dislikesCount }}</span>
                </button>
            </div>

            @auth
                @if(!$isCommentByAdmin)
                    <button
                        @click="
                            const event = new CustomEvent('open-report-modal', {
                                detail: {
                                    commentId: {{ $comment->id }},
                                    userName: '{{ $isCommentByAdmin ? 'مدیر سایت' : addslashes($comment->user->name) }}'
                                }
                            });
                            window.dispatchEvent(event);
                        "
                        class="p-1 rounded-sm text-gray-300 hover:text-red-500 transition duration-200 text-xs flex items-center cursor-pointer {{ $level % 2 === 0 ? 'bg-gray-800' : 'bg-gray-900' }}"
                        title="گزارش این کامنت">
                        <svg class="w-5 h-5 md:w-22px md:h-22px fill-transparent">
                            <use xlink:href="#icon-danger-circle"></use>
                        </svg>
                    </button>
                @endif
            @endauth
        </div>
    </div>

    <div class="comment-content mb-2 text-gray-800 dark:text-gray-200">
        @if($comment->is_spoiler && !$isUserAdmin && !$isOwner)
            <div x-data="{ showSpoiler: false }" class="relative rounded-lg overflow-hidden mt-1.5">

                <!-- لایه تار شیشه‌ای -->
                <div
                    x-show="!showSpoiler"
                    class="absolute inset-0 bg-white/10 backdrop-blur-xs z-10 flex items-center justify-center p-4"
                    x-transition.opacity
                >
                    <button
                        @click="showSpoiler = true"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-sm text-sm hover:bg-indigo-700 transition duration-200 shadow-md cursor-pointer"
                    >
                        <span class="hidden md:block select-none">این کامنت حاوی محتوای فاش شده (اسپویل) است.</span>
                        <span class="block md:hidden select-none">مشاهده محتوا</span>
                    </button>
                </div>

                <!-- فقط یک متن واقعی -->
                <div class="p-4">
                    <p class="text-sm text-gray-50 leading-relaxed select-none">
                        {{ $comment->content }}
                    </p>
                </div>

                <!-- دکمه بستن -->
{{--                <button--}}
{{--                    x-show="showSpoiler"--}}
{{--                    @click="showSpoiler = false"--}}
{{--                    x-transition.opacity--}}
{{--                    class="text-red-600 dark:text-red-400 text-sm hover:text-red-800 dark:hover:text-red-200 transition font-medium"--}}
{{--                >--}}
{{--                    <i class="fa-solid fa-eye-slash ml-1"></i>--}}
{{--                    بستن محتوا--}}
{{--                </button>--}}
            </div>

        @else
            <p class="text-sm text-gray-50 leading-relaxed pt-1.5 pr-3.5 select-none">
                {{ $comment->content }}
            </p>
        @endif
    </div>

    <div class="flex items-center justify-end text-sm">
        <div class="flex items-center gap-x-1">
            <!-- دکمه پاسخ -->
            @if($comment->canReply() && auth()->check())
                <button
                    @click="
            const event = new CustomEvent('open-reply-modal', {
                detail: {
                    commentId: {{ $comment->id }},
                    userName: '{{ $isCommentByAdmin ? 'مدیر سایت' : addslashes($comment->user->name) }}'
                }
            });
            window.dispatchEvent(event);
        "
                    class="p-1.5 rounded-sm text-gray-300 hover:text-indigo-600 transition duration-200 text-xs flex items-center cursor-pointer {{ $level > 0 ? 'bg-gray-900' : 'bg-gray-800' }}"
                    title="پاسخ به این کامنت">
                    <svg class="w-5 h-5 md:w-22px md:h-22px fill-transparent">
                        <use xlink:href="#icon-reply"></use>
                    </svg>
                </button>
            @endif

            <!-- دکمه نمایش/مخفی کردن پاسخ‌ها -->
            @if($comment->replies->count() > 0)
                <button @click="showReplies = !showReplies"
                        class="p-1.5 gap-x-0.5 rounded-sm text-gray-300 transition duration-200 text-xs flex items-center cursor-pointer bg-indigo-700 hover:bg-indigo-800"
                        :title="showReplies ? 'مخفی کردن پاسخ‌ها' : 'نمایش پاسخ‌ها'">
                    <span class="font-medium">پاسخ ها</span>
                    <span class="hidden md:inline-block font-medium">({{ $comment->replies->count() }})</span>
                    <svg class="w-5 h-5 md:w-22px md:h-22px fill-transparent transition-transform duration-200" :class="{ 'rotate-180': showReplies }">
                        <use xlink:href="#icon-list-arrow-down-minimalistic"></use>
                    </svg>
                </button>
            @endif
        </div>
    </div>

    <!-- نمایش پاسخ‌ها -->
    <div  class="grid transition-[grid-template-rows] duration-100 overflow-hidden"
         :class="showReplies ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'">
        @if($comment->replies->count() > 0)
            <div class="space-y-4 min-h-0" :class="showReplies ? 'mt-4' : 'mt-0'">
                @foreach($comment->replies as $reply)
                    @include('livewire.partials.comment-item', [
                        'comment' => $reply,
                        'level' => $level + 1
                    ])
                @endforeach
            </div>
        @endif
    </div>
{{--    <script>--}}
{{--        document.addEventListener('alpine:init', () => {--}}
{{--            // گوش دادن به ایونت باز کردن مودال پاسخ--}}
{{--            document.addEventListener('open-reply-modal', (event) => {--}}
{{--                const detail = event.detail;--}}
{{--                const component = document.querySelector('[x-data]').__x.$data;--}}

{{--                component.replyToCommentId = detail.commentId;--}}
{{--                component.replyToUserName = detail.userName;--}}
{{--                component.showReplyModal = true;--}}
{{--                component.replyContent = '';--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}
</div>
