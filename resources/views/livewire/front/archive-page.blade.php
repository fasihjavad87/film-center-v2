<div class="container mx-auto px-4 py-6">
    <div class="bg-gray-800 rounded-xl p-2.5">
        {{-- عنوان سکشن --}}
        <div class="bg-gray-900 py-3 px-2 rounded-lg mb-4">
            <h1 class="text-lg md:text-2xl font-bold text-white">
                {{ $section->title }}
            </h1>
        </div>
        {{-- گرید نمایش محتوای کامل سکشن --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">

            @foreach ($items as $item)
                @if($item instanceof \App\Models\Movies)
                    <a href="#"
                       class="group block rounded-xl overflow-hidden bg-gray-900 shadow-lg hover:shadow-2xl transition-all duration-300 border-[1.4px] border-gray-400 p-1.5 cursor-pointer">

                        {{-- تصویر فیلم --}}
                        <div class="relative overflow-hidden rounded-[10px]">
                            <img src="{{ $item->primaryMedia->first()->url ?? '/placeholder.jpg' }}"
                                 alt="{{ $item->title }}"
                                 class="w-full h-[194px] md:h-64 object-cover transition-transform duration-500 group-hover:scale-110">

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
                    <a href="#"
                       class="group block rounded-xl overflow-hidden bg-gray-900 shadow-lg hover:shadow-2xl transition-all duration-300 border-[1.4px] border-gray-400 p-1.5 cursor-pointer">

                        {{-- تصویر فیلم --}}
                        <div class="relative overflow-hidden rounded-[10px]">
                            <img src="{{ $item->primaryMedia->first()->url ?? '/placeholder.jpg' }}"
                                 alt="{{ $item->title }}"
                                 class="w-full h-[194px] md:h-64 object-cover transition-transform duration-500 group-hover:scale-110">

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

{{--                <a href="#"--}}
{{--                    class="group block rounded-xl overflow-hidden bg-gray-900 shadow-lg hover:shadow-2xl transition-all duration-300 border-[1.4px] border-gray-400 p-1.5 cursor-pointer">--}}

{{--                    --}}{{-- تصویر فیلم --}}
{{--                    <div class="relative overflow-hidden rounded-[10px]">--}}
{{--                        <img src="{{ $item->primaryMedia->first()->url ?? '/placeholder.jpg' }}"--}}
{{--                             alt="{{ $item->title }}"--}}
{{--                             class="w-full h-[194px] md:h-64 object-cover transition-transform duration-500 group-hover:scale-110">--}}

{{--                        --}}{{-- آیکون پلی در هاور --}}
{{--                        <div--}}
{{--                            class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300">--}}
{{--                            --}}{{--                                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" class="w-12 h-12 drop-shadow-lg bg-indigo-700 fill-white rounded-full">--}}
{{--                            --}}{{--                                            <path d="M8 5v14l11-7z"/>--}}
{{--                            --}}{{--                                        </svg>--}}
{{--                            <span--}}
{{--                                class="drop-shadow-lg bg-indigo-700 fill-white rounded-full w-[50px] h-[50px] flex justify-center items-center">--}}
{{--                                        <svg class="w-[34px] h-[34px] pl-3px fill-transparent ">--}}
{{--                                            <use xlink:href="#icon-play"></use>--}}
{{--                                        </svg>--}}
{{--                                            </span>--}}
{{--                        </div>--}}

{{--                        --}}{{-- امتیاز IMDb (نمایش در هاور) --}}
{{--                        <div class="absolute top-2 right-2 ">--}}
{{--                            <div--}}
{{--                                class="bg-black/60 text-white font-bold text-xs px-2 py-1 rounded-md shadow-md flex items-center gap-1">--}}
{{--                                --}}{{--                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-white">--}}
{{--                                --}}{{--                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>--}}
{{--                                --}}{{--                                            </svg>--}}
{{--                                <svg class="w-4 h-4 text-yellow-500 fill-transparent ">--}}
{{--                                    <use xlink:href="#icon-star-bold"></use>--}}
{{--                                </svg>--}}
{{--                                <span class="pt-0.5">{{ $item->details->imdb_rating ?? 'N/A' }}</span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    --}}{{-- توضیحات پایین کارت --}}
{{--                    <div class="pt-3 pb-1 px-1">--}}
{{--                        <h3 class="text-white font-semibold text-sm truncate">{{ $item->title }}</h3>--}}
{{--                    </div>--}}
{{--                </a>--}}
            @endforeach

        </div>
    </div>
</div>
