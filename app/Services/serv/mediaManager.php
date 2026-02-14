<?php

namespace App\Services\serv;

use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class mediaManager
{
    public function getMedia(
        string $search = '',
        int|string $paginate = 30,
        ?array $columns = null,
        ?int $userId = null
    ): LengthAwarePaginator|Collection {
        $query = Media::query();

        // فیلتر بر اساس کاربر
        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        // انتخاب ستون‌های خاص
        if (is_array($columns) && count($columns)) {
            $query->select($columns);
        }

        // جستجو
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // مرتب‌سازی
        $query->latest();

        // صفحه‌بندی یا دریافت همه
        if ($paginate === 'all' || $paginate === false) {
            return $query->get();
        }

        $paginate = is_numeric($paginate) ? (int) $paginate : 30;
        return $query->paginate($paginate);
    }

    /**
     * آپلود فایل جدید
     */
    public function upload(UploadedFile $file, ?int $userId = null): Media
    {
        $datePath = 'media/' . now()->format('Y/m');
        $originalExtension = $file->getClientOriginalExtension();
        $fileName = Str::random(40) . '.' . $originalExtension;

        // ذخیره فایل
        $stored = $file->storeAs($datePath, $fileName, 'filament');

        // آدرس عمومی
        $url = Storage::disk('filament')->url($stored);

        // تشخیص MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file->getRealPath());
        finfo_close($finfo);

        // ایجاد رکورد مدیا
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

    /**
     * آپلود چندگانه فایل‌ها
     */
    public function uploadMultiple(array $files, ?int $userId = null): array
    {
        $uploadedMedia = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $uploadedMedia[] = $this->upload($file, $userId);
            }
        }

        return $uploadedMedia;
    }

    /**
     * ویرایش اطلاعات مدیا
     */
    public function updateMedia(Media $media, array $data): Media
    {
        $media->update([
            'title' => $data['title'] ?? $media->title,
            'description' => $data['description'] ?? $media->description,
            'alt_text' => $data['alt_text'] ?? $media->alt_text,
        ]);

        return $media->fresh();
    }

    /**
     * دریافت مدیا بر اساس ID
     */
    public function findMedia(int $id, bool $withTrashed = false): ?Media
    {
        $query = $withTrashed ? Media::withTrashed() : Media::query();
        return $query->find($id);
    }

    /**
     * حذف تکی مدیا
     */
    public function deleteMedia(int $mediaId, bool $forceDelete = false): bool
    {
        $media = Media::find($mediaId);

        if (!$media) {
            return false;
        }

        if ($forceDelete) {
            // حذف فایل فیزیکی
            $filePath = $media->path . '/' . $media->file_name;
            Storage::disk('filament')->delete($filePath);

            // حذف کامل از دیتابیس
            $media->forceDelete();
        } else {
            // حذف نرم
            $media->delete();
        }

        return true;
    }

    /**
     * حذف دسته‌جمعی مدیا
     */
    public function deleteMultipleMedia(array $mediaIds, bool $forceDelete = false): int
    {
        $query = Media::whereIn('id', $mediaIds);
        $count = $query->count();

        if ($forceDelete) {
            // دریافت اطلاعات فایل‌ها قبل از حذف
            $mediaItems = $query->get();

            // حذف فایل‌های فیزیکی
            foreach ($mediaItems as $media) {
                $filePath = $media->path . '/' . $media->file_name;
                Storage::disk('filament')->delete($filePath);
            }

            // حذف کامل از دیتابیس
            $query->forceDelete();
        } else {
            // حذف نرم
            $query->delete();
        }

        return $count;
    }

    /**
     * دریافت مدیاهای حذف شده
     */
    public function getTrashedMedia(string $search = '', int $perPage = 30): LengthAwarePaginator
    {
        $query = Media::onlyTrashed()
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    /**
     * بازیابی مدیا
     */
    public function restoreMedia(int $mediaId): bool
    {
        $media = Media::onlyTrashed()->find($mediaId);

        if (!$media) {
            return false;
        }

        return $media->restore();
    }

    /**
     * بازیابی دسته‌جمعی
     */
    public function restoreMultipleMedia(array $mediaIds): int
    {
        return Media::onlyTrashed()
            ->whereIn('id', $mediaIds)
            ->restore();
    }

    /**
     * دریافت مدیاهای یک کاربر خاص
     */
    public function getUserMedia(int $userId, string $search = '', int $paginate = 30): LengthAwarePaginator
    {
        return $this->getMedia($search, $paginate, null, $userId);
    }

    /**
     * بررسی وجود مدیا
     */
    public function mediaExists(int $mediaId): bool
    {
        return Media::where('id', $mediaId)->exists();
    }

    /**
     * دریافت آمار مدیا
     */
    public function getStats(?int $userId = null): array
    {
        $query = $userId ? Media::where('user_id', $userId) : Media::query();

        return [
            'total' => $query->count(),
            'total_size' => $query->sum('size'),
            'by_type' => $query->selectRaw('mime_type, COUNT(*) as count')
                ->groupBy('mime_type')
                ->pluck('count', 'mime_type')
                ->toArray(),
            'trashed' => $userId
                ? Media::where('user_id', $userId)->onlyTrashed()->count()
                : Media::onlyTrashed()->count(),
        ];
    }

    /**
     * پاک‌سازی فایل‌های بدون استفاده
     */
    public function cleanupOrphanedFiles(): array
    {
        $disk = Storage::disk('filament');
        $allFiles = $disk->allFiles('media');
        $deletedFiles = [];
        $deletedCount = 0;

        foreach ($allFiles as $file) {
            // استخراج نام فایل از مسیر
            $fileName = basename($file);
            $path = dirname($file);

            // بررسی وجود در دیتابیس
            $exists = Media::where('file_name', $fileName)
                ->where('path', $path)
                ->exists();

            if (!$exists) {
                $disk->delete($file);
                $deletedFiles[] = $file;
                $deletedCount++;
            }
        }

        return [
            'deleted_count' => $deletedCount,
            'deleted_files' => $deletedFiles,
        ];
    }

    public function getDetailedStats(?int $userId = null): array
    {
        return Cache::remember(
            'media_detailed_stats_' . ($userId ?? 'all'),
            300,
            function () use ($userId) {

                $baseQuery = $userId
                    ? Media::where('user_id', $userId)
                    : Media::query();

                $trashedBaseQuery = $userId
                    ? Media::where('user_id', $userId)->onlyTrashed()
                    : Media::onlyTrashed();

                // total
                $totalSize = (int) (clone $baseQuery)->sum('size');
                $totalCount = (clone $baseQuery)->count();

                // types
                $typeStats = (clone $baseQuery)
                    ->selectRaw("
                    CASE
                        WHEN mime_type LIKE 'image/%' THEN 'image'
                        WHEN mime_type LIKE 'video/%' THEN 'video'
                        WHEN mime_type LIKE 'audio/%' THEN 'audio'
                        WHEN mime_type = 'application/pdf' THEN 'pdf'
                        WHEN mime_type LIKE 'application/%' THEN 'application'
                        ELSE 'other'
                    END as type,
                    COUNT(*) as count,
                    SUM(size) as total_size
                ")
                    ->groupBy('type')
                    ->get()
                    ->mapWithKeys(fn($i) => [
                        $i->type => [
                            'count' => (int) $i->count,
                            'total_size' => (int) $i->total_size,
                            'size_formatted' => $this->formatBytes($i->total_size),
                        ]
                    ])
                    ->toArray();

                // monthly
                $monthlyStats = (clone $baseQuery)
                    ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count")
                    ->groupBy('month')
                    ->orderByDesc('month')
                    ->limit(6)
                    ->get()
                    ->toArray();

                // trashed
                $trashedSize = (int) (clone $trashedBaseQuery)->sum('size');
                $trashedCount = (clone $trashedBaseQuery)->count();

                return [
                    'total' => [
                        'count' => $totalCount,
                        'size' => $totalSize,
                        'size_formatted' => $this->formatBytes($totalSize),
                    ],
                    'types' => $typeStats,
                    'trashed' => [
                        'count' => $trashedCount,
                        'size' => $trashedSize,
                        'size_formatted' => $this->formatBytes($trashedSize),
                    ],
                    'by_month' => $monthlyStats,
                ];
            }
        );
    }



    /**
     * فرمت کردن حجم فایل
     */
    private function formatBytes($bytes, $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * دریافت تمام مدیاهای حذف شده
     */
    public function getAllTrashedMedia(string $search = '', int $perPage = 30): LengthAwarePaginator
    {
        return $this->getTrashedMedia($search, $perPage);
    }

    /**
     * بازیابی دسته‌جمعی از سطل زباله
     */
    public function restoreMultipleFromTrash(array $mediaIds): int
    {
        return $this->restoreMultipleMedia($mediaIds);
    }

    /**
     * حذف دائمی دسته‌جمعی از سطل زباله
     */
    public function forceDeleteMultiple(array $mediaIds): int
    {
        return $this->deleteMultipleMedia($mediaIds, true);
    }

    /**
     * خالی کردن کامل سطل زباله
     */
    public function emptyTrash(?int $userId = null): int
    {
        $query = $userId ? Media::where('user_id', $userId)->onlyTrashed() : Media::onlyTrashed();
        $mediaItems = $query->get();
        $count = $mediaItems->count();

        // حذف فایل‌های فیزیکی
        foreach ($mediaItems as $media) {
            $filePath = $media->path . '/' . $media->file_name;
            Storage::disk('filament')->delete($filePath);
        }

        // حذف کامل از دیتابیس
        $query->forceDelete();

        return $count;
    }

    public function getTrashedCount(): int
    {
        return Cache::remember(
            'media_trashed_count',
            now()->addMinutes(5),
            fn() => Media::onlyTrashed()->count()
        );
    }
}