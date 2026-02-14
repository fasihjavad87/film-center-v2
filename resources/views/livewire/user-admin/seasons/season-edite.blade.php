<div>
    <form wire:submit.prevent="save" class="space-y-6">

        {{-- اطلاعات فیلم --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <livewire:components.forms.searchable-select
                    required
                    :multiple="false"
                    label="سریال ها"
                    :model="$series"
                    t_name="title"
                    t_id="id"
                    name="series_id"
                    wire:model="series_id"
                />
                @error('series_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
            <div>
                <x-forms.input-field
                    name="title"
                    label="عنوان فصل"
                    required
                    wire:model="title"
                />
            </div>
            <div>
                <x-forms.input-field
                    type="number"
                    name="season_number"
                    label="شماره فصل"
                    required
                    wire:model="season_number"
                />
            </div>
            <div>
                <x-forms.select-field
                    required
                    name="status"
                    label="وضعیت"
                    :options="\App\Enums\SeriesStatus::cases()"
                    wire:model.defer="status"
                />
            </div>
            <div>
                <x-forms.textarea
                    name="description"
                    label="توضیحات"
                    required
                    wire:model="description"
                />
            </div>

        </div>

{{--        <a href="#" wire:click.prevent="save"--}}
        {{--           class="w-max h-max px-18px py-2.5 bg-blue-c hover:bg-blue-c/80 text-white dark:bg-yellow-c dark:hover:bg-yellow-c/80 dark:text-black rounded-md outline-none cursor-pointer">ذخیره</a>--}}
                <button type="submit"
                        class="w-max h-max px-18px py-2.5 bg-blue-c hover:bg-blue-c/80 text-white dark:bg-yellow-c dark:hover:bg-yellow-c/80 dark:text-black rounded-md outline-none cursor-pointer">
                    ویرایش
                </button>
    </form>
    @if(auth()->user()->isAdmin('show-episode'))
        <livewire:user-admin.relation-manager.episode-manager :episodeable-id="$season->id"/>
    @endif
</div>

{{--<div class="p-4 sm:p-6 lg:p-8">--}}
{{--    <div class="w-full bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 max-w-5xl mx-auto">--}}
{{--        <div class="p-6 sm:p-8">--}}

{{--            <!-- عنوان فرم -->--}}
{{--            <h1 class="text-xl font-bold text-gray-900 dark:text-white border-b pb-3 mb-6 border-indigo-200 dark:border-yellow-600/50">--}}
{{--                ایجاد فصل جدید--}}
{{--            </h1>--}}

{{--            <form wire:submit.prevent="save" class="space-y-6">--}}

{{--                <!-- اطلاعات اصلی فصل -->--}}
{{--                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">--}}

{{--                    <!-- انتخاب سریال مادر -->--}}
{{--                    <div>--}}
{{--                        <livewire:components.forms.searchable-select--}}
{{--                            required--}}
{{--                            :multiple="false"--}}
{{--                            label="سریال ها"--}}
{{--                            :model="$series"--}}
{{--                            t_name="title"--}}
{{--                            t_id="id"--}}
{{--                            name="series_id"--}}
{{--                            wire:model="series_id"--}}
{{--                        />--}}
{{--                        @error('series_id') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror--}}
{{--                    </div>--}}

{{--                    <!-- عنوان فصل -->--}}
{{--                    <x-forms.input-field--}}
{{--                        name="title"--}}
{{--                        label="عنوان فصل (اختیاری)"--}}
{{--                        placeholder="فصل پایانی، فصل اول"--}}
{{--                        wire:model="title"--}}
{{--                    />--}}

{{--                    <!-- شماره فصل -->--}}
{{--                    <x-forms.input-field--}}
{{--                        type="number"--}}
{{--                        name="season_number"--}}
{{--                        label="شماره فصل"--}}
{{--                        required--}}
{{--                        wire:model="season_number"--}}
{{--                    />--}}

{{--                    <!-- وضعیت -->--}}
{{--                    <x-forms.select-field--}}
{{--                        required--}}
{{--                        name="status"--}}
{{--                        label="وضعیت"--}}
{{--                        :options="\App\Enums\SeriesStatus::cases()"--}}
{{--                        wire:model.defer="status"--}}
{{--                    />--}}

{{--                    <!-- توضیحات (بیشتر از یک ستون) -->--}}
{{--                    <div class="md:col-span-2">--}}
{{--                        <x-forms.textarea--}}
{{--                            name="description"--}}
{{--                            label="توضیحات فصل"--}}
{{--                            required--}}
{{--                            rows="4"--}}
{{--                            wire:model="description"--}}
{{--                        />--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- دکمه ذخیره -->--}}
{{--                <div class="pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-start">--}}
{{--                    <button type="submit"--}}
{{--                            wire:loading.attr="disabled"--}}
{{--                            wire:target="save"--}}
{{--                            class="flex items-center gap-2 px-3 py-2 text-base font-medium text-white bg-indigo-600 dark:bg-yellow-500 rounded-lg hover:bg-indigo-700 dark:hover:bg-yellow-600 transition duration-150 shadow-xl shadow-indigo-500/30 dark:shadow-yellow-500/30 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">--}}
{{--                        <svg wire:loading wire:target="save" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">--}}
{{--                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>--}}
{{--                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>--}}
{{--                        </svg>--}}
{{--                        <span wire:loading.remove wire:target="save">ذخیره فصل</span>--}}
{{--                        <span wire:loading wire:target="save">در حال ذخیره...</span>--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </form>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--</div>--}}

