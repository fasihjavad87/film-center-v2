<div x-data="{
    openPersonModal: false,
    showPersonDeleteModal: false,
    personLoading: true,

    tempSelectedIds: [],
    tempPrimaryIds: [],
    showIndexControls: {{ $showIndexControls ? 'true' : 'false' }},

    // availablePersons: @entangle('availablePersons'),
    availablePersons: [],

    init() {
        // ✅ وقتی مودال باز میشه
        this.$watch('openPersonModal', (value) => {
            if (value) {
                this.personLoading = true;
                this.tempSelectedIds = @this.get('selectedPersonIds').slice();
                this.tempPrimaryIds = @this.get('indexPersonIds').slice();
            }
        });

        // ✅ گوش دادن به رویداد persons-loaded
        this.$watch('availablePersons', (value) => {
            if (value && value.length > 0) {
                this.personLoading = false;
            }
        });
    },

    isTempSelected(id) {
        return this.tempSelectedIds.includes(id);
    },

    isTempPrimary(id) {
        return this.tempPrimaryIds.includes(id);
    },

    toggleTempSelection(id) {
        if (this.isTempSelected(id)) {
            this.tempSelectedIds = this.tempSelectedIds.filter(itemId => itemId !== id);
            this.tempPrimaryIds = this.tempPrimaryIds.filter(primaryId => primaryId !== id);
        } else {
            this.tempSelectedIds = [...this.tempSelectedIds, id];
        }
    },

    toggleTempPrimary(id) {
        if (!this.isTempSelected(id) || !this.showIndexControls) return;

        if (this.isTempPrimary(id)) {
            this.tempPrimaryIds = this.tempPrimaryIds.filter(primaryId => primaryId !== id);
        } else {
            this.tempPrimaryIds = [...this.tempPrimaryIds, id];
        }
    },

    confirmSelection() {
        @this.call('confirmSelection', this.tempSelectedIds, this.tempPrimaryIds);
    }
}"
    x-on:open-person-modal-{{ $componentId }}.window="
        openPersonModal = true;
        document.body.style.overflow = 'hidden';
        tempSelectedIds = $event.detail.selectedIds || [];
        tempPrimaryIds = $event.detail.primaryIds || [];
        showIndexControls = $event.detail.showIndexControls || false;
        personLoading = true;

        {{-- setTimeout(() => {
            if (personLoading) {
                personLoading = false;
            }
        }, 3000); --}}
    "
    x-on:persons-loaded-{{ $componentId }}.window="
    if ($event.detail.persons) {
        availablePersons = $event.detail.persons;
    }
        personLoading = false;
    "
    x-on:close-person-modal-{{ $componentId }}.window="
        openPersonModal = false;
        document.body.style.overflow = 'auto';
    "
    x-on:show-person-delete-modal-{{ $componentId }}.window="
        showPersonDeleteModal = true;
        document.body.style.overflow = 'hidden';
    "
    x-on:close-person-delete-modal-{{ $componentId }}.window="
        showPersonDeleteModal = false;
        document.body.style.overflow = 'auto';
    "
    x-cloak>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>

    <div class="card mt-7 bg-gray-50! dark:bg-gray-900/50!">
        <div class="card-body">
            <div class="flex flex-col-reverse md:flex-row md:justify-between items-start mb-6">
                <div class="search w-full md:w-[60%] mt-4 md:mt-0">
                    <label class="text-xl font-bold dark:text-white hidden">مدیریت اشخاص ({{ ucfirst($role) }})</label>
                    <p class="text-sm text-gray-500 mt-1">
                        تعداد اشخاص انتخاب شده: <span
                            class="font-bold text-indigo-600">{{ count($selectedPersonIds) }}</span>
                        @if ($showIndexControls)
                            | تعداد اصلی‌ها: <span class="font-bold text-green-600">{{ count($indexPersonIds) }}</span>
                        @endif
                    </p>
                </div>
                <div class="w-full md:w-max justify-end flex">
                    <button type="button" wire:click.prevent="openSelectionModal"
                        class="bg-indigo-600 text-white w-max px-3.5 py-2 rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md shadow-indigo-500/50 cursor-pointer">
                        انتخاب شخص ({{ ucfirst($role) }})
                    </button>
                </div>
            </div>

            {{-- بخش نمایش کارت‌های انتخاب شده --}}
            <div
                class="relative text-center p-5 bg-gray-50 dark:bg-gray-700 rounded-lg border-dashed border-2 border-gray-300 dark:border-gray-600">

                {{-- اسپینر موقع تغییر آیتم اصلی --}}
                <div wire:loading.flex wire:target="togglePrimary"
                    class="absolute inset-0 z-40 bg-white/20 dark:bg-gray-900/70 backdrop-blur-[2px] flex flex-col items-center justify-center rounded-lg">
                    <svg class="animate-spin h-10 w-10 text-indigo-600" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                    </svg>
                    <span class="text-sm mt-3 font-medium text-indigo-700 dark:text-indigo-300">
                        در حال تغییر اشخاص اصلی...
                    </span>
                </div>

                @if ($selectedPersonItems->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400">
                        برای مدیریت اشخاص
                        {{ $role == 'actor' ? 'بازیگران' : ($role == 'director' ? 'کارگردانان' : ($role == 'author' ? 'نویسنده‌ها' : 'دوبلورها')) }}،
                        روی دکمه **"انتخاب شخص"** کلیک کنید.
                    </p>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 font-medium">
                        اشخاص انتخاب شده
                        @if ($showIndexControls)
                            (اشخاص اصلی با حاشیه **نیلی** مشخص شده‌اند)
                        @endif
                    </p>

                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4 p-2">
                        @foreach ($selectedPersonItems as $person)
                            @php
                                $isPrimary = in_array($person->id, $indexPersonIds);
                            @endphp
                            <div wire:key="selected-preview-{{ $person->id }}-{{ $role }}"
                                x-data="{ isPrimary: {{ $isPrimary ? 'true' : 'false' }}, showIndexControls: {{ $showIndexControls ? 'true' : 'false' }} }"
                                class="group relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2"
                                :class="{
                                    'border-yellow-500 ring-4 ring-orange-100 shadow-2xl scale-[1.03]': isPrimary &&
                                        showIndexControls,
                                    'border-gray-200 dark:border-gray-700 hover:shadow-xl': !(isPrimary &&
                                        showIndexControls)
                                }">
                                <div class="cursor-pointer h-full flex flex-col justify-between">
                                    <div class="p-1">
                                        <div
                                            class="aspect-square relative overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                                            @if ($person->file_url)
                                                <img src="{{ $person->file_url }}" alt="{{ $person->name }}"
                                                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                                            @else
                                                <div
                                                    class="text-gray-400 text-6xl flex items-center justify-center w-full h-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="w-12 h-12">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div
                                        class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        <div class="font-medium truncate">{{ $person->name }}</div>
                                        <div class="text-gray-500 text-xs truncate mt-1">{{ $person->e_name }}</div>
                                    </div>
                                </div>

                                {{-- Overlay Controls --}}
                                <div class="absolute inset-0 flex flex-col justify-between p-2">
                                    <div class="flex justify-between w-full">
                                        {{-- دکمه حذف --}}
                                        <button wire:click.prevent="openDeletePersonModal({{ $person->id }})"
                                            wire:loading.attr="disabled"
                                            class="p-0.5 rounded-sm bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow-md transition-all cursor-pointer">
                                            <svg class="w-22px h-22px fill-transparent">
                                                <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                            </svg>
                                        </button>

                                        {{-- دکمه ستاره (فقط برای بازیگران) --}}
                                        @if ($showIndexControls)
                                            <button wire:click.prevent="togglePrimary({{ $person->id }})"
                                                wire:loading.attr="disabled"
                                                class="p-0.5 rounded-sm text-yellow-400 hover:text-yellow-500 bg-white flex items-center justify-center shadow-md transition-all cursor-pointer">
                                                @if ($isPrimary)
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

                                    @if ($isPrimary && $showIndexControls)
                                        <div class="absolute top-[45%] right-[35%]">
                                            <span
                                                class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full shadow-lg">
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
        </div>
    </div>

    {{-- مودال انتخاب اشخاص --}}
    <div x-cloak>
        <div x-show="openPersonModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <div @click="openPersonModal = false; document.body.style.overflow = 'auto';"
                class="absolute inset-0 bg-black/50"></div>

            <div x-show="openPersonModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900
                    rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden border border-gray-200 dark:border-gray-700">

                {{-- هدر (ثابت) --}}
                <div class="p-3.5 border-b border-gray-200 dark:border-gray-700 bg-inherit">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">کتابخانه اشخاص
                                    ({{ $role == 'actor' ? 'بازیگران' : ($role == 'director' ? 'کارگردانان' : ($role == 'author' ? 'نویسنده‌ها' : 'دوبلورها')) }})
                                </h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    @if ($showIndexControls)
                                        انتخاب چندگانه با قابلیت تعیین اشخاص اصلی
                                    @else
                                        انتخاب چندگانه اشخاص
                                    @endif
                                </p>
                            </div>
                        </div>
                        <button @click="openPersonModal = false; document.body.style.overflow = 'auto';"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300
                               hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- بخش ثابت بالای محتوا (جستجو و تعداد آیتم‌ها) --}}
                <div class="px-6 pt-4 pb-2 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    {{-- فیلد جستجو --}}
                    <div class="mb-3">
                        <div class="relative">
                            <input type="text" wire:model.live.debounce.500ms="search"
                                wire:keydown.enter="applySearch"
                                placeholder="جستجو بر اساس نام یا نام انگلیسی (Enter)"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- تعداد آیتم‌ها --}}
                    <div
                        class="p-2.5 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-100 dark:border-indigo-800">
                        <div class="flex items-center gap-3">
                            <div class="p-1.5 bg-indigo-100 dark:bg-indigo-800 rounded-full">
                                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-indigo-700 dark:text-indigo-300">
                                    <span class="font-bold" x-text="tempSelectedIds.length"></span> شخص انتخاب شده
                                    <template x-if="showIndexControls">
                                        <span> | <span class="font-bold" x-text="tempPrimaryIds.length"></span> شخص
                                            اصلی</span>
                                    </template>
                                    @if (!empty($search))
                                        <span class="text-indigo-500">(جستجو: "{{ $search }}")</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- بخش اسکرول‌دار (گرید اشخاص) --}}
                <div class="p-4 max-h-[40vh] md:max-h-[45vh] overflow-y-auto custom-scrollbar">
                    {{-- گرید اشخاص --}}
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                        {{-- لودینگ --}}
                        <div x-show="personLoading"
                            class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 col-span-full">
                            <template x-for="i in 6" :key="i">
                                <div
                                    class="relative bg-white dark:bg-gray-900 rounded-xl shadow-lg overflow-hidden border-2 border-transparent">
                                    <div class="animate-pulse">
                                        <div
                                            class="aspect-square bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-300 dark:text-gray-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                            </svg>
                                        </div>
                                        <div class="p-3">
                                            <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-3/4 mx-auto"></div>
                                        </div>
                                        <div
                                            class="absolute top-3 right-3 w-8 h-8 rounded-lg bg-gray-200 dark:bg-gray-700">
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- اشخاص --}}
                        <div x-show="!personLoading"
                            class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 col-span-full">
                            @forelse ($availablePersons as $person)
                                <div wire:key="available-person-{{ $person->id }}-{{ $role }}"
                                    x-data="{
                                        isSelected: false,
                                        isPrimary: false
                                    }" x-init="isSelected = tempSelectedIds.includes({{ $person->id }});
                                    isPrimary = tempPrimaryIds.includes({{ $person->id }});"
                                    x-effect="
                                        isSelected = tempSelectedIds.includes({{ $person->id }});
                                        isPrimary = tempPrimaryIds.includes({{ $person->id }});
                                    "
                                    class="relative bg-white dark:bg-gray-900 rounded-xl shadow-lg cursor-pointer transition-all duration-300 border-2 overflow-hidden"
                                    :class="{
                                        'border-yellow-500 ring-4 ring-orange-100 shadow-2xl scale-[1.02]': isSelected &&
                                            isPrimary && showIndexControls,
                                        'border-indigo-500 ring-4 ring-indigo-200 shadow-2xl scale-[1.02]': isSelected &&
                                            !isPrimary,
                                        'border-transparent hover:shadow-xl': !isSelected
                                    }">

                                    {{-- آیکون انتخاب --}}
                                    <div @click="toggleTempSelection({{ $person->id }})"
                                        class="absolute top-3 right-3 z-10 w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md"
                                        :class="isSelected ? 'bg-indigo-600' :
                                            'bg-white border-2 border-gray-300 hover:bg-gray-50'">
                                        <template x-if="isSelected">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </template>
                                        <template x-if="!isSelected">
                                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </template>
                                    </div>

                                    {{-- آیکون ستاره (فقط وقتی showIndexControls فعال باشه و آیتم انتخاب شده باشه) --}}
                                    <template x-if="showIndexControls && isSelected">
                                        <div @click.stop="toggleTempPrimary({{ $person->id }})"
                                            class="absolute top-3 left-3 z-10 w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md"
                                            :class="isPrimary ? 'bg-yellow-400 hover:bg-yellow-500' :
                                                'bg-white border-2 border-gray-300 hover:bg-gray-50'">
                                            <svg class="w-5 h-5" :class="isPrimary ? 'text-white' : 'text-gray-500'"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        </div>
                                    </template>

                                    <div class="cursor-pointer">
                                        <div
                                            class="aspect-square flex items-center justify-center p-2 bg-gray-50 dark:bg-gray-800">
                                            @if ($person->file_url)
                                                <img src="{{ $person->file_url }}" alt="{{ $person->name }}"
                                                    class="object-cover w-full h-full rounded-lg">
                                            @else
                                                <div
                                                    class="text-gray-400 text-6xl flex items-center justify-center w-full h-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="w-12 h-12">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div
                                            class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                                            <div class="font-medium truncate">{{ $person->name }}</div>
                                            <div class="text-gray-500 text-xs truncate mt-1">{{ $person->e_name }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full p-5 text-center">
                                    <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-full inline-flex mb-4">
                                        <svg class="w-12 h-12 text-yellow-600 dark:text-yellow-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                                        @if (!empty($search))
                                            نتیجه‌ای یافت نشد
                                        @else
                                            هیچ شخصی یافت نشد
                                        @endif
                                    </h4>
                                    <p class="text-gray-600 dark:text-gray-400">
                                        @if (!empty($search))
                                            موردی با مشخصات "{{ $search }}" یافت نشد.
                                        @else
                                            در حال حاضر شخصی برای نمایش وجود ندارد.
                                        @endif
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- فوتر (ثابت) --}}
                <div
                    class="p-2.5 pt-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex gap-3">
                    <button @click="openPersonModal = false; document.body.style.overflow = 'auto';"
                        class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600
                           rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition duration-200 cursor-pointer">
                        انصراف
                    </button>
                    <button @click="confirmSelection" :disabled="tempSelectedIds.length === 0"
                        class="flex-1 py-3 px-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white
                           rounded-lg hover:shadow-lg transition-all duration-200 text-center cursor-pointer
                           disabled:opacity-50 disabled:cursor-not-allowed">
                        تأیید انتخاب <span x-text="`(${tempSelectedIds.length})`"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- مودال حذف شخص --}}
    <div x-data="{
        showPersonDeleteModal: false,
        deleteLoading: false,
        personIdToDelete: null
    }"
        x-on:show-person-delete-modal-{{ $componentId }}.window="
            showPersonDeleteModal = true;
            personIdToDelete = $event.detail.personId;
            document.body.style.overflow = 'hidden';
        "
        x-on:close-person-delete-modal-{{ $componentId }}.window="
            showPersonDeleteModal = false;
            deleteLoading = false;
            document.body.style.overflow = 'auto';
        "
        x-cloak>

        <div x-show="showPersonDeleteModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <div @click="showPersonDeleteModal = false; document.body.style.overflow = 'auto';"
                class="absolute inset-0 bg-black/50"></div>

            <div x-show="showPersonDeleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900
                        rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200 dark:border-gray-700">

                {{-- هدر --}}
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-red-100 dark:bg-red-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">تأیید حذف شخص</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    حذف شخص از لیست
                                    {{ $role == 'actor' ? 'بازیگران' : ($role == 'director' ? 'کارگردانان' : ($role == 'author' ? 'نویسنده‌ها' : 'دوبلورها')) }}
                                </p>
                            </div>
                        </div>
                        <button @click="showPersonDeleteModal = false; document.body.style.overflow = 'auto';"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300
                                   hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- محتوا --}}
                <div class="p-6">
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                        آیا می‌خواهید این شخص را از لیست انتخاب‌شده‌ها حذف کنید؟
                    </p>

                    <div
                        class="mt-6 p-4 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-100 dark:border-red-800">
                        <div class="flex items-start gap-3">
                            <div class="p-1.5 bg-red-100 dark:bg-red-800 rounded-full">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-red-700 dark:text-red-300 font-medium">
                                    نکات مهم:
                                </p>
                                <p class="text-xs text-red-600 dark:text-red-400 mt-1">
                                    • این شخص فقط از لیست
                                    {{ $role == 'actor' ? 'بازیگران' : ($role == 'director' ? 'کارگردانان' : ($role == 'author' ? 'نویسنده‌ها' : 'دوبلورها')) }}
                                    فعلی حذف می‌شود
                                    <br>• اطلاعات شخص در کتابخانه باقی می‌ماند
                                    <br>• در صورت نیاز می‌توانید دوباره آن را انتخاب کنید
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- دکمه‌های عمل --}}
                <div class="p-6 pt-4 flex gap-3">
                    <button @click="showPersonDeleteModal = false; document.body.style.overflow = 'auto';"
                        class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600
                               rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition duration-200 cursor-pointer">
                        لغو
                    </button>
                    <button
                        @click="
                            deleteLoading = true;
                            $wire.confirmDeletePerson().then(() => {
                                deleteLoading = false;
                                showPersonDeleteModal = false;
                                document.body.style.overflow = 'auto';
                            }).catch(() => {
                                deleteLoading = false;
                            });
                        "
                        :disabled="deleteLoading" :class="deleteLoading ? 'opacity-70 cursor-not-allowed' : ''"
                        class="flex-1 py-3 px-4 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white
                               rounded-lg hover:shadow-lg transition duration-200 flex items-center justify-center gap-2 cursor-pointer">
                        <template x-if="deleteLoading">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </template>
                        <span x-text="deleteLoading ? 'در حال حذف...' : 'حذف شخص'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
