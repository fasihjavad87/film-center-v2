{{--<div--}}
{{--    class="flex h-[79vh] bg-gray-50 dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 overflow-hidden relative"--}}
{{--    x-data="{ sidebarOpen: @entangle('sidebarOpen'), showDeleteSelectedModal: false, showDeleteModal: false, }"  حذف .defer برای به روزرسانی فوری از سرور --}}
{{--    x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"--}}
{{--    x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';"--}}
{{--    x-on:show-delete-selected-modal.window="showDeleteSelectedModal = true; document.body.style.overflow = 'hidden';"--}}
{{--    x-on:close-delete-selected-modal.window="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"--}}
{{-->--}}
{{--    <!-- ستون اصلی (محتوای تب‌ها) -->--}}
{{--    <div class="flex-1 flex flex-col transition-all duration-300"--}}
{{--                 :class="{ 'pr-96': sidebarOpen }"--}}
{{--    >--}}


{{--        <!-- پیام‌های موفقیت آمیز -->--}}
{{--        <div x-data="{ show: false, message: '' }"--}}
{{--             x-cloak--}}
{{--             x-on:message.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 3000)"--}}
{{--             x-show="show"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 translate-y-full"--}}
{{--             x-transition:enter-end="opacity-100 translate-y-0"--}}
{{--             x-transition:leave="transition ease-in duration-300"--}}
{{--             x-transition:leave-start="opacity-100 translate-y-0"--}}
{{--             x-transition:leave-end="opacity-0 translate-y-full"--}}
{{--             class="fixed bottom-4 left-4 z-[60] p-4 bg-green-500 text-white rounded-lg shadow-xl"--}}
{{--        >--}}
{{--            <p x-text="message"></p>--}}
{{--        </div>--}}

{{--        <div class="pt-1 px-6 pb-0">--}}
{{--            <!-- نوار تب‌ها -->--}}
{{--            <div class="border-b border-gray-300 mb-6 flex justify-between items-end">--}}
{{--                <nav class="-mb-px flex space-x-8" aria-label="Tabs">--}}
{{--                    <a href="#" wire:click.prevent="$set('activeTab', 'library')"--}}
{{--                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200--}}
{{--                       @if ($activeTab === 'library') border-indigo-600 text-indigo-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"--}}
{{--                    >--}}
{{--                        کتابخانه رسانه--}}
{{--                    </a>--}}
{{--                    <a href="#" wire:click.prevent="$set('activeTab', 'upload')"--}}
{{--                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200--}}
{{--                       @if ($activeTab === 'upload') border-indigo-600 text-indigo-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"--}}
{{--                    >--}}
{{--                        آپلود فایل جدید--}}
{{--                    </a>--}}
{{--                </nav>--}}
{{--            </div>--}}

{{--            @if ($activeTab === 'library')--}}
{{--                <!-- نوار جستجو -->--}}

{{--                @if (count($selectedMediaIds) > 0)--}}
{{--                    <div class="mb-4 flex items-center justify-between bg-red-50 border border-red-300 p-3 rounded-md">--}}
{{--                        <p class="text-sm text-red-700">--}}
{{--                            {{ count($selectedMediaIds) }} فایل انتخاب شده است.--}}
{{--                        </p>--}}
{{--                        <div>--}}
{{--                            <button--}}
{{--                                wire:click="clearSelection"--}}
{{--                                class="ml-2 px-3 py-1 border border-gray-400 text-gray-700 text-sm rounded hover:bg-gray-100 cursor-pointer"--}}
{{--                            >--}}
{{--                                لغو انتخاب همه--}}
{{--                            </button>--}}
{{--                            <button--}}
{{--                                wire:click.prevent="openDeleteSelectedModal"--}}
{{--                                x-on:click="$dispatch('show-delete-selected-modal')"--}}
{{--                                class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition cursor-pointer"--}}
{{--                            >--}}
{{--                                حذف انتخاب‌شده‌ها--}}
{{--                            </button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @else--}}
{{--                    <div class="mb-6">--}}
{{--                        <input type="text" wire:model.lazy="search"--}}
{{--                               wire:keydown.enter="applySearch"--}}
{{--                               wire:keyup="checkEmptySearch"--}}
{{--                               placeholder="جستجو بر اساس نام فایل یا عنوان..."--}}
{{--                               class="w-full rounded-md text-gray-700 dark:text-gray-200 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5">--}}
{{--                    </div>--}}
{{--                @endif--}}
{{--            @endif--}}

{{--        </div>--}}

{{--        <div class="p-6 pt-2.5 flex-1 overflow-y-auto">--}}
{{--            <!-- محتوای تب کتابخانه -->--}}
{{--            @if ($activeTab === 'library')--}}
{{--                <!-- نوار جستجو -->--}}
{{--                <!-- بارگذاری محتوا (با اسپینر) -->--}}
{{--                 حذف .delay برای جلوگیری از ماندن اسپینر در صورت وقوع خطای سرور یا قطع شدن ارتباط --}}
{{--                <div wire:loading.class="opacity-50"--}}
{{--                     wire:target="search, selectMedia, deleteMedia, updateMedia, $set('activeTab')">--}}
{{--                    <div wire:loading.flex--}}
{{--                         wire:target="search, selectMedia, deleteMedia, updateMedia, $set('activeTab')"--}}
{{--                         class="absolute inset-0 z-10 bg-white/70 items-center justify-center">--}}
{{--                        <svg class="animate-spin h-10 w-10 text-indigo-600" xmlns="http://www.w3.org/2000/svg"--}}
{{--                             fill="none" viewBox="0 0 24 24">--}}
{{--                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                    stroke-width="4"></circle>--}}
{{--                            <path class="opacity-75" fill="currentColor"--}}
{{--                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                        </svg>--}}
{{--                    </div>--}}

{{--                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-4">--}}
{{--                        @forelse ($files as $file)--}}
{{--                            @php--}}
{{--                                $is_selected_multiselect = in_array($file->id, $selectedMediaIds);--}}
{{--                                $is_selected_single = $selectedMedia?->id === $file->id;--}}
{{--                            @endphp--}}

{{--                            <div--}}
{{--                                class="relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2"--}}

{{--                                 کلاس‌ها بر اساس وضعیت انتخاب (قرمز برای چندگانه، آبی برای تکی) --}}
{{--                                :class="{--}}
{{--                                // استایل انتخاب چندگانه (قرمز) - اگر در لیست انتخاب چندگانه باشد--}}
{{--                                'border-red-600 ring-4 ring-red-200 shadow-2xl scale-[1.03]': @js($is_selected_multiselect),--}}

{{--                                // استایل انتخاب تکی (آبی) - اگر فقط به صورت تکی (برای سایدبار) انتخاب شده باشد و نه چندگانه--}}
{{--                                'border-indigo-500 ring-4 ring-indigo-200': @js($is_selected_single) && !@js($is_selected_multiselect),--}}

{{--                                // استایل پیش‌فرض--}}
{{--                                'border-transparent hover:shadow-xl': !@js($is_selected_single) && !@js($is_selected_multiselect)--}}
{{--                            }"--}}
{{--                            >--}}
{{--                                <!-- آیکون انتخاب چندتایی (SVG سفارشی - تغییر به مربع) -->--}}
{{--                                <div--}}
{{--                                    wire:click.stop="toggleMediaSelection({{ $file->id }})"--}}
{{--                                    class="absolute top-3 right-3 z-10 w-7 h-7 rounded-md flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md border-2--}}
{{--                                    {{ $is_selected_multiselect ? 'bg-red-600 border-red-600' : 'bg-white border-gray-300 hover:bg-gray-50' }}"--}}
{{--                                >--}}

{{--                                     آیکون تیک (نمایش در صورت انتخاب چندگانه) - *حذف فوری هنگام بارگذاری* --}}
{{--                                    @if ($is_selected_multiselect)--}}
{{--                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                             class="w-4 h-4 text-white" fill="none" stroke="currentColor"--}}
{{--                                             viewBox="0 0 24 24"--}}
{{--                                             xmlns="http://www.w3.org/2000/svg">--}}
{{--                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"--}}
{{--                                                  d="M5 13l4 4L19 7"></path>--}}
{{--                                        </svg>--}}
{{--                                    @endif--}}

{{--                                     آیکون مثبت (نمایش در صورت عدم انتخاب چندگانه) - *حذف فوری هنگام بارگذاری* --}}
{{--                                    @if (!$is_selected_multiselect)--}}
{{--                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                             class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"--}}
{{--                                             viewBox="0 0 24 24"--}}
{{--                                             xmlns="http://www.w3.org/2000/svg">--}}
{{--                                             آیکون مثبت --}}
{{--                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                                  d="M12 4v16m8-8H4"/>--}}
{{--                                        </svg>--}}
{{--                                    @endif--}}

{{--                                     اسپینر بارگذاری (Wire:Loading - برای رفع مشکل کندی) --}}
{{--                                    <svg wire:loading wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                         class="w-4 h-4 text-red-300 animate-spin" xmlns="http://www.w3.org/2000/svg"--}}
{{--                                         fill="none" viewBox="0 0 24 24">--}}
{{--                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                                stroke-width="4"></circle>--}}
{{--                                        <path class="opacity-75" fill="currentColor"--}}
{{--                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                                    </svg>--}}

{{--                                </div>--}}

{{--                                 کلیک بر روی ناحیه اصلی برای حالت تک-انتخاب (باز شدن سایدبار) --}}
{{--                                <div x-on:click="sidebarOpen = true" wire:click.prevent="selectMedia({{ $file->id }})"--}}
{{--                                     class="cursor-pointer">--}}
{{--                                    <!-- نمایش بندانگشتی -->--}}
{{--                                    <div class="aspect-square flex items-center justify-center p-1">--}}
{{--                                        @if (Str::startsWith($file->mime_type, 'image'))--}}
{{--                                            <img src="{{ $file->url }}" alt="{{ $file->alt_text ?? $file->name }}"--}}
{{--                                                 class="object-cover w-full h-full rounded-lg shadow-inner">--}}
{{--                                        @else--}}
{{--                                            <!-- آیکون برای فایل‌های غیر تصویری -->--}}
{{--                                            <div class="text-gray-400 text-6xl">--}}
{{--                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"--}}
{{--                                                     stroke-width="1.5" stroke="currentColor" class="w-12 h-12">--}}
{{--                                                    <path stroke-linecap="round" stroke-linejoin="round"--}}
{{--                                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>--}}
{{--                                                </svg>--}}
{{--                                            </div>--}}
{{--                                        @endif--}}
{{--                                    </div>--}}
{{--                                    <!-- نام فایل -->--}}
{{--                                    <div--}}
{{--                                        class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">--}}
{{--                                        {{ $file->title ?? $file->name }}--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @empty--}}
{{--                            <div class="col-span-full p-8 text-center text-gray-500 border-dashed border-2 rounded-lg">--}}
{{--                                <p class="font-bold">هیچ رسانه‌ای یافت نشد.</p>--}}
{{--                                @if ($search)--}}
{{--                                    <p>جستجوی شما نتیجه‌ای نداشت.</p>--}}
{{--                                @else--}}
{{--                                    <p>برای شروع به تب "آپلود فایل جدید" بروید.</p>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                        @endforelse--}}
{{--                    </div>--}}

{{--                    @if ($files->hasPages())--}}
{{--                        <div class="mt-8">--}}
{{--                            {{ $files->links() }}--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            <!-- محتوای تب آپلود -->--}}
{{--            @if ($activeTab === 'upload')--}}
{{--                <div class="w-full max-w-2xl mx-auto">--}}
{{--                    <form wire:submit.prevent="saveUploads">--}}
{{--                        <!-- فیلد آپلود فایل -->--}}
{{--                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">انتخاب فایل‌ها--}}
{{--                            (حداکثر ۱۰--}}
{{--                            مگابایت)</label>--}}
{{--                        <input type="file" wire:model="uploads" multiple--}}
{{--                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white p-3 shadow-inner">--}}

{{--                        <!-- نمایش وضعیت آپلود -->--}}
{{--                        <div class="mt-4 space-y-2">--}}
{{--                            @foreach ($uploads as $key => $upload)--}}
{{--                                <div--}}
{{--                                    class="p-3 bg-indigo-100 rounded-md text-sm flex justify-between items-center border border-indigo-200">--}}
{{--                                    <span>{{ $upload->getClientOriginalName() }}</span>--}}
{{--                                    <span class="text-indigo-600 font-medium">آماده آپلود</span>--}}
{{--                                </div>--}}
{{--                            @endforeach--}}
{{--                        </div>--}}

{{--                        @error('uploads.*') <span--}}
{{--                            class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror--}}
{{--                        @error('uploads') <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror--}}

{{--                        <!-- دکمه آپلود -->--}}
{{--                        <button type="submit"--}}
{{--                                class="mt-6 w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50 disabled:pointer-events-none transition duration-150"--}}
{{--                                wire:loading.attr="disabled"--}}
{{--                                wire:target="uploads, saveUploads"--}}
{{--                                @if(empty($uploads)) disabled @endif--}}
{{--                        >--}}
{{--                            <span wire:loading.remove--}}
{{--                                  wire:target="saveUploads">شروع آپلود ({{ count($uploads) }})</span>--}}
{{--                            <span wire:loading wire:target="saveUploads" class="flex items-center">--}}
{{--                                <svg class="animate-spin h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                                     viewBox="0 0 24 24">--}}
{{--                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                            stroke-width="4"></circle>--}}
{{--                                    <path class="opacity-75" fill="currentColor"--}}
{{--                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                                </svg>--}}
{{--                                در حال ذخیره فایل‌ها...--}}
{{--                            </span>--}}
{{--                        </button>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- سایدبار اطلاعات فایل -->--}}
{{--    <div x-cloak x-show="sidebarOpen"--}}
{{--         class="fixed pt-app-header-h inset-y-0 left-0 w-96 bg-white dark:bg-gray-700 border-l border-gray-300 z-50 overflow-y-auto shadow-2xl"--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="-translate-x-full"--}}
{{--         x-transition:enter-end="translate-x-0"--}}
{{--         x-transition:leave="transition ease-in duration-300"--}}
{{--         x-transition:leave-start="translate-x-0"--}}
{{--         x-transition:leave-end="-translate-x-full"--}}
{{--    >--}}

{{--        <div class="sticky top-0 p-4 flex justify-between items-center z-10 bg-white dark:bg-gray-700">--}}
{{--            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-300">جزئیات رسانه</h3>--}}
{{--            <button wire:click="closeSidebar" x-on:click="sidebarOpen = false"--}}
{{--                    class="text-gray-500 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300 cursor-pointer">--}}
{{--                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                     xmlns="http://www.w3.org/2000/svg">--}}
{{--                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                          d="M6 18L18 6M6 6l12 12"></path>--}}
{{--                </svg>--}}
{{--            </button>--}}
{{--        </div>--}}

{{--        <div wire:loading.class="opacity-50" wire:target="selectMedia, updateMedia, deleteMedia" class="relative">--}}
{{--            <div wire:loading.flex wire:target="selectMedia"--}}
{{--                 class="absolute inset-0 z-20 bg-white/90 items-center justify-center">--}}
{{--                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                     viewBox="0 0 24 24">--}}
{{--                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                    <path class="opacity-75" fill="currentColor"--}}
{{--                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--            @if ($selectedMedia)--}}
{{--                <div class="p-4 space-y-6">--}}
{{--                    <!-- پیش‌نمایش فایل -->--}}
{{--                    <div--}}
{{--                        class="w-full bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center shadow-inner">--}}
{{--                        @if (Str::startsWith($selectedMedia->mime_type, 'image'))--}}
{{--                            <img src="{{ $selectedMedia->url }}"--}}
{{--                                 alt="{{ $selectedMedia->alt_text ?? $selectedMedia->name }}"--}}
{{--                                 class="object-contain max-w-full max-h-full">--}}
{{--                        @else--}}
{{--                            <div class="text-gray-400 text-6xl py-10">--}}
{{--                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"--}}
{{--                                     stroke-width="1.5"--}}
{{--                                     stroke="currentColor" class="w-16 h-16">--}}
{{--                                    <path stroke-linecap="round" stroke-linejoin="round"--}}
{{--                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>--}}
{{--                                </svg>--}}
{{--                            </div>--}}
{{--                        @endif--}}
{{--                    </div>--}}

{{--                    <!-- اطلاعات فایل -->--}}
{{--                    <div--}}
{{--                        class="text-sm text-gray-700 space-y-1 border-t pt-4 *:bg-gray-100 *:py-0.5 *:px-1 *:rounded-sm dark:*:bg-gray-800 dark:*:text-gray-300">--}}
{{--                                                <div class="flex justify-between">--}}
{{--                                                    <dt>نام فایل اصلی:</dt>--}}
{{--                                                    <dd class="font-medium text-left max-w-[60%]">{{ $selectedMedia->name }}</dd>--}}
{{--                                                </div>--}}
{{--                        <div class="flex justify-between">--}}
{{--                            <dt>نوع MIME:</dt>--}}
{{--                            <dd class="font-medium">{{ $selectedMedia->mime_type }}</dd>--}}
{{--                        </div>--}}
{{--                        <div class="flex justify-between">--}}
{{--                            <dt>اندازه:</dt>--}}
{{--                            <dd class="font-medium">{{ number_format($selectedMedia->size / 1024, 2) }} KB</dd>--}}
{{--                        </div>--}}
{{--                        <div class="flex justify-between">--}}
{{--                            <dt>تاریخ آپلود:</dt>--}}
{{--                            <dd class="font-medium">{{ $selectedMedia->created_at->format('Y/m/d') }}</dd>--}}
{{--                        </div>--}}
{{--                        <div class="space-y-1 px-1.5! py-1.5!">--}}
{{--                            <dt>نام فایل اصلی:</dt>--}}
{{--                            <dd class="text-xs break-all bg-gray-300 dark:bg-gray-900 dark:text-gray-400 p-2 rounded max-h-24 overflow-y-auto">{{ $selectedMedia->name }}</dd>--}}
{{--                        </div>--}}
{{--                        <div class="space-y-1 px-1.5! py-1.5!">--}}
{{--                            <dt>آدرس URL:</dt>--}}
{{--                            <dd onclick="copyTextById('selectedMediaIdText')"--}}
{{--                                class="text-xs break-all cursor-pointer bg-gray-300 dark:bg-gray-900 dark:text-gray-400 p-2 rounded max-h-24 overflow-y-auto">--}}
{{--                                <span id="selectedMediaIdText">{{ $selectedMedia->url }}</span></dd>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <!-- فرم ویرایش متادیتا -->--}}
{{--                    <form wire:submit.prevent="updateMedia" class="space-y-4 pt-4 border-t">--}}
{{--                        <div>--}}
{{--                            <label for="media-title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">عنوان--}}
{{--                                (Title)</label>--}}
{{--                            <input type="text" id="media-title" wire:model.defer="title"--}}
{{--                                   class="mt-1 block w-full py-2 px-1.5 rounded-md  shadow-sm bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none">--}}
{{--                            @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}

{{--                        <div>--}}
{{--                            <label for="media-description"--}}
{{--                                   class="block text-sm font-medium text-gray-700 dark:text-gray-300">توضیحات--}}
{{--                                (Description)</label>--}}
{{--                            <textarea id="media-description" wire:model.defer="description" rows="3"--}}
{{--                                      class="mt-1 block w-full py-2 px-1.5 rounded-md bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none"></textarea>--}}
{{--                            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}

{{--                        <button type="submit"--}}
{{--                                class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150"--}}
{{--                                wire:loading.attr="disabled" wire:target="updateMedia">--}}
{{--                            <span wire:loading.remove wire:target="updateMedia">ذخیره تغییرات</span>--}}
{{--                            <span wire:loading wire:target="updateMedia">در حال ذخیره...</span>--}}
{{--                        </button>--}}
{{--                    </form>--}}

{{--                    <!-- دکمه حذف -->--}}
{{--                    <button--}}
{{--                        wire:click.prevent="openDeleteModal"--}}
{{--                        x-on:click="$dispatch('show-delete-modal')"--}}
{{--                        class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150">--}}
{{--                        <span>حذف رسانه</span>--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            @else--}}
{{--                <div class="p-4 text-center text-gray-500 pt-20">--}}
{{--                    <p>فایلی انتخاب نشده است.</p>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    --}}
{{--    --}}
{{--     مودال حذف (با کنترل اسکرول) --}}
{{--    <div x-show="showDeleteSelectedModal" x-cloak--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="opacity-0"--}}
{{--         x-transition:enter-end="opacity-100"--}}
{{--         x-transition:leave="transition ease-in duration-200"--}}
{{--         x-transition:leave-start="opacity-100"--}}
{{--         x-transition:leave-end="opacity-0"--}}
{{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

{{--        <div x-show="showDeleteSelectedModal"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 scale-95"--}}
{{--             x-transition:enter-end="opacity-100 scale-100"--}}
{{--             x-transition:leave="transition ease-in duration-200"--}}
{{--             x-transition:leave-start="opacity-100 scale-100"--}}
{{--             x-transition:leave-end="opacity-0 scale-95"--}}
{{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl--}}
{{--                    max-w-xs w-full sm:max-w-md--}}
{{--                    flex flex-col transform transition-all duration-300">--}}

{{--            <div wire:loading wire:target="openDeleteSelectedModal" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">--}}
{{--                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                     viewBox="0 0 24 24">--}}
{{--                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                    <path class="opacity-75" fill="currentColor"--}}
{{--                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--            <div wire:loading.remove wire:target="openDeleteSelectedModal" class="w-full">--}}
{{--                 ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی --}}
{{--                <div class="flex flex-col">--}}
{{--                     ردیف ۱: آیکون و عنوان --}}
{{--                    <div class="flex items-center gap-x-1.5">--}}
{{--                        <!-- آیکون هشدار -->--}}
{{--                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">--}}
{{--                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                                 xmlns="http://www.w3.org/2000/svg">--}}
{{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>--}}
{{--                            </svg>--}}
{{--                        </div>--}}

{{--                        <!-- عنوان (h3) -->--}}
{{--                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف <span--}}
{{--                                class="text-indigo-600 dark:text-indigo-400">{{ count($selectedMediaIds) }}</span> فایل</h3>--}}
{{--                    </div>--}}

{{--                     ردیف ۲: متن اصلی (با تورفتگی برای تراز) --}}
{{--                    <div class="mt-3 mr-4">--}}
{{--                        <p class="text-sm text-gray-700 dark:text-gray-300">--}}
{{--                            آیا مطمئن هستید که می‌خواهید «<span--}}
{{--                                class="text-red-600 dark:text-red-400 font-medium">{{ count($selectedMediaIds) }}</span> »--}}
{{--                            فایل را حذف کنید؟ این عمل غیرقابل بازگشت است.--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- فوتر و دکمه‌ها (بدون absolute) -->--}}
{{--                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
{{--                    <button x-on:click="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
{{--                        لغو--}}
{{--                    </button>--}}
{{--                    <button wire:click="deleteSelectedMedia"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">--}}
{{--                        حذف فایل--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--     مودال حذف (با کنترل اسکرول) --}}
{{--    <div x-show="showDeleteModal" x-cloak--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="opacity-0"--}}
{{--         x-transition:enter-end="opacity-100"--}}
{{--         x-transition:leave="transition ease-in duration-200"--}}
{{--         x-transition:leave-start="opacity-100"--}}
{{--         x-transition:leave-end="opacity-0"--}}
{{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

{{--        <div x-show="showDeleteModal"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 scale-95"--}}
{{--             x-transition:enter-end="opacity-100 scale-100"--}}
{{--             x-transition:leave="transition ease-in duration-200"--}}
{{--             x-transition:leave-start="opacity-100 scale-100"--}}
{{--             x-transition:leave-end="opacity-0 scale-95"--}}
{{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl--}}
{{--                    max-w-xs w-full sm:max-w-md--}}
{{--                    flex flex-col transform transition-all duration-300">--}}

{{--            <div wire:loading wire:target="openDeleteModal" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">--}}
{{--                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                     viewBox="0 0 24 24">--}}
{{--                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                    <path class="opacity-75" fill="currentColor"--}}
{{--                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--            <div wire:loading.remove wire:target="openDeleteModal" class="w-full">--}}
{{--                 ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی --}}
{{--                <div class="flex flex-col">--}}
{{--                     ردیف ۱: آیکون و عنوان --}}
{{--                    <div class="flex items-center gap-x-1.5">--}}
{{--                        <!-- آیکون هشدار -->--}}
{{--                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">--}}
{{--                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                                 xmlns="http://www.w3.org/2000/svg">--}}
{{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>--}}
{{--                            </svg>--}}
{{--                        </div>--}}

{{--                        <!-- عنوان (h3) -->--}}
{{--                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف فایل</h3>--}}
{{--                    </div>--}}

{{--                     ردیف ۲: متن اصلی (با تورفتگی برای تراز) --}}
{{--                    <div class="mt-3 mr-4">--}}
{{--                        <p class="text-sm text-gray-700 dark:text-gray-300">--}}
{{--                            آیا مطمئنید می‌خواهید این فایل را حذف کنید؟ این عمل غیرقابل بازگشت است و فایل فیزیکی نیز حذف خواهد شد.--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- فوتر و دکمه‌ها (بدون absolute) -->--}}
{{--                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
{{--                    <button x-on:click="showDeleteModal = false; document.body.style.overflow = 'auto';"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
{{--                        لغو--}}
{{--                    </button>--}}
{{--                    <button wire:click="deleteMedia"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">--}}
{{--                        حذف فایل--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}












{{--<div--}}
{{--    class="flex h-[79vh] bg-gray-50 dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 overflow-hidden relative"--}}
{{--    x-data="{--}}
{{--        sidebarOpen: @entangle('sidebarOpen'),--}}
{{--        showDeleteSelectedModal: false,--}}
{{--        showDeleteModal: false,--}}
{{--        showRestoreModal: false,--}}
{{--        showForceDeleteModal: false,--}}
{{--        showEmptyTrashModal: false--}}
{{--    }"--}}
{{--    x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"--}}
{{--    x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';"--}}
{{--    x-on:show-delete-selected-modal.window="showDeleteSelectedModal = true; document.body.style.overflow = 'hidden';"--}}
{{--    x-on:close-delete-selected-modal.window="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"--}}
{{--    x-on:show-restore-modal.window="showRestoreModal = true; document.body.style.overflow = 'hidden';"--}}
{{--    x-on:close-restore-modal.window="showRestoreModal = false; document.body.style.overflow = 'auto';"--}}
{{--    x-on:show-force-delete-modal.window="showForceDeleteModal = true; document.body.style.overflow = 'hidden';"--}}
{{--    x-on:close-force-delete-modal.window="showForceDeleteModal = false; document.body.style.overflow = 'auto';"--}}
{{--    x-on:show-empty-trash-modal.window="showEmptyTrashModal = true; document.body.style.overflow = 'hidden';"--}}
{{--    x-on:close-empty-trash-modal.window="showEmptyTrashModal = false; document.body.style.overflow = 'auto';"--}}
{{-->--}}
{{--    <!-- ستون اصلی (محتوای تب‌ها) -->--}}
{{--    <div class="flex-1 flex flex-col transition-all duration-300">--}}
{{--        <!-- پیام‌های موفقیت آمیز -->--}}
{{--        <div x-data="{ show: false, message: '' }"--}}
{{--             x-cloak--}}
{{--             x-on:message.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 3000)"--}}
{{--             x-show="show"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 translate-y-full"--}}
{{--             x-transition:enter-end="opacity-100 translate-y-0"--}}
{{--             x-transition:leave="transition ease-in duration-300"--}}
{{--             x-transition:leave-start="opacity-100 translate-y-0"--}}
{{--             x-transition:leave-end="opacity-0 translate-y-full"--}}
{{--             class="fixed bottom-4 left-4 z-[60] p-4 bg-green-500 text-white rounded-lg shadow-xl"--}}
{{--        >--}}
{{--            <p x-text="message"></p>--}}
{{--        </div>--}}

{{--        <div class="pt-1 px-6 pb-0">--}}
{{--            <!-- نوار تب‌ها (ویرایش شده) -->--}}
{{--            <div class="border-b border-gray-300 mb-6 flex justify-between items-end">--}}
{{--                <nav class="-mb-px flex space-x-8" aria-label="Tabs">--}}
{{--                    <a href="#" wire:click.prevent="$set('activeTab', 'library')"--}}
{{--                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200--}}
{{--                       @if ($activeTab === 'library') border-indigo-600 text-indigo-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"--}}
{{--                    >--}}
{{--                        کتابخانه رسانه--}}
{{--                    </a>--}}
{{--                    <a href="#" wire:click.prevent="$set('activeTab', 'upload')"--}}
{{--                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200--}}
{{--                       @if ($activeTab === 'upload') border-indigo-600 text-indigo-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"--}}
{{--                    >--}}
{{--                        آپلود فایل جدید--}}
{{--                    </a>--}}
{{--                    <a href="#" wire:click.prevent="$set('activeTab', 'trash')"--}}
{{--                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200--}}
{{--                       @if ($activeTab === 'trash') border-red-600 text-red-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"--}}
{{--                    >--}}
{{--                        سطل زباله--}}
{{--                        @php--}}
{{--                            $trashCount = $stats['trashed']['count'] ?? 0;--}}
{{--                        @endphp--}}
{{--                        @if($trashCount > 0)--}}
{{--                            <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">--}}
{{--                                {{ $trashCount }}--}}
{{--                            </span>--}}
{{--                        @endif--}}
{{--                    </a>--}}
{{--                    <a href="#" wire:click.prevent="$set('activeTab', 'stats')"--}}
{{--                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200--}}
{{--                       @if ($activeTab === 'stats') border-green-600 text-green-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"--}}
{{--                    >--}}
{{--                        آمار و گزارش--}}
{{--                    </a>--}}
{{--                </nav>--}}
{{--            </div>--}}

{{--            @if ($activeTab === 'library')--}}
{{--                <!-- نوار جستجو برای تب کتابخانه -->--}}
{{--                @if (count($selectedMediaIds) > 0)--}}
{{--                    <div class="mb-4 flex items-center justify-between bg-red-50 border border-red-300 p-3 rounded-md">--}}
{{--                        <p class="text-sm text-red-700">--}}
{{--                            {{ count($selectedMediaIds) }} فایل انتخاب شده است.--}}
{{--                        </p>--}}
{{--                        <div>--}}
{{--                            <button--}}
{{--                                wire:click="clearSelection"--}}
{{--                                class="ml-2 px-3 py-1 border border-gray-400 text-gray-700 text-sm rounded hover:bg-gray-100 cursor-pointer"--}}
{{--                            >--}}
{{--                                لغو انتخاب همه--}}
{{--                            </button>--}}
{{--                            <button--}}
{{--                                x-on:click="$dispatch('show-delete-selected-modal')"--}}
{{--                                class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition cursor-pointer"--}}
{{--                            >--}}
{{--                                حذف انتخاب‌شده‌ها--}}
{{--                            </button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @else--}}
{{--                    <div class="mb-6">--}}
{{--                        <input type="text" wire:model.lazy="search"--}}
{{--                               wire:keydown.enter="applySearch"--}}
{{--                               placeholder="جستجو بر اساس نام فایل یا عنوان..."--}}
{{--                               class="w-full rounded-md text-gray-700 dark:text-gray-200 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5">--}}
{{--                    </div>--}}
{{--                @endif--}}
{{--            @endif--}}

{{--            @if ($activeTab === 'trash')--}}
{{--                <!-- نوار ابزار برای تب سطل زباله -->--}}
{{--                <div class="mb-6 flex justify-between items-center">--}}
{{--                    <div class="flex-1">--}}
{{--                        @if (count($selectedMediaIds) > 0)--}}
{{--                            <div class="flex items-center justify-between bg-yellow-50 border border-yellow-300 p-3 rounded-md">--}}
{{--                                <p class="text-sm text-yellow-700">--}}
{{--                                    {{ count($selectedMediaIds) }} فایل انتخاب شده است.--}}
{{--                                </p>--}}
{{--                                <div class="flex gap-2">--}}
{{--                                    <button--}}
{{--                                        wire:click="clearSelection"--}}
{{--                                        class="px-3 py-1 border border-gray-400 text-gray-700 text-sm rounded hover:bg-gray-100 cursor-pointer"--}}
{{--                                    >--}}
{{--                                        لغو انتخاب همه--}}
{{--                                    </button>--}}
{{--                                    <button--}}
{{--                                        x-on:click="$dispatch('show-restore-modal')"--}}
{{--                                        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded hover:bg-green-700 transition cursor-pointer"--}}
{{--                                    >--}}
{{--                                        بازیابی انتخاب‌شده‌ها--}}
{{--                                    </button>--}}
{{--                                    <button--}}
{{--                                        x-on:click="$dispatch('show-force-delete-modal')"--}}
{{--                                        class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition cursor-pointer"--}}
{{--                                    >--}}
{{--                                        حذف دائمی--}}
{{--                                    </button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @else--}}
{{--                            <div class="flex items-center gap-4">--}}
{{--                                <input type="text" wire:model.lazy="search"--}}
{{--                                       wire:keydown.enter="applySearch"--}}
{{--                                       placeholder="جستجو در سطل زباله..."--}}
{{--                                       class="flex-1 rounded-md text-gray-700 dark:text-gray-200 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5">--}}
{{--                                <button--}}
{{--                                    x-on:click="$dispatch('show-empty-trash-modal')"--}}
{{--                                    class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition cursor-pointer"--}}
{{--                                >--}}
{{--                                    خالی کردن سطل زباله--}}
{{--                                </button>--}}
{{--                            </div>--}}
{{--                        @endif--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            @endif--}}

{{--        </div>--}}

{{--        <div class="p-6 pt-2.5 flex-1 overflow-y-auto">--}}
{{--            <!-- محتوای تب کتابخانه (همان قبلی) -->--}}
{{--            @if ($activeTab === 'library')--}}
{{--                <!-- نوار جستجو -->--}}
{{--                <!-- بارگذاری محتوا (با اسپینر) -->--}}
{{--                --}}{{-- حذف .delay برای جلوگیری از ماندن اسپینر در صورت وقوع خطای سرور یا قطع شدن ارتباط --}}
{{--                <div wire:loading.class="opacity-50"--}}
{{--                     wire:target="search, selectMedia, deleteMedia, updateMedia, $set('activeTab')">--}}
{{--                    <div wire:loading.flex--}}
{{--                         wire:target="search, selectMedia, deleteMedia, updateMedia, $set('activeTab')"--}}
{{--                         class="absolute inset-0 z-10 bg-white/70 items-center justify-center">--}}
{{--                        <svg class="animate-spin h-10 w-10 text-indigo-600" xmlns="http://www.w3.org/2000/svg"--}}
{{--                             fill="none" viewBox="0 0 24 24">--}}
{{--                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                    stroke-width="4"></circle>--}}
{{--                            <path class="opacity-75" fill="currentColor"--}}
{{--                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                        </svg>--}}
{{--                    </div>--}}

{{--                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-4">--}}
{{--                        @forelse ($files as $file)--}}
{{--                            @php--}}
{{--                                $is_selected_multiselect = in_array($file->id, $selectedMediaIds);--}}
{{--                                $is_selected_single = $selectedMedia?->id === $file->id;--}}
{{--                            @endphp--}}

{{--                            <div--}}
{{--                                class="relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2"--}}

{{--                                --}}{{-- کلاس‌ها بر اساس وضعیت انتخاب (قرمز برای چندگانه، آبی برای تکی) --}}
{{--                                :class="{--}}
{{--                                // استایل انتخاب چندگانه (قرمز) - اگر در لیست انتخاب چندگانه باشد--}}
{{--                                'border-red-600 ring-4 ring-red-200 shadow-2xl scale-[1.03]': @js($is_selected_multiselect),--}}

{{--                                // استایل انتخاب تکی (آبی) - اگر فقط به صورت تکی (برای سایدبار) انتخاب شده باشد و نه چندگانه--}}
{{--                                'border-indigo-500 ring-4 ring-indigo-200': @js($is_selected_single) && !@js($is_selected_multiselect),--}}

{{--                                // استایل پیش‌فرض--}}
{{--                                'border-transparent hover:shadow-xl': !@js($is_selected_single) && !@js($is_selected_multiselect)--}}
{{--                            }"--}}
{{--                            >--}}
{{--                                <!-- آیکون انتخاب چندتایی (SVG سفارشی - تغییر به مربع) -->--}}
{{--                                <div--}}
{{--                                    wire:click.stop="toggleMediaSelection({{ $file->id }})"--}}
{{--                                    class="absolute top-3 right-3 z-10 w-7 h-7 rounded-md flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md border-2--}}
{{--                                    {{ $is_selected_multiselect ? 'bg-red-600 border-red-600' : 'bg-white border-gray-300 hover:bg-gray-50' }}"--}}
{{--                                >--}}

{{--                                    --}}{{-- آیکون تیک (نمایش در صورت انتخاب چندگانه) - *حذف فوری هنگام بارگذاری* --}}
{{--                                    @if ($is_selected_multiselect)--}}
{{--                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                             class="w-4 h-4 text-white" fill="none" stroke="currentColor"--}}
{{--                                             viewBox="0 0 24 24"--}}
{{--                                             xmlns="http://www.w3.org/2000/svg">--}}
{{--                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"--}}
{{--                                                  d="M5 13l4 4L19 7"></path>--}}
{{--                                        </svg>--}}
{{--                                    @endif--}}

{{--                                    --}}{{-- آیکون مثبت (نمایش در صورت عدم انتخاب چندگانه) - *حذف فوری هنگام بارگذاری* --}}
{{--                                    @if (!$is_selected_multiselect)--}}
{{--                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                             class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"--}}
{{--                                             viewBox="0 0 24 24"--}}
{{--                                             xmlns="http://www.w3.org/2000/svg">--}}
{{--                                            --}}{{-- آیکون مثبت --}}
{{--                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                                  d="M12 4v16m8-8H4"/>--}}
{{--                                        </svg>--}}
{{--                                    @endif--}}

{{--                                    --}}{{-- اسپینر بارگذاری (Wire:Loading - برای رفع مشکل کندی) --}}
{{--                                    <svg wire:loading wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                         class="w-4 h-4 text-red-300 animate-spin" xmlns="http://www.w3.org/2000/svg"--}}
{{--                                         fill="none" viewBox="0 0 24 24">--}}
{{--                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                                stroke-width="4"></circle>--}}
{{--                                        <path class="opacity-75" fill="currentColor"--}}
{{--                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                                    </svg>--}}

{{--                                </div>--}}

{{--                                --}}{{-- کلیک بر روی ناحیه اصلی برای حالت تک-انتخاب (باز شدن سایدبار) --}}
{{--                                <div x-on:click="sidebarOpen = true" wire:click.prevent="selectMedia({{ $file->id }})"--}}
{{--                                     class="cursor-pointer">--}}
{{--                                    <!-- نمایش بندانگشتی -->--}}
{{--                                    <div class="aspect-square flex items-center justify-center p-1">--}}
{{--                                        @if (Str::startsWith($file->mime_type, 'image'))--}}
{{--                                            <img src="{{ $file->url }}" alt="{{ $file->alt_text ?? $file->name }}"--}}
{{--                                                 class="object-cover w-full h-full rounded-lg shadow-inner">--}}
{{--                                        @else--}}
{{--                                            <!-- آیکون برای فایل‌های غیر تصویری -->--}}
{{--                                            <div class="text-gray-400 text-6xl">--}}
{{--                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"--}}
{{--                                                     stroke-width="1.5" stroke="currentColor" class="w-12 h-12">--}}
{{--                                                    <path stroke-linecap="round" stroke-linejoin="round"--}}
{{--                                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>--}}
{{--                                                </svg>--}}
{{--                                            </div>--}}
{{--                                        @endif--}}
{{--                                    </div>--}}
{{--                                    <!-- نام فایل -->--}}
{{--                                    <div--}}
{{--                                        class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">--}}
{{--                                        {{ $file->title ?? $file->name }}--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @empty--}}
{{--                            <div class="col-span-full p-8 text-center text-gray-500 border-dashed border-2 rounded-lg">--}}
{{--                                <p class="font-bold">هیچ رسانه‌ای یافت نشد.</p>--}}
{{--                                @if ($search)--}}
{{--                                    <p>جستجوی شما نتیجه‌ای نداشت.</p>--}}
{{--                                @else--}}
{{--                                    <p>برای شروع به تب "آپلود فایل جدید" بروید.</p>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                        @endforelse--}}
{{--                    </div>--}}

{{--                    @if ($files->hasPages())--}}
{{--                        <div class="mt-8">--}}
{{--                            {{ $files->links() }}--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            <!-- محتوای تب آپلود (همان قبلی) -->--}}
{{--            @if ($activeTab === 'upload')--}}
{{--                <div class="w-full max-w-2xl mx-auto">--}}
{{--                    <form wire:submit.prevent="saveUploads">--}}
{{--                        <!-- فیلد آپلود فایل -->--}}
{{--                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">انتخاب فایل‌ها--}}
{{--                            (حداکثر ۱۰--}}
{{--                            مگابایت)</label>--}}
{{--                        <input type="file" wire:model="uploads" multiple--}}
{{--                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white p-3 shadow-inner">--}}

{{--                        <!-- نمایش وضعیت آپلود -->--}}
{{--                        <div class="mt-4 space-y-2">--}}
{{--                            @foreach ($uploads as $key => $upload)--}}
{{--                                <div--}}
{{--                                    class="p-3 bg-indigo-100 rounded-md text-sm flex justify-between items-center border border-indigo-200">--}}
{{--                                    <span>{{ $upload->getClientOriginalName() }}</span>--}}
{{--                                    <span class="text-indigo-600 font-medium">آماده آپلود</span>--}}
{{--                                </div>--}}
{{--                            @endforeach--}}
{{--                        </div>--}}

{{--                        @error('uploads.*') <span--}}
{{--                            class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror--}}
{{--                        @error('uploads') <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror--}}

{{--                        <!-- دکمه آپلود -->--}}
{{--                        <button type="submit"--}}
{{--                                class="mt-6 w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50 disabled:pointer-events-none transition duration-150"--}}
{{--                                wire:loading.attr="disabled"--}}
{{--                                wire:target="uploads, saveUploads"--}}
{{--                                @if(empty($uploads)) disabled @endif--}}
{{--                        >--}}
{{--                            <span wire:loading.remove--}}
{{--                                  wire:target="saveUploads">شروع آپلود ({{ count($uploads) }})</span>--}}
{{--                            <span wire:loading wire:target="saveUploads" class="flex items-center">--}}
{{--                                <svg class="animate-spin h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                                     viewBox="0 0 24 24">--}}
{{--                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                            stroke-width="4"></circle>--}}
{{--                                    <path class="opacity-75" fill="currentColor"--}}
{{--                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                                </svg>--}}
{{--                                در حال ذخیره فایل‌ها...--}}
{{--                            </span>--}}
{{--                        </button>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            <!-- محتوای تب سطل زباله -->--}}
{{--            @if ($activeTab === 'trash')--}}
{{--                <div wire:loading.class="opacity-50" wire:target="search, $set('activeTab')">--}}
{{--                    <div wire:loading.flex wire:target="search, $set('activeTab')"--}}
{{--                         class="absolute inset-0 z-10 bg-white/70 items-center justify-center">--}}
{{--                        <svg class="animate-spin h-10 w-10 text-indigo-600" xmlns="http://www.w3.org/2000/svg"--}}
{{--                             fill="none" viewBox="0 0 24 24">--}}
{{--                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                    stroke-width="4"></circle>--}}
{{--                            <path class="opacity-75" fill="currentColor"--}}
{{--                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                        </svg>--}}
{{--                    </div>--}}

{{--                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-4">--}}
{{--                        @forelse ($files as $file)--}}
{{--                            @php--}}
{{--                                $is_selected = in_array($file->id, $selectedMediaIds);--}}
{{--                                $deleted_at = $file->deleted_at->diffForHumans();--}}
{{--                            @endphp--}}

{{--                            <div--}}
{{--                                class="relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2"--}}
{{--                                :class="{--}}
{{--                                    'border-yellow-500 ring-4 ring-yellow-200 shadow-2xl scale-[1.03]': @js($is_selected),--}}
{{--                                    'border-transparent hover:shadow-xl': !@js($is_selected)--}}
{{--                                }"--}}
{{--                            >--}}
{{--                                <!-- آیکون انتخاب چندتایی -->--}}
{{--                                <div--}}
{{--                                    wire:click.stop="toggleMediaSelection({{ $file->id }})"--}}
{{--                                    class="absolute top-3 right-3 z-10 w-7 h-7 rounded-md flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md border-2--}}
{{--                                    {{ $is_selected ? 'bg-yellow-500 border-yellow-500' : 'bg-white border-gray-300 hover:bg-gray-50' }}"--}}
{{--                                >--}}
{{--                                    @if ($is_selected)--}}
{{--                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                             class="w-4 h-4 text-white" fill="none" stroke="currentColor"--}}
{{--                                             viewBox="0 0 24 24"--}}
{{--                                             xmlns="http://www.w3.org/2000/svg">--}}
{{--                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"--}}
{{--                                                  d="M5 13l4 4L19 7"></path>--}}
{{--                                        </svg>--}}
{{--                                    @endif--}}

{{--                                    @if (!$is_selected)--}}
{{--                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                             class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"--}}
{{--                                             viewBox="0 0 24 24"--}}
{{--                                             xmlns="http://www.w3.org/2000/svg">--}}
{{--                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                                  d="M12 4v16m8-8H4"/>--}}
{{--                                        </svg>--}}
{{--                                    @endif--}}

{{--                                    <svg wire:loading wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                         class="w-4 h-4 text-yellow-300 animate-spin" xmlns="http://www.w3.org/2000/svg"--}}
{{--                                         fill="none" viewBox="0 0 24 24">--}}
{{--                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                                stroke-width="4"></circle>--}}
{{--                                        <path class="opacity-75" fill="currentColor"--}}
{{--                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                                    </svg>--}}
{{--                                </div>--}}

{{--                                <!-- بدنه کارت -->--}}
{{--                                <div class="cursor-pointer">--}}
{{--                                    <!-- نمایش بندانگشتی -->--}}
{{--                                    <div class="aspect-square flex items-center justify-center p-1">--}}
{{--                                        @if (Str::startsWith($file->mime_type, 'image'))--}}
{{--                                            <img src="{{ $file->url }}" alt="{{ $file->alt_text ?? $file->name }}"--}}
{{--                                                 class="object-cover w-full h-full rounded-lg shadow-inner opacity-60">--}}
{{--                                        @else--}}
{{--                                            <div class="text-gray-400 text-6xl opacity-60">--}}
{{--                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"--}}
{{--                                                     stroke-width="1.5" stroke="currentColor" class="w-12 h-12">--}}
{{--                                                    <path stroke-linecap="round" stroke-linejoin="round"--}}
{{--                                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>--}}
{{--                                                </svg>--}}
{{--                                            </div>--}}
{{--                                        @endif--}}
{{--                                    </div>--}}

{{--                                    <!-- اطلاعات فایل -->--}}
{{--                                    <div class="p-2">--}}
{{--                                        <div class="text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md mb-1">--}}
{{--                                            {{ $file->title ?? $file->name }}--}}
{{--                                        </div>--}}
{{--                                        <div class="text-xs text-gray-500 text-center">--}}
{{--                                            حذف شده: {{ $deleted_at }}--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @empty--}}
{{--                            <div class="col-span-full p-8 text-center text-gray-500 border-dashed border-2 rounded-lg">--}}
{{--                                <p class="font-bold">سطل زباله خالی است.</p>--}}
{{--                                <p>هیچ فایل حذف شده‌ای وجود ندارد.</p>--}}
{{--                            </div>--}}
{{--                        @endforelse--}}
{{--                    </div>--}}

{{--                    @if ($files->hasPages())--}}
{{--                        <div class="mt-8">--}}
{{--                            {{ $files->links() }}--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            <!-- محتوای تب آمار و گزارش -->--}}
{{--            @if ($activeTab === 'stats')--}}
{{--                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">--}}
{{--                    <!-- کارت آمار کلی -->--}}
{{--                    <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6">--}}
{{--                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">📊 آمار کلی</h3>--}}
{{--                        <div class="space-y-3">--}}
{{--                            <div class="flex justify-between items-center">--}}
{{--                                <span class="text-gray-600 dark:text-gray-300">کل فایل‌ها:</span>--}}
{{--                                <span class="font-bold text-indigo-600 dark:text-indigo-400">--}}
{{--                                    {{ number_format($stats['total']['count'] ?? 0) }}--}}
{{--                                </span>--}}
{{--                            </div>--}}
{{--                            <div class="flex justify-between items-center">--}}
{{--                                <span class="text-gray-600 dark:text-gray-300">حجم کل:</span>--}}
{{--                                <span class="font-bold text-indigo-600 dark:text-indigo-400">--}}
{{--                                    {{ $stats['total']['size_formatted'] ?? '0 B' }}--}}
{{--                                </span>--}}
{{--                            </div>--}}
{{--                            <div class="flex justify-between items-center">--}}
{{--                                <span class="text-gray-600 dark:text-gray-300">فایل‌های حذف شده:</span>--}}
{{--                                <span class="font-bold text-red-600 dark:text-red-400">--}}
{{--                                    {{ number_format($stats['trashed']['count'] ?? 0) }}--}}
{{--                                </span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <!-- کارت توزیع بر اساس نوع -->--}}
{{--                    <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6">--}}
{{--                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">📁 توزیع بر اساس نوع</h3>--}}
{{--                        <div class="space-y-3">--}}
{{--                            @foreach($stats['types'] ?? [] as $type => $typeStats)--}}
{{--                                <div class="flex justify-between items-center">--}}
{{--                                    <span class="text-gray-600 dark:text-gray-300 capitalize">{{ $type }}:</span>--}}
{{--                                    <div class="flex flex-col items-center text-right">--}}
{{--                                        <div class="font-bold text-indigo-600 dark:text-indigo-400">--}}
{{--                                            {{ number_format($typeStats['count']) }}--}}
{{--                                        </div>--}}
{{--                                        <div class="text-xs text-gray-500">--}}
{{--                                            {{ $typeStats['size_formatted'] }}--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @endforeach--}}
{{--                            @if(empty($stats['types']))--}}
{{--                                <p class="text-gray-500 text-center py-4">هنوز فایلی آپلود نشده است.</p>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <!-- کارت آمار ماهانه -->--}}
{{--                    <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6 md:col-span-2 lg:col-span-1">--}}
{{--                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">📅 آمار ۶ ماه اخیر</h3>--}}
{{--                        <div class="space-y-3 max-h-60 overflow-y-auto">--}}
{{--                            @foreach(array_reverse($stats['by_month'] ?? []) as $monthStat)--}}
{{--                                <div class="flex justify-between items-center">--}}
{{--                                    <span class="text-gray-600 dark:text-gray-300">--}}
{{--                                        {{ \Carbon\Carbon::createFromFormat('Y-m', $monthStat['month'])->format('F Y') }}--}}
{{--                                    </span>--}}
{{--                                    <span class="font-bold text-green-600 dark:text-green-400">--}}
{{--                                        {{ number_format($monthStat['count']) }} فایل--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            @endforeach--}}
{{--                            @if(empty($stats['by_month']))--}}
{{--                                <p class="text-gray-500 text-center py-4">داده‌ای برای نمایش وجود ندارد.</p>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <div x-cloak x-show="sidebarOpen"--}}
{{--         class="fixed pt-app-header-h inset-y-0 left-0 w-96 bg-white dark:bg-gray-700 border-l border-gray-300 z-50 overflow-y-auto shadow-2xl"--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="-translate-x-full"--}}
{{--         x-transition:enter-end="translate-x-0"--}}
{{--         x-transition:leave="transition ease-in duration-300"--}}
{{--         x-transition:leave-start="translate-x-0"--}}
{{--         x-transition:leave-end="-translate-x-full"--}}
{{--    >--}}

{{--        <div class="sticky top-0 p-4 flex justify-between items-center z-10 bg-white dark:bg-gray-700">--}}
{{--            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-300">جزئیات رسانه</h3>--}}
{{--            <button wire:click="closeSidebar" x-on:click="sidebarOpen = false"--}}
{{--                    class="text-gray-500 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300 cursor-pointer">--}}
{{--                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                     xmlns="http://www.w3.org/2000/svg">--}}
{{--                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                          d="M6 18L18 6M6 6l12 12"></path>--}}
{{--                </svg>--}}
{{--            </button>--}}
{{--        </div>--}}

{{--        <div wire:loading.class="opacity-50" wire:target="selectMedia, updateMedia, deleteMedia" class="relative">--}}
{{--            <div wire:loading.flex wire:target="selectMedia"--}}
{{--                 class="absolute inset-0 z-20 bg-white/90 items-center justify-center">--}}
{{--                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                     viewBox="0 0 24 24">--}}
{{--                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                    <path class="opacity-75" fill="currentColor"--}}
{{--                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--            @if ($selectedMedia)--}}
{{--                <div class="p-4 space-y-6">--}}
{{--                    <!-- پیش‌نمایش فایل -->--}}
{{--                    <div--}}
{{--                        class="w-full bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center shadow-inner">--}}
{{--                        @if (Str::startsWith($selectedMedia->mime_type, 'image'))--}}
{{--                            <img src="{{ $selectedMedia->url }}"--}}
{{--                                 alt="{{ $selectedMedia->alt_text ?? $selectedMedia->name }}"--}}
{{--                                 class="object-contain max-w-full max-h-full">--}}
{{--                        @else--}}
{{--                            <div class="text-gray-400 text-6xl py-10">--}}
{{--                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"--}}
{{--                                     stroke-width="1.5"--}}
{{--                                     stroke="currentColor" class="w-16 h-16">--}}
{{--                                    <path stroke-linecap="round" stroke-linejoin="round"--}}
{{--                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>--}}
{{--                                </svg>--}}
{{--                            </div>--}}
{{--                        @endif--}}
{{--                    </div>--}}

{{--                    <!-- اطلاعات فایل -->--}}
{{--                    <div--}}
{{--                        class="text-sm text-gray-700 space-y-1 border-t pt-4 *:bg-gray-100 *:py-0.5 *:px-1 *:rounded-sm dark:*:bg-gray-800 dark:*:text-gray-300">--}}
{{--                        --}}{{--                        <div class="flex justify-between">--}}
{{--                        --}}{{--                            <dt>نام فایل اصلی:</dt>--}}
{{--                        --}}{{--                            <dd class="font-medium text-left max-w-[60%]">{{ $selectedMedia->name }}</dd>--}}
{{--                        --}}{{--                        </div>--}}
{{--                        <div class="flex justify-between">--}}
{{--                            <dt>نوع MIME:</dt>--}}
{{--                            <dd class="font-medium">{{ $selectedMedia->mime_type }}</dd>--}}
{{--                        </div>--}}
{{--                        <div class="flex justify-between">--}}
{{--                            <dt>اندازه:</dt>--}}
{{--                            <dd class="font-medium">{{ number_format($selectedMedia->size / 1024, 2) }} KB</dd>--}}
{{--                        </div>--}}
{{--                        <div class="flex justify-between">--}}
{{--                            <dt>تاریخ آپلود:</dt>--}}
{{--                            <dd class="font-medium">{{ $selectedMedia->created_at->format('Y/m/d') }}</dd>--}}
{{--                        </div>--}}
{{--                        <div class="space-y-1 px-1.5! py-1.5!">--}}
{{--                            <dt>نام فایل اصلی:</dt>--}}
{{--                            <dd class="text-xs break-all bg-gray-300 dark:bg-gray-900 dark:text-gray-400 p-2 rounded max-h-24 overflow-y-auto">{{ $selectedMedia->name }}</dd>--}}
{{--                        </div>--}}
{{--                        <div class="space-y-1 px-1.5! py-1.5!">--}}
{{--                            <dt>آدرس URL:</dt>--}}
{{--                            <dd onclick="copyTextById('selectedMediaIdText')"--}}
{{--                                class="text-xs break-all cursor-pointer bg-gray-300 dark:bg-gray-900 dark:text-gray-400 p-2 rounded max-h-24 overflow-y-auto">--}}
{{--                                <span id="selectedMediaIdText">{{ $selectedMedia->url }}</span></dd>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <!-- فرم ویرایش متادیتا -->--}}
{{--                    <form wire:submit.prevent="updateMedia" class="space-y-4 pt-4 border-t">--}}
{{--                        <div>--}}
{{--                            <label for="media-title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">عنوان--}}
{{--                                (Title)</label>--}}
{{--                            <input type="text" id="media-title" wire:model.defer="title"--}}
{{--                                   class="mt-1 block w-full py-2 px-1.5 rounded-md  shadow-sm bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none">--}}
{{--                            @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}

{{--                        <div>--}}
{{--                            <label for="media-description"--}}
{{--                                   class="block text-sm font-medium text-gray-700 dark:text-gray-300">توضیحات--}}
{{--                                (Description)</label>--}}
{{--                            <textarea id="media-description" wire:model.defer="description" rows="3"--}}
{{--                                      class="mt-1 block w-full py-2 px-1.5 rounded-md bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none"></textarea>--}}
{{--                            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}

{{--                        <button type="submit"--}}
{{--                                class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150"--}}
{{--                                wire:loading.attr="disabled" wire:target="updateMedia">--}}
{{--                            <span wire:loading.remove wire:target="updateMedia">ذخیره تغییرات</span>--}}
{{--                            <span wire:loading wire:target="updateMedia">در حال ذخیره...</span>--}}
{{--                        </button>--}}
{{--                    </form>--}}

{{--                    <!-- دکمه حذف -->--}}
{{--                    <button--}}
{{--                        --}}{{--                        wire:click.prevent="openDeleteModal"--}}
{{--                        x-on:click="$dispatch('show-delete-modal')"--}}
{{--                        class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150">--}}
{{--                        <span>حذف رسانه</span>--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            @else--}}
{{--                <div class="p-4 text-center text-gray-500 pt-20">--}}
{{--                    <p>فایلی انتخاب نشده است.</p>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- مودال‌های جدید -->--}}

{{--    <!-- مودال بازیابی از سطل زباله -->--}}
{{--    <div x-show="showRestoreModal" x-cloak--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="opacity-0"--}}
{{--         x-transition:enter-end="opacity-100"--}}
{{--         x-transition:leave="transition ease-in duration-200"--}}
{{--         x-transition:leave-start="opacity-100"--}}
{{--         x-transition:leave-end="opacity-0"--}}
{{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

{{--        <div x-show="showRestoreModal"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 scale-95"--}}
{{--             x-transition:enter-end="opacity-100 scale-100"--}}
{{--             x-transition:leave="transition ease-in duration-200"--}}
{{--             x-transition:leave-start="opacity-100 scale-100"--}}
{{--             x-transition:leave-end="opacity-0 scale-95"--}}
{{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md">--}}

{{--            <div class="flex items-center gap-x-1.5">--}}
{{--                <div class="p-2 bg-green-100 rounded-full flex-shrink-0">--}}
{{--                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                         xmlns="http://www.w3.org/2000/svg">--}}
{{--                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                              d="M5 13l4 4L19 7"></path>--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--                <h3 class="text-lg leading-6 font-bold text-green-600 dark:text-green-400">--}}
{{--                    بازیابی {{ count($selectedMediaIds) }} فایل--}}
{{--                </h3>--}}
{{--            </div>--}}

{{--            <div class="mt-3 mr-4">--}}
{{--                <p class="text-sm text-gray-700 dark:text-gray-300">--}}
{{--                    آیا می‌خواهید «{{ count($selectedMediaIds) }}» فایل انتخاب شده را بازیابی کنید؟--}}
{{--                </p>--}}
{{--            </div>--}}

{{--            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
{{--                <button x-on:click="showRestoreModal = false; document.body.style.overflow = 'auto';"--}}
{{--                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
{{--                    لغو--}}
{{--                </button>--}}
{{--                <button wire:click="restoreSelectedFromTrash"--}}
{{--                        class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition duration-150 cursor-pointer">--}}
{{--                    بازیابی--}}
{{--                </button>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- مودال حذف دائمی -->--}}
{{--    <div x-show="showForceDeleteModal" x-cloak--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="opacity-0"--}}
{{--         x-transition:enter-end="opacity-100"--}}
{{--         x-transition:leave="transition ease-in duration-200"--}}
{{--         x-transition:leave-start="opacity-100"--}}
{{--         x-transition:leave-end="opacity-0"--}}
{{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

{{--        <div x-show="showForceDeleteModal"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 scale-95"--}}
{{--             x-transition:enter-end="opacity-100 scale-100"--}}
{{--             x-transition:leave="transition ease-in duration-200"--}}
{{--             x-transition:leave-start="opacity-100 scale-100"--}}
{{--             x-transition:leave-end="opacity-0 scale-95"--}}
{{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md">--}}

{{--            <div class="flex items-center gap-x-1.5">--}}
{{--                <div class="p-2 bg-red-100 rounded-full flex-shrink-0">--}}
{{--                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                         xmlns="http://www.w3.org/2000/svg">--}}
{{--                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--                <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">--}}
{{--                    حذف دائمی {{ count($selectedMediaIds) }} فایل--}}
{{--                </h3>--}}
{{--            </div>--}}

{{--            <div class="mt-3 mr-4">--}}
{{--                <p class="text-sm text-gray-700 dark:text-gray-300">--}}
{{--                    ⚠️ این عمل غیرقابل بازگشت است!<br>--}}
{{--                    {{ count($selectedMediaIds) }} فایل به طور کامل و دائمی حذف خواهند شد.--}}
{{--                </p>--}}
{{--            </div>--}}

{{--            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
{{--                <button x-on:click="showForceDeleteModal = false; document.body.style.overflow = 'auto';"--}}
{{--                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
{{--                    لغو--}}
{{--                </button>--}}
{{--                <button wire:click="forceDeleteSelected"--}}
{{--                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 cursor-pointer">--}}
{{--                    حذف دائمی--}}
{{--                </button>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- مودال خالی کردن سطل زباله -->--}}
{{--    <div x-show="showEmptyTrashModal" x-cloak--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="opacity-0"--}}
{{--         x-transition:enter-end="opacity-100"--}}
{{--         x-transition:leave="transition ease-in duration-200"--}}
{{--         x-transition:leave-start="opacity-100"--}}
{{--         x-transition:leave-end="opacity-0"--}}
{{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

{{--        <div x-show="showEmptyTrashModal"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 scale-95"--}}
{{--             x-transition:enter-end="opacity-100 scale-100"--}}
{{--             x-transition:leave="transition ease-in duration-200"--}}
{{--             x-transition:leave-start="opacity-100 scale-100"--}}
{{--             x-transition:leave-end="opacity-0 scale-95"--}}
{{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md">--}}

{{--            <div class="flex items-center gap-x-1.5">--}}
{{--                <div class="p-2 bg-red-100 rounded-full flex-shrink-0">--}}
{{--                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                         xmlns="http://www.w3.org/2000/svg">--}}
{{--                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--                <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">--}}
{{--                    خالی کردن سطل زباله--}}
{{--                </h3>--}}
{{--            </div>--}}

{{--            <div class="mt-3 mr-4">--}}
{{--                <p class="text-sm text-gray-700 dark:text-gray-300">--}}
{{--                    ⚠️ همه فایل‌های موجود در سطل زباله حذف دائمی خواهند شد.<br>--}}
{{--                    این عمل غیرقابل بازگشت است!--}}
{{--                </p>--}}
{{--            </div>--}}

{{--            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
{{--                <button x-on:click="showEmptyTrashModal = false; document.body.style.overflow = 'auto';"--}}
{{--                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
{{--                    لغو--}}
{{--                </button>--}}
{{--                <button wire:click="emptyTrash"--}}
{{--                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 cursor-pointer">--}}
{{--                    خالی کردن سطل زباله--}}
{{--                </button>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    --}}{{--     مودال حذف (با کنترل اسکرول) --}}
{{--    <div x-show="showDeleteSelectedModal" x-cloak--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="opacity-0"--}}
{{--         x-transition:enter-end="opacity-100"--}}
{{--         x-transition:leave="transition ease-in duration-200"--}}
{{--         x-transition:leave-start="opacity-100"--}}
{{--         x-transition:leave-end="opacity-0"--}}
{{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

{{--        <div x-show="showDeleteSelectedModal"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 scale-95"--}}
{{--             x-transition:enter-end="opacity-100 scale-100"--}}
{{--             x-transition:leave="transition ease-in duration-200"--}}
{{--             x-transition:leave-start="opacity-100 scale-100"--}}
{{--             x-transition:leave-end="opacity-0 scale-95"--}}
{{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl--}}
{{--                    max-w-xs w-full sm:max-w-md--}}
{{--                    flex flex-col transform transition-all duration-300">--}}

{{--            <div wire:loading wire:target="openDeleteSelectedModal" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">--}}
{{--                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                     viewBox="0 0 24 24">--}}
{{--                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                    <path class="opacity-75" fill="currentColor"--}}
{{--                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--            <div wire:loading.remove wire:target="openDeleteSelectedModal" class="w-full">--}}
{{--                ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی--}}
{{--                <div class="flex flex-col">--}}
{{--                    ردیف ۱: آیکون و عنوان--}}
{{--                    <div class="flex items-center gap-x-1.5">--}}
{{--                        <!-- آیکون هشدار -->--}}
{{--                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">--}}
{{--                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                                 xmlns="http://www.w3.org/2000/svg">--}}
{{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>--}}
{{--                            </svg>--}}
{{--                        </div>--}}

{{--                        <!-- عنوان (h3) -->--}}
{{--                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف <span--}}
{{--                                class="text-indigo-600 dark:text-indigo-400">{{ count($selectedMediaIds) }}</span> فایل</h3>--}}
{{--                    </div>--}}

{{--                    ردیف ۲: متن اصلی (با تورفتگی برای تراز)--}}
{{--                    <div class="mt-3 mr-4">--}}
{{--                        <p class="text-sm text-gray-700 dark:text-gray-300">--}}
{{--                            آیا مطمئن هستید که می‌خواهید «<span--}}
{{--                                class="text-red-600 dark:text-red-400 font-medium">{{ count($selectedMediaIds) }}</span> »--}}
{{--                            فایل را حذف کنید؟ این عمل غیرقابل بازگشت است.--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- فوتر و دکمه‌ها (بدون absolute) -->--}}
{{--                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
{{--                    <button x-on:click="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
{{--                        لغو--}}
{{--                    </button>--}}
{{--                    <button wire:click="deleteSelectedMedia"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">--}}
{{--                        حذف فایل--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    --}}{{--     مودال حذف (با کنترل اسکرول) --}}
{{--    <div x-show="showDeleteModal" x-cloak--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="opacity-0"--}}
{{--         x-transition:enter-end="opacity-100"--}}
{{--         x-transition:leave="transition ease-in duration-200"--}}
{{--         x-transition:leave-start="opacity-100"--}}
{{--         x-transition:leave-end="opacity-0"--}}
{{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

{{--        <div x-show="showDeleteModal"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 scale-95"--}}
{{--             x-transition:enter-end="opacity-100 scale-100"--}}
{{--             x-transition:leave="transition ease-in duration-200"--}}
{{--             x-transition:leave-start="opacity-100 scale-100"--}}
{{--             x-transition:leave-end="opacity-0 scale-95"--}}
{{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl--}}
{{--                    max-w-xs w-full sm:max-w-md--}}
{{--                    flex flex-col transform transition-all duration-300">--}}

{{--            <div wire:loading wire:target="openDeleteModal" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">--}}
{{--                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                     viewBox="0 0 24 24">--}}
{{--                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                    <path class="opacity-75" fill="currentColor"--}}
{{--                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--            <div wire:loading.remove wire:target="openDeleteModal" class="w-full">--}}
{{--                ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی--}}
{{--                <div class="flex flex-col">--}}
{{--                    ردیف ۱: آیکون و عنوان--}}
{{--                    <div class="flex items-center gap-x-1.5">--}}
{{--                        <!-- آیکون هشدار -->--}}
{{--                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">--}}
{{--                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                                 xmlns="http://www.w3.org/2000/svg">--}}
{{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>--}}
{{--                            </svg>--}}
{{--                        </div>--}}

{{--                        <!-- عنوان (h3) -->--}}
{{--                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف فایل</h3>--}}
{{--                    </div>--}}

{{--                    ردیف ۲: متن اصلی (با تورفتگی برای تراز)--}}
{{--                    <div class="mt-3 mr-4">--}}
{{--                        <p class="text-sm text-gray-700 dark:text-gray-300">--}}
{{--                            آیا مطمئنید می‌خواهید این فایل را حذف کنید؟ این عمل غیرقابل بازگشت است و فایل فیزیکی نیز حذف خواهد شد.--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- فوتر و دکمه‌ها (بدون absolute) -->--}}
{{--                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
{{--                    <button x-on:click="showDeleteModal = false; document.body.style.overflow = 'auto';"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
{{--                        لغو--}}
{{--                    </button>--}}
{{--                    <button wire:click="deleteMedia"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">--}}
{{--                        حذف فایل--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--</div>--}}




{{--<div--}}
{{--    class="flex h-[79vh] bg-gray-50 dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 overflow-hidden relative"--}}
{{--    x-data="{ sidebarOpen: @entangle('sidebarOpen'), showDeleteSelectedModal: false, showDeleteModal: false, }"  حذف .defer برای به روزرسانی فوری از سرور --}}
{{--    x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"--}}
{{--    x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';"--}}
{{--    x-on:show-delete-selected-modal.window="showDeleteSelectedModal = true; document.body.style.overflow = 'hidden';"--}}
{{--    x-on:close-delete-selected-modal.window="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"--}}
{{-->--}}
{{--    <!-- ستون اصلی (محتوای تب‌ها) -->--}}
{{--    <div class="flex-1 flex flex-col transition-all duration-300"--}}
{{--                 :class="{ 'pr-96': sidebarOpen }"--}}
{{--    >--}}


{{--        <!-- پیام‌های موفقیت آمیز -->--}}
{{--        <div x-data="{ show: false, message: '' }"--}}
{{--             x-cloak--}}
{{--             x-on:message.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 3000)"--}}
{{--             x-show="show"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 translate-y-full"--}}
{{--             x-transition:enter-end="opacity-100 translate-y-0"--}}
{{--             x-transition:leave="transition ease-in duration-300"--}}
{{--             x-transition:leave-start="opacity-100 translate-y-0"--}}
{{--             x-transition:leave-end="opacity-0 translate-y-full"--}}
{{--             class="fixed bottom-4 left-4 z-[60] p-4 bg-green-500 text-white rounded-lg shadow-xl"--}}
{{--        >--}}
{{--            <p x-text="message"></p>--}}
{{--        </div>--}}

{{--        <div class="pt-1 px-6 pb-0">--}}
{{--            <!-- نوار تب‌ها -->--}}
{{--            <div class="border-b border-gray-300 mb-6 flex justify-between items-end">--}}
{{--                <nav class="-mb-px flex space-x-8" aria-label="Tabs">--}}
{{--                    <a href="#" wire:click.prevent="$set('activeTab', 'library')"--}}
{{--                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200--}}
{{--                       @if ($activeTab === 'library') border-indigo-600 text-indigo-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"--}}
{{--                    >--}}
{{--                        کتابخانه رسانه--}}
{{--                    </a>--}}
{{--                    <a href="#" wire:click.prevent="$set('activeTab', 'upload')"--}}
{{--                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200--}}
{{--                       @if ($activeTab === 'upload') border-indigo-600 text-indigo-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"--}}
{{--                    >--}}
{{--                        آپلود فایل جدید--}}
{{--                    </a>--}}
{{--                </nav>--}}
{{--            </div>--}}

{{--            @if ($activeTab === 'library')--}}
{{--                <!-- نوار جستجو -->--}}

{{--                @if (count($selectedMediaIds) > 0)--}}
{{--                    <div class="mb-4 flex items-center justify-between bg-red-50 border border-red-300 p-3 rounded-md">--}}
{{--                        <p class="text-sm text-red-700">--}}
{{--                            {{ count($selectedMediaIds) }} فایل انتخاب شده است.--}}
{{--                        </p>--}}
{{--                        <div>--}}
{{--                            <button--}}
{{--                                wire:click="clearSelection"--}}
{{--                                class="ml-2 px-3 py-1 border border-gray-400 text-gray-700 text-sm rounded hover:bg-gray-100 cursor-pointer"--}}
{{--                            >--}}
{{--                                لغو انتخاب همه--}}
{{--                            </button>--}}
{{--                            <button--}}
{{--                                wire:click.prevent="openDeleteSelectedModal"--}}
{{--                                x-on:click="$dispatch('show-delete-selected-modal')"--}}
{{--                                class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition cursor-pointer"--}}
{{--                            >--}}
{{--                                حذف انتخاب‌شده‌ها--}}
{{--                            </button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @else--}}
{{--                    <div class="mb-6">--}}
{{--                        <input type="text" wire:model.lazy="search"--}}
{{--                               wire:keydown.enter="applySearch"--}}
{{--                               wire:keyup="checkEmptySearch"--}}
{{--                               placeholder="جستجو بر اساس نام فایل یا عنوان..."--}}
{{--                               class="w-full rounded-md text-gray-700 dark:text-gray-200 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5">--}}
{{--                    </div>--}}
{{--                @endif--}}
{{--            @endif--}}

{{--        </div>--}}

{{--        <div class="p-6 pt-2.5 flex-1 overflow-y-auto">--}}
{{--            <!-- محتوای تب کتابخانه -->--}}
{{--            @if ($activeTab === 'library')--}}
{{--                <!-- نوار جستجو -->--}}
{{--                <!-- بارگذاری محتوا (با اسپینر) -->--}}
{{--                 حذف .delay برای جلوگیری از ماندن اسپینر در صورت وقوع خطای سرور یا قطع شدن ارتباط --}}
{{--                <div wire:loading.class="opacity-50"--}}
{{--                     wire:target="search, selectMedia, deleteMedia, updateMedia, $set('activeTab')">--}}
{{--                    <div wire:loading.flex--}}
{{--                         wire:target="search, selectMedia, deleteMedia, updateMedia, $set('activeTab')"--}}
{{--                         class="absolute inset-0 z-10 bg-white/70 items-center justify-center">--}}
{{--                        <svg class="animate-spin h-10 w-10 text-indigo-600" xmlns="http://www.w3.org/2000/svg"--}}
{{--                             fill="none" viewBox="0 0 24 24">--}}
{{--                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                    stroke-width="4"></circle>--}}
{{--                            <path class="opacity-75" fill="currentColor"--}}
{{--                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                        </svg>--}}
{{--                    </div>--}}

{{--                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-4">--}}
{{--                        @forelse ($files as $file)--}}
{{--                            @php--}}
{{--                                $is_selected_multiselect = in_array($file->id, $selectedMediaIds);--}}
{{--                                $is_selected_single = $selectedMedia?->id === $file->id;--}}
{{--                            @endphp--}}

{{--                            <div--}}
{{--                                class="relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2"--}}

{{--                                 کلاس‌ها بر اساس وضعیت انتخاب (قرمز برای چندگانه، آبی برای تکی) --}}
{{--                                :class="{--}}
{{--                                // استایل انتخاب چندگانه (قرمز) - اگر در لیست انتخاب چندگانه باشد--}}
{{--                                'border-red-600 ring-4 ring-red-200 shadow-2xl scale-[1.03]': @js($is_selected_multiselect),--}}

{{--                                // استایل انتخاب تکی (آبی) - اگر فقط به صورت تکی (برای سایدبار) انتخاب شده باشد و نه چندگانه--}}
{{--                                'border-indigo-500 ring-4 ring-indigo-200': @js($is_selected_single) && !@js($is_selected_multiselect),--}}

{{--                                // استایل پیش‌فرض--}}
{{--                                'border-transparent hover:shadow-xl': !@js($is_selected_single) && !@js($is_selected_multiselect)--}}
{{--                            }"--}}
{{--                            >--}}
{{--                                <!-- آیکون انتخاب چندتایی (SVG سفارشی - تغییر به مربع) -->--}}
{{--                                <div--}}
{{--                                    wire:click.stop="toggleMediaSelection({{ $file->id }})"--}}
{{--                                    class="absolute top-3 right-3 z-10 w-7 h-7 rounded-md flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md border-2--}}
{{--                                    {{ $is_selected_multiselect ? 'bg-red-600 border-red-600' : 'bg-white border-gray-300 hover:bg-gray-50' }}"--}}
{{--                                >--}}

{{--                                     آیکون تیک (نمایش در صورت انتخاب چندگانه) - *حذف فوری هنگام بارگذاری* --}}
{{--                                    @if ($is_selected_multiselect)--}}
{{--                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                             class="w-4 h-4 text-white" fill="none" stroke="currentColor"--}}
{{--                                             viewBox="0 0 24 24"--}}
{{--                                             xmlns="http://www.w3.org/2000/svg">--}}
{{--                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"--}}
{{--                                                  d="M5 13l4 4L19 7"></path>--}}
{{--                                        </svg>--}}
{{--                                    @endif--}}

{{--                                     آیکون مثبت (نمایش در صورت عدم انتخاب چندگانه) - *حذف فوری هنگام بارگذاری* --}}
{{--                                    @if (!$is_selected_multiselect)--}}
{{--                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                             class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"--}}
{{--                                             viewBox="0 0 24 24"--}}
{{--                                             xmlns="http://www.w3.org/2000/svg">--}}
{{--                                             آیکون مثبت --}}
{{--                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                                  d="M12 4v16m8-8H4"/>--}}
{{--                                        </svg>--}}
{{--                                    @endif--}}

{{--                                     اسپینر بارگذاری (Wire:Loading - برای رفع مشکل کندی) --}}
{{--                                    <svg wire:loading wire:target="toggleMediaSelection({{ $file->id }})"--}}
{{--                                         class="w-4 h-4 text-red-300 animate-spin" xmlns="http://www.w3.org/2000/svg"--}}
{{--                                         fill="none" viewBox="0 0 24 24">--}}
{{--                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                                stroke-width="4"></circle>--}}
{{--                                        <path class="opacity-75" fill="currentColor"--}}
{{--                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                                    </svg>--}}

{{--                                </div>--}}

{{--                                 کلیک بر روی ناحیه اصلی برای حالت تک-انتخاب (باز شدن سایدبار) --}}
{{--                                <div x-on:click="sidebarOpen = true" wire:click.prevent="selectMedia({{ $file->id }})"--}}
{{--                                     class="cursor-pointer">--}}
{{--                                    <!-- نمایش بندانگشتی -->--}}
{{--                                    <div class="aspect-square flex items-center justify-center p-1">--}}
{{--                                        @if (Str::startsWith($file->mime_type, 'image'))--}}
{{--                                            <img src="{{ $file->url }}" alt="{{ $file->alt_text ?? $file->name }}"--}}
{{--                                                 class="object-cover w-full h-full rounded-lg shadow-inner">--}}
{{--                                        @else--}}
{{--                                            <!-- آیکون برای فایل‌های غیر تصویری -->--}}
{{--                                            <div class="text-gray-400 text-6xl">--}}
{{--                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"--}}
{{--                                                     stroke-width="1.5" stroke="currentColor" class="w-12 h-12">--}}
{{--                                                    <path stroke-linecap="round" stroke-linejoin="round"--}}
{{--                                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>--}}
{{--                                                </svg>--}}
{{--                                            </div>--}}
{{--                                        @endif--}}
{{--                                    </div>--}}
{{--                                    <!-- نام فایل -->--}}
{{--                                    <div--}}
{{--                                        class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">--}}
{{--                                        {{ $file->title ?? $file->name }}--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @empty--}}
{{--                            <div class="col-span-full p-8 text-center text-gray-500 border-dashed border-2 rounded-lg">--}}
{{--                                <p class="font-bold">هیچ رسانه‌ای یافت نشد.</p>--}}
{{--                                @if ($search)--}}
{{--                                    <p>جستجوی شما نتیجه‌ای نداشت.</p>--}}
{{--                                @else--}}
{{--                                    <p>برای شروع به تب "آپلود فایل جدید" بروید.</p>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                        @endforelse--}}
{{--                    </div>--}}

{{--                    @if ($files->hasPages())--}}
{{--                        <div class="mt-8">--}}
{{--                            {{ $files->links() }}--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            <!-- محتوای تب آپلود -->--}}
{{--            @if ($activeTab === 'upload')--}}
{{--                <div class="w-full max-w-2xl mx-auto">--}}
{{--                    <form wire:submit.prevent="saveUploads">--}}
{{--                        <!-- فیلد آپلود فایل -->--}}
{{--                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">انتخاب فایل‌ها--}}
{{--                            (حداکثر ۱۰--}}
{{--                            مگابایت)</label>--}}
{{--                        <input type="file" wire:model="uploads" multiple--}}
{{--                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white p-3 shadow-inner">--}}

{{--                        <!-- نمایش وضعیت آپلود -->--}}
{{--                        <div class="mt-4 space-y-2">--}}
{{--                            @foreach ($uploads as $key => $upload)--}}
{{--                                <div--}}
{{--                                    class="p-3 bg-indigo-100 rounded-md text-sm flex justify-between items-center border border-indigo-200">--}}
{{--                                    <span>{{ $upload->getClientOriginalName() }}</span>--}}
{{--                                    <span class="text-indigo-600 font-medium">آماده آپلود</span>--}}
{{--                                </div>--}}
{{--                            @endforeach--}}
{{--                        </div>--}}

{{--                        @error('uploads.*') <span--}}
{{--                            class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror--}}
{{--                        @error('uploads') <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror--}}

{{--                        <!-- دکمه آپلود -->--}}
{{--                        <button type="submit"--}}
{{--                                class="mt-6 w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50 disabled:pointer-events-none transition duration-150"--}}
{{--                                wire:loading.attr="disabled"--}}
{{--                                wire:target="uploads, saveUploads"--}}
{{--                                @if(empty($uploads)) disabled @endif--}}
{{--                        >--}}
{{--                            <span wire:loading.remove--}}
{{--                                  wire:target="saveUploads">شروع آپلود ({{ count($uploads) }})</span>--}}
{{--                            <span wire:loading wire:target="saveUploads" class="flex items-center">--}}
{{--                                <svg class="animate-spin h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                                     viewBox="0 0 24 24">--}}
{{--                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"--}}
{{--                                            stroke-width="4"></circle>--}}
{{--                                    <path class="opacity-75" fill="currentColor"--}}
{{--                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                                </svg>--}}
{{--                                در حال ذخیره فایل‌ها...--}}
{{--                            </span>--}}
{{--                        </button>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- سایدبار اطلاعات فایل -->--}}
{{--    <div x-cloak x-show="sidebarOpen"--}}
{{--         class="fixed pt-app-header-h inset-y-0 left-0 w-96 bg-white dark:bg-gray-700 border-l border-gray-300 z-50 overflow-y-auto shadow-2xl"--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="-translate-x-full"--}}
{{--         x-transition:enter-end="translate-x-0"--}}
{{--         x-transition:leave="transition ease-in duration-300"--}}
{{--         x-transition:leave-start="translate-x-0"--}}
{{--         x-transition:leave-end="-translate-x-full"--}}
{{--    >--}}

{{--        <div class="sticky top-0 p-4 flex justify-between items-center z-10 bg-white dark:bg-gray-700">--}}
{{--            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-300">جزئیات رسانه</h3>--}}
{{--            <button wire:click="closeSidebar" x-on:click="sidebarOpen = false"--}}
{{--                    class="text-gray-500 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300 cursor-pointer">--}}
{{--                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                     xmlns="http://www.w3.org/2000/svg">--}}
{{--                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                          d="M6 18L18 6M6 6l12 12"></path>--}}
{{--                </svg>--}}
{{--            </button>--}}
{{--        </div>--}}

{{--        <div wire:loading.class="opacity-50" wire:target="selectMedia, updateMedia, deleteMedia" class="relative">--}}
{{--            <div wire:loading.flex wire:target="selectMedia"--}}
{{--                 class="absolute inset-0 z-20 bg-white/90 items-center justify-center">--}}
{{--                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                     viewBox="0 0 24 24">--}}
{{--                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                    <path class="opacity-75" fill="currentColor"--}}
{{--                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--            @if ($selectedMedia)--}}
{{--                <div class="p-4 space-y-6">--}}
{{--                    <!-- پیش‌نمایش فایل -->--}}
{{--                    <div--}}
{{--                        class="w-full bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center shadow-inner">--}}
{{--                        @if (Str::startsWith($selectedMedia->mime_type, 'image'))--}}
{{--                            <img src="{{ $selectedMedia->url }}"--}}
{{--                                 alt="{{ $selectedMedia->alt_text ?? $selectedMedia->name }}"--}}
{{--                                 class="object-contain max-w-full max-h-full">--}}
{{--                        @else--}}
{{--                            <div class="text-gray-400 text-6xl py-10">--}}
{{--                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"--}}
{{--                                     stroke-width="1.5"--}}
{{--                                     stroke="currentColor" class="w-16 h-16">--}}
{{--                                    <path stroke-linecap="round" stroke-linejoin="round"--}}
{{--                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>--}}
{{--                                </svg>--}}
{{--                            </div>--}}
{{--                        @endif--}}
{{--                    </div>--}}

{{--                    <!-- اطلاعات فایل -->--}}
{{--                    <div--}}
{{--                        class="text-sm text-gray-700 space-y-1 border-t pt-4 *:bg-gray-100 *:py-0.5 *:px-1 *:rounded-sm dark:*:bg-gray-800 dark:*:text-gray-300">--}}
{{--                                                <div class="flex justify-between">--}}
{{--                                                    <dt>نام فایل اصلی:</dt>--}}
{{--                                                    <dd class="font-medium text-left max-w-[60%]">{{ $selectedMedia->name }}</dd>--}}
{{--                                                </div>--}}
{{--                        <div class="flex justify-between">--}}
{{--                            <dt>نوع MIME:</dt>--}}
{{--                            <dd class="font-medium">{{ $selectedMedia->mime_type }}</dd>--}}
{{--                        </div>--}}
{{--                        <div class="flex justify-between">--}}
{{--                            <dt>اندازه:</dt>--}}
{{--                            <dd class="font-medium">{{ number_format($selectedMedia->size / 1024, 2) }} KB</dd>--}}
{{--                        </div>--}}
{{--                        <div class="flex justify-between">--}}
{{--                            <dt>تاریخ آپلود:</dt>--}}
{{--                            <dd class="font-medium">{{ $selectedMedia->created_at->format('Y/m/d') }}</dd>--}}
{{--                        </div>--}}
{{--                        <div class="space-y-1 px-1.5! py-1.5!">--}}
{{--                            <dt>نام فایل اصلی:</dt>--}}
{{--                            <dd class="text-xs break-all bg-gray-300 dark:bg-gray-900 dark:text-gray-400 p-2 rounded max-h-24 overflow-y-auto">{{ $selectedMedia->name }}</dd>--}}
{{--                        </div>--}}
{{--                        <div class="space-y-1 px-1.5! py-1.5!">--}}
{{--                            <dt>آدرس URL:</dt>--}}
{{--                            <dd onclick="copyTextById('selectedMediaIdText')"--}}
{{--                                class="text-xs break-all cursor-pointer bg-gray-300 dark:bg-gray-900 dark:text-gray-400 p-2 rounded max-h-24 overflow-y-auto">--}}
{{--                                <span id="selectedMediaIdText">{{ $selectedMedia->url }}</span></dd>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <!-- فرم ویرایش متادیتا -->--}}
{{--                    <form wire:submit.prevent="updateMedia" class="space-y-4 pt-4 border-t">--}}
{{--                        <div>--}}
{{--                            <label for="media-title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">عنوان--}}
{{--                                (Title)</label>--}}
{{--                            <input type="text" id="media-title" wire:model.defer="title"--}}
{{--                                   class="mt-1 block w-full py-2 px-1.5 rounded-md  shadow-sm bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none">--}}
{{--                            @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}

{{--                        <div>--}}
{{--                            <label for="media-description"--}}
{{--                                   class="block text-sm font-medium text-gray-700 dark:text-gray-300">توضیحات--}}
{{--                                (Description)</label>--}}
{{--                            <textarea id="media-description" wire:model.defer="description" rows="3"--}}
{{--                                      class="mt-1 block w-full py-2 px-1.5 rounded-md bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none"></textarea>--}}
{{--                            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}

{{--                        <button type="submit"--}}
{{--                                class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150"--}}
{{--                                wire:loading.attr="disabled" wire:target="updateMedia">--}}
{{--                            <span wire:loading.remove wire:target="updateMedia">ذخیره تغییرات</span>--}}
{{--                            <span wire:loading wire:target="updateMedia">در حال ذخیره...</span>--}}
{{--                        </button>--}}
{{--                    </form>--}}

{{--                    <!-- دکمه حذف -->--}}
{{--                    <button--}}
{{--                        wire:click.prevent="openDeleteModal"--}}
{{--                        x-on:click="$dispatch('show-delete-modal')"--}}
{{--                        class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150">--}}
{{--                        <span>حذف رسانه</span>--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            @else--}}
{{--                <div class="p-4 text-center text-gray-500 pt-20">--}}
{{--                    <p>فایلی انتخاب نشده است.</p>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    --}}
{{--    --}}
{{--     مودال حذف (با کنترل اسکرول) --}}
{{--    <div x-show="showDeleteSelectedModal" x-cloak--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="opacity-0"--}}
{{--         x-transition:enter-end="opacity-100"--}}
{{--         x-transition:leave="transition ease-in duration-200"--}}
{{--         x-transition:leave-start="opacity-100"--}}
{{--         x-transition:leave-end="opacity-0"--}}
{{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

{{--        <div x-show="showDeleteSelectedModal"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 scale-95"--}}
{{--             x-transition:enter-end="opacity-100 scale-100"--}}
{{--             x-transition:leave="transition ease-in duration-200"--}}
{{--             x-transition:leave-start="opacity-100 scale-100"--}}
{{--             x-transition:leave-end="opacity-0 scale-95"--}}
{{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl--}}
{{--                    max-w-xs w-full sm:max-w-md--}}
{{--                    flex flex-col transform transition-all duration-300">--}}

{{--            <div wire:loading wire:target="openDeleteSelectedModal" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">--}}
{{--                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                     viewBox="0 0 24 24">--}}
{{--                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                    <path class="opacity-75" fill="currentColor"--}}
{{--                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--            <div wire:loading.remove wire:target="openDeleteSelectedModal" class="w-full">--}}
{{--                 ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی --}}
{{--                <div class="flex flex-col">--}}
{{--                     ردیف ۱: آیکون و عنوان --}}
{{--                    <div class="flex items-center gap-x-1.5">--}}
{{--                        <!-- آیکون هشدار -->--}}
{{--                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">--}}
{{--                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                                 xmlns="http://www.w3.org/2000/svg">--}}
{{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>--}}
{{--                            </svg>--}}
{{--                        </div>--}}

{{--                        <!-- عنوان (h3) -->--}}
{{--                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف <span--}}
{{--                                class="text-indigo-600 dark:text-indigo-400">{{ count($selectedMediaIds) }}</span> فایل</h3>--}}
{{--                    </div>--}}

{{--                     ردیف ۲: متن اصلی (با تورفتگی برای تراز) --}}
{{--                    <div class="mt-3 mr-4">--}}
{{--                        <p class="text-sm text-gray-700 dark:text-gray-300">--}}
{{--                            آیا مطمئن هستید که می‌خواهید «<span--}}
{{--                                class="text-red-600 dark:text-red-400 font-medium">{{ count($selectedMediaIds) }}</span> »--}}
{{--                            فایل را حذف کنید؟ این عمل غیرقابل بازگشت است.--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- فوتر و دکمه‌ها (بدون absolute) -->--}}
{{--                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
{{--                    <button x-on:click="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
{{--                        لغو--}}
{{--                    </button>--}}
{{--                    <button wire:click="deleteSelectedMedia"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">--}}
{{--                        حذف فایل--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--     مودال حذف (با کنترل اسکرول) --}}
{{--    <div x-show="showDeleteModal" x-cloak--}}
{{--         x-transition:enter="transition ease-out duration-300"--}}
{{--         x-transition:enter-start="opacity-0"--}}
{{--         x-transition:enter-end="opacity-100"--}}
{{--         x-transition:leave="transition ease-in duration-200"--}}
{{--         x-transition:leave-start="opacity-100"--}}
{{--         x-transition:leave-end="opacity-0"--}}
{{--         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">--}}

{{--        <div x-show="showDeleteModal"--}}
{{--             x-transition:enter="transition ease-out duration-300"--}}
{{--             x-transition:enter-start="opacity-0 scale-95"--}}
{{--             x-transition:enter-end="opacity-100 scale-100"--}}
{{--             x-transition:leave="transition ease-in duration-200"--}}
{{--             x-transition:leave-start="opacity-100 scale-100"--}}
{{--             x-transition:leave-end="opacity-0 scale-95"--}}
{{--             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl--}}
{{--                    max-w-xs w-full sm:max-w-md--}}
{{--                    flex flex-col transform transition-all duration-300">--}}

{{--            <div wire:loading wire:target="openDeleteModal" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">--}}
{{--                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
{{--                     viewBox="0 0 24 24">--}}
{{--                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                    <path class="opacity-75" fill="currentColor"--}}
{{--                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--            <div wire:loading.remove wire:target="openDeleteModal" class="w-full">--}}
{{--                 ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی --}}
{{--                <div class="flex flex-col">--}}
{{--                     ردیف ۱: آیکون و عنوان --}}
{{--                    <div class="flex items-center gap-x-1.5">--}}
{{--                        <!-- آیکون هشدار -->--}}
{{--                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">--}}
{{--                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                                 xmlns="http://www.w3.org/2000/svg">--}}
{{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>--}}
{{--                            </svg>--}}
{{--                        </div>--}}

{{--                        <!-- عنوان (h3) -->--}}
{{--                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف فایل</h3>--}}
{{--                    </div>--}}

{{--                     ردیف ۲: متن اصلی (با تورفتگی برای تراز) --}}
{{--                    <div class="mt-3 mr-4">--}}
{{--                        <p class="text-sm text-gray-700 dark:text-gray-300">--}}
{{--                            آیا مطمئنید می‌خواهید این فایل را حذف کنید؟ این عمل غیرقابل بازگشت است و فایل فیزیکی نیز حذف خواهد شد.--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- فوتر و دکمه‌ها (بدون absolute) -->--}}
{{--                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">--}}
{{--                    <button x-on:click="showDeleteModal = false; document.body.style.overflow = 'auto';"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">--}}
{{--                        لغو--}}
{{--                    </button>--}}
{{--                    <button wire:click="deleteMedia"--}}
{{--                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">--}}
{{--                        حذف فایل--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}












<div
    class="flex h-[79vh] bg-gray-50 dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 overflow-hidden relative"
    x-data="{
        sidebarOpen: @entangle('sidebarOpen'),
        showDeleteSelectedModal: false,
        showDeleteModal: false,
        showRestoreModal: false,
        showForceDeleteModal: false,
        showEmptyTrashModal: false
    }"
    x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';"
    x-on:show-delete-selected-modal.window="showDeleteSelectedModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-delete-selected-modal.window="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"
    x-on:show-restore-modal.window="showRestoreModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-restore-modal.window="showRestoreModal = false; document.body.style.overflow = 'auto';"
    x-on:show-force-delete-modal.window="showForceDeleteModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-force-delete-modal.window="showForceDeleteModal = false; document.body.style.overflow = 'auto';"
    x-on:show-empty-trash-modal.window="showEmptyTrashModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-empty-trash-modal.window="showEmptyTrashModal = false; document.body.style.overflow = 'auto';"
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
            <!-- نوار تب‌ها (ویرایش شده) -->
            <div class="border-b border-gray-300 mb-6 flex justify-between items-end">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <a href="#" wire:click.prevent="$set('activeTab', 'library')"
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200
                       @if ($activeTab === 'library') border-indigo-600 text-indigo-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"
                    >
                        کتابخانه رسانه
                    </a>
                    <a href="#" wire:click.prevent="$set('activeTab', 'upload')"
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200
                       @if ($activeTab === 'upload') border-indigo-600 text-indigo-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"
                    >
                        آپلود فایل جدید
                    </a>
                    <a href="#" wire:click.prevent="$set('activeTab', 'trash')"
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200
                       @if ($activeTab === 'trash') border-red-600 text-red-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"
                    >
                        سطل زباله
                        {{-- @php
                            $trashCount = $stats['trashed']['count'] ?? 0;
                        @endphp --}}
                        @if($trashCount > 0)
                            <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                {{ $trashCount }}
                            </span>
                        @endif
                    </a>
                    <a href="#" wire:click.prevent="$set('activeTab', 'stats')"
                       class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200
                       @if ($activeTab === 'stats') border-green-600 text-green-600 @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif"
                    >
                        آمار و گزارش
                    </a>
                </nav>
            </div>

            @if ($activeTab === 'library')
                <!-- نوار جستجو برای تب کتابخانه -->
                @if (count($selectedMediaIds) > 0)
                    <div class="mb-4 flex items-center justify-between bg-red-50 border border-red-300 p-3 rounded-md">
                        <p class="text-sm text-red-700">
                            {{ count($selectedMediaIds) }} فایل انتخاب شده است.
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
                               placeholder="جستجو بر اساس نام فایل یا عنوان..."
                               class="w-full rounded-md text-gray-700 dark:text-gray-200 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5">
                    </div>
                @endif
            @endif

            @if ($activeTab === 'trash')
                <!-- نوار ابزار برای تب سطل زباله -->
                <div class="mb-6 flex justify-between items-center">
                    <div class="flex-1">
                        @if (count($selectedMediaIds) > 0)
                            <div class="flex items-center justify-between bg-yellow-50 border border-yellow-300 p-3 rounded-md">
                                <p class="text-sm text-yellow-700">
                                    {{ count($selectedMediaIds) }} فایل انتخاب شده است.
                                </p>
                                <div class="flex gap-2">
                                    <button
                                        wire:click="clearSelection"
                                        class="px-3 py-1 border border-gray-400 text-gray-700 text-sm rounded hover:bg-gray-100 cursor-pointer"
                                    >
                                        لغو انتخاب همه
                                    </button>
                                    <button
                                        x-on:click="$dispatch('show-restore-modal')"
                                        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded hover:bg-green-700 transition cursor-pointer"
                                    >
                                        بازیابی انتخاب‌شده‌ها
                                    </button>
                                    <button
                                        x-on:click="$dispatch('show-force-delete-modal')"
                                        class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition cursor-pointer"
                                    >
                                        حذف دائمی
                                    </button>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center gap-4">
                                <input type="text" wire:model.lazy="search"
                                       wire:keydown.enter="applySearch"
                                       placeholder="جستجو در سطل زباله..."
                                       class="flex-1 rounded-md text-gray-700 dark:text-gray-200 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5">
                                <button
                                    x-on:click="$dispatch('show-empty-trash-modal')"
                                    class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition cursor-pointer"
                                >
                                    خالی کردن سطل زباله
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

        <div class="p-6 pt-2.5 flex-1 overflow-y-auto">
            <!-- محتوای تب کتابخانه (همان قبلی) -->
            @if ($activeTab === 'library')
                <!-- نوار جستجو -->
                <!-- بارگذاری محتوا (با اسپینر) -->
                {{-- حذف .delay برای جلوگیری از ماندن اسپینر در صورت وقوع خطای سرور یا قطع شدن ارتباط --}}
                <div wire:loading.class="opacity-50"
                     wire:target="search, selectMedia, deleteMedia, updateMedia, $set('activeTab')">
                    <div wire:loading.flex
                         wire:target="search, selectMedia, deleteMedia, updateMedia, $set('activeTab')"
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
                        @forelse ($files as $file)
                            @php
                                $is_selected_multiselect = in_array($file->id, $selectedMediaIds);
                                $is_selected_single = $selectedMedia?->id === $file->id;
                            @endphp

                            <div
                                class="relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2"

                                {{-- کلاس‌ها بر اساس وضعیت انتخاب (قرمز برای چندگانه، آبی برای تکی) --}}
                                :class="{
                                // استایل انتخاب چندگانه (قرمز) - اگر در لیست انتخاب چندگانه باشد
                                'border-red-600 ring-4 ring-red-200 shadow-2xl scale-[1.03]': @js($is_selected_multiselect),

                                // استایل انتخاب تکی (آبی) - اگر فقط به صورت تکی (برای سایدبار) انتخاب شده باشد و نه چندگانه
                                'border-indigo-500 ring-4 ring-indigo-200': @js($is_selected_single) && !@js($is_selected_multiselect),

                                // استایل پیش‌فرض
                                'border-transparent hover:shadow-xl': !@js($is_selected_single) && !@js($is_selected_multiselect)
                            }"
                            >
                                <!-- آیکون انتخاب چندتایی (SVG سفارشی - تغییر به مربع) -->
                                <div
                                    wire:click.stop="toggleMediaSelection({{ $file->id }})"
                                    class="absolute top-3 right-3 z-10 w-7 h-7 rounded-md flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md border-2
                                    {{ $is_selected_multiselect ? 'bg-red-600 border-red-600' : 'bg-white border-gray-300 hover:bg-gray-50' }}"
                                >

                                    {{-- آیکون تیک (نمایش در صورت انتخاب چندگانه) - *حذف فوری هنگام بارگذاری* --}}
                                    @if ($is_selected_multiselect)
                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"
                                             class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                  d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @endif

                                    {{-- آیکون مثبت (نمایش در صورت عدم انتخاب چندگانه) - *حذف فوری هنگام بارگذاری* --}}
                                    @if (!$is_selected_multiselect)
                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"
                                             class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            {{-- آیکون مثبت --}}
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 4v16m8-8H4"/>
                                        </svg>
                                    @endif

                                    {{-- اسپینر بارگذاری (Wire:Loading - برای رفع مشکل کندی) --}}
                                    <svg wire:loading wire:target="toggleMediaSelection({{ $file->id }})"
                                         class="w-4 h-4 text-red-300 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>

                                </div>

                                {{-- کلیک بر روی ناحیه اصلی برای حالت تک-انتخاب (باز شدن سایدبار) --}}
                                <div x-on:click="sidebarOpen = true" wire:click.prevent="selectMedia({{ $file->id }})"
                                     class="cursor-pointer">
                                    <!-- نمایش بندانگشتی -->
                                    <div class="aspect-square flex items-center justify-center p-1">
                                        @if (Str::startsWith($file->mime_type, 'image'))
                                            <img src="{{ $file->url }}" alt="{{ $file->alt_text ?? $file->name }}"
                                                 class="object-cover w-full h-full rounded-lg shadow-inner">
                                        @else
                                            <!-- آیکون برای فایل‌های غیر تصویری -->
                                            <div class="text-gray-400 text-6xl">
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
                                        {{ $file->title ?? $file->name }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full p-8 text-center text-gray-500 border-dashed border-2 rounded-lg">
                                <p class="font-bold">هیچ رسانه‌ای یافت نشد.</p>
                                @if ($search)
                                    <p>جستجوی شما نتیجه‌ای نداشت.</p>
                                @else
                                    <p>برای شروع به تب "آپلود فایل جدید" بروید.</p>
                                @endif
                            </div>
                        @endforelse
                    </div>

                    @if ($files->hasPages())
                        <div class="mt-8">
                            {{ $files->links() }}
                        </div>
                    @endif
                </div>
            @endif

            <!-- محتوای تب آپلود (همان قبلی) -->
            @if ($activeTab === 'upload')
                <div class="w-full max-w-2xl mx-auto">
                    <form wire:submit.prevent="saveUploads">
                        <!-- فیلد آپلود فایل -->
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">انتخاب فایل‌ها
                            (حداکثر ۱۰
                            مگابایت)</label>
                        <input type="file" wire:model="uploads" multiple
                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white p-3 shadow-inner">

                        <!-- نمایش وضعیت آپلود -->
                        <div class="mt-4 space-y-2">
                            @foreach ($uploads as $key => $upload)
                                <div
                                    class="p-3 bg-indigo-100 rounded-md text-sm flex justify-between items-center border border-indigo-200">
                                    <span>{{ $upload->getClientOriginalName() }}</span>
                                    <span class="text-indigo-600 font-medium">آماده آپلود</span>
                                </div>
                            @endforeach
                        </div>

                        @error('uploads.*') <span
                            class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror
                        @error('uploads') <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span> @enderror

                        <!-- دکمه آپلود -->
                        <button type="submit"
                                class="mt-6 w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50 disabled:pointer-events-none transition duration-150"
                                wire:loading.attr="disabled"
                                wire:target="uploads, saveUploads"
                                @if(empty($uploads)) disabled @endif
                        >
                            <span wire:loading.remove
                                  wire:target="saveUploads">شروع آپلود ({{ count($uploads) }})</span>
                            <span wire:loading wire:target="saveUploads" class="flex items-center">
                                <svg class="animate-spin h-5 w-5 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                در حال ذخیره فایل‌ها...
                            </span>
                        </button>
                    </form>
                </div>
            @endif

            <!-- محتوای تب سطل زباله -->
            @if ($activeTab === 'trash')
                <div wire:loading.class="opacity-50" wire:target="search, $set('activeTab')">
                    <div wire:loading.flex wire:target="search, $set('activeTab')"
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
                        @forelse ($files as $file)
                            @php
                                $is_selected = in_array($file->id, $selectedMediaIds);
                                $deleted_at = $file->deleted_at->diffForHumans();
                            @endphp

                            <div
                                class="relative bg-white dark:bg-gray-900 rounded-lg shadow-lg cursor-pointer transition-all duration-300 border-2"
                                :class="{
                                    'border-yellow-500 ring-4 ring-yellow-200 shadow-2xl scale-[1.03]': @js($is_selected),
                                    'border-transparent hover:shadow-xl': !@js($is_selected)
                                }"
                            >
                                <!-- آیکون انتخاب چندتایی -->
                                <div
                                    wire:click.stop="toggleMediaSelection({{ $file->id }})"
                                    class="absolute top-3 right-3 z-10 w-7 h-7 rounded-md flex items-center justify-center transition-all duration-200 cursor-pointer shadow-md border-2
                                    {{ $is_selected ? 'bg-yellow-500 border-yellow-500' : 'bg-white border-gray-300 hover:bg-gray-50' }}"
                                >
                                    @if ($is_selected)
                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"
                                             class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                  d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @endif

                                    @if (!$is_selected)
                                        <svg wire:loading.remove wire:target="toggleMediaSelection({{ $file->id }})"
                                             class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 4v16m8-8H4"/>
                                        </svg>
                                    @endif

                                    <svg wire:loading wire:target="toggleMediaSelection({{ $file->id }})"
                                         class="w-4 h-4 text-yellow-300 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>

                                <!-- بدنه کارت -->
                                <div class="cursor-pointer" x-on:click="sidebarOpen = true" wire:click.prevent="selectMedia({{ $file->id }})">
                                    <!-- نمایش بندانگشتی -->
                                    <div class="aspect-square flex items-center justify-center p-1">
                                        @if (Str::startsWith($file->mime_type, 'image'))
                                            <img src="{{ $file->url }}" alt="{{ $file->alt_text ?? $file->name }}"
                                                 class="object-cover w-full h-full rounded-lg shadow-inner opacity-60">
                                        @else
                                            <div class="text-gray-400 text-6xl opacity-60">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                     stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- اطلاعات فایل -->
                                    <div class="p-px">
                                        <div class="p-2 text-xs text-center truncate bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                                            {{ $file->title ?? $file->name }}
                                        </div>
                                        {{-- <div class="text-xs text-gray-500 text-center">
                                            حذف شده: {{ $deleted_at }}
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full p-8 text-center text-gray-500 border-dashed border-2 rounded-lg">
                                <p class="font-bold">سطل زباله خالی است.</p>
                                <p>هیچ فایل حذف شده‌ای وجود ندارد.</p>
                            </div>
                        @endforelse
                    </div>

                    @if ($files->hasPages())
                        <div class="mt-8">
                            {{ $files->links() }}
                        </div>
                    @endif
                </div>
            @endif

            <!-- محتوای تب آمار و گزارش -->
            @if ($activeTab === 'stats')
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                    <!-- کارت آمار کلی -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">📊 آمار کلی</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 dark:text-gray-300">کل فایل‌ها:</span>
                                <span class="font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ number_format($stats['total']['count'] ?? 0) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 dark:text-gray-300">حجم کل:</span>
                                <span class="font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ $stats['total']['size_formatted'] ?? '0 B' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 dark:text-gray-300">فایل‌های حذف شده:</span>
                                <span class="font-bold text-red-600 dark:text-red-400">
                                    {{ number_format($stats['trashed']['count'] ?? 0) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- کارت توزیع بر اساس نوع -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">📁 توزیع بر اساس نوع</h3>
                        <div class="space-y-3">
                            @foreach($stats['types'] ?? [] as $type => $typeStats)
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600 dark:text-gray-300 capitalize">{{ $type }}:</span>
                                    <div class="flex flex-col items-center text-right">
                                        <div class="font-bold text-indigo-600 dark:text-indigo-400">
                                            {{ number_format($typeStats['count']) }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $typeStats['size_formatted'] }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @if(empty($stats['types']))
                                <p class="text-gray-500 text-center py-4">هنوز فایلی آپلود نشده است.</p>
                            @endif
                        </div>
                    </div>

                    <!-- کارت آمار ماهانه -->
{{--                    <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6 md:col-span-2 lg:col-span-1">--}}
{{--                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">📅 آمار ۶ ماه اخیر</h3>--}}
{{--                        <div class="space-y-3 max-h-60 overflow-y-auto">--}}
{{--                            @foreach(array_reverse($stats['by_month'] ?? []) as $monthStat)--}}
{{--                                <div class="flex justify-between items-center">--}}
{{--                                    <span class="text-gray-600 dark:text-gray-300">--}}
{{--                                        {{ \Carbon\Carbon::createFromFormat('Y-m', $monthStat['month'])->format('F Y') }}--}}
{{--                                    </span>--}}
{{--                                    <span class="font-bold text-green-600 dark:text-green-400">--}}
{{--                                        {{ number_format($monthStat['count']) }} فایل--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            @endforeach--}}
{{--                            @if(empty($stats['by_month']))--}}
{{--                                <p class="text-gray-500 text-center py-4">داده‌ای برای نمایش وجود ندارد.</p>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>
            @endif
        </div>
    </div>

    <div x-cloak x-show="sidebarOpen"
         class="fixed inset-y-0 left-0 w-96 bg-white dark:bg-gray-700 border-l border-gray-300 z-50 overflow-y-auto shadow-2xl"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full">

        <div class="sticky top-0 p-4 pt-5 flex justify-between items-center z-10 bg-white dark:bg-gray-700">
            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-300">جزئیات رسانه</h3>
            <button wire:click="closeSidebar" x-on:click="sidebarOpen = false"
                    class="text-gray-500 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300 cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div wire:loading.class="opacity-50" wire:target="selectMedia, updateMedia, deleteMedia" class="relative">
            <div wire:loading.flex wire:target="selectMedia"
                 class="absolute inset-0 z-20 bg-white/90 items-center justify-center">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            @if ($selectedMedia)
                <div class="p-4 space-y-6">
                    <!-- پیش‌نمایش فایل -->
                    <div
                        class="w-full bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center shadow-inner">
                        @if (Str::startsWith($selectedMedia->mime_type, 'image'))
                            <img src="{{ $selectedMedia->url }}"
                                 alt="{{ $selectedMedia->alt_text ?? $selectedMedia->name }}"
                                 class="object-contain max-w-full max-h-full">
                        @else
                            <div class="text-gray-400 text-6xl py-10">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor" class="w-16 h-16">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.25 10.125H8.25m5.25 0H12c7.87-4.223 9.471-12.015 1.5-17.25-2.028-.853-4.04-1.28-6.108-1.28H6.75A2.25 2.25 0 0 0 4.5 4.5v15c0 1.242.492 2.443 1.35 3.3.858.857 2.059 1.35 3.3 1.35h6.75c1.242 0 2.443-.492 3.3-1.35.857-.858 1.35-2.059 1.35-3.3v-1.5"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <!-- اطلاعات فایل -->
                    <div
                        class="text-sm text-gray-700 space-y-1 border-t pt-4 *:bg-gray-100 *:py-0.5 *:px-1 *:rounded-sm dark:*:bg-gray-800 dark:*:text-gray-300">
                        {{--                        <div class="flex justify-between">--}}
                        {{--                            <dt>نام فایل اصلی:</dt>--}}
                        {{--                            <dd class="font-medium text-left max-w-[60%]">{{ $selectedMedia->name }}</dd>--}}
                        {{--                        </div>--}}
                        <div class="flex justify-between">
                            <dt>نوع MIME:</dt>
                            <dd class="font-medium">{{ $selectedMedia->mime_type }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>اندازه:</dt>
                            <dd class="font-medium">{{ number_format($selectedMedia->size / 1024, 2) }} KB</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>تاریخ آپلود:</dt>
                            <dd class="font-medium">{{ $selectedMedia->created_at->format('Y/m/d') }}</dd>
                        </div>
                        <div class="space-y-1 px-1.5! py-1.5!">
                            <dt>نام فایل اصلی:</dt>
                            <dd class="text-xs break-all bg-gray-300 dark:bg-gray-900 dark:text-gray-400 p-2 rounded max-h-24 overflow-y-auto">{{ $selectedMedia->name }}</dd>
                        </div>
                        <div class="space-y-1 px-1.5! py-1.5!">
                            <dt>آدرس URL:</dt>
                            <dd onclick="copyTextById('selectedMediaIdText')"
                                class="text-xs break-all cursor-pointer bg-gray-300 dark:bg-gray-900 dark:text-gray-400 p-2 rounded max-h-24 overflow-y-auto">
                                <span id="selectedMediaIdText">{{ $selectedMedia->url }}</span></dd>
                        </div>
                    </div>

                    <!-- فرم ویرایش متادیتا -->
                    <form wire:submit.prevent="updateMedia" class="space-y-4 pt-4 border-t">
                        <div>
                            <label for="media-title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">عنوان
                                (Title)</label>
                            <input type="text" id="media-title" wire:model.defer="title"
                                   class="mt-1 block w-full py-2 px-1.5 rounded-md  shadow-sm bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none">
                            @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="media-description"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-300">توضیحات
                                (Description)</label>
                            <textarea id="media-description" wire:model.defer="description" rows="3"
                                      class="mt-1 block w-full py-2 px-1.5 rounded-md bg-gray-300 dark:bg-gray-800 text-gray-700 dark:text-gray-300 sm:text-sm focus:outline-none"></textarea>
                            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit"
                                class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150"
                                wire:loading.attr="disabled" wire:target="updateMedia">
                            <span wire:loading.remove wire:target="updateMedia">ذخیره تغییرات</span>
                            <span wire:loading wire:target="updateMedia">در حال ذخیره...</span>
                        </button>
                    </form>

                    <!-- دکمه حذف -->
                    <button
                        {{--                        wire:click.prevent="openDeleteModal"--}}
                        x-on:click="$dispatch('show-delete-modal')"
                        class="w-full py-2 px-4 cursor-pointer border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150">
                        <span>حذف رسانه</span>
                    </button>
                </div>
            @else
                <div class="p-4 text-center text-gray-500 pt-20">
                    <p>فایلی انتخاب نشده است.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- مودال‌های جدید -->

    <!-- مودال بازیابی از سطل زباله -->
    <div x-show="showRestoreModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showRestoreModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md">

            <div class="flex items-center gap-x-1.5">
                <div class="p-2 bg-green-100 rounded-full flex-shrink-0">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-bold text-green-600 dark:text-green-400">
                    بازیابی {{ count($selectedMediaIds) }} فایل
                </h3>
            </div>

            <div class="mt-3 mr-4">
                <p class="text-sm text-gray-700 dark:text-gray-300">
                    آیا می‌خواهید «{{ count($selectedMediaIds) }}» فایل انتخاب شده را بازیابی کنید؟
                </p>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                <button x-on:click="showRestoreModal = false; document.body.style.overflow = 'auto';"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                    لغو
                </button>
                <button wire:click="restoreSelectedFromTrash"
                        class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition duration-150 cursor-pointer">
                    بازیابی
                </button>
            </div>
        </div>
    </div>

    <!-- مودال حذف دائمی -->
    <div x-show="showForceDeleteModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showForceDeleteModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md">

            <div class="flex items-center gap-x-1.5">
                <div class="p-2 bg-red-100 rounded-full flex-shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">
                    حذف دائمی {{ count($selectedMediaIds) }} فایل
                </h3>
            </div>

            <div class="mt-3 mr-4">
                <p class="text-sm text-gray-700 dark:text-gray-300">
                    ⚠️ این عمل غیرقابل بازگشت است!<br>
                    {{ count($selectedMediaIds) }} فایل به طور کامل و دائمی حذف خواهند شد.
                </p>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                <button x-on:click="showForceDeleteModal = false; document.body.style.overflow = 'auto';"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                    لغو
                </button>
                <button wire:click="forceDeleteSelected"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 cursor-pointer">
                    حذف دائمی
                </button>
            </div>
        </div>
    </div>

    <!-- مودال خالی کردن سطل زباله -->
    <div x-show="showEmptyTrashModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showEmptyTrashModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md">

            <div class="flex items-center gap-x-1.5">
                <div class="p-2 bg-red-100 rounded-full flex-shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">
                    خالی کردن سطل زباله
                </h3>
            </div>

            <div class="mt-3 mr-4">
                <p class="text-sm text-gray-700 dark:text-gray-300">
                    ⚠️ همه فایل‌های موجود در سطل زباله حذف دائمی خواهند شد.<br>
                    این عمل غیرقابل بازگشت است!
                </p>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                <button x-on:click="showEmptyTrashModal = false; document.body.style.overflow = 'auto';"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                    لغو
                </button>
                <button wire:click="emptyTrash"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 cursor-pointer">
                    خالی کردن سطل زباله
                </button>
            </div>
        </div>
    </div>

    {{--     مودال حذف (با کنترل اسکرول) --}}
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
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl
                    max-w-xs w-full sm:max-w-md
                    flex flex-col transform transition-all duration-300">

            <div wire:loading wire:target="openDeleteSelectedModal" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <div wire:loading.remove wire:target="openDeleteSelectedModal" class="w-full">
                {{-- ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی --}}
                <div class="flex flex-col">
                    {{-- ردیف ۱: آیکون و عنوان --}}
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
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف <span
                                class="text-indigo-600 dark:text-indigo-400">{{ count($selectedMediaIds) }}</span> فایل</h3>
                    </div>

                    {{-- ردیف ۲: متن اصلی (با تورفتگی برای تراز) --}}
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می‌خواهید «<span
                                class="text-red-600 dark:text-red-400 font-medium">{{ count($selectedMediaIds) }}</span> »
                            فایل را حذف کنید؟ این عمل غیرقابل بازگشت است.
                        </p>
                    </div>
                </div>

                <!-- فوتر و دکمه‌ها (بدون absolute) -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showDeleteSelectedModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="deleteSelectedMedia"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        حذف فایل
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{--     مودال حذف (با کنترل اسکرول) --}}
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
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl
                    max-w-xs w-full sm:max-w-md
                    flex flex-col transform transition-all duration-300">

            <div wire:loading wire:target="openDeleteModal" class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <div wire:loading.remove wire:target="openDeleteModal" class="w-full">
                {{-- ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی --}}
                <div class="flex flex-col">
                    {{-- ردیف ۱: آیکون و عنوان --}}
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
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف فایل</h3>
                    </div>

                    {{-- ردیف ۲: متن اصلی (با تورفتگی برای تراز) --}}
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئنید می‌خواهید این فایل را حذف کنید؟ این عمل غیرقابل بازگشت است و فایل فیزیکی نیز حذف خواهد شد.
                        </p>
                    </div>
                </div>

                <!-- فوتر و دکمه‌ها (بدون absolute) -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showDeleteModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="deleteMedia"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        حذف فایل
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
