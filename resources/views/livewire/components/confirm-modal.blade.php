<div x-data="{
    show: @entangle('show'),
    modalId: '{{ $modalId }}',
    init() {
        this.$watch('show', (value) => {
            if (value) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        });

        // گوش دادن به ایونت‌های خارجی با modalId
        Livewire.on('openConfirmModal', (params) => {
            if (params.modalId === this.modalId) {
                this.show = true;
            }
        });

        Livewire.on('closeConfirmModal', (modalId) => {
            if (!modalId || modalId === this.modalId) {
                this.show = false;
            }
        });
    }
}"
     x-show="show"
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

    <div x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md flex flex-col transform transition-all duration-300">

        <div class="w-full">
            <!-- ساختار هدر -->
            <div class="flex flex-col">
                <div class="flex items-center gap-x-1.5">
                    <!-- آیکون داینامیک -->
                    <div class="p-2 {{ $this->getIconBgColor() }} rounded-full flex-shrink-0">
                        @if($icon === 'danger')
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        @elseif($icon === 'warning')
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        @elseif($icon === 'success')
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        @elseif($icon === 'info')
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        @endif
                    </div>

                    <h3 class="text-lg leading-6 font-bold {{ $this->getTitleColor() }}">{{ $title }}</h3>
                </div>

                <div class="mt-3 mr-4">
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        {{ $content }}
                    </p>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                <button x-on:click="show = false"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                    {{ $cancelButtonText }}
                </button>
                <button wire:click="confirm"
                        class="px-4 py-2 text-sm font-medium text-white {{ $this->getConfirmButtonColor() }} rounded-lg transition duration-150 shadow-md cursor-pointer">
                    {{ $confirmButtonText }}
                </button>
            </div>
        </div>
    </div>
</div>
