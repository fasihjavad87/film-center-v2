{{-- resources/views/livewire/front/video-play.blade.php --}}
<div
    x-data="videoPlayer(@js($currentQualityId))"
    x-init="initPlayer()"
    class="min-h-screen bg-black relative"
    wire:ignore.self
>
    <div dir="ltr" class="mx-auto relative">

{{--        <!-- هدر -->--}}
{{--        <div dir="rtl" class="header-player-custom absolute z-10 top-1 right-0 flex items-center justify-between w-full px-3">--}}
{{--            <h1 class="text-2xl font-bold text-white mt-4 flex items-center gap-2">--}}
{{--                {{ $videoTitle }}--}}
{{--                <span x-text="getCurrentQualityLabel()"--}}
{{--                      class="ml-2 bg-gradient-to-r from-purple-600 to-pink-600 text-xs px-3 py-1 rounded-full"></span>--}}
{{--                @if($video->is_dub)--}}
{{--                    <span--}}
{{--                        class="bg-gradient-to-r from-green-500 to-emerald-600 text-xs px-3 py-1 rounded-full">دوبله</span>--}}
{{--                @endif--}}
{{--                @if($video->is_sub)--}}
{{--                    <span--}}
{{--                        class="bg-gradient-to-r from-blue-500 to-cyan-600 text-xs px-3 py-1 rounded-full">زیرنویس</span>--}}
{{--                @endif--}}
{{--            </h1>--}}

{{--            <a href="{{ url()->previous() }}"--}}
{{--               class="text-white hover:text-gray-300 flex items-center gap-2 transition-colors">--}}
{{--                <span>بازگشت</span>--}}
{{--                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">--}}
{{--                    <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>--}}
{{--                </svg>--}}
{{--            </a>--}}
{{--        </div>--}}

        <!-- پلیر سفارشی -->
        <div
            class="custom-player"
            :class="{ 'fullscreen': isFullscreen, 'show-controls': showControls }"
            @mousemove="showControls = true; resetControlsTimer()"
            @mouseleave="startControlsTimer()"
            {{--            @click="togglePlayOnClick"--}}
            x-ref="playerContainer"
        >

            <!-- هدر -->
            <div dir="rtl" class="header-player-custom bg-black/50 absolute z-10 top-0 right-0 flex items-center justify-between w-full py-2 px-3">
                <h1 class="text-lg lg:text-2xl font-bold text-white flex items-center gap-2">
                    {{ $videoTitle }}
                    <span x-text="getCurrentQualityLabel()"
                          class="ml-2 hidden md:block bg-gradient-to-r from-purple-600 to-pink-600 text-xs px-3 py-1 rounded-full"></span>
                    @if($video->is_dub)
                        <span
                            class="hidden md:block bg-gradient-to-r from-green-500 to-emerald-600 text-xs px-3 py-1 rounded-full">دوبله</span>
                    @endif
                    @if($video->is_sub)
                        <span
                            class="hidden md:block bg-gradient-to-r from-blue-500 to-cyan-600 text-xs px-3 py-1 rounded-full">زیرنویس</span>
                    @endif
                </h1>

                <a href="{{ url()->previous() }}"
                   class="text-white hover:text-gray-300 flex items-center gap-2 transition-colors">
                    <span>بازگشت</span>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                    </svg>
                </a>
            </div>

            <!-- پیش‌نمایش کیفیت -->
            <div class="quality-preview" x-show="showQualityPreview && !isFullscreen">
                <span x-text="getCurrentQualityLabel()"></span>
            </div>

            <!-- ویدیو -->
            <video
                id="customVideoPlayer"
                x-ref="videoElement"
                playsinline
                webkit-playsinline
                preload="metadata"
                poster="{{ $videoPoster }}"
                src="{{ $streamUrl }}"
                @timeupdate="onTimeUpdate($event)"
                @seeking="onSeeking($event)"
                @seeked="onSeeked($event)"
                @canplay="onCanPlay($event)"
                @playing="onPlaying($event)"
                @pause="onPause($event)"
                @loadedmetadata="onLoadedMetadata($event)"
                x-on:error="onError($event)"
                @loadstart="onLoadStart($event)"
                @waiting="onWaiting($event)"
                style="width: 100%; height: 100%;"
            >
                <!-- تِرَک‌های زیرنویس -->
                @foreach($subtitles as $subtitle)
                    <track
                        id="subtitle-{{ $subtitle->id }}"
                        kind="subtitles"
                        src="{{ $subtitle->file_url }}"
                        srclang="{{ $subtitle->language }}"
                        label="{{ $subtitle->title ?? $this->getLanguageName($subtitle->language) }}"
                        data-id="{{ $subtitle->id }}"
                        @if($selectedSubtitleId == $subtitle->id) default @endif
                    >
                @endforeach
            </video>

            <!-- المان‌های صوتی برای دوبله (خارج از video) -->
            @foreach($dubs as $dub)
                <audio
                    id="dub-{{ $dub->id }}"
                    x-ref="dub-{{ $dub->id }}"
                    data-id="{{ $dub->id }}"
                    preload="metadata"
                    style="display: none;"
                ></audio>
            @endforeach



            <!-- Play overlay -->
            <div class="play-overlay flex gap-14">
{{--                 x-show="!isLoading && showControls"--}}
{{--                 @mousemove="showControls = true; resetControlsTimer()"--}}
{{--                 @mouseleave="startControlsTimer()">--}}
                <div class="play-button-small" @click.stop="skipBackward()">
                    <svg class="fill-transparent">
                        <use xlink:href="#icon-rewind-10-seconds-back"></use>
                    </svg>
                </div>
                <div class="play-button-large" @click.stop="togglePlay()" x-cloak="">
                    <svg class="fill-transparent" x-show="!isPlaying">
                        <use xlink:href="#icon-play-2-bold"></use>
                    </svg>
                    <svg class="fill-transparent" x-show="isPlaying">
                        <use xlink:href="#icon-pause-2-bold"></use>
                    </svg>
                </div>
                <div class="play-button-small">
                    <svg class="fill-transparent" @click.stop="skipForward()">
                        <use xlink:href="#icon-rewind-10-seconds-forward"></use>
                    </svg>
                </div>
            </div>

            {{--            <!-- Loading overlay -->--}}
            <div class="loading-overlay" :class="{ 'show': isLoading }">
                <div class="text-center">
                    <div class="loading-spinner"></div>
                    <div class="loading-text" x-text="loadingText"></div>
                </div>
            </div>

            <!-- کنترل‌ها -->
            <div class="player-controls">
                <!-- Timeline -->
                <div
                    class="video-timeline"
                    @mousemove="updateTimeTooltip($event)"
                    @click="seekVideo($event)"
                    x-ref="timeline"
                >
                    <div class="progress-bar" :style="{ width: progressPercent + '%' }"></div>
                    <div
                        class="time-tooltip"
                        :style="{ left: timelineTooltipLeft + 'px' }"
                        x-text="formatTimeExtended(timelineTooltipTime)"
                    ></div>
                </div>

                <!-- کنترل‌ها -->
                <div class="controls-container">
                    <!-- سمت چپ: کنترل‌های اصلی -->
                    <div class="controls-left">
                        <!-- دکمه پلی/پاز -->
                        <button class="control-btn" @click.stop="togglePlay()">
                            <svg class="fill-transparent" x-show="!isPlaying">
                                <use xlink:href="#icon-play-2"></use>
                            </svg>
                            <svg class="fill-transparent" x-show="isPlaying">
                                <use xlink:href="#icon-pause-2"></use>
                            </svg>
                        </button>

                        <!-- عقب برو -->
                        <button class="control-btn hidden sm:flex" @click.stop="skipBackward()" title="عقب (←)">
                            <svg class="fill-transparent">
                                <use xlink:href="#icon-rewind-10-seconds-back"></use>
                            </svg>
                        </button>

                        <!-- جلو برو -->
                        <button class="control-btn hidden sm:flex" @click.stop="skipForward()" title="جلو (→)">
                            <svg class="fill-transparent">
                                <use xlink:href="#icon-rewind-10-seconds-forward"></use>
                            </svg>
                        </button>

                        <!-- حجم صدا -->
                        <div class="volume-container hidden sm:flex">
                            <button class="control-btn" @click.stop="toggleMute()"
                                    :title="isMuted ? 'بی‌صدا (M)' : 'صدا (M)'">
                                <svg class="fill-transparent" x-show="!isMuted && volume > 0.5">
                                    <use xlink:href="#icon-volume-loud"></use>
                                </svg>
                                <svg class="fill-transparent" x-show="!isMuted && volume > 0 && volume <= 0.5">
                                    <use xlink:href="#icon-volume-small"></use>
                                    {{--                                    <svg viewBox="0 0 24 24">--}}
                                    {{--                                        <path d="M18.5 12c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/>--}}
                                    {{--                                        <path d="M5 9v6h4l5 5V4L9 9H5z"/>--}}
                                    {{--                                    </svg>--}}
                                </svg>
                                <svg class="fill-transparent" x-show="isMuted || volume === 0">
                                    <use xlink:href="#icon-volume-cross"></use>
                                </svg>
                            </button>

                            <!-- Slider بهبود یافته -->
                            <div
                                class="volume-slider"
                                x-ref="volumeSlider"
                                :class="{ 'dragging': isDraggingVolume }"
                                @mousedown="startVolumeDrag($event)"
                                @touchstart="startVolumeDrag($event.touches[0])"
                                @click="setVolume($event)"
                                title="کشیدن برای تنظیم صدا"
                            >
                                <div class="volume-level" :style="{ width: (volume * 100) + '%' }"></div>
                                <!-- Handle کوچک برای نشان دادن کشیدنی بودن -->
                                <div
                                    class="volume-handle"
                                    :style="{ left: (volume * 100) + '%' }"
                                ></div>
                            </div>

                            <div
                                class="volume-percent"
                                x-show="isDraggingVolume"
                                x-text="Math.round(volume * 100) + '%'"
                                {{--                                :style="{ left: (volume * 100) + '%' }"--}}
                            ></div>
                        </div>

                        <!-- زمان -->
                        <div class="time-display">
                            <!-- رفع باگ دوم: فرمت زمان -->
                            <span x-text="formatTimeExtended(currentTime)"></span> /
                            <span x-text="formatTimeExtended(duration)"></span>
                        </div>
                    </div>

                    <!-- وسط: سرعت و کیفیت -->
                    <div class="controls-center !hidden">
                        <!-- سرعت پخش -->
                        <div class="relative">
                            <button class="control-btn" @click.stop="toggleSpeedMenu()"
                                    :title="'سرعت: ' + currentSpeed + 'x'">
                                <svg>
                                    <use xlink:href="#icon-speed"></use>
                                </svg>
                                <span class="ml-1 text-sm" x-text="currentSpeed + 'x'"></span>
                            </button>

                            <!-- منوی سرعت -->
                            <div class="speed-options" :class="{ 'show': showSpeedMenu }"
                                 @click.outside="showSpeedMenu = false">
                                <div class="text-white text-sm px-3 py-2 border-b border-gray-700 mb-2 font-medium">
                                    سرعت پخش
                                </div>
                                <div
                                    class="speed-option"
                                    :class="{ 'active': currentSpeed == 2 }"
                                    @click="setSpeed(2)"
                                >
                                    <span>2x</span>
                                    <span class="text-xs opacity-70">سریع</span>
                                </div>
                                <div
                                    class="speed-option"
                                    :class="{ 'active': currentSpeed == 1.5 }"
                                    @click="setSpeed(1.5)"
                                >
                                    <span>1.5x</span>
                                    <span class="text-xs opacity-70">نسبتاً سریع</span>
                                </div>
                                <div
                                    class="speed-option"
                                    :class="{ 'active': currentSpeed == 1 }"
                                    @click="setSpeed(1)"
                                >
                                    <span>معمولی</span>
                                    <span class="text-xs opacity-70">1x</span>
                                </div>
                                <div
                                    class="speed-option"
                                    :class="{ 'active': currentSpeed == 0.75 }"
                                    @click="setSpeed(0.75)"
                                >
                                    <span>0.75x</span>
                                    <span class="text-xs opacity-70">آهسته</span>
                                </div>
                                <div
                                    class="speed-option"
                                    :class="{ 'active': currentSpeed == 0.5 }"
                                    @click="setSpeed(0.5)"
                                >
                                    <span>0.5x</span>
                                    <span class="text-xs opacity-70">خیلی آهسته</span>
                                </div>
                            </div>
                        </div>

                        <!-- کیفیت -->
                        <div class="quality-btn relative">
                            <button class="control-btn" @click.stop="toggleQualityMenu()"
                                    :title="'کیفیت: ' + getCurrentQualityLabel()">
                                <svg>
                                    <use xlink:href="#icon-quality"></use>
                                </svg>
                                <!-- استفاده از currentQualityLabel که computed property هست -->
                                <span class="ml-1 text-sm" x-text="currentQualityLabel"></span>
                            </button>

                            <!-- منوی کیفیت -->
                            <div class="quality-options" :class="{ 'show': showQualityMenu }"
                                 @click.outside="showQualityMenu = false">
                                <div class="text-white text-sm px-3 py-2 border-b border-gray-700 mb-2 font-medium">
                                    کیفیت ویدیو
                                </div>
                                @foreach($qualities as $quality)
                                    <button
                                        @click="changeQuality({{ $quality->id }})"
                                        :class="{
                    'bg-purple-600': currentQualityId == {{ $quality->id }},
                    'hover:bg-gray-800': currentQualityId != {{ $quality->id }}
                }"
                                        class="w-full text-right px-4 py-2 text-white text-sm flex items-center justify-between">
                                        <span>{{ $quality->quality }}</span>
                                        <!-- استفاده از == به جای === -->
                                        <span x-show="currentQualityId == {{ $quality->id }}" class="text-xs">✓</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- سمت راست: تنظیمات پیشرفته -->
                    <div class="controls-right">
                        {{-- در بخش کنترل‌ها --}}
                        <!-- زیرنویس -->
{{--                        @if($subtitles->count() > 0)--}}
{{--                            <div class="subtitle-btn relative hidden">--}}
{{--                                <button class="control-btn" @click.stop="toggleSubtitleMenu()"--}}
{{--                                        :title="'زیرنویس: ' + currentSubtitleLabel">--}}
{{--                                    <svg class="fill-transparent">--}}
{{--                                        <use xlink:href="#icon-subtitle"></use>--}}
{{--                                    </svg>--}}
{{--                                    <span class="ml-1 text-sm" x-text="currentSubtitleLabel"></span>--}}
{{--                                </button>--}}

{{--                                <!-- منوی زیرنویس -->--}}
{{--                                <div class="quality-options" :class="{ 'show': showSubtitleMenu }"--}}
{{--                                     @click.outside="showSubtitleMenu = false">--}}
{{--                                    <div class="text-white text-sm px-3 py-2 border-b border-gray-700 mb-2 font-medium">--}}
{{--                                        زیرنویس--}}
{{--                                    </div>--}}
{{--                                    <button--}}
{{--                                        @click="changeSubtitle(null)"--}}
{{--                                        :class="{--}}
{{--                    'bg-purple-600': currentSubtitleId === null,--}}
{{--                    'hover:bg-gray-800': currentSubtitleId !== null--}}
{{--                }"--}}
{{--                                        class="w-full text-right px-4 py-2 text-white text-sm flex items-center justify-between">--}}
{{--                                        <span>غیرفعال</span>--}}
{{--                                        <span x-show="currentSubtitleId === null" class="text-xs">✓</span>--}}
{{--                                    </button>--}}
{{--                                    @foreach($subtitles as $subtitle)--}}
{{--                                        <button--}}
{{--                                            @click="changeSubtitle({{ $subtitle->id }})"--}}
{{--                                            :class="{--}}
{{--                        'bg-purple-600': $selectedSubtitleId == {{ $subtitle->id }},--}}
{{--                        'hover:bg-gray-800': $selectedSubtitleId != {{ $subtitle->id }}--}}
{{--                    }"--}}
{{--                                            class="w-full text-right px-4 py-2 text-white text-sm flex items-center justify-between">--}}
{{--                                            <span>{{ $subtitle->title ?? $this->getLanguageName($subtitle->language) }}</span>--}}
{{--                                            <span x-show="$selectedSubtitleId == {{ $subtitle->id }}"--}}
{{--                                                  class="text-xs">✓</span>--}}
{{--                                        </button>--}}
{{--                                    @endforeach--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @endif--}}

{{--                        <!-- دوبله -->--}}
{{--                        @if($dubs->count() > 0)--}}
{{--                            <div class="dub-btn relative hidden">--}}
{{--                                <button class="control-btn" @click.stop="toggleDubMenu()"--}}
{{--                                        :title="'دوبله: ' + currentDubLabel">--}}
{{--                                    <svg class="fill-transparent">--}}
{{--                                        <use xlink:href="#icon-volume-loud"></use>--}}
{{--                                    </svg>--}}
{{--                                    <span class="ml-1 text-sm" x-text="currentDubLabel"></span>--}}
{{--                                </button>--}}

{{--                                <!-- منوی دوبله -->--}}
{{--                                <div class="quality-options" :class="{ 'show': showDubMenu }"--}}
{{--                                     @click.outside="showDubMenu = false">--}}
{{--                                    <div class="text-white text-sm px-3 py-2 border-b border-gray-700 mb-2 font-medium">--}}
{{--                                        دوبله--}}
{{--                                    </div>--}}
{{--                                    <button--}}
{{--                                        @click="changeDub(null)"--}}
{{--                                        :class="{--}}
{{--                    'bg-purple-600': currentDubId === null,--}}
{{--                    'hover:bg-gray-800': currentDubId !== null--}}
{{--                }"--}}
{{--                                        class="w-full text-right px-4 py-2 text-white text-sm flex items-center justify-between">--}}
{{--                                        <span>اصلی</span>--}}
{{--                                        <span x-show="currentDubId === null" class="text-xs">✓</span>--}}
{{--                                    </button>--}}
{{--                                    @foreach($dubs as $dub)--}}
{{--                                        <button--}}
{{--                                            @click="changeDub({{ $dub->id }})"--}}
{{--                                            :class="{--}}
{{--                        'bg-purple-600': $selectedDubId == {{ $dub->id }},--}}
{{--                        'hover:bg-gray-800': $selectedDubId != {{ $dub->id }}--}}
{{--                    }"--}}
{{--                                            class="w-full text-right px-4 py-2 text-white text-sm flex items-center justify-between">--}}
{{--                                            <span>{{ $dub->title ?? $this->getLanguageName($dub->language) }}</span>--}}
{{--                                            <span x-show="$selectedDubId == {{ $dub->id }}" class="text-xs">✓</span>--}}
{{--                                        </button>--}}
{{--                                    @endforeach--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @endif--}}

                        <button class="control-btn">
                            <svg class="fill-transparent">
                                <use xlink:href="#icon-video-library"></use>
                            </svg>
                        </button>

                        <!-- تنظیمات -->
                        <div class="settings-btn relative">
                            <button class="control-btn" @click.stop="toggleSettingsMenu()" title="تنظیمات">
                                <svg class="fill-transparent">
                                    <use xlink:href="#icon-settings-2"></use>
                                </svg>
                            </button>

                            <!-- منوی تنظیمات اصلی -->
                            <div class="settings-menu right-[-85px] md:right-[-40px]" :class="{ 'show': showSettingsMenu }"
                                 @click.outside="showSettingsMenu = false"
                                 @mousemove="handleSettingsMenuMouseMove($event)">
                                <!-- منوی اصلی -->
                                <div dir="rtl" class="settings-main" x-show="!showQualitySubMenu && !showSpeedSubMenu && !showSubtitleSubMenu && !showDubSubMenu">
                                    {{--                                    <div class="settings-header">--}}
                                    {{--                                        <h3 class="text-white font-medium">تنظیمات</h3>--}}
                                    {{--                                        <button class="settings-close" @click="showSettingsMenu = false">--}}
                                    {{--                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">--}}
                                    {{--                                                <path--}}
                                    {{--                                                    d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>--}}
                                    {{--                                            </svg>--}}
                                    {{--                                        </button>--}}
                                    {{--                                    </div>--}}

                                    <div class="settings-items">
                                        <!-- کیفیت -->
                                        <button class="settings-item" @click="openQualitySubMenu()">
                                            <div class="flex items-center justify-between w-full">
                                                <div class="flex items-center gap-3">
                                                    <svg class="fill-transparent w-5 h-5">
                                                        <use xlink:href="#icon-tuning"></use>
                                                    </svg>
                                                    <span>کیفیت</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm text-gray-300"
                                                          x-text="currentQualityLabel"></span>
                                                    <svg class="fill-transparent w-3.5 h-3.5">
                                                        <use xlink:href="#icon-alt-arrow-left"></use>
                                                    </svg>
                                                </div>
                                            </div>
                                        </button>

                                        <!-- سرعت -->
                                        <button class="settings-item" @click="openSpeedSubMenu()">
                                            <div class="flex items-center justify-between w-full">
                                                <div class="flex items-center gap-3">
                                                    <svg class="fill-transparent w-5 h-5">
                                                        <use xlink:href="#icon-playback-speed"></use>
                                                    </svg>
                                                    <span>سرعت پخش</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm text-gray-300"
                                                          x-text="currentSpeed + 'x'"></span>
                                                    <svg class="fill-transparent w-3.5 h-3.5">
                                                        <use xlink:href="#icon-alt-arrow-left"></use>
                                                    </svg>
                                                </div>
                                            </div>
                                        </button>

                                        <!-- زیرنویس -->
                                        @if($subtitles->count() > 0)
                                            <button class="settings-item" @click="openSubtitleSubMenu()">
                                                <div class="flex items-center justify-between w-full">
                                                    <div class="flex items-center gap-3">
                                                        <svg class="fill-transparent w-5 h-5">
                                                            <use xlink:href="#icon-subtitles"></use>
                                                        </svg>
                                                        <span>زیرنویس</span>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <span class="text-sm text-gray-300" x-text="currentSubtitleLabel"></span>
                                                        <svg class="fill-transparent w-3.5 h-3.5">
                                                            <use xlink:href="#icon-alt-arrow-left"></use>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </button>
                                        @endif

                                        <!-- دوبله -->
                                        @if($dubs->count() > 0)
                                            <button class="settings-item" @click="openDubSubMenu()">
                                                <div class="flex items-center justify-between w-full">
                                                    <div class="flex items-center gap-3">
                                                        <svg class="fill-transparent w-5 h-5">
                                                            <use xlink:href="#icon-microphone-2"></use>
                                                        </svg>
                                                        <span>دوبله</span>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <span class="text-sm text-gray-300" x-text="currentDubLabel"></span>
                                                        <svg class="fill-transparent w-3.5 h-3.5">
                                                            <use xlink:href="#icon-alt-arrow-left"></use>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </button>
                                        @endif

                                        <!-- حروف -->
                                        <button class="settings-item !hidden" @click="toggleCaptions()">
                                            <div class="flex items-center justify-between w-full">
                                                <div class="flex items-center gap-3">
                                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            d="M19 4H5a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2zm0 14H5V6h14v12zM7 15h3c.55 0 1-.45 1-1v-1H9.5v.5h-2v-3h2v.5H11v-1c0-.55-.45-1-1-1H7c-.55 0-1 .45-1 1v4c0 .55.45 1 1 1zm7 0h4c.55 0 1-.45 1-1v-4c0-.55-.45-1-1-1h-4c-.55 0-1 .45-1 1v4c0 .55.45 1 1 1zm.5-4.5h3v3h-3v-3z"/>
                                                    </svg>
                                                    <span>حروف</span>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                </div>

                                <!-- منوی کیفیت -->
                                <div class="settings-submenu" x-show="showQualitySubMenu">
                                    <div class="settings-header">
                                        <div class="title-and-close group transition-all !cursor-pointer" @click="closeSubMenus()">
                                            <h3 class="text-white font-medium">کیفیت</h3>
                                            <button class="settings-back group-hover:translate-x-0.5 !transition-all !duration-200">
                                                <svg class="w-5 h-5 fill-transparent" >
                                                    <use xlink:href="#icon-alt-arrow-right"></use>
                                                </svg>
                                            </button>
                                        </div>
{{--                                        <button class="settings-back" @click="closeSubMenus()">--}}
{{--                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">--}}
{{--                                                <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>--}}
{{--                                            </svg>--}}
{{--                                        </button>--}}
{{--                                        <h3 class="text-white font-medium">کیفیت</h3>--}}
{{--                                        <div class="w-5 h-5"></div> <!-- برای بالانس -->--}}
                                    </div>

                                    <div class="settings-items">
                                        @foreach($qualities as $quality)
                                            <button
                                                @click="changeQuality({{ $quality->id }})"
                                                :class="{
                                                        'active': currentQualityId == {{ $quality->id }},
                                                        'inactive': currentQualityId != {{ $quality->id }}
                                                }"
                                                class="settings-option"
                                            >
                                                <div class="flex items-center justify-between w-full">
                                                    <span>{{ $quality->quality }}</span>
                                                    <span x-show="currentQualityId == {{ $quality->id }}"
                                                          class="text-white">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                </svg>
                            </span>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- منوی سرعت -->
                                <div class="settings-submenu" x-show="showSpeedSubMenu">
                                    <div class="settings-header">
                                        <div class="title-and-close group transition-all !cursor-pointer" @click="closeSubMenus()">
                                            <h3 class="text-white font-medium">سرعت پخش</h3>
                                            <button class="settings-back group-hover:translate-x-0.5 !transition-all !duration-200">
                                                <svg class="w-5 h-5 fill-transparent" >
                                                    <use xlink:href="#icon-alt-arrow-right"></use>
                                                </svg>
                                            </button>
                                        </div>
{{--                                        <button class="settings-back" @click="closeSubMenus()">--}}
{{--                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">--}}
{{--                                                <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>--}}
{{--                                            </svg>--}}
{{--                                        </button>--}}
{{--                                        <h3 class="text-white font-medium"></h3>--}}
{{--                                        <div class="w-5 h-5"></div>--}}
                                    </div>

                                    <div class="settings-items">
                                        <button
                                            @click="setSpeed(2)"
{{--                                            :class="{ 'active': currentSpeed == 2 }"--}}
                                            :class="{
                                                        'active': currentSpeed == 2,
                                                        'inactive': currentSpeed != 2
                                                }"
                                            class="settings-option"
                                        >
                                            <div class="flex items-center justify-between w-full">
                                                <span>2x</span>
{{--                                                <span class="text-xs opacity-70">سریع</span>--}}
                                                <span x-show="currentSpeed == 2" class="text-white">
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                                        </svg>
                                                </span>
                                            </div>
                                        </button>

                                        <button
                                            @click="setSpeed(1.5)"
{{--                                            :class="{ 'active': currentSpeed == 1.5 }"--}}
                                            :class="{
                                                        'active': currentSpeed == 1.5,
                                                        'inactive': currentSpeed != 1.5
                                                }"
                                            class="settings-option"
                                        >
                                            <div class="flex items-center justify-between w-full">
                                                <span>1.5x</span>
{{--                                                <span class="text-xs opacity-70">نسبتاً سریع</span>--}}
                                                <span x-show="currentSpeed == 1.5" class="text-white">
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                                        </svg>
                                                </span>
                                            </div>
                                        </button>

                                        <button
                                            @click="setSpeed(1)"
{{--                                            :class="{ 'active': currentSpeed == 1 }"--}}
                                            :class="{
                                                        'active': currentSpeed == 1,
                                                        'inactive': currentSpeed != 1
                                                }"
                                            class="settings-option"
                                        >
                                            <div class="flex items-center justify-between w-full">
                                                <span>1x</span>
{{--                                                <span class="text-xs opacity-70"></span>--}}
                                                <span x-show="currentSpeed == 1" class="text-white">
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                                        </svg>
                                                </span>
                                            </div>
                                        </button>

                                        <button
                                            @click="setSpeed(0.75)"
{{--                                            :class="{ 'active': currentSpeed == 0.75 }"--}}
                                            :class="{
                                                        'active': currentSpeed == 0.75,
                                                        'inactive': currentSpeed != 0.75
                                                }"
                                            class="settings-option"
                                        >
                                            <div class="flex items-center justify-between w-full">
                                                <span>0.75x</span>
{{--                                                <span class="text-xs opacity-70">آهسته</span>--}}
                                                <span x-show="currentSpeed == 0.75" class="text-white">
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                                        </svg>
                                                </span>
                                            </div>
                                        </button>

                                        <button
                                            @click="setSpeed(0.5)"
{{--                                            :class="{ 'active': currentSpeed == 0.5 }"--}}
                                            :class="{
                                                        'active': currentSpeed == 0.5,
                                                        'inactive': currentSpeed != 0.5
                                                }"
                                            class="settings-option"
                                        >
                                            <div class="flex items-center justify-between w-full">
                                                <span>0.5x</span>
{{--                                                <span class="text-xs opacity-70">خیلی آهسته</span>--}}
                                                <span x-show="currentSpeed == 0.5" class="text-white">
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                                        </svg>
                                                </span>
                                            </div>
                                        </button>
                                    </div>
                                </div>

                                <!-- منوی زیرنویس -->
                                <div class="settings-submenu" x-show="showSubtitleSubMenu">
                                    <div class="settings-header justify-between">
                                        <div>
                                            <span>تنظیمات</span>
                                        </div>
                                        <div class="title-and-close group transition-all !cursor-pointer" @click="closeSubMenus()">
                                            <h3 class="text-white font-medium">زیرنویس</h3>
                                            <button class="settings-back group-hover:translate-x-0.5 !transition-all !duration-200">
                                                <svg class="w-5 h-5 fill-transparent" >
                                                    <use xlink:href="#icon-alt-arrow-right"></use>
                                                </svg>
                                            </button>
                                        </div>
{{--                                        <button class="settings-back" @click="closeSubMenus()">--}}
{{--                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">--}}
{{--                                                <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>--}}
{{--                                            </svg>--}}
{{--                                        </button>--}}
{{--                                        <h3 class="text-white font-medium"></h3>--}}
{{--                                        <div class="w-5 h-5"></div>--}}
                                    </div>

                                    <div class="settings-items">
                                        <!-- غیرفعال -->
                                        <button
                                            @click="changeSubtitle(null)"
                                            :class="{
                                                    'active': currentSubtitleId === null,
                                                    'inactive': currentSubtitleId !== null
                                            }"
                                            class="settings-option"
                                        >
                                            <div class="flex items-center justify-between w-full">
                                                <span>غیرفعال</span>
                                                <span x-show="currentSubtitleId === null" class="text-white">
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                                        </svg>
                                                </span>
                                            </div>
                                        </button>

                                        @foreach($subtitles as $subtitle)
                                            <button
                                                @click="changeSubtitle({{ $subtitle->id }})"
                                                :class="{
                                                        'active': currentSubtitleId == {{ $subtitle->id }},
                                                        'inactive': currentSubtitleId != {{ $subtitle->id }}
                                                }"
                                                class="settings-option"
                                            >
                                                <div class="flex items-center justify-between w-full">
                                                    <span>{{ $subtitle->title ?? $this->getLanguageName($subtitle->language) }}</span>
                                                    <span x-show="currentSubtitleId == {{ $subtitle->id }}" class="text-purple-400">
                                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                                            </svg>
                                                    </span>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- منوی دوبله -->
                                <div class="settings-submenu" x-show="showDubSubMenu">
                                    <div class="settings-header">
                                        <div class="title-and-close group transition-all !cursor-pointer" @click="closeSubMenus()">
                                            <h3 class="text-white font-medium">دوبله</h3>
                                            <button class="settings-back group-hover:translate-x-0.5 !transition-all !duration-200">
                                                <svg class="w-5 h-5 fill-transparent" >
                                                    <use xlink:href="#icon-alt-arrow-right"></use>
                                                </svg>
                                            </button>
                                        </div>
{{--                                        <button class="settings-back" @click="closeSubMenus()">--}}
{{--                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">--}}
{{--                                                <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>--}}
{{--                                            </svg>--}}
{{--                                        </button>--}}
{{--                                        <h3 class="text-white font-medium"></h3>--}}
{{--                                        <div class="w-5 h-5"></div>--}}
                                    </div>

                                    <div class="settings-items">
                                        <!-- اصلی -->
                                        <button
                                            @click="changeDub(null)"
                                            :class="{
                                                    'active': currentDubId === null,
                                                    'inactive': currentDubId !== null
                                            }"
                                            class="settings-option"
                                        >
                                            <div class="flex items-center justify-between w-full">
                                                <span>اصلی</span>
                                                <span x-show="currentDubId === null" class="text-white">
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                                        </svg>
                                                </span>
                                            </div>
                                        </button>

                                        @foreach($dubs as $dub)
                                            <button
                                                @click="changeDub({{ $dub->id }})"
                                                :class="{
                                                        'active': currentDubId == {{ $dub->id }},
                                                        'inactive': currentDubId != {{ $dub->id }}
                                                }"
                                                class="settings-option"
                                            >
                                                <div class="flex items-center justify-between w-full">
                                                    <span>{{ $dub->title ?? $this->getLanguageName($dub->language) }}</span>
                                                    <span x-show="currentDubId == {{ $dub->id }}" class="text-purple-400">
                                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                                            </svg>
                                                    </span>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Picture in Picture -->
                        <button class="control-btn" @click.stop="togglePip()" :title="'تصویر در تصویر'"
                                x-show="isPipSupported">
                            <svg class="fill-transparent">
                                <use xlink:href="#icon-pip"></use>
                            </svg>
                        </button>

                        {{--                        <!-- تمام صفحه -->--}}
                        <button class="control-btn" @click.stop="toggleFullscreen()"
                                :title="isFullscreen ? 'خروج از تمام صفحه (F)' : 'تمام صفحه (F)'">
                            <svg class="fill-transparent" x-show="!isFullscreen">
                                <use xlink:href="#icon-full-screen"></use>
                            </svg>
                            <svg class="fill-transparent" x-show="isFullscreen">
                                <use xlink:href="#icon-quit-full-screen"></use>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function videoPlayer(initialQualityId) {
        return {
            // Player state
            player: null,
            isPlaying: false,
            currentTime: 0,
            duration: 0,
            volume: 0.8,
            isMuted: false,
            currentSpeed: 1,
            isFullscreen: false,
            showControls: true,
            showSpeedMenu: false,
            showQualityMenu: false,
            showQualityPreview: true,
            isLoading: false,
            loadingText: 'در حال بارگذاری...',
            subtitlesEnabled: {{ $video->is_sub ? 'true' : 'false' }},
            savedTimeForSeek: 0,

            // Volume dragging state
            isDraggingVolume: false,
            volumeSliderRect: null,

            // Timeline
            progressPercent: 0,
            timelineTooltipLeft: 0,
            timelineTooltipTime: 0,

            // Quality management
            currentQualityId: null,
            currentQualityLabel: 'نامشخص',

            isChangingQuality: false,
            wasPlayingBeforeChange: false,

            // Controls timer
            controlsTimer: null,

            showSettingsMenu: false,
            showQualitySubMenu: false,
            showSpeedSubMenu: false,
            showSubtitleSubMenu: false,
            showDubSubMenu: false,

            // Subtitle state
            currentSubtitleId: null,
            currentSubtitleLabel: 'غیرفعال',
            showSubtitleMenu: false,

            // Dub state
            currentDubId: null,
            currentDubLabel: 'اصلی',
            showDubMenu: false,
            currentAudio: null,
            wasAudioPlayingBeforeSeek: false,

            // حل مشکل فایرفاکس - اضافه کردن flag برای پیگیری وضعیت
            isFirefox: /firefox|fxios/i.test(navigator.userAgent),
            qualityChangeTimeout: null,
            maxRetryAttempts: 3,
            currentRetryAttempt: 0,

            // Initialization
            async initPlayer() {
                try {
                    this.player = this.$refs.videoElement;

                    // مقداردهی اولیه کیفیت
                    this.currentQualityId = parseInt(initialQualityId);

                    // مقداردهی اولیه زیرنویس و دوبله
                    this.currentSubtitleId = {{ $selectedSubtitleId ?? 'null' }};
                    this.currentDubId = {{ $selectedDubId ?? 'null' }};

                    // تنظیم label اولیه
                    this.setInitialLabels();

                    // Setup dub audio sync
                    this.setupDubSync();

                    this.setupInitialSubtitles();

                    // پیدا کردن label اولیه از PHP
                    const initialQuality = @json($qualities->firstWhere('id', $currentQualityId));
                    this.currentQualityLabel = initialQuality ? initialQuality.quality : 'نامشخص';

                    console.log('🎬 Player initialized:', {
                        id: this.currentQualityId,
                        label: this.currentQualityLabel,
                        isFirefox: this.isFirefox
                    });

                    // Check PIP support
                    this.isPipSupported = 'pictureInPictureEnabled' in document;

                    // Set initial volume and speed
                    this.player.volume = this.volume;
                    this.player.playbackRate = this.currentSpeed;

                    // اضافه کردن event listener برای فایرفاکس
                    if (this.isFirefox) {
                        this.setupFirefoxCompatibility();
                    }

                    // Listen for Livewire events
                    Livewire.on('qualityChanged', (data) => {
                        console.log('📡 Quality changed event received:', data);
                        this.handleQualityChanged(data);
                    });

                    // Setup volume slider events
                    this.setupVolumeSlider();

                    // Start controls timer
                    this.startControlsTimer();

                    // Hide quality preview after 3 seconds
                    setTimeout(() => {
                        this.showQualityPreview = false;
                    }, 3000);

                    // اضافه کردن event listener برای errorهای احتمالی
                    this.player.addEventListener('error', (e) => {
                        console.error('Video element error:', e);
                        this.handleVideoError(e);
                    });

                    // اضافه کردن event listener برای stalled (گیر کردن)
                    this.player.addEventListener('stalled', (e) => {
                        console.warn('Video stalled, retrying...');
                        this.handleStalledVideo();
                    });

                } catch (error) {
                    console.error('Error initializing player:', error);
                }
            },

            setupFirefoxCompatibility() {
                // اضافه کردن ویژگی‌های خاص برای فایرفاکس
                this.player.setAttribute('mozDrmHdcpLevel', '0');
                this.player.setAttribute('mozMediaSource', 'true');

                // تنظیم preload مناسب برای فایرفاکس
                this.player.preload = 'auto';

                // اضافه کردن fallback برای errorها
                this.player.addEventListener('error', (e) => {
                    const errorCode = this.player.error ? this.player.error.code : 0;
                    console.error('Firefox video error:', errorCode);

                    // در صورت خطا، src رو مجدداً تنظیم کن
                    if (errorCode === 4 && this.currentRetryAttempt < this.maxRetryAttempts) {
                        this.currentRetryAttempt++;
                        console.log(`Retry attempt ${this.currentRetryAttempt} for Firefox`);
                        setTimeout(() => {
                            this.player.src = "{{ $streamUrl }}";
                            this.player.load();
                        }, 1000 * this.currentRetryAttempt);
                    }
                });
            },

            setupInitialSubtitles() {
                // غیرفعال کردن همه trackها اول
                const tracks = this.player.textTracks;
                for (let i = 0; i < tracks.length; i++) {
                    tracks[i].mode = 'disabled';
                }

                // اگر زیرنویس انتخاب شده‌ای داریم، اون رو فعال کنیم
                if (this.currentSubtitleId) {
                    setTimeout(() => {
                        this.activateSelectedSubtitle();
                    }, 500);
                }
            },

            activateSelectedSubtitle() {
                if (!this.currentSubtitleId) return;

                const tracks = this.player.textTracks;
                for (let i = 0; i < tracks.length; i++) {
                    const trackId = tracks[i].id;
                    if (trackId === `subtitle-${this.currentSubtitleId}`) {
                        tracks[i].mode = 'showing';
                        console.log('✅ Activated subtitle:', this.currentSubtitleId);
                        break;
                    }
                }
            },

            setInitialLabels() {
                // زیرنویس
                if (this.currentSubtitleId) {
                    const sub = @json($subtitles->firstWhere('id', $selectedSubtitleId));
                    this.currentSubtitleLabel = sub ? (sub.title || this.getLanguageName(sub.language)) : 'غیرفعال';
                }

                // دوبله
                if (this.currentDubId) {
                    const dub = @json($dubs->firstWhere('id', $selectedDubId));
                    this.currentDubLabel = dub ? (dub.title || this.getLanguageName(dub.language)) : 'اصلی';
                }
            },

            getLanguageName(code) {
                const languages = {
                    'fa': 'فارسی',
                    'en': 'English',
                    'ar': 'العربیة',
                    'tr': 'Türkçe'
                };
                return languages[code] || code;
            },

            // زیرنویس‌ها
            toggleSubtitleMenu() {
                this.showSubtitleMenu = !this.showSubtitleMenu;
                this.showSpeedMenu = false;
                this.showQualityMenu = false;
                this.showDubMenu = false;
            },

            async changeSubtitle(subtitleId) {
                console.log('🔄 Changing subtitle to:', subtitleId);

                // اول همه زیرنویس‌ها رو غیرفعال کن
                const tracks = this.player.textTracks;
                for (let i = 0; i < tracks.length; i++) {
                    tracks[i].mode = 'disabled';
                }

                // اگر null بود یعنی غیرفعال کردن
                if (!subtitleId) {
                    this.currentSubtitleId = null;
                    this.currentSubtitleLabel = 'غیرفعال';
                    this.showSubtitleMenu = false;

                    this.showControls = true;
                    // اگر منوی تنظیمات باز نیست، تایمر رو ریست کن
                    if (!this.showSettingsMenu) {
                        this.resetControlsTimer();
                    } else {
                        clearTimeout(this.controlsTimer);
                    }
                    return;
                }

                try {
                    const response = await @this.call('changeSubtitle', subtitleId);

                    if (response.success) {
                        this.currentSubtitleId = response.id;
                        this.currentSubtitleLabel = response.label;

                        // فعال کردن track مربوطه
                        setTimeout(() => {
                            this.activateSelectedSubtitle();
                        }, 100);

                        this.showSubtitleMenu = false;
                        this.closeSubMenus();
                        this.showSettingsMenu = false;

                        this.showControls = true;
                        this.resetControlsTimer();

                        // نمایش پیام موفقیت
                        this.showSubtitleChangedMessage(response.label);
                    }
                } catch (error) {
                    console.error('❌ Error changing subtitle:', error);
                    this.activateSelectedSubtitle();
                }
            },

            showSubtitleChangedMessage(label) {
                const message = `زیرنویس به ${label} تغییر کرد`;
                console.log('📝', message);
            },

            // دوبله‌ها
            toggleDubMenu() {
                this.showDubMenu = !this.showDubMenu;
                this.showSpeedMenu = false;
                this.showQualityMenu = false;
                this.showSubtitleMenu = false;
            },

            async changeDub(dubId) {
                console.log('🔄 Changing dub to:', dubId);

                try {
                    const response = await @this.call('changeDub', dubId);

                    if (response.success) {
                        this.currentDubId = response.id;
                        this.currentDubLabel = response.label;

                        // تغییر صدا
                        await this.applyDubChange(response);

                        this.showDubMenu = false;
                        this.closeSubMenus();
                        this.showSettingsMenu = false;

                        // کنترلرها رو فعال کن
                        this.showControls = true;
                        this.resetControlsTimer();
                    }
                } catch (error) {
                    console.error('❌ Error changing dub:', error);
                }
            },

            setupDubSync() {
                // تنظیم event handler برای sync صداها
                this.player.ontimeupdate = () => {
                    this.syncDubAudio();
                };

                this.player.onseeking = () => {
                    this.handleVideoSeeking();
                };

                this.player.onseeked = () => {
                    this.handleVideoSeeked();
                };

                this.player.onplay = () => {
                    if (this.currentAudio && this.currentDubId) {
                        this.currentAudio.play().catch(e => console.log('Dub audio play error:', e));
                    }
                };

                this.player.onpause = () => {
                    if (this.currentAudio) {
                        this.currentAudio.pause();
                    }
                };

                this.player.onvolumechange = () => {
                    if (this.currentAudio) {
                        this.currentAudio.volume = this.player.volume;
                    }
                };
            },

            handleVideoSeeking() {
                // هنگام seek کردن ویدیو، audio رو هم pause کن
                if (this.currentAudio && this.currentDubId && !this.currentAudio.paused) {
                    this.currentAudio.pause();
                    this.wasAudioPlayingBeforeSeek = true;
                } else {
                    this.wasAudioPlayingBeforeSeek = false;
                }
            },

            handleVideoSeeked() {
                // بعد از اتمام seek، audio رو sync کن
                if (this.currentAudio && this.currentDubId) {
                    this.currentAudio.currentTime = this.player.currentTime;

                    // اگر audio در حال پخش بود، دوباره شروع کن
                    if (this.wasAudioPlayingBeforeSeek) {
                        setTimeout(() => {
                            this.currentAudio.play().catch(e => {
                                console.log('Dub audio play after seek error:', e);
                            });
                        }, 100);
                    }
                }
            },

            syncDubAudio() {
                if (this.currentAudio && this.currentDubId && !this.currentAudio.paused) {
                    const timeDiff = Math.abs(this.player.currentTime - this.currentAudio.currentTime);

                    // اگر اختلاف زمان بیشتر از 0.2 ثانیه شد، sync کن
                    if (timeDiff > 0.2) {
                        this.currentAudio.currentTime = this.player.currentTime;
                    }
                }
            },

            async applyDubChange(dubData) {
                // 1) اگر صدا قبلاً پخش می‌شد → قطع کن
                if (this.currentAudio) {
                    this.currentAudio.pause();
                    this.currentAudio = null;
                }

                // 2) اگر دوبله غیرفعال شد
                if (!dubData.id) {
                    this.player.muted = false;
                    return;
                }

                // 3) لود فایل صوتی جدید
                try {
                    const audioElement = this.$refs[`dub-${dubData.id}`];

                    if (!audioElement) {
                        console.error('Audio element not found');
                        return;
                    }

                    // تنظیم src اگر هنوز تنظیم نشده
                    if (!audioElement.src && dubData.url) {
                        audioElement.src = dubData.url;
                    }

                    // اضافه کردن هندلر برای خطاهای audio
                    audioElement.onerror = (e) => {
                        console.error('Dub audio error:', e);
                        this.player.muted = false;
                    };

                    // sync زمان
                    audioElement.currentTime = this.player.currentTime;
                    audioElement.volume = this.player.volume;

                    // بی‌صدا کردن ویدیو اصلی
                    this.player.muted = true;

                    // ذخیره reference
                    this.currentAudio = audioElement;

                    // پخش اگر ویدیو در حال پخش هست
                    if (this.isPlaying) {
                        await audioElement.play();
                    }

                } catch (error) {
                    console.error('Error applying dub:', error);
                    this.player.muted = false;
                }
            },

            // متد جدید برای تنظیم Slider Volume
            setupVolumeSlider() {
                const slider = this.$refs.volumeSlider;
                if (!slider) return;

                // Mouse events
                slider.addEventListener('mousedown', (e) => this.startVolumeDrag(e));
                document.addEventListener('mousemove', (e) => this.handleVolumeDrag(e));
                document.addEventListener('mouseup', () => this.stopVolumeDrag());

                // Touch events برای موبایل
                slider.addEventListener('touchstart', (e) => {
                    e.preventDefault();
                    this.startVolumeDrag(e.touches[0]);
                });
                document.addEventListener('touchmove', (e) => {
                    e.preventDefault();
                    this.handleVolumeDrag(e.touches[0]);
                });
                document.addEventListener('touchend', () => this.stopVolumeDrag());

                // کلیک ساده هم کار کنه
                slider.addEventListener('click', (e) => {
                    if (!this.isDraggingVolume) {
                        this.setVolumeFromEvent(e);
                    }
                });
            },

            startVolumeDrag(event) {
                this.isDraggingVolume = true;
                this.volumeSliderRect = this.$refs.volumeSlider.getBoundingClientRect();
                this.setVolumeFromEvent(event);
                this.showControls = true;
                this.resetControlsTimer();
            },

            handleVolumeDrag(event) {
                if (!this.isDraggingVolume) return;
                this.setVolumeFromEvent(event);
            },

            stopVolumeDrag() {
                this.isDraggingVolume = false;
                this.volumeSliderRect = null;
            },

            setVolumeFromEvent(event) {
                const slider = this.$refs.volumeSlider;
                if (!slider) return;

                const rect = this.volumeSliderRect || slider.getBoundingClientRect();
                let clientX;

                if (event.type.includes('touch')) {
                    clientX = event.clientX || (event.touches && event.touches[0].clientX);
                } else {
                    clientX = event.clientX;
                }

                if (!clientX) return;

                let percent = (clientX - rect.left) / rect.width;
                percent = Math.max(0, Math.min(1, percent));

                this.volume = parseFloat(percent.toFixed(2));
                this.player.volume = this.volume;
                this.isMuted = this.volume === 0;

                this.showControls = true;
                this.resetControlsTimer();
            },

            // متد برای گرفتن لیبل کیفیت
            getCurrentQualityLabel() {
                return this.currentQualityLabel;
            },

            // متد جدید برای فرمت زمان به صورت ساعت:دقیقه:ثانیه
            formatTimeExtended(seconds) {
                if (!seconds || seconds < 0) return '0:00';

                const hours = Math.floor(seconds / 3600);
                const mins = Math.floor((seconds % 3600) / 60);
                const secs = Math.floor(seconds % 60);

                if (hours > 0) {
                    return `${hours}:${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
                } else {
                    return `${mins}:${secs.toString().padStart(2, '0')}`;
                }
            },

            startControlsTimer() {
                clearTimeout(this.controlsTimer);
                this.controlsTimer = setTimeout(() => {
                    if (this.isPlaying && !this.showSettingsMenu) {
                        this.showControls = false;
                    }
                }, 3000);
            },

            resetControlsTimer() {
                this.showControls = true;
                if (!this.showSettingsMenu) {
                    this.startControlsTimer();
                } else {
                    clearTimeout(this.controlsTimer);
                }
            },

            formatTime(seconds) {
                if (!seconds || seconds < 0) return '0:00';
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return `${mins}:${secs.toString().padStart(2, '0')}`;
            },

            // Event handlers اصلاح شده
            onWaiting(event) {
                if (!this.isChangingQuality) {
                    this.isLoading = true;
                    this.loadingText = 'در حال بارگذاری...';
                }
            },

            onTimeUpdate(event) {
                this.currentTime = this.player.currentTime;
                this.duration = this.player.duration;
                if (this.duration > 0) {
                    this.progressPercent = (this.currentTime / this.duration) * 100;
                }
            },

            onLoadStart(event) {
                if (!this.isChangingQuality) {
                    this.isLoading = true;
                    this.loadingText = 'در حال بارگذاری...';
                }
            },

            onSeeking(event) {
                if (!this.isChangingQuality) {
                    this.isLoading = true;
                    this.loadingText = 'در حال بارگذاری...';
                }
            },

            onSeeked(event) {
                setTimeout(() => {
                    if (!this.isChangingQuality) {
                        this.isLoading = false;
                    }
                    if (this.currentAudio && this.currentDubId) {
                        this.currentAudio.currentTime = this.player.currentTime;
                    }
                }, 500);
            },

            onCanPlay(event) {
                console.log('✅ Video can play');

                if (this.isChangingQuality && this.savedTimeForSeek > 0) {
                    setTimeout(() => {
                        this.seekToSavedTime();
                    }, 500);
                } else {
                    this.isLoading = false;
                }

                this.setupInitialSubtitles();
            },

            onPlaying(event) {
                this.isPlaying = true;
                this.isLoading = false;
                this.currentRetryAttempt = 0; // Reset retry attempts on successful play
            },

            onPause(event) {
                this.isPlaying = false;
            },

            onLoadedMetadata(event) {
                this.duration = this.player.duration;
                setTimeout(() => {
                    this.setupInitialSubtitles();
                }, 300);
            },

            onError(event) {
                console.error('❌ Video error:', this.player.error);
                this.isLoading = false;
                this.isChangingQuality = false;
            },

            handleVideoError(event) {
                console.error('Video error handler:', this.player.error);
                this.isLoading = false;
                this.isChangingQuality = false;

                // تایم‌اوت quality change رو پاک کن
                if (this.qualityChangeTimeout) {
                    clearTimeout(this.qualityChangeTimeout);
                    this.qualityChangeTimeout = null;
                }
            },

            handleStalledVideo() {
                // اگر ویدیو گیر کرده، دوباره تلاش کن
                if (this.isPlaying && !this.isLoading) {
                    console.log('Video stalled, attempting to recover...');
                    setTimeout(() => {
                        if (this.player.paused && this.wasPlayingBeforeChange) {
                            this.player.play().catch(e => {
                                console.log('Failed to recover from stall:', e);
                            });
                        }
                    }, 1000);
                }
            },

            // Timeline controls
            updateTimeTooltip(event) {
                if (!this.duration) return;

                const timeline = this.$refs.timeline;
                const rect = timeline.getBoundingClientRect();
                const percent = Math.min(Math.max((event.clientX - rect.left) / rect.width, 0), 1);
                this.timelineTooltipLeft = (event.clientX - rect.left);
                this.timelineTooltipTime = percent * this.duration;
            },

            seekVideo(event) {
                if (!this.duration) return;

                // 1. متوقف کردن صوت دوبله اگر در حال پخش است
                let wasDubPlaying = false;
                if (this.currentAudio && this.currentDubId) {
                    wasDubPlaying = !this.currentAudio.paused;
                    if (wasDubPlaying) {
                        this.currentAudio.pause();
                    }
                }

                const timeline = this.$refs.timeline;
                const rect = timeline.getBoundingClientRect();
                const percent = Math.min(Math.max((event.clientX - rect.left) / rect.width, 0), 1);
                const newTime = percent * this.duration;

                // 2. تنظیم زمان جدید برای ویدیو
                this.player.currentTime = newTime;
                this.currentTime = newTime;

                // 3. هماهنگ کردن زمان دوبله
                if (this.currentAudio && this.currentDubId) {
                    this.currentAudio.currentTime = newTime;

                    // 4. اگر دوبله در حال پخش بود، دوباره شروع کن
                    if (wasDubPlaying) {
                        setTimeout(() => {
                            this.currentAudio.play().catch(e => {
                                console.log('Dub audio play after seek error:', e);
                            });
                        }, 50);
                    }
                }
            },

            togglePlayOnClick(event) {
                if (event.target.classList.contains('play-overlay') ||
                    event.target.closest('.play-overlay')) {
                    this.togglePlay();
                }
            },

            toggleSettingsMenu() {
                this.showSettingsMenu = !this.showSettingsMenu;
                this.showSpeedMenu = false;
                this.showQualityMenu = false;
                this.closeSubMenus();

                if (this.showSettingsMenu) {
                    this.showControls = true;
                    this.resetControlsTimer();
                } else {
                    this.resetControlsTimer();
                }
            },

            handleSettingsMenuMouseMove(event) {
                this.showControls = true;
                clearTimeout(this.controlsTimer);
            },

            openQualitySubMenu() {
                this.showQualitySubMenu = true;
                this.showSpeedSubMenu = false;
                this.showSubtitleSubMenu = false;
                this.showDubSubMenu = false;
                this.showControls = true;
                clearTimeout(this.controlsTimer);
            },

            openSpeedSubMenu() {
                this.showSpeedSubMenu = true;
                this.showQualitySubMenu = false;
                this.showSubtitleSubMenu = false;
                this.showDubSubMenu = false;
                this.showControls = true;
                clearTimeout(this.controlsTimer);
            },

            openSubtitleSubMenu() {
                this.showSubtitleSubMenu = true;
                this.showSpeedSubMenu = false;
                this.showQualitySubMenu = false;
                this.showDubSubMenu = false;
                this.showControls = true;
                clearTimeout(this.controlsTimer);
            },

            openDubSubMenu() {
                this.showDubSubMenu = true;
                this.showSpeedSubMenu = false;
                this.showQualitySubMenu = false;
                this.showSubtitleSubMenu = false;
                this.showControls = true;
                clearTimeout(this.controlsTimer);
            },

            closeSubMenus() {
                this.showQualitySubMenu = false;
                this.showSpeedSubMenu = false;
                this.showSubtitleSubMenu = false;
                this.showDubSubMenu = false;
                if (this.showSettingsMenu) {
                    clearTimeout(this.controlsTimer);
                }
            },

            async togglePlay() {
                try {
                    if (this.isPlaying) {
                        this.player.pause();
                        if (this.currentAudio) {
                            this.currentAudio.pause();
                        }
                    } else {
                        await this.player.play();
                        if (this.currentAudio && this.currentDubId) {
                            await this.currentAudio.play();
                        }
                        this.showControls = true;
                        this.resetControlsTimer();
                    }
                } catch (error) {
                    console.error('Play/pause error:', error);
                }
            },

            async playVideo() {
                try {
                    await this.player.play();
                    this.isPlaying = true;
                    this.showControls = true;
                    this.resetControlsTimer();
                } catch (error) {
                    console.error('Play error:', error);
                }
            },

            skipBackward() {
                this.player.currentTime -= 10;
            },

            skipForward() {
                this.player.currentTime += 10;
            },

            toggleMute() {
                if (this.volume === 0) {
                    this.volume = this.previousVolume || 0.8;
                } else {
                    this.previousVolume = this.volume;
                    this.volume = 0;
                }

                this.player.volume = this.volume;
                this.isMuted = this.volume === 0;
                this.showControls = true;
                this.resetControlsTimer();
            },

            setVolume(event) {
                this.setVolumeFromEvent(event);
            },

            toggleSpeedMenu() {
                this.showSpeedMenu = !this.showSpeedMenu;
                this.showQualityMenu = false;
            },

            setSpeed(speed) {
                this.currentSpeed = speed;
                this.player.playbackRate = speed;
                this.showSpeedMenu = false;
                this.closeSubMenus();
                this.showSettingsMenu = false;
                this.showControls = true;
                this.resetControlsTimer();
            },

            toggleQualityMenu() {
                this.showQualityMenu = !this.showQualityMenu;
                this.showSpeedMenu = false;
            },

            async changeQuality(qualityId) {
                const targetQualityId = parseInt(qualityId);
                console.log('🔄 Changing quality to:', targetQualityId);

                // پاک کردن تایم‌اوت قبلی
                if (this.qualityChangeTimeout) {
                    clearTimeout(this.qualityChangeTimeout);
                }

                // آپدیت موقت UI
                this.currentQualityLabel = '...در حال تغییر';

                // ذخیره وضعیت فعلی
                this.wasPlayingBeforeChange = this.isPlaying;
                if (this.isPlaying) {
                    this.player.pause();
                }

                // ذخیره زمان فعلی
                this.savedTimeForSeek = this.player.currentTime || 0;

                // نمایش loading با timeout
                this.isLoading = true;
                this.isChangingQuality = true;
                this.loadingText = 'در حال تغییر کیفیت...';
                this.showQualityMenu = false;

                // بستن منوها
                this.showSettingsMenu = false;
                this.closeSubMenus();

                // timeout برای جلوگیری از گیر کردن
                this.qualityChangeTimeout = setTimeout(() => {
                    if (this.isChangingQuality) {
                        console.warn('Quality change timeout, resetting...');
                        this.isLoading = false;
                        this.isChangingQuality = false;
                        this.savedTimeForSeek = 0;
                        this.wasPlayingBeforeChange = false;
                    }
                }, 10000); // 10 ثانیه timeout

                await this.$nextTick();

                try {
                    await @this.call('handleQualityChange', {
                        id: targetQualityId,
                        time: this.savedTimeForSeek
                    });
                } catch (error) {
                    console.error('❌ Error changing quality:', error);
                    this.isLoading = false;
                    this.isChangingQuality = false;

                    // پاک کردن تایم‌اوت
                    if (this.qualityChangeTimeout) {
                        clearTimeout(this.qualityChangeTimeout);
                        this.qualityChangeTimeout = null;
                    }
                }
            },

            async applyQualityChange(qualityId, directUrl, savedTime) {
                try {
                    console.log('🎯 Applying quality change to:', qualityId);

                    // تغییر src ویدیو
                    this.player.src = directUrl;

                    // برای فایرفاکس، load رو با تاخیر اجرا کن
                    if (this.isFirefox) {
                        setTimeout(() => {
                            this.player.load();
                        }, 100);
                    } else {
                        this.player.load();
                    }

                    // تنظیمات اولیه
                    this.player.volume = this.volume;
                    this.player.playbackRate = this.currentSpeed;
                    this.savedTimeForSeek = savedTime;

                    await this.$nextTick();

                } catch (error) {
                    console.error('❌ Error applying quality change:', error);
                    this.isLoading = false;
                    this.isChangingQuality = false;
                }
            },

            seekToSavedTime() {
                try {
                    // بررسی وضعیت ویدیو
                    if (this.player.readyState >= 2 && this.savedTimeForSeek > 0) {
                        let safeTime = this.savedTimeForSeek;
                        if (this.duration > 0) {
                            safeTime = Math.min(safeTime, this.duration - 0.1);
                        }

                        this.player.currentTime = safeTime;
                        this.currentTime = safeTime;

                        if (this.wasPlayingBeforeChange) {
                            setTimeout(() => {
                                this.player.play().catch(e => {
                                    console.log('Auto-play failed:', e);
                                    this.isLoading = false;
                                    this.isChangingQuality = false;
                                });
                            }, 800);
                        }

                        // تایم‌اوت برای اطمینان از reset شدن flagها
                        setTimeout(() => {
                            this.isLoading = false;
                            this.isChangingQuality = false;
                            this.savedTimeForSeek = 0;
                            this.wasPlayingBeforeChange = false;

                            // پاک کردن quality change timeout
                            if (this.qualityChangeTimeout) {
                                clearTimeout(this.qualityChangeTimeout);
                                this.qualityChangeTimeout = null;
                            }

                            console.log('✅ Quality change completed successfully');
                        }, 1500);

                    } else {
                        // اگر آماده نیست، دوباره تلاش کن
                        setTimeout(() => this.seekToSavedTime(), 300);
                    }
                } catch (error) {
                    console.error('Error seeking:', error);
                    this.isLoading = false;
                    this.isChangingQuality = false;
                    this.savedTimeForSeek = 0;
                    this.wasPlayingBeforeChange = false;

                    // پاک کردن تایم‌اوت
                    if (this.qualityChangeTimeout) {
                        clearTimeout(this.qualityChangeTimeout);
                        this.qualityChangeTimeout = null;
                    }
                }
            },

            async handleQualityChanged(data) {
                console.log('📡 Handling Livewire response:', data);

                let detail = data;
                if (data && data.detail) {
                    detail = data.detail;
                }

                const qualityId = parseInt(detail.qualityId || detail.quality_id);
                const directUrl = detail.directUrl || detail.direct_url;
                const qualityLabel = detail.qualityLabel || detail.quality_label;
                const savedTime = detail.currentTime || detail.current_time || this.savedTimeForSeek || 0;

                console.log('📋 Parsed data:', {
                    qualityId,
                    qualityLabel,
                    hasDirectUrl: !!directUrl,
                    savedTime
                });

                if (!qualityId || !directUrl) {
                    console.error('Missing data');
                    this.isLoading = false;
                    this.isChangingQuality = false;
                    return;
                }

                this.currentQualityId = qualityId;
                this.currentQualityLabel = qualityLabel || 'نامشخص';

                console.log('✅ Quality updated from backend:', {
                    id: this.currentQualityId,
                    label: this.currentQualityLabel
                });

                await this.$nextTick();
                await this.applyQualityChange(qualityId, directUrl, savedTime);

                // هماهنگ کردن audio با quality change
                if (this.currentAudio && this.currentDubId) {
                    this.currentAudio.currentTime = savedTime;
                    if (this.wasPlayingBeforeChange) {
                        setTimeout(() => {
                            this.currentAudio.play().catch(e => {
                                console.log('Dub audio play after quality change error:', e);
                            });
                        }, 1000);
                    }
                }

                setTimeout(() => {
                    this.showControls = true;
                    this.resetControlsTimer();
                }, 1000);
            },

            toggleSubtitles() {
                this.subtitlesEnabled = !this.subtitlesEnabled;
            },

            async togglePip() {
                try {
                    if (document.pictureInPictureElement === this.player) {
                        await document.exitPictureInPicture();
                    } else {
                        await this.player.requestPictureInPicture();
                    }
                } catch (error) {
                    console.error('PIP error:', error);
                }
            },

            toggleFullscreen() {
                const player = this.$refs.playerContainer;

                if (!document.fullscreenElement) {
                    if (player.requestFullscreen) {
                        player.requestFullscreen();
                    } else if (player.webkitRequestFullscreen) {
                        player.webkitRequestFullscreen();
                    } else if (player.mozRequestFullScreen) {
                        player.mozRequestFullScreen();
                    } else if (player.msRequestFullscreen) {
                        player.msRequestfullscreen();
                    }
                    this.isFullscreen = true;
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    } else if (document.webkitExitFullscreen) {
                        document.webkitExitFullscreen();
                    } else if (document.mozCancelFullScreen) {
                        document.mozCancelFullScreen();
                    } else if (document.msExitFullscreen) {
                        document.msExitFullscreen();
                    }
                    this.isFullscreen = false;
                }
            }
        }
    }

    // Initialize
    document.addEventListener('alpine:init', () => {
        Alpine.data('videoPlayer', videoPlayer);
    });
</script>
