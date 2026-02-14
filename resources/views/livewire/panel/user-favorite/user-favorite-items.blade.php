<div class="w-full"
     x-data="{
    showEditModal: false,
    showDeleteListModal: false,
    showDeleteItemModal: false,
    init() {
        // وقتی نام لیست ویرایش شد، مودال رو ببند
        this.$wire.$on('list-updated', () => {
            this.showEditModal = false;
        });

        // مقداردهی اولیه input با نام لیست زمانی که مودال باز میشه
        this.$watch('showEditModal', (newVal) => {
            if (newVal) {
                // تاخیر کوچک برای اطمینان از اینکه مودال کاملا باز شده
                setTimeout(() => {
                    // مقداردهی input با نام فعلی لیست
                    if (this.$wire.list && this.$wire.list.name) {
                        this.$wire.listNameInput = this.$wire.list.name;
                    }
                    // فوکوس روی input
                    document.getElementById('listNameInput')?.focus();
                }, 100);
            } else {
                // پاک کردن input وقتی مودال بسته میشه
                this.$wire.listNameInput = '';
            }
        });

        // هندل کردن eventهای باز شدن مودال‌ها
        this.$wire.$on('show-delete-list-modal', () => {
            this.showDeleteListModal = true;
            document.body.style.overflow = 'hidden';
        });

        this.$wire.$on('show-delete-item-modal', () => {
            this.showDeleteItemModal = true;
            document.body.style.overflow = 'hidden';
        });

        // اضافه کردن event برای بستن مودال حذف لیست
        this.$wire.$on('close-delete-list-modal', () => {
            this.showDeleteListModal = false;
            document.body.style.overflow = 'auto';
        });

        this.$wire.$on('close-delete-item-modal', () => {
            this.showDeleteItemModal = false;
            document.body.style.overflow = 'auto';
        });
    },
    closeModal(modalName) {
        this[modalName] = false;
        document.body.style.overflow = 'auto';
    }
}">

    {{-- مودال ویرایش لیست --}}
    <div x-show="showEditModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-[2px] dark:bg-black/30"
         x-transition.opacity.duration.300ms style="display:none">

        <div x-show="showEditModal" @click.outside="showEditModal = false" @keydown.escape.window="showEditModal = false"
             class="bg-white dark:bg-gray-900 mt-[30px] rounded-2xl overflow-hidden shadow-2xl w-full max-w-[74vh] md:max-w-lg
                    flex flex-col border border-gray-200 dark:border-gray-700/60 max-h-[74vh] md:max-h-[80vh]"
             x-transition.scale.duration.250ms style="max-height:80vh">

            {{-- هدر مودال --}}
            <div class="px-6 py-4 sticky top-0 bg-white dark:bg-gray-900 z-10 flex items-center justify-between border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 select-none">
                    ویرایش لیست
                </h3>
                <button @click="showEditModal = false"
                        class="p-1 rounded-md bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700
                               text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            {{-- بدنه مودال --}}
            <div class="px-6 py-6 overflow-y-auto flex-1" style="max-height:calc(80vh - 130px)">
                <div class="max-w-md mx-auto">
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-1 select-none">
                            ویرایش لیست
                        </h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 select-none">
                            نام جدید لیست را وارد کنید
                        </p>
                    </div>

                    <form wire:submit.prevent="saveList" class="space-y-4">
                        <div>
                            <label for="listNameInput" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 select-none">
                                نام لیست
                            </label>
                            <input type="text"
                                   id="listNameInput"
                                   wire:model="listNameInput"
                                   class="w-full px-3 py-2.5 text-sm bg-white dark:bg-gray-800
                                          border border-gray-300 dark:border-gray-700 rounded-lg
                                          text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400
                                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                          transition duration-300"
                                   placeholder="نام جدید لیست"
                                   maxlength="50"
                                   required
                                   autofocus>
                            @error('listNameInput')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- دکمه‌های عملیات --}}
                        <div class="flex gap-3 pt-2">
                            <button type="button"
                                    @click="showEditModal = false"
                                    class="w-1/2 px-4 py-2.5 text-sm bg-gray-100 dark:bg-gray-800
                                           hover:bg-gray-200 dark:hover:bg-gray-700
                                           text-gray-700 dark:text-gray-300 rounded-lg transition duration-300
                                           cursor-pointer select-none">
                                انصراف
                            </button>
                            <button type="submit"
                                    wire:loading.attr="disabled"
                                    :disabled="!$wire.listNameInput.trim()"
                                    class="w-1/2 px-4 py-2.5 text-sm bg-gradient-to-r from-indigo-600 to-indigo-700
                                           hover:from-indigo-700 hover:to-indigo-800 text-white rounded-lg
                                           transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed
                                           cursor-pointer select-none">
                                <span wire:loading.remove wire:target="saveList">
                                    ذخیره تغییرات
                                </span>
                                <span wire:loading wire:target="saveList">
                                    <svg class="animate-spin h-5 w-5 mx-auto text-white"
                                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>
                        </div>

                        {{-- دکمه حذف لیست --}}
                        <div class="pt-2 hidden">
                            <button type="button"
                                    wire:click="deleteList"
                                    wire:confirm="آیا از حذف این لیست مطمئن هستید؟"
                                    class="w-full px-4 py-2.5 text-sm bg-red-100 dark:bg-red-900/20
                                           hover:bg-red-200 dark:hover:bg-red-900/40
                                           text-red-700 dark:text-red-400 rounded-lg
                                           border border-red-200 dark:border-red-800
                                           transition duration-300 cursor-pointer select-none">
                                <svg class="w-5 h-5 inline-block ml-1" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                حذف لیست
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- فوتر مودال --}}
            <div class="px-6 py-3 text-center text-xs text-gray-500 dark:text-gray-400
                        border-t border-gray-200 dark:border-gray-700 sticky bottom-0
                        bg-white dark:bg-gray-900">
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"
                              clip-rule="evenodd"></path>
                    </svg>
                    <span class="select-none">
                        نام لیست باید بین ۳ تا ۵۰ کاراکتر باشد
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- مودال حذف لیست --}}
    <div x-show="showDeleteListModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-[2px] dark:bg-black/30"
         x-transition.opacity.duration.300ms style="display:none">

        <div x-show="showDeleteListModal"
             @click.outside="closeModal('showDeleteListModal')"
             @keydown.escape.window="closeModal('showDeleteListModal')"
             class="bg-white dark:bg-gray-900 mt-[30px] rounded-2xl overflow-hidden shadow-2xl w-full max-w-[74vh] md:max-w-lg
                flex flex-col border border-gray-200 dark:border-gray-700/60 max-h-[74vh] md:max-h-[80vh]"
             x-transition.scale.duration.250ms style="max-height:80vh">

            {{-- هدر مودال --}}
            <div
                class="px-6 py-4 sticky top-0 bg-white dark:bg-gray-900 z-10 flex items-center justify-between border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 select-none flex items-center gap-2">
                    <div class="p-2 bg-red-100 dark:bg-red-900/20 rounded-full">
                        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </div>
                    تأیید حذف لیست
                </h3>
                <button @click="closeModal('showDeleteListModal')"
                        class="p-1 rounded-md bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700
                           text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            {{-- بدنه مودال --}}
            <div class="px-6 py-6 overflow-y-auto flex-1" style="max-height:calc(80vh - 130px)">
                <div class="max-w-md mx-auto">
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-1 select-none">
                            حذف لیست
                        </h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 select-none">
                            آیا مطمئن هستید که می‌خواهید این لیست را حذف کنید؟
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div
                            class="bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-800 rounded-xl p-4 select-none">
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                لیست
                                <span class="text-red-600 dark:text-red-400 font-medium">
                                "{{ $list->name ?? '' }}"
                            </span>
                                حذف خواهد شد.
                            </p>
                            <p class="text-xs text-red-600 dark:text-red-400 mt-2 font-medium">
                                ⚠️ این عمل غیرقابل بازگشت است و {{ $items->count() }} آیتم داخل این لیست نیز حذف خواهند
                                شد.
                            </p>
                        </div>

                        {{-- دکمه‌های عملیات --}}
                        <div class="flex gap-3 pt-2">
                            <button type="button"
                                    @click="closeModal('showDeleteListModal')"
                                    class="w-1/2 px-4 py-2.5 text-sm bg-gray-100 dark:bg-gray-800
                                       hover:bg-gray-200 dark:hover:bg-gray-700
                                       text-gray-700 dark:text-gray-300 rounded-lg transition duration-300
                                       cursor-pointer select-none">
                                لغو
                            </button>
                            <button type="button"
                                    wire:click="deleteList"
                                    wire:loading.attr="disabled"
                                    class="w-1/2 px-4 py-2.5 text-sm bg-gradient-to-r from-red-600 to-red-700
                                       hover:from-red-700 hover:to-red-800 text-white rounded-lg
                                       transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed
                                       cursor-pointer select-none">
                            <span wire:loading.remove wire:target="deleteList">
                                حذف لیست
                            </span>
                                <span wire:loading wire:target="deleteList">
                                <svg class="animate-spin h-5 w-5 mx-auto text-white" xmlns="http://www.w3.org/2000/svg"
                                     fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- فوتر مودال --}}
            <div class="px-6 py-3 text-center text-xs text-gray-500 dark:text-gray-400
                    border-t border-gray-200 dark:border-gray-700 sticky bottom-0
                    bg-white dark:bg-gray-900">
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                              clip-rule="evenodd"></path>
                    </svg>
                    <span class="select-none">
                    پس از حذف، امکان بازیابی لیست و آیتم‌های آن وجود ندارد
                </span>
                </div>
            </div>
        </div>
    </div>

    {{-- مودال حذف آیتم --}}
    <div x-show="showDeleteItemModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-[2px] dark:bg-black/30"
         x-transition.opacity.duration.300ms style="display:none">

        <div x-show="showDeleteItemModal"
             @click.outside="closeModal('showDeleteItemModal')"
             @keydown.escape.window="closeModal('showDeleteItemModal')"
             class="bg-white dark:bg-gray-900 mt-[30px] rounded-2xl overflow-hidden shadow-2xl w-full max-w-[74vh] md:max-w-lg
                flex flex-col border border-gray-200 dark:border-gray-700/60 max-h-[74vh] md:max-h-[80vh]"
             x-transition.scale.duration.250ms style="max-height:80vh">

            {{-- هدر مودال --}}
            <div
                class="px-6 py-4 sticky top-0 bg-white dark:bg-gray-900 z-10 flex items-center justify-between border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 select-none flex items-center gap-2">
                    <div class="p-2 bg-red-100 dark:bg-red-900/20 rounded-full">
                        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </div>
                    تأیید حذف آیتم
                </h3>
                <button @click="closeModal('showDeleteItemModal')"
                        class="p-1 rounded-md bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700
                           text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            {{-- بدنه مودال --}}
            <div class="px-6 py-6 overflow-y-auto flex-1" style="max-height:calc(80vh - 130px)">
                <div class="max-w-md mx-auto">
                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-1 select-none">
                            حذف از لیست
                        </h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 select-none">
                            آیا مطمئن هستید که می‌خواهید این آیتم را از لیست حذف کنید؟
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div
                            class="bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-800 rounded-xl p-4 select-none">
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                {{ $itemTypeToDelete }}
                                <span class="text-red-600 dark:text-red-400 font-medium">
                                "{{ $itemNameToDelete }}"
                            </span>
                                از لیست حذف خواهد شد.
                            </p>
                            <p class="text-xs text-red-600 dark:text-red-400 mt-2 font-medium">
                                ⚠️ این عمل غیرقابل بازگشت است.
                            </p>
                        </div>

                        {{-- دکمه‌های عملیات --}}
                        <div class="flex gap-3 pt-2">
                            <button type="button"
                                    @click="closeModal('showDeleteItemModal')"
                                    class="w-1/2 px-4 py-2.5 text-sm bg-gray-100 dark:bg-gray-800
                                       hover:bg-gray-200 dark:hover:bg-gray-700
                                       text-gray-700 dark:text-gray-300 rounded-lg transition duration-300
                                       cursor-pointer select-none">
                                لغو
                            </button>
                            <button type="button"
                                    wire:click="deleteItem"
                                    wire:loading.attr="disabled"
                                    class="w-1/2 px-4 py-2.5 text-sm bg-gradient-to-r from-red-600 to-red-700
                                       hover:from-red-700 hover:to-red-800 text-white rounded-lg
                                       transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed
                                       cursor-pointer select-none">
                            <span wire:loading.remove wire:target="deleteItem">
                                حذف آیتم
                            </span>
                                <span wire:loading wire:target="deleteItem">
                                <svg class="animate-spin h-5 w-5 mx-auto text-white" xmlns="http://www.w3.org/2000/svg"
                                     fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- فوتر مودال --}}
            <div class="px-6 py-3 text-center text-xs text-gray-500 dark:text-gray-400
                    border-t border-gray-200 dark:border-gray-700 sticky bottom-0
                    bg-white dark:bg-gray-900">
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                              clip-rule="evenodd"></path>
                    </svg>
                    <span class="select-none">
                    پس از حذف، امکان بازیابی آیتم در لیست وجود ندارد
                </span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-4">
        <div class="flex items-center justify-between gap-4 mb-2.5 px-1">
            {{-- فلش برگشت --}}
            <a href="{{ route('panel.user-favorite-lists') }}"
               wire:navigate
               data-tooltip="بازگشت"
               class="flex p-1 items-center select-none gap-2 bg-gray-100 hover:bg-gray-200 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white border border-gray-300 hover:border-gray-400 transition-colors rounded-[5px] cursor-pointer tooltip tooltip-top">
{{--                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>--}}
{{--                </svg>--}}
                <svg class="w-6 h-6 fill-transparent">
                    <use xlink:href="#icon-alt-arrow-right"></use>
                </svg>
                <span class="text-sm hidden">بازگشت به لیست‌ها</span>
            </a>

            <div class="flex gap-2">
                {{-- دکمه ویرایش لیست --}}
                <button @click="showEditModal = true"
                        class="p-1 text-white rounded-[5px] bg-indigo-600 hover:bg-indigo-700 cursor-pointer border border-transparent tooltip tooltip-top transition-colors"
                        data-tooltip="ویرایش لیست">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-pen-new-square-line-duotone"></use>
                    </svg>
                </button>

                {{-- دکمه حذف لیست --}}
                <button @click="showDeleteListModal = true"
                        class="p-1 text-white rounded-[5px] bg-red-600 hover:bg-red-700 cursor-pointer border border-transparent tooltip tooltip-top transition-colors"
                        data-tooltip="حذف لیست">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-trash-bin-minimalistic-line-duotone"></use>
                    </svg>
                </button>
            </div>

            <h2 class="text-lg font-bold text-gray-900 dark:text-white hidden select-none">{{ $list->name ?? '' }}</h2>
        </div>

        {{-- نمایش آیتم‌های لیست --}}
        @if($isLoading)
            <div class="text-center py-10">
                <div
                    class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-indigo-500 border-r-transparent"></div>
                <p class="text-gray-500 dark:text-gray-400 mt-2 select-none">در حال بارگیری لیست...</p>
            </div>
        @elseif(!$list)
            <div class="text-center py-10">
                <div
                    class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 text-center text-gray-500 dark:text-gray-400 select-none">
                    لیست پیدا نشد یا دسترسی ندارید!
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-4">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-gray-900 dark:text-white font-bold text-lg select-none">
                        {{ $list->name }}
                    </h2>
                    <span class="text-gray-500 dark:text-gray-400 text-sm select-none">
                        {{ $items->count() }} آیتم
                    </span>
                </div>

                @if($items->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                        @foreach($items as $item)
                            @php
                                $model = $item->item_type === 'movie'
                                    ? $item->movie
                                    : $item->series;

                                if (!$model) {
                                    continue;
                                }

                                $img = $model->primaryMedia->first()->url ?? '/no-image.jpg';
                                $title = $model->title ?? 'بدون عنوان';
                                $releaseYear = null;
                                $imdbRating = null;

                                if ($model->details && $model->details->release_year) {
                                    $releaseYear = $model->details->release_year;
                                }

                                if ($model->details && $model->details->imdb_rating) {
                                    $imdbRating = $model->details->imdb_rating;
                                }

                                if ($item->item_type === 'movie') {
                                    $imdbId = $model->details->imdb_id ?? $model->id;
                                    $slug = $model->slug ?? Str::slug($model->title);
                                    $url = route('movie.single', [
                                        'imdbId' => $imdbId,
                                        'slug' => $slug
                                    ]);
                                } else {
                                    $imdbId = $model->details->imdb_id ?? $model->id;
                                    $slug = $model->slug ?? Str::slug($model->title);
                                    $url = route('series.single', [
                                        'imdbId' => $imdbId,
                                        'slug' => $slug
                                    ]);
                                }
                            @endphp

                            <div class="relative">
                                <div class="flex gap-4 p-3 rounded-xl transition-all duration-300
                                                  bg-gray-50 dark:bg-gray-800/50 hover:bg-gray-100 dark:hover:bg-gray-700/80
                                                  border border-gray-200 dark:border-gray-700 group">

                                    {{-- عکس که لینک داره --}}
                                    <a href="{{ $url }}" class="relative flex-shrink-0" wire:navigate>
                                        <img src="{{ $img }}"
                                             alt="{{ $title }}"
                                             class="rounded-lg w-16 h-24 object-cover shadow-md hover:shadow-lg transition-shadow duration-300 select-none">
                                    </a>

                                    {{-- اطلاعات --}}
                                    <div class="flex-1 min-w-0 flex flex-col justify-center gap-2.5">
                                        {{-- عنوان که لینک داره --}}
                                        <a href="{{ $url }}" class="block" wire:navigate>
                                            <p class="font-bold text-base leading-snug
                                                           text-gray-900 dark:text-white
                                                           hover:text-indigo-600 dark:hover:text-indigo-400
                                                           transition truncate select-none">
                                                {{ $title }}
                                            </p>
                                        </a>

                                        {{-- اطلاعات فرعی --}}
                                        <div class="flex items-center gap-3 flex-wrap">
                                            {{-- نوع --}}
                                            <span class="text-xs px-2 select-none py-0.5 rounded-full font-semibold
                                                {{ $item->item_type === 'movie'
                                                ? 'bg-blue-200 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400'
                                                : 'bg-purple-200 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400' }}">
                                                {{ $item->item_type === 'movie' ? 'فیلم' : 'سریال' }}
                                            </span>

                                            {{-- سال انتشار --}}
                                            @if($releaseYear)
                                                <div class="text-xs py-1 px-2 rounded-full text-green-800 bg-green-200 dark:text-gray-400 select-none">
                                                    <span class="block -mb-3px font-semibold">{{ $releaseYear }}</span>
                                                </div>
                                            @endif

                                            {{-- امتیاز IMDB --}}
                                            @if($imdbRating)
                                                <div
                                                    class="flex items-center justify-center bg-yellow-100 dark:bg-yellow-600/20 py-0.5 px-1.5 gap-1 text-xs text-amber-600 dark:text-amber-400 flex items-center rounded-full select-none">
                                                    <svg class="w-4 h-4 fill-transparent">
                                                        <use xlink:href="#icon-star-bold-duotone"></use>
                                                    </svg>
                                                    <span
                                                        class="-mb-1 font-semibold">{{ number_format($imdbRating, 1) }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- دکمه حذف --}}
                                        <div class="flex justify-end">
                                            <button wire:click="openDeleteItemModal({{ $item->id }})"
                                                    class="relative w-max py-1 px-18px bg-indigo-600 hover:bg-indigo-700 text-white
                                                               rounded-full flex items-center justify-center
                                                               transition-all duration-200 transform
                                                               shadow-lg text-sm cursor-pointer select-none">
                                                حذف
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-gray-500 dark:text-gray-400 text-center py-10">
                        این لیست خالیه 🙂
                        برو از فیلم‌ها اضافه کن 🎬
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
