<div class="" x-data="{
    showDeleteModal: false,
    showRestoreModal: false,
}" {{-- Global dispatch listeners برای مودال حذف (با جلوگیری از پرش) --}}
    x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';"
    x-on:show-restore-modal.window="showRestoreModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-restore-modal.window="showRestoreModal = false; document.body.style.overflow = 'auto';">
    <div class="card">
        <h2 class="text-xl font-normal py-3 px-3.5">کاربران حذف شده</h2>
        <div class="card-body">

            <div class="search">
                <label class="label-search">عنوان جستجو</label>
                <div class="sm:w-4/5">
                    <input type="text" dir="rtl" class="input-search" wire:model.live.debounce.300ms="search">
                </div>
            </div>

            <div class="overflow-x-auto">
                <div class="parent-table w-max md:w-full overflow-auto md:overflow-hidden" wire:key="user-list-table">
                    <table class="box-table">
                        <thead class="table-head">
                            <tr>
                                <th>عکس</th>
                                <th>نام و نام خانوادگی</th>
                                <th>ایمیل</th>
                                <th>تاریخ حذف</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($trashedUsers as $user)
                                <tr class="table-item">
                                    <td>
                                        <div class="flex justify-center">
                                            @if ($user->avatar)
                                                <div class="flex justify-center">
                                                    <img src="{{ asset('uploads/' . $user->avatar) }}" alt="image"
                                                        class="table-avatar">
                                                </div>
                                            @else
                                                <img src="{{ asset('Auth/images/user.svg') }}" alt="avatar-user"
                                                    class="table-avatar">
                                            @endif
                                        </div>
                                    </td>
                                    <td><span class="font-normal">{{ $user->name }}</span></td>
                                    <td><span class="font-normal">{{ $user->email }}</span></td>
                                    <td>
                                        <span
                                            class="font-normal">{{ \Hekmatinasser\Verta\Verta::instance($user->deleted_at)->format('Y/m/d') }}</span>
                                    </td>
                                    <td class="flex justify-center items-end gap-x-2.5">
                                        @if (auth()->user()->isAdmin('delete-user'))
                                            <a href="#"
                                                wire:click.prevent="openRestoreModal({{ $user->id }} , '{{ $user->name }}')"
                                                class="text-blue-400 hover:text-blue-500">
                                                <svg class="w-6 h-6 fill-transparent">
                                                    <use xlink:href="#icon-restart"></use>
                                                </svg>
                                            </a>
                                        @endif
                                        @if (auth()->user()->isAdmin('delete-user'))
                                            <a href="#"
                                                wire:click.prevent="openForceDeleteModal({{ $user->id }} , '{{ $user->name }}')"
                                                class="text-red-400 hover:text-red-500">
                                                <svg class="w-6 h-6 fill-transparent">
                                                    <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                                </svg>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>


            <div class="flex justify-center mt-10">
                <div class="flex space-x-2 rtl:space-x-reverse">
                    {{ $trashedUsers->links('vendor.pagination.custom-pagination-panel-tailwind') }}
                </div>
            </div>

        </div>
    </div>

    {{-- مودال حذف دائم --}}
    <div x-data="{
        showDeleteModal: false,
        forceDeleteLoading: false,
        forceDeleteUserName: '',
        forceDeleteUserId: null
    }"
        x-on:show-delete-modal.window="
            showDeleteModal = true;
            forceDeleteUserName = $event.detail.userName;
            forceDeleteUserId = $event.detail.userId;
            document.body.style.overflow = 'hidden';
        "
        x-on:close-delete-modal.window="
            showDeleteModal = false;
            forceDeleteLoading = false;
            document.body.style.overflow = 'auto';
        "
        x-cloak>

        <!-- مودال حذف دائم -->
        <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <!-- Backdrop -->
            <div @click="showDeleteModal = false; document.body.style.overflow = 'auto';"
                class="absolute inset-0 bg-black/50"></div>

            <!-- محتوای مودال -->
            <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 
                    rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200 dark:border-gray-700">

                <!-- حالت لودینگ -->
                <div x-show="forceDeleteLoading"
                    class="absolute inset-0 bg-white/80 dark:bg-gray-900/80 z-10 
                                               flex flex-col items-center justify-center p-8">
                    <!-- اسپینر موجی -->
                    <div class="wave-spinner mb-4">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 font-medium animate-pulse">
                        در حال دریافت اطلاعات کاربر...
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                        لطفاً چند لحظه صبر کنید
                    </p>
                </div>

                <!-- هدر -->
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-red-100 dark:bg-red-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">تأیید حذف دائمی کاربر</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    کاربر: <span x-text="forceDeleteUserName"
                                        class="font-medium text-indigo-600 dark:text-indigo-400"></span>
                                </p>
                            </div>
                        </div>
                        <button @click="showDeleteModal = false; document.body.style.overflow = 'auto';"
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
                        ⚠️ آیا از حذف <strong>دائمی</strong> کاربر
                        <span x-text="forceDeleteUserName" class="font-bold text-red-600 dark:text-red-400"></span>
                        مطمئن هستید؟
                    </p>

                    <div
                        class="mt-6 p-4 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-100 dark:border-red-800">
                        <div class="flex items-start gap-3">
                            <div class="p-1.5 bg-red-100 dark:bg-red-800 rounded-full">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-red-700 dark:text-red-300 font-medium">
                                    توجه: این عمل کاملاً غیرقابل بازگشت است!
                                </p>
                                <p class="text-xs text-red-600 dark:text-red-400 mt-1">
                                    • تمام اطلاعات کاربر به طور کامل حذف می‌شود
                                    <br>• امکان بازیابی وجود نخواهد داشت
                                    <br>• این عمل فقط در صورت ضرورت انجام شود
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- دکمه‌های عمل -->
                <div class="p-6 pt-4 flex gap-3">
                    <button @click="showDeleteModal = false; document.body.style.overflow = 'auto';"
                        class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 
                               rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition duration-200 cursor-pointer">
                        لغو
                    </button>
                    <button x-bind:disabled="forceDeleteLoading"
                        @click="
                            forceDeleteLoading = true;
                            $wire.forceDelete(forceDeleteUserId).then(() => {
                                forceDeleteLoading = false;
                            });
                        "
                        :class="forceDeleteLoading ? 'opacity-70 cursor-not-allowed' : ''"
                        class="flex-1 py-3 px-4 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white 
                               rounded-lg hover:shadow-lg transition duration-200 flex items-center justify-center gap-2 cursor-pointer">
                        <template x-if="forceDeleteLoading">
                            <!-- اسپینر دایره‌ای کوچک -->
                            <div class="gradient-spinner" style="width: 20px; height: 20px;"></div>
                        </template>
                        <span x-text="forceDeleteLoading ? 'در حال حذف...' : 'حذف دائمی'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- مودال بازگردانی --}}
    <div x-data="{
        showRestoreModal: false,
        restoreLoading: false,
        restoreUserName: '',
        restoreUserId: null
    }"
        x-on:show-restore-modal.window="
            showRestoreModal = true;
            restoreUserName = $event.detail.userName;
            restoreUserId = $event.detail.userId;
            document.body.style.overflow = 'hidden';
        "
        x-on:close-restore-modal.window="
            showRestoreModal = false;
            restoreLoading = false;
            document.body.style.overflow = 'auto';
        "
        x-cloak>

        <!-- مودال بازگردانی -->
        <div x-show="showRestoreModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <!-- Backdrop -->
            <div @click="showRestoreModal = false; document.body.style.overflow = 'auto';"
                class="absolute inset-0 bg-black/50"></div>

            <!-- محتوای مودال -->
            <div x-show="showRestoreModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 
                    rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200 dark:border-gray-700">

                <!-- حالت لودینگ -->
                <div x-show="restoreLoading"
                    class="absolute inset-0 bg-white/80 dark:bg-gray-900/80 z-10 
                                               flex flex-col items-center justify-center p-8">
                    <!-- اسپینر موجی -->
                    <div class="wave-spinner mb-4">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 font-medium animate-pulse">
                        در حال دریافت اطلاعات کاربر...
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                        لطفاً چند لحظه صبر کنید
                    </p>
                </div>

                <!-- هدر -->
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-green-100 dark:bg-green-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">بازگردانی کاربر</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    کاربر: <span x-text="restoreUserName"
                                        class="font-medium text-indigo-600 dark:text-indigo-400"></span>
                                </p>
                            </div>
                        </div>
                        <button @click="showRestoreModal = false; document.body.style.overflow = 'auto';"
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
                        آیا می‌خواهید کاربر
                        <span x-text="restoreUserName" class="font-bold text-green-600 dark:text-green-400"></span>
                        را بازگردانی کنید؟
                    </p>

                    <div
                        class="mt-6 p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-100 dark:border-green-800">
                        <div class="flex items-start gap-3">
                            <div class="p-1.5 bg-green-100 dark:bg-green-800 rounded-full">
                                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-green-700 dark:text-green-300 font-medium">
                                    پس از بازگردانی:
                                </p>
                                <p class="text-xs text-green-600 dark:text-green-400 mt-1">
                                    • کاربر به لیست اصلی کاربران منتقل می‌شود
                                    <br>• تمام دسترسی‌های قبلی بازیابی می‌شوند
                                    <br>• وضعیت کاربر به "فعال" تغییر می‌کند
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- دکمه‌های عمل -->
                <div class="p-6 pt-4 flex gap-3">
                    <button @click="showRestoreModal = false; document.body.style.overflow = 'auto';"
                        class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 
                               rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition duration-200 cursor-pointer">
                        لغو
                    </button>
                    <button x-bind:disabled="restoreLoading"
                        @click="
                            restoreLoading = true;
                            $wire.restore(restoreUserId).then(() => {
                                restoreLoading = false;
                            });
                        "
                        :class="restoreLoading ? 'opacity-70 cursor-not-allowed' : ''"
                        class="flex-1 py-3 px-4 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white 
                               rounded-lg hover:shadow-lg transition duration-200 flex items-center justify-center gap-2 cursor-pointer">
                        <template x-if="restoreLoading">
                            <!-- اسپینر دایره‌ای کوچک -->
                            <div class="gradient-spinner" style="width: 20px; height: 20px;"></div>
                        </template>
                        <span x-text="restoreLoading ? 'در حال بازگردانی...' : 'بازگردانی کاربر'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
