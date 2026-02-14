<div x-data="{
    // state مودال‌ها
    showAddModal: false,
    showEditModal: false,
    showDeleteModal: false,
    showToggleStatusModal: false,
    modalActionInProgress: false,
     showActiveSubscriptionsDetailsModal: false,

init() {
        // گوش دادن به ایونت محاسبه تاریخ پایان
        this.$wire.on('calculate-end-date', () => {
            setTimeout(() => {
                this.$wire.calculateAddEndDate();
            }, 100);
        });

        this.$wire.on('close-add-modal', () => {
            this.closeAddModal();
        });

        // گوش دادن به ایونت بستن مودال ویرایش
        this.$wire.on('close-edit-modal', () => {
            this.closeEditModal();
        });

        // گوش دادن به ایونت نمایش مودال جزئیات
        this.$wire.on('show-active-subscriptions-details-modal', () => {
            this.showActiveSubscriptionsDetailsModal = true;
            document.body.style.overflow = 'hidden';
        });

         this.$wire.on('close-toggle-status-modal', () => {
        this.closeToggleStatusModal();
    });

    },

 // باز کردن مودال جزئیات
    openDetailsModal(subscriptionId) {
        @this.call('viewActiveSubscriptionsDetails', subscriptionId);
    },

    // بستن مودال جزئیات
    closeDetailsModal() {
        this.showActiveSubscriptionsDetailsModal = false;
        document.body.style.overflow = 'auto';
        @this.call('closeActiveSubscriptionsDetails');
    },

    // باز کردن مودال افزودن
    openAddModal() {
        this.showAddModal = true;
        document.body.style.overflow = 'hidden';
        @this.call('openAddSubscriptionModal');
    },

    // بستن مودال افزودن
    closeAddModal() {
        this.showAddModal = false;
        document.body.style.overflow = 'auto';
        @this.call('closeAddModal');
    },

    // باز کردن مودال ویرایش
    openEditModal(subscriptionId) {
        this.showEditModal = true;
        document.body.style.overflow = 'hidden';
        @this.call('openEditSubscriptionModal', subscriptionId);
    },

    // بستن مودال ویرایش
    closeEditModal() {
        this.showEditModal = false;
        document.body.style.overflow = 'auto';
        @this.call('closeEditModal');
    },

    // باز کردن مودال حذف
    openDeleteModal(subscriptionId, subscriptionName) {
        this.showDeleteModal = true;
        document.body.style.overflow = 'hidden';
        @this.call('openDeleteModal', subscriptionId, subscriptionName);
    },

    // بستن مودال حذف
    closeDeleteModal() {
        this.showDeleteModal = false;
        document.body.style.overflow = 'auto';
        // ریست کردن stateها در Livewire
        setTimeout(() => {
            @this.set('subscriptionIdToDelete', null);
            @this.set('subscriptionNameToDelete', '');
        }, 300);
    },

// باز کردن مودال تغییر وضعیت
openToggleStatusModal(subscriptionId, subscriptionName) {
    this.showToggleStatusModal = true;
    document.body.style.overflow = 'hidden';
    @this.call('openToggleStatusModal', subscriptionId);
},

// بستن مودال تغییر وضعیت
closeToggleStatusModal() {
    this.showToggleStatusModal = false;
    document.body.style.overflow = 'auto';
    @this.call('closeToggleStatusModal');
},

    // هندل ارسال فرم افزودن
    handleAddSubmit() {
        this.modalActionInProgress = true;
        @this.call('addManualSubscription').then(() => {
            this.modalActionInProgress = false;
            this.closeAddModal();
        }).catch(() => {
            this.modalActionInProgress = false;
        });
    },

    // هندل ارسال فرم ویرایش
    handleEditSubmit() {
        this.modalActionInProgress = true;
        @this.call('updateSubscription').then(() => {
            this.modalActionInProgress = false;
            this.closeEditModal();
        }).catch(() => {
            this.modalActionInProgress = false;
        });
    }
}">
    <div class="p-6">
        <div class="mb-6">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">اشتراک‌های فعال</h1>

                <!-- دکمه افزودن -->
                <button @click="openAddModal()"
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg flex items-center gap-2 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    افزودن اشتراک جدید
                </button>
            </div>

            <!-- فیلتر و جستجو -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
                    <!-- عنوان بخش فیلترها -->
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">فیلترهای پیشرفته</h3>
                        @if($filterStartDateFrom || $filterStartDateTo || $filterUser || $filterPlan)
                            <button wire:click="clearAllFilters"
                                    class="flex items-center gap-1.5 px-3 py-1.5 text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 cursor-pointer transition-colors">
                                <svg class="w-18px h-18px fill-transparent">
                                    <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                </svg>
                                <span>پاک کردن همه</span>
                            </button>
                        @endif
                    </div>

                    <!-- فیلترها در یک ردیف -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <!-- تاریخ شروع از (۳ ستون) -->
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <div class="flex items-center gap-1">
                                    <svg class="w-18px h-18px fill-transparent">
                                        <use xlink:href="#icon-calendar"></use>
                                    </svg>
                                    <span>از تاریخ شروع</span>
                                </div>
                            </label>
                            <div class="relative">
                                <input type="date"
                                       wire:model.live="filterStartDateFrom"
                                       class="w-full px-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all cursor-pointer">
                            </div>
                        </div>

                        <!-- تاریخ شروع تا (۳ ستون) -->
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <div class="flex items-center gap-1">
                                    <svg class="w-18px h-18px fill-transparent">
                                        <use xlink:href="#icon-calendar"></use>
                                    </svg>
                                    <span>تا تاریخ شروع</span>
                                </div>
                            </label>
                            <div class="relative">
                                <input type="date"
                                       wire:model.live="filterStartDateTo"
                                       class="w-full px-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all cursor-pointer">
                            </div>
                        </div>

                        <!-- فیلتر کاربر (۳ ستون) -->
                        <div class="md:col-span-3"
                             x-data="{
                                    open: false,
                                    search: '',
                                    selectedUser: @entangle('filterUser').live,
                                    users: @js($users),

                                    get filteredUsers() {
                                            if (!this.search) return this.users;
                                            return this.users.filter(user =>
                                            user.name.toLowerCase().includes(this.search.toLowerCase()) ||
                                            user.email.toLowerCase().includes(this.search.toLowerCase())
                                            );
                                    },

                                    selectUser(userId) {
                                            this.selectedUser = userId;
                                            this.open = false;
                                            this.search = '';
                                    },

                                    clearSelection() {
                                            this.selectedUser = '';
                                            this.open = false;
                                            this.search = '';
                                    }
                            }"
                             wire:ignore>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <div class="flex items-center gap-1">
                                    <svg class="w-18px h-18px fill-transparent">
                                        <use xlink:href="#icon-user"></use>
                                    </svg>
                                    <span>کاربر</span>
                                </div>
                            </label>

                            <div class="relative">
                                <button @click="open = !open" type="button"
                                        class="w-full pr-3 pl-1.5 py-2.5 text-right border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white flex items-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-600 transition-all group"
                                        :title="selectedUser ? users.find(u => u.id == selectedUser)?.name + ' (' + users.find(u => u.id == selectedUser)?.email + ')' : ''">
                                    <div class="flex-1 min-w-0">
                                        <template x-if="selectedUser">
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 text-xs font-bold flex-shrink-0">
                                                    <span
                                                        x-text="users.find(u => u.id == selectedUser)?.name?.charAt(0) || 'U'"></span>
                                                </div>
                                                <div class="truncate text-sm">
                                                    <div
                                                        x-text="users.find(u => u.id == selectedUser)?.name || 'نامشخص'"
                                                        class="font-medium truncate"></div>
                                                    {{--                                                    <div x-text="users.find(u => u.id == selectedUser)?.email" class="text-xs text-gray-500 dark:text-gray-400 truncate"></div>--}}
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="!selectedUser">
                                            <div
                                                class="text-gray-500 dark:text-gray-400 text-sm flex items-center gap-2">
                                                <div
                                                    class="w-6 h-6 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                                    <svg class="w-4 h-4 fill-transparent">
                                                        <use xlink:href="#icon-user"></use>
                                                    </svg>
                                                </div>
                                                <span>همه کاربران</span>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="flex items-center gap-1 flex-shrink-0">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </button>

                                <!-- پنل جستجو -->
                                <div x-show="open" x-cloak @click.away="open = false"
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute z-50 mt-1 w-[130%] -left-30 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-xl max-h-[250px] overflow-auto">
                                    <!-- جستجو -->
                                    <div
                                        class="sticky z-10 top-0 bg-white dark:bg-gray-800 p-2 border-b border-gray-200 dark:border-gray-700">
                                        <div class="relative">
                                            <input type="text" x-model="search"
                                                   placeholder="جستجو نام یا ایمیل..."
                                                   class="w-full pl-9 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                            <div
                                                class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                                <svg class="w-18px h-18px fill-transparent">
                                                    <use xlink:href="#icon-search"></use>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- نتایج -->
                                    <div class="p-1 flex flex-col gap-1">
                                        <!-- گزینه همه -->
                                        <div @click="clearSelection()"
                                             class="pl-3 pr-1.5 py-2 relative hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between transition-colors rounded-md"
                                             :class="!selectedUser ? 'bg-gray-300 hover:bg-gray-400' : 'bg-gray-100 hover:bg-gray-200' ">
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="w-8 h-8 rounded-full   flex items-center justify-center"
                                                    :class="!selectedUser ? 'bg-gray-600' : 'bg-blue-200' ">
                                                    <svg class="w-18px h-18px fill-transparent" :class="!selectedUser ? 'text-gray-200' : 'text-blue-600' ">
                                                        <use xlink:href="#icon-users-group-rounded"></use>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="font-semibold text-sm text-gray-800 dark:text-gray-200">
                                                        همه کاربران
                                                    </div>
                                                </div>
                                            </div>
                                            <span x-show="!selectedUser"
                                                  class="absolute top-1 left-1 bg-indigo-300  text-indigo-600 p-0.5 rounded-sm">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </span>
                                        </div>

                                        <!-- لیست کاربران -->
                                        <template x-if="filteredUsers.length > 0">
                                            <template x-for="user in filteredUsers" :key="user.id">
                                                <div @click="selectUser(user.id)"
                                                     class="relative pl-3 pr-1.5 py-2 bg-gray-100 hover:bg-gray-200 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between rounded-md transition-colors"
                                                     :class="{ 'bg-gray-300 hover:bg-gray-400 dark:bg-blue-900/20': selectedUser == user.id }">
                                                    <div class="grid grid-cols-[auto,1fr] gap-2 items-center grid-flow-col">
                                                        <!-- آیکون -->
                                                        <div
                                                            class="w-8 h-8 rounded-full bg-blue-200 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 text-sm font-bold"
                                                            :class="{ 'bg-gray-600 text-gray-200': selectedUser == user.id }">
                                                            <span x-text="user.name?.charAt(0) || 'U'"></span>
                                                        </div>

                                                        <!-- نام و ایمیل -->
                                                        <div class="min-w-0">
                                                            <div class="font-semibold w-4/5 text-sm text-gray-800 dark:text-gray-200 truncate"
                                                                 x-text="user.name"></div>
                                                            <div class="text-xs text-gray-600 dark:text-gray-400 truncate"
                                                                 x-text="user.email"></div>
                                                        </div>
                                                    </div>
                                                    <span x-show="selectedUser == user.id"
                                                          class="absolute p-0.5 rounded-sm top-1 left-1 bg-indigo-300 text-indigo-600">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </span>
                                                </div>
                                            </template>
                                        </template>

                                        <template x-if="filteredUsers.length === 0 && search">
                                            <div class="px-3 py-4 text-center text-gray-500 dark:text-gray-400">
                                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-300 dark:text-gray-600"
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <div class="text-sm">کاربری با این مشخصات یافت نشد</div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- فیلتر پلن (۳ ستون) -->
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <div class="flex items-center gap-1">
                                    <svg class="w-18px h-18px fill-transparent">
                                        <use xlink:href="#icon-crown-line"></use>
                                    </svg>
                                    <span>پلن</span>
                                </div>
                            </label>
                            <div class="relative">
                                <select wire:model.live="filterPlan"
                                        class="w-full px-3 py-2.5 pr-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white cursor-pointer focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none transition-all">
                                    <option value="">همه پلن‌ها</option>
                                    @foreach($plans as $plan)
                                        <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                                    @endforeach
                                </select>
                                <div
                                    class="absolute left-2 top-1/2 transform -translate-y-1/2 pointer-events-none text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- برچسب‌های فیلتر فعال -->
                    @if($filterStartDateFrom || $filterStartDateTo || $filterUser || $filterPlan)
                        <div class="mt-4 flex flex-wrap gap-2">
                            @if($filterStartDateFrom && $filterStartDateTo)
                                <div
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 text-sm shadow-sm">
                                    <svg class="w-4 h-4 fill-transparent">
                                        <use xlink:href="#icon-calendar"></use>
                                    </svg>
                                    <span>از {{ verta($filterStartDateFrom)->format('Y/m/d') }} تا {{ verta($filterStartDateTo)->format('Y/m/d') }}</span>
                                    <button wire:click="clearDateFilters()"
                                            class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 cursor-pointer">
                                        <svg class="w-18px h-18px fill-transparent">
                                            <use xlink:href="#icon-close-circle"></use>
                                        </svg>
                                    </button>
                                </div>

                                <!-- حالت ۲: فقط تاریخ "از" انتخاب شده باشد -->
                            @elseif($filterStartDateFrom && !$filterStartDateTo)
                                <div
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 text-sm shadow-sm">
                                    <svg class="w-4 h-4 fill-transparent">
                                        <use xlink:href="#icon-calendar"></use>
                                    </svg>
                                    <span>از تاریخ {{ verta($filterStartDateFrom)->format('Y/m/d') }} به بعد</span>
                                    <button wire:click="$set('filterStartDateFrom', '')"
                                            class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 cursor-pointer">
                                        <svg class="w-18px h-18px fill-transparent">
                                            <use xlink:href="#icon-close-circle"></use>
                                        </svg>
                                    </button>
                                </div>

                                <!-- حالت ۳: فقط تاریخ "تا" انتخاب شده باشد -->
                            @elseif(!$filterStartDateFrom && $filterStartDateTo)
                                <div
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 text-sm shadow-sm">
                                    <svg class="w-4 h-4 fill-transparent">
                                        <use xlink:href="#icon-calendar"></use>
                                    </svg>
                                    <span>تا تاریخ {{ verta($filterStartDateTo)->format('Y/m/d') }}</span>
                                    <button wire:click="$set('filterStartDateTo', '')"
                                            class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 cursor-pointer">
                                        <svg class="w-18px h-18px fill-transparent">
                                            <use xlink:href="#icon-close-circle"></use>
                                        </svg>
                                    </button>
                                </div>
                            @endif

                            @if($filterUser)
                                @php $user = \App\Models\User::find($filterUser); @endphp
                                @if($user)
                                    <div
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 text-sm shadow-sm">
                                        <svg class="w-4 h-4 fill-transparent">
                                            <use xlink:href="#icon-user"></use>
                                        </svg>
                                        <span class="truncate max-w-[120px]">{{ $user->name }}</span>
                                        <button wire:click="$set('filterUser', '')"
                                                class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 cursor-pointer">
                                            <svg class="w-18px h-18px fill-transparent">
                                                <use xlink:href="#icon-close-circle"></use>
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            @endif

                            @if($filterPlan)
                                @php $plan = \App\Models\SubscriptionPlans::find($filterPlan); @endphp
                                @if($plan)
                                    <div
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300 text-sm shadow-sm">
                                        <svg class="w-4 h-4 fill-transparent">
                                            <use xlink:href="#icon-crown-line"></use>
                                        </svg>
                                        <span class="truncate max-w-[120px]">{{ $plan->name }}</span>
                                        <button wire:click="$set('filterPlan', '')"
                                                class="text-purple-600 hover:text-purple-800 dark:text-purple-400 dark:hover:text-purple-300 cursor-pointer">
                                            <svg class="w-18px h-18px fill-transparent">
                                                <use xlink:href="#icon-close-circle"></use>
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- جدول اشتراک‌ها -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                کاربر
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                پلن
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                تاریخ شروع
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                تاریخ پایان
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                روزهای باقی‌مانده
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                وضعیت
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                عملیات
                            </th>
                        </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($subscriptions as $subscription)
                            @php
                                $remainingDays = floor(\Carbon\Carbon::now()->diffInDays($subscription->end_date, false));
//                                    $remainingDays = \Carbon\Carbon::now()->diffInDays($subscription->end_date, false);
                                    $statusColor = $remainingDays > 7 ? 'green' : ($remainingDays > 3 ? 'yellow' : 'red');
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $subscription->user->name ?? 'نامشخص' }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $subscription->user->email ?? '' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                                            {{ $subscription->plan->name ?? 'نامشخص' }}
                                        </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ verta($subscription->start_date)->format('Y/m/d H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ verta($subscription->end_date)->format('Y/m/d H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                  bg-{{ $statusColor }}-100 dark:bg-{{ $statusColor }}-900
                                                  text-{{ $statusColor }}-800 dark:text-{{ $statusColor }}-200">
                                            {{ $remainingDays > 0 ? $remainingDays . ' روز' : 'منقضی شده' }}
                                        </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                  {{ $subscription->is_active ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200' }}">
                                            {{ $subscription->is_active ? 'فعال' : 'غیرفعال' }}
                                        </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex gap-2">

                                        <button @click="openDetailsModal({{ $subscription->id }})"
                                                class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 cursor-pointer"
                                                title="مشاهده جزئیات">
                                            <svg class="w-22px h-22px fill-transparent">
                                                <use xlink:href="#icon-eye"></use>
                                            </svg>
                                        </button>

                                        <!-- دکمه ویرایش -->
                                        <button @click="openEditModal({{ $subscription->id }})"
                                                class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 cursor-pointer"
                                                title="ویرایش">
                                            <svg class="w-22px h-22px fill-transparent">
                                                <use xlink:href="#icon-pen-new-square"></use>
                                            </svg>
                                        </button>

                                        <!-- دکمه تغییر وضعیت -->
                                        <button
                                            @click="openToggleStatusModal({{ $subscription->id }}, '{{ $subscription->user->name }}')"
                                            class="cursor-pointer"
                                            title="{{ $subscription->is_active ? 'غیرفعال‌سازی' : 'فعال‌سازی' }}">
                                            @if($subscription->is_active)
                                                <!-- آیکون برای اشتراک فعال (زرد) -->
                                                <svg
                                                    class="w-22px h-22px text-yellow-600 hover:text-yellow-900 dark:text-yellow-400 dark:hover:text-yellow-300 fill-transparent">
                                                    <use xlink:href="#icon-forbidden-circle"></use>
                                                </svg>
                                            @else
                                                <!-- آیکون برای اشتراک غیرفعال (سبز) -->
                                                <svg
                                                    class="w-22px h-22px text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 fill-transparent">
                                                    <use xlink:href="#icon-check-circle"></use>
                                                </svg>
                                            @endif
                                        </button>

                                        <!-- دکمه حذف -->
                                        <button
                                            @click="openDeleteModal({{ $subscription->id }}, '{{ $subscription->user->name }}')"
                                            class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 cursor-pointer"
                                            title="حذف">
                                            {{--                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
                                            {{--                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
                                            {{--                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>--}}
                                            {{--                                            </svg>--}}
                                            <svg class="w-22px h-22px fill-transparent">
                                                <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                    هیچ اشتراک فعالی یافت نشد.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- صفحه‌بندی -->
                <div class="flex items-center justify-center px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $subscriptions->links('vendor.pagination.custom-pagination-panel-tailwind') }}
                </div>
            </div>
        </div>
    </div>

    <!-- مودال حذف -->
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

            <div wire:loading wire:target="openDeleteModal"
                 class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            <div wire:loading.remove wire:target="openDeleteModal" class="w-full">
                <!-- ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی -->
                <div class="flex flex-col">
                    <!-- ردیف ۱: آیکون و عنوان -->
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
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">
                            تأیید حذف اشتراک
                        </h3>
                    </div>

                    <!-- ردیف ۲: متن اصلی (با تورفتگی برای تراز) -->
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می‌خواهید اشتراک کاربر
                            «<span
                                class="text-red-600 dark:text-red-400 font-medium">{{ $subscriptionNameToDelete }}</span>»
                            را حذف کنید؟
                            این عمل غیرقابل بازگشت است.
                        </p>
                    </div>
                </div>

                <!-- فوتر و دکمه‌ها -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button @click="closeDeleteModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="deleteSubscription"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-50 cursor-not-allowed"
                            @click="closeDeleteModal()"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        <span wire:loading.remove>حذف اشتراک</span>
                        <span wire:loading>در حال حذف...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- مودال تغییر وضعیت -->
    <div x-show="showToggleStatusModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showToggleStatusModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md flex flex-col transform transition-all duration-300">

            <div wire:loading wire:target="openToggleStatusModal"
                 class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            <div wire:loading.remove wire:target="openToggleStatusModal" class="w-full">
                <!-- ساختار مودال -->
                <div class="flex flex-col">
                    <!-- ردیف ۱: آیکون و عنوان -->
                    <div class="flex items-center gap-x-1.5">
                        <!-- آیکون هشدار -->
                        <div class="p-2 rounded-full flex-shrink-0"
                             :class="$wire.currentSubscriptionStatus ? 'bg-yellow-100' : 'bg-green-100'">
                            <svg class="w-6 h-6"
                                 :class="$wire.currentSubscriptionStatus ? 'text-yellow-600' : 'text-green-600'"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>

                        <!-- عنوان داینامیک -->
                        <h3 class="text-lg leading-6 font-bold"
                            :class="$wire.currentSubscriptionStatus ? 'text-yellow-600 dark:text-yellow-400' : 'text-green-600 dark:text-green-400'">
                            @if($currentSubscriptionStatus)
                                تأیید غیرفعال‌سازی
                            @else
                                تأیید فعال‌سازی
                            @endif
                        </h3>
                    </div>

                    <!-- ردیف ۲: متن اصلی -->
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            @if($currentSubscriptionStatus)
                                آیا مطمئن هستید که می‌خواهید اشتراک کاربر
                                «<span
                                    class="text-yellow-600 dark:text-yellow-400 font-medium">{{ $subscriptionNameToToggle }}</span>
                                »
                                را <span class="font-bold text-red-600">غیرفعال</span> کنید؟
                                پس از غیرفعال‌سازی، کاربر دسترسی خود را از دست می‌دهد.
                            @else
                                آیا مطمئن هستید که می‌خواهید اشتراک کاربر
                                «<span
                                    class="text-green-600 dark:text-green-400 font-medium">{{ $subscriptionNameToToggle }}</span>
                                »
                                را <span class="font-bold text-green-600">فعال</span> کنید؟
                                کاربر پس از فعال‌سازی مجدداً دسترسی خواهد داشت.
                            @endif
                        </p>
                    </div>
                </div>

                <!-- فوتر و دکمه‌ها -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button @click="closeToggleStatusModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="toggleSubscriptionStatus"
                            wire:loading.attr="disabled"
                            @click="closeToggleStatusModal()"
                            wire:loading.class="opacity-50 cursor-not-allowed"
                            class="px-4 py-2 text-sm font-medium text-white rounded-lg transition duration-150 shadow-md cursor-pointer"
                            :class="$wire.currentSubscriptionStatus ? 'bg-yellow-600 hover:bg-yellow-700 shadow-yellow-500/50' : 'bg-green-600 hover:bg-green-700 shadow-green-500/50'">
                    <span wire:loading.remove>
                        @if($currentSubscriptionStatus)
                            غیرفعال کن
                        @else
                            فعال کن
                        @endif
                    </span>
                        <span wire:loading>
                        @if($currentSubscriptionStatus)
                                در حال غیرفعال‌سازی...
                            @else
                                در حال فعال‌سازی...
                            @endif
                    </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال افزودن اشتراک جدید -->
    <div x-show="showAddModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-start justify-center bg-black/50 z-50 p-4 overflow-y-auto">

        <div x-show="showAddModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-lg w-full transform transition-all duration-300 mt-10 sm:mt-20">

            <!-- هدر مودال -->
            <div
                class="flex items-center gap-x-2 text-xl font-semibold text-green-700 dark:text-green-400 border-b pb-3 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>افزودن اشتراک جدید</span>
            </div>

            <!-- محتوای مودال -->
            <div class="space-y-4 max-h-[70vh] overflow-y-auto pr-2">
                <form wire:submit.prevent="addManualSubscription" class="space-y-4">
                    <!-- انتخاب کاربر -->
                    {{--                    <div>--}}
                    {{--                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">--}}
                    {{--                            کاربر--}}
                    {{--                        </label>--}}
                    {{--                        <select wire:model.live="addUserId"--}}
                    {{--                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white cursor-pointer">--}}
                    {{--                            <option value="">انتخاب کاربر</option>--}}
                    {{--                            @foreach($users as $user)--}}
                    {{--                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>--}}
                    {{--                            @endforeach--}}
                    {{--                        </select>--}}
                    {{--                        @error('addUserId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror--}}
                    {{--                    </div>--}}
                    <div x-data="{
    open: false,
    search: '',
    selectedUser: @entangle('addUserId').live,  <!-- تغییر به addUserId -->
    users: @js($users),

    get filteredUsers() {
        if (!this.search) return this.users;
        return this.users.filter(user =>
            user.name.toLowerCase().includes(this.search.toLowerCase()) ||
            user.email.toLowerCase().includes(this.search.toLowerCase())
        );
    },

    selectUser(userId) {
        this.selectedUser = userId;
        this.open = false;
        this.search = '';
    },

    clearSelection() {
        this.selectedUser = '';
        this.open = false;
        this.search = '';
    }
}" class="relative" wire:ignore>

                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            کاربر
                        </label>

                        <!-- دکمه نمایش انتخاب‌گر -->
                        <div class="relative">
                            <button @click="open = !open" type="button"
                                    class="w-full px-3 py-2 text-right border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white flex justify-between items-center cursor-pointer">
                                <span
                                    x-text="selectedUser ? users.find(u => u.id == selectedUser)?.name + ' (' + users.find(u => u.id == selectedUser)?.email + ')' : 'انتخاب کاربر'"></span>
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- پنل جستجو -->
                            <div x-show="open" @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg max-h-60 overflow-auto">

                                <!-- جستجو -->
                                <div class="p-2 border-b border-gray-200 dark:border-gray-700">
                                    <input type="text" x-model="search"
                                           placeholder="جستجو نام یا ایمیل..."
                                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>

                                <!-- نتایج -->
                                <div class="py-1">
                                    <!-- گزینه انتخاب کاربر -->
                                    <div @click="clearSelection()"
                                         class="px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between">
                                        <span class="text-gray-700 dark:text-gray-300">انتخاب کاربر</span>
                                        <span x-show="!selectedUser" class="text-blue-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </span>
                                    </div>

                                    <!-- لیست کاربران -->
                                    <template x-if="filteredUsers.length > 0">
                                        <template x-for="user in filteredUsers" :key="user.id">
                                            <div @click="selectUser(user.id)"
                                                 class="px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between">
                                                <div>
                                                    <div class="text-gray-800 dark:text-gray-200 font-medium"
                                                         x-text="user.name"></div>
                                                    <div class="text-gray-500 dark:text-gray-400 text-sm"
                                                         x-text="user.email"></div>
                                                </div>
                                                <span x-show="selectedUser == user.id" class="text-blue-500">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </span>
                                            </div>
                                        </template>
                                    </template>

                                    <template x-if="filteredUsers.length === 0 && search">
                                        <div class="px-4 py-2 text-gray-500 dark:text-gray-400 text-center">
                                            کاربری یافت نشد
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- نمایش خطا -->
                        @error('addUserId')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- انتخاب پلن -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            پلن
                        </label>
                        <select wire:model.live="addPlanId"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white cursor-pointer">
                            <option value="">انتخاب پلن</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                            @endforeach
                        </select>
                        @error('addPlanId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    @if($addPlanDuration > 0)
                        <div class="bg-blue-50 dark:bg-blue-900/20 p-3 rounded-lg">
                            <p class="text-sm text-blue-700 dark:text-blue-300">
                                مدت زمان پلن انتخاب شده: <span class="font-bold">{{ $addPlanDuration }}</span> روز
                            </p>
                            @if(!$addManualEndDate)
                                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                    تاریخ پایان به صورت خودکار محاسبه می‌شود.
                                </p>
                            @endif
                        </div>
                    @endif

                    <!-- تاریخ شروع -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            تاریخ شروع
                        </label>
                        <input type="datetime-local"
                               wire:model.live.debounce.300ms="addStartDate"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white">
                        @error('addStartDate') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- تاریخ پایان -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            تاریخ پایان
                            @if(!$addManualEndDate)
                                <span class="text-xs text-gray-500">(محاسبه شده بر اساس پلن)</span>
                            @else
                                <span class="text-xs text-yellow-500">(دستی تنظیم شده)</span>
                            @endif
                        </label>
                        <input type="datetime-local"
                               wire:model.live.debounce.300ms="addEndDate"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white">
                        @error('addEndDate') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                        <!-- دکمه بازگشت به محاسبه خودکار -->
                        @if($addManualEndDate)
                            <button type="button"
                                    wire:click="resetToAutoCalculation"
                                    class="mt-2 text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                بازگشت به محاسبه خودکار بر اساس پلن
                            </button>
                        @endif
                    </div>

                    <!-- انتخاب پرداخت (اختیاری) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            پرداخت مرتبط (اختیاری)
                        </label>
                        <select wire:model="addPaymentId"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white cursor-pointer">
                            <option value="">بدون پرداخت</option>
                            @if($addUserId)
                                @foreach($this->getUserPayments($addUserId) as $payment)
                                    <option value="{{ $payment->id }}">
                                        {{ $payment->transaction_id }} - {{ number_format($payment->amount) }} تومان
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- وضعیت فعال -->
                    <div class="flex items-center">
                        <input type="checkbox"
                               wire:model="addIsActive"
                               id="addIsActive"
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded ml-2 cursor-pointer">
                        <label for="addIsActive" class="text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                            اشتراک فعال باشد
                        </label>
                    </div>

                    <!-- دکمه‌های مودال -->
                    <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                        <button type="button"
                                @click="closeAddModal()"
                                :disabled="modalActionInProgress"
                                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                            لغو
                        </button>
                        <button type="submit"
                                :disabled="modalActionInProgress"
                                class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition duration-150 shadow-md cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                            <span x-show="modalActionInProgress" class="animate-spin">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </span>
                            <span x-text="modalActionInProgress ? 'در حال افزودن...' : 'افزودن اشتراک'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- مودال ویرایش اشتراک -->
    <div x-show="showEditModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-start justify-center bg-black/50 z-50 p-4 overflow-y-auto">

        <div x-show="showEditModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-lg w-full transform transition-all duration-300 mt-10 sm:mt-20">

            <!-- هدر مودال -->
            <div
                class="flex items-center gap-x-2 text-xl font-semibold text-blue-700 dark:text-blue-400 border-b pb-3 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>ویرایش اشتراک</span>
            </div>

            <!-- محتوای مودال -->
            <div class="space-y-4 max-h-[70vh] overflow-y-auto pr-2">
                @if($subscriptionToEdit)
                    <form wire:submit.prevent="updateSubscription" class="space-y-4">
                        <!-- انتخاب کاربر -->
                        {{--                        <div>--}}
                        {{--                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">--}}
                        {{--                                کاربر--}}
                        {{--                            </label>--}}
                        {{--                            <select wire:model="editUserId"--}}
                        {{--                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white cursor-pointer">--}}
                        {{--                                @foreach($users as $user)--}}
                        {{--                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>--}}
                        {{--                                @endforeach--}}
                        {{--                            </select>--}}
                        {{--                            @error('editUserId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror--}}
                        {{--                        </div>--}}
                        <div x-data="{
                                    open: false,
                                    search: '',
                                    selectedUser: @entangle('editUserId').live,  <!-- تغییر به editUserId -->
                                    users: @js($users),

                                    init() {
                                  // وقتی مودال باز میشه، مطمئن میشیم کاربر انتخاب شده در لیست باشه
                                    if (this.selectedUser) {
                                    this.$nextTick(() => {
                                    const user = this.users.find(u => u.id == this.selectedUser);
                                    if (user) {
                                    // متن دکمه رو به روز کن
                                    const buttonText = `${user.name} (${user.email})`;
                                    }
                               });
                             }
                         },

                        get filteredUsers() {
                                if (!this.search) return this.users;
                                return this.users.filter(user =>
                                user.name.toLowerCase().includes(this.search.toLowerCase()) ||
            user.email.toLowerCase().includes(this.search.toLowerCase())
        );
    },

    selectUser(userId) {
        this.selectedUser = userId;
        this.open = false;
        this.search = '';
    },

    clearSelection() {
        this.selectedUser = '';
        this.open = false;
        this.search = '';
    }
}" class="relative" wire:ignore>

                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                کاربر
                            </label>

                            <!-- دکمه نمایش انتخاب‌گر -->
                            <div class="relative">
                                <button @click="open = !open" type="button"
                                        class="w-full px-3 py-2 text-right border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white flex justify-between items-center cursor-pointer">
                                    <span
                                        x-text="selectedUser ? users.find(u => u.id == selectedUser)?.name + ' (' + users.find(u => u.id == selectedUser)?.email + ')' : 'انتخاب کاربر'"></span>
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <!-- پنل جستجو -->
                                <div x-show="open" @click.away="open = false"
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg max-h-60 overflow-auto">

                                    <!-- جستجو -->
                                    <div class="p-2 border-b border-gray-200 dark:border-gray-700">
                                        <input type="text" x-model="search"
                                               placeholder="جستجو نام یا ایمیل..."
                                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>

                                    <!-- نتایج -->
                                    <div class="py-1">
                                        <!-- لیست کاربران -->
                                        <template x-if="filteredUsers.length > 0">
                                            <template x-for="user in filteredUsers" :key="user.id">
                                                <div @click="selectUser(user.id)"
                                                     class="px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between">
                                                    <div>
                                                        <div class="text-gray-800 dark:text-gray-200 font-medium"
                                                             x-text="user.name"></div>
                                                        <div class="text-gray-500 dark:text-gray-400 text-sm"
                                                             x-text="user.email"></div>
                                                    </div>
                                                    <span x-show="selectedUser == user.id" class="text-blue-500">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </span>
                                                </div>
                                            </template>
                                        </template>

                                        <template x-if="filteredUsers.length === 0 && search">
                                            <div class="px-4 py-2 text-gray-500 dark:text-gray-400 text-center">
                                                کاربری یافت نشد
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- نمایش خطا -->
                            @error('editUserId')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- انتخاب پلن -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                پلن
                            </label>
                            <select wire:model="editPlanId"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white cursor-pointer">
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                                @endforeach
                            </select>
                            @error('editPlanId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        @if($editPlanDuration > 0)
                            <div class="bg-blue-50 dark:bg-blue-900/20 p-3 rounded-lg">
                                <p class="text-sm text-blue-700 dark:text-blue-300">
                                    مدت زمان اصلی پلن: <span class="font-bold">{{ $editPlanDuration }}</span> روز
                                </p>
                            </div>
                        @endif

                        <!-- تاریخ شروع (غیرقابل تغییر) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                تاریخ شروع <span class="text-xs text-gray-500">(غیرقابل تغییر)</span>
                            </label>
                            <input type="datetime-local"
                                   value="{{ $editStartDate }}"
                                   readonly
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 cursor-not-allowed">
                        </div>

                        <!-- تعداد روز اضافه شده -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                تعداد روز اضافه شده به اشتراک
                                @if($editExtraDays > 0)
                                    <span class="text-xs text-green-500">(+{{ $editExtraDays }} روز)</span>
                                @endif
                            </label>
                            <input type="number"
                                   wire:model.live="editExtraDays"
                                   min="0"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white">
                            @error('editExtraDays') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            <p class="text-xs text-gray-500 mt-1">
                                می‌توانید روزهای اضافه به اشتراک کاربر وارد کنید.
                            </p>
                        </div>

                        <!-- تاریخ پایان (محاسبه شده) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                تاریخ پایان (محاسبه شده)
                            </label>
                            <input type="datetime-local"
                                   value="{{ $editEndDate }}"
                                   readonly
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 cursor-not-allowed">
                            <p class="text-xs text-gray-500 mt-1">
                                مجموع مدت زمان:
                                <span class="font-bold">{{ $editPlanDuration }} روز</span> (پلن اصلی)
                                @if($editExtraDays > 0)
                                    + <span class="font-bold text-green-600">{{ $editExtraDays }} روز</span> (اضافه شده)
                                @endif
                                = <span
                                    class="font-bold text-blue-600">{{ $editPlanDuration + $editExtraDays }} روز</span>
                            </p>
                        </div>

                        <!-- انتخاب پرداخت (اختیاری) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                پرداخت مرتبط (اختیاری)
                            </label>
                            <select wire:model="editPaymentId"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white cursor-pointer">
                                <option value="">بدون پرداخت</option>
                                @if($editUserId)
                                    @foreach($this->getUserPayments($editUserId) as $payment)
                                        <option value="{{ $payment->id }}">
                                            {{ $payment->transaction_id }} - {{ number_format($payment->amount) }} تومان
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <!-- وضعیت فعال -->
                        <div class="flex items-center">
                            <input type="checkbox"
                                   wire:model="editIsActive"
                                   id="editIsActive"
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded ml-2 cursor-pointer">
                            <label for="editIsActive" class="text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                                اشتراک فعال باشد
                            </label>
                        </div>

                        <!-- دکمه‌های مودال -->
                        <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                            <button type="button"
                                    @click="closeEditModal()"
                                    :disabled="modalActionInProgress"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                لغو
                            </button>
                            <button type="submit"
                                    :disabled="modalActionInProgress"
                                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition duration-150 shadow-md cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                                <span x-show="modalActionInProgress" class="animate-spin">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                </span>
                                <span x-text="modalActionInProgress ? 'در حال ذخیره...' : 'ذخیره تغییرات'"></span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- مودال جزئیات اشتراک -->
    <div x-show="showActiveSubscriptionsDetailsModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-start justify-center bg-black/50 z-50 p-4 overflow-y-auto">

        <div x-show="showActiveSubscriptionsDetailsModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-lg w-full transform transition-all duration-300 mt-10 sm:mt-20">

            <!-- هدر مودال -->
            <h4 class="flex gap-x-1 text-xl font-semibold text-indigo-700 border-b pb-3 mb-4">
                <svg class="w-[26px] h-[26px] fill-transparent">
                    <use xlink:href="#icon-chart-square-bold-duotone"></use>
                </svg>
                <span>جزئیات اشتراک</span>
            </h4>

            <!-- محتوای مودال -->
            @if($activeSubscriptionsDetails)
                @php
                    $remainingDays = floor(\Carbon\Carbon::now()->diffInDays($activeSubscriptionsDetails->end_date, false));
                    $remainingDaysText = $remainingDays > 0 ? $remainingDays . ' روز' : 'منقضی شده';
                    $remainingDaysColor = $remainingDays > 7 ? 'green' : ($remainingDays > 3 ? 'yellow' : 'red');
                @endphp

                <div class="space-y-4">
                    <!-- ردیف ۱: کاربر -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                        <div class="text-sm text-blue-600 dark:text-blue-400 flex items-center gap-x-0.5 mb-2">
                            <svg class="w-[19px] h-[19px] fill-transparent">
                                <use xlink:href="#icon-user-rounded-bold-duotone"></use>
                            </svg>
                            <span class="font-semibold">کاربر</span>
                        </div>
                        <div class="grid grid-cols-1 gap-2">
                            <div class="text-base font-bold text-blue-800 dark:text-blue-300">
                                {{ $activeSubscriptionsDetails->user->name ?? 'نامشخص' }}
                            </div>
                            <div class="text-sm text-blue-600 dark:text-blue-400">
                                {{ $activeSubscriptionsDetails->user->email ?? 'ایمیل نامشخص' }}
                            </div>
                        </div>
                    </div>

                    <!-- ردیف ۲: پلن و وضعیت -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg">
                            <div class="text-sm text-purple-600 dark:text-purple-400 flex items-center gap-x-0.5 mb-2">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-crown-line-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold">پلن اشتراک</span>
                            </div>
                            <div class="text-base font-bold text-purple-800 dark:text-purple-300">
                                {{ $activeSubscriptionsDetails->plan->name ?? 'نامشخص' }}
                            </div>
                            @if($activeSubscriptionsDetails->plan)
                                <div class="text-sm text-purple-600 dark:text-purple-400 mt-1">
                                    مدت: {{ $activeSubscriptionsDetails->plan->duration_days }} روز
                                </div>
                            @endif
                        </div>

                        <div
                            class="bg-{{ $activeSubscriptionsDetails->is_active ? 'green' : 'red' }}-50 dark:bg-{{ $activeSubscriptionsDetails->is_active ? 'green' : 'red' }}-900/20 p-4 rounded-lg">
                            <div
                                class="text-sm text-{{ $activeSubscriptionsDetails->is_active ? 'green' : 'red' }}-600 dark:text-{{ $activeSubscriptionsDetails->is_active ? 'green' : 'red' }}-400 flex items-center gap-x-0.5 mb-2">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-check-square-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold">وضعیت اشتراک</span>
                            </div>
                            <div
                                class="text-base font-bold text-{{ $activeSubscriptionsDetails->is_active ? 'green' : 'red' }}-800 dark:text-{{ $activeSubscriptionsDetails->is_active ? 'green' : 'red' }}-300">
                                {{ $activeSubscriptionsDetails->is_active ? 'فعال' : 'غیرفعال' }}
                            </div>
                        </div>
                    </div>

                    <!-- ردیف ۳: تاریخ‌ها -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                            <div class="text-sm text-green-600 dark:text-green-400 flex items-center gap-x-0.5 mb-2">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-calendar-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold">تاریخ شروع</span>
                            </div>
                            <div class="text-base font-bold text-green-800 dark:text-green-300">
                                {{ verta($activeSubscriptionsDetails->start_date)->format('Y/m/d H:i') }}
                            </div>
                        </div>

                        <div
                            class="bg-{{ $remainingDaysColor }}-50 dark:bg-{{ $remainingDaysColor }}-900/20 p-4 rounded-lg">
                            <div
                                class="text-sm text-{{ $remainingDaysColor }}-600 dark:text-{{ $remainingDaysColor }}-400 flex items-center gap-x-0.5 mb-2">
                                <svg class="w-[19px] h-[19px] fill-transparent">
                                    <use xlink:href="#icon-calendar-bold-duotone"></use>
                                </svg>
                                <span class="font-semibold">تاریخ پایان</span>
                            </div>
                            <div
                                class="text-base font-bold text-{{ $remainingDaysColor }}-800 dark:text-{{ $remainingDaysColor }}-300">
                                {{ verta($activeSubscriptionsDetails->end_date)->format('Y/m/d H:i') }}
                            </div>
                            <div
                                class="text-sm text-{{ $remainingDaysColor }}-600 dark:text-{{ $remainingDaysColor }}-400 mt-1">
                                روزهای باقی‌مانده: {{ $remainingDaysText }}
                            </div>
                        </div>
                    </div>

                    <!-- ردیف ۴: پرداخت -->
                    <div class="bg-gray-50 dark:bg-gray-900/30 p-4 rounded-lg">
                        <div class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-x-0.5 mb-2">
                            <svg class="w-[19px] h-[19px] fill-transparent">
                                <use xlink:href="#icon-document-add-bold-duotone"></use>
                            </svg>
                            <span class="font-semibold">اطلاعات پرداخت</span>
                        </div>

                        @if($activeSubscriptionsDetails->payment)
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 dark:text-gray-300">شماره تراکنش:</span>
                                    <span class="font-mono text-gray-800 dark:text-gray-200">
                                    {{ $activeSubscriptionsDetails->payment->transaction_id ?? 'ندارد' }}
                                </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 dark:text-gray-300">مبلغ پرداختی:</span>
                                    <span class="font-bold text-green-600 dark:text-green-400">
                                    {{ number_format($activeSubscriptionsDetails->payment->amount ?? 0) }} تومان
                                </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 dark:text-gray-300">تاریخ پرداخت:</span>
                                    <span class="text-gray-800 dark:text-gray-200">
                                    {{ verta($activeSubscriptionsDetails->payment->created_at ?? now())->format('Y/m/d H:i') }}
                                </span>
                                </div>
                                @if($activeSubscriptionsDetails->payment->status ?? false)
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-700 dark:text-gray-300">وضعیت پرداخت:</span>
                                        <span class="px-2 py-1 text-xs rounded-full
                                              {{ $activeSubscriptionsDetails->payment->statusClasses()  }}">
                                        {{ $activeSubscriptionsDetails->payment->statusLabel() }}
                                    </span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="text-center py-4">
                                <div class="text-gray-500 dark:text-gray-400">
                                    <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="block">هیچ اطلاعات پرداختی ثبت نشده است</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- ردیف ۵: اطلاعات اضافی -->
                    <div class="bg-indigo-50 dark:bg-indigo-900/20 p-4 rounded-lg">
                        <div class="text-sm text-indigo-600 dark:text-indigo-400 flex items-center gap-x-0.5 mb-2">
                            <svg class="w-[19px] h-[19px] fill-transparent">
                                <use xlink:href="#icon-info-circle-bold-duotone"></use>
                            </svg>
                            <span class="font-semibold">اطلاعات اضافی</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <span class="text-gray-600 dark:text-gray-400 text-sm">تاریخ ایجاد:</span>
                                <div class="text-gray-800 dark:text-gray-200 font-medium">
                                    {{ verta($activeSubscriptionsDetails->created_at)->format('Y/m/d H:i') }}
                                </div>
                            </div>
                            <div>
                                <span class="text-gray-600 dark:text-gray-400 text-sm">آخرین بروزرسانی:</span>
                                <div class="text-gray-800 dark:text-gray-200 font-medium">
                                    {{ verta($activeSubscriptionsDetails->updated_at)->format('Y/m/d H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- دکمه بستن -->
            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <button
                    @click="closeDetailsModal()"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-xl transition duration-200 shadow-lg shadow-indigo-500/50 cursor-pointer"
                >
                    بستن
                </button>
            </div>
        </div>
    </div>


</div>
