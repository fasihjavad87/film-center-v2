<?php

namespace App\Services;

use App\Models\Persons;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
class PersonUploaderService
{
    public function upload(UploadedFile $file, array $data): Persons
    {
        // مسیر پوشه از روی تاریخ
        $datePath = 'persons/' . now()->format('Y/m');

        // پسوند فایل اصلی
        $extension = $file->getClientOriginalExtension();

        // نام فایل اصلی
        $originalName = $file->getClientOriginalName();

        // نام هش‌شده برای ذخیره روی دیسک
        $hashName = Str::random(40) . '.' . $extension;

        // ذخیره فایل روی دیسک مشخص (public یا هر دیسک دلخواه)
        $stored = $file->storeAs($datePath, $hashName, 'filament');

        // آدرس URL قابل دسترسی از مرورگر
        $url = Storage::disk('filament')->url($stored);

        // ایجاد رکورد شخص
        $person = Persons::create([
            'name'           => $data['name'],
            'e_name'         => $data['e_name'],
            'slug'           => Str::slug($data['name']),
            'file_name'      => $originalName,
            'file_hash_name' => $hashName,
            'file_path'      => $stored,
            'file_url'       => $url,
            'date_of_birth'  => $data['date_of_birth'],
        ]);

        return $person;
    }

    // تابع جدید برای آپدیت عکس
    public function updateImage(Persons $person, UploadedFile $file)
    {

        // آپلود فایل جدید
        $originalName = $file->getClientOriginalName();
        $hashName = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = 'persons/' . date('Y/m');
        $fullPath = $path . '/' . $hashName;
        $stored = $file->storeAs($path, $hashName, 'filament');
        $url = Storage::disk('filament')->url($stored);

        // آپدیت اطلاعات شخص
        $person->update([
            'file_name' => $originalName,
            'file_hash_name' => $hashName,
            'file_path' => $stored,
            'file_url' => $url,
        ]);

        return $person;
    }
}
