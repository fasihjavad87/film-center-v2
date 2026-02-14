<div class="p-4 sm:p-6 lg:p-8">
    <div
        class="w-full bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 max-w-6xl">
        <div class="p-6 sm:p-10">
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white border-b pb-3 mb-8 border-indigo-300 dark:border-yellow-600">
                ویرایش اطلاعات کاربر
            </h1>

            <form wire:submit.prevent="save" class="space-y-8"
                  x-data="{ removePassword: @entangle('remove_password') }">

                <!-- ردیف ۲: آپلود آواتار (تک ستون و تمام عرض) -->
                <div class="w-full mt-4">
                    <div class="card p-6 shadow-xl rounded-2xl bg-gray-50 dark:bg-gray-900/50!">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                            تصویر پروفایل
                        </h2>
                        <div class="flex items-center flex-col md:flex-row space-y-4 gap-x-6">

                            {{-- دایره آواتار (فعلی یا پیش‌نمایش) --}}
                            <div
                                class="relative w-24 h-24 rounded-full border-4 border-indigo-200 dark:border-indigo-700 bg-gray-100 dark:bg-gray-700 overflow-hidden shadow-lg">

                                {{-- ۱. پیش‌نمایش عکس جدید (از Livewire - اولویت بالاتر) --}}
                                @if ($avatar)
                                    {{-- نمایش پیش‌نمایش فایل موقت Livewire --}}
                                    <img src="{{ $avatar->temporaryUrl() }}" alt="Preview"
                                         class="w-full h-full object-cover">

                                    {{-- ۲. عکس فعلی کاربر (از دیتابیس با مسیردهی Filament) --}}
                                @elseif ($currentAvatar)
                                    {{-- از asset برای مسیردهی عمومی و مسیر فایل استفاده می‌کنیم. فرض می‌کنیم 'filament/' دیسک شماست --}}
                                    {{-- اگر فایل‌ها در پوشه public/storage/ ذخیره می‌شوند، این مسیر باید به asset('storage/' . ...) تغییر کند --}}
                                    {{-- اگر از دیسک Filament استفاده می‌کنید، مسیر معمولاً به شکل زیر است: --}}
                                    <img src="{{ asset('uploads/' . $currentAvatar) }}" alt="Current Avatar"
                                         class="w-full h-full object-cover">

                                    {{-- ۳. آیکون پیش‌فرض --}}
                                @else
                                    {{-- آیکون جایگزین در صورت نبود عکس --}}
                                    <svg class="w-full h-full text-gray-400 dark:text-gray-500 p-4 fill-transparent">
                                        <use xlink:href="#icon-image"></use>
                                    </svg>
                                @endif

                                {{-- نمایش وضعیت آپلود موقت --}}
                                <div wire:loading wire:target="avatar"
                                     class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 text-white font-semibold text-sm rounded-full">
                                    در حال آپلود...
                                </div>
                            </div>

                            <div class="flex items-center md:items-start flex-col gap-y-3">
                                {{-- دکمه انتخاب فایل --}}
                                <label for="avatar_upload"
                                       class="cursor-pointer w-max bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200">
                                    <span>تغییر عکس آواتار</span>
                                    <input
                                        id="avatar_upload"
                                        type="file"
                                        wire:model="avatar"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="hidden"
                                    >
                                </label>

                                {{-- اعتبارسنجی و توضیحات --}}
                                @error('avatar')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 font-medium text-center">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 dark:text-gray-400 text-center">فرمت‌های مجاز: JPG, PNG,
                                    WebP. حداکثر
                                    حجم: ۲ مگابایت.</p>
                            </div>
                        </div>
                        {{--                        <div x-data="{ isUploading: false, progress: 0, filename: '' }"--}}
                        {{--                             x-on:livewire-upload-start="isUploading = true; progress = 0"--}}
                        {{--                             x-on:livewire-upload-finish="isUploading = false; progress = 100"--}}
                        {{--                             x-on:livewire-upload-error="isUploading = false"--}}
                        {{--                             x-on:livewire-upload-progress="progress = $event.detail.progress"--}}
                        {{--                             class="flex flex-col">--}}

                        {{--                            <label for="avatar" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">--}}
                        {{--                                انتخاب تصویر آواتار--}}
                        {{--                            </label>--}}

                        {{--                            <div class="flex flex-col items-center justify-center p-6 min-h-[200px] border-4 border-dashed border-indigo-200 dark:border-yellow-700 rounded-xl cursor-pointer hover:border-indigo-500 dark:hover:border-yellow-400 transition"--}}
                        {{--                                 @click="$refs.fileInput.click()">--}}

                        {{--                                <input--}}
                        {{--                                    type="file"--}}
                        {{--                                    id="avatar"--}}
                        {{--                                    wire:model="avatar"--}}
                        {{--                                    x-ref="fileInput"--}}
                        {{--                                    @change="filename = $refs.fileInput.files.length ? $refs.fileInput.files[0].name : ''"--}}
                        {{--                                    class="hidden"--}}
                        {{--                                >--}}

                        {{--                                <div x-show="!$wire.avatar" class="flex flex-col items-center">--}}
                        {{--                                    <svg class="w-12 h-12 text-indigo-500 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>--}}
                        {{--                                    <p class="mt-3 text-base font-medium text-gray-600 dark:text-gray-300">کلیک کنید یا تصویر را رها کنید</p>--}}
                        {{--                                </div>--}}

                        {{--                                <div x-show="$wire.avatar" class="flex flex-col items-center">--}}
                        {{--                                    @if(is_string($avatar))--}}
                        {{--                                        <img src="{{ asset('storage/' . $avatar) }}" alt="Current Avatar" class="h-24 w-24 rounded-full object-cover shadow-2xl ring-4 ring-indigo-400/50 dark:ring-yellow-500/50 mb-3">--}}
                        {{--                                    @elseif($avatar instanceof \Illuminate\Http\UploadedFile)--}}
                        {{--                                        <img src="{{ $avatar->temporaryUrl() }}" alt="Preview" class="h-24 w-24 rounded-full object-cover shadow-2xl ring-4 ring-indigo-400/50 dark:ring-yellow-500/50 mb-3">--}}
                        {{--                                    @endif--}}
                        {{--                                    <p class="mt-2 text-sm font-medium text-gray-800 dark:text-white" x-text="filename || 'تصویر انتخاب شد'"></p>--}}
                        {{--                                    <button type="button"--}}
                        {{--                                            class="mt-1 text-xs text-red-500 hover:text-red-700"--}}
                        {{--                                            @click.stop="$refs.fileInput.value = ''; filename=''; $wire.set('avatar', null)">--}}
                        {{--                                        حذف/تغییر تصویر--}}
                        {{--                                    </button>--}}
                        {{--                                </div>--}}

                        {{--                                <div x-show="isUploading" class="w-full mt-3">--}}
                        {{--                                    <div class="w-full bg-gray-200 rounded-full h-1.5 dark:bg-gray-700">--}}
                        {{--                                        <div class="bg-indigo-600 dark:bg-yellow-500 h-1.5 rounded-full transition-all duration-300" :style="`width: ${progress}%`"></div>--}}
                        {{--                                    </div>--}}
                        {{--                                    <span class="text-xs text-indigo-600 dark:text-yellow-500 select-none mt-1 block" x-text="`${progress}%`"></span>--}}
                        {{--                                </div>--}}
                        {{--                            </div>--}}
                        {{--                            @error('avatar')--}}
                        {{--                            <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>--}}
                        {{--                            @enderror--}}
                        {{--                        </div>--}}
                    </div>
                </div>
                <!-- ردیف ۱: اطلاعات اصلی و رمز عبور (دو ستون در دسکتاپ) -->
                <div class="grid grid-cols-1  gap-8">

                    <!-- ستون ۱: کارت اطلاعات اصلی و نقش‌ها -->
                    <div class="card p-6 shadow-xl rounded-2xl bg-gray-50 dark:bg-gray-900/50! h-full">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                            مشخصات فردی و وضعیت
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- نام -->
                            <x-forms.input-field
                                name="name"
                                label="نام و نام خانوادگی"
                                placeholder="علی کریمی"
                                required
                                wire:model="name"
                            />
                            @error('name')
                            <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>
                            @enderror

                            <!-- ایمیل -->
                            <x-forms.input-field
                                name="email"
                                label="ایمیل (نام کاربری)"
                                type="email"
                                wire:model="email"
                                placeholder="info@example.com"
                                required
                            />
                            @error('email')
                            <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>
                            @enderror


                            <!-- وضعیت -->
                            <x-forms.select-field
                                required
                                name="status"
                                label="وضعیت فعالیت"
                                :options="\App\Enums\UserStatus::cases()"
                                wire:model.defer="status"
                            />
                            @error('status')
                            <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>
                            @enderror

                            <!-- ادمین بودن -->
                            <x-forms.switch-field
                                name="is_admin"
                                label="نقش ادمین فعال باشد؟"
                                wire:model.defer="is_admin"
                            />
                            @error('is_admin')
                            <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="card p-6 shadow-xl rounded-2xl bg-gray-50 dark:bg-gray-900/50! h-full">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                            مجوز ها و نقش ها
                        </h2>
                        <div class="grid grid-cols-1">
                            <livewire:components.forms.searchable-select
                                label="نقش ها"
                                :model="$allRoles"
                                t_name="name"
                                name="selectedRoles"
                                wire:model="selectedRoles"
                                t_id="name"
                            />
                            @error('selectedRoles')
                            <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- ستون ۲: کارت مدیریت رمز عبور -->
                    <div class="card p-6 shadow-xl rounded-2xl bg-gray-50 dark:bg-gray-900/50! h-full">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 pb-2 border-b border-gray-200 dark:border-gray-600">
                            مدیریت رمز عبور
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- فیلد رمز عبور جدید -->
                            <x-forms.password-field
                                name="password"
                                label="رمز عبور جدید (فقط در صورت نیاز به تغییر)"
                                wire:model.defer="password"
                            />
                            @error('password')
                            <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>
                            @enderror

                            <!-- گزینه حذف رمز عبور -->
                            <div>
                                <x-forms.switch-field
                                    name="remove_password"
                                    label="حذف رمز عبور فعلی"
                                    wire:model.defer="remove_password"
                                    x-on:click="$wire.set('password', null)"
                                />
                                @error('remove_password')
                                <span class="text-sm text-red-500 mt-2 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- دکمه ذخیره -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-900 flex justify-start">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save, avatar"
                            class="flex items-center gap-2 px-3 py-2 text-base font-medium text-white bg-indigo-600 dark:bg-yellow-500 rounded-lg hover:bg-indigo-700 dark:hover:bg-yellow-600 transition duration-150 shadow-xl shadow-indigo-500/30 dark:shadow-yellow-500/30 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg wire:loading wire:target="save, avatar" class="animate-spin h-5 w-5 text-white"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="save, avatar">ذخیره تغییرات</span>
                        <span wire:loading wire:target="save, avatar">در حال به‌روزرسانی...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
