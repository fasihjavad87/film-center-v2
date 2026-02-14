<div class="flex flex-col gap-5"
     x-data="{
        showModal: false,
        init() {
            // وقتی لیست ایجاد شد، مودال رو ببند
            this.$wire.$on('list-created', () => {
                this.showModal = false;
                this.$wire.listNameInput = '';
            });
        }
     }">

    {{-- مودال ایجاد لیست جدید --}}
    <div x-show="showModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-[2px] dark:bg-black/30"
         x-transition.opacity.duration.300ms style="display:none">

        <div x-show="showModal" @click.outside="showModal = false" @keydown.escape.window="showModal = false"
             class="bg-white dark:bg-gray-900 rounded-2xl overflow-hidden shadow-2xl w-full max-w-[74vh] md:max-w-lg
                    flex flex-col border border-gray-200 dark:border-gray-700/60 max-h-[74vh] md:max-h-[80vh]"
             x-transition.scale.duration.250ms style="max-height:80vh">

            {{-- هدر مودال --}}
            <div class="px-6 py-4 sticky top-0 bg-white dark:bg-gray-900 z-10 flex items-center justify-between border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 select-none">
                    ایجاد لیست جدید
                </h3>
                <button @click="showModal = false"
                        class="p-1 rounded-md bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700
                               text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            {{-- بدنه مودال --}}
            <div class="px-6 py-6 overflow-y-auto flex-1" style="max-height:calc(80vh - 130px)">
                <div class="max-w-md mx-auto">
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-1 select-none">
                            ایجاد لیست جدید
                        </h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 select-none">
                            یک نام دلخواه برای لیست علاقه‌مندی‌های خود انتخاب کنید
                        </p>
                    </div>

                    <form wire:submit.prevent="saveList" class="space-y-4">
                        <div>
                            <label for="listNameInput" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 select-none">
                                نام لیست
                            </label>
                            <input type="text"
                                   id="listNameInput"
                                   wire:model="listNameInput"
                                   x-model="$wire.listNameInput"
                                   class="w-full px-3 py-2.5 text-sm bg-white dark:bg-gray-800
                                          border border-gray-300 dark:border-gray-700 rounded-lg
                                          text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400
                                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                          transition duration-300"
                                   placeholder="مثال: فیلم‌های اکشن مورد علاقه"
                                   maxlength="50"
                                   required
                                   autofocus>
                            @error('listNameInput')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- دکمه‌های عملیات --}}
                        <div class="flex gap-3 pt-2">
                            <button type="button"
                                    @click="showModal = false"
                                    class="w-1/2 px-4 py-2.5 text-sm bg-gray-100 dark:bg-gray-800
                                           hover:bg-gray-200 dark:hover:bg-gray-700
                                           text-gray-700 dark:text-gray-300 rounded-lg transition duration-300
                                           cursor-pointer select-none">
                                انصراف
                            </button>
                            <button type="submit"
                                    wire:loading.attr="disabled"
                                    :disabled="!$wire.listNameInput.trim()"
                                    class="w-1/2 px-4 py-2.5 text-sm bg-gradient-to-r from-indigo-600 to-indigo-700
                                           hover:from-indigo-700 hover:to-indigo-800 text-white rounded-lg
                                           transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed
                                           cursor-pointer select-none">
                                <span wire:loading.remove wire:target="saveList">
                                    ایجاد لیست
                                </span>
                                <span wire:loading wire:target="saveList">
                                    <svg class="animate-spin h-5 w-5 mx-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- فوتر مودال --}}
            <div class="px-6 py-3 text-center text-xs text-gray-500 dark:text-gray-400
                        border-t border-gray-200 dark:border-gray-700 sticky bottom-0
                        bg-white dark:bg-gray-900">
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"
                              clip-rule="evenodd"></path>
                    </svg>
                    <span class="select-none">
                        نام لیست باید بین ۳ تا ۵۰ کاراکتر باشد
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- نمایش کارت‌های لیست‌ها --}}
    <div class="w-full">
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">لیست‌های علاقه‌مندی</h2>
                <button @click="showModal = true"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg px-4 py-2 text-sm transition">
                    + لیست جدید
                </button>
            </div>

            {{-- گرید کارت‌ها --}}
            <div class="grid grid-cols-2 md:grid-cols-5 lg:grid-cols-6 gap-4">
                @foreach($lists as $list)
                    <a href="{{ route('panel.user-favorite-list-detail', ['listId' => $list->id]) }}"
                       wire:navigate
                       class="group py-3 px-2 rounded-xl flex flex-col items-center cursor-pointer w-full transition-all duration-300
                              bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700
                              border border-gray-200 dark:border-gray-700"
                       title="{{ $list->name }}">

                        <div class="flex flex-col items-center gap-1.5 w-full">
                            {{-- ۴ پوستر به صورت مربعی ۲×۲ --}}
                            <div class="grid grid-cols-2 gap-1">
                                @for($i = 0; $i < 4; $i++)
                                    @if(isset($list->items[$i]))
                                        @php
                                            $item = $list->items[$i];
                                            $imageUrl = 'https://via.placeholder.com/80x112/e5e7eb/1f2937?text=No+Image';
                                            $title = '';

                                            if ($item->item_type === 'movie' && $item->movie) {
                                                $imageUrl = $item->movie->primaryMedia->first()->url ?? $imageUrl;
                                                $title = $item->movie->title ?? '';
                                            } elseif ($item->item_type === 'series' && $item->series) {
                                                $imageUrl = $item->series->primaryMedia->first()->url ?? $imageUrl;
                                                $title = $item->series->title ?? '';
                                            }
                                        @endphp
                                        <img src="{{ $imageUrl }}"
                                             class="w-12 h-16 object-cover rounded-md transition-all duration-300 group-hover:brightness-110"
                                             title="{{ $title }}"
                                             alt="{{ $title }}"
                                             loading="lazy">
                                    @else
                                        <div class="w-12 h-16 transition-all duration-300 rounded-md
                                                    bg-gray-200 dark:bg-gray-700 group-hover:bg-gray-300 dark:group-hover:bg-gray-800"></div>
                                    @endif
                                @endfor
                            </div>

                            {{-- اطلاعات لیست --}}
                            <div class="grid flex-col items-center gap-1 w-full px-1">
                                <div class="text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-500 font-semibold text-sm text-center truncate w-full select-none">
                                    {{ $list->name }}
                                </div>
                                <div class="flex items-center justify-center w-full text-xs text-gray-500 dark:text-gray-400 select-none">
                                    <span>{{ $list->items_count }} آیتم</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach

                {{-- کارت ایجاد لیست جدید --}}
                <button @click="showModal = true"
                        class="py-3 px-2 rounded-xl flex flex-col items-center cursor-pointer w-full transition-all duration-300
                               bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700
                               border border-dashed border-gray-300 dark:border-gray-600
                               hover:border-indigo-400 dark:hover:border-indigo-500 group/create">

                    <div class="flex flex-col items-center gap-1.5 w-full">
                        {{-- آیکون ایجاد لیست جدید --}}
                        <div class="grid grid-cols-2 gap-1">
                            @for($i = 0; $i < 4; $i++)
                                <div class="w-12 h-16 rounded-md bg-gray-200 dark:bg-gray-700 flex items-center justify-center
                                           group-hover/create:bg-gray-300 dark:group-hover/create:bg-gray-800 transition-colors duration-300">
                                    @if($i === 0)
                                        <svg class="w-6 h-6 text-gray-500 dark:text-gray-400 group-hover/create:text-indigo-600 dark:group-hover/create:text-indigo-500 transition-colors"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    @endif
                                </div>
                            @endfor
                        </div>

                        {{-- اطلاعات لیست --}}
                        <div class="grid flex-col items-center gap-1 w-full px-1">
                            <div class="text-gray-900 dark:text-white font-semibold text-sm text-center truncate w-full select-none
                                       group-hover/create:text-indigo-600 dark:group-hover/create:text-indigo-500 transition-colors">
                                لیست جدید
                            </div>
                            <div class="flex items-center justify-center w-full text-xs text-gray-500 dark:text-gray-400 select-none">
                                <span>ساخت لیست</span>
                            </div>
                        </div>
                    </div>
                </button>
            </div>

            @if($lists->count() == 0)
                <div class="text-center py-10 bg-gray-100 dark:bg-gray-800/30 rounded-xl mt-4">
                    <div class="w-16 h-16 bg-gray-200 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <span class="text-2xl select-none">📋</span>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-2 select-none">لیست علاقه‌مندی‌ای ندارید</h4>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 select-none">
                        برای شروع یک لیست جدید ایجاد کنید
                    </p>
                    <button @click="showModal = true"
                            class="text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300 text-sm select-none cursor-pointer">
                        ساخت لیست جدید →
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
