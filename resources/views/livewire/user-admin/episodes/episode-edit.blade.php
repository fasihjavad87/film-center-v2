@php
    $seasonsCollection = collect($filteredSeasons);
    $seriesCollection = collect($series);
@endphp

<div class="p-4 sm:p-6 lg:p-8">
    <div
        class="w-full bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 max-w-5xl mx-auto">
        <div class="p-6 sm:p-8">

            <!-- عنوان فرم -->
            <h1 class="text-xl font-bold text-gray-900 dark:text-white border-b pb-3 mb-6 border-indigo-200 dark:border-yellow-600/50">
                ویرایش قسمت
            </h1>

            <form wire:submit.prevent="update" class="space-y-6">

                <!-- اطلاعات اصلی قسمت -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- انتخاب سریال مادر -->
                    <div>
                        <livewire:components.forms.searchable-select
                            required
                            :multiple="false"
                            label="سریال ها"
                            :model="$seriesCollection"
                            t_name="title"
                            t_id="id"
                            name="series_id"
                            wire:model.live="series_id"
                        />
                        @error('series_id') <span
                            class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- انتخاب فصل (فقط وقتی سریال انتخاب شده نمایش داده میشه) -->
                    @if($showSeasons)
                        <div wire:transition.fade>
                            <!-- select ساده برای تست -->
                            <div class="mb-4">
                                <label for="season_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    فصل‌ها <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="season_id"
                                    name="season_id"
                                    wire:model="season_id"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white"
                                    required
                                >
                                    <option value="">-- انتخاب فصل --</option>
                                    @foreach($seasonsCollection as $season)
                                        <option value="{{ $season['id'] }}" {{ $season['id'] == $season_id ? 'selected' : '' }}>
                                            {{ $season['display_title'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('season_id')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- پیام راهنما -->
                            @if($seasonsCollection->isEmpty())
                                <p class="text-sm text-orange-500 mt-2">
                                    ⚠️ هیچ فصلی برای این سریال یافت نشد.
                                </p>
                            @else
                                <p class="text-sm text-green-500 mt-2">
                                    ✅ {{ $seasonsCollection->count() }} فصل پیدا شد.
                                </p>
                            @endif
                        </div>
                    @else
                        <!-- پیام راهنما وقتی سریال انتخاب نشده -->
                        <div
                            class="flex items-center justify-center h-full min-h-[60px] border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                🔄 لطفاً ابتدا یک سریال انتخاب کنید
                            </p>
                        </div>
                    @endif

                    <!-- عنوان قسمت -->
                    <x-forms.input-field
                        name="title"
                        label="عنوان قسمت"
                        required
                        placeholder="قسمت اول، قسمت پایانی"
                        wire:model="title"
                    />

                    <!-- شماره قسمت -->
                    <x-forms.input-field
                        type="number"
                        name="episode_number"
                        label="شماره قسمت"
                        required
                        min="1"
                        wire:model="episode_number"
                    />

                    <!-- مدت زمان -->
                    <x-forms.input-field
                        type="number"
                        name="runtime"
                        label="مدت زمان (دقیقه)"
                        placeholder="45"
                        min="1"
                        wire:model="runtime"
                    />
                    <x-forms.switch-field
                        name="is_free"
                        label="این قسمت رایگان است؟"
                        wire:model.defer="is_free"
                    />

                </div>

                <!-- بخش انتخاب منبع -->
{{--                <div class="border-t border-gray-200 dark:border-gray-700 pt-6">--}}
{{--                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">منبع قسمت</h3>--}}

{{--                    <div class="grid grid-cols-1 gap-6">--}}
{{--                        --}}{{-- بخش انتخاب نوع منبع --}}
{{--                        <div>--}}
{{--                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نوع منبع (لینک یا فایل)</label>--}}
{{--                            <div class="flex gap-x-6 pt-1">--}}
{{--                                <x-forms.radio--}}
{{--                                    label="لینک مستقیم"--}}
{{--                                    name="source_type_episode"--}}
{{--                                    wire:model.live="source_type_episode"--}}
{{--                                    value="episode-url"--}}
{{--                                />--}}
{{--                                <x-forms.radio--}}
{{--                                    label="آپلود فایل"--}}
{{--                                    name="source_type_episode"--}}
{{--                                    wire:model.live="source_type_episode"--}}
{{--                                    value="episode-file"--}}
{{--                                />--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        --}}{{-- فیلد مربوط به منبع --}}
{{--                        @if($source_type_episode === 'episode-url')--}}
{{--                            <x-forms.input-field--}}
{{--                                name="episode_url"--}}
{{--                                label="لینک قسمت (URL)"--}}
{{--                                required--}}
{{--                                wire:model="episode_url"--}}
{{--                            />--}}
{{--                        @elseif($source_type_episode === 'episode-file')--}}
{{--                            --}}{{-- آپدیت ظاهر آپلود فایل --}}
{{--                            <div class="border border-dashed border-gray-400 dark:border-gray-600 rounded-lg p-5 bg-gray-50 dark:bg-gray-700/50">--}}
{{--                                <label for="episode_file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">--}}
{{--                                    فایل قسمت (ویدئو)--}}
{{--                                    @if(!$existing_file)--}}
{{--                                        <span class="text-red-500">*</span>--}}
{{--                                    @endif--}}
{{--                                </label>--}}

{{--                                <div x-data="{ isUploading: false, progress: 0, filename: '', existingFile: @js($existing_file) }"--}}
{{--                                     x-on:livewire-upload-start="isUploading = true"--}}
{{--                                     x-on:livewire-upload-finish="isUploading = false; progress = 100;"--}}
{{--                                     x-on:livewire-upload-error="isUploading = false"--}}
{{--                                     x-on:livewire-upload-progress="progress = $event.detail.progress">--}}

{{--                                    <div @click="$refs.fileInput.click()"--}}
{{--                                         class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-indigo-400 dark:border-yellow-400 rounded-lg cursor-pointer hover:border-indigo-600 dark:hover:border-yellow-600 transition duration-150">--}}

{{--                                        <input type="file"--}}
{{--                                               id="episode_file"--}}
{{--                                               wire:model="episode_file"--}}
{{--                                               x-ref="fileInput"--}}
{{--                                               @change="filename = $refs.fileInput.files.length ? $refs.fileInput.files[0].name : ''"--}}
{{--                                               class="hidden">--}}

{{--                                        <svg class="w-8 h-8 text-indigo-500 dark:text-yellow-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 014 4v1H6a2 2 0 00-2 2v10a2 2 0 01-2 2H3"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-1-5h.01M16 5v.01"></path></svg>--}}

{{--                                        <p class="text-sm text-gray-500 dark:text-gray-400 text-center">--}}
{{--                                            <span class="font-semibold text-indigo-600 dark:text-yellow-400 hover:text-indigo-800 dark:hover:text-yellow-600">برای آپلود کلیک کنید</span> یا فایل را بکشید و رها کنید.--}}
{{--                                        </p>--}}

{{--                                    </div>--}}

{{--                                    --}}{{-- نمایش وضعیت فایل --}}
{{--                                    <div class="mt-4" x-show="filename || existingFile || isUploading" x-cloak>--}}
{{--                                        <div x-show="isUploading" class="space-y-2">--}}
{{--                                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">در حال آپلود فایل: <span x-text="filename"></span></p>--}}
{{--                                            <div class="flex items-center space-x-2 rtl:space-x-reverse">--}}
{{--                                                <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">--}}
{{--                                                    <div class="bg-indigo-600 dark:bg-yellow-500 h-2.5 rounded-full transition-all duration-300" :style="`width: ${progress}%`"></div>--}}
{{--                                                </div>--}}
{{--                                                <span class="text-xs font-medium text-indigo-600 dark:text-yellow-500" x-text="`${progress}%`"></span>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}

{{--                                        <div x-show="!isUploading && (filename || existingFile)" class="flex justify-between items-center bg-white dark:bg-gray-700 p-3 rounded-lg border border-gray-300 dark:border-gray-600">--}}
{{--                                            <span class="text-sm truncate" x-text="filename || existingFile"></span>--}}

{{--                                            <button type="button"--}}
{{--                                                    class="text-red-500 hover:text-red-700 transition duration-150"--}}
{{--                                                    @click="$refs.fileInput.value = ''; filename=''; existingFile=''; $wire.resetFile();"--}}
{{--                                                    title="حذف فایل">--}}
{{--                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>--}}
{{--                                            </button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @error('episode_file')--}}
{{--                                <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>--}}
{{--                                @enderror--}}
{{--                            </div>--}}
{{--                        @endif--}}
{{--                    </div>--}}
{{--                </div>--}}

                <!-- اطلاعات انتخاب شده (برای دیباگ) -->
                @if($series_id && $season_id)
                    <div
                        class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-blue-800 dark:text-blue-300 mb-2">📋 اطلاعات انتخاب شده:</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                            <div><span class="font-medium">سریال:</span>
                                {{ $series->firstWhere('id', $series_id)->title ?? 'نامشخص' }}
                            </div>
                            <div><span class="font-medium">فصل:</span>
                                {{ collect($filteredSeasons)->firstWhere('id', $season_id)['title'] ?? 'نامشخص' }}
                            </div>
                        </div>
                    </div>
                @endif

                <!-- دکمه ذخیره -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-start gap-4">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="update"
                            class="flex items-center gap-2 px-3 py-2 text-base font-medium text-white bg-indigo-600 dark:bg-yellow-500 rounded-lg hover:bg-indigo-700 dark:hover:bg-yellow-600 transition duration-150 shadow-xl shadow-indigo-500/30 dark:shadow-yellow-500/30 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg wire:loading wire:target="update" class="animate-spin h-5 w-5 text-white"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="update">ویرایش قسمت</span>
                        <span wire:loading wire:target="update">در حال ویرایش...</span>
                    </button>

                    <a href="{{ route('panelAdmin.episodes.index') }}"
                       class="flex items-center gap-2 px-3 py-2 text-base font-medium text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition duration-150">
                        انصراف
                    </a>
                </div>
            </form>
{{--            @if(auth()->user()->isAdmin('show-trailer'))--}}
                <div class="mt-5 pt-6 border-t border-gray-200 dark:border-gray-900">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                        مدیریت لینک ها
                    </h2>
                    <livewire:user-admin.relation-manager.video-quality-relation-manager :qualityable-id="$episode->id" qualityable-type="episode"/>
                </div>
{{--            @endif--}}
            {{--            @if(auth()->user()->isAdmin('show-trailer'))--}}
            <div class="mt-5 pt-6 border-t border-gray-200 dark:border-gray-900">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                    مدیریت فایل های جانبی
                </h2>
                <livewire:user-admin.relation-manager.media-extra-relation-manager :mediaextraable-id="$episode->id" mediaextraable-type="episode"/>
            </div>
            {{--            @endif--}}
        </div>
    </div>
</div>
