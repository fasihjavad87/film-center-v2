<div
    x-data="{
showDeleteModal: false,
}"
    {{-- Global dispatch listeners برای مودال حذف (با جلوگیری از پرش) --}}
    x-on:show-delete-modal.window="showDeleteModal = true; document.body.style.overflow = 'hidden';"
    x-on:close-delete-modal.window="showDeleteModal = false; document.body.style.overflow = 'auto';"
>
    <div class="card mt-7">
        <div class="card-body">

            <div class="flex flex-col-reverse md:flex-row md:justify-between items-start">
                <div class="search w-full md:w-[60%] mt-4 md:mt-0">
                    <label class="label-search">لینک ها</label>
                </div>
                <div class="flex gap-x-1 w-full md:w-max justify-between">
                    {{--                    @if(auth()->user()->isAdmin('create-trailer'))--}}
                    <a href="#" wire:click.prevent="openAddModal"
                       class="bg-green-500 text-white w-max px-3.5 py-2 rounded-lg hover:bg-green-600 transition duration-150 shadow-md shadow-green-500/50">افزودن</a>
                    {{--                    @endif--}}
                </div>
            </div>

            <div class="overflow-x-auto mt-4">
                <div class="parent-table w-max md:w-full overflow-auto md:overflow-hidden"
                     wire:key="user-list-table">
                    <table class="box-table">
                        <thead class="table-head">
                        <tr>
                            <th>کیفیت</th>
                            <th>حجم</th>
                            <th>دوبله ؟</th>
                            <th>زیرنویس ؟</th>
                            <th>تاریخ ایجاد</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($qualities as $qua)
                            <tr class="table-item">
                                <td><span class="font-normal">{{ $qua->quality }}p</span></td>
                                <td><span class="font-normal">{{ $qua->file_size }} مگابایت</span></td>
                                <td>
                                <span class="{{ $qua->isDubClasses() }}">
                                    {{ $qua->isDubLabel() }}
                                </span>
                                </td>
                                <td>
                                <span class="{{ $qua->isSubClasses() }}">
                                    {{ $qua->is_sub ? 'دارد' : 'ندارد' }}
                                </span>
                                </td>
                                <td>
                                <span
                                    class="font-normal">{{ \Hekmatinasser\Verta\Verta::instance($qua->created_at)->format('Y/m/d') }}</span>
                                </td>
                                <td class="flex justify-center items-end gap-x-2.5">
                                    {{--                                    @if(auth()->user()->isAdmin('edit-trailer'))--}}
                                    <a wire:click.prevent="editQuality({{ $qua->id }})"
                                       class="text-blue-400 hover:text-blue-500 transition duration-150 cursor-pointer">
                                        <svg class="w-5 h-5 fill-transparent">
                                            <use xlink:href="#icon-pen-new-square"></use>
                                        </svg>
                                    </a>
                                    {{--                                    @endif--}}
                                    {{--                                    @if(auth()->user()->isAdmin('delete-trailer'))--}}
                                    <a href="#"
                                       wire:click.prevent="openDeleteModal({{ $qua->id }} , '{{ $qua->quality }}')"
                                       x-on:click="$dispatch('show-delete-modal')"
                                       class="text-red-400 hover:text-red-500 transition duration-150 cursor-pointer">
                                        <svg class="w-5 h-5 fill-transparent">
                                            <use xlink:href="#icon-trash-bin-minimalistic"></use>
                                        </svg>
                                    </a>
                                    {{--                                    @endif--}}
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
    <div x-data="{ openQualityModal: false }"
         x-on:open-quality-modal.window="openQualityModal = true; document.body.style.overflow = 'hidden';"
         x-on:close-quality-modal.window="openQualityModal = false; document.body.style.overflow = 'auto';"
         x-cloak>

        <div x-show="openQualityModal" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 flex items-start justify-center bg-black/50 z-50 p-4 overflow-y-auto">
            <div x-show="openTrailerModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 {{-- حذف ابعاد ثابت و موقعیت‌دهی نسبی ثابت برای واکنش‌گرایی --}}
                 class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-2xl mt-10 sm:mt-20 transform transition-all duration-300">

                {{-- دکمه بستن --}}
                <button @click="$dispatch('close-quality-modal')"
                        class="absolute top-4 left-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 border-b pb-3 border-gray-200 dark:border-gray-700">
                    {{ $editingQualityId ? 'ویرایش لینک' : 'افزودن لینک جدید' }}
                </h2>

                <form wire:submit.prevent="saveQuality">
                    <div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <x-forms.select-field
                                required
                                name="quality"
                                label="کیفیت"
                                :options="\App\Enums\VideoQualities::cases()"
                                wire:model.defer="quality"
                            />

                            <x-forms.input-field type="number" name="quality_file_size" label="حجم (مگابایت)" required
                                                 wire:model="quality_file_size"/>

                            <x-forms.switch-field
                                required
                                name="quality_is_dub"
                                label="دوبله دارد؟"
                                wire:model.defer="quality_is_dub"
                            />
                            <x-forms.switch-field
                                required
                                name="quality_is_sub"
                                label="زیرنویس دارد؟"
                                wire:model.defer="quality_is_sub"
                            />
                        </div>
                        {{-- نوع منبع --}}
                        <div class="pt-2">
                            <x-forms.input-field
                                name="quality_file_url"
                                label="لینک تیزر (URL)"
                                required
                                wire:model="quality_file_url"
                            />
                        </div>
                    </div>

                    {{-- دکمه‌های فوتر --}}
                    <div class="mt-8 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                        <button type="button" @click="$dispatch('close-quality-modal')"
                                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                            انصراف
                        </button>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 dark:bg-yellow-500 rounded-lg hover:bg-blue-700 dark:hover:bg-yellow-600 transition duration-150 shadow-lg shadow-blue-500/30 dark:shadow-yellow-500/30 cursor-pointer">
                            {{ $editingQualityId ? 'ویرایش و ذخیره' : 'ایجاد لینک' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- پایان MODAL افزودن/ویرایش تیزر -->


    {{-- مودال حذف (با کنترل اسکرول) --}}
    <div x-show="showDeleteModal" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        <div x-show="showDeleteModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl
                max-w-xs w-full sm:max-w-md
                flex flex-col transform transition-all duration-300">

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
                        <h3 class="text-lg leading-6 font-bold text-red-600 dark:text-red-400">تأیید حذف لینک <span
                                class="text-indigo-600 dark:text-indigo-400">{{ $qualityNameToDelete }}</span></h3>
                    </div>

                    {{-- ردیف ۲: متن اصلی (با تورفتگی برای تراز) --}}
                    <div class="mt-3 mr-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            آیا مطمئن هستید که می‌خواهید لینک کیفیت «<span
                                class="text-red-600 dark:text-red-400 font-medium">{{ $qualityNameToDelete }}</span>» را
                            برای همیشه حذف کنید؟ این عمل غیرقابل بازگشت است.
                        </p>
                    </div>
                </div>

                <!-- فوتر و دکمه‌ها (بدون absolute) -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <button x-on:click="showDeleteModal = false; document.body.style.overflow = 'auto';"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                        لغو
                    </button>
                    <button wire:click="delete"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer">
                        حذف لینک
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
