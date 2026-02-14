<div class="space-y-8 p-4 sm:p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
    <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white border-b pb-3 mb-6 border-gray-200 dark:border-gray-700">
        ویرایش سریال: {{ $title }}
    </h1>

    <form wire:submit.prevent="save" class="space-y-8">

        <!-- بخش 1: اطلاعات اصلی سریال -->
        <div class="card p-6 shadow-md rounded-lg bg-gray-50 dark:bg-gray-700/50">
            <h2 class="text-xl font-bold text-indigo-600 dark:text-yellow-400 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                مشخصات عمومی
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-forms.input-field
                    name="title"
                    label="عنوان فارسی"
                    placeholder="جومانجی"
                    required
                    wire:model="title"
                />

                <x-forms.input-field
                    name="e_name"
                    label="نام انگلیسی"
                    placeholder="Jumangi"
                    required
                    wire:model.live.debounce.300ms="e_name"
                />

                <x-forms.input-field
                    name="slug"
                    label="نشانی (Slug)"
                    required
                    readonly
                    wire:model="slug"
                />
                <x-forms.switch-field
                    name="is_free"
                    label="این سریال رایگان است؟"
                    wire:model.defer="is_free"
                />
            </div>
            <div class="mt-6">
                <x-forms.textarea
                    name="description"
                    label="خلاصه داستان (توضیحات)"
                    rows="4"
                    required
                    wire:model="description"
                />
            </div>
        </div>

        <!-- بخش 2: دسته‌بندی‌ها و کشورها -->
        <div class="card p-6 shadow-md rounded-lg bg-gray-50 dark:bg-gray-700/50">
            <h2 class="text-xl font-bold text-indigo-600 dark:text-yellow-400 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                دسته‌بندی و تولید
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    {{-- کامپوننت Livewire Select برای دسته‌بندی‌ها --}}
                    <livewire:components.forms.searchable-select
                        required
                        label="دسته‌بندی‌ها"
                        :model="$allCategories"
                        t_name="name"
                        name="categories"
                        wire:model="categories"
                        t_id="id"
                        :key="'category-select-' . $series->id"
                    />
                    @error('categories') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    {{-- کامپوننت Livewire Select برای کشورها --}}
                    <livewire:components.forms.searchable-select
                        required
                        label="کشورهای سازنده"
                        :model="$allCountries"
                        t_name="name_fa"
                        t_id="id"
                        name="countries"
                        wire:model="countries"
                        :key="'country-select-' . $series->id"
                    />
                    @error('countries') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>


        <!-- بخش 3: اطلاعات جزئی و فنی (IMDB و ...) -->
        <div class="card p-6 shadow-md rounded-lg bg-gray-50 dark:bg-gray-700/50">
            <h2 class="text-xl font-bold text-indigo-600 dark:text-yellow-400 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                اطلاعات جزئی (IMDb و رده‌بندی)
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-forms.input-field
                    name="imdb_id"
                    label="IMDb ID"
                    placeholder="tt1234567"
                    required
                    wire:model="imdb_id"
                />

                <x-forms.input-field
                    type="number"
                    name="imdb_rating"
                    min="0"
                    step="0.1"
                    max="10"
                    label="امتیاز IMDB (از 10)"
                    required
                    wire:model="imdb_rating"
                />

                <div>
                    {{-- کامپوننت Livewire Select برای سال انتشار --}}
                    <livewire:components.forms.searchable-select
                        required
                        label="سال انتشار"
                        :multiple="false"
                        :model="$years"
                        t_name="year"
                        t_id="year"
                        name="release_year"
                        wire:model="release_year"
                        :key="'year-select-' . $series->id"
                    />
                    @error('release_year') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <x-forms.input-field
                    name="language"
                    label="زبان اصلی"
                    placeholder="انگلیسی"
                    required
                    wire:model="language"
                />

                <x-forms.input-field
                    name="age_rating"
                    label="رده سنی (مثلاً +13)"
                    placeholder="PG-13"
                    required
                    wire:model="age_rating"
                />
            </div>
        </div>

        <!-- دکمه ذخیره -->
        <div class="pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-start">
            <button type="submit"
                    wire:loading.attr="disabled"
                    wire:target="save"
                    class="flex items-center gap-2 px-6 py-3 text-lg font-medium text-white bg-indigo-600 dark:bg-yellow-500 rounded-lg hover:bg-indigo-700 dark:hover:bg-yellow-600 transition duration-150 shadow-xl shadow-indigo-500/30 dark:shadow-yellow-500/30 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                <svg wire:loading wire:target="save" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="save">ذخیره و ویرایش اطلاعات اصلی</span>
                <span wire:loading wire:target="save">در حال ذخیره...</span>
            </button>
        </div>

    </form>

    <div class="pt-8 space-y-8">
        {{-- مدیریت رسانه‌ها (پوستر و تصاویر) --}}
        <livewire:user-admin.relation-manager.media-relation-manager
            wire:model="selectedMediaIds"
            :primary-media-id="$indexMediaId"
            :key="'media-manager-' . $series->id"
        />

        {{-- مدیریت فصل‌ها (Season Manager) --}}
        @if(auth()->user()->isAdmin('show-season'))
            <livewire:user-admin.relation-manager.season-manager
                :seasonable-id="$series->id"
                :key="'season-manager-' . $series->id"
            />
        @endif

        {{-- مدیریت تریلرها (Trailer Manager) --}}
        @if(auth()->user()->isAdmin('show-trailer'))
            <livewire:user-admin.relation-manager.trailer-manager
                :trailerable-id="$series->id"
                trailerable-type="Series"
                :key="'trailer-manager-' . $series->id"
            />
        @endif
        <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                مدیریت بازیگران
            </h2>
            <livewire:user-admin.relation-manager.person-relation-manager
                wire:model="actorPersonIds"
                {{--                    wire:model:index-person-ids="actorIndexPersonIds"--}}
                role="actor"
                component-id="actor-relation-manager"
                :initial-index-person-ids="$actorIndexPersonIds"
            />
        </div>
        <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                مدیریت کارگردان
            </h2>
            <livewire:user-admin.relation-manager.person-relation-manager
                wire:model="directorPersonIds"
                role="director"
                :show-index-controls="false"
                component-id="director-relation-manager"
                :initial-index-person-ids="[]"
            />
        </div>
        <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                مدیریت نویسنده ها
            </h2>
            <livewire:user-admin.relation-manager.person-relation-manager
                wire:model="authorPersonIds"
                role="author"
                :show-index-controls="false"
                component-id="author-relation-manager"
                :initial-index-person-ids="[]"
            />
        </div>
        <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                مدیریت دوبلور ها
            </h2>
            <livewire:user-admin.relation-manager.person-relation-manager
                wire:model="doublerPersonIds"
                role="doubler"
                :show-index-controls="false"
                component-id="doubler-relation-manager"
                :initial-index-person-ids="[]"
            />
        </div>
    </div>

</div>
