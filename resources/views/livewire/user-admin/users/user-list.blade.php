<div class="" x-data="{
    showDeleteModal: false,
    showRoleModal: false,
    selectedUserName: '', // برای نمایش نام نقش
    selectedRoles: [] // برای نمایش لیست مجوزها
}" {{-- Global dispatch listeners برای مودال حذف (با جلوگیری از پرش) --}}
    x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';">
    <div class="card">
        <div class="card-body">

            <div class="flex flex-col-reverse md:flex-row md:justify-between items-start">
                <div class="search w-full md:w-[60%] mt-4 md:mt-0 flex gap-2.5">
                    {{-- <label class="label-search">عنوان جستجو</label>
                    <div class="sm:w-4/5">
                        <input type="text" dir="rtl" class="input-search"
                            wire:model.live.debounce.300ms="search">
                    </div> --}}
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="جستجو نام یا ایمیل..."
                            class="w-full pl-9 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 text-black dark:text-white cursor-pointer placeholder:text-black dark:placeholder:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm outline-none">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <svg class="w-18px h-18px fill-transparent text-black dark:text-white">
                                <use xlink:href="#icon-search"></use>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <select wire:model.live='status'
                            class="w-28 p-1 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 text-black dark:text-white cursor-pointer focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            <option value="all">همه</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->label() }}</option>
                            @endforeach
                            {{-- <option>block</option> --}}
                        </select>
                    </div>
                </div>
                <div class="flex gap-x-1 w-full md:w-max justify-between">
                    @if (auth()->user()->checkUserSecurity('create-user'))
                        <a href="{{ route('panelAdmin.users.create') }}"
                            class="bg-green-500 text-white w-max px-3.5 py-2 rounded-lg">افزودن</a>
                    @endif
                    @if (auth()->user()->checkUserSecurity('delete-user'))
                        <a target="_blank" href="{{ route('panelAdmin.users.soft.delete') }}"
                            class="bg-red-500 text-white w-max px-3.5 py-2 rounded-lg">کاربران حذف شده</a>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <div class="parent-table w-max md:w-full overflow-auto md:overflow-hidden" wire:key="user-list-table">
                    <table class="box-table">
                        <thead class="table-head">
                            <tr>
                                <th>عکس</th>
                                <th>
                                    @include('livewire.includes.table-sortable-button', [
                                        'name' => 'id',
                                        'displayName' => '#',
                                    ])
                                    {{-- <button wire:click='setSortBy("id")' class="flex items-center cursor-pointer">
                                        <span>#</span>
                                        <svg class="fill-transparent w-22px h-22px -mb-1">
                                            @if ($sortBy !== 'id')
                                                <use xlink:href="#icon-chevron-up-down-mini"></use>
                                            @elseif ($sortDir === 'ASC')
                                                <use xlink:href="#icon-chevron-down-mini"></use>
                                            @else
                                                <use xlink:href="#icon-chevron-up-mini"></use>
                                            @endif
                                        </svg>
                                    </button> --}}
                                </th>
                                {{-- <th>#</th> --}}
                                <th>
                                    @include('livewire.includes.table-sortable-button', [
                                        'name' => 'name',
                                        'displayName' => 'نام',
                                    ])
                                    {{-- <button wire:click='setSortBy("name")' class="flex items-center cursor-pointer">
                                        <span>نام</span>
                                        <svg class="fill-transparent w-22px h-22px -mb-1">
                                            @if ($sortBy !== 'name')
                                                <use xlink:href="#icon-chevron-up-down-mini"></use>
                                            @elseif ($sortDir === 'ASC')
                                                <use xlink:href="#icon-chevron-down-mini"></use>
                                            @else
                                                <use xlink:href="#icon-chevron-up-mini"></use>
                                            @endif
                                        </svg>
                                    </button> --}}
                                </th>
                                {{-- <th>نام و نام خانوادگی</th> --}}
                                <th>
                                    @include('livewire.includes.table-sortable-button', [
                                        'name' => 'email',
                                        'displayName' => 'ایمیل',
                                    ])
                                    {{-- <button wire:click='setSortBy("email")' class="flex items-center cursor-pointer">
                                        <span>ایمیل</span>
                                        <svg class="fill-transparent w-22px h-22px -mb-1">
                                            @if ($sortBy !== 'email')
                                                <use xlink:href="#icon-chevron-up-down-mini"></use>
                                            @elseif ($sortDir === 'ASC')
                                                <use xlink:href="#icon-chevron-down-mini"></use>
                                            @else
                                                <use xlink:href="#icon-chevron-up-mini"></use>
                                            @endif
                                        </svg>
                                    </button> --}}
                                </th>
                                <th>وضعیت</th>
                                <th>نقش ها</th>
                                <th>
                                    @include('livewire.includes.table-sortable-button', [
                                        'name' => 'is_admin',
                                        'displayName' => 'نقش',
                                    ])
                                    {{-- <button wire:click='setSortBy("is_admin")' class="flex items-center cursor-pointer">
                                        <span>نقش</span>
                                        <svg class="fill-transparent w-22px h-22px -mb-1">
                                            @if ($sortBy !== 'is_admin')
                                                <use xlink:href="#icon-chevron-up-down-mini"></use>
                                            @elseif ($sortDir === 'ASC')
                                                <use xlink:href="#icon-chevron-down-mini"></use>
                                            @else
                                                <use xlink:href="#icon-chevron-up-mini"></use>
                                            @endif
                                        </svg>
                                    </button> --}}
                                </th>
                                <th>
                                    @include('livewire.includes.table-sortable-button', [
                                        'name' => 'created_at',
                                        'displayName' => 'تاریخ ایجاد',
                                    ])
                                    {{-- <button wire:click='setSortBy("created_at")'
                                        class="flex items-center cursor-pointer">
                                        <span>تاریخ ایجاد</span>
                                        <svg class="fill-transparent w-22px h-22px -mb-1">
                                            @if ($sortBy !== 'created_at')
                                                <use xlink:href="#icon-chevron-up-down-mini"></use>
                                            @elseif ($sortDir === 'ASC')
                                                <use xlink:href="#icon-chevron-down-mini"></use>
                                            @else
                                                <use xlink:href="#icon-chevron-up-mini"></use>
                                            @endif
                                        </svg>
                                    </button> --}}
                                </th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr class="table-item">
                                    <td>
                                        @if ($user->avatar)
                                            <div class="flex justify-center">
                                                <img src="{{ asset('uploads/' . $user->avatar) }}" alt="image"
                                                    class="table-avatar">
                                            </div>
                                        @else
                                            <img src="{{ asset('Auth/images/user.svg') }}" alt="avatar-user"
                                                class="table-avatar">
                                        @endif
                                    </td>
                                    <td><span class="font-normal">{{ $user->id }}</span></td>
                                    <td><span class="font-normal">{{ $user->name }}</span></td>
                                    <td><span class="font-normal">{{ $user->email }}</span></td>
                                    <td>
                                        <span class="{{ $user->statusClasses() }}">
                                            {{ $user->statusLabel() }}
                                        </span>
                                    </td>
                                    <td>
                                        {{-- 🟢 بهینه سازی کلیدی: پاس دادن مستقیم داده های Eager Loaded به Alpine --}}
                                        <a href="#"
                                            class="font-normal text-indigo-600 hover:text-indigo-800 transition duration-150"
                                            x-on:click.prevent="
                                                roleLoading = true;
                                                selectedUserName = '{{ $user->name }}';
       
                                                // شبیه‌سازی دریافت داده‌ها (می‌توانی با AJAX واقعی جایگزین کنی)
                                                setTimeout(() => {
                                                    selectedRoles = {{ json_encode($user->roles->pluck('name')) }};
                                                    roleLoading = false;
                                                    showRoleModal = true;
                                                    document.body.style.overflow = 'hidden';
                                                }, 300);
                                            ">
                                            لیست نقش ها
                                        </a>
                                    </td>
                                    <td>
                                        <span
                                            class="badge-custom-panel-form {{ $user->is_admin ? 'bg-green-100 text-green-800 border-green-400/30 px-1.5' : 'bg-blue-100 text-blue-800 border-blue-400/30 px-2.5' }}">
                                            {{ $user->roleLabel() }}
                                        </span>
                                    </td>
                                    <td>
                                        <span
                                            class="font-normal">{{ \Hekmatinasser\Verta\Verta::instance($user->created_at)->format('Y/m/d') }}</span>
                                    </td>
                                    <td class="flex justify-center items-end gap-x-2.5">
                                        @if (auth()->user()->checkUserSecurity('edit-user'))
                                            <a href="{{ route('panelAdmin.users.edite', $user->id) }}"
                                                class="text-blue-400 hover:text-blue-500">
                                                <svg class="w-22px h-22px fill-transparent">
                                                    <use xlink:href="#icon-pen-new-square"></use>
                                                </svg>
                                            </a>
                                        @endif
                                        @if (auth()->user()->checkUserSecurity('delete-user'))
                                            {{-- <a href="#"
                                                wire:click.prevent="openDeleteModal({{ $user->id }}, '{{ $user->name }}')"
                                                class="text-red-400 hover:text-red-500 transition duration-150">
                                                <svg class="w-6 h-6 fill-transparent">
                                                    <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                                </svg>
                                            </a> --}}
                                            <a href="#"
                                                wire:click.prevent="openDeleteModal({{ $user->id }}, '{{ $user->name }}')"
                                                class="text-red-400 hover:text-red-500 transition duration-150">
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


            <div class="flex justify-between items-center mt-10">
                <div class="flex items-center">
                    <label class="w-32 text-sm font-medium text-gray-900 dark:text-gray-100">تعداد ایتم</label>
                    <select wire:model.live='perPage'
                        class="border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 text-black dark:text-white cursor-pointer focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm block outline-none w-full p-1">
                        <option value="1">1</option>
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
                <div class="flex space-x-2 rtl:space-x-reverse">
                    {{ $users->links('vendor.pagination.custom-pagination-panel-tailwind') }}
                </div>
            </div>

        </div>
    </div>


    {{-- مودال حذف کاربر --}}
    {{-- <div x-data="{
        showDeleteModal: false,
        deleteLoading: false,
        deleteUserName: '',
        deleteUserId: null
    }"
        x-on:show-delete-modal.window="
         showDeleteModal = true;
         deleteUserName = $event.detail.userName;
         deleteUserId = $event.detail.userId;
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
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">تأیید حذف کاربر</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    کاربر: <span x-text="deleteUserName"
                                        class="font-medium text-indigo-600 dark:text-indigo-400"></span>
                                </p>
                            </div>
                        </div>
                        <button @click="showDeleteModal = false; document.body.style.overflow = 'auto';"
                            class="p-2 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 
                                   bg-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800 rounded-lg transition cursor-pointer">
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
                        ⚠️ آیا از حذف کاربر
                        <span x-text="deleteUserName" class="font-bold text-red-600 dark:text-red-400"></span>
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
                            {{-- <div>
                                <p class="text-sm text-red-700 dark:text-red-300 font-medium">
                                    توجه: این عمل غیرقابل بازگشت است!
                                </p>
                                <p class="text-xs text-red-600 dark:text-red-400 mt-1">
                                    • اطلاعات کاربر به بخش "کاربران حذف شده" منتقل می‌شود
                                    <br>• امکان بازیابی از طریق پنل مدیریت وجود دارد
                                </p>
                            </div> --}}
    {{-- <div>
        <p class="text-sm text-red-700 dark:text-red-300 font-medium">
            توجه: این عمل غیرقابل بازگشت است!
        </p>
        <ul class="*:text-xs *:text-red-600 *:dark:text-red-400 *:list-disc *:list-outside mt-1 pr-3.5">
            <li>اطلاعات کاربر به بخش "کاربران حذف شده" منتقل می‌شود</li>
            <li>امکان بازیابی از طریق پنل مدیریت وجود دارد</li>
        </ul> --}}
    {{-- <p class="text-sm text-red-700 dark:text-red-300 font-medium">
                                    توجه: این عمل غیرقابل بازگشت است!
                                </p>
                                <p class="text-xs text-red-600 dark:text-red-400 mt-1">
                                    • تمام نقش های دارای این مجوز، دسترسی‌های خود را از دست می‌دهند
                                    <br>
                                    • امکان بازیابی این مجوز وجود ندارد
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
                            $wire.delete(deleteUserId).then(() => {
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
                        <span x-text="deleteLoading ? 'در حال حذف...' : 'حذف کاربر'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div> --}}

    @include('layouts.components.confirmation-modal', [
        'modalId' => 'delete-user-modal',
        'title' => 'تأیید حذف کاربر',
        {{-- 'message' => 'آیا از حذف کاربر مطمئن هستید؟', --}}
        'warningText' => 'پس از حذف :',
        'messageParts' => ['آیا از حذف کاربر', 'مطمئن هستید؟'],
        'confirmButtonText' => 'حذف کاربر',
        'cancelButtonText' => 'لغو',
        'icon' => 'trash',
        {{-- 'icon' => 'exclamation-triangle', --}}
        {{-- 'icon' => 'information-circle', --}}
        {{-- 'icon' => 'check-circle', --}}
        'type' => 'danger',
        'bullets' => [
            'اطلاعات کاربر به بخش "کاربران حذف شده" منتقل می‌شود',
            'امکان بازیابی از طریق پنل مدیریت وجود دارد',
            'تست',
        ],
        'action' => 'deleteUser',
        'livewireIgnore' => true,
    ])

    <!-- در جاوااسکریپت صفحه -->
    {{-- <script>
        document.addEventListener('livewire:initialized', () => {
            // وقتی مودال بسته شد، loading state را reset کن
            window.addEventListener('close-delete-user-modal', () => {
                // می‌توانید یک timeout کوچک اضافه کنید تا مودال بسته شود
                setTimeout(() => {
                    const modal = document.querySelector('[x-data*="showModal"]');
                    if (modal) {
                        modal.__x.$data.loading = false;
                    }
                }, 500);
            });
        });
    </script> --}}






    {{-- مودال نمایش نقش‌ها --}}
    <div x-cloak>

        <!-- مودال نقش‌ها -->
        <div x-show="showRoleModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <!-- Backdrop -->
            <div @click="showRoleModal = false; document.body.style.overflow = 'auto';"
                class="absolute inset-0 bg-black/50"></div>

            <!-- محتوای مودال -->
            <div x-show="showRoleModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8"
                class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 
                    rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-200 dark:border-gray-700">

                <!-- حالت لودینگ -->
                {{-- <div x-show="roleLoading"
                    class="absolute inset-0 bg-white/80 dark:bg-gray-900/80 z-10 
                                               flex flex-col items-center justify-center p-8">
                    <!-- اسپینر نقطه‌ای پرشی -->
                    <div class="dot-spinner mb-4" style="--uib-color: #4f46e5;"></div>
                    <p class="text-gray-700 dark:text-gray-300 font-medium">
                        در حال بارگذاری نقش‌ها...
                    </p>
                </div> --}}

                <!-- هدر -->
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">نقش‌های کاربر</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    کاربر: <span x-text="selectedUserName"
                                        class="font-medium text-indigo-600 dark:text-indigo-400"></span>
                                </p>
                            </div>
                        </div>
                        <button @click="showRoleModal = false; document.body.style.overflow = 'auto';"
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
                    <template x-if="selectedRoles.length > 0">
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
                                            کاربر دارای <span x-text="selectedRoles.length" class="font-bold"></span>
                                            نقش فعال است
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <template x-for="(role, index) in selectedRoles" :key="index">
                                    <div
                                        class="bg-gradient-to-r from-indigo-50 to-blue-50 dark:from-gray-800 dark:to-gray-900 
                                            p-4 rounded-xl border border-indigo-100 dark:border-gray-700 
                                            hover:border-indigo-300 dark:hover:border-indigo-700 transition duration-200">
                                        <div class="flex items-center gap-3">
                                            <div class="p-2 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                                                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <span x-text="role"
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

                    <template x-if="selectedRoles.length === 0">
                        <div class="text-center py-8">
                            <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-full inline-flex mb-4">
                                <svg class="w-12 h-12 text-yellow-600 dark:text-yellow-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">هیچ نقشی یافت نشد</h4>
                            <p class="text-gray-600 dark:text-gray-400">
                                کاربر <span x-text="selectedUserName" class="font-medium"></span> هیچ نقشی ندارد.
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">
                                می‌توانید از بخش مدیریت نقش‌ها، نقش جدیدی به کاربر اختصاص دهید.
                            </p>
                        </div>
                    </template>
                </div>

                <!-- دکمه‌های عمل -->
                <div class="p-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex gap-3">
                    <button @click="showRoleModal = false; document.body.style.overflow = 'auto';"
                        class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 
                               rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition duration-200 cursor-pointer">
                        بستن
                    </button>
                    <template x-if="selectedRoles.length > 0">
                        <a href="{{ route('panelAdmin.roles.index') }}"
                            class="flex-1 py-3 px-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white 
                              rounded-lg hover:shadow-lg transition-all duration-200 text-center cursor-pointer">
                            مدیریت نقش‌ها
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>
