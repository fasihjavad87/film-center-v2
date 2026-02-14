<div class="p-4 sm:p-6 lg:p-8">
    <div
        class="w-full bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 max-w-6xl mx-auto">
        <div class="p-6 sm:p-10">

            <!-- عنوان فرم -->
            <h1
                class="text-2xl font-extrabold text-gray-900 dark:text-white border-b pb-4 mb-8 border-indigo-300 dark:border-yellow-600">
                ایجاد قسمت جدید
            </h1>

            <form wire:submit.prevent="save" class="space-y-8">

                <!-- 1. انتخاب سریال و اطلاعات اصلی -->
                <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50! ">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        اطلاعات اصلی قسمت
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- انتخاب سریال -->
                        {{-- <div>
                            <livewire:components.forms.searchable-select required :multiple="false" label="سریال"
                                :model="$series" t_name="title" t_id="id" name="movie_id"
                                wire:model.live="movie_id" />
                            @error('movie_id')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div> --}}
                        <div>
                          @include('layouts.components.input-search-2', [
                                'name' => 'movie_id',
                                'model' => $series,
                                'label' => 'سریال',
                                'placeholder' => 'یک سریال انتخاب کنید',
                                'searchable' => true,
                                {{-- 'clearSearchOnClose' => false, --}}
                                'searchFields' => ['title', 'e_name'],
                                'displayField' => 'title',
                                'subField' => 'e_name',
                                'required' => true,
                                'icon' => 'icon-video-frame-play-horizontal',
                                'iconToField' => true,
                                'iconItems' => true,
                                'live' => true,
                                'error' => $errors->first('movie_id'),
                                'wireIgnore' => true,
                                {{-- 'clearText' => 'انتخاب فیلم', --}}
                                {{-- 'iconHeader' => true, --}}
                            ])
                            {{-- @error('movie_id')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror --}}
                        </div>
                        <div>
                             @include('layouts.components.input-search-2', [
                                'name' => 'status',
                                'model' => $statusOptions,
                                'searchable' => true,
                                'searchFields' => ['label', 'value', 'name'],
                                'displayField' => 'label',
                                'valueField' => 'value',
                                'label' => 'وضعیت قسمت',
                                'placeholder' => 'وضعیت را انتخاب کنید',
                                {{-- 'clearText' => 'پاک کردن وضعیت', --}}
                                'required' => true,
                                'live' => true,
                                {{-- 'iconHeader' => true, --}}
                                {{-- 'icon' => 'icon-clipboard-check', --}}
                                'wireIgnore' => true,
                                'isEnum' => true,
                            ])
                        </div>
                        <div>
                             @include('layouts.components.input-2', [
   'name' => 'title',
    'label' => 'عنوان قسمت',
    'placeholder' => 'قسمت اول: شروع ماجرا',
    'required' => true,
   'wireModel' => 'title',
    'wireModelLive' => true,
    'rtl' => true,
                            ])
                        </div>
                        <div>
                            @include('layouts.components.input-2', [
                                'name' => 'episode_number',
                                'wireModel' => 'episode_number',
    'wireModelLive' => true,
    'type' => 'number',
    'label' => 'شماره قسمت',
    'min' => 1,
    'required' => true,
    'rtl' => true,
                            ])
                        </div>
                        <div>
                            @include('layouts.components.input-2', [
                                'name' => 'runtime',
                                'wireModel' => 'runtime',
    'wireModelLive' => true,
    'type' => 'number',
    'label' => 'مدت زمان',
    'placeholder' => '45',
    {{-- 'helperText' => 'لطفا مبلغ را از 1000 وارد کنید', --}}
    {{-- 'helperTextColor' => ['text-blue-500', 'dark:text-blue-300'], --}}
    'addon' => 'دقیقه',
    'addonColor' => ['!text-black', '!dark:text-yellow-300'],
    'addonPosition' => 'left',
    {{-- 'icon' => 'icon-shield-user', --}}
                                {{-- 'iconColor' => ['text-blue-600', 'dark:text-blue-300'], --}}
                                {{-- 'iconPosition' => 'left', --}}
    'min' => 1,
    {{-- 'step' => 1000, --}}
    'rtl' => true,
    {{-- 'wireModel' => 'amount', --}}
                            ])
                        </div>
                        <div>
                            @include('layouts.components.switch-field-3', [
                                'name' => 'is_free',
                                'label' => 'این قسمت رایگان است؟',
                                'live' => true,
                                'required' => false,
                            ])
                        </div>
                        <div>
                            {{-- @include('layouts.components.input-search-2', [
                                'name' => 'movie1_id', // ✅ کاما اضافه شد
                                'wire:model' => 'movie1_id',
                                ':model' => "$movies",
                                ':searchFields' => "['title', 'e_name']",
                                'displayField' => 'title',
                                'subField' => 'e_name',
                                'label' => 'فیلم',
                                'placeholder' => 'یک فیلم انتخاب کنید',
                                // 'icon' => "icon-film",
                                ':required' => 'false',
                            ]) --}}

                            {{-- @component('layouts.components.input-search-2')
                                @slot('name', 'movie1_id')
                                @slot('wire:model', 'movie1_id')
                                @slot('model', $movies)
                                @slot('searchFields', ['title', 'e_name'])
                                @slot('displayField', 'title')
                                @slot('subField', 'e_name')
                                @slot('label', 'فیلم')
                                @slot('placeholder', 'یک فیلم انتخاب کنید')
                                @slot('clearText', 'انتخاب فیلم')
                                @slot('required', false)
                                @slot('icon', 'icon-video-frame-play-horizontal')
                                @slot('live', true)
                            @endcomponent --}}

                            {{-- @include('layouts.components.input-search-2', [
                                'name' => 'movie1_id',
                                'model' => $movies,
                                'searchable' => true,
                                'searchFields' => ['title', 'e_name'],
                                'displayField' => 'title',
                                'subField' => 'e_name',
                                'label' => 'فیلم',
                                'placeholder' => 'یک فیلم انتخاب کنید',
                                {{-- 'clearText' => 'انتخاب فیلم',
                                'required' => false,
                                'iconItems' => true,
                                'iconToField' => true,
                                'iconHeader' => true,
                                'icon' => 'icon-video-frame-play-horizontal',
                                'live' => true,
                                'wireIgnore' => true,
                            ]) --}}
                        </div>
                        <div>
                            {{-- @include('layouts.components.input-search-2-multi', [
                                'name' => 'multi_select',
                                'model' => $movies,
                                'searchable' => true,
                                'searchFields' => ['title', 'e_name'],
                                'displayField' => 'title',
                                'subField' => 'e_name',
                                'label' => 'فیلم',
                                'placeholder' => 'یک فیلم انتخاب کنید',
                                {{-- 'clearText' => 'انتخاب فیلم',
                                'required' => true,
                                'countTop' => true,
                                'countBottom' => true,
                                'clearTop' => true,
                                'iconHeader' => false,
                                'iconToField' => true,
                                'iconItems' => true,
                                'icon' => 'icon-video-frame-play-horizontal',
                                'live' => true,
                                'maxSelections' => 2,
                                'wireIgnore' => true,
                            ]) --}}
                        </div>
                        <div>
                            {{-- @php
                                $statusOptions = collect(MoviesStatus::cases())->map(function($status) {
                                    return [
                                        'id' => $status->value,
                                        'value' => $status->value,
                                        'label' => $status->label(), 
                                        'title' => $status->label(),
                                        'name' => $status->name,
                                    ];
                                })->toArray();
                            @endphp --}}

                            {{-- @include('layouts.components.input-search-2', [
                                'name' => 'status',
                                'model' => $statusOptions,
                                'searchFields' => ['label', 'value', 'name'],
                                'displayField' => 'label',
                                'valueField' => 'value', // مقدار انتخابی value رو ذخیره می‌کنه
                                'label' => 'وضعیت قسمت',
                                'placeholder' => 'وضعیت را انتخاب کنید',
                                'clearText' => 'پاک کردن وضعیت',
                                'required' => true,
                                'live' => true,
                                'icon' => 'icon-clipboard-check',
                                'wireIgnore' => true,
                                'isEnum' => true,

                            ]) --}}

                            {{-- @include('layouts.components.input-search-2', [
                                'name' => 'status',
                                'model' => $statusOptions,
                                'searchable' => true,
                                'searchFields' => ['label', 'value', 'name'],
                                'displayField' => 'label',
                                'valueField' => 'value',
                                'label' => 'وضعیت قسمت',
                                'placeholder' => 'وضعیت را انتخاب کنید',
                                {{-- 'clearText' => 'پاک کردن وضعیت',
                                'required' => true,
                                'live' => true,
                                'iconHeader' => true,
                                'icon' => 'icon-clipboard-check',
                                'wireIgnore' => true,
                                'isEnum' => true,
                            ]) --}}
                        </div>
                        <div>
                            {{-- @include('layouts.components.input-2', [
                                'name' => 'email',
                                'type' => 'email',
                                'label' => 'آدرس ایمیل',
                                'placeholder' => 'example@domain.com',
                                'icon' => 'icon-shield-user',
                                'iconColorHeader' => ['text-blue-600', 'dark:text-blue-300'],
                                'iconPosition' => 'right',
                                'iconHeader' => true ,
                                'required' => true,
                                {{-- 'wireModel' => 'email',  
                                'addon' => 'تومان',
                                'addonColor' => ['text-yellow-600', 'dark:text-yellow-300'],
                                'addonPosition' => 'left',
                                'variant' => 'custom',
                                'rtl' => true,
                                'wireModelLive' => true,
                            ]) --}}

                             {{-- @include('layouts.components.input-2', [
                                'name' => 'text',
                                'type' => 'text',
                                'value' => 'احمد',
                                'label' => 'نام و نام خانوادگی',
                                'labelColor' => ['text-pink-500', 'dark:text-pink-300'],
                                'placeholder' => 'احمد حسینی',
                                'placeholderColor' => ['text-green-600', 'dark:text-green-400'],
                                'textColor' => ['text-green-600', 'dark:text-green-300'],
                                'icon' => 'icon-users-group-two-rounded',
                                'iconHeaderFile' => 'icon-user',
                                'iconPosition' => 'right',
                                'iconColor' => ['text-green-500', 'dark:text-green-300'],
                                {{-- 'readonly' => true,
                                'iconColorHeader' => ['text-indigo-300', 'dark:text-indigo-200'],
                                'iconHeader' => true ,
                                'required' => true,
                                'requiredColor' => 'text-blue-500',
                                {{-- 'wireModel' => 'email',  
                                'variant' => 'custom',
                                'rtl' => true,
                                {{-- 'wireModelLive' => true,
                            ]) --}}
                            {{-- @include('layouts.components.input-2', [
                                'name' => 'amount',
                                'type' => 'number',
                                'label' => 'مبلغ',
                                'placeholder' => 'مبلغ را وارد کنید',
                                'helperText' => 'لطفا مبلغ را از 1000 وارد کنید',
                                'helperTextColor' => ['text-blue-500', 'dark:text-blue-300'],
                                'addon' => 'تومان',
                                'addonColor' => ['text-yellow-600', 'dark:text-yellow-300'],
                                'addonPosition' => 'left',
                                'icon' => 'icon-shield-user',
                                'iconColor' => ['text-blue-600', 'dark:text-blue-300'],
                                'iconPosition' => 'left',
                                'min' => 1000,
                                'step' => 1000,
                                'rtl' => true,
                                {{-- 'wireModel' => 'amount',
                            ]) --}}
                            {{-- @include('layouts.components.input-2', [
                                'name' => 'password',
                                'type' => 'password',
                                'label' => 'رمز عبور',
                                'placeholder' => 'رمز عبور خود را وارد کنید',
                                'required' => true,
                                'variant' => 'custom',
                                'icon' => 'icon-shield-user',
                                'iconColor' => ['text-blue-600', 'dark:text-blue-300'],
                                'iconPosition' => 'right',
                                'passwordTogglePosition' => 'left',
                                'passwordShowIcon' => 'icon-eye',
                                'passwordHideIcon' => 'icon-eye-closed',
                                'passwordIconColor' => ['text-gray-600', 'dark:text-gray-400'],
                                'rtl' => true,
                            ]) --}}

                             {{-- @include('layouts.components.input-2', [
                                'name' => 'card_number',
                                'label' => 'شماره کارت',
                                'placeholder' => 'شماره کارت خود را وارد کنید',
                                'mask' => 'card_number',
                                'required' => true,
                                'rtl' => true,
                                'helperText' => 'موقع تایپ کامل نمایش داده می‌شود',
                            ]) --}}
                              {{-- @include('layouts.components.input-2', [
                                'name' => 'number',
                                'type' => 'number',
                                'label' => 'عدد,
                                'placeholder' => 'عدد را بزنید',
                                'required' => true,
                                'variant' => 'custom',
                                {{-- 'passwordTogglePosition' => 'left',
                                'rtl' => true,
                            ]) --}}
                        </div>

                        {{-- <div>
                            <div class="md:col-span-3" x-data="{
                                open: false,
                                search: '',
                                selectedItem: @entangle('movie1_id').live,
                                items: @js($movies),
                            
                                get filteredItems() {
                                    if (!this.search) return this.items;
                                    return this.items.filter(item =>
                                        (item.title && item.title.toLowerCase().includes(this.search.toLowerCase())) ||
                                        (item.e_name && item.e_name.toLowerCase().includes(this.search.toLowerCase()))
                                    );
                                },
                            
                                selectItem(itemId) {
                                    this.selectedItem = itemId;
                                    this.open = false;
                                    this.search = '';
                            
                                    // اگر می‌خواهید به Livewire event بفرستید
                                    @this.set('movie1_id', itemId);
                                },
                            
                                clearSelection() {
                                    this.selectedItem = '';
                                    this.open = false;
                                    this.search = '';
                            
                                    // اگر می‌خواهید به Livewire event بفرستید
                                    @this.set('movie1_id', '');
                                }
                            
                                // init() {
                                //     this.$watch('selectedItem', (value) => {
                                //         // این ensure می‌کنه که Alpine و Livewire همیشه سنک هستند
                                //         @this.set('movie_id', value);
                                //     });
                            
                                //     // گوش دادن به تغییرات از Livewire
                                //     this.$wire.on('movie-changed', () => {
                                //         // وقتی Livewire تغییر کرد، Alpine رو هم به روز کن
                                //         this.selectedItem = @this.movie_id;
                                //     });
                                // }
                            }" wire:ignore.self>

                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <div class="flex items-center gap-1">
                                        <svg class="w-18px h-18px fill-transparent">
                                            <use xlink:href="#icon-video-frame-play-vertical"></use>
                                        </svg>
                                        <span>فیلم</span>
                                    </div>
                                </label>

                                <div class="relative">
                                    <button @click="open = !open" type="button"
                                        class="w-full pr-3 pl-1.5 py-2.5 text-right border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-white flex items-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-600 transition-all group"
                                        :title="selectedItem ? items.find(u => u.id == selectedItem)?.title || 'بدون عنوان' : ''">
                                        <div class="flex-1 min-w-0">
                                            <template x-if="selectedItem">
                                                <div class="flex items-center gap-2">
                                                    <div
                                                        class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 text-xs font-bold flex-shrink-0">
                                                        <span
                                                            x-text="(items.find(u => u.id == selectedItem)?.title || 'س').charAt(0)"></span>
                                                    </div>
                                                    <div class="truncate text-sm">
                                                        <div x-text="items.find(u => u.id == selectedItem)?.title || 'نامشخص'"
                                                            class="font-medium truncate"></div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="!selectedItem">
                                                <div
                                                    class="text-gray-500 dark:text-gray-400 text-sm flex items-center gap-2">
                                                    <div
                                                        class="w-6 h-6 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                                        <svg class="w-4 h-4 fill-transparent">
                                                            <use xlink:href="#icon-video-frame-play-vertical"></use>
                                                        </svg>
                                                    </div>
                                                    <span>انتخاب فیلم</span>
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
                                        class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-xl max-h-[250px] overflow-auto">

                                        <!-- جستجو -->
                                        <div
                                            class="sticky z-10 top-0 bg-white dark:bg-gray-800 p-2 border-b border-gray-200 dark:border-gray-700">
                                            <div class="relative">
                                                <input type="text" x-model="search" placeholder="جستجو نام فیلم..."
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
                                                :class="!selectedItem ? 'bg-gray-100 dark:bg-gray-700' :
                                                    'hover:bg-gray-100 dark:hover:bg-gray-700'">
                                                <div class="flex items-center gap-2">
                                                    <div
                                                        class="w-8 h-8 rounded-full flex items-center justify-center bg-gray-200 dark:bg-gray-600">
                                                        <svg
                                                            class="w-18px h-18px text-gray-600 dark:text-gray-300 fill-transparent">
                                                            <use xlink:href="#icon-video-frame-play-vertical"></use>
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <div
                                                            class="font-semibold text-sm text-gray-800 dark:text-gray-200">
                                                            انتخاب فیلم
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

                                            <!-- لیست سریال‌ها -->
                                            <template x-if="filteredItems.length > 0">
                                                <template x-for="item in filteredItems" :key="item.id">
                                                    <div @click="selectItem(item.id)"
                                                        class="relative pl-3 pr-1.5 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center justify-between rounded-md transition-colors"
                                                        :class="selectedItem == item.id ? 'bg-blue-50 dark:bg-blue-900/20' : ''">
                                                        <div
                                                            class="grid grid-cols-[auto,1fr] gap-2 items-center grid-flow-col">
                                                            <!-- آیکون -->
                                                            <div
                                                                class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 text-sm font-bold">
                                                                <span x-text="(item.title || 'س').charAt(0)"></span>
                                                            </div>

                                                            <!-- اطلاعات -->
                                                            <div class="min-w-0">
                                                                <div class="font-semibold text-sm text-gray-800 dark:text-gray-200 truncate"
                                                                    x-text="item.title || 'بدون عنوان'"></div>
                                                                <div x-show="item.e_name"
                                                                    class="text-xs text-gray-600 dark:text-gray-400 truncate"
                                                                    x-text="item.e_name"></div>
                                                            </div>
                                                        </div>
                                                        <span x-show="selectedItem == item.id"
                                                            class="absolute top-1 left-1 bg-indigo-300 text-indigo-600 p-0.5 rounded-sm">
                                                            <svg class="w-5 h-5" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                    clip-rule="evenodd"></path>
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </template>
                                            </template>

                                            <!-- اگر سریالی موجود نیست -->
                                            <template x-if="items.length === 0">
                                                <div class="px-3 py-4 text-center text-gray-500 dark:text-gray-400">
                                                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-300 dark:text-gray-600"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                                        </path>
                                                    </svg>
                                                    <div class="text-sm">هیچ فیلمی موجود نیست</div>
                                                </div>
                                            </template>

                                            <!-- اگر جستجو نتیجه نداشت -->
                                            <template x-if="filteredItems.length === 0 && search && items.length > 0">
                                                <div class="px-3 py-4 text-center text-gray-500 dark:text-gray-400">
                                                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-300 dark:text-gray-600"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                                        </path>
                                                    </svg>
                                                    <div class="text-sm">فیلمی با این مشخصات یافت نشد</div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <!-- وضعیت قسمت -->
                        {{-- <x-forms.select-field required name="status" label="وضعیت قسمت" :options="$episodeStatuses"
                            wire:model.live="status" /> --}}

                        <!-- عنوان قسمت -->
                        {{-- <x-forms.input-field name="title" label="عنوان قسمت" required
                            placeholder="قسمت اول: شروع ماجرا" wire:model.live="title" /> --}}

                        <!-- شماره قسمت -->
                        {{-- <x-forms.input-field type="number" name="episode_number" label="شماره قسمت" required
                            min="1" wire:model.live="episode_number" /> --}}

                        <!-- مدت زمان -->
                        {{-- <x-forms.input-field type="number" name="runtime" label="مدت زمان (دقیقه)" placeholder="45"
                            min="1" wire:model.live="runtime" /> --}}

                        <!-- رایگان یا اشتراک -->
                        <div class="col-span-2">
                            {{-- <x- name="is_free" label="این قسمت رایگان است؟"
                                wire:model.live="is_free" :live='true'/> --}}
                            {{-- @include('layouts.components.switch-field-3', [
                                'name' => 'is_free',
                                'label' => 'این قسمت رایگان است؟',
                                'live' => false,
                                'required' => false,
                                {{-- 'attributes' => new \Illuminate\View\ComponentAttributeBag([
                                    'wire:model.live' => 'is_free',
                                ]), --}}
                            {{-- ]) --}}
                            {{-- @include('layouts.components.switch-field-3', [
                                'name' => 'is_free',
                                'label' => 'این قسمت رایگان است؟',
                                'live' => true,
                                'required' => false,
                            ]) --}}
                        </div>
                        <div class="col-span-2">
                            {{-- <x-forms.switch-field name="is_free" label="این قسمت رایگان است؟"
                                wire:model.live="is_free" /> --}}
                            {{-- <input type="checkbox" wire:model.live='is_free'> --}}
                        </div>
                    </div>
                </div>

                <!-- 2. زمان‌بندی انتشار -->
               <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50! ">
    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
        زمان‌بندی انتشار
    </h2>

    <div class="grid grid-cols-1 gap-6">
        <!-- فقط یک فیلد publish_at -->
        @include('layouts.components.input-2', [
            'name' => 'publish_at',
            'type' => 'datetime-local',
            'label' => $status === 'future_date' ? 'تاریخ انتشار زمان‌بندی‌شده' : 'تاریخ انتشار',
            'icon' => 'icon-calendar',
            'iconColorHeader' => ['text-black', 'dark:text-white'],
            'iconHeader' => true,
            'required' => true,
            'variant' => 'custom',
            'disabled' => $status !== 'future_date' ? true : false,
            'rtl' => true,
            'wireModel' => 'publish_at',
            'wireModelLive' => true,
        ])
    </div>

    <!-- راهنمای وضعیت -->
    @if ($status === 'future_date')
        <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
            <p class="text-sm text-blue-800 dark:text-blue-300">
                <span class="font-medium">📅 حالت زمان‌بندی شده:</span>
                این قسمت در تاریخ مشخص شده به صورت خودکار منتشر خواهد شد.
            </p>
        </div>
    @else
        <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                <span class="font-medium">📅 حالت عادی:</span>
                این قسمت با تاریخ فعلی ثبت خواهد شد.
            </p>
        </div>
    @endif
</div>

                <!-- 3. اطلاعات سریال انتخابی (در صورت انتخاب) -->
                @if ($movie_id && $selectedMovie)
                    <div class="card p-6 shadow-lg rounded-xl bg-green-50! dark:bg-green-900/20! border border-green-200 dark:border-green-800"
                        wire:key="movie-info-{{ $movie_id }}-{{ $selectedMovie->updated_at->timestamp }}">
                        <h2
                            class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-green-200 dark:border-green-700">
                            📺 اطلاعات سریال انتخابی
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">نام سریال:</span>
                                <span class="text-gray-900 dark:text-white">{{ $selectedMovie->title }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">وضعیت سریال:</span>
                                <span class="{{ $selectedMovie->statusClasses() }} text-xs font-medium">
                                    {{ $selectedMovie->statusLabel() }}
                                </span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">رایگان بودن سریال:</span>
                                <span class="{{ $selectedMovie->isFreeClasses() }} text-xs font-medium">
                                    {{ $selectedMovie->isFreeLabel() }}
                                </span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">تاریخ انتشار
                                    سریال:</span>
                                <span class="text-gray-900 dark:text-white">
                                    @if ($selectedMovie->publish_at)
                                        {{-- {{ jdate($selectedMovie->publish_at)->format('Y/m/d H:i') }} --}}
                                        {{ \Hekmatinasser\Verta\Verta::instance($selectedMovie->publish_at)->format('Y/m/d H:i') }}
                                    @else
                                        تعیین نشده
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- @if ($movie1_id && $selectedMovie1)
                    <div class="card p-6 shadow-lg rounded-xl bg-green-50! dark:bg-green-900/20! border border-green-200 dark:border-green-800"
                        wire:key="movie-info-{{ $movie1_id }}-{{ $selectedMovie1->updated_at->timestamp }}">
                        <h2
                            class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-green-200 dark:border-green-700">
                            📺 اطلاعات فیلم انتخابی
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">نام فیلم:</span>
                                <span class="text-gray-900 dark:text-white">{{ $selectedMovie1->title }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">وضعیت فیلم:</span>
                                <span class="{{ $selectedMovie1->statusClasses() }} text-xs font-medium">
                                    {{ $selectedMovie1->statusLabel() }}
                                </span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">رایگان بودن فیلم:</span>
                                <span class="{{ $selectedMovie1->isFreeClasses() }} text-xs font-medium">
                                    {{ $selectedMovie1->isFreeLabel() }}
                                </span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">تاریخ انتشار
                                    فیلم:</span>
                                <span class="text-gray-900 dark:text-white">
                                    @if ($selectedMovie1->publish_at)
                                        {{-- {{ jdate($selectedMovie->publish_at)->format('Y/m/d H:i') }} 
                                        {{ \Hekmatinasser\Verta\Verta::instance($selectedMovie1->publish_at)->format('Y/m/d H:i') }}
                                    @else
                                        تعیین نشده
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                @endif --}}


                <!-- بعد از بخش نمایش اطلاعات فیلم انتخابی، این رو اضافه کن -->
                {{-- @if (count($multi_select) > 0 && count($selectedMultiMovies) > 0)
                    <div class="card p-6 shadow-lg rounded-xl bg-purple-50! dark:bg-purple-900/20! border border-purple-200 dark:border-purple-800"
                        wire:key="multi-movies-info-{{ implode('-', $multi_select) }}-{{ time() }}">
                        <h2
                            class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-purple-200 dark:border-purple-700">
                            🎬 فیلم‌های انتخابی ({{ count($selectedMultiMovies) }} مورد)
                        </h2>

                        <div class="space-y-4">
                            @foreach ($selectedMultiMovies as $movie)
                                <div
                                    class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm border border-gray-200 dark:border-gray-700">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <!-- نام فیلم -->
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-300 text-sm font-bold">
                                                {{ substr($movie->title, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900 dark:text-white">
                                                    {{ $movie->title }}</div>
                                                @if ($movie->e_name)
                                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                                        {{ $movie->e_name }}</div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- وضعیت -->
                                        <div>
                                            <span
                                                class="font-medium text-gray-700 dark:text-gray-300 text-sm">وضعیت:</span>
                                            <div class="mt-1">
                                                <span class="{{ $movie->statusClasses() }} text-xs font-medium">
                                                    {{ $movie->statusLabel() }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- رایگان بودن -->
                                        <div>
                                            <span
                                                class="font-medium text-gray-700 dark:text-gray-300 text-sm">رایگان:</span>
                                            <div class="mt-1">
                                                <span class="{{ $movie->isFreeClasses() }} text-xs font-medium">
                                                    {{ $movie->isFreeLabel() }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- تاریخ انتشار -->
                                        <div>
                                            <span class="font-medium text-gray-700 dark:text-gray-300 text-sm">تاریخ
                                                انتشار:</span>
                                            <div class="mt-1 text-gray-900 dark:text-white text-sm">
                                                @if ($movie->publish_at)
                                                    {{-- {{ \Hekmatinasser\Verta\Verta::instance($movie->publish_at)->format('Y/m/d H:i') }} 
                                                    {{ \Hekmatinasser\Verta\Verta::instance($movie->publish_at)->format('%B %d، %Y') }}
                                                @else
                                                    تعیین نشده
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- اطلاعات اضافی -->
                                    <div
                                        class="mt-3 pt-3 border-t border-gray-100 dark:border-gray-700 grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                                        <div>
                                            <span class="text-gray-500 dark:text-gray-400">شناسه:</span>
                                            <span
                                                class="font-mono text-gray-700 dark:text-gray-300">#{{ $movie->id }}</span>
                                        </div>
                                        <div>
                                            <span class="text-gray-500 dark:text-gray-400">نوع:</span>
                                            <span class="text-gray-700 dark:text-gray-300">
                                                {{-- {{ $movie->content_type === ContentType::Movie ? 'فیلم' : 'سریال' }} 
                                                {{ $movie->content_type === 'movie' ? 'سریال' : 'فیلم' }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="text-gray-500 dark:text-gray-400">مدت زمان:</span>
                                            <span class="text-gray-700 dark:text-gray-300">
                                                {{ $movie->runtime ? $movie->runtime . ' دقیقه' : '--' }}
                                            </span>
                                        </div>
                                        <div class="md:text-right">
                                            <button type="button"
                                                wire:click="removeFromMultiSelect({{ $movie->id }})"
                                                class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-300 rounded hover:bg-red-200 dark:hover:bg-red-900/30 transition">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                حذف
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- خلاصه اطلاعات -->
                        <div
                            class="mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-blue-800 dark:text-blue-300">
                                        <span class="font-medium">📊 خلاصه:</span>
                                        {{ count($selectedMultiMovies) }} فیلم انتخاب شده‌اند.
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    @php
                                        $freeCount = $selectedMultiMovies->where('is_free', true)->count();
                                        $publishedCount = $selectedMultiMovies->where('status', 'publish')->count();
                                    @endphp
                                    <span
                                        class="text-xs px-2 py-1 bg-green-100 dark:bg-green-900/20 text-green-700 dark:text-green-300 rounded">
                                        {{ $freeCount }} رایگان
                                    </span>
                                    <span
                                        class="text-xs px-2 py-1 bg-blue-100 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded">
                                        {{ $publishedCount }} منتشر شده
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif --}}

                <!-- 4. اطلاعات قسمت در حال ایجاد (پیش‌نمایش) -->
                <div class="card p-6 shadow-lg rounded-xl bg-indigo-50! dark:bg-indigo-900/20! border border-indigo-200 dark:border-indigo-800"
                    wire:key="preview-{{ $movie_id }}-{{ $is_free }}-{{ $status }}-{{ $title }}-{{ $episode_number }}-{{ $runtime }}">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-indigo-200 dark:border-indigo-700">
                        🎬 پیش‌نمایش قسمت
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <span class="font-medium text-gray-700 dark:text-gray-300">عنوان:</span>
                            <span class="text-gray-900 dark:text-white">{{ $title ?: '--' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700 dark:text-gray-300">شماره قسمت:</span>
                            <span class="text-gray-900 dark:text-white">{{ $episode_number ?: '--' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700 dark:text-gray-300">مدت زمان:</span>
                            <span
                                class="text-gray-900 dark:text-white">{{ $runtime ? $runtime . ' دقیقه' : '--' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700 dark:text-gray-300">وضعیت:</span>
                            @if ($status)
                                @php
                                    $statusEnum = \App\Enums\MoviesStatus::tryFrom($status);
                                @endphp
                                <span
                                    class="px-2 py-1 text-xs font-medium rounded-full 
                                    @if ($status === 'publish') bg-green-100 text-green-800 
                                    @elseif($status === 'future_date') bg-blue-100 text-blue-800 
                                    @elseif($status === 'pending') bg-yellow-100 text-yellow-800 
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $statusEnum ? $statusEnum->label() : $status }}
                                </span>
                            @else
                                <span class="text-gray-500">--</span>
                            @endif
                        </div>
                        <div>
                            <span class="font-medium text-gray-700 dark:text-gray-300">رایگان:</span>
                            <span
                                class="px-2 py-1 text-xs font-medium rounded-full 
                                {{ $is_free ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $is_free ? 'بله' : 'خیر' }}
                            </span>
                        </div>
                         <div>
            <span class="font-medium text-gray-700 dark:text-gray-300">تاریخ انتشار:</span>
            <span class="text-gray-900 dark:text-white">
                @if ($status === 'future_date' && $publish_at)
                    {{ \Carbon\Carbon::parse($publish_at)->format('Y/m/d H:i') }}
                    <span class="text-blue-600 dark:text-blue-400 text-xs">(زمان‌بندی شده)</span>
                @elseif($status === 'publish')
                    <span class="text-green-600 dark:text-green-400">(هم‌اکنون)</span>
                @elseif($status === 'future')
                    <span class="text-pink-600 dark:text-pink-400">(انتشار در آینده)</span>
                @elseif($status === 'pending')
                    <span class="text-yellow-600 dark:text-yellow-400">(انشار بعد از تایید)</span>
                @else
                    --
                @endif
            </span>
        </div>
                    </div>
                </div>

                <!-- 5. دکمه ذخیره -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-900 flex justify-start">
                    <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="flex items-center gap-2 px-6 py-3 text-lg font-medium text-white bg-indigo-600 dark:bg-yellow-500 rounded-lg hover:bg-indigo-700 dark:hover:bg-yellow-600 transition duration-150 shadow-xl shadow-indigo-500/30 dark:shadow-yellow-500/30 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg wire:loading wire:target="save" class="animate-spin h-5 w-5 text-white"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <span wire:loading.remove wire:target="save">ذخیره قسمت</span>
                        <span wire:loading wire:target="save">در حال ذخیره...</span>
                    </button>

                    <a href="{{ route('panelAdmin.episodes.index') }}"
                        class="mr-3 px-6 py-3 text-lg font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150">
                        بازگشت
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
