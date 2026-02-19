<div x-data="{
    openMediaModal: false,
    showMediaDeleteModal: false,
    mediaLoading: true,

    tempSelectedIds: [],
    tempPrimaryId: null,

    availableMedia: @entangle('availableMedia'),

    init() {
        this.$watch('openMediaModal', (value) => {
            if (value) {
                this.mediaLoading = true;
                this.tempSelectedIds = @this.get('selectedMediaIds').slice();
                this.tempPrimaryId = @this.get('primaryMediaId');

                // اگر تا 2 ثانیه رویداد media-loaded نیومد، خودکار لودینگ رو بردار
                setTimeout(() => {
                    this.mediaLoading = false;
                }, 2000);
            }
        });
    },

    isTempSelected(id) {
        return this.tempSelectedIds.includes(id);
    },

    toggleTempSelection(id) {
        if (this.isTempSelected(id)) {
            this.tempSelectedIds = this.tempSelectedIds.filter(itemId => itemId !== id);
            if (this.tempPrimaryId === id) {
                this.tempPrimaryId = this.tempSelectedIds[0] || null;
            }
        } else {
            this.tempSelectedIds = [...this.tempSelectedIds, id];
            if (!this.tempPrimaryId) {
                this.tempPrimaryId = id;
            }
        }
    },

    setTempPrimary(id) {
        if (this.isTempSelected(id)) {
            this.tempPrimaryId = id;
            this.tempSelectedIds = [
                id,
                ...this.tempSelectedIds.filter(itemId => itemId !== id)
            ];
        }
    },

    confirmSelection() {
        @this.call('confirmSelection', this.tempSelectedIds, this.tempPrimaryId);
    }
}"
    x-on:open-media-modal.window="
        openMediaModal = true; 
        document.body.style.overflow = 'hidden';
        tempSelectedIds = $event.detail.selectedIds || [];
        tempPrimaryId = $event.detail.primaryId || null;
    "
    x-on:media-loaded.window="mediaLoading = false"
    x-on:close-media-modal.window="
        openMediaModal = false; 
        document.body.style.overflow = 'auto';
    "
    x-on:show-media-delete-modal.window="
        showMediaDeleteModal = true; 
        document.body.style.overflow = 'hidden';
    "
    x-on:close-media-delete-modal.window="
        showMediaDeleteModal = false; 
        document.body.style.overflow = 'auto';
    "
    x-on:media-loaded.window="mediaLoading = false" x-on:search-applied.window="mediaLoading = false" x-cloak>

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
                    <label class=" text-xl font-bold dark:text-white hidden">مدیریت رسانه (انتخاب چندتایی)</label>
                    <p class="text-sm text-gray-500 mt-1">
                        {{-- نمایش تعداد آیتم‌های انتخاب شده در والد --}}
                        تعداد رسانه‌های انتخاب شده: <span
                            class="font-bold text-indigo-600">{{ count($selectedMediaIds) }}</span>
                    </p>
                </div>
                <div class="w-full md:w-max justify-end flex">
                    <button type="button" wire:click.prevent="openSelectionModal"
                        class="bg-indigo-600 text-white w-max px-3.5 py-2 rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md shadow-indigo-500/50 cursor-pointer">
                        انتخاب رسانه
                    </button>
                </div>
            </div>

            {{-- ************** بخش نمایش کارت‌های انتخاب شده (پیش‌نمایش جدید) ************** --}}
            <div
                class="relative text-center p-8 bg-gray-50 dark:bg-gray-700 rounded-lg border-dashed border-2 border-gray-300 dark:border-gray-600">

                {{-- اسپینر موقع تغییر آیتم اصلی --}}
                <div wire:loading.flex wire:target="setPrimary"
                    class="absolute inset-0 z-40 bg-white/20 dark:bg-gray-900/70 backdrop-blur-[2px] flex flex-col items-center justify-center rounded-lg">
                    <svg class="animate-spin h-10 w-10 text-indigo-600" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2
                     5.291A7.962 7.962 0 014 12H0c0 3.042
                     1.135 5.824 3 7.938l3-2.647z" />
                    </svg>
                    <span class="text-sm mt-3 font-medium text-indigo-700 dark:text-indigo-300">
                        در حال تغییر آیتم اصلی...
                    </span>
                </div>

                @if ($selectedMediaItems->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400">
                        برای مدیریت رسانه‌ها، روی دکمه **"انتخاب رسانه"** کلیک کنید.
                    </p>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 font-medium">
                        رسانه‌های انتخاب شده (آیتم اصلی با حاشیه **نیلی** مشخص شده است):
                    </p>
                    {{-- نمایش آیتم‌های انتخاب شده به شکل کارت‌های کوچک --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4 p-2">
                        @foreach ($selectedMediaItems as $media)
                            @php
                                $isPrimary = $media->id === $primaryMediaId;
                                //                                use Illuminate\Support\Str;
                            @endphp
                            {{-- ساختار جدید کارت (شبیه به کارت‌های موجود در مودال) --}}
                            <div wire:key="selected-preview-{{ $media->id }}"
                                class="group relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2 border-transparent {{ $media->id === $primaryMediaId ? 'border-indigo-500 ring-4 ring-indigo-500 shadow-2xl scale-[1.03]' : 'border-gray-200 dark:border-gray-700 hover:shadow-xl' }}"
                                @class([
                                    // استایل آیتم اصلی (Primary) - استفاده از ring قوی‌تر
                                    'border-indigo-500 ring-4 ring-indigo-200 shadow-2xl scale-[1.03]' => $isPrimary,
                                    // استایل آیتم عادی - استفاده از shadow-lg و hover
                                    'border-gray-200 dark:border-gray-700 hover:shadow-xl' => !$isPrimary,
                                ])>
                                <div class="cursor-pointer h-full flex flex-col justify-between">
                                    <div class="p-1">
                                        <!-- نمایش بندانگشتی -->
                                        <div
                                            class="aspect-square relative overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                                            @if (Str::startsWith($media->mime_type ?? '', 'image'))
                                                <img src="{{ $media->url ?? 'https://placehold.co/150x150/4F46E5/FFFFFF?text=Image' }}"
                                                    alt="{{ $media->file_name ?? 'Media Item' }}"
                                                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                                            @else
                                                <div
                                                    class="text-gray-400 text-6xl flex items-center justify-center w-full h-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="w-12 h-12">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- نام فایل (Footer) -->
                                    <div
                                        class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        {{ $media->title ?? ($media->file_name ?? 'بدون نام') }}
                                    </div>
                                </div>


                                <!-- Overlay/Controls (حفظ قابلیت Trash و Primary با نمایش روی Hover) -->
                                <div class="absolute inset-0 flex flex-col justify-between p-2">
                                    <!-- Top Controls: Trash & Star -->
                                    <div class="flex justify-between w-full">
                                        <!-- آیکون سطل زباله (Remove) -->
                                        <button wire:click.prevent="openDeleteMediaModal({{ $media->id }})"
                                            x-on:click="$dispatch('show-season-delete-modal')"
                                            wire:loading.attr="disabled"
                                            class="p-0.5 rounded-sm bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow-md transition-all cursor-pointer">
                                            <svg class="w-22px h-22px fill-transparent">
                                                <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                            </svg>
                                        </button>

                                        <!-- آیکون ستاره (Set Primary) -->
                                        <button wire:click.prevent="setPrimary({{ $media->id }})"
                                            wire:loading.attr="disabled"
                                            class="p-0.5 rounded-sm text-yellow-400 hover:text-yellow-500 bg-white flex items-center justify-center shadow-md transition-all cursor-pointer">
                                            @if ($media->id === $primaryMediaId)
                                                <svg class="w-22px h-22px fill-transparent ">
                                                    <use xlink:href="#icon-star-bold"></use>
                                                </svg>
                                            @else
                                                <svg class="w-22px h-22px fill-transparent">
                                                    <use xlink:href="#icon-star"></use>
                                                </svg>
                                            @endif
                                            {{--                                            <svg class="w-4 h-4" fill="{{ $isPrimary ? 'currentColor' : 'none' }}" --}}
                                            {{--                                                 stroke="{{ $isPrimary ? 'none' : 'currentColor' }}" viewBox="0 0 24 24" --}}
                                            {{--                                                 xmlns="http://www.w3.org/2000/svg"> --}}
                                            {{--                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" --}}
                                            {{--                                                      d="M11.049 2.927c.3-.921 1.62-.921 1.902 0l1.547 4.747h4.981c.969 0 1.371 1.24.588 1.831l-4.041 2.943 1.547 4.747c.3.921-.755 1.688-1.547 1.118l-4.041-2.943-4.041 2.943c-.792.57-1.848-.197-1.547-1.118l1.547-4.747-4.041-2.943c-.783-.591-.381-1.831.588-1.831h4.981l1.547-4.747z"></path> --}}
                                            {{--                                            </svg> --}}
                                        </button>
                                    </div>
                                    {{-- در این حالت نیازی به تکرار نام فایل در Overlay نیست چون در پایین کارت نمایش داده می‌شود --}}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            {{-- ************** پایان بخش نمایش کارت‌های انتخاب شده ************** --}}
        </div>

    </div>

    {{-- مودال نمایش کتابخانه رسانه --}}

    {{-- مودال نمایش کتابخانه رسانه --}}
    {{-- <div x-show="openMediaModal" x-cloak>
        <div x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 flex items-start justify-end bg-black/50 z-50 p-4 overflow-y-auto">

            <div x-show="openMediaModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-4xl mt-10 sm:mt-20 transform transition-all duration-300">

                
                <button @click="$dispatch('close-media-modal')"
                        class="absolute top-4 left-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition duration-150 z-10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <h2 class="text-xl font-bold mb-4 dark:text-white">کتابخانه رسانه‌ها</h2>

                <!-- اضافه کردن فیلد جستجو -->
                <div class="mb-4">
                    <div class="relative">
                        <input type="text"
                               wire:model="search"
                               wire:keydown.enter="applySearch"
                               placeholder="جستجو بر اساس نام فایل، عنوان یا متن جایگزین (Enter)"
                               class="w-full rounded-md border border-gray-300 px-4 py-2 pr-20 focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                        <!-- آیکون جستجو -->
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>

                        <!-- دکمه پاک کردن جستجو (اگر متن وجود داشته باشد) -->
                        @if (!empty($search))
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
                        برای جستجو، نام فایل، عنوان یا متن جایگزین رسانه را وارد کرده و Enter بزنید یا روی دکمه جستجو کلیک کنید.
                    </p>
                </div>

                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    با کلیک روی آیکون در گوشه بالا، رسانه را **انتخاب** یا **لغو انتخاب** کنید.
                </p>

                <div class="flex-grow overflow-y-auto pr-2 custom-scrollbar max-h-[35vh]">
                    @php
                        $files = $availableMedia;
                    @endphp

                  
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 py-3.5 gap-4">
                        @forelse ($files as $file)
                            @php
                                $is_selected_multiselect = $this->isSelected($file->id);
                            @endphp

                            <div wire:key="available-media-{{ $file->id }}"
                                 class="relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2 border-transparent"
                                @class([
                                    'border-blue-600 ring-4 ring-blue-200 shadow-2xl scale-[1.03]' => $is_selected_multiselect,
                                    'border-transparent hover:shadow-xl' => !$is_selected_multiselect,
                                ])
                            >
                                <!-- آیکون انتخاب (Toggle Selection) -->
                                <div
                                    wire:click.stop="toggleSelection({{ $file->id }})"
                                    class="absolute top-3 right-3 z-10 w-7 h-7 rounded-md flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md border-2
                                    {{ $is_selected_multiselect ? 'bg-blue-600 border-blue-600' : 'bg-white border-gray-300 hover:bg-gray-50' }}"
                                >
                                    
                                    @if ($is_selected_multiselect)
                                        <svg wire:loading.remove wire:target="toggleSelection({{ $file->id }})"
                                             class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                  d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @else
                                        <svg wire:loading.remove wire:target="toggleSelection({{ $file->id }})"
                                             class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 4v16m8-8H4"/>
                                        </svg>
                                    @endif

                                    
                                    <svg wire:loading wire:target="toggleSelection({{ $file->id }})"
                                         class="w-4 h-4 text-blue-300 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>

                                <div class="cursor-pointer">
                                    <!-- نمایش بندانگشتی -->
                                    <div class="aspect-square flex items-center justify-center p-1">
                                        @if (Str::startsWith($file->mime_type, 'image'))
                                            <img
                                                src="{{ $file->url ?? 'https://placehold.co/150x150/4F46E5/FFFFFF?text=Media' }}"
                                                alt="{{ $file->alt_text ?? $file->file_name ?? 'Media Item' }}"
                                                class="object-cover w-full h-full rounded-lg shadow-inner">
                                        @else
                                            <!-- آیکون برای فایل‌های غیر تصویری -->
                                            <div
                                                class="text-gray-400 text-6xl flex items-center justify-center w-full h-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                     stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <!-- نام فایل -->
                                    <div
                                        class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        {{ $file->title ?? $file->file_name ?? 'بدون نام' }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div
                                class="col-span-full p-8 text-center text-gray-500 dark:text-gray-400 border-dashed border-2 rounded-lg border-gray-300 dark:border-gray-600">
                                @if (!empty($search))
                                    <p class="font-bold">هیچ رسانه‌ای با مشخصات جستجو شده یافت نشد.</p>
                                    <p>لطفاً عبارت جستجو را تغییر دهید.</p>
                                @else
                                    <p class="font-bold">هیچ رسانه‌ای یافت نشد.</p>
                                    <p>در حال حاضر رسانه‌ای برای نمایش وجود ندارد.</p>
                                @endif
                            </div>
                        @endforelse
                    </div>
                </div>

             
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        {{ count($selectedMediaIds) }} آیتم انتخاب شده است.
                        @if (!empty($search))
                            <span class="text-blue-500">(جستجو: "{{ $search }}")</span>
                        @endif
                    </p>
                    <div class="flex gap-2">
                        <button x-on:click="$dispatch('close-media-modal')"
                                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                            انصراف
                        </button>
                        <button wire:click="confirmSelection"
                                type="button"
                                :disabled="{{ count($selectedMediaIds) === 0 ? 'true' : 'false' }}"
                                class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md shadow-indigo-500/50 cursor-pointer disabled:bg-indigo-400 disabled:cursor-not-allowed">
                            تأیید انتخاب ({{ count($selectedMediaIds) }})
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- مودال نمایش کتابخانه رسانه --}}
    <div x-cloak>
        <div x-show="openMediaModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <div @click="openMediaModal = false; document.body.style.overflow = 'auto';"
                class="absolute inset-0 bg-black/50"></div>

            <div x-show="openMediaModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 
                        rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden border border-gray-200 dark:border-gray-700">

                <!-- هدر -->
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">کتابخانه رسانه‌ها</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    انتخاب و مدیریت رسانه‌ها
                                </p>
                            </div>
                        </div>
                        <button @click="openMediaModal = false; document.body.style.overflow = 'auto';"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 
                                   hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- محتوا -->
                <div class="p-6 max-h-[70vh] overflow-y-auto custom-scrollbar">
                    <!-- فیلد جستجو -->
                    <div class="mb-6">
                        <div class="relative">
                            <input type="text" wire:model.live.debounce.500ms="search"
                                wire:keydown.enter="applySearch"
                                placeholder="جستجو بر اساس نام فایل، عنوان یا متن جایگزین (Enter)"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 pr-12 focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>

                            {{-- @if (!empty($search))
                                <button wire:click="clearSearch"
                                    class="absolute right-12 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif --}}

                            <button wire:click="applySearch"
                                class="absolute left-3 top-1/2 transform -translate-y-1/2 bg-indigo-600 text-white px-4 py-1.5 rounded-lg text-sm hover:bg-indigo-700 transition duration-150">
                                جستجو
                            </button>
                        </div>
                    </div>

                    <!-- تعداد آیتم‌ها -->
                    <div
                        class="mb-4 p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-100 dark:border-indigo-800">
                        <div class="flex items-center gap-3">
                            <div class="p-1.5 bg-indigo-100 dark:bg-indigo-800 rounded-full">
                                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-indigo-700 dark:text-indigo-300">
                                    <span class="font-bold" x-text="tempSelectedIds.length"></span> آیتم انتخاب شده
                                    است
                                    @if (!empty($search))
                                        <span class="text-indigo-500">(جستجو: "{{ $search }}")</span>
                                    @endif

                                    {{-- <span class="text-xs text-gray-500 block mt-1">
                                        تعداد کل رسانه‌ها: {{ $availableMedia->count() }}
                                    </span> --}}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- گرید رسانه‌ها -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">

                        <div x-show="mediaLoading"
                            class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 col-span-full">

                            <template x-for="i in 3" :key="i">
                                <div
                                    class="relative bg-white dark:bg-gray-900 rounded-xl shadow-lg overflow-hidden border-2 border-transparent">
                                    <div class="animate-pulse">
                                        <div
                                            class="aspect-square bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-300 dark:text-gray-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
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

                        <div x-show="!mediaLoading"
                            class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 col-span-full">

                            @if ($availableMedia->count() > 0)
                                @foreach ($availableMedia as $file)
                                    <div wire:key="available-media-{{ $file->id }}" x-data="{ isSelected: false }"
                                        x-init="isSelected = tempSelectedIds.includes({{ $file->id }})"
                                        x-effect="isSelected = tempSelectedIds.includes({{ $file->id }})"
                                        class="relative bg-white dark:bg-gray-900 rounded-xl shadow-lg cursor-pointer transition-all duration-300 border-2 overflow-hidden"
                                        :class="isSelected ?
                                            'border-indigo-500 ring-4 ring-indigo-200 shadow-2xl scale-[1.02]' :
                                            'border-transparent hover:shadow-xl'">

                                        <!-- آیکون انتخاب -->
                                        <div @click="toggleTempSelection({{ $file->id }})"
                                            class="absolute top-3 right-3 z-10 w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md"
                                            :class="isSelected ? 'bg-indigo-600' :
                                                'bg-white border-2 border-gray-300 hover:bg-gray-50'">

                                            <template x-if="isSelected">
                                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </template>
                                            <template x-if="!isSelected">
                                                <svg class="w-5 h-5 text-gray-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </template>
                                        </div>

                                        <!-- نشانگر آیتم اصلی -->
                                        {{-- <template x-if="tempPrimaryId === {{ $file->id }}">
                                            <div class="absolute top-3 left-3 z-10">
                                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            </div>
                                        </template> --}}

                                        {{-- <div class="cursor-pointer" @click="setTempPrimary({{ $file->id }})"> --}}
                                        <div class="cursor-pointer">
                                            <div
                                                class="aspect-square flex items-center justify-center p-2 bg-gray-50 dark:bg-gray-800">
                                                @if (Str::startsWith($file->mime_type, 'image'))
                                                    <img src="{{ $file->url ?? 'https://placehold.co/150x150/4F46E5/FFFFFF?text=Media' }}"
                                                        alt="{{ $file->alt_text ?? ($file->file_name ?? 'Media Item') }}"
                                                        class="object-cover w-full h-full rounded-lg">
                                                @else
                                                    <div
                                                        class="text-gray-400 text-6xl flex items-center justify-center w-full h-full">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-12 h-12">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div
                                                class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                                                {{ $file->title ?? ($file->file_name ?? 'بدون نام') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-span-full p-8 text-center">
                                    <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-full inline-flex mb-4">
                                        <svg class="w-12 h-12 text-yellow-600 dark:text-yellow-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                                        @if (!empty($search))
                                            نتیجه‌ای یافت نشد
                                        @else
                                            هیچ رسانه‌ای یافت نشد
                                        @endif
                                    </h4>
                                    <p class="text-gray-600 dark:text-gray-400">
                                        @if (!empty($search))
                                            موردی با مشخصات "{{ $search }}" یافت نشد.
                                        @else
                                            در حال حاضر رسانه‌ای برای نمایش وجود ندارد.
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- <template x-if="!mediaLoading">
                            @if ($availableMedia->count() > 0)
                                @foreach ($availableMedia as $file)
                                    <div wire:key="available-media-{{ $file->id }}" x-data="{ isSelected: false }"
                                        x-init="isSelected = tempSelectedIds.includes({{ $file->id }})"
                                        x-effect="isSelected = tempSelectedIds.includes({{ $file->id }})"
                                        class="relative bg-white dark:bg-gray-900 rounded-xl shadow-lg cursor-pointer transition-all duration-300 border-2 overflow-hidden"
                                        :class="isSelected ?
                                            'border-indigo-500 ring-4 ring-indigo-200 shadow-2xl scale-[1.02]' :
                                            'border-transparent hover:shadow-xl'">

                                        <!-- آیکون انتخاب -->
                                        <div @click="toggleTempSelection({{ $file->id }})"
                                            class="absolute top-3 right-3 z-10 w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md"
                                            :class="isSelected ? 'bg-indigo-600' :
                                                'bg-white border-2 border-gray-300 hover:bg-gray-50'">

                                            <template x-if="isSelected">
                                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </template>
                                            <template x-if="!isSelected">
                                                <svg class="w-5 h-5 text-gray-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </template>
                                        </div>

                                        <!-- اگر آیتم اصلی بود، یک نشانگر ستاره کوچک هم بذاریم -->
                                        <template x-if="tempPrimaryId === {{ $file->id }}">
                                            <div class="absolute top-3 left-3 z-10">
                                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            </div>
                                        </template>

                                        <div class="cursor-pointer" @click="setTempPrimary({{ $file->id }})">
                                            <div
                                                class="aspect-square flex items-center justify-center p-2 bg-gray-50 dark:bg-gray-800">
                                                @if (Str::startsWith($file->mime_type, 'image'))
                                                    <img src="{{ $file->url ?? 'https://placehold.co/150x150/4F46E5/FFFFFF?text=Media' }}"
                                                        alt="{{ $file->alt_text ?? ($file->file_name ?? 'Media Item') }}"
                                                        class="object-cover w-full h-full rounded-lg">
                                                @else
                                                    <div
                                                        class="text-gray-400 text-6xl flex items-center justify-center w-full h-full">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-12 h-12">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div
                                                class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                                                {{ $file->title ?? ($file->file_name ?? 'بدون نام') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-span-full p-8 text-center">
                                    <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-full inline-flex mb-4">
                                        <svg class="w-12 h-12 text-yellow-600 dark:text-yellow-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                                        @if (!empty($search))
                                            نتیجه‌ای یافت نشد
                                        @else
                                            هیچ رسانه‌ای یافت نشد
                                        @endif
                                    </h4>
                                    <p class="text-gray-600 dark:text-gray-400">
                                        @if (!empty($search))
                                            موردی با مشخصات "{{ $search }}" یافت نشد.
                                        @else
                                            در حال حاضر رسانه‌ای برای نمایش وجود ندارد.
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </template> --}}

                        {{-- @if ($availableMedia->count() > 0)
                            @foreach ($availableMedia as $file)
                                <div wire:key="available-media-{{ $file->id }}" x-data="{ isSelected: false }"
                                    x-init="isSelected = tempSelectedIds.includes({{ $file->id }})"
                                    x-effect="isSelected = tempSelectedIds.includes({{ $file->id }})"
                                    class="relative bg-white dark:bg-gray-900 rounded-xl shadow-lg cursor-pointer transition-all duration-300 border-2 overflow-hidden"
                                    :class="isSelected ?
                                        'border-indigo-500 ring-4 ring-indigo-200 shadow-2xl scale-[1.02]' :
                                        'border-transparent hover:shadow-xl'">

                                    <!-- آیکون انتخاب -->
                                    <div @click="toggleTempSelection({{ $file->id }})"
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

                                    <!-- اگر آیتم اصلی بود، یک نشانگر ستاره کوچک هم بذاریم -->
                                    <template x-if="tempPrimaryId === {{ $file->id }}">
                                        <div class="absolute top-3 left-3 z-10">
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        </div>
                                    </template>

                                    <div class="cursor-pointer" @click="setTempPrimary({{ $file->id }})">
                                        <div
                                            class="aspect-square flex items-center justify-center p-2 bg-gray-50 dark:bg-gray-800">
                                            @if (Str::startsWith($file->mime_type, 'image'))
                                                <img src="{{ $file->url ?? 'https://placehold.co/150x150/4F46E5/FFFFFF?text=Media' }}"
                                                    alt="{{ $file->alt_text ?? ($file->file_name ?? 'Media Item') }}"
                                                    class="object-cover w-full h-full rounded-lg">
                                            @else
                                                <div
                                                    class="text-gray-400 text-6xl flex items-center justify-center w-full h-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="w-12 h-12">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div
                                            class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                                            {{ $file->title ?? ($file->file_name ?? 'بدون نام') }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-span-full p-8 text-center">
                                <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-full inline-flex mb-4">
                                    <svg class="w-12 h-12 text-yellow-600 dark:text-yellow-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                                    @if (!empty($search))
                                        نتیجه‌ای یافت نشد
                                    @else
                                        هیچ رسانه‌ای یافت نشد
                                    @endif
                                </h4>
                                <p class="text-gray-600 dark:text-gray-400">
                                    @if (!empty($search))
                                        موردی با مشخصات "{{ $search }}" یافت نشد.
                                    @else
                                        در حال حاضر رسانه‌ای برای نمایش وجود ندارد.
                                    @endif
                                </p>
                            </div>
                        @endif --}}




                    </div>
                </div>

                <!-- فوتر و دکمه‌ها -->
                <div class="p-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex gap-3">
                    <button @click="openMediaModal = false; document.body.style.overflow = 'auto';"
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


    {{-- مودال حذف (با کنترل اسکرول) --}}
    {{-- <div x-show="showMediaDeleteModal" x-cloak x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showMediaDeleteModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl
                    max-w-xs w-full sm:max-w-md
                    flex flex-col transform transition-all duration-300">

            <div wire:loading wire:target="openDeleteMediaModal"
                class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>
            <div wire:loading.remove wire:target="openDeleteMediaModal" class="w-full">
               
                <div class="flex flex-col">
                   
                    <div class="flex items-center gap-x-1.5">
                        <!-- آیکون هشدار -->
                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                        </div>

                        <!-- عنوان (h3) -->
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف رسانه از
                            لیست</h3>
                    </div>

                   
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می خواهید این رسانه را از این لیست حذف کنید؟
                        </p>
                    </div>
                </div>

                <!-- فوتر و دکمه‌ها (بدون absolute) -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showMediaDeleteModal = false; document.body.style.overflow = 'auto';"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="confirmDeleteMedia"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        حذف رسانه
                    </button>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- مودال حذف رسانه --}}
    <div x-data="{
        showMediaDeleteModal: false,
        deleteLoading: false,
        mediaIdToDelete: null
    }"
        x-on:show-media-delete-modal.window="
            showMediaDeleteModal = true;
            mediaIdToDelete = $event.detail.mediaId;
            document.body.style.overflow = 'hidden';
        "
        x-on:close-media-delete-modal.window="
            showMediaDeleteModal = false;
            deleteLoading = false;
            document.body.style.overflow = 'auto';
        "
        x-cloak>

        <div x-show="showMediaDeleteModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <div @click="showMediaDeleteModal = false; document.body.style.overflow = 'auto';"
                class="absolute inset-0 bg-black/50"></div>

            <div x-show="showMediaDeleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 
                        rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200 dark:border-gray-700">

                <!-- هدر -->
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
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">تأیید حذف رسانه</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    حذف رسانه از لیست انتخاب‌شده‌ها
                                </p>
                            </div>
                        </div>
                        <button @click="showMediaDeleteModal = false; document.body.style.overflow = 'auto';"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 
                                   hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- محتوا -->
                <div class="p-6">
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                        آیا می‌خواهید این رسانه را از لیست انتخاب‌شده‌ها حذف کنید؟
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
                                    • این رسانه فقط از لیست فعلی حذف می‌شود
                                    <br>• فایل اصلی رسانه در کتابخانه باقی می‌ماند
                                    <br>• در صورت نیاز می‌توانید دوباره آن را انتخاب کنید
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- دکمه‌های عمل -->
                <div class="p-6 pt-4 flex gap-3">
                    <button @click="showMediaDeleteModal = false; document.body.style.overflow = 'auto';"
                        class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 
                               rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition duration-200 cursor-pointer">
                        لغو
                    </button>
                    <button
                        @click="
                            deleteLoading = true;
                            $wire.confirmDeleteMedia().then(() => {
                                deleteLoading = false;
                                showMediaDeleteModal = false;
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
                        <span x-text="deleteLoading ? 'در حال حذف...' : 'حذف رسانه'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
