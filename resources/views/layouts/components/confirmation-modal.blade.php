@props([
    'modalId' => 'confirmation-modal',
    'title' => 'تأیید عملیات',
    'message' => 'آیا از انجام این عملیات مطمئن هستید؟',
    'messageParts' => [],
    'warningText' => ' توجه: این عمل غیرقابل بازگشت است!',
    'confirmButtonText' => 'تأیید',
    'cancelButtonText' => 'لغو',
    'icon' => 'exclamation-triangle',
    'type' => 'warning', // warning, danger, info, success
    'bullets' => [],
    'action' => null,
    'actionParams' => [],
    'confirmLoading' => false,
    'livewireIgnore' => true,
])

<div x-data="{
    showModal: false,
    loading: false,
    modalData: {
        title: @js($title),
        message: @js($message),
        messageParts: @js($messageParts),
        warningText: @js($warningText),
        itemName: null,
        itemId: null,
        icon: @js($icon),
        type: @js($type),
        bullets: @js($bullets),
        action: @js($action),
        actionParams: {},
        confirmButtonText: @js($confirmButtonText)
    },

    init() {
        this.$watch('showModal', (value) => {
            document.body.style.overflow = value ? 'hidden' : 'auto';
        });

        // Event listener برای باز کردن مودال
        window.addEventListener('open-{{ $modalId }}', (event) => {
            this.openModal(event.detail);
        });

        // Event listener برای بستن مودال
        window.addEventListener('close-{{ $modalId }}', () => {
            this.closeModal();
        });
    },

    openModal(data) {
        // داده‌ها را به modalData اضافه کن
        this.modalData.itemName = data.itemName || data.userName || null;
        this.modalData.itemId = data.itemId || data.userId || null;

        // اصلاح شده: actionParams باید به درستی دریافت شود
        if (data.actionParams) {
            this.modalData.actionParams = data.actionParams;
        } else if (data.userId) {
            this.modalData.actionParams = { userId: data.userId };
        } else if (data.itemId) {
            this.modalData.actionParams = { userId: data.itemId };
        }

        console.log('Modal data:', this.modalData); // برای دیباگ

        this.showModal = true;
    },

    closeModal() {
        this.showModal = false;
        this.loading = false;
    },

    getIconPath() {
        const icons = {
            'exclamation-triangle': 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
            'trash': 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
            'information-circle': 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'check-circle': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
        };
        return icons[this.modalData.icon] || icons['exclamation-triangle'];
    },

    getTypeStyles() {
        const styles = {
            warning: {
                bgIcon: 'bg-yellow-50 dark:bg-yellow-900/50',
                bg: 'bg-yellow-50 dark:bg-yellow-900/20',
                border: 'border-yellow-100 dark:border-yellow-800',
                text: 'text-yellow-700 dark:text-yellow-400',
                text2: 'text-yellow-600 dark:text-yellow-300',
                textItemName: 'text-yellow-600 dark:text-yellow-400',
                icon: 'text-yellow-600 dark:text-yellow-400',
                iconBg: 'bg-yellow-100 dark:bg-yellow-800/50',
                button: 'bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700'
            },
            danger: {
                bgIcon: 'bg-red-50 dark:bg-red-900/50',
                bg: 'bg-red-50 dark:bg-red-900/20',
                border: 'border-red-100 dark:border-red-800',
                text: 'text-red-700 dark:text-red-400',
                text2: 'text-red-600 dark:text-red-300',
                textItemName: 'text-red-600 dark:text-red-400',
                icon: 'text-red-600 dark:text-red-400',
                iconBg: 'bg-red-100 dark:bg-red-800/50',
                button: 'bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700'
            },
            info: {
                bgIcon: 'bg-blue-50 dark:bg-blue-900/50',
                bg: 'bg-blue-50 dark:bg-blue-900/20',
                border: 'border-blue-100 dark:border-blue-800',
                text: 'text-blue-700 dark:text-blue-400',
                text2: 'text-blue-600 dark:text-blue-300',
                textItemName: 'text-blue-600 dark:text-blue-400',
                icon: 'text-blue-600 dark:text-blue-400',
                iconBg: 'bg-blue-100 dark:bg-blue-800/50',
                button: 'bg-gradient-to-r from-blue-500 to-cyan-600 hover:from-blue-600 hover:to-cyan-700'
            },
            success: {
                bgIcon: 'bg-green-50 dark:bg-green-900/50',
                bg: 'bg-green-50 dark:bg-green-900/20',
                border: 'border-green-100 dark:border-green-800',
                text: 'text-green-700 dark:text-green-400',
                text2: 'text-green-600 dark:text-green-300',
                textItemName: 'text-green-600 dark:text-green-400',
                icon: 'text-green-600 dark:text-green-400',
                iconBg: 'bg-green-100 dark:bg-green-800/50',
                button: 'bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700'
            }
        };
        return styles[this.modalData.type] || styles.warning;
    },

    confirmAction() {
        this.loading = true;

        console.log('Confirming action with:', this.modalData); // برای دیباگ

        // اگر action مشخص شده باشد
        if (this.modalData.action) {
            // بررسی وجود userId در actionParams
            const userId = this.modalData.actionParams?.userId;
            if (userId) {
                // فراخوانی متد Livewire با پارامتر userId
                @this.call(this.modalData.action, userId);
            } else {
                console.error('userId not found in actionParams');
                this.loading = false;
            }
        } else {
            console.error('No action specified');
            this.loading = false;
        }

        // 1.5 ثانیه صبر کن و مودال را ببند
        setTimeout(() => {
            this.closeModal();
        }, 1500);
    }
}" x-cloak {{ $livewireIgnore ? 'wire:ignore.self' : '' }}>

    <!-- مودال -->
    <div x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4">

        <!-- Backdrop -->
        <div @click="closeModal()" class="absolute inset-0 bg-black/50"></div>

        <!-- محتوای مودال -->
        <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-8"
            class="relative bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 
                rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200 dark:border-gray-700">

            <!-- حالت لودینگ -->
            <div x-show="loading"
                class="absolute inset-0 bg-white/80 dark:bg-gray-900/80 z-10 
                    flex flex-col items-center justify-center p-8">
                <div class="gradient-spinner mb-4" style="width: 40px; height: 40px;"></div>
                <p class="text-gray-700 dark:text-gray-300 font-medium animate-pulse">
                    در حال انجام عملیات...
                </p>
            </div>

            <!-- هدر -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2" :class="getTypeStyles().bgIcon + ' rounded-lg'">
                            <svg class="w-6 h-6" :class="getTypeStyles().icon" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    :d="getIconPath()" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 dark:text-white text-lg" x-text="modalData.title"></h3>
                            <div x-show="modalData.itemName" class="text-sm text-gray-500 dark:text-gray-400">
                                کاربر: <span x-text="modalData.itemName"
                                    class="font-medium text-indigo-600 dark:text-indigo-400"></span>
                            </div>
                        </div>
                    </div>
                    <button @click="closeModal()"
                        class="p-2 text-gray-400 hover:text-gray-600 dark:text-white dark:hover:text-gray-100 
                            bg-gray-100 hover:bg-gray-200 dark:bg-gray-600 dark:hover:bg-gray-700 rounded-lg transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- محتوا -->
            <div class="p-6 max-h-[50vh] overflow-y-auto">
                {{-- <p class="text-gray-700 dark:text-gray-300 leading-relaxed" x-text="modalData.message"></p>
                <div x-show="modalData.itemName" class="mt-2">
                    <p class="font-medium text-red-600 dark:text-red-400">
                        ⚠️ آیا از حذف کاربر <span x-text="modalData.itemName" class="font-bold"></span> مطمئن هستید؟
                    </p>
                </div> --}}

                <div class="text-gray-700 dark:text-gray-300 leading-relaxed">
                    <template x-if="modalData.messageParts && modalData.messageParts.length === 2">
                        <div>
                            <span>{{ $messageParts[0] ?? 'آیا از حذف کاربر' }}</span>
                            <template x-if="modalData.itemName">
                                <span x-text="' ' + modalData.itemName" class="font-bold"
                                    :class="getTypeStyles().textItemName"></span>
                            </template>
                            <span>{{ ' ' . ($messageParts[1] ?? 'مطمئن هستید؟') }}</span>
                        </div>
                    </template>
                    <template x-if="!modalData.messageParts || modalData.messageParts.length !== 2">
                        <p x-text="modalData.message"></p>
                    </template>
                </div>

                <template x-if="modalData.bullets && modalData.bullets.length > 0">
                    <div class="mt-4 p-4 rounded-lg border" :class="getTypeStyles().bg + ' ' + getTypeStyles().border">
                        <div class="flex items-start gap-3">
                            <div class="p-1.5 rounded-full" :class="getTypeStyles().iconBg">
                                <svg class="w-5 h-5" :class="getTypeStyles().icon" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p x-text="modalData.warningText" class="text-sm font-medium"
                                    :class="getTypeStyles().text"></p>
                                {{-- <ul class="*:text-xs *:list-disc *:list-outside mt-1 pr-3.5">
                                    <template x-for="(bullet, index) in modalData.bullets" :key="index">
                                        {{-- <li class="flex items-start gap-1.5" :class="getTypeStyles().text2">
                                            <span class="mt-1">•</span>
                                            <span x-text="bullet"></span>
                                        </li> --}}
                                <li x-text="bullet" class="flex items-start gap-1.5" :class="getTypeStyles().text2">
                                    {{-- <span class="mt-1">•</span>
                                            <span x-text="bullet"></span>
                                        </li>
                                    </template>
                                </ul> --}}
                                    <ul class="*:text-xs *:list-disc *:list-outside mt-1 pr-3.5 space-y-1">
                                        <template x-for="(bullet, index) in modalData.bullets" :key="index">
                                            <li x-text="bullet" class=":class="getTypeStyles().text2"></li>
                                        </template>
                                    </ul>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- دکمه‌های عمل -->
            <div class="p-6 pt-4 flex gap-3">
                <button @click="closeModal()"
                    class="flex-1 py-3 px-4 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 
                        rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition duration-200 cursor-pointer">
                    {{ $cancelButtonText }}
                </button>
                <button x-bind:disabled="loading" @click="confirmAction()"
                    :class="(loading ? 'opacity-70 cursor-not-allowed ' : '') + getTypeStyles().button"
                    class="flex-1 py-3 px-4 text-white rounded-lg hover:shadow-lg transition duration-200 
                        flex items-center justify-center gap-2 cursor-pointer">
                    <template x-if="loading">
                        <div class="gradient-spinner" style="width: 20px; height: 20px;"></div>
                    </template>
                    <span x-text="loading ? 'در حال انجام...' : modalData.confirmButtonText"></span>
                </button>
            </div>
        </div>
    </div>
</div>
