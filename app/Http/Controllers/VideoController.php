<?php

namespace App\Http\Controllers;

use App\Services\VideoAccessService;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    protected $videoService;

    public function __construct(VideoAccessService $videoService = null)
    {
        $this->videoService = $videoService ?? new VideoAccessService();
    }

    /**
     * Proxy برای استریم ویدیو
     */
    public function proxyStream($token)
    {
        $validation = $this->videoService->validateToken($token);

        if (!$validation['valid']) {
            abort(403, $validation['message']);
        }

        // فقط برای پخش
        if ($validation['data']['type'] !== 'stream') {
            abort(403, 'این لینک برای پخش نیست');
        }

        $realUrl = $this->videoService->getRealUrlFromToken($token);

        if (!$realUrl) {
            abort(404, 'ویدیو یافت نشد');
        }

        // هدرهای لازم
        header('Content-Type: video/mp4');
        header('Accept-Ranges: bytes');
        header('Cache-Control: no-cache');

        // خواندن و ارسال فایل
        $context = stream_context_create([
            'ssl' => ['verify_peer' => false]
        ]);

        $file = @fopen($realUrl, 'rb', false, $context);

        if ($file) {
            while (!feof($file)) {
                echo fread($file, 8192);
                flush();
                if (connection_aborted()) break;
            }
            fclose($file);
        }

        exit;
    }

    /**
     * دانلود فایل
     */
    public function download($token)
    {
        $validation = $this->videoService->validateToken($token);

        if (!$validation['valid']) {
            abort(403, $validation['message']);
        }

        // فقط برای دانلود
        if ($validation['data']['type'] !== 'download') {
            abort(403, 'این لینک برای دانلود نیست');
        }

        $realUrl = $this->videoService->getRealUrlFromToken($token);

        if (!$realUrl) {
            abort(404, 'فایل یافت نشد');
        }

        // ریدایرکت مستقیم به لینک دانلود
        return redirect()->away($realUrl);
    }
}
