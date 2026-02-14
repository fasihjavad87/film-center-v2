@php use App\Models\Movies;use App\Models\Series; @endphp
<div class="relative min-h-screen text-white bg-gray-900 overflow-hidden" dir="rtl" x-data="{showFavModal:false}">

    {{-- 1. پس‌زمینه فراگیر (Immersive Background) --}}
    <div class="absolute inset-0">
        <img src="{{ $item->primaryMedia->first()->url }}" alt="{{ $item->title }} - پس‌زمینه"
             class="w-full h-full object-cover opacity-20 filter blur-3xl scale-110 transition duration-500">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/50 to-transparent"></div>
    </div>

    {{-- 2. کانتینر اصلی صفحه با ساختار Grid --}}
    {{-- در موبایل (md:hidden) سایدبار مخفی است. در دسکتاپ (lg) از grid-cols-4 برای تقسیم 75/25 استفاده می‌شود --}}
    <div class="relative z-10 mx-auto p-3.5 gap-4 flex">

        {{-- === ستون محتوای اصلی (راست: 75% در دسکتاپ) === --}}
        <div class="w-full md:w-3/4 bg-black rounded-xl p-3">

            {{-- بخش اطلاعات اصلی فیلم (پوستر، عنوان، دکمه‌ها) --}}
            <div class="flex flex-col md:flex-row gap-12 items-center md:items-start mb-12">

                {{-- پوستر و امتیاز --}}
                <div class="flex justify-center w-full md:w-1/3 lg:w-1/4 flex-shrink-0">
                    <img src="{{ $item->primaryMedia->first()->url }}" alt="{{ $item->title }} Poster"
                         class="w-[180px] md:w-full rounded-[10px] lg:rounded-2xl shadow-2xl shadow-black/80 transform transition duration-500">
                    {{-- امتیازات ... --}}
                </div>

                {{-- اطلاعات متنی و اکشن‌ها --}}
                <div class="flex-1 md:mt-8 w-full">
                    <div class="flex justify-between border-b border-gray-700 pb-2.5 mb-5">
                        <h1 class="text-xl lg:text-xl font-extrabold leading-tight tracking-tight">{{ $item->title }}
                        </h1>
                        <h1 class="text-xl lg:text-xl font-extrabold leading-tight tracking-tight hidden md:block">
                            {{ $item->e_name }}</h1>
                    </div>

                    <div class="flex flex-col lg:flex-row justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-4 text-gray-300 pb-2.5 mb-2.5">
                                <div>
                                    <span
                                        class="inline-block bg-gray-800/50 border-[1.4px] border-gray-700 text-sm font-semibold rounded-full px-4 py-1">{{ $item->details->release_year }}</span>
                                    {{--                        <span class="text-2xl opacity-50">•</span> --}}
                                    {{--                        @if ($type === 'movie') --}}
                                    {{--                            <span class="font-medium">{{ $item->runtime }} دقیقه</span> --}}
                                    {{--                            <span class="text-2xl opacity-50">•</span> --}}
                                    {{--                        @endif --}}
                                    @foreach ($item->countries as $cou)
                                        <span
                                            class="inline-block bg-gray-800/50 border-[1.4px] border-gray-700 text-sm font-semibold rounded-full px-4 py-1 select-none">
                                            {{ $cou->name_fa }}
                                        </span>
                                    @endforeach
                                    <a href="https://imdb.com/title/{{ $item->details->imdb_id }}"
                                       class="inline-block bg-gray-800/50 border-[1.4px] border-gray-700 text-sm font-semibold rounded-full px-4 py-1">
                                        <span class="text-yellow-400 select-none">IMDB</span>
                                        <span class="select-none">{{ $item->details->imdb_rating }}</span>
                                    </a>
                                </div>

                                {{--                                         ژانرها با استایل اختصاصی --}}
                                {{--                        <div> --}}
                                {{--                            <div class="flex flex-wrap gap-2"> --}}
                                {{--                                @foreach ($item->categories as $cat) --}}
                                {{--                                    <span --}}
                                {{--                                        class="bg-gray-800/50 border-[1.4px] border-gray-700 text-sm font-semibold rounded-full px-4 py-1"> --}}
                                {{--                                                    {{ $cat->name }} --}}
                                {{--                                                </span> --}}
                                {{--                                @endforeach --}}
                                {{--                            </div> --}}
                                {{--                        </div> --}}

                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($item->categories as $cat)
                                    <div
                                        class="flex justify-center items-center bg-gray-800/50 border-[1.4px] border-gray-700 text-[12px] font-semibold rounded-full px-3 py-1">
                                        <span class="mt-0.5 select-none"> {{ $cat->name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        {{--                                     متادیتا و ژانرها --}}

                        <div>
                            {{--                                     دکمه‌های اصلی و اکشن‌های Livewire --}}
                            <div
                                class="flex  sm:flex-row gap-2.5 pt-4 {{ $type === 'movie' ? 'flex-col' : 'flex-row' }}">
                                <button wire:click="play"
                                        class="flex items-center justify-center md:w-fit gap-0.5 bg-red-600 hover:bg-red-700 transition duration-300 px-2 py-2 rounded-md font-medium text-sm outline-none {{ $type === 'movie' ? 'w-full' : 'w-4/5' }}">
                                    <svg class="w-18px h-18px fill-transparent">
                                        <use xlink:href="#icon-play-2-bold"></use>
                                    </svg>
                                    <span class="select-none">پخش آنلاین</span>
                                </button>

                                {{--                        <button --}}
                                {{--                            wire:click="showDownloadModal" --}}
                                {{--                            class="flex items-center justify-center bg-green-600 hover:bg-green-700 transition duration-300 px-8 py-4 rounded-full text-lg font-bold" --}}
                                {{--                        > --}}
                                {{--                            <svg class="w-6 h-6 ml-2" fill="currentColor" viewBox="0 0 20 20"> --}}
                                {{--                                <path fill-rule="evenodd" --}}
                                {{--                                      d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" --}}
                                {{--                                      clip-rule="evenodd"></path> --}}
                                {{--                            </svg> --}}
                                {{--                            دانلود --}}
                                {{--                        </button> --}}
                                <div class="flex gap-x-1.5 {{ $type === 'movie' ? 'w-auto' : 'w-1/5' }}">
                                    @if ($type === 'movie')
                                        <button
                                            {{--                                            @click="$dispatch('open-dwn-modal')" --}}
                                            wire:click.prevent="getQuality( 'movie', '{{ $item->id }}')"
                                            class="group flex items-center justify-center w-1/2 md:w-fit bg-white/10  transition duration-300 p-2 rounded-md cursor-pointer">
                                            <svg
                                                class="w-6 h-6 fill-transparent group-hover:text-indigo-600 transition duration-300">
                                                <use xlink:href="#icon-download-minimalistic"></use>
                                            </svg>
                                            {{--                            افزودن به لیست تماشا --}}
                                        </button>
                                    @endif
{{--                                    <button--}}
{{--                                        x-on:click="$dispatch('open-favorite-modal')"--}}
{{--                                        class="group flex items-center justify-center md:w-fit bg-white/10  transition duration-300 p-2 rounded-md cursor-pointer {{ $type === 'movie' ? 'w-1/2' : 'w-full' }}">--}}
{{--                                        <svg--}}
{{--                                            class="w-6 h-6 fill-transparent group-hover:text-indigo-600 transition duration-300">--}}
{{--                                            <use xlink:href="#icon-save"></use>--}}
{{--                                        </svg>--}}
{{--                                        --}}{{--                            افزودن به لیست تماشا --}}
{{--                                    </button>--}}
                                        <button
                                            x-on:click="$dispatch('open-favorite-modal')"
                                            class="group flex items-center justify-center md:w-fit transition duration-300 p-2 rounded-md cursor-pointer {{ $type === 'movie' ? 'w-1/2' : 'w-full' }} {{ $isInAnyList ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-white/10 hover:bg-white/20 text-gray-300 hover:text-white' }}">
                                            <svg class="w-6 h-6 fill-transparent transition duration-300 {{ $isInAnyList ? '' : 'group-hover:text-indigo-600' }}">
                                                @if($isInAnyList)
                                                    <use xlink:href="#icon-bookmark-bold"></use>
                                                @else
                                                    <use xlink:href="#icon-save"></use>
                                                @endif
                                            </svg>
                                        </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5 mt-6 leading-relaxed">
                        <h6 class="select-none">خلاصه داستان:</h6>
                        <p class="text-gray-300 text-sm line-clamp-3">{{ $item->description }}</p>
                    </div>
                </div>
            </div>

            <hr class="border-gray-700/50">

            {{-- مدیریت تب‌بندی Alpine.js برای محتوای فیلم --}}
            {{-- منوی تب‌ها --}}
            <div x-data="{
                activeTab: 'trailer',
                isMobile: window.innerWidth < 768,
                scrollToActiveTab() {
                    if (this.isMobile) {
                        setTimeout(() => {
                            const activeButton = this.$el.querySelector('[data-tab-active=\'true\']');
                            if (activeButton) {
                                const nav = this.$el.querySelector('nav');
                                const container = nav.querySelector('div'); // دیو داخلی
                                const buttonWidth = activeButton.offsetWidth;
                                const containerWidth = container.offsetWidth;
                                const buttonLeft = activeButton.offsetLeft;

                                // محاسبه offset برای وسط صفحه
                                const scrollPosition = buttonLeft - (containerWidth / 2) + (buttonWidth / 2);

                                nav.scrollTo({
                                    left: scrollPosition,
                                    behavior: 'smooth'
                                });
                            }
                        }, 100);
                    }
                },
                checkMobile() {
                    this.isMobile = window.innerWidth < 768;
                }
            }" x-init="checkMobile();
            scrollToActiveTab();
            window.addEventListener('resize', () => checkMobile())" x-on:tab-changed.window="scrollToActiveTab()"
                 class="relative">
                <nav class="flex items-center overflow-x-auto scrollbar-hide scroll-smooth bg-gray-900 rounded-lg p-1.5"
                     style="scrollbar-width: none; -ms-overflow-style: none;">
                    <div class="flex min-w-max gap-x-2" id="tab-container">
                        @php
                            $tabs = [
                                //                                'summary'   => ['title' => 'خلاصه', 'icon' => '📖', 'mobile_title' => 'خلاصه'],
                                'trailer' => ['title' => 'تیزر', 'icon' => '📖', 'mobile_title' => 'تیزر'],
                                'cast' => ['title' => 'عوامل', 'icon' => '🎭', 'mobile_title' => 'بازیگران'],
                                //                                'downloads' => ['title' => 'دانلود', 'icon' => '📥', 'mobile_title' => 'دانلود'],
                                'comments' => ['title' => 'دیدگاه‌ها', 'icon' => '💬', 'mobile_title' => 'نظرات'],
                                'related' => ['title' => 'مشابه', 'icon' => '🔥', 'mobile_title' => 'مشابه'],
                            ];
                            if ($type === 'series' && $seasons && $seasons->count() > 0) {
                                $tabs['episodes'] = ['title' => 'قسمت‌ها', 'icon' => '🎬', 'mobile_title' => 'قسمت‌ها'];
                            }
                        @endphp

                        @foreach ($tabs as $key => $tab)
                            <button @click="activeTab = '{{ $key }}'; $dispatch('tab-changed')"
                                    :data-tab-active="activeTab === '{{ $key }}' ? 'true' : 'false'"
                                    class="flex-shrink-0 flex items-center px-2.5 md:px-2.5 py-2 md:py-2.5 transition-all duration-300 rounded-lg cursor-pointer select-none whitespace-nowrap group {{ $key === 'related' ? 'lg:hidden' : '' }}"
                                    :class="{
                                    ' text-red-400 font-bold bg-gray-800 shadow-lg': activeTab === '{{ $key }}',
                                    'border-transparent text-gray-400 hover:text-white hover:bg-gray-800/40': activeTab !== '{{ $key }}'
                                }">
                                {{-- آیکون در همه حالت‌ها --}}
                                {{--                                <span class="text-base md:text-lg ml-1 md:ml-2"> --}}
                                {{--                        {{ $tab['icon'] }} --}}
                                {{--                    </span> --}}

                                {{-- عنوان - در موبایل کوتاه‌تر --}}
                                <span class="text-xs md:text-sm font-medium mr-1 hidden sm:inline-block">
                                    {{ $tab['title'] }}
                                </span>
                                <span class="text-xs font-medium mr-1 inline-block sm:hidden">
                                    {{ $tab['mobile_title'] ?? $tab['title'] }}
                                </span>

                                {{-- نشانگر فعال با انیمیشن --}}
                                <span x-show="activeTab === '{{ $key }}'"
                                      class="absolute -bottom-0.5 left-1/2 transform -translate-x-1/2 w-6 md:w-8 h-0.5 bg-gradient-to-r from-red-500 to-red-600 rounded-full"
                                      x-transition:enter="transition ease-out duration-300"
                                      x-transition:enter-start="scale-x-0" x-transition:enter-end="scale-x-100"></span>
                            </button>
                        @endforeach
                    </div>
                </nav>

                <div class="mt-8">

                    {{-- تب خلاصه داستان --}}
                    {{--                    <div x-cloak x-show="activeTab === 'summary'" x-transition:enter.duration.500ms --}}
                    {{--                         class="bg-gray-800/40 p-6 rounded-xl leading-relaxed"> --}}
                    {{--                        <p class="text-gray-200 text-lg">{{ $item->description }}</p> --}}
                    {{--                    </div> --}}



                    {{-- تب تیزرها --}}
                    <div x-cloak x-show="activeTab === 'trailer'" x-transition:enter.duration.500ms
                         class="bg-gray-800/40 backdrop-blur-sm rounded-2xl py-6 px-1.5 md:p-6 border border-gray-700/50">

                        @if ($this->trailers && $this->trailers->count() > 0)
                            {{-- هدر بخش تیزرها --}}
                            <div class="mb-6">
                                <h3 class="text-xl font-bold text-white mb-1 select-none">
                                    تیزرها و پیش‌نمایش‌ها
                                </h3>
                                <p class="text-gray-300 text-sm select-none">
                                    {{ $this->trailers->count() }} تیزر
                                    برای {{ $type === 'movie' ? 'این فیلم' : 'این سریال' }}
                                </p>
                            </div>

                            {{-- لیست تیزرها --}}
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
                                @foreach ($this->trailers as $trailer)
                                    <div
                                        class="bg-gray-900/60 rounded-xl overflow-hidden border border-gray-700/50 hover:border-red-500/30 transition-all duration-300 group">

                                        {{-- ویدیو با پوستر --}}
                                        <div class="relative aspect-video bg-black">
                                            @php
                                                // پوستر: اول از primaryMedia، اگر نبود از خود تیزر، اگر نبود یک تصویر پیش‌فرض
                                                $posterUrl = $item->primaryMedia->first()->url ?? null;
                                            @endphp

                                            <video class="w-full h-full object-cover rounded-t-xl" controls
                                                   preload="metadata" poster="{{ $posterUrl }}" playsinline
                                                {{--                                                @mouseenter="if ($event.target.paused) $event.target.controls = true" --}} {{--                                                @mouseleave="$event.target.controls = false" --}}>
                                                <source src="{{ $trailer->video_url }}" type="video/mp4">
                                                <source src="{{ $trailer->video_url }}" type="video/webm">
                                                مرورگر شما از تگ ویدیو پشتیبانی نمی‌کند.
                                            </video>
                                        </div>

                                        {{-- اطلاعات تیزر --}}
                                        <div class="p-2.5">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <h4 class="font-medium text-white mb-1 line-clamp-1 select-none">
                                                        {{ $trailer->title ?? 'تیزر ' . $loop->iteration }}
                                                    </h4>

                                                    @if ($trailer->duration)
                                                        <p
                                                            class="text-xs text-gray-400 flex items-center gap-1 select-none">
                                                            {{--                                                            <svg class="w-3 h-3 fill-transparent"> --}}
                                                            {{--                                                                <use xlink:href="#icon-time-circle-bold"></use> --}}
                                                            {{--                                                            </svg> --}}
                                                            {{ $trailer->duration }} دقیقه
                                                        </p>
                                                    @endif
                                                </div>

                                                <span
                                                    class="text-sm bg-gray-800 px-[11px] py-1 rounded text-gray-300 font-medium select-none">
                                                    {{ $trailer->order ?? $loop->iteration }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- پیام زمانی که تنها یک تیزر وجود دارد --}}
                            @if ($this->trailers->count() == 1)
                                <div class="mt-6 text-center text-gray-400 text-sm select-none">
                                    <p>تنها یک تیزر برای {{ $type === 'movie' ? 'این فیلم' : 'این سریال' }} موجود
                                        است</p>
                                </div>
                            @endif
                        @else
                            {{-- حالت خالی --}}
                            <div class="text-center py-8">
                                <div
                                    class="inline-flex items-center justify-center w-12 h-12 bg-gray-800/50 rounded-full mb-3">
                                    <svg class="w-6 h-6 fill-transparent text-gray-400">
                                        <use xlink:href="#icon-clapperboard-play"></use>
                                    </svg>
                                </div>
                                <h4 class="text-base font-medium text-gray-300 mb-1 select-none">تیزری موجود نیست</h4>
                                <p class="text-gray-400 text-sm select-none">
                                    متأسفانه تیزری برای {{ $type === 'movie' ? 'این فیلم' : 'این سریال' }} آپلود نشده
                                    است.
                                </p>
                            </div>
                        @endif

                    </div>

                    <style>
                        /* استایل‌های اضافی برای ویدیو */
                        video {
                            transition: all 0.3s ease;
                        }

                        video:hover {
                            transform: scale(1.01);
                        }

                        /* استایل برای پوستر ویدیو */
                        video::cue {
                            background: rgba(0, 0, 0, 0.7);
                        }
                    </style>


                    {{-- تب عوامل و بازیگران --}}
                    <div x-cloak x-show="activeTab === 'cast'" x-transition:enter.duration.500ms class="mt-6">
                        <div
                            class="bg-gray-800/40 backdrop-blur-sm rounded-2xl py-6 px-1.5 md:p-6 border border-gray-700/50">

                            @php
                                // 1️⃣ جمع کردن بازیگران
                                $actors = $item->mainActors->merge($item->secondaryActors);

                                // تعداد قابل نمایش
                                $maxVisible = 2;

                                // بازیگرهایی که باید نمایش داده شوند
                                $visibleActors = $actors->take($maxVisible);

                                // تعداد باقی مانده
                                $remainingCount = max(0, $actors->count() - $maxVisible);

                                // جمع کردن دوبلورها فقط اگر بازیگرها وجود نداشته باشند
                                $doublers = $actors->count() === 0 ? $item->doublers->take($maxVisible) : collect();
                                $remainingDoublers = max(0, $item->doublers->count() - $maxVisible);
                            @endphp

                            @if ($actors->count() > 0)
                                <div class="avatar-group">
                                    @foreach ($visibleActors as $actor)
                                        <div class="tooltip tooltip-top" data-tooltip="{{ $actor->e_name }}">
                                            @if ($actor->file_url)
                                                <img src="{{ $actor->file_url }}" alt="{{ $actor->name }}">
                                            @else
                                                <div
                                                    class="w-full h-full flex items-center justify-center bg-gray-800 text-xl">
                                                    🎭
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach

                                    <a @click="$dispatch('open-cast-modal')" class="!text-2xl !w-[60px] !h-[60px]">
                                        <svg class="fill-transparent w-30 h-30">
                                            <use xlink:href="#icon-square-top-down"></use>
                                        </svg>
                                    </a>
                                </div>
                            @elseif($doublers->count() > 0)
                                {{-- نمایش دوبلور ها --}}
                                <div class="avatar-group">
                                    @foreach ($doublers as $doubler)
                                        <div class="tooltip tooltip-top" data-tooltip="{{ $doubler->e_name }}">
                                            @if ($doubler->file_url)
                                                <img src="{{ $doubler->file_url }}" alt="{{ $doubler->name }}">
                                            @else
                                                <div
                                                    class="w-full h-full flex items-center justify-center bg-gray-800 text-xl">
                                                    🎭
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach

                                    <a @click="$dispatch('open-cast-modal')" class="!text-2xl !w-[60px] !h-[60px]">
                                        <svg class="fill-transparent w-30 h-30">
                                            <use xlink:href="#icon-square-top-down"></use>
                                        </svg>
                                    </a>
                                </div>
                            @else
                                {{--                                <div--}}
                                {{--                                    class="flex items-center flex-col gap-y-1 bg-gray-800 rounded-xl shadow-inner p-10 text-center border-dashed border-2 border-gray-500">--}}
                                {{--                                    <svg class="w-11 h-11 text-gray-300 fill-transparent">--}}
                                {{--                                        <use xlink:href="#icon-users-group-two-rounded"></use>--}}
                                {{--                                    </svg>--}}
                                {{--                                    <p class="text-lg font-medium text-gray-300">اطلاعات بازیگران در دسترس نیست--}}
                                {{--                                        !</p>--}}
                                {{--                                </div>--}}
                                <div class="text-center py-8">
                                    <div
                                        class="inline-flex items-center justify-center w-12 h-12 bg-gray-800/50 rounded-full mb-3">
                                        <svg class="w-6 h-6 fill-transparent text-gray-400">
                                            <use xlink:href="#icon-users-group-two-rounded"></use>
                                        </svg>
                                    </div>
                                    <h4 class="text-base font-medium text-gray-300 mb-1 select-none">اطلاعات بازیگران در
                                        دسترس نیست</h4>
                                    <p class="text-gray-400 text-sm select-none">
                                        متأسفانه بازیگری برای {{ $type === 'movie' ? 'این فیلم' : 'این سریال' }} قرار
                                        نگرفته
                                        است.
                                    </p>
                                </div>
                            @endif

                        </div>
                    </div>

                    {{--                    --}}{{-- تب لینک‌های دانلود --}}
                    {{--                    <div x-cloak x-show="activeTab === 'downloads'" x-transition:enter.duration.500ms --}}
                    {{--                         class="bg-gray-800/50 backdrop-blur-sm p-8 rounded-2xl "> --}}
                    {{--                        --}}{{-- ... محتوای دانلودها ... --}}
                    {{--                    </div> --}}

                    {{-- تب دیدگاه‌ها --}}
                    <div wire:ignore x-cloak x-show="activeTab === 'comments'" x-transition:enter.duration.500ms
                         class="min-h-[200px]">
                        <!-- سیستم کامنت -->
                        <div
                            class="bg-gray-800/40 backdrop-blur-sm rounded-2xl py-6 px-1.5 md:p-6 border border-gray-700/50">

                            @livewire('front.comment-system', ['commentable' => $item])
                        </div>
                    </div>

                    {{-- تب محتوای مشابه (فقط در موبایل) --}}
                    <div x-cloak x-show="activeTab === 'related'" x-transition:enter.duration.500ms class="lg:hidden">
                        {{--                        <h2 class="text-3xl font-bold mb-6 text-yellow-500">🔥 محتوای مشابه</h2>--}}
                        {{-- *توجه: محتوای اینجا باید تکرار محتوای سایدبار باشد* --}}
                        <h2 class="text-3xl font-bold mb-4 text-yellow-500 border-b border-yellow-600/50 pb-2 select-none">
                            🔥 {{ $similarItems->count() > 0 ? 'محتوای مشابه' : 'پیشنهادات ویژه' }}
                        </h2>

                        <div class="flex flex-col gap-1">
                            {{-- آیتم‌های مشابه --}}
                            @if($similarItems->count() > 0)
                                @foreach($similarItems as $similar)
                                    @php
                                        // حالا $similar یک آرایه است
                                        $routeType = $similar['media_type'];
                                        if ($routeType === 'movie') {
                                            $route = route('movie.single', [
                                                'imdbId' => $similar['imdb_id'] ?? 'tt0000000',
                                                'slug' => $similar['slug']
                                            ]);
                                        } else {
                                            $route = route('series.single', [
                                                'imdbId' => $similar['imdb_id'] ?? 'tt0000000',
                                                'slug' => $similar['slug']
                                            ]);
                                        }

                                        // تعداد دسته‌بندی‌های مشترک
                                        $commonCategories = $this->item->categories->pluck('id')
                                            ->intersect(collect($similar['categories'])->pluck('id'))
                                            ->count();
                                    @endphp

                                    <a href="{{ $route }}" target="_blank"
                                       class="flex gap-4 hover:bg-gray-700/50 p-3 rounded-lg transition duration-200 group">
                                        {{-- عکس --}}
                                        <div class="relative flex-shrink-0">
                                            <!-- تغییر اینجا: استفاده از آرایه به جای آبجکت -->
                                            <img
                                                src="{{ $similar['primary_media_url'] ?? 'https://via.placeholder.com/80x120/1f2937/d1d5db?text=No+Image' }}"
                                                alt="{{ $similar['title'] }}"
                                                class="rounded-lg w-16 h-24 object-cover">

                                            {{-- نشانگر نوع محتوا در گوشه --}}
                                            {{--                                    <div class="absolute top-0 left-0">--}}
                                            {{--                                        @if($routeType === 'movie')--}}
                                            {{--                                            <span class="text-[10px] bg-blue-600 text-white px-1.5 py-0.5 rounded-br rounded-tl">--}}
                                            {{--                                        فیلم--}}
                                            {{--                                    </span>--}}
                                            {{--                                        @else--}}
                                            {{--                                            <span class="text-[10px] bg-purple-600 text-white px-1.5 py-0.5 rounded-br rounded-tl">--}}
                                            {{--                                        سریال--}}
                                            {{--                                    </span>--}}
                                            {{--                                        @endif--}}
                                            {{--                                    </div>--}}

                                            {{-- نشانگر تعداد دسته‌بندی‌های مشترک --}}
                                            {{--                                    @if($commonCategories >= 2)--}}
                                            {{--                                        <div--}}
                                            {{--                                            class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">--}}
                                            {{--                                            {{ $commonCategories }}--}}
                                            {{--                                        </div>--}}
                                            {{--                                    @endif--}}
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            {{-- عنوان --}}
                                            <p class="font-bold text-base leading-snug text-white group-hover:text-yellow-400 transition truncate select-none">
                                                {{ $similar['title'] }}
                                            </p>

                                            {{-- اطلاعات --}}
                                            <div class="mt-1 flex items-center gap-2">
                                                {{-- نوع --}}
                                                <span
                                                    class="text-xs select-none px-2 py-0.5 rounded {{ $routeType === 'movie' ? 'bg-blue-500/20 text-blue-400' : 'bg-purple-500/20 text-purple-400' }}">
                                    {{ $routeType === 'movie' ? 'فیلم' : 'سریال' }}
                                </span>

                                                {{-- سال --}}
                                                @if($similar['release_year'] ?? null)
                                                    <span class="text-xs text-gray-400 select-none">
                                        {{ $similar['release_year'] }}
                                    </span>
                                                @endif

                                                {{-- امتیاز IMDB --}}
                                                @if($similar['imdb_rating'] ?? null)
                                                    <span
                                                        class="text-xs text-yellow-400 flex items-center gap-0.5 select-none">
                                        ⭐ {{ number_format($similar['imdb_rating'], 1) }}
                                    </span>
                                                @endif
                                            </div>

                                            {{-- دسته‌بندی‌های مشترک --}}
                                            @if($similar['categories'] && count($similar['categories']) > 0)
                                                <div class="mt-2 flex flex-wrap gap-1">
                                                    @foreach(collect($similar['categories'])->take(2) as $category)
                                                        @php
                                                            $isCommon = $this->item->categories->contains('id', $category['id'] ?? $category->id);
                                                        @endphp
                                                        <span class="text-xs px-2 py-0.5 rounded-full select-none bg-green-500/20 text-green-400 border border-green-500/30
                                           }">
                                            {{ $category['name'] ?? $category->name }}
                                        </span>
                                                    @endforeach

                                                    @if(count($similar['categories']) > 2)
                                                        <span
                                                            class="text-xs select-none px-2 py-0.5 rounded-full bg-gray-800 text-gray-400">
                                            +{{ count($similar['categories']) - 2 }}
                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            @else
                                {{-- حالت جایگزین وقتی محتوای مشابهی نیست --}}
                                {{--                                <div class="text-center py-6">--}}
                                {{--                                    <div class="text-4xl mb-3 text-gray-500">🎬</div>--}}
                                {{--                                    <p class="text-gray-400 text-sm">--}}
                                {{--                                        محتوای مشابهی یافت نشد--}}
                                {{--                                    </p>--}}
                                {{--                                    <p class="text-gray-500 text-xs mt-2">--}}
                                {{--                                        محتوای پرطرفدار نمایش داده می‌شود--}}
                                {{--                                    </p>--}}
                                {{--                                </div>--}}
                                <div class="text-center py-8">
                                    <div
                                        class="inline-flex items-center justify-center w-12 h-12 bg-gray-800/50 rounded-full mb-3">
                                        <svg class="w-6 h-6 fill-transparent text-gray-400">
                                            <use xlink:href="#icon-clapperboard-play"></use>
                                        </svg>
                                    </div>
                                    <h4 class="text-base font-medium text-gray-300 mb-1 select-none">محتوای مشابهی یافت
                                        نشد</h4>
                                    <p class="text-gray-400 text-sm select-none">
                                        محتوای پرطرفدار نمایش داده می‌شود
                                    </p>
                                </div>

                                {{-- نمایش محتوای پرطرفدار (از هر دو نوع) --}}
                                @php
                                    $popularMovies = Movies::with(['details', 'primaryMedia'])->orderByDesc('views')->limit(3)->get();
                                    $popularSeries = Series::with(['details', 'primaryMedia'])->orderByDesc('views')->limit(3)->get();
                                    $popularItems = $popularMovies->merge($popularSeries)->shuffle()->take(5);
                                @endphp

                                @foreach($popularItems as $popular)
                                    @php
                                        if ($popular instanceof \App\Models\Movies) {
                                            $routeType = 'movie';
                                            $popularRoute = route('movie.single', [
                                                'imdbId' => $popular->details->imdb_id ?? $popular->imdb_id ?? 'tt0000000',
                                                'slug' => $popular->slug
                                            ]);
                                        } else {
                                            $routeType = 'series';
                                            $popularRoute = route('series.single', [
                                                'imdbId' => $popular->details->imdb_id ?? $popular->imdb_id ?? 'tt0000000',
                                                'slug' => $popular->slug
                                            ]);
                                        }
                                    @endphp

                                    <a href="{{ $popularRoute }}"
                                       class="flex gap-4 hover:bg-gray-700/50 p-3 rounded-lg transition duration-200 group">
                                        <div class="relative flex-shrink-0">
                                            <img
                                                src="{{ $popular->primaryMedia->first()->url ?? 'https://via.placeholder.com/80x120/1f2937/d1d5db?text=No+Image' }}"
                                                alt="{{ $popular->title }}"
                                                class="rounded-lg w-16 h-24 object-cover flex-shrink-0">

                                            {{-- نشانگر نوع --}}
                                            <div class="absolute top-0 left-0">
                                                @if($routeType === 'movie')
                                                    <span
                                                        class="text-[10px] bg-blue-600 text-white px-1.5 py-0.5 rounded-br rounded-tl select-none">
                                        فیلم
                                    </span>
                                                @else
                                                    <span
                                                        class="text-[10px] bg-purple-600 text-white px-1.5 py-0.5 rounded-br rounded-tl select-none">
                                        سریال
                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div>
                                            <p class="font-bold text-base leading-snug text-white group-hover:text-yellow-400 transition select-none">
                                                {{ $popular->title }}
                                            </p>
                                            <p class="text-xs text-gray-400 mt-1">
                                                <span
                                                    class="select-none">⭐ {{ $popular->details->imdb_rating ?? '?' }}</span>
                                                <span class="mx-1 select-none">•</span>
                                                <span class="select-none">{{ $popular->views ?? 0 }} بازدید</span>
                                            </p>
                                        </div>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    {{-- تب قسمت‌ها (فقط برای سریال) --}}
                    @if ($type === 'series' && $seasons && $seasons->count() > 0)
                        <div x-cloak x-data="seasonAccordion()" x-init="init({{ $openSeason }})"
                             x-show="activeTab === 'episodes'" x-transition:enter.duration.500ms class="mt-6">
                            <div
                                class="bg-gray-800/40 backdrop-blur-sm rounded-2xl py-6 px-1.5 md:p-6 border border-gray-700/50">

                                {{-- بررسی وجود seasons --}}
                                @php
                                    $hasSeasons = isset($seasons) && $seasons->count() > 0;
                                @endphp

                                @if ($hasSeasons)
                                    <!-- هدر تب قسمت‌ها -->
                                    <div
                                        class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                                        <div>
                                            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                                                <span class="text-2xl select-none">🎬</span>
                                                <span class="select-none">قسمت‌های {{ $item->title }}</span>
                                            </h3>
                                            <p class="text-gray-400 text-sm mt-1 select-none">تمامی فصل‌ها و قسمت‌های
                                                این سریال</p>
                                        </div>
                                        <div class="flex items-center gap-4 bg-gray-900/50 px-4 py-2 rounded-lg">
                                            <div class="text-center">
                                                <div class="text-lg font-bold text-white select-none">
                                                    {{ $seasons->count() }}
                                                </div>
                                                <div class="text-xs text-gray-400 select-none">فصل</div>
                                            </div>
                                            <div class="h-8 w-px bg-gray-700"></div>
                                            <div class="text-center">
                                                <div class="text-lg font-bold text-white select-none">
                                                    {{ $totalEpisodes ?? 0 }}
                                                </div>
                                                <div class="text-xs text-gray-400 select-none">قسمت</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- نمایش فصل‌ها (آکاردئون) -->
                                    <div class="space-y-6">
                                        @foreach ($seasons as $season)
                                            @php
                                                $seasonNumber = $season->season_number ?? $loop->iteration;
                                                $hasEpisodes = $season->episodes && $season->episodes->count() > 0;
                                                $episodesCount = $hasEpisodes ? $season->episodes->count() : 0;
                                            @endphp

                                            <div x-data="{ isOpen: $wire.openSeason == {{ $seasonNumber }} }"
                                                 class="bg-gray-900/50 rounded-xl overflow-hidden border border-gray-700/50 hover:border-gray-600/50 transition-all duration-300">

                                                <!-- هدر فصل (قابل کلیک) -->
                                                <button
                                                    @click="isOpen = !isOpen; $wire.toggleSeason({{ $seasonNumber }})"
                                                    class="w-full flex justify-between items-center p-4 text-left hover:bg-gray-800/30 transition duration-300 cursor-pointer"
                                                    :class="{ 'bg-gray-800/40': isOpen }">
                                                    <div class="flex items-center gap-3">
                                                        <div
                                                            class="w-10 h-10 flex items-center justify-center bg-gradient-to-br from-red-600 to-pink-600 rounded-lg">
                                                            <span
                                                                class="font-bold text-lg select-none">{{ $seasonNumber }}</span>
                                                        </div>
                                                        <div>
                                                            <h4 class="font-bold text-lg text-white select-none">
                                                                فصل {{ $seasonNumber }}
                                                                @if ($season->status)
                                                                    <span class="text-gray-400 text-sm font-normal">
                                                                        - {{ $season->statusLabel() }}
                                                                    </span>
                                                                @endif
                                                            </h4>
                                                            @if ($season->release_year)
                                                                <p class="text-sm text-gray-400 mt-1 select-none">
                                                                    سال انتشار: {{ $season->release_year }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="flex items-center gap-4">
                                                        <div class="text-sm text-gray-400 select-none">
                                                            <span>{{ $episodesCount }} قسمت</span>
                                                        </div>

                                                        <!-- فلش آیکون -->
                                                        <svg
                                                            class="w-5 h-5 text-gray-400 transition-transform duration-300"
                                                            :class="{ 'rotate-180': isOpen }" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                        </svg>
                                                    </div>
                                                </button>

                                                <!-- محتوای فصل (قسمت‌ها) -->
                                                <div x-show="isOpen"
                                                     x-transition:enter="transition ease-out duration-300"
                                                     x-transition:enter-start="opacity-0 max-h-0"
                                                     x-transition:enter-end="opacity-100 max-h-[2000px]"
                                                     x-transition:leave="transition ease-in duration-200"
                                                     x-transition:leave-start="opacity-100 max-h-[2000px]"
                                                     x-transition:leave-end="opacity-0 max-h-0"
                                                     class="overflow-hidden">
                                                    <div class="p-4 pt-0">
                                                        @if ($hasEpisodes)
                                                            <!-- لیست قسمت‌های فصل -->
                                                            <div
                                                                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                                                                @foreach ($season->episodes as $episode)
                                                                    @php
                                                                        // بررسی URL episode
                                                                        $episodeRoute = '#';
                                                                        if ($episode->slug && $episode->imdb_id) {
                                                                            $episodeRoute = route('single', [
                                                                                'type' => 'episode',
                                                                                'imdbId' => $episode->imdb_id,
                                                                                'slug' => $episode->slug,
                                                                            ]);
                                                                        }

                                                                        // بررسی رایگان بودن قسمت
                                                                        $isReallyFree = false;

                                                                        // منطق ۱: اگر خود سریال رایگان باشد
                                                                        if ($item->is_free) {
                                                                            $isReallyFree = true;
                                                                        }
                                                                        // منطق ۲: اگر خود قسمت رایگان باشد
                                                                        elseif ($episode->is_free) {
                                                                            $isReallyFree = true;
                                                                        } elseif ($isActiveSubscriptions) {
                                                                            $isReallyFree = true;
                                                                        }elseif (auth()->check() && auth()->user()->is_admin){
                                                                            $isReallyFree = true;
                                                                        }
                                                                    @endphp

                                                                    <a href="{{ $episodeRoute }}"
                                                                       class="flex flex-col gap-y-2 bg-gray-800/30 hover:bg-gray-800/50 rounded-lg p-4 transition duration-300 cursor-pointer group border border-gray-700/30  {{ !$isReallyFree ? 'hover:border-red-500/30' : 'hover:border-green-500/30' }}">
                                                                        <div
                                                                            class="flex justify-between items-start mb-2">
                                                                            <div
                                                                                class="flex w-full items-center justify-between gap-2">
                                                                                <div
                                                                                    class="w-8 h-8 flex items-center justify-center bg-gray-700 rounded-md  transition duration-300 {{ !$isReallyFree ? 'group-hover:bg-red-600' : 'group-hover:bg-green-500' }}">
                                                                                    <span
                                                                                        class="text-sm font-bold select-none">{{ $episode->episode_number ?? $loop->iteration }}</span>
                                                                                </div>
                                                                                <div>
                                                                                    @if (!$isReallyFree)
                                                                                        <span
                                                                                            class="block bg-amber-400/10 text-amber-500 p-1 rounded">
                                                                                            <svg
                                                                                                class="fill-transparent w-5 h-5">
                                                                                                <use
                                                                                                    xlink:href="#icon-crown-star-line-duotone">
                                                                                                </use>
                                                                                            </svg>
                                                                                        </span>
                                                                                    @else
                                                                                        <span
                                                                                            class="block bg-green-400/10 text-green-500 p-1 rounded">
                                                                                            <svg
                                                                                                class="fill-transparent w-5 h-5">
                                                                                                <use
                                                                                                    xlink:href="#icon-verified-check-line-duotone">
                                                                                                </use>
                                                                                            </svg>
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <hr class="text-gray-700/30"/>
                                                                        <div class="flex items-center">
                                                                            <div
                                                                                class="flex items-center gap-2 w-full justify-between">
                                                                                <button
                                                                                    class="bg-amber-500 hover:bg-amber-600 h-[30px] w-1/2 rounded-[5px] cursor-pointer transition duration-300 select-none">
                                                                                    پخش آنلاین
                                                                                </button>
                                                                                <button
                                                                                    wire:click.prevent="getQuality( 'episode', '{{ $episode->id }}')"
                                                                                    class="bg-indigo-700 hover:bg-indigo-800 h-[30px] w-1/2 rounded-[5px] cursor-pointer transition duration-300 select-none">
                                                                                    دانلود
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <!-- حالت بدون قسمت -->
                                                            {{--                                                            <div--}}
                                                            {{--                                                                class="flex flex-col items-center bg-gray-800/20 rounded-lg p-6 mt-4 text-center border-2 border-dashed border-gray-700/50">--}}
                                                            {{--                                                                <div class="text-4xl mb-3 text-gray-500">--}}
                                                            {{--                                                                    <svg--}}
                                                            {{--                                                                        class="w-11 h-11 text-gray-300 fill-transparent">--}}
                                                            {{--                                                                        <use xlink:href="#icon-video-library"></use>--}}
                                                            {{--                                                                    </svg>--}}
                                                            {{--                                                                </div>--}}
                                                            {{--                                                                <h4--}}
                                                            {{--                                                                    class="text-lg font-medium text-gray-300 mb-2 select-none">--}}
                                                            {{--                                                                    هنوز--}}
                                                            {{--                                                                    هیچ قسمتی اضافه نشده است</h4>--}}
                                                            {{--                                                                <p class="text-gray-500 text-sm select-none">--}}
                                                            {{--                                                                    برای فصل {{ $seasonNumber }} هنوز قسمتی قرار نگرفته--}}
                                                            {{--                                                                    است--}}
                                                            {{--                                                                </p>--}}
                                                            {{--                                                            </div>--}}

                                                            <div class="text-center py-8">
                                                                <div
                                                                    class="inline-flex items-center justify-center w-12 h-12 bg-gray-800/50 rounded-full mb-3">
                                                                    <svg class="w-6 h-6 fill-transparent text-gray-400">
                                                                        <use xlink:href="#icon-video-library"></use>
                                                                    </svg>
                                                                </div>
                                                                <h4 class="text-base font-medium text-gray-300 mb-1 select-none">
                                                                    هنوز هیچ قسمتی اضافه نشده است</h4>
                                                                <p class="text-gray-400 text-sm select-none">
                                                                    برای فصل {{ $seasonNumber }} هنوز قسمتی قرار نگرفته
                                                                    است
                                                                </p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <!-- حالت خالی (بدون فصل) -->
                                    {{--                                    <div class="text-center py-10">--}}
                                    {{--                                        <div class="text-5xl mb-4 text-gray-500 select-none">📺</div>--}}
                                    {{--                                        <h4 class="text-xl font-bold text-gray-300 mb-2 select-none">فصلی برای نمایش وجود ندارد</h4>--}}
                                    {{--                                        <p class="text-gray-500 select-none">--}}
                                    {{--                                            هنوز فصلی برای این سریال اضافه نشده است.--}}
                                    {{--                                        </p>--}}
                                    {{--                                    </div>--}}
                                    <div class="text-center py-8">
                                        <div
                                            class="inline-flex items-center justify-center w-12 h-12 bg-gray-800/50 rounded-full mb-3">
                                            <svg class="w-6 h-6 fill-transparent text-gray-400">
                                                <use xlink:href="#icon-video-library"></use>
                                            </svg>
                                        </div>
                                        <h4 class="text-base font-medium text-gray-300 mb-1 select-none">فصلی برای نمایش
                                            وجود ندارد</h4>
                                        <p class="text-gray-400 text-sm select-none">
                                            هنوز فصلی برای این سریال اضافه نشده است.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>

                {{-- گرادیان‌های کناری --}}
                <div
                    class="hidden absolute top-0 right-0 w-10 h-full bg-gradient-to-l from-gray-900 via-gray-900/80 to-transparent pointer-events-none md:hidden">
                </div>
                <div
                    class="hidden absolute top-0 left-0 w-10 h-full bg-gradient-to-r from-gray-900 via-gray-900/80 to-transparent pointer-events-none md:hidden">
                </div>
            </div>
        </div> {{-- === پایان ستون محتوای اصلی (راست) === --}}

        {{-- === ستون سایدبار (چپ: 25% در دسکتاپ) === --}}
        <aside class="hidden md:block md:w-1/4 bg-black rounded-xl py-3 px-1.5 h-max">
            <div class="sticky top-10 space-y-8">
                <h2 class="text-3xl font-bold mb-4 text-yellow-500 border-b border-yellow-600/50 pb-2 select-none">
                    🔥 {{ $similarItems->count() > 0 ? 'محتوای مشابه' : 'پیشنهادات ویژه' }}
                </h2>

                <div class="flex flex-col gap-1">
                    {{-- آیتم‌های مشابه --}}
                    @if($similarItems->count() > 0)
                        @foreach($similarItems as $similar)
                            @php
                                // حالا $similar یک آرایه است
                                $routeType = $similar['media_type'];
                                if ($routeType === 'movie') {
                                    $route = route('movie.single', [
                                        'imdbId' => $similar['imdb_id'] ?? 'tt0000000',
                                        'slug' => $similar['slug']
                                    ]);
                                } else {
                                    $route = route('series.single', [
                                        'imdbId' => $similar['imdb_id'] ?? 'tt0000000',
                                        'slug' => $similar['slug']
                                    ]);
                                }

                                // تعداد دسته‌بندی‌های مشترک
                                $commonCategories = $this->item->categories->pluck('id')
                                    ->intersect(collect($similar['categories'])->pluck('id'))
                                    ->count();
                            @endphp

                            <a href="{{ $route }}" target="_blank"
                               class="flex gap-4 hover:bg-gray-700/50 p-3 rounded-lg transition duration-200 group">
                                {{-- عکس --}}
                                <div class="relative flex-shrink-0">
                                    <!-- تغییر اینجا: استفاده از آرایه به جای آبجکت -->
                                    <img
                                        src="{{ $similar['primary_media_url'] ?? 'https://via.placeholder.com/80x120/1f2937/d1d5db?text=No+Image' }}"
                                        alt="{{ $similar['title'] }}"
                                        class="rounded-lg w-16 h-24 object-cover">

                                    {{-- نشانگر نوع محتوا در گوشه --}}
                                    {{--                                    <div class="absolute top-0 left-0">--}}
                                    {{--                                        @if($routeType === 'movie')--}}
                                    {{--                                            <span class="text-[10px] bg-blue-600 text-white px-1.5 py-0.5 rounded-br rounded-tl">--}}
                                    {{--                                        فیلم--}}
                                    {{--                                    </span>--}}
                                    {{--                                        @else--}}
                                    {{--                                            <span class="text-[10px] bg-purple-600 text-white px-1.5 py-0.5 rounded-br rounded-tl">--}}
                                    {{--                                        سریال--}}
                                    {{--                                    </span>--}}
                                    {{--                                        @endif--}}
                                    {{--                                    </div>--}}

                                    {{-- نشانگر تعداد دسته‌بندی‌های مشترک --}}
                                    {{--                                    @if($commonCategories >= 2)--}}
                                    {{--                                        <div--}}
                                    {{--                                            class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">--}}
                                    {{--                                            {{ $commonCategories }}--}}
                                    {{--                                        </div>--}}
                                    {{--                                    @endif--}}
                                </div>

                                <div class="flex-1 min-w-0">
                                    {{-- عنوان --}}
                                    <p class="font-bold text-base leading-snug text-white group-hover:text-yellow-400 transition truncate select-none">
                                        {{ $similar['title'] }}
                                    </p>

                                    {{-- اطلاعات --}}
                                    <div class="mt-1 flex items-center gap-2">
                                        {{-- نوع --}}
                                        <span
                                            class="text-xs px-2 select-none py-0.5 rounded {{ $routeType === 'movie' ? 'bg-blue-500/20 text-blue-400' : 'bg-purple-500/20 text-purple-400' }}">
                                    {{ $routeType === 'movie' ? 'فیلم' : 'سریال' }}
                                </span>

                                        {{-- سال --}}
                                        @if($similar['release_year'] ?? null)
                                            <span class="text-xs text-gray-400 select-none">
                                        {{ $similar['release_year'] }}
                                    </span>
                                        @endif

                                        {{-- امتیاز IMDB --}}
                                        @if($similar['imdb_rating'] ?? null)
                                            <span class="text-xs text-yellow-400 flex items-center gap-0.5 select-none">
                                        ⭐ {{ number_format($similar['imdb_rating'], 1) }}
                                    </span>
                                        @endif
                                    </div>

                                    {{-- دسته‌بندی‌های مشترک --}}
                                    @if($similar['categories'] && count($similar['categories']) > 0)
                                        <div class="mt-2 flex flex-wrap gap-1">
                                            @foreach(collect($similar['categories'])->take(2) as $category)
                                                @php
                                                    $isCommon = $this->item->categories->contains('id', $category['id'] ?? $category->id);
                                                @endphp
                                                <span class="text-xs select-none px-2 py-0.5 rounded-full bg-green-500/20 text-green-400 border border-green-500/30
                                           }">
                                            {{ $category['name'] ?? $category->name }}
                                        </span>
                                            @endforeach

                                            @if(count($similar['categories']) > 2)
                                                <span
                                                    class="text-xs select-none px-2 py-0.5 rounded-full bg-gray-800 text-gray-400">
                                            +{{ count($similar['categories']) - 2 }}
                                        </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    @else
                        {{-- حالت جایگزین وقتی محتوای مشابهی نیست --}}
                        {{--                        <div class="text-center py-6">--}}
                        {{--                            <div class="text-4xl mb-3 text-gray-500">🎬</div>--}}
                        {{--                            <p class="text-gray-400 text-sm">--}}
                        {{--                                محتوای مشابهی یافت نشد--}}
                        {{--                            </p>--}}
                        {{--                            <p class="text-gray-500 text-xs mt-2">--}}
                        {{--                                محتوای پرطرفدار نمایش داده می‌شود--}}
                        {{--                            </p>--}}
                        {{--                        </div>--}}
                        <div class="text-center py-8">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 bg-gray-800/50 rounded-full mb-3">
                                <svg class="w-6 h-6 fill-transparent text-gray-400">
                                    <use xlink:href="#icon-clapperboard-play"></use>
                                </svg>
                            </div>
                            <h4 class="text-base font-medium text-gray-300 mb-1 select-none">محتوای مشابهی یافت نشد</h4>
                            <p class="text-gray-400 text-sm select-none">
                                محتوای پرطرفدار نمایش داده می‌شود
                            </p>
                        </div>

                        {{-- نمایش محتوای پرطرفدار (از هر دو نوع) --}}
                        @php
                            $popularMovies = Movies::with(['details', 'primaryMedia'])->orderByDesc('views')->limit(3)->get();
                            $popularSeries = Series::with(['details', 'primaryMedia'])->orderByDesc('views')->limit(3)->get();
                            $popularItems = $popularMovies->merge($popularSeries)->shuffle()->take(5);
                        @endphp

                        @foreach($popularItems as $popular)
                            @php
                                if ($popular instanceof \App\Models\Movies) {
                                    $routeType = 'movie';
                                    $popularRoute = route('movie.single', [
                                        'imdbId' => $popular->details->imdb_id ?? $popular->imdb_id ?? 'tt0000000',
                                        'slug' => $popular->slug
                                    ]);
                                } else {
                                    $routeType = 'series';
                                    $popularRoute = route('series.single', [
                                        'imdbId' => $popular->details->imdb_id ?? $popular->imdb_id ?? 'tt0000000',
                                        'slug' => $popular->slug
                                    ]);
                                }
                            @endphp

                            <a href="{{ $popularRoute }}"
                               class="flex gap-4 hover:bg-gray-700/50 p-3 rounded-lg transition duration-200 group">
                                <div class="relative flex-shrink-0">
                                    <img
                                        src="{{ $popular->primaryMedia->first()->url ?? 'https://via.placeholder.com/80x120/1f2937/d1d5db?text=No+Image' }}"
                                        alt="{{ $popular->title }}"
                                        class="rounded-lg w-16 h-24 object-cover flex-shrink-0">

                                    {{-- نشانگر نوع --}}
                                    <div class="absolute top-0 left-0">
                                        @if($routeType === 'movie')
                                            <span
                                                class="text-[10px] bg-blue-600 text-white px-1.5 py-0.5 rounded-br rounded-tl select-none">
                                        فیلم
                                    </span>
                                        @else
                                            <span
                                                class="text-[10px] bg-purple-600 text-white px-1.5 py-0.5 rounded-br rounded-tl select-none">
                                        سریال
                                    </span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <p class="font-bold text-base leading-snug text-white group-hover:text-yellow-400 transition select-none">
                                        {{ $popular->title }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        <span class="select-none">⭐ {{ $popular->details->imdb_rating ?? '?' }}</span>
                                        <span class="mx-1 select-none">•</span>
                                        <span class="select-none">{{ $popular->views ?? 0 }} بازدید</span>
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>
        </aside>
    </div>


    <!-- مودال‌های سراسری -->
    <div x-data="globalModal()" x-init="init()">
        <!-- مودال ثبت نظر -->
        <div x-show="showCommentModal" x-cloak x-transition.opacity.duration.300ms
             class="fixed inset-0 z-[100] p-4 flex items-center justify-center bg-black/50" style="display: none;">

            <div x-show="showCommentModal" x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95" class="bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full"
                 @click.outside="closeCommentModal()">

                <!-- محتوای مودال ثبت نظر -->
                <div class="p-6 pb-0">
                    <div class="flex items-center justify-between">
                        <h3 class="flex items-center gap-x-1 text-lg font-normal text-gray-50">
                            <svg class="w-[26px] h-[26px] fill-transparent transition-transform duration-200"
                                 :class="{ 'rotate-180': showReplies }">
                                <use xlink:href="#icon-document-add"></use>
                            </svg>
                            <span class="select-none">ثبت نظر جدید</span>
                        </h3>
                        <button @click="closeCommentModal()"
                                class="text-gray-300 hover:text-gray-400 bg-gray-900 p-1 rounded-sm transition duration-200 cursor-pointer">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    @auth
                        <textarea x-model="newComment"
                                  class="w-full bg-gray-900  text-gray-200  rounded-xl p-4 transition duration-200  placeholder-gray-400 outline-none  resize-y"
                                  rows="5" placeholder="نظر خود را درباره این {{ $item->title }} بنویسید..."></textarea>

                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mt-5 gap-3">
                            <label class="flex items-center space-x-2 space-x-reverse cursor-pointer group gap-x-1">
                                <div class="inline-flex items-center">
                                    <label class="flex items-center cursor-pointer relative">
                                        <input type="checkbox" x-model="isSpoiler"
                                               class="peer h-5 w-5 cursor-pointer transition-all appearance-none rounded shadow hover:shadow-md border-[1.4px] border-gray-600 checked:border-gray-700 bg-gray-900 checked:bg-gray-950 "
                                               id="check"/>
                                        <span
                                            class="absolute text-white opacity-0 peer-checked:opacity-100 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 pointer-events-none">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                 viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                 stroke-width="1">
                                                <path fill-rule="evenodd"
                                                      d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                      clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                </div>
                                <span
                                    class="text-sm font-normal text-gray-300 group-hover:text-gray-200 transition duration-150 select-none">
                                    این کامنت حاوی **اسپویل** است
                                </span>
                            </label>

                            <button @click="submitComment()" :disabled="newComment.trim().length < 3"
                                    class="w-full sm:w-auto flex items-center justify-center bg-blue-600 text-white px-18px py-2 rounded-[10px] font-semibold shadow-lg text-base shadow-blue-500/30 hover:bg-blue-700 transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer select-none">
                                ارسال نظر
                            </button>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-4xl mb-4 select-none">🔒</div>
                            <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2 select-none">برای ثبت نظر
                                وارد شوید</h4>
                            <p class="text-gray-600 dark:text-gray-400 mb-6 select-none">لطفاً برای ثبت نظر ابتدا وارد
                                حساب کاربری
                                خود شوید.</p>
                            <a href="{{ route('login') }}"
                               class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300 inline-block select-none">
                                ورود به حساب کاربری
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>

        <!-- مودال پاسخ به کامنت -->
        <div x-show="showReplyModal" x-cloak x-transition.opacity.duration.300ms
             class="fixed inset-0 z-[100] p-4 flex items-center justify-center bg-black/50" style="display: none;">

            <div x-show="showReplyModal" x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-gray-800  rounded-2xl shadow-2xl max-w-md w-full" @click.outside="closeReplyModal()">

                <!-- محتوای مودال پاسخ -->
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="flex items-center gap-x-1 text-lg font-normal text-gray-50">
                            <svg class="w-[26px] h-[26px] fill-transparent transition-transform duration-200 rotate-180"
                                 :class="{ 'rotate-180': showReplies }">
                                <use xlink:href="#icon-undo-right-round"></use>
                            </svg>
                            <div>
                                <span class="select-none">پاسخ به</span>
                                <span class="select-none" x-text="replyToUserName"></span>
                            </div>
                        </h3>
                        <button @click="closeReplyModal()"
                                class="text-gray-300 hover:text-gray-400 bg-gray-900 p-1 rounded-sm transition duration-200 cursor-pointer">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    @auth
                        <textarea x-model="replyContent"
                                  class="w-full bg-gray-900  text-gray-200  rounded-xl p-4 transition duration-200  placeholder-gray-400 outline-none  resize-y"
                                  rows="4"
                                  :placeholder="'پاسخ خود را به ' + replyToUserName + ' بنویسید...'"></textarea>

                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mt-5 gap-3">
                            <label class="flex items-center space-x-2 space-x-reverse cursor-pointer group gap-x-1">
                                <div class="inline-flex items-center">
                                    <label class="flex items-center cursor-pointer relative">
                                        <input type="checkbox" x-model="replyIsSpoiler"
                                               class="peer h-5 w-5 cursor-pointer transition-all appearance-none rounded shadow hover:shadow-md border-[1.4px] border-gray-600 checked:border-gray-700 bg-gray-900 checked:bg-gray-950 "
                                               id="check"/>
                                        <span
                                            class="absolute text-white opacity-0 peer-checked:opacity-100 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 pointer-events-none">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                 viewBox="0 0 20 20" fill="currentColor" stroke="currentColor"
                                                 stroke-width="1">
                                                <path fill-rule="evenodd"
                                                      d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                      clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                    </label>
                                </div>
                                <span
                                    class="text-sm font-normal text-gray-300 group-hover:text-gray-200 transition duration-150 select-none">
                                    این کامنت حاوی **اسپویل** است
                                </span>
                            </label>

                            <button @click="submitReply()" :disabled="replyContent.trim().length < 3"
                                    class="w-full sm:w-auto flex items-center justify-center bg-blue-600 text-white px-18px py-2 rounded-[10px] font-semibold shadow-lg text-base shadow-blue-500/30 hover:bg-blue-700 transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer select-none">
                                ارسال پاسخ
                            </button>
                            @else
                                <div class="text-center py-8">
                                    <div class="text-4xl mb-4 select-none">🔒</div>
                                    <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2 select-none">برای
                                        پاسخ دادن وارد
                                        شوید</h4>
                                    <p class="text-gray-600 dark:text-gray-400 mb-6 select-none">لطفاً برای پاسخ دادن
                                        ابتدا وارد
                                        حساب کاربری
                                        خود شوید.</p>
                                    <a href="{{ route('login') }}"
                                       class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300 inline-block select-none">
                                        ورود به حساب کاربری
                                    </a>
                                </div>
                            @endauth
                        </div>
                </div>
            </div>
        </div>


        <!-- مودال گزارش کامنت -->
        <div x-show="showReportModal" x-cloak x-transition.opacity.duration.300ms
             class="fixed inset-0 z-[100] p-4 flex items-center justify-center bg-black/50" style="display: none;">

            <div x-show="showReportModal" x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95" class="bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full"
                 @click.outside="closeReportModal()">

                <!-- محتوای مودال گزارش -->
                <div class="p-6 pb-0">
                    <div class="flex items-center justify-between">
                        <h3 class="flex items-center gap-x-1 text-lg font-normal text-gray-50">
                            <svg class="w-[26px] h-[26px] fill-transparent">
                                <use xlink:href="#icon-danger-circle"></use>
                            </svg>
                            <span class="select-none">گزارش کامنت</span>
                        </h3>
                        <button @click="closeReportModal()"
                                class="text-gray-300 hover:text-gray-400 bg-gray-900 p-1 rounded-sm transition duration-200 cursor-pointer">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <div class="text-center mb-6">
                        {{--                        <div class="text-4xl mb-4 text-red-500">⚠️</div> --}}
                        {{--                        <h4 class="text-lg font-bold text-gray-50 mb-2">گزارش کامنت</h4> --}}
                        <p class="text-gray-400 mb-4 select-none">
                            آیا مطمئن هستید که می‌خواهید کامنت
                            <span x-text="reportToUserName" class="font-bold text-red-400 select-none"></span>
                            را گزارش کنید؟
                        </p>
                        {{--                        <p class="text-sm text-gray-500"> --}}
                        {{--                            گزارش‌های نامناسب پس از بررسی تیم مدیریت حذف خواهند شد. --}}
                        {{--                        </p> --}}
                    </div>

                    <div class="flex justify-end gap-x-2.5 mt-6">
                        <button @click="closeReportModal()" type="button"
                                class="px-5 py-2.5 text-sm font-medium text-gray-300 bg-gray-700 rounded-lg hover:bg-gray-600 transition duration-150 cursor-pointer select-none">
                            لغو
                        </button>
                        <button @click="submitReport()"
                                class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-150 shadow-md shadow-red-500/50 cursor-pointer select-none">
                            تأیید و گزارش
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div x-data="{ showDwnModal: false }" x-on:open-dwn-modal.window="showDwnModal = true"
             x-on:keydown.escape.window="showDwnModal = false">

            <!-- بک‌گراند تاریک -->
            <div x-show="showDwnModal" x-cloak
                 class="fixed inset-0 z-[120] flex items-center justify-center bg-black/30 backdrop-blur-[2px]"
                 x-transition.opacity.duration.300ms style="display:none">

                <!-- خود مودال -->
                <div x-show="showDwnModal" @click.outside="showDwnModal = false"
                     class="bg-gray-900 rounded-2xl overflow-hidden shadow-2xl w-full max-w-[74vh] md:max-w-xl
                    flex flex-col border border-gray-700/60 max-h-[74vh] md:max-h-[80vh] "
                     x-transition.scale.duration.250ms style="max-height:80vh">

                    <!-- هدر -->
                    <div
                        class="px-6 py-4 border-b border-gray-700/60 sticky top-0 bg-gray-900 z-10 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-100">
                            انتخاب کیفیت برای دانلود
                        </h3>

                        <button @click="showDwnModal = false"
                                class="p-1 rounded-md bg-gray-800 hover:bg-gray-700 text-gray-300 hover:text-white transition cursor-pointer">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- محتوا با اسکرول -->
                    <div class="px-6 py-5 overflow-y-auto" style="max-height:calc(80vh - 120px)">

                        {{-- لودینگ --}}
                        @if ($isLoadingLinks)
                            <div class="flex flex-col items-center justify-center py-14">
                                <div
                                    class="spinner w-16 h-16 border-t-4 border-red-500 border-4 rounded-full animate-spin">
                                </div>
                                <p class="mt-5 text-gray-300 font-medium animate-pulse">
                                    در حال دریافت لینک‌ها...
                                </p>
                            </div>

                            {{-- وقتی لینک هست --}}
                        @elseif($itemLink && $itemLink->count())
                            <div class="space-y-3">
                                @foreach ($itemLink as $link)
                                    <button onclick="window.open('{{ $link->file_url }}', '_blank')"
                                            class="w-full bg-gray-800 hover:bg-gray-750 border-[1.4px] border-gray-700
                                       hover:border-indigo-600 rounded-xl p-4
                                       flex justify-between items-center
                                       transition-all duration-300 group shadow-sm cursor-pointer">

                                        <div class="flex flex-row items-center gap-x-2">
                                            <div class="flex gap-2">
                                                @if ($link->is_dub)
                                                    <span
                                                        class="text-xs bg-green-500/15 text-green-400 px-2 py-1 rounded-full">
                                                        دوبله
                                                    </span>
                                                @endif

                                                @if ($link->is_sub)
                                                    <span
                                                        class="text-xs bg-blue-500/15 text-blue-400 px-2 py-1 rounded-full">
                                                        زیرنویس
                                                    </span>
                                                @endif
                                            </div>
                                            <p
                                                class="text-white font-bold text-base group-hover:text-red-400 transition">
                                                {{ $link->quality }}
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-3">
                                            @if ($link->file_size)
                                                <span class="text-xs bg-gray-900 px-3 py-1.5 rounded-lg text-gray-300">
                                                    {{ round($link->file_size) }} MB
                                                </span>
                                            @endif

                                            {{-- <svg class="w-5 h-5 text-gray-400 group-hover:text-red-500 transition"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg> --}}
                                        </div>

                                    </button>
                                @endforeach
                                @if($mediaExtraLink && $mediaExtraLink->count())
                                    <h6>فایل های جدا</h6>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                                        @foreach ($mediaExtraLink as $mediaLink)
                                            <button onclick="downloadFile('{{ $mediaLink->file_url }}')"
                                                    class="w-full bg-gray-800 hover:bg-gray-750 border-[1.4px] border-gray-700
                                       hover:border-indigo-600 rounded-xl p-4
                                       flex justify-between items-center
                                       transition-all duration-300 group shadow-sm cursor-pointer">

                                                <div class="flex flex-row items-center gap-x-2">
                                                    <div class="flex gap-2">
                                                        @if ($mediaLink->type == 'dub')
                                                            <span
                                                                class="text-xs bg-green-500/15 text-green-400 px-2 py-1 rounded-full">
                                                        دوبله
                                                    </span>
                                                        @else
                                                            <span
                                                                class="text-xs bg-blue-500/15 text-blue-400 px-2 py-1 rounded-full">
                                                        زیرنویس
                                                    </span>
                                                        @endif

                                                        {{--                                                    @if ($mediaLink->is_sub)--}}
                                                        {{--                                                        <span--}}
                                                        {{--                                                            class="text-xs bg-blue-500/15 text-blue-400 px-2 py-1 rounded-full">--}}
                                                        {{--                                                        زیرنویس--}}
                                                        {{--                                                    </span>--}}
                                                        {{--                                                    @endif--}}
                                                    </div>
                                                    <p
                                                        class="text-white font-bold text-base line-clamp-1 group-hover:text-red-400 transition">
                                                        {{ $mediaLink->title }}
                                                    </p>
                                                </div>

                                                <div class="flex items-center gap-3">
                                                    {{--                                                @if ($mediaLink->file_size)--}}
                                                    {{--                                                    <span--}}
                                                    {{--                                                        class="text-xs bg-gray-900 px-3 py-1.5 rounded-lg text-gray-300">--}}
                                                    {{--                                                    {{ round($mediaLink->file_size) }} MB--}}
                                                    {{--                                                </span>--}}
                                                    {{--                                                @endif--}}

                                                    {{-- <svg class="w-5 h-5 text-gray-400 group-hover:text-red-500 transition"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                    </svg> --}}
                                                </div>

                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            {{-- وقتی لینک نیست --}}
                        @else
                            <div class="text-center py-3">
                                <div
                                    class="w-16 h-16 bg-gray-800 rounded-full mx-auto flex items-center justify-center mb-4">
                                    ⬇️
                                </div>
                                <p class="text-gray-300 font-bold mb-2">
                                    هیچ لینکی پیدا نشد
                                </p>
                                <p class="text-gray-400 text-sm">
                                    اگر تازه لینک اضافه شده دوباره تلاش کنید
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- فوتر -->
                    <div
                        class="px-6 py-3 text-center text-xs text-gray-400 border-t border-gray-700/60 sticky bottom-0 bg-gray-900">
                        ⚠ لینک‌ها مستقیم باز می‌شوند
                    </div>

                </div>
            </div>
        </div>
        <script>
            function downloadFile(url) {
                // اگر فایل زیرنویس هست
                if (url.match(/\.(vtt|srt|ass|ssa)$/i)) {
                    // ایجاد یک لینک مخفی برای دانلود
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = url.split('/').pop();
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                } else {
                    // سایر فایل‌ها به صورت معمولی باز شوند
                    window.open(url, '_blank');
                }
            }
        </script>



        {{-- بخش مودال علاقه‌مندی‌ها --}}
        <div
            x-data="{
        show: false,
        activeTab: '{{ $activeFavoriteTab }}',
        newListName: '{{ $newListName }}',

        init() {
            // همگام‌سازی با کامپوننت لایووایر
            this.$watch('activeTab', (value) => {
                @this.setActiveTab(value);
            });

            // همگام‌سازی input با کامپوننت
            this.$watch('newListName', (value) => {
                @this.set('newListName', value);
            });

            // گوش دادن به event ایجاد لیست
            this.$wire.$on('list-created', () => {
                // بازگشت به تب همه لیست‌ها
                this.activeTab = 'allLists';
                // ریست فیلد
                this.newListName = '';
                // اسکرول به بالای تب
                this.scrollToActiveTab();
            });
        },

        scrollToActiveTab() {
            if (window.innerWidth < 768) {
                setTimeout(() => {
                    const activeButton = this.$el.querySelector('[data-fav-tab-active=\'true\']');
                    if (activeButton) {
                        const nav = this.$el.querySelector('#fav-modal-tabs');
                        const container = nav.querySelector('div');
                        const buttonWidth = activeButton.offsetWidth;
                        const containerWidth = container.offsetWidth;
                        const buttonLeft = activeButton.offsetLeft;
                        const scrollPosition = buttonLeft - (containerWidth / 2) + (buttonWidth / 2);

                        nav.scrollTo({
                            left: scrollPosition,
                            behavior: 'smooth'
                        });
                    }
                }, 150);
            }
        },

        // تابع جدید برای بازگشت به تب همه لیست‌ها
        switchToAllLists() {
            this.activeTab = 'allLists';
            // اطلاع به Livewire
            @this.setActiveTab('allLists');
        }
    }"
            x-on:open-favorite-modal.window="show = true; $nextTick(() => {
        // تنظیم تب بر اساس وضعیت کامپوننت
        activeTab = '{{ $activeFavoriteTab }}';
        scrollToActiveTab();
    })"
            x-on:keydown.escape.window="show = false"
            x-init="init()">

            <!-- بک‌گراند تاریک -->
            <div x-show="show" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-[2px]"
                 x-transition.opacity.duration.300ms style="display:none">

                <!-- خود مودال -->
                <div x-show="show" @click.outside="show = false"
                     class="bg-gray-900 rounded-2xl overflow-hidden shadow-2xl w-full max-w-[74vh] md:max-w-lg
                    flex flex-col border border-gray-700/60 max-h-[74vh] md:max-h-[80vh]"
                     x-transition.scale.duration.250ms style="max-height:80vh">

                    <!-- هدر -->
                    <div class="px-6 py-4 sticky top-0 bg-gray-900 z-10 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-100 select-none">
                            ذخیره در لیست علاقه‌مندی‌ها
                        </h3>
                        <button @click="show = false"
                                class="p-1 rounded-md bg-gray-800 hover:bg-gray-700 text-gray-300 hover:text-white transition cursor-pointer">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- تب‌های بالا -->
                    <div class="flex justify-center pb-1.5 border-b border-gray-700/60 bg-gray-900 sticky z-10">
                        <div class="relative">
                            <nav id="fav-modal-tabs" class="flex py-0.5 px-[3px] items-center rounded-lg overflow-x-auto bg-gray-600 w-fit scrollbar-hide scroll-smooth relative">
                                <div class="flex min-w-max gap-x-2">
                                    <!-- تب همه لیست‌ها -->
                                    <button
                                        @click="activeTab = 'allLists'; scrollToActiveTab()"
                                        :data-fav-tab-active="activeTab === 'allLists'"
                                        class="flex-shrink-0 flex items-center px-4 py-2.5 transition-all duration-300 rounded-lg whitespace-nowrap group relative cursor-pointer select-none"
                                        :class="{
                                    'text-blue-400 font-bold bg-gray-800': activeTab === 'allLists',
                                    'text-gray-300 hover:text-white hover:bg-gray-800/40': activeTab !== 'allLists'
                                }">
                                        <span class="text-sm font-medium select-none">همه لیست‌ها</span>
                                        <span x-show="activeTab === 'allLists'"
                                              class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-8 h-0.5 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full"
                                              x-transition:enter="transition ease-out duration-300"
                                              x-transition:enter-start="scale-x-0"
                                              x-transition:enter-end="scale-x-100"></span>
                                    </button>

                                    <!-- تب لیست جدید -->
                                    <button
                                        @click="activeTab = 'newList'; scrollToActiveTab()"
                                        :data-fav-tab-active="activeTab === 'newList'"
                                        class="flex-shrink-0 flex items-center px-4 py-2.5 transition-all duration-300 rounded-lg whitespace-nowrap group relative cursor-pointer select-none"
                                        :class="{
                                    'text-green-400 font-bold bg-gray-800': activeTab === 'newList',
                                    'text-gray-300 hover:text-white hover:bg-gray-800/40': activeTab !== 'newList'
                                }">
                                        <svg class="w-4 h-4 ml-1.5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        <span class="text-sm font-medium select-none">لیست جدید</span>
                                        <span x-show="activeTab === 'newList'"
                                              class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-8 h-0.5 bg-gradient-to-r from-green-500 to-green-600 rounded-full"
                                              x-transition:enter="transition ease-out duration-300"
                                              x-transition:enter-start="scale-x-0"
                                              x-transition:enter-end="scale-x-100"></span>
                                    </button>
                                </div>
                            </nav>
                        </div>
                    </div>

                    <!-- محتوای تب‌ها -->
                    <div class="px-6 pt-[6px] pb-2 sm:pt-5 sm:pb-5 overflow-y-auto flex-1" style="max-height:calc(80vh - 165px)">
                        <!-- تب همه لیست‌ها -->
                        <div x-show="activeTab === 'allLists'" x-transition:enter.duration.300ms>
                            @auth
                                @if($this->favoriteLists->count() > 0)
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                        @foreach($this->favoriteLists as $list)
                                            @php
                                                $isInList = $this->isInList($list->id);
                                            @endphp
                                            <div
                                                wire:click="toggleList({{ $list->id }})"
                                                class="group py-3 px-2 rounded-xl flex flex-col items-center cursor-pointer w-full transition-all duration-300 {{ $isInList ? 'bg-indigo-900/30 border-2 border-indigo-500' : 'bg-gray-800 hover:bg-gray-700' }}"
                                                title="{{ $isInList ? 'حذف از لیست' : 'افزودن به لیست' }}">
                                                <div class="flex flex-col items-center gap-1.5">
                                                    <div class="grid grid-cols-2 gap-1">
                                                        @foreach($list->limitedItems as $item)
                                                            @php
                                                                $imageUrl = 'https://via.placeholder.com/80x120/1f2937/d1d5db?text=No+Image';
                                                                if ($item->item_type === 'movie' && $item->movie) {
                                                                    $imageUrl = $item->movie->primaryMedia->first()->url ?? $imageUrl;
                                                                } elseif ($item->item_type === 'series' && $item->series) {
                                                                    $imageUrl = $item->series->primaryMedia->first()->url ?? $imageUrl;
                                                                }
                                                            @endphp
                                                            <img src="{{ $imageUrl }}"
                                                                 class="w-12 h-16 object-cover rounded-md"
                                                                 title="{{ $item->item_type === 'movie' ? ($item->movie->title ?? '') : ($item->series->title ?? '') }}">
                                                        @endforeach
                                                        @for($i = $list->limitedItems->count(); $i < 4; $i++)
                                                            <div class="w-12 h-16 transition-all duration-300 rounded-md {{ $isInList ? 'bg-gray-600 group-hover:bg-gray-600' : 'bg-gray-700 group-hover:bg-gray-800' }}"></div>
                                                        @endfor
                                                    </div>
                                                    <div class="grid flex-col items-center gap-1 w-full px-1">
                                                        <div class="text-white font-semibold text-sm text-center truncate w-full select-none">
                                                            {{ $list->name }}
                                                        </div>
                                                        <div class="flex items-center justify-center w-full text-xs text-gray-400 select-none">
                                                            <span>{{ $list->items_count ?? $list->items->count() }} آیتم</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-10 flex flex-col items-center justify-center h-full">
                                        <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                            <span class="text-2xl select-none">📋</span>
                                        </div>
                                        <h4 class="text-lg font-bold text-gray-100 mb-2 select-none">لیست علاقه‌مندی‌ای ندارید</h4>
                                        <p class="text-gray-400 text-sm mb-4 select-none">
                                            برای شروع یک لیست جدید ایجاد کنید
                                        </p>
                                        <button @click="activeTab = 'newList'"
                                                class="text-blue-400 hover:text-blue-300 text-sm select-none cursor-pointer">
                                            ساخت لیست جدید →
                                        </button>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-10 flex flex-col items-center justify-center h-full">
                                    <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                        <span class="text-2xl select-none">🔒</span>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-100 mb-2 select-none">ورود به حساب کاربری</h4>
                                    <p class="text-gray-400 text-sm mb-4 select-none">
                                        برای استفاده از لیست‌های علاقه‌مندی، ابتدا وارد شوید
                                    </p>
                                    <a href="{{ route('login') }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition duration-300 select-none">
                                        ورود / ثبت‌نام
                                    </a>
                                </div>
                            @endauth
                        </div>

                        <!-- تب لیست جدید -->
                        <div x-show="activeTab === 'newList'" x-transition:enter.duration.300ms>
                            <div class="max-w-md mx-auto pt-0">
                                <div class="mb-0 sm:mb-6">
                                    <h4 class="text-lg font-bold text-gray-100 mb-0.5 select-none">ایجاد لیست جدید</h4>
                                    <p class="text-gray-400 text-sm mb-4 select-none">
                                        یک نام دلخواه برای لیست علاقه‌مندی‌های خود انتخاب کنید
                                    </p>
                                </div>

                                <form wire:submit.prevent="createList" class="">
                                    <div class="mb-3 sm:mb-4">
                                        <label for="listName" class="hidden sm:block text-sm font-medium text-gray-300 mb-2 select-none">
                                            نام لیست
                                        </label>
                                        <input type="text"
                                               id="listName"
                                               wire:model="newListName"
                                               x-model="newListName"
                                               class="w-full px-2 py-2.5 text-xs bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300"
                                               placeholder="مثال: فیلم‌های اکشن مورد علاقه"
                                               maxlength="50"
                                               required>
                                        @error('newListName')
                                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="pt-0 flex gap-3">
                                        <button type="button"
                                                @click="switchToAllLists"
                                                class="w-1/2 px-2.5 py-2 text-sm bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg transition duration-300 cursor-pointer select-none">
                                            بازگشت
                                        </button>
                                        <button type="submit"
                                                wire:loading.attr="disabled"
                                                :disabled="!newListName.trim()"
                                                class="w-1/2 px-2.5 py-2 text-sm bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white rounded-lg transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer select-none">
                                            <span wire:loading.remove wire:target="createList">ایجاد لیست</span>
                                            <span wire:loading wire:target="createList">
                                        <svg class="animate-spin h-5 w-5 mx-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- فوتر -->
                    <div class="px-6 py-3 text-center text-xs text-gray-400 border-t border-gray-700/60 sticky bottom-0 bg-gray-900">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"
                                      clip-rule="evenodd"></path>
                            </svg>
                            <span class="select-none">
                        <span x-show="activeTab === 'allLists'">روی هر لیست کلیک کنید تا افزوده/حذف شود ( ممکن است چند ثانیه طول بکشد )</span>
                        <span x-show="activeTab === 'newList'">نام دلخواه برای لیست جدید وارد کنید</span>
                    </span>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                /* استایل برای اسکرول‌بار مخفی */
                .scrollbar-hide {
                    -ms-overflow-style: none;
                    scrollbar-width: none;
                }
                .scrollbar-hide::-webkit-scrollbar {
                    display: none;
                }
            </style>
        </div>


        <!-- مودال عوامل و بازیگران -->
        <div x-data="{
            showCastModal: false,
            activeCastTab: 'mainActors',
            isMobile: window.innerWidth < 768,
            castTabs: [{
                    id: 'mainActors',
                    title: 'نقش‌های اصلی',
                    icon: '⭐',
                    hasData: {{ $item->mainActors?->count() > 0 ? 'true' : 'false' }}
                },
                {
                    id: 'secondaryActors',
                    title: 'نقش‌های مکمل',
                    icon: '🌟',
                    hasData: {{ $item->secondaryActors?->count() > 0 ? 'true' : 'false' }}
                },
                {
                    id: 'directors',
                    title: 'کارگردان‌ها',
                    icon: '🎬',
                    hasData: {{ $item->directors?->count() > 0 ? 'true' : 'false' }}
                },
                {
                    id: 'authors',
                    title: 'نویسندگان',
                    icon: '✍️',
                    hasData: {{ $item->authors?->count() > 0 ? 'true' : 'false' }}
                },
                {
                    id: 'doublers',
                    title: 'دوبلورها',
                    icon: '🎤',
                    hasData: {{ $item->doublers?->count() > 0 ? 'true' : 'false' }}
                },
            ],
            scrollToActiveCastTab() {
                if (this.isMobile) {
                    setTimeout(() => {
                        const activeButton = this.$el.querySelector('[data-cast-tab-active=\'true\']');
                        if (activeButton) {
                            const nav = this.$el.querySelector('#cast-modal-tabs');
                            const container = nav.querySelector('div'); // دیو داخلی
                            const buttonWidth = activeButton.offsetWidth;
                            const containerWidth = container.offsetWidth;
                            const buttonLeft = activeButton.offsetLeft;

                            // محاسبه offset برای وسط صفحه
                            const scrollPosition = buttonLeft - (containerWidth / 2) + (buttonWidth / 2);

                            nav.scrollTo({
                                left: scrollPosition,
                                behavior: 'smooth'
                            });
                        }
                    }, 150);
                }
            },
            checkMobile() {
                this.isMobile = window.innerWidth < 768;
            },
            // تابع جدید برای بررسی و تنظیم تب فعال
            initCastModal() {
                this.checkMobile();
                // بررسی وجود داده برای هر تب و تنظیم تب اولی که داده دارد
                const tabsWithData = this.castTabs.filter(tab => {
                    const count = this.getTabCount(tab.id);
                    return count > 0;
                });

                if (tabsWithData.length > 0 && !tabsWithData.some(tab => tab.id === this.activeCastTab)) {
                    this.activeCastTab = tabsWithData[0].id;
                }
                this.scrollToActiveCastTab();
            },
            // تابع کمکی برای دریافت تعداد آیتم‌ها
            getTabCount(tabId) {
                switch (tabId) {
                    case 'mainActors':
                        return {{ $item->mainActors?->count() }};
                    case 'secondaryActors':
                        return {{ $item->secondaryActors?->count() }};
                    case 'directors':
                        return {{ $item->directors?->count() }};
                    case 'authors':
                        return {{ $item->authors?->count() }};
                    case 'doublers':
                        return {{ $item->doublers?->count() }};
                    default:
                        return 0;
                }
            }
        }"
             x-on:open-cast-modal.window="showCastModal = true; $nextTick(() => initCastModal())"
             x-on:keydown.escape.window="showCastModal = false" x-init="checkMobile();
            window.addEventListener('resize', () => checkMobile())" x-init="checkMobile();
            let resizeTimer;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    checkMobile();
                    if (showCastModal) {
                        scrollToActiveCastTab();
                    }
                }, 250);
            });
            // اگر مودال باز است، اسکرول را اعمال کن
            $watch('showCastModal', (value) => {
                if (value) {
                    $nextTick(() => {
                        initCastModal();
                    });
                }
            });">
            <div x-show="showCastModal" x-cloak x-transition.opacity.duration.300ms
                 class="fixed inset-0 z-[110] p-4 flex items-center justify-center bg-black/80" style="display: none;">

                <div x-show="showCastModal" x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                     class="bg-gray-900 rounded-2xl shadow-2xl max-w-4xl w-full max-h-[85vh] flex flex-col overflow-hidden"
                     @click.outside="showCastModal = false">

                    {{-- هدر مودال --}}
                    <div class="sticky top-0 z-10 bg-gray-900 border-b border-gray-800 p-4 md:p-6">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <h3
                                    class="text-xl md:text-2xl font-bold text-white flex items-center gap-3 select-none">
                                    <span class="text-2xl md:text-3xl select-none">🎭</span>
                                    عوامل {{ $item->title }}
                                </h3>
                                <p class="text-gray-400 mt-1 text-sm hidden sm:block select-none">تمامی بازیگران،
                                    کارگردان‌ها و
                                    عوامل تولید</p>
                            </div>
                            <button @click="showCastModal = false"
                                    class="text-gray-400 hover:text-white bg-gray-800 p-2 rounded-lg transition duration-200 cursor-pointer hover:bg-gray-700">
                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        {{-- تب‌های داخلی مودال --}}
                        {{-- تب‌های داخلی مودال --}}
                        <div class="relative">
                            <nav id="cast-modal-tabs"
                                 class="flex items-center overflow-x-auto scrollbar-hide scroll-smooth bg-gray-800 rounded-lg p-1.5 relative"
                                 style="scrollbar-width: none; -ms-overflow-style: none;">
                                <div class="flex min-w-max gap-x-2 relative">
                                    <template x-for="tab in castTabs.filter(t => t.hasData)" :key="tab.id">
                                        <button
                                            @click="activeCastTab = tab.id; $nextTick(() => scrollToActiveCastTab())"
                                            :data-cast-tab-active="activeCastTab === tab.id ? 'true' : 'false'"
                                            class="flex-shrink-0 flex items-center px-2.5 md:px-2.5 py-2 md:py-2.5 transition-all duration-300 rounded-lg whitespace-nowrap group relative cursor-pointer select-none"
                                            :class="{
                                                'text-red-400 font-bold bg-gray-900 shadow-lg': activeCastTab === tab
                                                    .id,
                                                'border-transparent text-gray-400 hover:text-white hover:bg-gray-900/40': activeCastTab !==
                                                    tab.id,
                                                'opacity-50 cursor-not-allowed': !tab.hasData
                                            }"
                                            :disabled="!tab.hasData">
                                            {{-- آیکون --}}
                                            {{--                                            <span class="text-base md:text-lg ml-1 md:ml-2" x-text="tab.icon"></span> --}}

                                            {{-- عنوان --}}
                                            <span class="text-xs md:text-sm font-medium mr-1 select-none"
                                                  x-text="tab.title"></span>

                                            {{-- تعداد --}}
                                            {{--                                            <span class="text-xs bg-gray-700 px-1.5 py-0.5 rounded-full mr-1" --}}
                                            {{--                                                  x-text="getTabCount(tab.id)"></span> --}}

                                            {{-- نشانگر فعال --}}
                                            <span x-show="activeCastTab === tab.id"
                                                  class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-6 md:w-8 h-0.5 bg-gradient-to-r from-red-500 to-red-600 rounded-full"
                                                  x-transition:enter="transition ease-out duration-300"
                                                  x-transition:enter-start="scale-x-0"
                                                  x-transition:enter-end="scale-x-100"></span>
                                        </button>
                                    </template>
                                </div>
                            </nav>

                            {{-- گرادیان‌های کناری برای موبایل --}}
                            {{--                            <div x-show="isMobile" class="absolute top-0 right-0 w-8 h-full bg-gradient-to-l from-gray-900 via-gray-900/80 to-transparent pointer-events-none"></div> --}}
                            {{--                            <div x-show="isMobile" class="absolute top-0 left-0 w-8 h-full bg-gradient-to-r from-gray-900 via-gray-900/80 to-transparent pointer-events-none"></div> --}}
                        </div>
                    </div>

                    {{-- محتوای مودال با اسکرول عمودی --}}
                    <div class="flex-1 overflow-y-auto p-4 md:p-6">
                        {{-- تب بازیگران اصلی --}}
                        <div x-show="activeCastTab === 'mainActors'" x-transition:enter.duration.300ms
                             class="space-y-6">
                            @if ($item->mainActors?->count() > 0)
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="text-lg font-bold text-white select-none">بازیگران نقش اصلی</h4>
                                    <span class="text-sm text-gray-400 select-none">{{ $item->mainActors->count() }}
                                        نفر</span>
                                </div>
                                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4">
                                    @foreach ($item->mainActors as $actor)
                                        <div
                                            class="flex flex-col items-center gap-1 text-center group hover:scale-105 transition duration-500 border-[1.4px] border-gray-700 rounded-lg cursor-pointer py-1.5">
                                            <div class="relative">
                                                @if ($actor->file_url)
                                                    <img src="{{ $actor->file_url }}" alt="{{ $actor->name_fa }}"
                                                         class="w-[75px] h-[75] sm:w-[110px] sm:h-[110px] object-cover rounded-full">
                                                @else
                                                    <div
                                                        class="w-full h-40 md:h-48 bg-gradient-to-br from-red-900/30 to-gray-900 flex items-center justify-center rounded-xl">
                                                        <span class="text-4xl">👤</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <h4 class="font-bold sm:text-base md:text-lg select-none">
                                                {{ $actor->name_fa }}</h4>
                                            @if ($actor->e_name)
                                                <p dir="ltr"
                                                   class="text-[11px] sm:text-xs text-gray-400 line-clamp-1 select-none">
                                                    {{ $actor->e_name }}</p>
                                            @endif
                                            <div class="">
                                                <span
                                                    class="inline-block bg-red-500/20 text-red-400 text-[10px] sm:text-xs px-3 py-1 rounded-full select-none">
                                                    نقش اصلی
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-800/30 rounded-xl">
                                    <div class="text-4xl mb-4 select-none">😔</div>
                                    <p class="text-gray-400 text-lg select-none">بازیگر اصلی برای
                                        این {{ $type === 'movie' ? 'فیلم' : 'سریال' }} ثبت نشده است</p>
                                </div>
                            @endif
                        </div>

                        {{-- تب بازیگران مکمل --}}
                        <div x-show="activeCastTab === 'secondaryActors'" x-transition:enter.duration.300ms
                             class="space-y-6">
                            @if ($item->secondaryActors?->count() > 0)
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="text-lg font-bold text-white select-none">بازیگران نقش مکمل</h4>
                                    <span
                                        class="text-sm text-gray-400 select-none">{{ $item->secondaryActors->count() }}
                                        نفر</span>
                                </div>
                                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4">
                                    @foreach ($item->secondaryActors as $actor)
                                        <div
                                            class="flex flex-col items-center gap-1 text-center group hover:scale-105 transition duration-500 border-[1.4px] border-gray-700 rounded-lg cursor-pointer py-1.5">
                                            <div class="relative">
                                                @if ($actor->file_url)
                                                    <img src="{{ $actor->file_url }}" alt="{{ $actor->name_fa }}"
                                                         class="w-[75px] h-[75] sm:w-[110px] sm:h-[110px] object-cover rounded-full">
                                                @else
                                                    <div
                                                        class="w-full h-40 md:h-48 bg-gradient-to-br from-blue-900/30 to-gray-900 flex items-center justify-center rounded-xl">
                                                        <span class="text-4xl">👤</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <h4 class="font-bold text-base md:text-lg select-none">
                                                {{ $actor->name_fa }}</h4>
                                            @if ($actor->e_name)
                                                <p
                                                    class="text-[11px] sm:text-xs text-gray-400 line-clamp-1 select-none">
                                                    {{ $actor->e_name }}</p>
                                            @endif
                                            <div class="">
                                                <span
                                                    class="inline-block bg-red-500/20 text-red-400 text-[10px] sm:text-xs px-3 py-1 rounded-full select-none">
                                                    نقش مکمل
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-800/30 rounded-xl">
                                    <div class="text-4xl mb-4 select-none">🎭</div>
                                    <p class="text-gray-400 text-lg select-none">بازیگر مکمل برای
                                        این {{ $type === 'movie' ? 'فیلم' : 'سریال' }} ثبت نشده است</p>
                                </div>
                            @endif
                        </div>

                        {{-- تب کارگردان‌ها --}}
                        <div x-show="activeCastTab === 'directors'" x-transition:enter.duration.300ms
                             class="space-y-6">
                            @if ($item->directors?->count() > 0)
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="text-lg font-bold text-white select-none">کارگردان‌ها</h4>
                                    <span class="text-sm text-gray-400 select-none">{{ $item->directors->count() }}
                                        نفر</span>
                                </div>
                                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4">
                                    @foreach ($item->directors as $director)
                                        <div
                                            class="flex flex-col items-center gap-1 text-center group hover:scale-105 transition duration-500 border-[1.4px] border-gray-700 rounded-lg cursor-pointer py-1.5">
                                            <div class="relative">
                                                @if ($director->file_url)
                                                    <img src="{{ $director->file_url }}"
                                                         alt="{{ $director->name_fa }}"
                                                         class="w-[75px] h-[75] sm:w-[110px] sm:h-[110px] object-cover rounded-full">
                                                @else
                                                    <div
                                                        class="w-full h-40 md:h-48 bg-gradient-to-br from-purple-900/30 to-gray-900 flex items-center justify-center rounded-xl">
                                                        <span class="text-4xl">🎬</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <h4 class="font-bold text-base md:text-lg select-none">
                                                {{ $director->name_fa }}</h4>
                                            @if ($director->e_name)
                                                <p
                                                    class="text-[11px] sm:text-xs text-gray-400 line-clamp-1 select-none">
                                                    {{ $director->e_name }}</p>
                                            @endif
                                            <div class="">
                                                <span
                                                    class="inline-block bg-purple-500/20 text-purple-400 text-[10px] sm:text-xs px-3 py-1 rounded-full select-none">
                                                    کارگردان
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-800/30 rounded-xl">
                                    <div class="text-4xl mb-4 select-none">📽️</div>
                                    <p class="text-gray-400 text-lg select-none">کارگردان برای
                                        این {{ $type === 'movie' ? 'فیلم' : 'سریال' }} ثبت نشده است</p>
                                </div>
                            @endif
                        </div>

                        {{-- تب نویسندگان --}}
                        <div x-show="activeCastTab === 'authors'" x-transition:enter.duration.300ms class="space-y-6">
                            @if ($item->authors?->count() > 0)
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="text-lg font-bold text-white select-none">نویسندگان</h4>
                                    <span class="text-sm text-gray-400 select-none">{{ $item->authors->count() }}
                                        نفر</span>
                                </div>
                                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4">
                                    @foreach ($item->authors as $author)
                                        <div
                                            class="flex flex-col items-center gap-1 text-center group hover:scale-105 transition duration-500 border-[1.4px] border-gray-700 rounded-lg cursor-pointer py-1.5">
                                            <div class="relative">
                                                @if ($author->file_url)
                                                    <img src="{{ $author->file_url }}" alt="{{ $author->name_fa }}"
                                                         class="w-[75px] h-[75] sm:w-[110px] sm:h-[110px] object-cover rounded-full">
                                                @else
                                                    <div
                                                        class="w-full h-40 md:h-48 bg-gradient-to-br from-green-900/30 to-gray-900 flex items-center justify-center rounded-xl">
                                                        <span class="text-4xl select-none">✍️</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <h4 class="font-bold text-base md:text-lg select-none">
                                                {{ $author->name_fa }}</h4>
                                            @if ($author->e_name)
                                                <p
                                                    class="text-[11px] sm:text-xs text-gray-400 line-clamp-1 select-none">
                                                    {{ $author->e_name }}</p>
                                            @endif
                                            <div class="">
                                                <span
                                                    class="inline-block bg-green-500/20 text-green-400 text-[10px] sm:text-xs px-3 py-1 rounded-full select-none">
                                                    نویسنده
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-800/30 rounded-xl">
                                    <div class="text-4xl mb-4 select-none">📝</div>
                                    <p class="text-gray-400 text-lg select-none">نویسنده برای
                                        این {{ $type === 'movie' ? 'فیلم' : 'سریال' }} ثبت نشده است</p>
                                </div>
                            @endif
                        </div>

                        {{-- تب دوبلورها --}}
                        <div x-show="activeCastTab === 'doublers'" x-transition:enter.duration.300ms
                             class="space-y-6">
                            @if ($item->doublers?->count() > 0)
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="text-lg font-bold text-white select-none">دوبلورها</h4>
                                    <span class="text-sm text-gray-400 select-none">{{ $item->doublers->count() }}
                                        نفر</span>
                                </div>
                                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4">
                                    @foreach ($item->doublers as $doubler)
                                        <div
                                            class="flex flex-col items-center gap-1 text-center group hover:scale-105 transition duration-500 border-[1.4px] border-gray-700 rounded-lg cursor-pointer py-1.5">
                                            <div class="relative">
                                                @if ($doubler->file_url)
                                                    <img src="{{ $doubler->file_url }}"
                                                         alt="{{ $doubler->name_fa }}"
                                                         class="w-[75px] h-[75] sm:w-[110px] sm:h-[110px] object-cover rounded-full">
                                                @else
                                                    <div
                                                        class="w-full h-40 md:h-48 bg-gradient-to-br from-yellow-900/30 to-gray-900 flex items-center justify-center rounded-xl">
                                                        <span class="text-4xl select-none">🎤</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <h4 class="font-bold text-base md:text-lg select-none">
                                                {{ $doubler->name_fa }}</h4>
                                            @if ($doubler->e_name)
                                                <p
                                                    class="text-[11px] sm:text-xs text-gray-400 line-clamp-1 select-none">
                                                    {{ $doubler->e_name }}</p>
                                            @endif
                                            <div class="">
                                                <span
                                                    class="inline-block bg-yellow-500/20 text-yellow-400 text-[10px] sm:text-xs px-3 py-1 rounded-full select-none">
                                                    دوبلور
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-800/30 rounded-xl">
                                    <div class="text-4xl mb-4 select-none">🔇</div>
                                    <p class="text-gray-400 text-lg select-none">دوبلور برای
                                        این {{ $type === 'movie' ? 'فیلم' : 'سریال' }} ثبت نشده است</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- فوتر مودال --}}
                    <div class="sticky bottom-0 bg-gray-900 border-t border-gray-800 p-4 hidden">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-400 select-none">
                                <span x-text="castTabs.find(t => t.id === activeCastTab)?.title"></span>
                                <span class="mx-2">•</span>
                                <span x-text="getTabCount(activeCastTab)"></span> نفر
                            </div>
                            <button @click="showCastModal = false"
                                    class="px-5 py-2 bg-gray-800 hover:bg-gray-700 rounded-lg transition duration-300 text-sm select-none">
                                بستن
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function getTabCount(tabId) {
                    switch (tabId) {
                        case 'mainActors':
                            return {{ $item->mainActors?->count() }};
                        case 'secondaryActors':
                            return {{ $item->secondaryActors?->count() }};
                        case 'directors':
                            return {{ $item->directors?->count() }};
                        case 'authors':
                            return {{ $item->authors?->count() }};
                        case 'doublers':
                            return {{ $item->doublers?->count() }};
                        default:
                            return 0;
                    }
                }
            </script>
        </div>

        <script>
            function globalModal() {
                return {
                    showCommentModal: false,
                    showReplyModal: false,
                    showReportModal: false,
                    replyToUserName: '',
                    replyToCommentId: null,
                    reportToUserName: '', // اضافه کردن
                    reportToCommentId: null, // اضافه کردن
                    newComment: '',
                    replyContent: '',
                    isSpoiler: false,
                    replyIsSpoiler: false,

                    init() {
                        // باز کردن مودال‌ها
                        window.addEventListener('open-comment-modal', () => {
                            this.openCommentModal();
                        });

                        window.addEventListener('open-reply-modal', (event) => {
                            this.openReplyModal(event.detail.commentId, event.detail.userName);
                        });
                        window.addEventListener('open-report-modal', (event) => {
                            this.openReportModal(event.detail.commentId, event.detail.userName);
                        });

                        // واکنش به تغییر هر مودال
                        this.$watch('showCommentModal', () => this.handleBodyScroll());
                        this.$watch('showReplyModal', () => this.handleBodyScroll());
                        this.$watch('showReportModal', () => this.handleBodyScroll());
                    },

                    // مدیریت اسکرول فقط در این تابع انجام می‌شود
                    handleBodyScroll() {
                        const anyModalOpen = this.showCommentModal || this.showReplyModal || this.showReportModal;

                        if (anyModalOpen) {
                            this.disableBodyScroll();
                        } else {
                            this.enableBodyScroll();
                        }
                    },

                    disableBodyScroll() {
                        if (!document.body.classList.contains('modal-open')) {
                            const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;

                            document.body.classList.add('modal-open');
                            document.body.style.overflow = 'hidden';
                            document.body.style.paddingRight = `${scrollbarWidth}px`;
                        }
                    },

                    enableBodyScroll() {
                        // بعد از بسته شدن کامل مودال (انیمیشن)
                        setTimeout(() => {
                            document.body.classList.remove('modal-open');
                            document.body.style.overflow = '';
                            document.body.style.paddingRight = '';
                        }, 300);
                    },

                    // --- عملیات مودال‌ها ---

                    openCommentModal() {
                        this.showCommentModal = true;
                        this.newComment = '';
                        this.isSpoiler = false;
                    },

                    closeCommentModal() {
                        this.showCommentModal = false;
                    },

                    openReplyModal(commentId, userName) {
                        this.showReplyModal = true;
                        this.replyToCommentId = commentId;
                        this.replyToUserName = userName;
                        this.replyContent = '';
                        this.replyIsSpoiler = false;
                    },

                    closeReplyModal() {
                        this.showReplyModal = false;
                    },

                    openReportModal(commentId, userName) {
                        this.showReportModal = true;
                        this.reportToCommentId = commentId;
                        this.reportToUserName = userName;
                    },

                    closeReportModal() {
                        this.showReportModal = false;
                        this.reportToCommentId = null;
                        this.reportToUserName = '';
                    },

                    submitComment() {
                        if (this.newComment.trim().length >= 3) {
                            Livewire.dispatch('add-comment-from-modal', [
                                this.newComment,
                                this.isSpoiler
                            ]);
                            this.closeCommentModal();
                        }
                    },

                    submitReply() {
                        if (this.replyContent.trim().length >= 3) {
                            Livewire.dispatch('add-reply-from-modal', [
                                this.replyToCommentId,
                                this.replyContent,
                                this.replyIsSpoiler
                            ]);
                            this.closeReplyModal();
                        }
                    },

                    submitReport() {
                        if (this.reportToCommentId) {
                            // ارسال event به Livewire برای گزارش کامنت
                            Livewire.dispatch('confirm-report-comment', [this.reportToCommentId]);
                            this.closeReportModal();
                        }
                    },
                }
            }
        </script>
    </div>
</div>
