<div class="space-y-8 p-4 sm:p-6 bg-white dark:bg-gray-900 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700">
    <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white border-b pb-3 mb-6 border-indigo-200 dark:border-yellow-600">
        ایجاد سریال جدید
    </h1>

    <form wire:submit.prevent="save" class="space-y-8">

        <!-- بخش 1: اطلاعات اصلی و توضیحات -->
        <div class="card p-6 shadow-lg rounded-xl bg-gray-50 dark:bg-gray-800/80 transition-shadow hover:shadow-xl">
            <h2 class="text-2xl font-semibold text-indigo-600 dark:text-yellow-400 mb-5 pb-2 border-b border-gray-300 dark:border-gray-600">
                مشخصات عمومی
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-forms.input-field
                    name="title"
                    label="عنوان فارسی"
                    placeholder="بازی تاج و تخت"
                    required
                    wire:model="title"
                />

                <x-forms.input-field
                    name="e_name"
                    label="نام انگلیسی (برای Slug)"
                    placeholder="Game of Thrones"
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
                    label="خلاصه داستان و توضیحات کامل"
                    rows="4"
                    required
                    wire:model="description"
                />
            </div>
        </div>

        <!-- بخش 2: دسته‌بندی، کشور و سال -->
        <div class="card p-6 shadow-lg rounded-xl bg-gray-50 dark:bg-gray-800/80 transition-shadow hover:shadow-xl">
            <h2 class="text-2xl font-semibold text-indigo-600 dark:text-yellow-400 mb-5 pb-2 border-b border-gray-300 dark:border-gray-600">
                جزئیات تولید و دسته‌بندی
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5">
                <div>
                    <livewire:components.forms.searchable-select
                        required
                        label="دسته بندی ها"
                        :model="$allCategories"
                        t_name="name"
                        name="categories"
                        wire:model="categories"
                        t_id="id"
                        :key="'categories-create'"
                    />
                    @error('categories') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <livewire:components.forms.searchable-select
                        required
                        label="کشورهای سازنده"
                        :model="$allCountries"
                        t_name="name_fa"
                        t_id="id"
                        name="countries"
                        wire:model="countries"
                        :key="'countries-create'"
                    />
                    @error('countries') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <livewire:components.forms.searchable-select
                        required
                        label="سال انتشار"
                        :multiple="false"
                        :model="$years"
                        t_name="year"
                        t_id="year"
                        name="release_year"
                        wire:model="release_year"
                        :key="'year-create'"
                    />
                    @error('release_year') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- بخش 3: اطلاعات IMDB و پوستر -->
        <div class="card p-6 shadow-lg rounded-xl bg-gray-50 dark:bg-gray-800/80 transition-shadow hover:shadow-xl">
            <h2 class="text-2xl font-semibold text-indigo-600 dark:text-yellow-400 mb-5 pb-2 border-b border-gray-300 dark:border-gray-600">
                امتیازدهی و رسانه‌ها
            </h2>

                {{-- ستون 1 و 2: اطلاعات IMDB --}}
                <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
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

                    <x-forms.input-field
                        name="language"
                        label="زبان"
                        placeholder="انگلیسی"
                        required
                        wire:model="language"
                    />

                    <x-forms.input-field
                        name="age_rating"
                        label="رده سنی (مثلاً +13)"
                        placeholder="TV-MA"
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
                <span wire:loading.remove wire:target="save">ایجاد سریال و ذخیره</span>
                <span wire:loading wire:target="save">در حال ایجاد...</span>
            </button>
        </div>
    </form>

    {{-- مدیریت رسانه‌های جانبی (تصاویر، بک‌گراند و...) --}}
    <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">مدیریت رسانه‌های اضافی</h2>
        <p class="text-gray-600 dark:text-gray-400 mb-6">این بخش برای افزودن تصاویر، تیزرها یا پوستر‌های ثانویه است.</p>
        <livewire:user-admin.relation-manager.media-relation-manager
            wire:model="selectedMediaIds"
            :primary-media-id="$indexMediaId"
            {{--        wire:key="media-manager-{{ $indexMediaId }}"--}}
        />
    </div>

</div>
