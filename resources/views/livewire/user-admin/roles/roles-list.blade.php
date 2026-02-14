<div {{-- Alpine data برای کل کامپوننت --}} x-data="{
    showDeleteModal: false,
    showPermissionModal: false,
    selectedRoleName: '', // برای نمایش نام نقش
    selectedPermissions: [] // برای نمایش لیست مجوزها
}" {{-- Global dispatch listeners --}}
    x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';">
    <div class="card">
        <div class="card-body">

            <div class="flex flex-col-reverse md:flex-row md:justify-between items-start">
                <div class="search w-full md:w-[60%] mt-4 md:mt-0">
                    <label class="label-search">عنوان جستجو</label>
                    <div class="sm:w-4/5">
                        <input type="text" dir="rtl" class="input-search"
                            wire:model.live.debounce.300ms="search">
                    </div>
                </div>
                <div class="flex gap-x-1 w-full md:w-max justify-between">
                    @if (auth()->user()->isAdmin('create-role'))
                        <a href="{{ route('panelAdmin.roles.create') }}"
                            class="bg-green-500 text-white w-max px-3.5 py-2 rounded-lg">افزودن</a>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <div class="parent-table w-max md:w-full overflow-auto md:overflow-hidden" wire:key="user-list-table">
                    <table class="box-table">
                        <thead class="table-head">
                            <tr>
                                <th>نام نقش</th>
                                <th>مجوز ها</th>
                                <th>تاریخ ایجاد</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $role)
                                <tr class="table-item">
                                    <td><span class="font-normal">{{ $role->name }}</span></td>
                                    <td>
                                        <a href="#"
                                            class="font-normal text-indigo-600 hover:text-indigo-800 transition duration-150"
                                            x-on:click.prevent="
                                           selectedRoleName = '{{ $role->name }}';
                                           selectedPermissions = {{ json_encode($role->permissions->pluck('name')) }};
                                           showPermissionModal = true;
                                           document.body.style.overflow = 'hidden';
                                       ">
                                            لیست مجوز ها
                                        </a>
                                    </td>
                                    <td><span
                                            class="font-normal">{{ \Hekmatinasser\Verta\Verta::instance($role->created_at)->format('Y/m/d') }}</span>
                                    </td>
                                    <td class="flex justify-center items-end gap-x-2.5">
                                        @if (auth()->user()->isAdmin('edit-role'))
                                            <a href="{{ route('panelAdmin.roles.edite', $role->id) }}"
                                                class="text-blue-400 hover:text-blue-500">
                                                <svg class="w-22px h-22px fill-transparent">
                                                    <use xlink:href="#icon-pen-new-square"></use>
                                                </svg>
                                            </a>
                                        @endif
                                        @if (auth()->user()->isAdmin('delete-role'))
                                            <a href="#"
                                                wire:click.prevent="openDeleteModal({{ $role->id }} , '{{ $role->name }}')"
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
                    {{ $roles->links('vendor.pagination.custom-pagination-panel-tailwind') }}
                </div>
            </div>

        </div>
    </div>

    {{-- مودال حذف نقش (با استایل جدید) --}}
    <div x-data="{
        showDeleteModal: false,
        deleteLoading: false,
        deleteRoleName: '',
        deleteRoleId: null
    }"
        x-on:show-delete-modal.window="
            showDeleteModal = true;
            deleteRoleName = $event.detail.roleName;
            deleteRoleId = $event.detail.roleId;
            document.body.style.overflow = 'hidden';
        "
        x-on:close-delete-modal.window="
            showDeleteModal = false;
            deleteLoading = false;
            document.body.style.overflow = 'auto';
        "
        x-cloak>

        <!-- مودال حذف -->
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
                <div x-show="deleteLoading"
                    class="absolute inset-0 bg-white/80 dark:bg-gray-900/80 z-10 
                                               flex flex-col items-center justify-center p-8">
                    <!-- اسپینر موجی -->
                    <div class="wave-spinner mb-4">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 font-medium animate-pulse">
                        در حال دریافت اطلاعات نقش...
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
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">تأیید حذف نقش</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    نقش: <span x-text="deleteRoleName"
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
                        ⚠️ آیا از حذف نقش
                        <span x-text="deleteRoleName" class="font-bold text-red-600 dark:text-red-400"></span>
                        مطمئن هستید؟
                    </p>

                    <div
                        class="mt-6 p-4 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-100 dark:border-red-800">
                        <div class="flex items-start gap-3">
                            <div class="p-1.5 bg-red-100 dark:bg-red-800 rounded-full">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-red-700 dark:text-red-300 font-medium">
                                    توجه: این عمل غیرقابل بازگشت است!
                                </p>
                                <p class="text-xs text-red-600 dark:text-red-400 mt-1">
                                    • تمام کاربران دارای این نقش، دسترسی‌های خود را از دست می‌دهند
                                    <br>• تمام مجوزهای مرتبط با این نقش حذف می‌شوند
                                    <br>• امکان بازیابی این نقش وجود ندارد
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
                    <button x-bind:disabled="deleteLoading"
                        @click="
                            deleteLoading = true;
                            $wire.delete(deleteRoleId).then(() => {
                                deleteLoading = false;
                            });
                        "
                        :class="deleteLoading ? 'opacity-70 cursor-not-allowed' : ''"
                        class="flex-1 py-3 px-4 bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white 
                               rounded-lg hover:shadow-lg transition duration-200 flex items-center justify-center gap-2 cursor-pointer">
                        <template x-if="deleteLoading">
                            <!-- اسپینر دایره‌ای کوچک -->
                            <div class="gradient-spinner" style="width: 20px; height: 20px;"></div>
                        </template>
                        <span x-text="deleteLoading ? 'در حال حذف...' : 'حذف نقش'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- مودال نمایش مجوزها (با استایل مودال نقش‌ها) --}}
    <div x-show="showPermissionModal" x-cloak x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4">

        <!-- Backdrop -->
        <div @click="showPermissionModal = false; document.body.style.overflow = 'auto';"
            class="absolute inset-0 bg-black/50"></div>

        <!-- محتوای مودال -->
        <div x-show="showPermissionModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-8"
            class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 
                    rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-200 dark:border-gray-700">

            <!-- هدر -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 dark:text-white text-lg">مجوزهای نقش</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                نقش: <span x-text="selectedRoleName"
                                    class="font-medium text-indigo-600 dark:text-indigo-400"></span>
                            </p>
                        </div>
                    </div>
                    <button @click="showPermissionModal = false; document.body.style.overflow = 'auto';"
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
            <div class="p-6 max-h-[50vh] overflow-y-auto">
                <template x-if="selectedPermissions.length > 0">
                    <div class="space-y-4">
                        <div
                            class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-100 dark:border-green-800">
                            <div class="flex items-center gap-3">
                                <div class="p-1.5 bg-green-100 dark:bg-green-800 rounded-full">
                                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-green-700 dark:text-green-300">
                                        این نقش دارای <span x-text="selectedPermissions.length"
                                            class="font-bold"></span>
                                        مجوز فعال است
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <template x-for="(permission, index) in selectedPermissions" :key="index">
                                <div
                                    class="bg-gradient-to-r from-indigo-50 to-blue-50 dark:from-gray-800 dark:to-gray-900 
                                        p-4 rounded-xl border border-indigo-100 dark:border-gray-700 
                                        hover:border-indigo-300 dark:hover:border-indigo-700 transition duration-200">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                                            <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <span x-text="permission"
                                                class="font-bold text-gray-900 dark:text-white"></span>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                دسترسی کامل به این بخش
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-if="selectedPermissions.length === 0">
                    <div class="text-center py-8">
                        <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-full inline-flex mb-4">
                            <svg class="w-12 h-12 text-yellow-600 dark:text-yellow-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">هیچ مجوزی یافت نشد</h4>
                        <p class="text-gray-600 dark:text-gray-400">
                            نقش <span x-text="selectedRoleName" class="font-medium"></span> هیچ مجوزی ندارد.
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">
                            می‌توانید از بخش ویرایش نقش، مجوزهای جدیدی اضافه کنید.
                        </p>
                    </div>
                </template>
            </div>

            <!-- دکمه‌های عمل -->
            <div class="p-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex gap-3">
                <button @click="showPermissionModal = false; document.body.style.overflow = 'auto';"
                    class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 
                               rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition duration-200 cursor-pointer">
                    بستن
                </button>
                <template x-if="selectedPermissions.length > 0">
                    <a href="{{ route('panelAdmin.permissions.index') }}"
                        class="flex-1 py-3 px-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white 
                              rounded-lg hover:shadow-lg transition-all duration-200 text-center cursor-pointer">
                        مدیریت مجوزها
                    </a>
                </template>
            </div>
        </div>
    </div>
</div>
