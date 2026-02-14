<div class="p-4 sm:p-6 lg:p-8">
    <div
        class="w-full bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 max-w-6xl mx-auto">
        <div class="p-6 sm:p-10">

            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white border-b pb-4 mb-8 border-indigo-300 dark:border-yellow-600">
                ویرایش فیلم
            </h1>

            <form wire:submit.prevent="save" class="space-y-8">

                <!-- 1. اطلاعات اصلی فیلم -->
                <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50! ">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        مشخصات اصلی
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- عنوان -->
                        <x-forms.input-field
                            name="title"
                            label="عنوان فارسی"
                            placeholder="جومانجی"
                            required
                            wire:model="title"
                        />
                        <!-- نام انگلیسی -->
                        <x-forms.input-field
                            name="e_name"
                            label="نام انگلیسی"
                            placeholder="Jumanji"
                            required
                            wire:model.live.debounce.300ms="e_name"
                        />
                        <!-- نشانی (Slug) -->
                        <x-forms.input-field
                            name="slug"
                            label="نشانی (Slug)"
                            required
                            wire:model="slug"
                        />
                        <!-- وضعیت -->
                        <x-forms.select-field
                            required
                            name="status"
                            label="وضعیت فیلم"
                            :options="\App\Enums\MoviesStatus::cases()"
                            wire:model.defer="status"
                        />
                        <!-- مدت زمان -->
                        <x-forms.input-field
                            type="number"
                            name="runtime"
                            label="مدت زمان (دقیقه)"
                            required
                            wire:model="runtime"
                        />
                        <x-forms.switch-field
                            name="is_free"
                            label="این فیلم رایگان است؟"
                            wire:model.defer="is_free"
                        />
                    </div>
                </div>

                <!-- 2. توضیحات، دسته بندی و کشور -->
                <div class="grid grid-cols-1 gap-8">
                    <!-- توضیحات -->
                    <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50! ">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                            توضیحات فیلم
                        </h2>
                        <x-forms.textarea
                            name="description"
                            label="توضیحات کامل فیلم"
                            required
                            rows="7"
                            wire:model="description"
                        />
                    </div>

                    <!-- دسته بندی و کشور -->
                    <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50! ">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                            دسته‌بندی‌ها و مناطق تولید
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- دسته بندی ها -->
                            <div>
                                <livewire:components.forms.searchable-select
                                    required
                                    label="دسته‌بندی‌ها"
                                    :model="$allCategories"
                                    t_name="name"
                                    name="categories"
                                    wire:model="categories"
                                    t_id="id"
                                    :key="'categories-select'"
                                />
                                @error('categories') <span
                                    class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <!-- کشور ها -->
                            <div>
                                <livewire:components.forms.searchable-select
                                    required
                                    label="کشورهای تولید کننده"
                                    :model="$allCountries"
                                    t_name="name_fa"
                                    t_id="id"
                                    name="countries"
                                    wire:model="countries"
                                    :key="'countries-select'"
                                />
                                @error('countries') <span
                                    class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. اطلاعات IMDb -->
                <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50! ">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        اطلاعات امتیازدهی و فنی
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- IMDb ID -->
                        <x-forms.input-field
                            name="imdb_id"
                            label="IMDb ID"
                            required
                            wire:model="imdb_id"
                        />
                        <!-- IMDb Rating -->
                        <x-forms.input-field
                            type="number"
                            name="imdb_rating"
                            min="0"
                            step="0.1"
                            max="10"
                            label="امتیاز IMDB"
                            required
                            wire:model="imdb_rating"
                        />
                        <!-- سال انتشار -->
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
                                :key="'year-select'"
                            />
                            @error('release_year') <span
                                class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <!-- زبان -->
                        <x-forms.input-field
                            name="language"
                            label="زبان اصلی"
                            required
                            wire:model="language"
                        />
                        <!-- رده سنی -->
                        <x-forms.input-field
                            name="age_rating"
                            label="رده سنی (مانند +13)"
                            required
                            wire:model="age_rating"
                        />
                    </div>
                </div>

                <!-- 4. مدیریت منبع فیلم (لینک یا فایل) -->
{{--                <div class="card p-6 shadow-lg rounded-xl bg-gray-50! dark:bg-gray-900/50! ">--}}
{{--                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">--}}
{{--                        منبع فایل فیلم--}}
{{--                    </h2>--}}
{{--                    <livewire:user-admin.relation-manager.video-quality-relation-manager :qualityable-id="$movie->id" qualityable-type="movie"/>--}}
{{--                    <div class="flex flex-col gap-y-4">--}}
{{--                        <label class="text-sm font-medium text-gray-700 dark:text-gray-200">انتخاب نوع منبع</label>--}}
{{--                        <div class="flex gap-x-6">--}}
{{--                            <x-forms.radio--}}
{{--                                label="لینک مستقیم (URL)"--}}
{{--                                name="source_type"--}}
{{--                                wire:model.live="source_type"--}}
{{--                                value="url"--}}
{{--                                checked--}}
{{--                            />--}}
{{--                            <x-forms.radio--}}
{{--                                label="آپلود فایل"--}}
{{--                                name="source_type"--}}
{{--                                wire:model.live="source_type"--}}
{{--                                value="file"--}}
{{--                            />--}}
{{--                        </div>--}}

{{--                        <div class="pt-4">--}}
{{--                            @if($source_type === 'url')--}}
{{--                                <!-- ورودی لینک -->--}}
{{--                                <x-forms.input-field--}}
{{--                                    name="movie_url"--}}
{{--                                    label="لینک مستقیم فیلم (URL)"--}}
{{--                                    placeholder="https://example.com/movie.mp4"--}}
{{--                                    required--}}
{{--                                    wire:model="movie_url"--}}
{{--                                />--}}
{{--                            @elseif($source_type === 'file')--}}
{{--                                <!-- بخش آپلود فایل -->--}}
{{--                                <div x-data="{ isUploading: false, progress: 0, filename: '' }"--}}
{{--                                     x-on:livewire-upload-start="isUploading = true; progress = 0"--}}
{{--                                     x-on:livewire-upload-finish="isUploading = false; progress = 100"--}}
{{--                                     x-on:livewire-upload-error="isUploading = false"--}}
{{--                                     x-on:livewire-upload-progress="progress = $event.detail.progress"--}}
{{--                                     class="mt-2">--}}

{{--                                    <label for="movie_file"--}}
{{--                                           class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">--}}
{{--                                        فایل فیلم را انتخاب کنید--}}
{{--                                        <span class="text-red-500">*</span>--}}
{{--                                    </label>--}}

{{--                                    <div--}}
{{--                                        class="flex flex-col border-2 border-dashed border-indigo-200 dark:border-yellow-700 rounded-xl py-4 px-6 gap-3 cursor-pointer hover:border-indigo-500 dark:hover:border-yellow-400 transition"--}}
{{--                                        @click="$refs.movieFileInput.click()">--}}
{{--                                        <input--}}
{{--                                            type="file"--}}
{{--                                            id="movie_file"--}}
{{--                                            wire:model="movie_file"--}}
{{--                                            x-ref="movieFileInput"--}}
{{--                                            @change="filename = $refs.movieFileInput.files.length ? $refs.movieFileInput.files[0].name : ''"--}}
{{--                                            class="hidden"--}}
{{--                                        >--}}
{{--                                        <div class="flex items-center justify-between">--}}
{{--                                            <div class="flex items-center gap-x-3.5">--}}
{{--                                                <!-- آیکون و نام فایل -->--}}
{{--                                                <div>--}}
{{--                                                    <svg class="w-8 h-8 text-indigo-500 dark:text-yellow-400"--}}
{{--                                                         fill="none" stroke="currentColor" viewBox="0 0 24 24"--}}
{{--                                                         xmlns="http://www.w3.org/2000/svg">--}}
{{--                                                        <path stroke-linecap="round" stroke-linejoin="round"--}}
{{--                                                              stroke-width="2"--}}
{{--                                                              d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 013.73 8.356M16 16v2a2 2 0 01-2 2h-4a2 2 0 01-2-2v-2"></path>--}}
{{--                                                    </svg>--}}
{{--                                                </div>--}}
{{--                                                <div>--}}
{{--                                                    <span x-show="!filename" class="text-gray-600 dark:text-gray-300">کلیک کنید تا فایل را انتخاب کنید</span>--}}
{{--                                                    <span x-text="filename"--}}
{{--                                                          class="font-medium text-gray-800 dark:text-white"></span>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                            @if($movie_file)--}}
{{--                                                <button type="button"--}}
{{--                                                        class="text-red-500 hover:text-red-700 p-1 rounded-full transition"--}}
{{--                                                        @click.stop="$refs.movieFileInput.value = ''; filename=''; $wire.set('movie_file', null)">--}}
{{--                                                    <i class="fa-light fa-xmark"></i>--}}
{{--                                                </button>--}}
{{--                                            @endif--}}
{{--                                        </div>--}}

{{--                                        <!-- نوار پیشرفت -->--}}
{{--                                        <div x-show="isUploading" class="mt-2">--}}
{{--                                            <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">--}}
{{--                                                <div--}}
{{--                                                    class="bg-indigo-600 dark:bg-yellow-500 h-2.5 rounded-full transition-all duration-300"--}}
{{--                                                    :style="`width: ${progress}%`"></div>--}}
{{--                                            </div>--}}
{{--                                            <span--}}
{{--                                                class="text-xs text-indigo-600 dark:text-yellow-500 select-none mt-1 block text-left"--}}
{{--                                                x-text="`${progress}%`"></span>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

{{--                                    @error('movie_file')--}}
{{--                                    <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>--}}
{{--                                    @enderror--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

                <!-- دکمه ذخیره -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-900 flex justify-start">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save, movie_file, poster"
                            class="flex items-center gap-2 px-6 py-3 text-lg font-medium text-white bg-indigo-600 dark:bg-yellow-500 rounded-lg hover:bg-indigo-700 dark:hover:bg-yellow-600 transition duration-150 shadow-xl shadow-indigo-500/30 dark:shadow-yellow-500/30 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg wire:loading wire:target="save, movie_file, poster" class="animate-spin h-5 w-5 text-white"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="save, movie_file, poster">ذخیره فیلم</span>
                        <span wire:loading wire:target="save, movie_file, poster">در حال پردازش و ذخیره...</span>
                    </button>
                </div>
            </form>

            <!-- 5. مدیریت رسانه‌ها و پوسترها (خارج از فرم اصلی) -->
            <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-900">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                    مدیریت تصاویر و پوسترهای اصلی
                </h2>
                <livewire:user-admin.relation-manager.media-relation-manager
                    wire:model="selectedMediaIds"
                    :primary-media-id="$indexMediaId"
                    {{--        wire:key="media-manager-{{ $indexMediaId }}"--}}
                />
            </div>
            {{--            @if(auth()->user()->isAdmin('show-trailer'))--}}
            <div class="mt-5 pt-6 border-t border-gray-200 dark:border-gray-900">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                    مدیریت لینک ها
                </h2>
                <livewire:user-admin.relation-manager.video-quality-relation-manager :qualityable-id="$movie->id" qualityable-type="movie"/>
            </div>
{{--            --}}{{--            @endif--}}
{{--            @if(auth()->user()->isAdmin('show-trailer'))--}}
                <div class="mt-5 pt-6 border-t border-gray-200 dark:border-gray-900">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                       مدیریت فایل های جانبی
                    </h2>
                    <livewire:user-admin.relation-manager.media-extra-relation-manager :mediaextraable-id="$movie->id" mediaextraable-type="Movie"/>
                </div>
{{--            @endif--}}
            @if(auth()->user()->isAdmin('show-trailer'))
                <div class="mt-5 pt-6 border-t border-gray-200 dark:border-gray-900">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        مدیریت تیزر ها
                    </h2>
                    <livewire:user-admin.relation-manager.trailer-manager :trailerable-id="$movie->id" trailerable-type="Movie"/>
                </div>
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

</div>

