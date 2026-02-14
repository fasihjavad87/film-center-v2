<div class="p-4 sm:p-6 lg:p-8">
    <div class="w-full bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 max-w-6xl">
        <div class="p-6 sm:p-8">
            <h1 class="text-xl font-extrabold text-gray-900 dark:text-white border-b pb-3 mb-8 border-indigo-200 dark:border-yellow-600">
                ایجاد دسته‌بندی جدید
            </h1>

            <form wire:submit.prevent="save" class="space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    {{-- فیلد نام فارسی --}}
                    <div>
                        <x-forms.input-field
                            name="name"
                            label="نام فارسی"
                            placeholder="کمدی"
                            required
                            wire:model="name"
                        />
                    </div>

                    {{-- فیلد نام انگلیسی (برای Slug) --}}
                    <div>
                        <x-forms.input-field
                            name="e_name"
                            label="نام انگلیسی"
                            placeholder="Comedy"
                            required
                            wire:model.live.debounce.300ms="e_name"
                        />
                    </div>

                    {{-- فیلد Slug --}}
                    <div>
                        <x-forms.input-field
                            name="slug"
                            label="نشانی (Slug)"
                            required
                            readonly
                            wire:model="slug"
                        />
                    </div>

                </div>

                {{-- دکمه ذخیره --}}
                <div class="pt-4 flex justify-start">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="flex items-center gap-2 px-2.5 py-1.5 text-base font-medium text-white bg-indigo-600 dark:bg-yellow-500 rounded-lg hover:bg-indigo-700 dark:hover:bg-yellow-600 transition duration-150 shadow-xl shadow-indigo-500/30 dark:shadow-yellow-500/30 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg wire:loading wire:target="save" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="save">ذخیره دسته‌بندی</span>
                        <span wire:loading wire:target="save">در حال ذخیره...</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
