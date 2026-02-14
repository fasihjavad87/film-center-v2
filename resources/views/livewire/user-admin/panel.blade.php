<div>
    <span>Content</span>

    {{-- <div x-data="{ modal: false }">
        <!-- دکمه -->
        <button @click="modal = true"
            class="group relative px-5 py-2.5 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg overflow-hidden transition-all hover:shadow-lg">
            <span class="relative z-10">باز کردن مودال</span>
            <div
                class="absolute inset-0 bg-gradient-to-r from-purple-600 to-blue-500 opacity-0 group-hover:opacity-100 transition-opacity">
            </div>
        </button>

        <!-- کل مودال با انیمیشن روی container اصلی -->
        <div x-show="modal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 backdrop-blur-none" x-transition:enter-end="opacity-100 backdrop-blur-sm"
            x-transition:leave="transition ease-in duration-200 backdrop-blur-sm"
            x-transition:leave-start="opacity-100 backdrop-blur-sm"
            x-transition:leave-end="opacity-0 backdrop-blur-none" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <!-- Backdrop بدون انیمیشن جداگانه -->
            <div @click="modal = false" class="absolute inset-0 backdrop-blur-sm bg-black/50"></div>

            <!-- مودال با انیمیشن translate-y -->
            <div x-show="modal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200 dark:border-gray-700">

                <!-- هدر -->
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">موفقیت‌آمیز</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">عملیات با موفقیت انجام شد</p>
                            </div>
                        </div>
                        <button @click="modal = false"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition">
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
                        🎉 تبریک! مودال شما به زیبایی کار می‌کند.
                        این یک طراحی مدرن و ریسپانسیو است که روی همه دستگاه‌ها عالی به نظر می‌رسد.
                    </p>

                    <div
                        class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-100 dark:border-blue-800">
                        <p class="text-sm text-blue-700 dark:text-blue-300">
                            💡 نکته: می‌توانید هر نوع محتوایی در این مودال قرار دهید.
                        </p>
                    </div>
                </div>

                <!-- دکمه‌های عمل -->
                <div class="p-6 pt-4 flex gap-3">
                    <button @click="modal = false"
                        class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        بستن
                    </button>
                    <button @click="modal = false; alert('عملیات انجام شد!')"
                        class="flex-1 py-3 px-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all">
                        ادامه
                    </button>
                </div>
            </div>
        </div>
    </div> --}}


    <div x-data="{
        modal: false,
        confirmationModal: false,
        showConfirmation() {
            // اول مودال اول رو ببند
            this.modal = false;
    
            // کمی تأخیر برای انیمیشن بسته شدن
            setTimeout(() => {
                // حالا مودال تایید رو باز کن
                this.confirmationModal = true;
            }, 300); // مدت انیمیشن بسته شدن + کمی تأخیر
        }
    }">
        <!-- دکمه اصلی -->
        <button @click="modal = true"
            class="group relative px-5 py-2.5 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg overflow-hidden transition-all hover:shadow-lg">
            <span class="relative z-10">باز کردن مودال</span>
            <div
                class="absolute inset-0 bg-gradient-to-r from-purple-600 to-blue-500 opacity-0 group-hover:opacity-100 transition-opacity">
            </div>
        </button>

        <!-- ==================== مودال اول ==================== -->
        <div x-show="modal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <!-- Backdrop -->
            <div @click="modal = false" class="absolute inset-0 bg-black/50"></div>

            <!-- محتوای مودال -->
            <div x-show="modal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200 dark:border-gray-700">

                <!-- هدر -->
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">موفقیت‌آمیز</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">عملیات با موفقیت انجام شد</p>
                            </div>
                        </div>
                        <button @click="modal = false"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition">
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
                        🎉 تبریک! مودال شما به زیبایی کار می‌کند.
                        این یک طراحی مدرن و ریسپانسیو است که روی همه دستگاه‌ها عالی به نظر می‌رسد.
                    </p>

                    <div
                        class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-100 dark:border-blue-800">
                        <p class="text-sm text-blue-700 dark:text-blue-300">
                            💡 نکته: می‌توانید هر نوع محتوایی در این مودال قرار دهید.
                        </p>
                    </div>
                </div>

                <!-- دکمه‌های عمل -->
                <div class="p-6 pt-4 flex gap-3">
                    <button @click="modal = false"
                        class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        بستن
                    </button>
                    <button @click="showConfirmation()"
                        class="flex-1 py-3 px-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all">
                        ادامه
                    </button>
                </div>
            </div>
        </div>

        <!-- ==================== مودال تایید ==================== -->
        <div x-show="confirmationModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <!-- Backdrop -->
            <div @click="confirmationModal = false" class="absolute inset-0 bg-black/50"></div>

            <!-- محتوای مودال تایید -->
            <div x-show="confirmationModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative mt-12 bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200 dark:border-gray-700">

                <!-- هدر با استایل موفقیت -->
                <div class="p-6 border-b border-emerald-200 dark:border-emerald-800">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">تأیید موفقیت‌آمیز</h3>
                                <p class="text-sm text-emerald-600 dark:text-emerald-400">عملیات با موفقیت انجام شد</p>
                            </div>
                        </div>
                        <button @click="confirmationModal = false"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- محتوا -->
                <div class="p-6 max-h-[305px] overflow-y-auto flex flex-col gap-5">
                    <div class="text-center">
                        <!-- آیکون تأیید -->
                        <div
                            class="mx-auto w-16 h-16 flex items-center justify-center bg-emerald-100 dark:bg-emerald-900/30 rounded-full mb-4">
                            <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>

                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">تبریک! 🎉</h4>
                        <p class="text-gray-700 dark:text-gray-300 mb-4">
                            عملیات شما با موفقیت انجام شد.
                            <span class="font-bold text-emerald-600 dark:text-emerald-400">همه چیز عالی پیش رفت!</span>
                        </p>

                        <div
                            class="mt-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg border border-emerald-100 dark:border-emerald-800">
                            <p class="text-sm text-emerald-700 dark:text-emerald-300">
                                ✅ عملیات تکمیل شد<br>
                                ✅ داده‌ها ذخیره شدند<br>
                                ✅ همه تنظیمات اعمال شد
                            </p>
                        </div>
                    </div>
                </div>

                <!-- دکمه‌های عمل -->
                <div class="p-6 pt-4 flex gap-3">
                    <button @click="confirmationModal = false"
                        class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer transition duration-200">
                        فهمیدم
                    </button>
                    <button @click="confirmationModal = false"
                        class="flex-1 py-3 px-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white rounded-lg hover:shadow-lg transition duration-200 hover:from-emerald-600 hover:to-green-700 cursor-pointer">
                        ادامه کار
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
