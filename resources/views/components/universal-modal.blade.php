@props([
    'id' => null,
    'title' => '',
    'size' => 'md',
    'closeable' => true,
    'showCloseButton' => true,
    'showBackdrop' => true,
    'centered' => true,
    'scrollable' => false,
    'static' => false, // اگر true باشد، با کلیک روی backdrop بسته نمی‌شود
])

@php
    $modalId = $id ?? 'modal-' . uniqid();

    $sizeClasses = [
        'xs' => 'max-w-xs',
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '3xl' => 'max-w-3xl',
        '4xl' => 'max-w-4xl',
        '5xl' => 'max-w-5xl',
        '6xl' => 'max-w-6xl',
        '7xl' => 'max-w-7xl',
        'full' => 'max-w-full mx-4',
    ];

    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

<div id="{{ $modalId }}"
     x-data="{
         show: false,
         close() {
             if (!@js($static)) {
                 this.show = false;
                 setTimeout(() => {
                     if (window.ModalSystem) {
                         window.ModalSystem.close('{{ $modalId }}');
                     }
                 }, 300);
             }
         },
         handleBackdropClick() {
             if (@js($closeable) && !@js($static)) {
                 this.close();
             }
         },
         handleEscape(e) {
             if (e.key === 'Escape' && @js($closeable) && !@js($static)) {
                 this.close();
             }
         }
     }"
     x-init="
         $watch('show', value => {
             if (value) {
                 document.addEventListener('keydown', handleEscape);

                 // Focus trap
                 setTimeout(() => {
                     const focusable = $el.querySelector('[autofocus]') ||
                                       $el.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex=\"-1\"])');
                     if (focusable) focusable.focus();
                 }, 100);
             } else {
                 document.removeEventListener('keydown', handleEscape);
             }
         });

         // باز کردن مودال هنگام لود
         setTimeout(() => show = true, 50);
     "
     x-show="show"
     x-transition:enter="ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-[10001] overflow-y-auto"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-title-{{ $modalId }}"
     x-cloak>

    {{-- Backdrop --}}
    @if($showBackdrop)
        <div x-show="show"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-gray-900/75 dark:bg-gray-900/90 backdrop-blur-sm"
             @click="handleBackdropClick()">
        </div>
    @endif

    {{-- Modal Container --}}
    <div class="flex min-h-full items-center justify-center p-4 {{ $centered ? 'sm:items-center' : 'sm:items-start' }} sm:p-0">

        {{-- Modal Panel --}}
        <div x-show="show"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative transform overflow-hidden rounded-xl bg-white dark:bg-gray-800 shadow-2xl transition-all w-full {{ $sizeClass }} {{ $scrollable ? 'max-h-[90vh] overflow-y-auto' : '' }}">

            {{-- Close Button (بالا سمت راست) --}}
            @if($closeable && $showCloseButton)
                <button type="button"
                        @click="close()"
                        class="absolute left-4 top-4 z-10 rounded-md p-1.5 text-gray-400 hover:text-gray-500 dark:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                        aria-label="بستن">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            @endif

            {{-- Header --}}
            @if(isset($header) || $title)
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/30">
                    @if(isset($header))
                        {{ $header }}
                    @elseif($title)
                        <div class="flex items-center justify-between">
                            <h3 id="modal-title-{{ $modalId }}"
                                class="text-lg font-bold text-gray-900 dark:text-white">
                                {{ $title }}
                            </h3>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Content --}}
            <div class="{{ isset($header) || $title ? '' : 'pt-6' }} px-6 pb-6">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @if(isset($footer))
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/30">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>
