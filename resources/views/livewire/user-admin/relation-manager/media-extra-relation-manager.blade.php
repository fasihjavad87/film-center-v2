<div
    x-data="{
showDeleteMediaExtraModal: false,
}"
    {{-- Global dispatch listeners برای مودال حذف (با جلوگیری از پرش) --}}
    x-on:show-delete-media-extra-modal.window="showDeleteMediaExtraModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-delete-media-extra-modal.window="showDeleteMediaExtraModal = false; document.body.style.overflow = 'auto';"
>
    <div class="card mt-7">
        <div class="card-body">

            <div class="flex flex-col-reverse md:flex-row md:justify-between items-start">
                <div class="search w-full md:w-[60%] mt-4 md:mt-0">
                    <label class="label-search">فایل های اضافه</label>
                </div>
                <div class="flex gap-x-1 w-full md:w-max justify-between">
                    @if(auth()->user()->isAdmin('create-trailer'))
                        <a href="#" wire:click.prevent="openAddMediaExtraModal"
                           class="bg-green-500 text-white w-max px-3.5 py-2 rounded-lg hover:bg-green-600 transition duration-150 shadow-md shadow-green-500/50">افزودن</a>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto mt-4">
                <div class="parent-table w-max md:w-full overflow-auto md:overflow-hidden"
                     wire:key="user-list-table">
                    <table class="box-table">
                        <thead class="table-head">
                        <tr>
                            <th>نوع</th>
                            <th>عنوان</th>
                            <th>زبان</th>
                            <th>فرمت</th>
                            <th>فعال؟</th>
                            <th>تاریخ ایجاد</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($mediaextra as $mex)
                            <tr class="table-item">
                                <td><span class="font-normal">{{ $mex->typeLabel() }}</span></td>
                                <td><span class="font-normal">{{ $mex->title }}</span></td>
                                <td><span class="font-normal">{{ $mex->language }}</span></td>
                                <td><span class="font-normal">{{ $mex->format }}</span></td>
                                <td><span class="font-normal {{ $mex->isActiveClasses() }}">
                                        {{ $mex->isActiveLabel() }}
                                    </span></td>
                                <td>
                                <span
                                    class="font-normal">{{ \Hekmatinasser\Verta\Verta::instance($mex->created_at)->format('Y/m/d') }}</span>
                                </td>
                                <td class="flex justify-center items-end gap-x-2.5">
                                    @if(auth()->user()->isAdmin('edit-trailer'))
                                        <a wire:click.prevent="editMediaExtra({{ $mex->id }})"
                                           class="text-blue-400 hover:text-blue-500 transition duration-150 cursor-pointer">
                                            <svg class="w-5 h-5 fill-transparent">
                                                <use xlink:href="#icon-pen-new-square"></use>
                                            </svg>
                                        </a>
                                    @endif
                                    @if(auth()->user()->isAdmin('delete-trailer'))
                                        <a href="#"
                                           wire:click.prevent="openDeleteMediaExtraModal({{ $mex->id }} , '{{ $mex->title }}')"
                                           x-on:click="$dispatch('show-delete-media-extra-modal')"
                                           class="text-red-400 hover:text-red-500 transition duration-150 cursor-pointer">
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


            {{--            <div class="flex justify-center mt-10">--}}
            {{--                <div class="flex space-x-2 rtl:space-x-reverse">--}}
            {{--                    {{ $trailers->links('vendor.pagination.custom-pagination-panel-tailwind') }}--}}
            {{--                </div>--}}
            {{--            </div>--}}

        </div>
    </div>

    <!-- MODAL افزودن/ویرایش تیزر (آپدیت شده) -->
    <div x-data="{ openMediaExtraModal: false }"
         x-on:open-media-extra-modal.window="openMediaExtraModal = true; document.body.style.overflow = 'hidden';"
         x-on:close-media-extra-modal.window="openMediaExtraModal = false; document.body.style.overflow = 'auto';"
         x-cloak>

        <div x-show="openMediaExtraModal" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 flex items-start justify-center bg-black/50 z-50 p-4 overflow-y-auto">
            <div x-show="openMediaExtraModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 {{-- حذف ابعاد ثابت و موقعیت‌دهی نسبی ثابت برای واکنش‌گرایی --}}
                 class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-2xl mt-10 sm:mt-20 transform transition-all duration-300">

                {{-- دکمه بستن --}}
                <button @click="$dispatch('close-media-extra-modal')" class="absolute top-4 left-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 border-b pb-3 border-gray-200 dark:border-gray-700">
                    {{ $editingMediaExtraId ? 'ویرایش فایل' : 'افزودن فایل جدید' }}
                </h2>

                <form wire:submit.prevent="saveMediaExtra">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <x-forms.select-field
                            required
                            name="mediaextra_type"
                            label="نوع فایل"
                            :options="\App\Enums\TypeMediaExtras::cases()"
                            wire:model.defer="mediaextra_type"
                        />
                        @error('mediaextra_type')
                        <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror

                        <x-forms.select-field
                            required
                            name="mediaextra_format"
                            label="فرمت فایل"
                            :options="\App\Enums\FormatMediaExtras::cases()"
                            wire:model.defer="mediaextra_format"
                        />
                        @error('mediaextra_format')
                        <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror

                        <x-forms.input-field name="mediaextra_language" label="زبان فایل" required wire:model="mediaextra_language"/>
                        @error('mediaextra_language')
                        <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror

                        {{-- فیلد عنوان --}}
                        <x-forms.input-field name="mediaextra_title" label="عنوان فایل" required wire:model="mediaextra_title"/>
                        @error('mediaextra_title')
                        <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror

                        <x-forms.switch-field
                            name="mediaextra_is_active"
                            label="فایل فعال باشد؟ (در سایت نمایش داده شود)"
                            wire:model.defer="mediaextra_is_active"
                        />
                        @error('mediaextra_is_active')
                        <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror

                        <!-- سوئیچ جدید فقط در حالت ویرایش و وقتی لینک انتخاب شده -->
                        @if($editingMediaExtraId && $source_type_mediaextra === 'media-extra-url')
                            <x-forms.switch-field
                                name="use_direct_link"
                                label="حذف فایل آپلود شده و استفاده از لینک مستقیم"
                                wire:model.defer="use_direct_link"
                            />
                        @endif

                        {{-- نوع منبع --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نوع منبع</label>
                            <div class="flex gap-x-4 p-3 bg-gray-100 dark:bg-gray-700 rounded-lg">
                                <x-forms.radio
                                    label="لینک (URL)"
                                    name="source_type_mediaextra"
                                    wire:model.live="source_type_mediaextra"
                                    value="media-extra-url"
                                />
                                <x-forms.radio
                                    label="آپلود فایل"
                                    name="source_type_mediaextra"
                                    wire:model.live="source_type_mediaextra"
                                    value="media-extra-file"
                                />

                            </div>
                        </div>

                        {{-- ورودی بر اساس نوع منبع --}}
                        @if($source_type_mediaextra === 'media-extra-url')
                            <div class="md:col-span-2">
                                <x-forms.input-field
                                    name="mediaextra_url"
                                    label="لینک فایل (URL)"
                                    required
                                    wire:model="mediaextra_url"
                                />
                                @error('media-extra-url')
                                <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        @elseif($source_type_mediaextra === 'media-extra-file')
                            <div class="md:col-span-2">
                                <div x-data="{ isUploading: false, progress: 0, filename: @js($mediaextra_file ? basename($mediaextra_file) : '') }"
                                     x-on:livewire-upload-start="isUploading = true; progress = 0"
                                     x-on:livewire-upload-finish="isUploading = false; progress = 100"
                                     x-on:livewire-upload-error="isUploading = false"
                                     x-on:livewire-upload-progress="progress = $event.detail.progress"
                                     class="mb-4">


                                    <label for="mediaextra_file_upload"
                                           class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        فایل
                                        <span class="text-red-500">*</span>
                                    </label>

                                    {{-- بلاک آپلود فایل شیک‌تر --}}
                                    <div
                                        class="flex flex-col border-2 border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 rounded-lg p-4 gap-3 cursor-pointer hover:border-blue-500 dark:hover:border-yellow-400 transition duration-150"
                                        @click="$refs.fileInput.click()">
                                        <input
                                            type="file"
                                            id="mediaextra_file_upload"
                                            wire:model="mediaextra_file"
                                            x-ref="fileInput"
                                            @change="filename = $refs.fileInput.files.length ? $refs.fileInput.files[0].name : ''"
                                            class="hidden"
                                            @if($mediaextra_type === 'subtitle')
                                                accept=".srt,.vtt,.ass,.ssa,.txt"
                                            @elseif($mediaextra_type === 'dub')
                                                accept=".mp3,.m4a,.wav,.flac,.aac,.mp4,.mkv"
                                            @endif
                                        >

                                        <div class="flex flex-col md:flex-row items-center justify-between">
                                            <div class="flex items-center gap-x-3.5">

                                                {{-- آیکون ویدیو --}}
                                                <div class="flex justify-center items-center h-10 w-10 rounded-full bg-blue-100 dark:bg-yellow-800/50 text-blue-600 dark:text-yellow-400">
                                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 10l-4 4V6l4 4zm4 8V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2zm-2 0H5V6h12v12z"></path></svg>
                                                </div>

                                                <div>
                                                    <span x-show="!filename || isUploading" class="text-sm text-gray-500 dark:text-gray-400 select-none">انتخاب فایل با کشیدن یا رها کردن</span>
                                                    <span x-text="filename" class="text-base font-medium text-gray-800 dark:text-gray-100 select-none" x-show="filename && !isUploading"></span>

                                                    {{-- دکمه حذف فایل --}}
                                                    <button type="button" x-show="filename && !isUploading"
                                                            class="text-red-500 hover:text-red-700 text-xs mt-1 block"
                                                            @click.stop="$refs.fileInput.value = ''; filename=''; $wire.set('mediaextra_file', null)">
                                                        <i class="fa-light fa-xmark"></i> حذف فایل
                                                    </button>
                                                </div>
                                            </div>

                                            {{-- دکمه آپلود/انتخاب --}}
                                            <div class="px-3 py-1.5 text-sm bg-blue-500 hover:bg-blue-600 dark:bg-yellow-500 dark:hover:bg-yellow-600 text-white rounded-md transition duration-150 shadow-md cursor-pointer">
                                                <span x-text="filename ? 'تغییر فایل' : 'انتخاب'"></span>
                                            </div>
                                        </div>

                                        {{-- نوار پیشرفت --}}
                                        <div x-show="isUploading || progress > 0" class="w-full mt-2" x-cloak>
                                            <div class="flex items-center gap-x-2">
                                                <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                                                    <div
                                                        class="bg-blue-500 dark:bg-yellow-400 h-2 rounded-full transition-all duration-300"
                                                        :style="`width: ${progress}%`"></div>
                                                </div>
                                                <span class="text-xs text-gray-600 dark:text-gray-300 select-none"
                                                      x-text="`${progress}%`"></span>
                                            </div>
                                        </div>

                                    </div>

                                    @error('mediaextra_file')
                                    <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- دکمه‌های فوتر --}}
                    <div class="mt-8 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                        <button type="button" @click="$dispatch('close-media-extra-modal')"
                                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150">
                            انصراف
                        </button>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 dark:bg-yellow-500 rounded-lg hover:bg-blue-700 dark:hover:bg-yellow-600 transition duration-150 shadow-lg shadow-blue-500/30 dark:shadow-yellow-500/30">
                            {{ $editingMediaExtraId ? 'ویرایش و ذخیره' : 'ایجاد فایل' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- پایان MODAL افزودن/ویرایش تیزر -->


    {{-- مودال حذف (با کنترل اسکرول) --}}
    <div x-show="showDeleteMediaExtraModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showDeleteMediaExtraModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl
                max-w-xs w-full sm:max-w-md
                flex flex-col transform transition-all duration-300">

            <div wire:loading wire:target="openDeleteMediaExtraModal"
                 class="flex justify-center items-center flex-col gap-y-1 h-full mx-auto">
                <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <div wire:loading.remove wire:target="openDeleteMediaExtraModal" class="w-full">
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
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف فایل <span
                                class="text-indigo-600 dark:text-indigo-400">{{ $mediaExtraNameToDelete }}</span></h3>
                    </div>

                    {{-- ردیف ۲: متن اصلی (با تورفتگی برای تراز) --}}
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می‌خواهید فایل «<span
                                class="text-red-600 dark:text-red-400 font-medium">{{ $mediaExtraNameToDelete }}</span>» را
                            برای همیشه حذف کنید؟ این عمل غیرقابل بازگشت است.
                        </p>
                    </div>
                </div>

                <!-- فوتر و دکمه‌ها (بدون absolute) -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showDeleteMediaExtraModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="deleteMediaExtra"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        حذف فایل
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
