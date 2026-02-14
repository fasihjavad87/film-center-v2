<div class="p-4 sm:p-6 lg:p-8" x-data="{ filterType: @entangle('filter_type') }">
    <div
        class="w-full bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 max-w-6xl">
        <div class="p-6 sm:p-10">
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white border-b pb-3 mb-8 border-indigo-300 dark:border-yellow-600">
                ایجاد سکشن جدید
            </h1>

            <form wire:submit.prevent="save" class="space-y-8">

                <div class="grid grid-cols-1  gap-8">

                    <!-- ستون ۱: کارت اطلاعات اصلی و نقش‌ها -->
                    <div class="card p-6 shadow-xl rounded-2xl bg-gray-50 dark:bg-gray-900/50! h-full">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- نام -->
                            <x-forms.input-field
                                name="title"
                                label="عنوان section"
                                required
                                wire:model="title"
                            />

                            <x-forms.select-field
                                required
                                name="type"
                                label="نوع section"
                                :options="\App\Enums\TypeSection::cases()"
                                wire:model.defer="type"
                            />
                            <x-forms.select-field
                                required
                                name="filter_type"
                                label="شرط section"
                                :options="\App\Enums\FilterTypeSection::cases()"
                                wire:model.live="filter_type"
                            />
                            {{-- فیلد مخصوص IMDB --}}
                            <div x-show="$wire.filter_type === 'high_imdb'">
                                <x-forms.input-field
                                    name="type_imdb"
                                    label="مقدار IMDB"
                                    wire:model="type_imdb"
                                />
                            </div>

                            {{-- فیلد مخصوص دسته‌بندی --}}
                            <div x-show="$wire.filter_type === 'category'" wire:ignore>
                                <livewire:components.forms.searchable-select
                                    required
                                    label="انتخاب دسته"
                                    :model="$allCategories"
                                    :multiple="false"
                                    t_name="name"
                                    name="type_category"
                                    wire:model="type_category"
                                    t_id="id"
                                    :key="'categories-select-' . $filter_type"
                                />
                                @error('type_category') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <x-forms.input-field
                                type="number"
                                name="limit"
                                label="تعداد کارت"
                                required
                                wire:model="limit"
                            />
                            <x-forms.input-field
                                type="number"
                                name="order"
                                label="جایگاه section"
                                required
                                wire:model="order"
                            />
                            <x-forms.switch-field
                                name="is_active"
                                label="فعال باشد؟"
                                wire:model.defer="is_active"
                            />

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
