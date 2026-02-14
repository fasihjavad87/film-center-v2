<div class="comments-section antialiased"
     wire:key="comment-system-{{ $commentable->id }}-{{ $commentable->getMorphClass() }}">

    <!-- دکمه ثبت نظر جدید -->
    <div class="mb-8 flex justify-between items-center px-2 md:px-0">
        <h3 class="text-[22px] font-medium text-gray-100 select-none">
            نظرات کاربران
        </h3>
        <button
            @click="
                if (!{{ auth()->check() ? 'true' : 'false' }}) {
                    const event = new CustomEvent('open-comment-modal');
                    window.dispatchEvent(event);
                } else {
                    const event = new CustomEvent('open-comment-modal');
                    window.dispatchEvent(event);
                }
            "
            class="w-fit bg-indigo-700 hover:bg-indigo-800 text-white p-2.5 rounded-[10px] shadow-lg shadow-indigo-500/30 transition duration-300 flex items-center justify-center cursor-pointer gap-x-0.5"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <span class="text-sm font-medium select-none">ثبت نظر جدید</span>
        </button>
    </div>

    <div class="space-y-6">
        @forelse($comments as $comment)
            @include('livewire.partials.comment-item', [
                'comment' => $comment,
                'level' => 0
            ])
        @empty
{{--            <div class="flex items-center flex-col gap-y-1 bg-gray-800 rounded-xl shadow-inner p-10 text-center border-dashed border-2 border-gray-500">--}}
{{--                <i class="fa-regular fa-comment-dots text-4xl text-gray-400 mb-3"></i>--}}
{{--                <svg class="w-11 h-11 text-gray-300 fill-transparent">--}}
{{--                    <use xlink:href="#icon-chat-round-dots"></use>--}}
{{--                </svg>--}}
{{--                <p class="text-lg font-medium text-gray-300 select-none">اولین نظر را شما ثبت کنید!</p>--}}
{{--                <p class="text-sm text-gray-400 select-none">هنوز هیچ نظری برای نمایش وجود ندارد.</p>--}}
{{--            </div>--}}
            <div class="text-center py-8">
                <div
                    class="inline-flex items-center justify-center w-12 h-12 bg-gray-800/50 rounded-full mb-3">
                    <svg class="w-6 h-6 fill-transparent text-gray-400">
                        <use xlink:href="#icon-chat-round-dots"></use>
                    </svg>
                </div>
                <h4 class="text-base font-medium text-gray-300 mb-1 select-none">اولین نظر را شما ثبت کنید!</h4>
                <p class="text-gray-400 text-sm select-none">
                    هنوز هیچ نظری برای نمایش وجود ندارد.
                </p>
            </div>
        @endforelse
    </div>
</div>
