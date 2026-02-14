<?php

namespace App\Livewire\Front;

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Services\VideoAccessService;
use App\Models\VideoQualities;
use App\Models\Movies;
use App\Models\Episode;
use App\Models\MediaExtra;

class VideoPlay extends Component
{
    public $media_type;
    public $media_id;
    public $quality_id;
    public $video;
    public $qualities = [];
    public $selectedQualityId;

    public $extras = [];
    public $selectedSubtitleId = null;
    public $selectedDubId = null;

    public function mount($media_type, $media_id, $quality_id, VideoAccessService $videoService)
    {
        $this->media_type = $media_type;
        $this->media_id = $media_id;
        $this->quality_id = $quality_id;
        $this->selectedQualityId = $quality_id;

        // دریافت کیفیت انتخاب شده
        $this->video = VideoQualities::find($quality_id);

        if (!$this->video) {
            abort(404, 'کیفیت ویدیو یافت نشد');
        }

        // بررسی دسترسی کاربر
        if (!$this->checkAccess($videoService)) {
            abort(403, 'شما دسترسی لازم برای مشاهده این ویدیو را ندارید');
        }

        // بارگیری کیفیت‌های موجود
        $this->loadQualities();
        $this->loadExtras();
    }

//    private function loadExtras()
//    {
//        $this->extras = MediaExtra::where('video_id', $this->media_id)
//            ->where('video_type', $this->media_type)
//            ->where('is_active', true)
//            ->orderBy('type')
//            ->orderBy('language')
//            ->get();
//
//        // تنظیم زیرنویس پیش‌فرض فارسی اگر وجود دارد
//        $defaultSubtitle = $this->extras
//            ->where('type', 'subtitle')
//            ->where('language', 'fa')
//            ->first();
//
//        if ($defaultSubtitle) {
//            $this->selectedSubtitleId = $defaultSubtitle->id;
//        }
//
//        // تنظیم دوبله پیش‌فرض فارسی اگر وجود دارد
//        $defaultDub = $this->extras
//            ->where('type', 'dub')
//            ->first();
//
//        if ($defaultDub) {
//            $this->selectedDubId = $defaultDub->id;
//        }
//    }

    private function loadExtras()
    {
        $this->extras = MediaExtra::where('video_id', $this->media_id)
            ->where('video_type', $this->media_type)
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('language')
            ->get();

        // حذف تنظیم دوبله پیش‌فرض فارسی
        // این باعث میشه همیشه اول صدای اصلی پخش بشه
        $this->selectedDubId = null;

        // فقط زیرنویس پیش‌فرض فارسی رو تنظیم کن
        $defaultSubtitle = $this->extras
            ->where('type', 'subtitle')
            ->where('language', 'fa')
            ->first();

        if ($defaultSubtitle) {
            $this->selectedSubtitleId = $defaultSubtitle->id;
        }
    }
    /**
     * گرفتن زیرنویس‌ها
     */
    public function getSubtitles()
    {
        return $this->extras->where('type', 'subtitle');
    }

    /**
     * گرفتن دوبله‌ها
     */
    public function getDubs()
    {
        return $this->extras->where('type', 'dub');
    }

    /**
     * تغییر زیرنویس
     */
    public function changeSubtitle($subtitleId = null)
    {
        $this->selectedSubtitleId = $subtitleId;

        if ($subtitleId) {
            $subtitle = MediaExtra::find($subtitleId);
            return [
                'success' => true,
                'id' => $subtitleId,
                'url' => $subtitle->file_url,
                'label' => $subtitle->title ?? $this->getLanguageName($subtitle->language),
                'language' => $subtitle->language
            ];
        }

        return [
            'success' => true,
            'id' => null,
            'url' => null,
            'label' => 'غیرفعال',
            'language' => null
        ];
    }

    /**
     * تغییر دوبله
     */
    public function changeDub($dubId = null)
    {
        $this->selectedDubId = $dubId;

        if ($dubId) {
            $dub = MediaExtra::find($dubId);
            return [
                'success' => true,
                'id' => $dubId,
                'url' => $dub->file_url,
                'label' => $dub->title ?? $this->getLanguageName($dub->language),
                'language' => $dub->language,
                'format' => $dub->format
            ];
        }

        return [
            'success' => true,
            'id' => null,
            'url' => null,
            'label' => 'اصلی',
            'language' => null
        ];
    }

    /**
     * گرفتن نام زبان
     */
    private function getLanguageName($code)
    {
        $languages = [
            'fa' => 'فارسی',
            'en' => 'English',
            'ar' => 'العربیة',
            'tr' => 'Türkçe',
        ];

        return $languages[$code] ?? $code;
    }


    /**
     * بررسی دسترسی کاربر
     */
    private function checkAccess(VideoAccessService $videoService): bool
    {
        // دریافت اطلاعات اصلی ویدیو (فیلم یا اپیزود)
        $videoInfo = $this->getVideoInfo();

        if (!$videoInfo) {
            return false;
        }

        // بررسی دسترسی با استفاده از سرویس
        return $videoService->checkAccess($videoInfo, auth()->id());
    }

    public function loadQualities()
    {
//        $this->qualities = VideoQualities::where('video_id', $this->media_id)
//            ->where('video_type', $this->media_type)
//            ->orderBy('quality' , 'desc')
//            ->get();
////            ->orderByRaw("
////                CASE quality
////                    WHEN '1080p' THEN 1
////                    WHEN '720p' THEN 2
////                    WHEN '480p' THEN 3
////                    WHEN '360p' THEN 4
////                    ELSE 5
////                END
////            ")
//            ->or
////            ->get();
        $this->qualities = VideoQualities::where('video_id', $this->media_id)
            ->where('video_type', $this->media_type)
            ->orderByRaw("CAST(SUBSTRING_INDEX(quality, 'p', 1) AS UNSIGNED) DESC")
            ->get();
    }

    /**
     * گرفتن لینک مستقیم برای کیفیت فعلی
     */
    public function getCurrentStreamUrl(VideoAccessService $videoService)
    {
        return $videoService->getDirectStreamUrl($this->selectedQualityId, auth()->id());
    }

    /**
     * تغییر کیفیت
     */
    public function changeQuality($qualityId, $currentTime = 0, VideoAccessService $videoService)
    {
        // پیدا کردن کیفیت جدید
        $newQuality = VideoQualities::find($qualityId);

        if (!$newQuality) {
            return [
                'success' => false,
                'message' => 'کیفیت انتخابی یافت نشد'
            ];
        }

        // بررسی دسترسی به کیفیت جدید
        if (!$videoService->checkAccess($this->getVideoInfo(), auth()->id())) {
            return [
                'success' => false,
                'message' => 'شما دسترسی لازم برای این کیفیت را ندارید'
            ];
        }

        // آپدیت کیفیت
        $this->selectedQualityId = $qualityId;
        $this->video = $newQuality;

        $directUrl = $videoService->getDirectStreamUrl($qualityId, auth()->id());

        return [
            'success' => true,
            'direct_url' => $directUrl,
            'quality_label' => $newQuality->quality, // ارسال label جداگانه
            'quality' => $newQuality,
            'quality_id' => (int)$qualityId,
            'current_time' => $currentTime
        ];
    }

    /**
     * هندلر برای تغییر کیفیت از JavaScript
     */
    public function handleQualityChange($data, VideoAccessService $videoService)
    {
        $qualityId = $data['id'] ?? $data;
        $currentTime = $data['time'] ?? 0;

        $result = $this->changeQuality($qualityId, $currentTime, $videoService);

        if (!$result['success']) {
            $this->dispatch('show-toast',
                type: 'error',
                message: $result['message']
            );
            return;
        }

        $this->dispatch('qualityChanged',
            directUrl: $result['direct_url'],
            currentTime: $currentTime,
            qualityId: (int)$qualityId,
            qualityLabel: $result['quality_label'], // ارسال label
            quality: $result['quality']
        );
    }

    /**
     * گرفتن اطلاعات اصلی ویدیو (فیلم یا اپیزود)
     */
    public function getVideoInfo()
    {
        try {
            if ($this->media_type === 'movie') {
                return Movies::find($this->media_id);
            } elseif ($this->media_type === 'series' || $this->media_type === 'episode') {
                return Episode::find($this->media_id);
            }
        } catch (\Exception $e) {
            return null;
        }
        return null;
    }

    public function getVideoTitle()
    {
        $videoInfo = $this->getVideoInfo();

        if ($this->media_type === 'movie') {
            return $videoInfo->title ?? 'فیلم';
        } elseif ($this->media_type === 'series' || $this->media_type === 'episode') {
            return $videoInfo->title ?? 'اپیزود';
        }

        return 'ویدیو';
    }

    public function getVideoPoster()
    {
        $videoInfo = $this->getVideoInfo();

        if (!$videoInfo) {
            return '';
        }

        // بررسی وجود متد primaryMedia
        if (method_exists($videoInfo, 'primaryMedia')) {
            $media = $videoInfo->primaryMedia()->first();
            return $media->url ?? '';
        }

        // اگر متد primaryMedia نیست، فیلد poster رو چک کن
        return $videoInfo->poster ?? $videoInfo->thumbnail ?? '';
    }

    #[Layout('front.master')]
    public function render(): View
    {
        $videoService = app(VideoAccessService::class);

        return view('livewire.front.video-play', [
            'streamUrl' => $videoService->getDirectStreamUrl($this->selectedQualityId, auth()->id()),
            'videoTitle' => $this->getVideoTitle(),
            'videoPoster' => $this->getVideoPoster(),
            'currentQualityId' => $this->selectedQualityId,
            'qualities' => $this->qualities,
            'video' => $this->video,
                'subtitles' => $this->getSubtitles(), // اضافه شد
                'dubs' => $this->getDubs(), // اضافه شد
                'selectedSubtitleId' => $this->selectedSubtitleId, // اضافه شد
                'selectedDubId' => $this->selectedDubId,
        ]);
    }
}
