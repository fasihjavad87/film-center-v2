<div
    x-data="{
        openPersonModal: false,
        showPersonDeleteModal: false,
    }"
    {{-- استفاده از eventهای منحصر به فرد --}}
    x-on:open-person-modal-{{ $componentId }}.window="openPersonModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-person-modal-{{ $componentId }}.window="openPersonModal = false; document.body.style.overflow = 'auto';"
    x-on:show-person-delete-modal-{{ $componentId }}.window="showPersonDeleteModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-person-delete-modal-{{ $componentId }}.window="showPersonDeleteModal = false; document.body.style.overflow = 'auto';"
    x-cloak
>

    {{--    <style>--}}
    {{--        /* CSS برای جلوگیری از فلش شدن هنگام استفاده از x-cloak */--}}
    {{--        [x-cloak] {--}}
    {{--            display: none !important;--}}
    {{--        }--}}

    {{--        /* CSS برای نوار اسکرول سفارشی در مودال */--}}
    {{--        .custom-scrollbar::-webkit-scrollbar {--}}
    {{--            width: 6px;--}}
    {{--        }--}}

    {{--        .custom-scrollbar::-webkit-scrollbar-track {--}}
    {{--            background: #f1f1f1;--}}
    {{--            border-radius: 10px;--}}
    {{--        }--}}

    {{--        .custom-scrollbar::-webkit-scrollbar-thumb {--}}
    {{--            background: #ccc;--}}
    {{--            border-radius: 10px;--}}
    {{--        }--}}

    {{--        .custom-scrollbar::-webkit-scrollbar-thumb:hover {--}}
    {{--            background: #555;--}}
    {{--        }--}}
    {{--    </style>--}}

    <div class="card mt-7 bg-gray-50! dark:bg-gray-900/50!">
        <div class="card-body">
            <div class="flex flex-col-reverse md:flex-row md:justify-between items-start mb-6">
                <div class="search w-full md:w-[60%] mt-4 md:mt-0">
                    <label class=" text-xl font-bold dark:text-white hidden">مدیریت اشخاص ({{ ucfirst($role) }})</label>
                    <p class="text-sm text-gray-500 mt-1">
                        تعداد اشخاص انتخاب شده: <span
                            class="font-bold text-indigo-600">{{ count($selectedPersonIds) }}</span>
                        @if($showIndexControls)
                            <span>| تعداد اصلی‌ها: </span>
                            <span class="font-bold text-green-600">{{ count($indexPersonIds) }}</span>
                        @endif
                    </p>
                </div>
                <div class="w-full md:w-max justify-end flex">
                    <button type="button" wire:click.prevent="openSelectionModal"
                            class="bg-indigo-600 text-white w-max px-3.5 py-2 rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md shadow-indigo-500/50 cursor-pointer">
                        انتخاب شخص
                    </button>
                </div>
            </div>

            {{-- ************** بخش نمایش کارت‌های انتخاب شده ************** --}}
            <div
                class="relative text-center p-8 bg-gray-50 dark:bg-gray-700 rounded-lg border-dashed border-2 border-gray-300 dark:border-gray-600">

                @if($selectedPersonItems->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400">
                        برای مدیریت اشخاص، روی دکمه **"انتخاب شخص"** کلیک کنید.
                    </p>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 font-medium">
                        اشخاص انتخاب شده (اشخاص اصلی با نشان <span class="text-green-500">● اصلی</span> مشخص شده‌اند):
                    </p>

                    {{-- نمایش اشخاص انتخاب شده به شکل کارت‌های کوچک --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4 p-2">
                        @foreach($selectedPersonItems as $person)
                            @php
                                $isIndex = $this->isIndex($person->id);
                            @endphp

                            <div wire:key="selected-preview-{{ $person->id }}"
                                 class="group relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2 border-transparent {{ $isIndex ? "border-indigo-500 ring-4 ring-indigo-500 shadow-2xl scale-[1.03]" : "border-gray-200 dark:border-gray-700 hover:shadow-xl" }}"
                                @class([
                                    'border-indigo-500 ring-4 ring-indigo-200 shadow-2xl scale-[1.03]' => $isIndex,
                                    'border-gray-200 dark:border-gray-700 hover:shadow-xl' => !$isIndex,
                                ])
                            >
                                <div class="cursor-pointer h-full flex flex-col justify-between">
                                    <div class="p-1">
                                        <!-- نمایش عکس شخص -->
                                        <div
                                            class="aspect-square relative overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                                            @if ($person->file_url)
                                                <img
                                                    src="{{ $person->file_url }}"
                                                    alt="{{ $person->name }}"
                                                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 hover:scale-105"
                                                >
                                            @else
                                                <div
                                                    class="text-gray-400 text-6xl flex items-center justify-center w-full h-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- اطلاعات شخص -->
                                    <div
                                        class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        <div class="font-medium">{{ $person->name }}</div>
                                        <div class="text-gray-500 text-xs mt-1">{{ $person->e_name }}</div>
                                    </div>
                                </div>

                                <!-- Overlay/Controls -->
                                <div class="absolute inset-0 flex flex-col justify-between p-2">
                                    <!-- Top Controls: Trash & Star -->
                                    <div class="flex justify-between w-full">
                                        <!-- آیکون سطل زباله (Remove) -->
                                        <button
                                            wire:click.prevent="openDeletePersonModal({{ $person->id }})"
                                            wire:loading.attr="disabled"
                                            class="p-0.5 rounded-sm bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow-md transition-all cursor-pointer">
                                            <svg class="w-22px h-22px fill-transparent">
                                                <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                            </svg>
                                        </button>

                                        @if($showIndexControls)
                                            <!-- آیکون ستاره (Toggle Index) -->
                                            <button wire:click.prevent="toggleIndex({{ $person->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="p-0.5 rounded-sm text-yellow-400 hover:text-yellow-500 bg-white flex items-center justify-center shadow-md transition-all cursor-pointer"
                                            >
                                                @if($isIndex)
                                                    <svg class="w-22px h-22px fill-transparent">
                                                        <use xlink:href="#icon-star-bold"></use>
                                                    </svg>
                                                @else
                                                    <svg class="w-22px h-22px fill-transparent">
                                                        <use xlink:href="#icon-star"></use>
                                                    </svg>
                                                @endif
                                            </button>
                                        @endif
                                    </div>

                                    <!-- نشانگر Index در پایین -->
                                    @if($isIndex)
                                        <div class="absolute top-[48%] right-[31%]">
                <span class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs px-2 py-1 rounded-full">
                    اصلی
                </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            {{-- ************** پایان بخش نمایش کارت‌های انتخاب شده ************** --}}
        </div>
    </div>

    {{-- مودال نمایش کتابخانه اشخاص --}}
    <div x-show="openPersonModal" x-cloak>
        <div x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed inset-0 flex items-start justify-end !bg-black/50 z-50 p-4 overflow-y-auto">

            <div @click.away="null"
                 class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col transform transition-all duration-300 mt-10 sm:mt-20">

                <h2 class="text-xl font-bold mb-4 dark:text-white">کتابخانه اشخاص ({{ ucfirst($role) }})</h2>

                <!-- اضافه کردن فیلد جستجو -->
                <div class="mb-4">
                    <div class="relative">
                        <input type="text"
                               wire:model="search"
                               wire:keydown.enter="applySearch"
                               placeholder="جستجو بر اساس نام یا نام انگلیسی (Enter)"
                               class="w-full rounded-md border border-gray-300 px-4 py-2 pr-20 focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                        <!-- آیکون جستجو -->
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>

                        <!-- دکمه پاک کردن جستجو (اگر متن وجود داشته باشد) -->
                        @if(!empty($search))
                            <button wire:click="clearSearch"
                                    class="absolute right-10 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        @endif

                        <!-- دکمه اعمال جستجو -->
                        <button wire:click="applySearch"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700 transition duration-150">
                            جستجو
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        برای جستجو، نام فارسی یا انگلیسی شخص را وارد کرده و Enter بزنید یا روی دکمه جستجو کلیک کنید.
                    </p>
                </div>

                <div class="flex-grow overflow-y-auto pr-2 custom-scrollbar max-h-[39vh]">
                    @php
                        $persons = $availablePersons;
                    @endphp

                    {{-- گرید برای نمایش اشخاص موجود --}}
                    <div
                        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 py-3.5 gap-4">
                        @forelse ($persons as $person)
                            @php
                                $is_selected_multiselect = $this->isSelected($person->id);
                            @endphp

                            <div wire:key="available-person-{{ $person->id }}"
                                 class="relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2 border-transparent"
                                @class([
                                    'border-blue-600 ring-4 ring-blue-200 shadow-2xl scale-[1.03]' => $is_selected_multiselect,
                                    'border-transparent hover:shadow-xl' => !$is_selected_multiselect,
                                ])
                            >
                                <!-- آیکون انتخاب (Toggle Selection) -->
                                <div
                                    wire:click.stop="toggleSelection({{ $person->id }})"
                                    class="absolute top-3 right-3 z-10 w-7 h-7 rounded-md flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md border-2
                                    {{ $is_selected_multiselect ? 'bg-blue-600 border-blue-600' : 'bg-white border-gray-300 hover:bg-gray-50' }}"
                                >
                                    {{-- آیکون تیک یا مثبت --}}
                                    @if ($is_selected_multiselect)
                                        <svg wire:loading.remove wire:target="toggleSelection({{ $person->id }})"
                                             class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                  d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @else
                                        <svg wire:loading.remove wire:target="toggleSelection({{ $person->id }})"
                                             class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 4v16m8-8H4"/>
                                        </svg>
                                    @endif

                                    {{-- اسپینر بارگذاری --}}
                                    <svg wire:loading wire:target="toggleSelection({{ $person->id }})"
                                         class="w-4 h-4 text-blue-300 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>

                                {{-- کلیک بر روی ناحیه اصلی --}}
                                <div class="cursor-pointer">
                                    <!-- نمایش عکس شخص -->
                                    <div class="aspect-square flex items-center justify-center p-1">
                                        @if ($person->file_url)
                                            <img
                                                src="{{ $person->file_url }}"
                                                alt="{{ $person->name }}"
                                                class="object-cover w-full h-full rounded-lg shadow-inner">
                                        @else
                                            <!-- آیکون پیش‌فرض برای اشخاص -->
                                            <div
                                                class="text-gray-400 text-6xl flex items-center justify-center w-full h-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                     stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- اطلاعات شخص -->
                                    <div
                                        class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        <div class="font-medium">{{ $person->name }}</div>
                                        <div class="text-gray-500 text-xs mt-1">{{ $person->e_name }}</div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div
                                class="col-span-full p-8 text-center text-gray-500 dark:text-gray-400 border-dashed border-2 rounded-lg border-gray-300 dark:border-gray-600">
                                @if(!empty($search))
                                    <p class="font-bold">هیچ شخصی با مشخصات جستجو شده یافت نشد.</p>
                                    <p>لطفاً عبارت جستجو را تغییر دهید.</p>
                                @else
                                    <p class="font-bold">هیچ شخصی یافت نشد.</p>
                                    <p>در حال حاضر شخصی برای نمایش وجود ندارد.</p>
                                @endif
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- فوتر مودال و دکمه تایید --}}
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        {{ count($selectedPersonIds) }} شخص انتخاب شده است.
                        @if(!empty($search))
                            <span class="text-blue-500">(جستجو: "{{ $search }}")</span>
                        @endif
                    </p>
                    <div class="flex gap-2">
                        <button wire:click="confirmSelection"
                                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                            انصراف
                        </button>
                        <button wire:click="confirmSelection"
                                type="button"
                                :disabled="{{ count($selectedPersonIds) === 0 ? 'true' : 'false' }}"
                                class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md shadow-indigo-500/50 cursor-pointer disabled:bg-indigo-400 disabled:cursor-not-allowed">
                            تأیید انتخاب ({{ count($selectedPersonIds) }})
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- مودال حذف --}}
    <div x-show="showPersonDeleteModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showPersonDeleteModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl
                    max-w-xs w-full sm:max-w-md
                    flex flex-col transform transition-all duration-300">

            <div wire:loading wire:target="openDeletePersonModal"
                 class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <div wire:loading.remove wire:target="openDeletePersonModal" class="w-full">
                <div class="flex flex-col">
                    <div class="flex items-center gap-x-1.5">
                        <!-- آیکون هشدار -->
                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>

                        <!-- عنوان (h3) -->
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف شخص از
                            لیست</h3>
                    </div>

                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می خواهید این شخص را از این لیست حذف کنید؟
                        </p>
                    </div>
                </div>

                <!-- فوتر و دکمه‌ها -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showPersonDeleteModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="confirmDeletePerson"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        حذف شخص
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
