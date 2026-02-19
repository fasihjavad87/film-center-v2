<div class="p-4 sm:p-6 lg:p-8">
    <div
        class="w-full bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 max-w-6xl mx-auto">
        <div class="p-6 sm:p-10">

            <h1
                class="text-2xl font-extrabold text-gray-900 dark:text-white border-b pb-4 mb-8 border-indigo-300 dark:border-yellow-600">
                ویرایش فیلم
            </h1>

            <form wire:submit.prevent="save" class="space-y-8">

                <!-- 1. اطلاعات اصلی فیلم -->
                <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50!">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        مشخصات اصلی
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- نوع محتوا -->
                        <div>
                            @include('layouts.components.input-search-2', [
                                'name' => 'content_type',
                                'model' => $contentTypes,
                                'searchable' => false,
                                'displayField' => 'label',
                                'valueField' => 'value',
                                'label' => 'نوع محتوا',
                                'placeholder' => 'نوع محتوا را انتخاب کنید',
                                'required' => true,
                                'live' => true,
                                'wireIgnore' => true,
                                'isEnum' => true,
                            ])
                            @error('content_type')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- عنوان فارسی -->
                        <div>
                            @include('layouts.components.input-2', [
                                'name' => 'title',
                                'label' => 'عنوان فارسی',
                                'placeholder' => 'جومانجی',
                                'required' => true,
                                'wireModel' => 'title',
                                'wireModelLive' => true,
                                'rtl' => true,
                            ])
                            @error('title')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- نام انگلیسی -->
                        <div>
                            @include('layouts.components.input-2', [
                                'name' => 'e_name',
                                'label' => 'نام انگلیسی',
                                'placeholder' => 'Jumanji',
                                'required' => true,
                                'wireModel' => 'e_name',
                                'wireModelLive' => true,
                                'rtl' => false,
                            ])
                            @error('e_name')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- slug -->
                        <div>
                            @include('layouts.components.input-2', [
                                'name' => 'slug',
                                'label' => 'نامک (Slug)',
                                'placeholder' => 'jumanji',
                                'required' => true,
                                'wireModel' => 'slug',
                                'wireModelLive' => true,
                                'rtl' => false,
                            ])
                            @error('slug')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- وضعیت -->
                        <div>
                            @include('layouts.components.input-search-2', [
                                'name' => 'status',
                                'model' => $contentStatuses,
                                'searchable' => true,
                                'searchFields' => ['label', 'value', 'name'],
                                'displayField' => 'label',
                                'valueField' => 'value',
                                'label' => 'وضعیت',
                                'placeholder' => 'وضعیت را انتخاب کنید',
                                'required' => true,
                                'live' => true,
                                'wireIgnore' => true,
                                'isEnum' => true,
                            ])
                            @error('status')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- وضعیت پخش (فقط برای سریال) -->
                        @if ($content_type === 'series')
                            <div>
                                @include('layouts.components.input-search-2', [
                                    'name' => 'playback_status',
                                    'model' => $seriesStatuses,
                                    'searchable' => true,
                                    'searchFields' => ['label', 'value', 'name'],
                                    'displayField' => 'label',
                                    'valueField' => 'value',
                                    'label' => 'وضعیت پخش',
                                    'placeholder' => 'وضعیت پخش را انتخاب کنید',
                                    'required' => true,
                                    'live' => true,
                                    'wireIgnore' => true,
                                    'isEnum' => true,
                                ])
                                @error('playback_status')
                                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif

                        <!-- مدت زمان (فقط برای فیلم) -->
                        @if ($content_type === 'movie')
                            <div>
                                @include('layouts.components.input-2', [
                                    'name' => 'runtime',
                                    'wireModel' => 'runtime',
                                    'wireModelLive' => true,
                                    'type' => 'number',
                                    'label' => 'مدت زمان',
                                    'placeholder' => '120',
                                    'addon' => 'دقیقه',
                                    'addonColor' => ['!text-black', '!dark:text-yellow-300'],
                                    'addonPosition' => 'left',
                                    'min' => 1,
                                    'required' => true,
                                    'rtl' => true,
                                ])
                                @error('runtime')
                                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif

                        <!-- رایگان یا اشتراک -->
                        <div class="md:col-span-2">
                            @include('layouts.components.switch-field-3', [
                                'name' => 'is_free',
                                'label' => 'این محتوا رایگان است؟',
                                'live' => true,
                                'required' => false,
                                'checked' => $is_free,
                            ])
                            @error('is_free')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 2. توضیحات فیلم -->
                <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50!">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        توضیحات فیلم
                    </h2>

                    <div>
                        @include('layouts.components.input-2', [
                            'name' => 'description',
                            'type' => 'textarea',
                            'label' => 'توضیحات کامل فیلم',
                            'placeholder' => 'توضیحات کامل درباره فیلم را وارد کنید...',
                            'required' => true,
                            'rows' => 7,
                            'wireModel' => 'description',
                            'wireModelLive' => true,
                            'rtl' => true,
                        ])
                        @error('description')
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- 3. دسته‌بندی‌ها و کشورها -->
                <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50!">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        دسته‌بندی‌ها و مناطق تولید
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- دسته‌بندی‌ها (چند انتخابی) -->
                        <div>
                            @include('layouts.components.input-search-2-multi', [
                                'name' => 'categories',
                                'model' => $allCategories,
                                'searchable' => true,
                                'searchFields' => ['name', 'e_name'],
                                'displayField' => 'name',
                                'valueField' => 'id',
                                'label' => 'دسته‌بندی‌ها',
                                'placeholder' => 'دسته‌بندی‌ها را انتخاب کنید',
                                'required' => true,
                                'live' => true,
                                'countTop' => true,
                                'countBottom' => true,
                                'clearTop' => true,
                                'iconToField' => true,
                                'iconItems' => true,
                                'icon' => 'icon-library',
                                'wireIgnore' => true,
                                'wireModel' => 'categories',
                            ])
                            @error('categories')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- کشورها (چند انتخابی) -->
                        <div>
                            @include('layouts.components.input-search-2-multi', [
                                'name' => 'countries',
                                'model' => $allCountries,
                                'searchable' => true,
                                'searchFields' => ['name_fa', 'name_en'],
                                'displayField' => 'name_fa',
                                'valueField' => 'id',
                                'label' => 'کشورهای تولید کننده',
                                'placeholder' => 'کشورها را انتخاب کنید',
                                'required' => true,
                                'live' => true,
                                'countTop' => true,
                                'countBottom' => true,
                                'clearTop' => true,
                                'iconToField' => true,
                                'iconItems' => true,
                                'icon' => 'icon-global',
                                'wireIgnore' => true,
                                'wireModel' => 'countries',
                            ])
                            @error('countries')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 4. اطلاعات IMDb -->
                <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50!">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        اطلاعات امتیازدهی و فنی
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- IMDb ID -->
                        <div>
                            @include('layouts.components.input-2', [
                                'name' => 'imdb_id',
                                'label' => 'IMDb ID',
                                'placeholder' => 'tt0113497',
                                'required' => true,
                                'wireModel' => 'imdb_id',
                                'wireModelLive' => true,
                                'rtl' => false,
                            ])
                            @error('imdb_id')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- IMDb Rating -->
                        <div>
                            @include('layouts.components.input-2', [
                                'name' => 'imdb_rating',
                                'type' => 'number',
                                'label' => 'امتیاز IMDB',
                                'placeholder' => '8.5',
                                'min' => 0,
                                'max' => 10,
                                'step' => 0.1,
                                'required' => true,
                                'wireModel' => 'imdb_rating',
                                'wireModelLive' => true,
                                'rtl' => true,
                            ])
                            @error('imdb_rating')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- سال انتشار -->
                        <div>
                            @include('layouts.components.input-search-2', [
                                'name' => 'release_year',
                                'model' => $years,
                                'searchable' => true,
                                'searchFields' => ['year'],
                                'displayField' => 'year',
                                'valueField' => 'year',
                                'label' => 'سال انتشار',
                                'placeholder' => 'سال را انتخاب کنید',
                                'required' => true,
                                'live' => true,
                                'multiple' => false,
                                'wireIgnore' => true,
                                'wireModel' => 'release_year',
                            ])
                            @error('release_year')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- زبان اصلی -->
                        <div>
                            @include('layouts.components.input-2', [
                                'name' => 'language',
                                'label' => 'زبان اصلی',
                                'placeholder' => 'انگلیسی',
                                'required' => true,
                                'wireModel' => 'language',
                                'wireModelLive' => true,
                                'rtl' => true,
                            ])
                            @error('language')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- رده سنی -->
                        <div class="md:col-span-2">
                            @include('layouts.components.input-2', [
                                'name' => 'age_rating',
                                'label' => 'رده سنی',
                                'placeholder' => '+13',
                                'required' => true,
                                'wireModel' => 'age_rating',
                                'wireModelLive' => true,
                                'rtl' => true,
                            ])
                            @error('age_rating')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 5. زمان‌بندی انتشار -->
                <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50!">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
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
                        @error('publish_at')
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- راهنمای وضعیت -->
                    @if ($status === 'future_date')
                        <div
                            class="mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                            <p class="text-sm text-blue-800 dark:text-blue-300">
                                <span class="font-medium">📅 حالت زمان‌بندی شده:</span>
                                این فیلم در تاریخ مشخص شده به صورت خودکار منتشر خواهد شد.
                            </p>
                        </div>
                    @else
                        <div
                            class="mt-4 p-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                <span class="font-medium">📅 حالت عادی:</span>
                                این فیلم با تاریخ فعلی ثبت خواهد شد.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- 6. پیش‌نمایش اطلاعات فیلم -->
                {{-- <div class="card p-6 shadow-lg rounded-xl bg-indigo-50! dark:bg-indigo-900/20! border border-indigo-200 dark:border-indigo-800"
                    wire:key="preview-{{ $title }}-{{ $content_type }}-{{ $status }}-{{ $is_free }}">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-indigo-200 dark:border-indigo-700">
                        🎬 پیش‌نمایش فیلم
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <span class="font-medium text-gray-700 dark:text-gray-300">عنوان:</span>
                            <span class="text-gray-900 dark:text-white">{{ $title ?: '--' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700 dark:text-gray-300">نام انگلیسی:</span>
                            <span class="text-gray-900 dark:text-white">{{ $e_name ?: '--' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700 dark:text-gray-300">slug:</span>
                            <span class="text-gray-900 dark:text-white">{{ $slug ?: '--' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700 dark:text-gray-300">نوع محتوا:</span>
                            <span class="text-gray-900 dark:text-white">
                                @if ($content_type)
                                    @php
                                        $contentTypeEnum = \App\Enums\ContentType::tryFrom($content_type);
                                    @endphp
                                    {{ $contentTypeEnum ? $contentTypeEnum->label() : $content_type }}
                                @else
                                    --
                                @endif
                            </span>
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
                        @if ($content_type === 'movie' && $runtime)
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">مدت زمان:</span>
                                <span class="text-gray-900 dark:text-white">{{ $runtime }} دقیقه</span>
                            </div>
                        @endif
                        @if ($content_type === 'series' && $playback_status)
                            <div>
                                <span class="font-medium text-gray-700 dark:text-gray-300">وضعیت پخش:</span>
                                @php
                                    $playbackEnum = \App\Enums\SeriesStatus::tryFrom($playback_status);
                                @endphp
                                <span
                                    class="text-gray-900 dark:text-white">{{ $playbackEnum ? $playbackEnum->label() : $playback_status }}</span>
                            </div>
                        @endif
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
                                @else
                                    --
                                @endif
                            </span>
                        </div>
                    </div>
                </div> --}}

                <!-- 7. دکمه ذخیره -->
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
                        <span wire:loading.remove wire:target="save">به‌روزرسانی فیلم</span>
                        <span wire:loading wire:target="save">در حال به‌روزرسانی...</span>
                    </button>

                    <a href="{{ route('panelAdmin.movies.index') }}"
                        class="mr-3 px-6 py-3 text-lg font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150">
                        بازگشت
                    </a>
                </div>
            </form>

            <!-- 8. مدیریت رسانه‌ها و پوسترها (خارج از فرم اصلی) -->
            <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
                <h2
                    class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                    مدیریت تصاویر و پوسترهای اصلی
                </h2>
                <livewire:user-admin.relation-manager.media-relation-manager wire:model="selectedMediaIds"
                    :primary-media-id="$indexMediaId" />
            </div>

            <!-- 9. مدیریت اشخاص -->
            <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
                <h2
                    class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                    مدیریت بازیگران
                </h2>
                <livewire:user-admin.relation-manager.person-relation-manager wire:model="actorPersonIds" role="actor"
                    component-id="actor-relation-manager" :show-index-controls="true" :initial-index-person-ids="$actorIndexPersonIds" />
            </div>

            {{-- بخش مدیریت کارگردان --}}
            <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
                <h2
                    class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                    مدیریت کارگردان
                </h2>
                <livewire:user-admin.relation-manager.person-relation-manager wire:model="directorPersonIds"
                    role="director" component-id="director-relation-manager" :show-index-controls="false" :initial-index-person-ids="[]" />
            </div>

            {{-- بخش مدیریت نویسنده‌ها --}}
            <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
                <h2
                    class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                    مدیریت نویسنده‌ها
                </h2>
                <livewire:user-admin.relation-manager.person-relation-manager wire:model="authorPersonIds"
                    role="author" component-id="author-relation-manager" :show-index-controls="false" :initial-index-person-ids="[]" />
            </div>

            {{-- بخش مدیریت دوبلور‌ها --}}
            <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
                <h2
                    class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                    مدیریت دوبلور‌ها
                </h2>
                <livewire:user-admin.relation-manager.person-relation-manager wire:model="doublerPersonIds"
                    role="doubler" component-id="doubler-relation-manager" :show-index-controls="false" :initial-index-person-ids="[]" />
            </div>


            @if (auth()->user()?->isAdmin('show-trailer'))
                <!-- 10. مدیریت لینک‌ها -->
                {{-- <div class="mt-5 pt-6 border-t border-gray-200 dark:border-gray-900">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        مدیریت لینک ها
                    </h2>
                    <livewire:user-admin.relation-manager.video-quality-relation-manager :qualityable-id="$movie->id"
                        qualityable-type="movie" />
                </div>

                <!-- 11. مدیریت فایل‌های جانبی -->
                <div class="mt-5 pt-6 border-t border-gray-200 dark:border-gray-900">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        مدیریت فایل های جانبی
                    </h2>
                    <livewire:user-admin.relation-manager.media-extra-relation-manager :mediaextraable-id="$movie->id"
                        mediaextraable-type="Movie" />
                </div> --}}

                <!-- 12. مدیریت تیزرها -->
                <div class="mt-5 pt-6 border-t border-gray-200 dark:border-gray-900">
                    <h2
                        class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        مدیریت تیزر ها
                    </h2>
                    <livewire:user-admin.relation-manager.trailer-manager :trailerable-id="$movie->id" trailerable-type="Movie" />
                </div>
            @endif
        </div>
    </div>
</div>
