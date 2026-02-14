<header class="sticky top-0 z-50 header-bg backdrop-blur-md shadow-[0_0_15px_-1px_#000] border-b border-red-700/20">
    <div class="mx-auto px-4 py-3 flex justify-between items-center h-16">

        <!-- لوگو -->
        <a href="#"
           class="text-3xl font-extrabold text-red-700 tracking-wider hover:text-red-600 transition duration-200">
            FilmCenter
        </a>

        <!-- ناوبری اصلی (فقط در دسکتاپ) -->
        <nav class="hidden md:flex gap-8 text-gray-300 font-medium">
            <a href="#" wire:navigate
               class="text-white relative pb-1 after:absolute after:bottom-0 after:left-0 after:h-0.5 after:bg-red-600 after:w-full">خانه</a>
            <a href="#" wire:navigate
               class="hover:text-red-500 transition duration-150 relative pb-1 after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-red-600 hover:after:w-full after:transition-all after:duration-300">فیلم‌ها</a>
            <a href="#" wire:navigate
               class="hover:text-red-500 transition duration-150 relative pb-1 after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-red-600 hover:after:w-full after:transition-all after:duration-300">سریال‌ها</a>
            <a href="#" wire:navigate
               class="hover:text-red-500 transition duration-150 relative pb-1 after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-red-600 hover:after:w-full after:transition-all after:duration-300">تازه ها</a>
        </nav>

        <!-- دکمه‌ها و جستجو -->
        <div class="flex items-center gap-4">

            @auth
                <div class="relative" x-data="{ menuUser: false, timeout: null }"
                     @mouseenter="clearTimeout(timeout); menuUser = true"
                     @mouseleave="timeout = setTimeout(() => menuUser = false, 150)">

                    <!-- دکمه -->
                    <button
                        class="bg-gray-800 text-gray-300 border-[1.3px] border-gray-300
           dark:border-yellow-400/30 dark:text-yellow-400
           w-btn h-btn text-xl flex justify-center items-center
           rounded-lg cursor-pointer transition-all relative">
                        <div class="absolute -top-0.5 -right-0.5">
            <span class="relative flex size-2.5">
  <span
      class="absolute inline-flex h-full w-full animate-ping rounded-full opacity-75 {{ $isActive ? 'bg-green-500' : 'bg-red-500' }}"></span>
  <span class="absolute inline-flex size-2.5 rounded-full {{ $isActive ? 'bg-green-500' : 'bg-red-500' }}"></span>
</span>
                        </div>
                        <svg class="w-7 h-7 fill-transparent">
                            <use xlink:href="#icon-user"></use>
                        </svg>
                    </button>

                    <!-- منو -->
                    <div
                        x-show="menuUser" x-cloak
                        x-transition:enter="transition transform duration-200"
                        x-transition:enter-start="scale-75 opacity-0"
                        x-transition:enter-end="scale-100 opacity-100"
                        x-transition:leave="transition transform duration-150"
                        x-transition:leave-start="scale-100 opacity-100"
                        x-transition:leave-end="scale-75 opacity-0"
                        class="absolute z-30 top-[110%] left-0
           w-max min-w-[210px] rounded-2xl
           bg-gray-800 border border-gray-300 dark:bg-gray-700 shadow-2xl overflow-hidden"
                    >
                        <div class="flex flex-col gap-2.5">
                            <div class="flex items-center gap-2 px-2.5 pt-2.5">
                                {{--                                    <img class="w-10 h-10 rounded-full" src="{{ asset('uploads/' . $avatar) }}"--}}
                                {{--                                         alt="{{$avatar}}">--}}
                                <div
                                    class="relative w-10 h-10 rounded-full  overflow-hidden">

                                    {{-- ۱. پیش‌نمایش عکس جدید (از Livewire - اولویت بالاتر) --}}
                                    @if ($avatar)
                                        {{-- نمایش پیش‌نمایش فایل موقت Livewire --}}
                                        <img src="{{ asset('uploads/' . $avatar) }}" alt="{{$avatar}}"
                                             class="w-full h-full object-cover">
                                    @else
                                        {{-- آیکون جایگزین در صورت نبود عکس --}}
                                        <img src="{{ asset('Auth/images/user.svg') }}" alt="avatar-user"
                                             class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="rounded-lg flex flex-col gap-0.5">
                                    <h4 class="text-sm font-semibold">{{ $name }}</h4>
                                    <span class="text-10">{{ $email }}</span>
                                </div>
                            </div>
                            <hr class="w-full text-border-c">
                            <ul class="w-full flex flex-col pb-0.5 *:px-2 *:py-1.5 *:hover:bg-gray-600 *:transition-colors">
                                <li><a href="{{ route('panel.dashboard') }}"
                                       class="*:block *:cursor-pointer flex gap-1.5">
                                        <svg class="w-[26px] h-[26px] fill-transparent">
                                            <use xlink:href="#icon-dashboard"></use>
                                        </svg>
                                        <span class="">داشبورد</span></a></li>
                                <li><a href="{{ route('panel.user-profile.edit.index') }}"
                                       class="*:block *:cursor-pointer flex gap-1.5">
                                        <svg class="w-[26px] h-[26px] fill-transparent">
                                            <use xlink:href="#icon-profile"></use>
                                        </svg>
                                        <span class="">ویرایش اطلاعات</span></a></li>
                                <li><a href="{{ route('panel.plans.index') }}" class="flex justify-between">
                                        <div class="flex gap-x-2.5">
                                            <svg class="w-6 h-6 fill-transparent">
                                                <use xlink:href="#icon-crown"></use>
                                            </svg>
                                            <span>اشتراک</span></div>
                                        <div class="flex gap-x-0.5"><span class="{{ $isActive ? 'bg-green-500' : 'bg-red-500' }} px-1.5 rounded-sm">{{ $isActive ? 'دارید' : 'ندارید' }}</span>
                                        </div>
                                    </a></li>
                                <li><a href="{{ route('panel.tickets.index') }}"
                                       class="*:block *:cursor-pointer flex gap-1.5">
                                        <svg class="w-[26px] h-[26px] fill-transparent">
                                            <use xlink:href="#icon-ticket"></use>
                                        </svg>
                                        <span class="">تیکت ها</span></a></li>
                                <hr class="w-full text-border-c p-0!">
                                <li class="hover:bg-red-500/10! text-red-500 transition-colors"><a
                                        href="{{ route('logout') }}" class="*:block *:cursor-pointer flex items-end gap-1.5">
                                        <svg class="w-6 h-6 -rotate-45 fill-transparent">
                                            <use xlink:href="#icon-power"></use>
                                        </svg>
                                        <span class="pt-3px">خروج</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endauth
            @guest
                <div>
                    <!-- دکمه -->
                    <a href="{{ route('login') }}"
                       class=" bg-gray-800 text-gray-300 border-[1.3px] border-gray-300
           dark:border-yellow-400/30 dark:text-yellow-400
           w-btn h-btn text-xl flex justify-center items-center
           rounded-lg cursor-pointer transition-all">
                        <svg class="w-[26px] h-[26px] fill-transparent">
                            <use xlink:href="#icon-login"></use>
                        </svg>
                    </a>
                </div>
            @endguest
            <div>
                <!-- دکمه -->
                <button
                    class=" bg-gray-800 text-gray-300 border-[1.3px] border-gray-300
           dark:border-yellow-400/30 dark:text-yellow-400
           w-btn h-btn text-xl flex justify-center items-center
           rounded-lg cursor-pointer transition-all">
                    <svg class="w-[26px] h-[26px] fill-transparent">
                        <use xlink:href="#icon-search"></use>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>
