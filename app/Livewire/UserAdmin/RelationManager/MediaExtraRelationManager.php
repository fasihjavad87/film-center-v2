<?php

namespace App\Livewire\UserAdmin\RelationManager;

use App\Models\MediaExtra;
use App\Services\MediaExtraUploaderService;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class MediaExtraRelationManager extends Component
{
    use WithFileUploads;

    public $mediaextraableId;
    public $mediaextraableType;
    public $mediaextra = [];

    // فرم
    public $editingMediaExtraId = null;
    public $mediaextra_type, $mediaextra_language, $mediaextra_title;
    public $source_type_mediaextra; // media-extra-file یا media-extra-url
    public $mediaextra_url, $mediaextra_file;
    public $mediaextra_format, $mediaextra_is_active;

    // ✅ سوئیچ جدید برای تغییر به لینک مستقیم
    public $use_direct_link = false;

    // حذف
    public $deleteMediaExtraId = null;
    public $mediaExtraNameToDelete = '';

    public function mount($mediaextraableId, $mediaextraableType)
    {
        $this->mediaextraableId = $mediaextraableId;
        $this->mediaextraableType = $mediaextraableType;
        $this->loadMediaExtra();
    }

    public function loadMediaExtra()
    {
        $this->mediaextra = MediaExtra::where('video_id', $this->mediaextraableId)
            ->where('video_type', $this->mediaextraableType)
            ->get();
    }

    public function openAddMediaExtraModal()
    {
        $this->resetFormMediaExtra();
        $this->dispatch('open-media-extra-modal');
    }

    public function editMediaExtra($id)
    {
        $mediaextra = MediaExtra::findOrFail($id);

        $this->editingMediaExtraId = $id;
        $this->mediaextra_type = $mediaextra->type;
        $this->mediaextra_language = $mediaextra->language;
        $this->mediaextra_title = $mediaextra->title;
        $this->mediaextra_format = $mediaextra->format;
        $this->mediaextra_is_active = $mediaextra->is_active;

        // مقداردهی سوئیچ use_direct_link بر اساس اینکه فایل داره یا لینک
        $this->use_direct_link = empty($mediaextra->file_path) && !empty($mediaextra->file_url);

        // نگاشت به radio button
        if (!empty($mediaextra->file_url) && empty($mediaextra->file_path)) {
            $this->source_type_mediaextra = 'media-extra-url';
            $this->mediaextra_url = $mediaextra->file_url;
            $this->mediaextra_file = null;
        } elseif (!empty($mediaextra->file_path)) {
            $this->source_type_mediaextra = 'media-extra-file';
            $this->mediaextra_url = null;
            $this->mediaextra_file = null;
        } else {
            $this->source_type_mediaextra = 'media-extra-url';
            $this->mediaextra_url = $this->mediaextra_file = null;
        }

        $this->dispatch('open-media-extra-modal');
    }

    public function saveMediaExtra()
    {
        // ساخت rules داینامیک
        $rules = [
            'mediaextra_type' => 'required|in:subtitle,dub',
            'mediaextra_language' => 'required|string|max:50',
            'mediaextra_title' => 'nullable|string|max:200',
            'source_type_mediaextra' => 'required|in:media-extra-file,media-extra-url',
            'mediaextra_format' => 'required|string',
            'mediaextra_is_active' => 'boolean',
            'use_direct_link' => 'boolean' // ✅ اضافه کردن validation برای سوئیچ جدید
        ];

        // اضافه کردن validation شرطی
        if ($this->source_type_mediaextra === 'media-extra-file') {
            $rules['mediaextra_file'] = 'required|file|mimes:srt,vtt,ass,ssa,mp3,m4a,wav,flac,aac,mp4,mkv|max:102400';
            $rules['mediaextra_url'] = 'nullable|url';
        } elseif ($this->source_type_mediaextra === 'media-extra-url') {
            $rules['mediaextra_url'] = 'required|url'; // ✅ اینجا باید required باشه
            $rules['mediaextra_file'] = 'nullable';
        }

        $this->validate($rules);

        // آماده کردن داده‌ها
        $payload = [
            'video_id'   => $this->mediaextraableId,
            'video_type' => $this->mediaextraableType,
            'type'       => $this->mediaextra_type,
            'language'   => $this->mediaextra_language,
            'title'      => $this->mediaextra_title,
            'format'     => $this->mediaextra_format,
            'is_active'  => $this->mediaextra_is_active ?? true,
        ];

        // ✅ **منطق اصلی ذخیره فایل/لینک:**
        $oldMediaExtra = null;
        $oldFilePath = null;

        if ($this->editingMediaExtraId) {
            $oldMediaExtra = MediaExtra::find($this->editingMediaExtraId);
            if ($oldMediaExtra && $oldMediaExtra->file_path) {
                $oldFilePath = $oldMediaExtra->file_path;
            }
        }

        // حالت ۱: فایل آپلود شده
        if ($this->source_type_mediaextra === 'media-extra-file' && $this->mediaextra_file) {
            $uploader = new MediaExtraUploaderService();
            $uploaded = $uploader->upload($this->mediaextra_file, $this->mediaextra_type);

            $payload['file_path'] = $uploaded['path'];
            $payload['file_url'] = $uploaded['url'];

            // حذف فایل قدیمی اگر وجود داشت
            if ($oldFilePath) {
                Storage::disk('filament')->delete($oldFilePath);
            }
        }
        // حالت ۲: لینک مستقیم
        elseif ($this->source_type_mediaextra === 'media-extra-url') {
            // ✅ اینجا حتماً url باید پر باشه چون required کردیم
            $payload['file_url'] = $this->mediaextra_url;

            // ✅ **اگر سوئیچ "استفاده از لینک مستقیم" روشن باشه، فایل قدیمی رو پاک کن**
            if ($this->use_direct_link && $oldFilePath) {
                Storage::disk('filament')->delete($oldFilePath);
                $payload['file_path'] = null;
            } else {
                // اگر سوئیچ خاموشه، فایل قدیمی رو نگه دار
                $payload['file_path'] = $oldFilePath ?? null;
            }
        }

//        dd([
//            'video_id'   => $this->mediaextraableId,
//            'video_type' => $this->mediaextraableType,
//            'type'       => $this->mediaextra_type,
//            'language'   => $this->mediaextra_language,
//            'title'      => $this->mediaextra_title,
//            'format'     => $this->mediaextra_format,
//            'is_active'  => $this->mediaextra_is_active,
//            'file' => $this->mediaextra_file,
//            'url' => $this->mediaextra_url,
//            'source_type_mediaextra' => $this->source_type_mediaextra,
//        ]);

        // ذخیره یا آپدیت
        if ($this->editingMediaExtraId) {
            MediaExtra::find($this->editingMediaExtraId)->update($payload);
            $msg = "فایل جانبی ویرایش شد.";
        } else {
            MediaExtra::create($payload);
            $msg = "فایل جانبی جدید ایجاد شد.";
        }

        $this->resetFormMediaExtra();
        $this->dispatch('close-media-extra-modal');
        $this->dispatch('toast-notification', [
            'message' => $msg,
            'duration' => 5000
        ]);

        $this->loadMediaExtra();

    }

    public function openDeleteMediaExtraModal($id, $mediaExtraName)
    {
        $this->deleteMediaExtraId = $id;
        $this->mediaExtraNameToDelete = $mediaExtraName;
        $this->dispatch('show-delete-media-extra-modal');
    }

    public function deleteMediaExtra()
    {
        $mediaExtra = MediaExtra::find($this->deleteMediaExtraId);

        if ($mediaExtra) {
            // حذف فایل فیزیکی اگر وجود دارد
            if ($mediaExtra->file_path && Storage::disk('filament')->exists($mediaExtra->file_path)) {
                Storage::disk('filament')->delete($mediaExtra->file_path);
            }

            $mediaExtra->delete();

            $this->dispatch('toast-notification', [
                'message' => 'فایل حذف شد.',
                'duration' => 5000
            ]);
        }

        $this->dispatch('close-delete-media-extra-modal');
        $this->loadMediaExtra();
        $this->deleteMediaExtraId = null;
        $this->mediaExtraNameToDelete = '';
    }

    public function resetFormMediaExtra()
    {
        $this->editingMediaExtraId = null;
        $this->mediaextra_type = '';
        $this->mediaextra_language = '';
        $this->mediaextra_title = '';
        $this->mediaextra_format = '';
        $this->mediaextra_is_active = true;
        $this->use_direct_link = false; // ✅ ریست سوئیچ جدید
        $this->source_type_mediaextra = 'media-extra-url';
        $this->mediaextra_url = '';
        $this->mediaextra_file = null;
    }

    public function render()
    {
        return view('livewire.user-admin.relation-manager.media-extra-relation-manager');
    }
}
