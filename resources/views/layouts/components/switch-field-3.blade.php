@props(['name', 'label' => null, 'live' => false, 'required' => false])

<div class="flex flex-col gap-y-3">
    @if ($label)
        <label for="{{ $name }}" class="text-sm font-medium text-gray-700 dark:text-white">
            {{ $label }}
        </label>
    @endif

    {{-- <label class="relative inline-flex w-12 h-6 cursor-pointer">
        <input type="checkbox" wire:model.live="{{ $name }}" class="peer sr-only">
        <span
            class="w-full h-6 bg-gray-300 rounded-full peer-checked:bg-indigo-600 dark:peer-checked:bg-yellow-c transition-colors"></span>
        <span
            class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"></span>
    </label> --}}

    {{-- {{ $attributes->whereStartsWith('wire:model') }} --}}
    {{-- {{ $attributes->except(['wire:model', 'wire:model.live', 'wire:model.defer']) }} --}}
    <label class="relative inline-flex w-12 h-6 cursor-pointer">
        <input type="checkbox" wire:model{{ $live ? '.live' : '.defer' }}="{{ $name }}"
            @if ($required) required @endif class="peer sr-only">
        <span
            class="w-full h-6 bg-gray-300 rounded-full peer-checked:bg-indigo-600 dark:peer-checked:bg-yellow-c transition-colors"></span>
        <span
            class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-6"></span>
    </label>

    @error($name)
        <span class="text-red-500 text-xs ml-2">{{ $message }}</span>
    @enderror
</div>
