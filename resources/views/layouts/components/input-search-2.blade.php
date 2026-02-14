@props([
    'name', // نام فیلد برای wire:model
    'model', // مدل داده‌ها (array یا collection)
    'searchable' => true,
    'searchFields' => ['title', 'e_name'], // فیلدهای جستجو
    'displayField' => 'title', // فیلد نمایش
    'displayValue' => null, // متد نمایش (اگر enum باشه)
    'valueField' => 'id', // فیلد مقدار (برای enum معمولاً value یا name)
    'subField' => null, // فیلد دوم نمایش
    'subToField' => false,
    'placeholder' => 'انتخاب کنید',
    'searchPlaceholder' => 'جستجو...',
    'clearText',
    'noResultsText' => 'موردی یافت نشد',
    'noItemsText' => 'هیچ آیتمی موجود نیست',
    'icon' => null, // آیکون
    'iconHeader' => false,
    'iconToField' => false,
    'iconItems' => false,
    'live' => false,
    'required' => false,
    'wireIgnore' => true,
    'label' => null, // لیبل فیلد
    'isEnum' => false, // آیا داده‌ها enum هستند؟
    'autoFocusSearch' => true, // ویژگی جدید: autofocus روی جستجو
    'clearSearchOnClose' => true, // ویژگی جدید: پاک کردن جستجو هنگام بسته شدن
    
])

<div class="md:col-span-3" x-data="{
    open: false,
    search: '',
    selectedItem: @entangle($name).{{ $live ? 'live' : '' }},
    items: @js($model),
    searchFields: @js($searchFields),
    displayField: @js($displayField),
    displayValue: @js($displayValue),
    valueField: @js($valueField),
    subField: @js($subField),
    isEnum: @js($isEnum),
    searchable: @js($searchable),
    autoFocusSearch: @js($autoFocusSearch),
    clearSearchOnClose: @js($clearSearchOnClose),

    init() {
        // وقتی dropdown باز یا بسته می‌شود
        this.$watch('open', (value) => {
            if (value && this.searchable && this.autoFocusSearch) {
                // تاخیر برای اطمینان از رندر شدن
                setTimeout(() => {
                    const searchInput = this.$refs.searchInput;
                    if (searchInput) {
                        searchInput.focus();
                        // قرار دادن کرسر در انتهای متن
                        const length = searchInput.value.length;
                        searchInput.setSelectionRange(length, length);
                    }
                }, 100);
            }

            if (!value && this.clearSearchOnClose) {
                // پاک کردن جستجو هنگام بسته شدن
                this.search = '';
            }
        });
    },

    get filteredItems() {
        if (!this.searchable || !this.search) return this.items;

        return this.items.filter(item => {
            return this.searchFields.some(field => {
                if (item[field]) {
                    return item[field].toString().toLowerCase().includes(this.search.toLowerCase());
                }
                return false;
            });
        });
    },

    selectItem(itemId) {
        this.selectedItem = itemId;
        this.open = false;
        if (this.clearSearchOnClose) {
            this.search = '';
        }
        @this.set('{{ $name }}', itemId);
    },

    clearSelection() {
        this.selectedItem = '';
        this.open = false;
        if (this.clearSearchOnClose) {
            this.search = '';
        }
        @this.set('{{ $name }}', '');
    },

    getSelectedItem() {
        if (!this.selectedItem) return null;

        // اگر enum باشه، با valueField مقایسه کن
        if (this.isEnum) {
            return this.items.find(u => u[this.valueField] == this.selectedItem);
        }

        // حالت عادی
        return this.items.find(u => u.id == this.selectedItem);
    },

    getDisplayText(item) {
        if (!item) return '';

        // اگر displayValue مشخص شده (برای enum)
        if (this.displayValue && item[this.displayValue]) {
            return item[this.displayValue];
        }

        // اگر enum باشه و label فیلد داشته باشه
        if (this.isEnum && item.label) {
            return item.label;
        }

        // اگر enum باشه و displayField فیلد داشته باشه
        if (this.isEnum && item[this.displayField]) {
            return item[this.displayField];
        }

        // حالت عادی
        return item[this.displayField] || 'بدون عنوان';
    },

    getSubText(item) {
        if (!item || !this.subField || !item[this.subField]) return '';
        return item[this.subField];
    },

    getInitial(item) {
        if (!item) return '';
        const text = this.getDisplayText(item);
        return text.charAt(0).toUpperCase();
    }
}" {{ $wireIgnore ? 'wire:ignore.self' : '' }}>

    @if ($label)
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 select-none">
            <div class="flex items-center gap-1">
                @if ($icon && $iconHeader)
                    <svg class="w-18px h-18px fill-transparent">
                        <use xlink:href="#{{ $icon }}"></use>
                    </svg>
                @endif
                <span>{{ $label }}</span>
                @if ($required)
                    <span class="text-red-500">*</span>
                @endif
            </div>
        </label>
    @endif

    <div class="relative">
        <button @click="open = !open" type="button" x-ref="triggerButton"
            class="w-full pr-3 pl-1.5 py-2.5 text-right border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white flex items-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-600 transition-all group"
            :title="selectedItem ? getDisplayText(getSelectedItem()) : ''"
            :class="{ 'border-blue-500 ring-1 ring-blue-500': open }">

            <div class="flex-1 min-w-0">

                <template x-if="selectedItem">
                    <div class="flex items-center gap-2">
                        @if ($iconToField)
                            <div class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 text-xs font-bold flex-shrink-0"
                                x-text="getInitial(getSelectedItem())"></div>
                        @endif
                        <div class="truncate text-sm">
                            <div class="font-medium truncate" x-text="getDisplayText(getSelectedItem())"></div>
                            @if ($subToField)
                                <div class="text-xs text-gray-500 dark:text-gray-400 truncate"
                                    x-show="getSubText(getSelectedItem())" x-text="getSubText(getSelectedItem())"></div>
                            @endif
                        </div>
                    </div>
                </template>

                <template x-if="!selectedItem">
                    <div class="text-gray-500 dark:text-gray-400 text-sm flex items-center gap-2">
                        @if ($iconToField)
                            <div
                                class="w-6 h-6 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                @if ($icon)
                                    <svg class="w-4 h-4 fill-transparent">
                                        <use xlink:href="#{{ $icon }}"></use>
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                @endif
                            </div>
                        @endif
                        <span>{{ $placeholder }}</span>
                    </div>
                </template>
            </div>

            <div class="flex items-center gap-1 flex-shrink-0">
                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </div>
        </button>

        <!-- پنل جستجو -->
        <div x-show="open" x-cloak @click.away="open = false" x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-xl max-h-[250px] overflow-auto">

            @if ($searchable)
                <!-- جستجو -->
                <div
                    class="sticky select-none z-10 top-0 bg-white dark:bg-gray-800 p-2 border-b border-gray-200 dark:border-gray-700">
                    <div class="relative">
                        <input type="text" x-model="search" x-ref="searchInput"
                            placeholder="{{ $searchPlaceholder }}"
                            class="w-full pl-9 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-white  focus:border-blue-500 text-sm"
                            autocomplete="off" @keydown.escape="open = false">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <svg class="w-18px h-18px fill-transparent">
                                <use xlink:href="#icon-search"></use>
                            </svg>
                        </div>
                    </div>
                </div>
            @endif

            <!-- نتایج -->
            <div class="p-1 flex flex-col gap-1">
                <!-- گزینه پاک کردن -->
                <template x-if="items.length > 0 && !(search && filteredItems.length === 0)">
                    <div @click="clearSelection()"
                        class="pl-3 pr-1.5 py-2 relative hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between transition-colors rounded-md"
                        :class="!selectedItem ? 'bg-gray-100 dark:bg-gray-700' : 'hover:bg-gray-100 dark:hover:bg-gray-700'">
                        <div class="flex items-center gap-2 select-none">
                            @if ($iconItems)
                                <div
                                    class="w-8 h-8 rounded-full flex items-center justify-center bg-gray-200 dark:bg-gray-600">
                                    @if ($icon)
                                        <svg class="w-18px h-18px text-gray-600 dark:text-gray-300 fill-transparent">
                                            <use xlink:href="#{{ $icon }}"></use>
                                        </svg>
                                    @else
                                        <svg class="w-18px h-18px text-gray-600 dark:text-gray-300 fill-transparent">
                                            <use xlink:href="#icon-x-circle"></use>
                                        </svg>
                                    @endif
                                </div>
                            @endif
                            <div>
                                <div class="font-semibold text-sm text-gray-800 dark:text-gray-200">
                                    {{ $clearText ?? $placeholder }}
                                </div>
                            </div>
                        </div>
                        <span x-show="!selectedItem"
                            class="absolute top-1 left-1 bg-indigo-300 text-indigo-600 p-0.5 rounded-sm">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                    </div>
                </template>

                <!-- لیست آیتم‌ها -->
                <template x-if="filteredItems.length > 0">
                    <template x-for="item in filteredItems" :key="item.id || item.value">
                        <div @click="selectItem(item[isEnum ? valueField : 'id'])"
                            class="relative pl-3 pr-1.5 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between rounded-md transition-colors select-none"
                            :class="selectedItem == (isEnum ? item[valueField] : item.id) ? 'bg-blue-50 dark:bg-blue-900/20' :
                                ''">
                            <div class="grid grid-cols-[auto,1fr] gap-2 items-center grid-flow-col">
                                @if ($iconItems)
                                    <!-- آیکون -->
                                    <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 text-sm font-bold"
                                        x-text="getInitial(item)"></div>
                                @endif

                                <!-- اطلاعات -->
                                <div class="min-w-0">
                                    <div class="font-semibold text-sm text-gray-800 dark:text-gray-200 truncate"
                                        x-text="getDisplayText(item)"></div>
                                    <div x-show="getSubText(item)"
                                        class="text-xs text-gray-600 dark:text-gray-400 truncate"
                                        x-text="getSubText(item)"></div>
                                </div>
                            </div>
                            <span x-show="selectedItem == (isEnum ? item[valueField] : item.id)"
                                class="absolute top-1 left-1 bg-indigo-300 text-indigo-600 p-0.5 rounded-sm">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </span>
                        </div>
                    </template>
                </template>

                <!-- اگر آیتمی موجود نیست -->
                <template x-if="items.length === 0">
                    <div class="px-3 py-4 text-center text-gray-500 dark:text-gray-400">
                        <svg class="w-8 h-8 mx-auto mb-2 text-gray-300 dark:text-gray-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        <div class="text-sm">{{ $noItemsText }}</div>
                    </div>
                </template>

                <!-- اگر جستجو نتیجه نداشت -->
                <template x-if="filteredItems.length === 0 && search && items.length > 0">
                    <div class="px-3 py-4 text-center text-gray-500 dark:text-gray-400">
                        <svg class="w-8 h-8 mx-auto mb-2 text-gray-300 dark:text-gray-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        <div class="text-sm">{{ $noResultsText }}</div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @error($name)
        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
    @enderror
</div>
