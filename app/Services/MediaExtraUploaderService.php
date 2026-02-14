<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaExtraUploaderService
{
    public function upload(UploadedFile $file, string $type)
    {
        // نوع فایل (subtitle یا dub)
        $folder = $type === 'subtitle' ? 'sub' : 'dub';

        // مسیر تاریخ محور
        $datePath = 'media-extra/' . now()->format('Y/m') . '/' . $folder;

        $originalExtension = $file->getClientOriginalExtension();
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        // نام امن و رندوم
        $fileName = Str::random(40) . '.' . $originalExtension;

        // ذخیره روی دیسک filament (مثل سیستم پوسترها)
        $storedFile = $file->storeAs($datePath, $fileName, 'filament');

        // URL عمومی
        $url = Storage::disk('filament')->url($storedFile);

        return [
            'path' => $storedFile,      // مسیر در دیسک
            'url'  => $url,             // لینک عمومی
            'name' => $fileName,        // نام فایل ذخیره شده
            'extension' => $originalExtension,
        ];
    }
}
