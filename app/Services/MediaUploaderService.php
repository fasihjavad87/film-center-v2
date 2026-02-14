<?php
namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Media;

class MediaUploaderService
{
    public function upload(UploadedFile $file, ?int $userId = null): Media
    {
        $datePath = 'media/' . now()->format('Y/m'); // e.g. 2025/10
        $originalExtension = $file->getClientOriginalExtension();
        $fileName = Str::random(40) . '.' . $originalExtension;

        // ذخیره روی دیسک media_public
        $stored = $file->storeAs($datePath, $fileName, 'filament');

        // آدرس عمومی
        $url = Storage::disk('filament')->url($stored);

        // تشخیص MIME واقعی با finfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file->getRealPath());
        finfo_close($finfo);

        $media = Media::create([
            'user_id' => $userId,
            'name' => $file->getClientOriginalName(),
            'slug' => Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)),
            'path' => $datePath,
            'file_name' => $fileName,
            'url' => $url,
            'mime_type' => $mime_type,
            'extension' => $originalExtension,
            'size' => $file->getSize(),
        ]);

        return $media;
    }
}
