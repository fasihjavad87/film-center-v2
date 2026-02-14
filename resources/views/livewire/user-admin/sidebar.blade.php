<section
    id="admin-sidebar"
    class="fixed top-0 md:top-app-header-h -right-app-sidebar-w md:right-0 w-app-sidebar-w pb-0 md:pb-app-header-h  z-50 md:z-20 overflow-y-auto h-screen border-l border-border-c bg-white dark:bg-gray-700 dark:text-white md:block transition-[right]"
    :class="sidebarOpen ? 'right-0' : '-right-app-sidebar-w'" dir="ltr">
    <div class="flex justify-between items-start p-3 md:p-7" dir="rtl">
        <span>Sidebar</span>
        <button
            class="bg-white dark:bg-gray-800 dark:text-yellow-400 w-30 h-30 flex justify-center items-center rounded-lg md:hidden"
            @click="sidebarOpen = false"><i class="fa-regular fa-xmark"></i></button>
    </div>
    <div dir="rtl"
         class="bg-white mx-2.5 px-3 py-4 rounded-lg flex gap-x-5 items-center border border-border-c dark:bg-gray-800 ">
        {{--        <img class="rounded-full w-14 h-14" src="{{ asset('uploads/' . $avatar) }}">--}}
{{--        @if ($avatar)--}}
{{--            <img src="{{ asset('uploads/' . $avatar) }}" alt="{{$avatar}}"--}}
{{--                 class="rounded-full w-14 h-14">--}}
{{--        @else--}}
{{--            <img src="{{ asset('Auth/images/user.svg') }}" alt="avatar-user"--}}
{{--                 class="rounded-full w-14 h-14">--}}
{{--        @endif--}}
        <img
            src="{{ filled($avatar) ? asset('uploads/'.$avatar) : asset('Auth/images/user.svg') }}"
            alt="avatar-{{ $name }}"
            width="56"
            height="56"
            loading="eager"
            fetchpriority="high"
            decoding="async"
            class="rounded-full w-14 h-14 object-cover"
        />

        <div class="w-full flex flex-col gap-y-2.5">
            <a href="{{ route('panel.user-profile.edit.index') }}" target="_blank"
               class="text-black dark:text-white flex items-center justify-between transition-all hover:text-indigo-600 dark:hover:text-yellow-c"><span
                    class="font-normal">{{ $name }}</span><i class="fa-regular fa-angle-left"></i></a>
            <hr class="w-full text-border-c -mr-1">
            <a class="text-black dark:text-white flex items-center justify-between"><span
                    class="font-normal">نقش</span>
{{--                <span class="text-sm font-normal px-2 py-1px  bg-green-500 text-white  rounded-sm">دارید</span>--}}
                <span
                    class="text-sm font-normal px-2 py-1 text-white rounded-sm {{ $is_admin ? 'bg-green-500' : 'bg-red-500' }}">
        @if($is_admin)
                        ادمین
                    @else
                        کاربر
                    @endif
    </span>
            </a>
        </div>
    </div>
    <div class="px-2.5 py-5" dir="rtl">
        <ul class="flex flex-col gap-y-2.5">
            @if(auth()->user()->checkUserSecurity('show-user'))
                <li><a href="{{ route('panelAdmin.users.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.users.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-user"></use>
                        </svg>
                        <span class="pt-3px">کاربران</span></a></li>
            @endif
            @if(auth()->user()->checkUserSecurity('show-role'))
                <li><a href="{{ route('panelAdmin.roles.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.roles.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-shield-user"></use>
                        </svg>
                        <span class="pt-3px">نقش ها</span></a></li>
            @endif
            @if(auth()->user()->checkUserSecurity('show-permission'))
                <li><a href="{{ route('panelAdmin.permissions.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.permissions.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-shield-keyhole-minimalistic"></use>
                        </svg>
                        <span class="pt-3px">مجوز ها</span></a></li>
            @endif
            @if(auth()->user()->checkUserSecurity('show-category'))
                <li><a href="{{ route('panelAdmin.categories.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.categories.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-library"></use>
                        </svg>
                        <span class="pt-3px">دسته بندی ها</span></a></li>
            @endif
            @if(auth()->user()->checkUserSecurity('show-country'))
                <li><a href="{{ route('panelAdmin.countries.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.countries.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-global"></use>
                        </svg>
                        <span class="pt-3px">کشور ها</span></a></li>
            @endif
            {{--            @if(auth()->user()->checkUserSecurity('show-country'))--}}
            <li><a href="{{ route('panelAdmin.media.index') }}"
                   class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.media.index') ? 'panel-user-item-sidebar-active' : '' }}">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-album"></use>
                    </svg>
                    <span class="pt-3px">رسانه ها</span></a></li>
            {{--            @endif--}}
            {{--            @if(auth()->user()->checkUserSecurity('show-country'))--}}
            <li><a href="{{ route('panelAdmin.person.index') }}"
                   class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.person.index') ? 'panel-user-item-sidebar-active' : '' }}">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-users-group-two-rounded"></use>
                    </svg>
                    <span class="pt-3px">اشخاص</span></a></li>
            {{--            @endif--}}
            {{--            @if(auth()->user()->checkUserSecurity('show-country'))--}}
            <li><a href="{{ route('panelAdmin.comment.index') }}"
                   class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.comment.index') ? 'panel-user-item-sidebar-active' : '' }}">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-chat-round-dots"></use>
                    </svg>
                    <span class="pt-3px">دیدگاه ها</span></a></li>
            {{--            @endif--}}
            @if(auth()->user()->checkUserSecurity('show-movie'))
                <li><a href="{{ route('panelAdmin.movies.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.movies.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-video-frame-play-horizontal"></use>
                        </svg>
                        <span class="pt-3px">فیلم ها</span></a></li>
            @endif
            @if(auth()->user()->checkUserSecurity('show-series'))
                <li><a href="{{ route('panelAdmin.series.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.series.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-video-frame-play-vertical"></use>
                        </svg>
                        <span class="pt-3px">سریال ها</span></a></li>
            @endif
            @if(auth()->user()->checkUserSecurity('show-season'))
                <li><a href="{{ route('panelAdmin.seasons.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.seasons.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-library"></use>
                        </svg>
                        <span class="pt-3px">فصل ها</span></a></li>
            @endif
            {{--                @if(auth()->user()->checkUserSecurity('show-season'))--}}
            <li><a href="{{ route('panelAdmin.episodes.index') }}"
                   class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.episodes.index') ? 'panel-user-item-sidebar-active' : '' }}">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-library"></use>
                    </svg>
                    <span class="pt-3px">قسمت ها</span></a></li>
            {{--                @endif--}}
            @if(auth()->user()->checkUserSecurity('show-ticket'))
                <li><a href="{{ route('panelAdmin.tickets.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.tickets.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-ticket"></use>
                        </svg>
                        <span class="pt-3px">تیکت ها</span></a></li>
            @endif
            @if(auth()->user()->checkUserSecurity('show-plan'))
                <li><a href="{{ route('panelAdmin.plans.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.plans.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-crown"></use>
                        </svg>
                        <span class="pt-3px">اشتراک ها</span></a></li>
            @endif
            @if(auth()->user()->checkUserSecurity('show-discount-code'))
                <li><a href="{{ route('panelAdmin.discountCodes.index') }}"
                       class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.discountCodes.index') ? 'panel-user-item-sidebar-active' : '' }}">
                        <svg class="w-6 h-6 fill-transparent">
                            <use xlink:href="#icon-sale"></use>
                        </svg>
                        <span class="pt-3px">کد های تخفیف</span></a></li>
            @endif
            <li><a href="{{ route('panelAdmin.transaction.index') }}"
                   class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.transaction.index') ? 'panel-user-item-sidebar-active' : '' }}">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-payment-history"></use>
                    </svg>
                    <span class="pt-3px">سوابق خرید</span></a></li>
            <li><a href="{{ route('panelAdmin.active-subscriptions.index') }}"
                   class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.active-subscriptions.index') ? 'panel-user-item-sidebar-active' : '' }}">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-crown-active"></use>
                    </svg>
                    <span class="pt-3px">اشتراک های فعال</span></a></li>
            {{--            @if(auth()->user()->checkUserSecurity('show-discount-code'))--}}
            <li><a href="{{ route('panelAdmin.homeSections.index') }}"
                   class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.homeSections.index') ? 'panel-user-item-sidebar-active' : '' }}">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-widget-add"></use>
                    </svg>
                    <span class="pt-3px">بخش ها</span></a></li>
            {{--            @endif--}}
            {{--            @if(auth()->user()->checkUserSecurity('show-dashboard'))--}}
            <li><a href="{{ route('panelAdmin.dashboard') }}"
                   class="panel-user-item-sidebar {{ request()->routeIs('panelAdmin.dashboard') ? 'panel-user-item-sidebar-active' : '' }}">
                    <svg class="w-6 h-6 fill-transparent">
                        <use xlink:href="#icon-dashboard"></use>
                    </svg>
                    <span class="pt-3px">داشبورد</span></a></li>
            {{--            @endif--}}
            <hr class="w-full text-blue-c dark:text-yellow-c my-1">
            <li><a href="{{ route('logout') }}" class="panel-user-item-sidebar-power">
                    <svg class="w-6 h-6 -rotate-45 fill-transparent">
                        <use xlink:href="#icon-power"></use>
                    </svg>
                    <span class="pt-3px">خروج از حساب کاربری</span></a></li>
        </ul>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('admin-sidebar');
            const activeItem = sidebar.querySelector('.panel-user-item-sidebar-active');

            if (activeItem) {
                // صبر کن تا انیمیشن سایدبار تمام شود (اگر باز می‌شود)
                setTimeout(() => {
                    // محاسبه موقعیت نسبی
                    const itemOffset = activeItem.offsetTop;
                    const sidebarHeight = sidebar.clientHeight;

                    // اگر آیتم زیر نیمه پایین سایدبار است، اسکرول کن
                    if (itemOffset > sidebarHeight / 2) {
                        sidebar.scrollTop = itemOffset - (sidebarHeight / 3);
                    }
                }, 1000);
            }
        });

        // همچنین هنگام تغییر route (برای SPA یا Livewire)
        document.addEventListener('livewire:navigated', function() {
            setTimeout(scrollToActiveSidebarItem, 300);
        });

        function scrollToActiveSidebarItem() {
            const sidebar = document.getElementById('admin-sidebar');
            if (!sidebar) return;

            const activeItem = sidebar.querySelector('.panel-user-item-sidebar-active');
            if (activeItem) {
                activeItem.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center',
                    inline: 'nearest'
                });
            }
        }
    </script>
</section>
