<div
    x-data="{
showEpisodeDeleteModal: false,
}"
    {{-- Global dispatch listeners برای مودال حذف قسمت (با کنترل اسکرول) --}}
    x-on:show-episode-delete-modal.window="showEpisodeDeleteModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-episode-delete-modal.window="showEpisodeDeleteModal = false; document.body.style.overflow = 'auto';"
>
    <div class="card mt-7">
        <div class="card-body">

            <div class="flex flex-col-reverse md:flex-row md:justify-between items-start">
                <div class="search w-full md:w-[60%] mt-4 md:mt-0">
                    <label class="label-search">قسمت ها</label>
                </div>
                <div class="flex gap-x-1 w-full md:w-max justify-between">
                    @if(auth()->user()->isAdmin('create-episode'))
                        <a href="#" wire:click.prevent="openAddModal"
                           class="bg-green-500 text-white w-max px-3.5 py-2 rounded-lg hover:bg-green-600 transition duration-150 shadow-md shadow-green-500/50">افزودن
                            قسمت جدید</a>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto mt-4">
                <div class="parent-table w-max md:w-full overflow-auto md:overflow-hidden"
                     wire:key="episode-list-table">
                    <table class="box-table">
                        <thead class="table-head">
                        <tr>
                            <th>نام سریال</th>
                            <th>شماره فصل</th>
                            <th>شماره قسمت</th>
                            <th>عنوان</th>
                            <th>رایگان؟</th>
                            <th>مدت زمان</th>
                            <th>تاریخ ایجاد</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($episodes as $episode)
                            <tr class="table-item">
                                <td><span class="font-normal">{{ $episode->season->series->title }}</span></td>
                                <td><span class="font-normal">{{ $episode->season->title }}</span></td>
                                <td><span class="font-normal">{{ $episode->episode_number }}</span></td>
                                <td><span class="font-normal">{{ $episode->title }}</span></td>
                                <td>
                                <span class="{{ $episode->isFreeClasses() }}">
                                    {{ $episode->isFreeLabel() }}
                                </span>
                                </td>
                                <td><span class="font-normal">{{ $episode->runtime }} دقیقه</span></td>
                                <td>
                                <span
                                    class="font-normal">{{ \Hekmatinasser\Verta\Verta::instance($episode->created_at)->format('Y/m/d') }}</span>
                                </td>
                                <td class="flex justify-center items-end gap-x-2.5">
                                    @if(auth()->user()->isAdmin('edit-season'))
                                        <a href="{{ route('panelAdmin.episodes.edite', $episode->id ) }}"
                                           class="text-green-400 hover:text-green-500 transition duration-150 cursor-pointer"
                                           title="ویرایش کامل">
                                            <svg class="w-5 h-5 fill-transparent">
                                                <use xlink:href="#icon-square-arrow-left-up"></use>
                                            </svg>
                                        </a>
                                    @endif
                                    @if(auth()->user()->isAdmin('edit-episode'))
                                        {{-- اصلاح: از editTrailer به editEpisode تغییر یافت --}}
                                        <a wire:click.prevent="editEpisode({{ $episode->id }})"
                                           class="text-blue-400 hover:text-blue-500 transition duration-150 cursor-pointer"
                                           title="ویرایش قسمت">
                                            <svg class="w-5 h-5 fill-transparent">
                                                <use xlink:href="#icon-pen-new-square"></use>
                                            </svg>
                                        </a>
                                    @endif
                                    @if(auth()->user()->isAdmin('delete-episode'))
                                        {{-- استفاده از title برای نام قسمت در مودال حذف --}}
                                        <a href="#"
                                           wire:click.prevent="openDeleteModal({{ $episode->id }} , '{{ $episode->title }}')"
                                           x-on:click="$dispatch('show-episode-delete-modal')"
                                           class="text-red-400 hover:text-red-500 transition duration-150 cursor-pointer"
                                           title="حذف قسمت">
                                            <svg class="w-5 h-5 fill-transparent">
                                                <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                            </svg>
                                        </a>
                                    @endif

                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>


        </div>
    </div>

    <!-- MODAL افزودن/ویرایش قسمت (آپدیت شده) -->
    <div x-data="{ openEpisodeModal: false }"
         x-on:open-episode-modal.window="openEpisodeModal = true; document.body.style.overflow = 'hidden';"
         x-on:close-episode-modal.window="openEpisodeModal = false; document.body.style.overflow = 'auto';" x-cloak>

        <div x-show="openEpisodeModal" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 flex items-start justify-center bg-black/50 z-50 p-4 overflow-y-auto">

            <div x-show="openEpisodeModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 {{-- استایل واکنش‌گرا و مدرن --}}
                 class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-2xl mt-10 sm:mt-20 transform transition-all duration-300 relative">

                <button @click="$dispatch('close-episode-modal')"
                        class="absolute top-4 left-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 border-b pb-3 border-gray-200 dark:border-gray-700">
                    {{ $editingEpisodeId ? 'ویرایش قسمت' : 'افزودن قسمت جدید' }}
                </h2>

                <form wire:submit.prevent="saveEpisode">
                    <div class="grid grid-cols-1 gap-6 mb-8">
                        {{-- فیلدهای اصلی --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <x-forms.input-field name="episode_title" label="عنوان قسمت" required
                                                 wire:model="episode_title"/>
                            <x-forms.input-field type="number" name="episode_number" label="شماره قسمت" required
                                                 wire:model="episode_number"/>
                            <x-forms.input-field type="number" name="episode_runtime" label="مدت زمان (دقیقه)" required
                                                 wire:model="episode_runtime"/>
                            <x-forms.switch-field
                                name="episode_is_free"
                                label="این قسمت رایگان است؟"
                                wire:model.defer="episode_is_free"
                            />
                        </div>
                        <span class="text-indigo-600 font-medium">برای اضافه کردن لینک به ویرایش کامل قسمت بروید!</span>
                        {{-- بخش انتخاب منبع --}}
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

                        {{-- فیلد مربوط به منبع --}}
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
                        {{--                                    <span class="text-red-500">*</span>--}}
                        {{--                                </label>--}}

                        {{--                                <div x-data="{ isUploading: false, progress: 0, filename: '', existingFile: @js($episode_file) }"--}}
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
                        {{--                                                    --}}{{-- reset all file/url related data --}}
                        {{--                                                    @click="$refs.fileInput.value = ''; filename=''; existingFile=''; $wire.set('episode_file', null); $wire.set('episode_url', ''); $wire.set('source_type_episode', 'episode-url'); $dispatch('toast-notification', { message: 'فیلد فایل پاک شد.', duration: 3000 })"--}}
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
                    </div>

                    {{-- دکمه‌های فوتر --}}
                    <div class="mt-8 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                        <button type="button" @click="$dispatch('close-episode-modal')"
                                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150">
                            انصراف
                        </button>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 dark:bg-yellow-500 rounded-lg hover:bg-indigo-700 dark:hover:bg-yellow-600 transition duration-150 shadow-lg shadow-indigo-500/30 dark:shadow-yellow-500/30"
                                wire:loading.attr="disabled"
                                wire:target="saveEpisode, episode_file"> {{-- wire:target="episode_file" برای جلوگیری از کلیک در حین آپلود --}}
                            <span wire:loading wire:target="saveEpisode">ذخیره...</span>
                            <span wire:loading.remove
                                  wire:target="saveEpisode">{{ $editingEpisodeId ? 'ویرایش و ذخیره' : 'ایجاد قسمت' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- پایان MODAL افزودن/ویرایش قسمت -->

    {{-- مودال حذف (طراحی خوب، فقط هدف بارگذاری اصلاح شد) --}}
    <div x-show="showEpisodeDeleteModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showEpisodeDeleteModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl
                max-w-xs w-full sm:max-w-md
                flex flex-col transform transition-all duration-300">
            {{-- در اینجا، بارگذاری هنگام باز شدن مودال دیده می‌شود که مناسب است --}}
            <div wire:loading wire:target="openDeleteModal"
                 class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <div wire:loading.remove wire:target="openDeleteModal" class="w-full">
                {{-- ساختار جدید: عنوان و آیکون در یک ردیف، متن در ردیف بعدی --}}
                <div class="flex flex-col">
                    {{-- ردیف ۱: آیکون و عنوان --}}
                    <div class="flex items-center gap-x-1.5">
                        <!-- آیکون هشدار -->
                        <div class="p-2 bg-red-100 rounded-full flex-shrink-0">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>

                        <!-- عنوان (h3) -->
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف قسمت <span
                                class="text-indigo-600 dark:text-indigo-400">{{ $episodeNameToDelete }}</span></h3>
                    </div>

                    {{-- ردیف ۲: متن اصلی (با تورفتگی برای تراز) --}}
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می‌خواهید قسمت «<span
                                class="text-red-600 dark:text-red-400 font-medium">{{ $episodeNameToDelete }}</span>» را
                            برای همیشه حذف کنید؟ این عمل غیرقابل بازگشت است.
                        </p>
                    </div>
                </div>

                <!-- فوتر و دکمه‌ها (بدون absolute) -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showEpisodeDeleteModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="delete"
                            wire:loading.attr="disabled"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        <span wire:loading wire:target="delete">حذف...</span>
                        <span wire:loading.remove wire:target="delete">حذف قسمت</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
