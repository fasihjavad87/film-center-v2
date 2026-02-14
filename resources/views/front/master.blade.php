<!doctype html>
<html lang="fa" dir="rtl">
{{--<head>--}}
{{--    <meta charset="UTF-8">--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1">--}}
{{--    <link rel="stylesheet" href="{{ asset('panel/css/all.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('panel/css/Vazirmatn-font-face.css') }}">--}}
{{--    @vite(['resources/css/app.css', 'resources/js/app.js'])--}}
{{--    <script src="https://unpkg.com/lucide@latest"></script>--}}
{{--    <script src="{{ asset('panel/js/jQuery.js') }}"></script>--}}
{{--    <link rel="stylesheet" href="{{ asset('panel/css/swiper-bundle.min.css') }}" />--}}
{{--    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>--}}
{{--    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>--}}
{{--    <title>Document</title>--}}
{{--    <style>--}}
{{--        /* 🔴 تم تیره عمیق و حرفه‌ای */--}}
{{--        body {--}}
{{--            background-color: #0a0a0a;--}}
{{--            color: #f1f1f1;--}}
{{--            font-family: 'Inter', sans-serif;--}}
{{--        }--}}
{{--        /* تنظیمات سفارشی برای Tailwind */--}}
{{--        :root {--}}
{{--            --swiper-navigation-size: 20px;--}}
{{--        }--}}

{{--        body {--}}
{{--            /*background-color: #f4f4f7; !* رنگ پس زمینه کلی *!*/--}}
{{--        }--}}


{{--    </style>--}}
{{--</head>--}}
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Preconnect برای فونت و CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="{{ config('app.url') }}">

    <!-- Preload برای فونت ضروری -->
    <link rel="preload" href="{{ asset('panel/css/Vazirmatn-font-face.css') }}" as="style">

    <!-- CSS های غیر بحرانی را async کنید -->
    <link rel="stylesheet" href="{{ asset('panel/css/all.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('panel/css/swiper-bundle.min.css') }}" media="print" onload="this.media='all'">

    <!-- فونت اصلی -->
    <link rel="stylesheet" href="{{ asset('panel/css/Vazirmatn-font-face.css') }}">

    <!-- Critical CSS را inline کنید -->
    <style>
        /* فقط استایل‌های ضروری برای LCP */
        body { background-color: #0a0a0a; color: #f1f1f1; }
        .hero-swiper-container { opacity: 0; }
        .hero-swiper-container.swiper-initialized { opacity: 1; transition: opacity 0.3s; }


        .lcp-placeholder {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lcp-placeholder.hidden {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s;
        }

        .loader {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #6366f1;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>
<body>
<div class="lcp-placeholder" id="lcp-placeholder">
    <div class="loader"></div>
</div>
@if(! request()->routeIs('video.play'))
    @livewire('front.header')
@endif

{{$slot}}
@if(! request()->routeIs('video.play'))
    @livewire('front.footer')
@endif
@livewire('components.toast-notification')
@if(! request()->routeIs('video.play'))
    <div class="header-bg mt-0 !sticky !bottom-0 !z-50 py-1.5 border-t border-gray-700/50 text-center text-sm text-gray-500"> <!-- mt-12 -->
        &copy; ۲۰۲۴ سینماگیت. توسعه داده شده با Livewire.
    </div>
@endif


<script src="{{ asset('panel/js/jQuery.js') }}"></script>
<script src="{{ asset('panel/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('panel/js/swiper-slider-orginal.js') }}"></script>
<script>
    {{--window.sectionIds = @json($sections->pluck('id'));--}}
    // فعال‌سازی آیکون‌ها
    // lucide.createIcons();
    window.addEventListener('load', function() {
        setTimeout(function() {
            document.getElementById('lcp-placeholder').classList.add('hidden');
        }, 1000);
    });
</script>
@include('partials.icons-sprite')
</body>
</html>
