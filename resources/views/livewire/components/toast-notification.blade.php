<div x-data="toastManager()" class="fixed top-5 right-5 z-[100] space-y-3">
    <style>
        @keyframes toast-progress {
            from { width: 100%; }
            to   { width: 0%; }
        }
    </style>

    <template x-for="(toast, index) in toasts" :key="toast.id">
        <div
            x-show="toast.show"
            x-cloak
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 transform translate-x-full scale-90"
            x-transition:enter-end="opacity-100 transform translate-x-0 scale-100"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 transform translate-x-0 scale-100"
            x-transition:leave-end="opacity-0 transform translate-x-full scale-90"
            x-transition:enter-end="transition-all duration-300"
            x-transition:leave-end="transition-all duration-300"
            class="relative py-4 px-2.5 rounded-xl shadow-2xl flex items-start justify-between overflow-hidden gap-x-5 min-w-[280px] max-w-sm border-r-4 hover:shadow-3xl cursor-pointer bg-white text-gray-800"
            :class="{
                'border-green-500': toast.type === 'success',
                'border-red-500': toast.type === 'error',
                'border-yellow-500': toast.type === 'warning',
                'border-blue-500': toast.type === 'info'
            }"
            @click="closeToast(toast.id)"
        >
            <!-- نوار رنگی کناری -->
            <div class="py-[21px] px-3px rounded-xl"
                 :class="{
                     'bg-green-500': toast.type === 'success',
                     'bg-red-500': toast.type === 'error',
                     'bg-yellow-500': toast.type === 'warning',
                     'bg-blue-500': toast.type === 'info'
                 }">
            </div>

            <!-- محتوای نوتیفیکیشن -->
            <div class="flex-1">
                <h5 class="font-semibold"
                    :class="{
                        'text-green-500': toast.type === 'success',
                        'text-red-500': toast.type === 'error',
                        'text-yellow-500': toast.type === 'warning',
                        'text-blue-500': toast.type === 'info'
                    }"
                    x-text="toast.title">
                </h5>
                <div class="text-xs font-semibold pt-0.5" x-text="toast.message"></div>
            </div>

            <!-- دکمه بستن -->
            <button @click.stop="closeToast(toast.id)"
                    class="p-1 rounded-sm transition-colors duration-150 cursor-pointer"
                    :class="{
                        'bg-green-100 text-green-600': toast.type === 'success',
                        'bg-red-100 text-red-600': toast.type === 'error',
                        'bg-yellow-100 text-yellow-600': toast.type === 'warning',
                        'bg-blue-100 text-blue-600': toast.type === 'info'
                    }">
                <svg class="w-18px h-18px" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Progress Bar -->
            <div class="absolute bottom-0 left-0 h-1 rounded-full"
                 :class="{
                     'bg-green-500': toast.type === 'success',
                     'bg-red-500': toast.type === 'error',
                     'bg-yellow-500': toast.type === 'warning',
                     'bg-blue-500': toast.type === 'info'
                 }"
                 :style="{
                     animation: `toast-progress ${toast.duration}ms linear forwards`
                 }">
            </div>
        </div>
    </template>
</div>


<script>
    function toastManager() {
        return {
            toasts: [],

            init() {
                window.addEventListener('toast-notification', event => {
                    const data = event.detail[0] || {};
                    this.addToast({
                        title: data.title || '',
                        message: data.message || '',
                        type: data.type || 'success',
                        duration: data.duration || 3000
                    });
                });
            },

            addToast(data) {
                const id = Date.now() + Math.random();

                const toast = {
                    id,
                    title: data.title,
                    message: data.message,
                    type: data.type,
                    duration: data.duration,
                    show: true
                };

                this.toasts.unshift(toast);

                setTimeout(() => this.closeToast(id), data.duration);
            },

            closeToast(id) {
                const toastIndex = this.toasts.findIndex(t => t.id === id);
                if (toastIndex === -1) return;

                this.toasts[toastIndex].show = false;

                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 300);
            }
        }
    }

</script>
