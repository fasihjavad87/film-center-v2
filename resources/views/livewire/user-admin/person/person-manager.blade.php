<div
    class="flex h-[79vh] bg-gray-50 dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 overflow-hidden relative"
    x-data="{ sidebarOpen: @entangle('sidebarOpen'), showDeleteSelectedModal: false, showDeleteModal: false, }"
    x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';"
    x-on:show-delete-selected-modal.window="showDeleteSelectedModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-delete-selected-modal.window="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"
>
    <!-- ستون اصلی (محتوای تب‌ها) -->
    <div class="flex-1 flex flex-col transition-all duration-300">

        <!-- پیام‌های موفقیت آمیز -->
        <div x-data="{ show: false, message: '' }"
             x-cloak
             x-on:message.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 3000)"
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-full"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-full"
             class="fixed bottom-4 left-4 z-[60] p-4 bg-green-500 text-white rounded-lg shadow-xl"
        >
            <p x-text="message"></p>
        </div>

        <div class="pt-1 px-6 pb-0">
            <!-- نوار تب‌ها -->
            <div class="border-b border-gray-300 mb-6 flex justify-between items-end">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <a href="#" wire:click.prevent="$set('activeTab', 'library')"
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200
                       @if ($activeTab === 'library') border-indigo-600 dark:border-yellow-400 text-indigo-600 dark:text-yellow-400 @else border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white hover:border-gray-300 dark:hover:border-white @endif"
                    >
                        کتابخانه اشخاص
                    </a>
                    <a href="#" wire:click.prevent="$set('activeTab', 'upload')"
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200
                       @if ($activeTab === 'upload') border-indigo-600 dark:border-yellow-400 text-indigo-600 dark:text-yellow-400 @else border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white hover:border-gray-300 dark:hover:border-white @endif"
                    >
                        افزودن شخص جدید
                    </a>
                </nav>
            </div>

            @if ($activeTab === 'library')
                <!-- نوار جستجو -->

                @if (count($selectedPersonIds) > 0)
                    <div class="mb-4 flex items-center justify-between bg-red-50 border border-red-300 p-3 rounded-md">
                        <p class="text-sm text-red-700">
                            {{ count($selectedPersonIds) }} شخص انتخاب شده است.
                        </p>
                        <div>
                            <button
                                wire:click="clearSelection"
                                class="ml-2 px-3 py-1 border border-gray-400 text-gray-700 text-sm rounded hover:bg-gray-100 cursor-pointer"
                            >
                                لغو انتخاب همه
                            </button>
                            <button
                                x-on:click="$dispatch('show-delete-selected-modal')"
                                class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition cursor-pointer"
                            >
                                حذف انتخاب‌شده‌ها
                            </button>
                        </div>
                    </div>
                @else
                    <div class="mb-6">
                        <input type="text" wire:model.lazy="search"
                               wire:keydown.enter="applySearch"
                               placeholder="جستجو بر اساس نام یا نام انگلیسی..."
                               class="w-full rounded-md text-gray-700 dark:text-gray-200 border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5">
                    </div>
                @endif
            @endif

        </div>

        <div class="p-6 pt-2.5 flex-1 overflow-y-auto">
            <!-- محتوای تب کتابخانه -->
            @if ($activeTab === 'library')
                <div wire:loading.class="opacity-50"
                     wire:target="search, selectPerson, deletePerson, updatePerson, $set('activeTab')">
                    <div wire:loading.flex
                         wire:target="search, selectPerson, deletePerson, updatePerson, $set('activeTab')"
                         class="absolute inset-0 z-10 bg-white/70 items-center justify-center">
                        <svg class="animate-spin h-10 w-10 text-indigo-600" xmlns="http://www.w3.org/2000/svg"
                             fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-4">
                        @forelse ($persons as $person)
                            @php
                                $is_selected_multiselect = in_array($person->id, $selectedPersonIds);
                                $is_selected_single = $selectedPerson?->id === $person->id;
                            @endphp

                            <div
                                class="relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2"
                                :class="{
                                    'border-red-600 ring-4 ring-red-200 shadow-2xl scale-[1.03]': @js($is_selected_multiselect),
                                    'border-indigo-500 ring-4 ring-indigo-200': @js($is_selected_single) && !@js($is_selected_multiselect),
                                    'border-transparent hover:shadow-xl': !@js($is_selected_single) && !@js($is_selected_multiselect)
                                }"
                            >
                                <!-- آیکون انتخاب چندتایی -->
                                <div
                                    wire:click.stop="togglePersonSelection({{ $person->id }})"
                                    class="absolute top-3 right-3 z-10 w-7 h-7 rounded-md flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md border-2
                                    {{ $is_selected_multiselect ? 'bg-red-600 border-red-600' : 'bg-white border-gray-300 hover:bg-gray-50' }}"
                                >
                                    @if ($is_selected_multiselect)
                                        <svg wire:loading.remove wire:target="togglePersonSelection({{ $person->id }})"
                                             class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                  d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @endif

                                    @if (!$is_selected_multiselect)
                                        <svg wire:loading.remove wire:target="togglePersonSelection({{ $person->id }})"
                                             class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 4v16m8-8H4"/>
                                        </svg>
                                    @endif

                                    <svg wire:loading wire:target="togglePersonSelection({{ $person->id }})"
                                         class="w-4 h-4 text-red-300 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>

                                {{-- کلیک بر روی ناحیه اصلی برای حالت تک-انتخاب --}}
                                <div x-on:click="sidebarOpen = true" wire:click.prevent="selectPerson({{ $person->id }})"
                                     class="cursor-pointer">
                                    <!-- نمایش عکس شخص -->
                                    <div class="aspect-square flex items-center justify-center p-1">
                                        @if ($person->file_url)
                                            <img src="{{ $person->file_url }}" alt="{{ $person->name }}"
                                                 class="object-cover w-full h-full rounded-lg shadow-inner">
                                        @else
                                            <!-- آیکون پیش‌فرض برای اشخاص -->
                                            <div class="text-gray-400 text-6xl">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                     stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <!-- نام شخص -->
                                    <div
                                        class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                        @if($person->name)
                                            {{ $person->name }}
                                        @else
                                            {{ $person->e_name }}
                                        @endif

                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full p-8 text-center text-gray-500 dark:text-gray-400 dark:border-gray-400 border-dashed border-2 rounded-lg">
                                <p class="font-bold">هیچ شخصی یافت نشد.</p>
                                @if ($search)
                                    <p>جستجوی شما نتیجه‌ای نداشت.</p>
                                @else
                                    <p>برای شروع به تب "افزودن شخص جدید" بروید.</p>
                                @endif
                            </div>
                        @endforelse
                    </div>

                    @if ($persons->hasPages())
                        <div class="mt-8">
                            {{ $persons->links() }}
                        </div>
                    @endif
                </div>
            @endif

            <!-- محتوای تب آپلود -->
            @if ($activeTab === 'upload')
                <div class="w-full max-w-2xl mx-auto">
                    <form wire:submit.prevent="savePerson">
                        <!-- فیلدهای اطلاعات شخص -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <!-- فیلد نام -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    نام شخص *
                                </label>
                                <input type="text" wire:model="name"
                                       class="block w-full dark:bg-gray-700 border border-gray-300 dark:border-gray-500 rounded-lg p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- فیلد نام انگلیسی -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    نام انگلیسی *
                                </label>
                                <input type="text" wire:model="e_name"
                                       class="block w-full dark:bg-gray-700 border border-gray-300 dark:border-gray-500 rounded-lg p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('e_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- فیلد تاریخ تولد -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    تاریخ تولد *
                                </label>
                                <input type="date" wire:model="date_of_birth"
                                       class="block w-full dark:bg-gray-700 border border-gray-300 dark:border-gray-500 rounded-lg p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('date_of_birth') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- فیلد آپلود عکس -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    عکس شخص * (حداکثر ۱۰ مگابایت)
                                </label>
                                <input type="file" wire:model="uploadedFile"
                                       class="block w-full text-sm text-gray-900 dark:text-white border border-gray-300 dark:border-gray-500 rounded-lg cursor-pointer bg-white dark:bg-gray-700 p-3 shadow-inner">

                                <!-- پیش‌نمایش عکس -->
                                @if ($uploadedFile)
                                    <div class="mt-3">
                                        <p class="text-sm text-gray-600 mb-2">پیش‌نمایش:</p>
                                        <img src="{{ $uploadedFile->temporaryUrl() }}"
                                             class="h-32 w-32 object-cover rounded-lg border border-gray-300">
                                    </div>
                                @endif

                                @error('uploadedFile') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- دکمه ذخیره -->
                        <button type="submit"
                                class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50 disabled:pointer-events-none transition duration-150"
                                wire:loading.attr="disabled"
                                wire:target="savePerson"
                                @if(!$uploadedFile) disabled @endif
                        >
                            <span wire:loading.remove wire:target="savePerson">ذخیره شخص</span>
                            <span wire:loading wire:target="savePerson" class="flex items-center">
                                <svg class="animate-spin h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                در حال ذخیره شخص...
                            </span>
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- سایدبار اطلاعات شخص -->
    <div x-cloak x-show="sidebarOpen"
         class="fixed pt-app-header-h inset-y-0 left-0 w-96 bg-white dark:bg-gray-700 border-l border-gray-300 z-50 overflow-y-auto shadow-2xl"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
    >

        <div class="sticky top-0 p-4 flex justify-between items-center z-10 bg-white dark:bg-gray-700">
            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-300">جزئیات شخص</h3>
            <button wire:click="closeSidebar" x-on:click="sidebarOpen = false"
                    class="text-gray-500 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300 cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div wire:loading.class="opacity-50" wire:target="selectPerson, updatePerson, deletePerson" class="relative">
            <div wire:loading.flex wire:target="selectPerson"
                 class="absolute inset-0 z-20 bg-white/90 items-center justify-center">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            @if ($selectedPerson)
                <div class="p-4 space-y-6">
                    <!-- پیش‌نمایش عکس شخص -->
                    <div
                        class="w-full bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center shadow-inner">
                        @if ($selectedPerson->file_url)
                            <img src="{{ $selectedPerson->file_url }}"
                                 alt="{{ $selectedPerson->name }}"
                                 class="object-contain max-w-full max-h-64">
                        @else
                            <div class="text-gray-400 text-6xl py-10">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor" class="w-16 h-16">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <!-- اطلاعات شخص -->
                    <div
                        class="text-sm text-gray-700 space-y-1 border-t pt-4 *:bg-gray-100 *:py-0.5 *:px-1 *:rounded-sm dark:*:bg-gray-800 dark:*:text-gray-300">
                        <div class="flex justify-between">
                            <dt>نام:</dt>
                            <dd class="font-medium">{{ $selectedPerson->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>نام انگلیسی:</dt>
                            <dd class="font-medium">{{ $selectedPerson->e_name }}</dd>
                        </div>
                        <!-- این قسمت رو پیدا کن و تغییر بده: -->
                        <div class="flex justify-between">
                            <dt>تاریخ تولد:</dt>
                            <dd class="font-medium">
                                <!-- از این: -->
                                {{-- {{ $selectedPerson->date_of_birth->format('Y/m/d') }} --}}

                                <!-- به این تغییر بده: -->
                                @if($selectedPerson->date_of_birth instanceof \Carbon\Carbon)
                                    {{ $selectedPerson->date_of_birth->format('Y/m/d') }}
                                @else
                                    {{ \Carbon\Carbon::parse($selectedPerson->date_of_birth)->format('Y/m/d') }}
                                @endif
                            </dd>
                        </div>

                        <div class="flex justify-between">
                            <dt>سن:</dt>
                            <dd class="font-medium">
                                <!-- از این: -->
                                {{-- {{ $selectedPerson->date_of_birth->age }} سال --}}

                                <!-- به این تغییر بده: -->
                                @if($selectedPerson->date_of_birth instanceof \Carbon\Carbon)
                                    {{ $selectedPerson->date_of_birth->age }} سال
                                @else
                                    {{ \Carbon\Carbon::parse($selectedPerson->date_of_birth)->age }} سال
                                @endif
                            </dd>
                        </div>
                        <div class="space-y-1 px-1.5! py-1.5!">
                            <dt>آدرس تصویر:</dt>
                            <dd onclick="copyTextById('personImageUrl')"
                                class="text-xs break-all cursor-pointer bg-gray-300 dark:bg-gray-900 dark:text-gray-400 p-2 rounded max-h-24 overflow-y-auto">
                                <span id="personImageUrl">{{ $selectedPerson->file_url }}</span>
                            </dd>
                        </div>
                    </div>

                    <!-- فرم ویرایش اطلاعات شخص -->
                    <form wire:submit.prevent="updatePerson" class="space-y-4 pt-4 border-t">
                        <div>
                            <label for="person-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">نام</label>
                            <input type="text" id="person-name" wire:model.defer="edit_name"
                                   class="mt-1 block w-full py-2 px-1.5 rounded-md shadow-sm bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none">
                            @error('edit_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="person-e_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">نام انگلیسی</label>
                            <input type="text" id="person-e_name" wire:model.defer="edit_e_name"
                                   class="mt-1 block w-full py-2 px-1.5 rounded-md bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none">
                            @error('edit_e_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="person-date_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300">تاریخ تولد</label>
                            <input type="date" id="person-date_of_birth" wire:model.defer="edit_date_of_birth"
                                   class="mt-1 block w-full py-2 px-1.5 rounded-md bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none">
                            @error('edit_date_of_birth') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- فیلد جدید برای آپلود عکس در ویرایش -->
                        <div>
                            <label for="person-image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                تغییر عکس شخص (اختیاری)
                            </label>
                            <input type="file" id="person-image" wire:model="editUploadedFile"
                                   class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white p-2">

                            <!-- پیش‌نمایش عکس جدید -->
                            @if ($editUploadedFile)
                                <div class="mt-2">
                                    <p class="text-sm text-gray-600 mb-1">پیش‌نمایش عکس جدید:</p>
                                    <img src="{{ $editUploadedFile->temporaryUrl() }}"
                                         class="h-24 w-24 object-cover rounded-lg border border-gray-300">
                                </div>
                            @endif

                            @error('editUploadedFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                            <!-- نمایش عکس فعلی -->
                            @if (!$editUploadedFile && $selectedPerson->file_url)
                                <div class="mt-2">
                                    <p class="text-sm text-gray-600 mb-1">عکس فعلی:</p>
                                    <img src="{{ $selectedPerson->file_url }}"
                                         class="h-24 w-24 object-cover rounded-lg border border-gray-300">
                                </div>
                            @endif
                        </div>

                        <button type="submit"
                                class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150"
                                wire:loading.attr="disabled" wire:target="updatePerson">
                            <span wire:loading.remove wire:target="updatePerson">ذخیره تغییرات</span>
                            <span wire:loading wire:target="updatePerson">در حال ذخیره...</span>
                        </button>
                    </form>

                    <!-- دکمه حذف -->
                    <button
                        x-on:click="$dispatch('show-delete-modal')"
                        class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150">
                        <span>حذف شخص</span>
                    </button>
                </div>
            @else
                <div class="p-4 text-center text-gray-500 pt-20">
                    <p>شخصی انتخاب نشده است.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- مودال حذف دسته‌جمعی --}}
    <div x-show="showDeleteSelectedModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showDeleteSelectedModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md flex flex-col transform transition-all duration-300">

            <div wire:loading wire:target="deleteSelectedPersons" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <div wire:loading.remove wire:target="deleteSelectedPersons" class="w-full">
                <div class="flex flex-col">
                    <div class="flex items-center gap-x-1.5">
                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف <span
                                class="text-indigo-600 dark:text-indigo-400">{{ count($selectedPersonIds) }}</span> شخص</h3>
                    </div>
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می‌خواهید «<span
                                class="text-red-600 dark:text-red-400 font-medium">{{ count($selectedPersonIds) }}</span> »
                            شخص را حذف کنید؟ این عمل غیرقابل بازگشت است.
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="deleteSelectedPersons"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        حذف اشخاص
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- مودال حذف تکی --}}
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

            <div wire:loading wire:target="deletePerson" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <div wire:loading.remove wire:target="deletePerson" class="w-full">
                <div class="flex flex-col">
                    <div class="flex items-center gap-x-1.5">
                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف شخص</h3>
                    </div>
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئنید می‌خواهید شخص «<span class="font-medium">{{ $selectedPerson->name ?? '' }}</span>» را حذف کنید؟
                            این عمل غیرقابل بازگشت است و عکس شخص نیز حذف خواهد شد.
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showDeleteModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="deletePerson"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        حذف شخص
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
