<div class="p-4 sm:p-6 lg:p-8">
    <div class="w-full bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 max-w-4xl">
        <div class="p-6 sm:p-8">

            <!-- عنوان فرم با استایل ظریف -->
            <h1 class="text-xl font-bold text-gray-900 dark:text-white border-b pb-3 mb-6 border-indigo-200 dark:border-yellow-600/50">
                ایجاد کشور جدید
            </h1>

            <form class="grid grid-cols-1 gap-6 md:grid-cols-2" wire:submit.prevent="save">

                <!-- نام انگلیسی -->
                <x-forms.input-field
                    name="name_en"
                    label="نام انگلیسی"
                    placeholder="Iran"
                    required
                    wire:model="name_en"
                />

                <!-- نام فارسی -->
                <x-forms.input-field
                    name="name_fa"
                    label="نام فارسی"
                    placeholder="ایران"
                    required
                    wire:model="name_fa"
                />

                <!-- کد کشور -->
                <x-forms.input-field
                    name="code"
                    label="کد کشور (مانند IR، US)"
                    placeholder="IR"
                    required
                    wire:model="code"
                />

                <!-- فضای خالی برای تراز بندی دکمه در دسکتاپ -->
                <div class="hidden md:block"></div>

                <!-- دکمه ذخیره -->
                <div class="flex justify-start pt-4 md:col-span-2">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="flex items-center gap-2 px-2.5 py-1.5 text-base font-medium text-white bg-indigo-600 dark:bg-yellow-500 rounded-lg hover:bg-indigo-700 dark:hover:bg-yellow-600 transition duration-150 shadow-xl shadow-indigo-500/30 dark:shadow-yellow-500/30 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg wire:loading wire:target="save" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="save">ذخیره کشور</span>
                        <span wire:loading wire:target="save">در حال ذخیره...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
