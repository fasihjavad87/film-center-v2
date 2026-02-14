@props([
    'name', // نام فیلد برای wire:model (حالا آرایه است)
    'model', // مدل داده‌ها (array یا collection)
    'searchable' => true,
    'searchFields' => ['title', 'e_name'], // فیلدهای جستجو
    'displayField' => 'title', // فیلد نمایش
    'subField' => null, // فیلد دوم نمایش (اختیاری)
    'placeholder' => 'انتخاب کنید',
    'searchPlaceholder' => 'جستجو...',
    'clearText',
    'noResultsText' => 'موردی یافت نشد',
    'noItemsText' => 'هیچ آیتمی موجود نیست',
    'icon' => null, // آیکون (اختیاری)
    'iconHeader' => false,
    'iconToField' => false,
    'iconItems' => false,
    'countTop' => false,
    'clearTop' => false,
    'countBottom' => false,
    'countToField' => false,
    'live' => false,
    'required' => false,
    'wireIgnore' => true,
    'label' => null, // لیبل فیلد
    'maxSelections' => null, // حداکثر تعداد انتخاب (اختیاری)
    'autoFocusSearch' => true, // ویژگی جدید: autofocus روی جستجو
    'clearSearchOnClose' => true, // ویژگی جدید: پاک کردن جستجو هنگام بسته شدن
])

<div class="md:col-span-3" x-data="{
    open: false,
    search: '',
    selectedItems: @entangle($name).{{ $live ? 'live' : '' }},
    items: @js($model),
    searchFields: @js($searchFields),
    displayField: @js($displayField),
    subField: @js($subField),
    maxSelections: @js($maxSelections),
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

    isSelected(itemId) {
        return Array.isArray(this.selectedItems) && this.selectedItems.includes(itemId);
    },

    toggleItem(itemId) {
        if (!Array.isArray(this.selectedItems)) {
            this.selectedItems = [];
        }

        const index = this.selectedItems.indexOf(itemId);

        if (index > -1) {
            // حذف آیتم اگر قبلاً انتخاب شده
            this.selectedItems.splice(index, 1);
        } else {
            // اضافه کردن آیتم اگر انتخاب نشده
            // بررسی محدودیت تعداد انتخاب
            if (this.maxSelections && this.selectedItems.length >= this.maxSelections) {
                // می‌تونی یه نوتیفیکیشن اضافه کنی
                alert(`حداکثر ${this.maxSelections} آیتم می‌توانید انتخاب کنید.`);
                return;
            }
            this.selectedItems.push(itemId);
        }

        // ارسال به Livewire
        @this.set('{{ $name }}', this.selectedItems);
    },

    removeItem(itemId) {
        if (!Array.isArray(this.selectedItems)) return;

        const index = this.selectedItems.indexOf(itemId);
        if (index > -1) {
            this.selectedItems.splice(index, 1);
            @this.set('{{ $name }}', this.selectedItems);
        }
    },

    clearAll() {
        this.selectedItems = [];
        this.search = '';
        @this.set('{{ $name }}', []);
    },

    getSelectedItems() {
        if (!Array.isArray(this.selectedItems) || this.selectedItems.length === 0) {
            return [];
        }
        return this.items.filter(item => this.selectedItems.includes(item.id));
    },

    getDisplayText(item) {
        return item[this.displayField] || 'بدون عنوان';
    },

    getSubText(item) {
        if (!this.subField || !item[this.subField]) return '';
        return item[this.subField];
    },

    getInitial(item) {
        const text = this.getDisplayText(item);
        return text.charAt(0).toUpperCase();
    },

    // برای نمایش تعداد انتخاب‌ها
    getSelectionCount() {
        return Array.isArray(this.selectedItems) ? this.selectedItems.length : 0;
    },

    // برای نمایش خلاصه انتخاب‌ها
    getSelectionSummary() {
        const items = this.getSelectedItems();
        if (items.length === 0) return '';

        const names = items.slice(0, 2).map(item => this.getDisplayText(item));
        let summary = names.join(', ');

        if (items.length > 2) {
            summary += ` و ${items.length - 2} مورد دیگر`;
        }

        return summary;
    }
}" {{ $wireIgnore ? 'wire:ignore.self' : '' }}>

    @if ($label)
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            <div class="flex items-center justify-between pl-2">
                <div class="flex gap-1">
                    @if ($icon && $iconHeader)
                        <svg class="w-18px h-18px fill-transparent">
                            <use xlink:href="#{{ $icon }}"></use>
                        </svg>
                    @endif
                    <span>{{ $label }}</span>
                    @if ($required)
                        <span class="text-red-500">*</span>
                    @endif
                    @if ($countTop)
                        <span x-cloak x-show="getSelectionCount() > 0" class="text-sm text-blue-600 dark:text-blue-400">
                            (<span x-text="getSelectionCount()"></span> انتخاب)
                        </span>
                    @endif
                </div>
                @if ($clearTop)
                    <div>
                        <span x-cloak @click="clearAll()" x-show="getSelectionCount() > 0"
                            class="text-sm text-red-600 dark:text-red-400 cursor-pointer">
                            حذف همه
                        </span>
                    </div>
                @endif
            </div>
        </label>
    @endif

    <div class="relative">
        <button @click="open = !open" type="button"
            class="w-full pr-3 pl-1.5 py-2.5 text-right border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white flex items-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-600 transition-all group"
            :title="getSelectionSummary()"
            :class="{
                'border-blue-500 ring-1 ring-blue-500': open,
                // 'mb-4': {{ $countBottom ? 'true' : 'false' }} && !(maxSelections && getSelectionCount() > 0)
            }">

            <div class="flex-1 min-w-0">
                <template x-if="getSelectionCount() > 0">
                    <div class="flex flex-wrap gap-1">
                        <!-- نمایش آیتم‌های انتخاب شده -->
                        <template x-for="item in getSelectedItems()" :key="item.id">
                            <div
                                class="inline-flex items-center gap-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded-full text-xs cursor-default">
                                <span x-text="getDisplayText(item)"></span>
                                <button type="button" @click.stop="removeItem(item.id)"
                                    class="text-blue-600 dark:text-blue-300 hover:text-blue-800 dark:hover:text-blue-100 cursor-pointer">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="getSelectionCount() === 0">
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

            <div class="flex items-center gap-1 flex-shrink-0 ml-2">
                @if ($countToField)
                    <span x-cloak x-show="getSelectionCount() > 0"
                        class="bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"
                        x-text="getSelectionCount()"></span>
                @endif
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
            class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-xl max-h-[300px] overflow-auto">

            @if ($searchable)
                <!-- جستجو -->
                <div
                    class="sticky z-10 top-0 bg-white dark:bg-gray-800 p-2 border-b border-gray-200 dark:border-gray-700">
                    <div class="relative">
                        <input type="text" x-model="search" placeholder="{{ $searchPlaceholder }}"
                            class="w-full pl-9 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-white  focus:border-blue-500 text-sm"
                            autocomplete="off" x-ref="searchInput" @keydown.escape="open = false">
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
                <!-- گزینه پاک کردن همه -->
                <template x-if="items.length > 0 && !(search && filteredItems.length === 0)">
                    <div @click="clearAll()"
                        class="pl-3 pr-1.5 py-2 relative hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between transition-colors rounded-md"
                        :class="getSelectionCount() === 0 ? 'bg-gray-100 dark:bg-gray-700' :
                            'hover:bg-gray-100 dark:hover:bg-gray-700'">
                        <div class="flex items-center gap-2">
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
                        <span x-show="getSelectionCount() === 0"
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
                    <template x-for="item in filteredItems" :key="item.id">
                        <div @click="toggleItem(item.id)"
                            class="relative pl-3 pr-1.5 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between rounded-md transition-colors"
                            :class="isSelected(item.id) ? 'bg-blue-50 dark:bg-blue-900/20' : ''">
                            <div class="grid grid-cols-[auto,1fr] gap-2 items-center grid-flow-col">
                                <!-- چک‌باکس -->
                                <div class="w-5 h-5 flex items-center justify-center">
                                    <div class="w-4 h-4 border border-gray-400 dark:border-gray-500 rounded flex items-center justify-center"
                                        :class="isSelected(item.id) ? 'bg-blue-600 border-blue-600' :
                                            'bg-white dark:bg-gray-700'">
                                        <svg x-show="isSelected(item.id)" class="w-3 h-3 text-white"
                                            fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>

                                <!-- آیکون و اطلاعات -->
                                <div class="flex items-center gap-2">
                                    @if ($iconItems)
                                        <div class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 text-xs font-bold"
                                            x-text="getInitial(item)"></div>
                                    @endif

                                    <div class="min-w-0">
                                        <div class="font-semibold text-sm text-gray-800 dark:text-gray-200 truncate"
                                            x-text="getDisplayText(item)"></div>
                                        <div x-show="getSubText(item)"
                                            class="text-xs text-gray-600 dark:text-gray-400 truncate"
                                            x-text="getSubText(item)"></div>
                                    </div>
                                </div>
                            </div>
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

    @if ($countBottom)
        <!-- نمایش تعداد انتخاب‌ها -->
        {{-- x-show="maxSelections && getSelectionCount() > 0" --}}
        <div x-cloak class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            <span x-text="getSelectionCount()"></span> از
            <span x-text="maxSelections"></span> انتخاب ممکن
        </div>
    @endif
</div>
