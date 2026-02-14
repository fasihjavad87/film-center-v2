<div>
    <!-- 🎬 ۲. بخش اصلی صفحه (Main Content) -->
    <main class=" mx-auto px-4">
        <!-- ⭐️⭐️⭐️ بخش Hero پویا: اسلایدر عمودی (راست) + باکس جزئیات (چپ) ⭐️⭐️⭐️ -->
        <section class="px-4 sm:px-8 pt-4 pb-0 relative mb-10">
            <div class="swiper hero-swiper-container rounded-2xl shadow-2xl overflow-hidden  md:aspect-[23/9]">
                <div class="swiper-wrapper">
                    @foreach($sliderOne as $item)
                        <div class="swiper-slide relative bg-gray-900">
                            <div class="slide-content flex flex-col md:flex-row items-center h-full p-4 md:p-8">
                                <div
                                    class="portrait-image-wrapper w-1/4 md:w-1/3 rounded-2xl overflow-hidden shadow-lg">
                                    <img src="{{ $item->primaryMedia->first()->url }}"
                                         class="w-full h-full object-cover" alt="{{ $item['english_title'] }}">
                                </div>
                                <!-- محتوای توضیحات -->
                                <div
                                    class="description-content md:w-2/3 text-center md:text-right mt-4 md:mt-0 md:pr-8 text-white">
                                    <div class="title-section w-full mb-2.5">
                                        <div class="flex flex-col md:flex-row md:items-baseline gap-2 md:gap-4 w-full">
                                            <!-- عنوان فارسی -->
                                            <div class="persian-title min-w-0">
                                                <h3 class="text-xl font-medium leading-tight md:text-[28px] truncate md:pr-2">
                                                    {{ $item->title }}
                                                </h3>
                                            </div>

                                            <!-- جداکننده -->
                                            <span
                                                class="text-gray-300 text-3xl hidden md:block flex-shrink-0 px-1">|</span>

                                            <!-- عنوان انگلیسی -->
                                            <div class="english-title flex-1 min-w-0 hidden md:block">
                                                <h4 class="text-xl sm:text-2xl text-yellow-400 font-semibold truncate">
                                                    {{ $item->e_name }}
                                                </h4>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- بخش جزئیات فیلم (فقط در دسکتاپ) -->
                                    <div class="hidden md:flex items-center flex-wrap gap-3 mb-6 text-lg font-medium">
                            <span class="bg-yellow-500 text-gray-900 px-3 py-1 rounded-full">
                                IMDB {{ $item->details->imdb_rating }}
                            </span>
                                        <span class="text-gray-300">|</span>
                                        {{ $item->categories->pluck('name')->implode(' ، ') }}
                                    </div>

                                    <p class="text-gray-300 text-sm sm:text-lg max-w-2xl md:line-clamp-2!  mb-6 hidden">
                                        {{ $item->description }}
                                    </p>

                                    <button
                                        class="w-max px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition duration-200 shadow-lg shadow-indigo-500/50">
                                        تماشا کنید
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="custom-button-slider-left" class="custom-button-slider -left-4">
                    <svg class="w-30 h-30 fill-transparent relative">
                        <use xlink:href="#icon-alt-arrow-left"></use>
                    </svg>
                </div>
                <div id="custom-button-slider-right" class="custom-button-slider -right-4">
                    <svg class="w-30 h-30 fill-transparent relative">
                        <use xlink:href="#icon-alt-arrow-right"></use>
                    </svg>
                </div>
                <!-- دکمه‌ها -->
                <div
                    class="swiper-button-next hidden! !text-black !bg-gray-200 !opacity-100 w-8 h-8 rounded-md left-4"></div>
                <div
                    class="swiper-button-prev hidden! !text-black !bg-gray-200 !opacity-100 w-8 h-8 rounded-md right-4"></div>
                <div class="swiper-pagination !relative mt-2"></div>
            </div>
        </section>

        @foreach($sections as $section)
            <div class="mb-10 relative bg-gray-800 pt-4 px-2.5 rounded-xl">
                {{-- عنوان هر بخش --}}
                <div class="flex justify-between items-center mb-4 bg-gray-900 py-3 px-2 rounded-lg">
                    <h2 class="text-lg md:text-2xl font-bold text-white flex items-center gap-3">
                        {{ $section['title'] }}
                    </h2>

                    <a href="{{ route('archive.index', ['section' => $section['id']]) }}"
                       class="group flex items-center gap-1 text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition-all">
                        <span class="relative pr-1 group-hover:pr-2 transition-all duration-300">
                            مشاهده همه
                        </span>
                        <svg
                            class="w-[20px] h-[20px] fill-indigo-400 group-hover:fill-indigo-300 transform group-hover:-translate-x-0.5 transition-all duration-300">
                            <use xlink:href="#icon-arrow-left"></use>
                        </svg>
                    </a>

                </div>


                {{-- دکمه‌های ناوبری --}}
                <button
                    class="swiper-next-{{ $section['id'] }}  left-2 custom-button-slider-original">
                    <svg class="w-[28px] h-[28px] fill-black">
                        <use xlink:href="#icon-alt-arrow-left"></use>
                    </svg>
                </button>

                <button
                    class="swiper-prev-{{ $section['id'] }}  right-2 custom-button-slider-original">
                    <svg class="w-[28px] h-[28px] fill-black">
                        <use xlink:href="#icon-alt-arrow-right"></use>
                    </svg>
                </button>

                {{-- اسلایدر --}}
                <div class="swiper section-swiper-{{ $section['id'] }} pb-4! ">
                    <div class="swiper-wrapper">
                        @foreach($section['items'] as $item)
                            @if($item instanceof \App\Models\Movies)
                                <a href="{{ route('movie.single' , ['imdbId' => $item->details->imdb_id, 'slug' => $item->slug] ) }}"
                                   class="swiper-slide group block rounded-xl overflow-hidden bg-gray-900 shadow-lg hover:shadow-2xl transition-all duration-300 border-[1.4px] border-gray-400 p-1.5 cursor-pointer">

                                    {{-- تصویر فیلم --}}
                                    <div class="relative overflow-hidden rounded-[10px]">
{{--                                        <img src="{{ $item->primaryMedia->first()->url ?? '/placeholder.jpg' }}"--}}
{{--                                             alt="{{ $item->title }}"--}}
{{--                                             class="w-full h-[194px] md:h-64 object-cover transition-transform duration-500 group-hover:scale-110">--}}
                                        <img src="{{ $item->primaryMedia->first()->url }}"
                                             class="w-full h-[194px] md:h-64 object-cover transition-transform duration-500 group-hover:scale-110"
                                             width="300"
                                             height="194"
                                             loading="lazy"
                                             decoding="async"
                                             alt="{{ $item->title }}"
                                             srcset="{{ $item->primaryMedia->first()->url }}?w=300 300w,
             {{ $item->primaryMedia->first()->url }}?w=600 600w"
                                             sizes="(max-width: 768px) 100vw, 300px">

                                        {{-- آیکون پلی در هاور --}}
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                            {{--                                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" class="w-12 h-12 drop-shadow-lg bg-indigo-700 fill-white rounded-full">--}}
                                            {{--                                            <path d="M8 5v14l11-7z"/>--}}
                                            {{--                                        </svg>--}}
                                            <span
                                                class="drop-shadow-lg bg-indigo-700 hover:bg-indigo-800 transition-colors fill-white rounded-full w-[50px] h-[50px] flex justify-center items-center">
                                        <svg class="w-[34px] h-[34px] pl-3px fill-transparent ">
                                            <use xlink:href="#icon-play"></use>
                                        </svg>
                                            </span>
                                        </div>

                                        {{-- امتیاز IMDb (نمایش در هاور) --}}
                                        <div class="absolute top-2 right-2 ">
                                            <div
                                                class="bg-black/60 text-white font-bold text-xs px-2 py-1 rounded-md shadow-md flex items-center gap-1">
                                                {{--                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-white">--}}
                                                {{--                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>--}}
                                                {{--                                            </svg>--}}
                                                <svg class="w-4 h-4 text-yellow-500 fill-transparent ">
                                                    <use xlink:href="#icon-star-bold"></use>
                                                </svg>
                                                <span class="pt-0.5">{{ $item->details->imdb_rating ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- توضیحات پایین کارت --}}
                                    <div class="pt-3 pb-1 px-1">
                                        <h3 class="text-white font-semibold text-sm truncate">{{ $item->title }}</h3>
                                    </div>
                                </a>
                            @endif

                            @if($item instanceof \App\Models\Series)
                                    <a href="{{ route('series.single' , ['imdbId' => $item->details->imdb_id, 'slug' => $item->slug] ) }}"
                                       class="swiper-slide group block rounded-xl overflow-hidden bg-gray-900 shadow-lg hover:shadow-2xl transition-all duration-300 border-[1.4px] border-gray-400 p-1.5 cursor-pointer">

                                        {{-- تصویر فیلم --}}
                                        <div class="relative overflow-hidden rounded-[10px]">
{{--                                            <img src="{{ $item->primaryMedia->first()->url ?? '/placeholder.jpg' }}"--}}
{{--                                                 alt="{{ $item->title }}"--}}
{{--                                                 class="w-full h-[194px] md:h-64 object-cover transition-transform duration-500 group-hover:scale-110">--}}
                                            <img src="{{ $item->primaryMedia->first()->url }}"
                                                 class="w-full h-[194px] md:h-64 object-cover transition-transform duration-500 group-hover:scale-110"
                                                 width="300"
                                                 height="194"
                                                 loading="lazy"
                                                 decoding="async"
                                                 alt="{{ $item->title }}"
                                                 srcset="{{ $item->primaryMedia->first()->url }}?w=300 300w,
             {{ $item->primaryMedia->first()->url }}?w=600 600w"
                                                 sizes="(max-width: 768px) 100vw, 300px">

                                            {{-- آیکون پلی در هاور --}}
                                            <div
                                                class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                {{--                                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" class="w-12 h-12 drop-shadow-lg bg-indigo-700 fill-white rounded-full">--}}
                                                {{--                                            <path d="M8 5v14l11-7z"/>--}}
                                                {{--                                        </svg>--}}
                                                <span
                                                    class="drop-shadow-lg bg-indigo-700 hover:bg-indigo-800 transition-colors fill-white rounded-full w-[50px] h-[50px] flex justify-center items-center">
                                        <svg class="w-[34px] h-[34px] pl-3px fill-transparent ">
                                            <use xlink:href="#icon-play"></use>
                                        </svg>
                                            </span>
                                            </div>

                                            {{-- امتیاز IMDb (نمایش در هاور) --}}
                                            <div class="absolute top-2 right-2 ">
                                                <div
                                                    class="bg-black/60 text-white font-bold text-xs px-2 py-1 rounded-md shadow-md flex items-center gap-1">
                                                    {{--                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-white">--}}
                                                    {{--                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>--}}
                                                    {{--                                            </svg>--}}
                                                    <svg class="w-4 h-4 text-yellow-500 fill-transparent ">
                                                        <use xlink:href="#icon-star-bold"></use>
                                                    </svg>
                                                    <span class="pt-0.5">{{ $item->details->imdb_rating ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                            <div class="absolute bottom-2 right-2 ">
                                                <div
                                                    class="bg-indigo-600 text-white font-bold text-xs px-2 py-1 rounded-md shadow-md flex items-center gap-1">
                                                    {{--                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-white">--}}
                                                    {{--                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>--}}
                                                    {{--                                            </svg>--}}
                                                    <svg class="w-4 h-4 text-white fill-transparent ">
                                                        <use xlink:href="#icon-library-movie"></use>
                                                    </svg>
                                                    <span class="pt-0.5">{{ $item->seasons->count() }} فصل</span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- توضیحات پایین کارت --}}
                                        <div class="pt-3 pb-1 px-1">
                                            <h3 class="text-white font-semibold text-sm truncate">{{ $item->title }}</h3>
                                        </div>
                                    </a>
                            @endif
{{--                            <a href="#"--}}
{{--                                class="swiper-slide group block rounded-xl overflow-hidden bg-gray-900 shadow-lg hover:shadow-2xl transition-all duration-300 border-[1.4px] border-gray-400 p-1.5 cursor-pointer">--}}

{{--                                --}}{{-- تصویر فیلم --}}
{{--                                <div class="relative overflow-hidden rounded-[10px]">--}}
{{--                                    <img src="{{ $item->primaryMedia->first()->url ?? '/placeholder.jpg' }}"--}}
{{--                                         alt="{{ $item->title }}"--}}
{{--                                         class="w-full h-[194px] md:h-64 object-cover transition-transform duration-500 group-hover:scale-110">--}}

{{--                                    --}}{{-- آیکون پلی در هاور --}}
{{--                                    <div--}}
{{--                                        class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300">--}}
{{--                                        --}}{{--                                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" class="w-12 h-12 drop-shadow-lg bg-indigo-700 fill-white rounded-full">--}}
{{--                                        --}}{{--                                            <path d="M8 5v14l11-7z"/>--}}
{{--                                        --}}{{--                                        </svg>--}}
{{--                                        <span--}}
{{--                                            class="drop-shadow-lg bg-indigo-700 hover:bg-indigo-800 transition-colors fill-white rounded-full w-[50px] h-[50px] flex justify-center items-center">--}}
{{--                                        <svg class="w-[34px] h-[34px] pl-3px fill-transparent ">--}}
{{--                                            <use xlink:href="#icon-play"></use>--}}
{{--                                        </svg>--}}
{{--                                            </span>--}}
{{--                                    </div>--}}

{{--                                    --}}{{-- امتیاز IMDb (نمایش در هاور) --}}
{{--                                    <div class="absolute top-2 right-2 ">--}}
{{--                                        <div--}}
{{--                                            class="bg-black/60 text-white font-bold text-xs px-2 py-1 rounded-md shadow-md flex items-center gap-1">--}}
{{--                                            --}}{{--                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-white">--}}
{{--                                            --}}{{--                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>--}}
{{--                                            --}}{{--                                            </svg>--}}
{{--                                            <svg class="w-4 h-4 text-yellow-500 fill-transparent ">--}}
{{--                                                <use xlink:href="#icon-star-bold"></use>--}}
{{--                                            </svg>--}}
{{--                                            <span class="pt-0.5">{{ $item->details->imdb_rating ?? 'N/A' }}</span>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                --}}{{-- توضیحات پایین کارت --}}
{{--                                <div class="pt-3 pb-1 px-1">--}}
{{--                                    <h3 class="text-white font-semibold text-sm truncate">{{ $item->title }}</h3>--}}
{{--                                </div>--}}
{{--                            </a>--}}
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

    </main>
    <script>
        window.sectionIds = @json($sections->pluck('id'));
    </script>

</div>
