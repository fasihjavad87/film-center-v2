<?php

namespace App\Services;

use App\Models\MediaExtra;
use App\Models\VideoQualities;
use App\Models\UserSubscriptions;
use App\Models\Movies;
use App\Models\Episode;
use App\Models\Series;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;

class VideoAccessService
{
    /**
     * گرفتن لینک مستقیم استریم
     */
    public function getDirectStreamUrl($qualityId, $userId = null)
    {
        $quality = VideoQualities::find($qualityId);

        if (!$quality) {
            return null;
        }

        // اگر کاربر دسترسی داره، لینک مستقیم برگردون
        if ($this->checkAccess($quality, $userId)) {
            return $quality->file_url;
        }

        return null;
    }

    /**
     * بررسی دسترسی کاربر
     */
    public function checkAccess($video, $userId = null): bool
    {
        // اگر خود quality رو پاس دادن، video رو ازش بگیر
        if ($video instanceof VideoQualities) {
            $video = $video->video;
        }

        // اگر کاربر ادمین است
        if ($userId && Auth::user()->is_admin) {
            return true;
        }

        // بررسی نوع مدیا
        if ($video instanceof Movies) {
            return $this->checkMovieAccess($video, $userId);
        }

        if ($video instanceof Episode) {
            return $this->checkEpisodeAccess($video, $userId);
        }

        if ($video instanceof Series) {
            return $this->checkSeriesAccess($video, $userId);
        }

        return false;
    }

    public function checkAccessNew($video, $userId = null)
    {
        if ($userId && Auth::user()->is_admin) {
            return true;
        }

        if ($video instanceof Movies) {
            return $this->checkMovieAccess($video, $userId);
        }

        if ($video instanceof Episode) {
            return $this->checkEpisodeAccess($video, $userId);
        }

        if ($video instanceof Series) {
            return $this->checkSeriesAccess($video, $userId);
        }

        return false;

    }

    /**
     * بررسی دسترسی برای فیلم
     */
    private function checkMovieAccess(Movies $movie, $userId = null): bool
    {
        // اگر فیلم رایگان است
        if ($movie->is_free) {
            return true;
        }

        // اگر کاربر لاگین کرده و اشتراک فعال داره
        if ($userId && $this->hasActiveSubscription($userId)) {
            return true;
        }

        return false;
    }

    public function getMovieLinkDownload( $type, $id ): \Illuminate\Database\Eloquent\Collection
    {
        $data = VideoQualities::query()
            ->where('video_type', $type)
            ->where('video_id', $id)
            ->get();

        return $data;
    }

    public function getMediaExtraLinkDownload($type, $id)
    {
        $data = MediaExtra::query()
            ->where('video_type', $type)
            ->where('video_id', $id)
            ->get();

        return $data;
    }

    /**
     * بررسی دسترسی برای قسمت سریال
     */
    private function checkEpisodeAccess(Episode $episode, $userId = null): bool
    {
        // اگر کل سریال رایگان باشد
        if ($episode->season && $episode->season->series && $episode->season->series->is_free) {
            return true;
        }

        // اگر خود قسمت رایگان باشد
        if ($episode->is_free) {
            return true;
        }

        // اگر کاربر لاگین کرده و اشتراک فعال داره
        if ($userId && $this->hasActiveSubscription($userId)) {
            return true;
        }

        return false;
    }

    /**
     * بررسی دسترسی برای کل سریال
     */
    private function checkSeriesAccess(Series $series, $userId = null): bool
    {
        // اگر سریال رایگان است
        if ($series->is_free) {
            return true;
        }

        // اگر کاربر لاگین کرده و اشتراک فعال داره
        if ($userId && $this->hasActiveSubscription($userId)) {
            return true;
        }

        return false;
    }

    /**
     * بررسی اشتراک فعال کاربر
     */
    private function hasActiveSubscription($userId): bool
    {
        // استفاده از متد استاتیک موجود
        if (method_exists(UserSubscriptions::class, 'hasActiveSubscription')) {
            return UserSubscriptions::hasActiveSubscription();
        }

        // یا استفاده از کوئری مستقیم
        return UserSubscriptions::where('user_id', $userId)
            ->where('end_date', '>', now())
            ->exists();
    }

    /**
     * ساخت توکن برای دانلود (فقط برای دانلود)
     */
    public function createDownloadToken($qualityId, $userId = null): array
    {
        $expiresAt = now()->addHours(24);
        $data = [
            'qid' => $qualityId,
            'uid' => $userId,
            'type' => 'download',
            'exp' => $expiresAt->timestamp,
        ];

        $token = Crypt::encrypt($data);

        return [
            'token' => $token,
            'expires_at' => $expiresAt->timestamp
        ];
    }

    /**
     * اعتبارسنجی توکن (فقط برای توکن‌های دانلود)
     */
    public function validateToken($token): array
    {
        try {
            $data = Crypt::decrypt($token);

            if (time() > $data['exp']) {
                return [
                    'valid' => false,
                    'message' => 'لینک منقضی شده است'
                ];
            }

            return [
                'valid' => true,
                'data' => $data
            ];

        } catch (\Exception $e) {
            return [
                'valid' => false,
                'message' => 'لینک نامعتبر است'
            ];
        }
    }
}
