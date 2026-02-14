<?php

namespace App\Livewire\UserAdmin\RelationManager;

use App\Models\VideoQualities;
use Livewire\Component;
use Livewire\WithFileUploads;

class VideoQualityRelationManager extends Component
{


    public $qualityableId;
    public $qualityableType;

    public $qualities = [];
    public $text;

    // فرم
    public $editingQualityId = null;
    public  $quality, $quality_file_url;
    public $quality_file_size;
    public $quality_is_dub, $quality_is_sub;

    // مدال‌ها
    public $deleteQualityId = null;
    public $qualityNameToDelete = '';

    public function mount($qualityableId, $qualityableType)
    {
        $this->qualityableId = $qualityableId;
        $this->qualityableType = $qualityableType;
        $this->loadQualities();
    }

    public function loadQualities()
    {
        $this->qualities = VideoQualities::where('video_id', $this->qualityableId)
            ->where('video_type', $this->qualityableType)
            ->get();
    }

    public function openAddModal()
    {
        $this->resetForm(); // فرم پاک می‌شود
        $this->dispatch('open-quality-modal');
    }

    public function editQuality($id)
    {
        $quality = VideoQualities::findOrFail($id);

        $this->editingQualityId = $id;
        $this->quality_file_url = $quality->file_url;
        $this->quality_file_size = $quality->file_size;
        $this->quality = $quality->quality;
        $this->quality_is_dub = (bool)$quality->is_dub;
        $this->quality_is_sub = (bool)$quality->is_sub;

        $this->dispatch('open-quality-modal');
    }

    public function saveQuality()
    {
        $data = $this->validate([
            'quality' => 'required',
            'quality_file_url' => 'string|required',
            'quality_file_size' => 'nullable|integer',
            'quality_is_dub' => 'required|boolean',
            'quality_is_sub' => 'required|boolean',
        ]);

        // نگاشت view به دیتابیس
        $payload = [
            'video_id' => $this->qualityableId,
            'video_type' => $this->qualityableType,
            'quality' => $this->quality,
            'file_url' => $this->quality_file_url,
            'file_size' => $this->quality_file_size,
            'is_dub' => $this->quality_is_dub,
            'is_sub' => $this->quality_is_sub,
        ];

        if ($this->editingQualityId) {
            VideoQualities::find($this->editingQualityId)->update($payload);
            $this->text = 'لینک ویرایش شد.';
        } else {
            VideoQualities::create($payload);
            $this->text = 'لینک ایجاد شد.';
        }

        $this->resetForm();
        $this->dispatch('close-quality-modal');
        $this->dispatch('toast-notification', [
            'message' => $this->text,
            'duration' => 5000
        ]);
        $this->loadQualities();
    }

    public function openDeleteModal($id , $qualityName)
    {
        $this->deleteQualityId = $id;
        $this->qualityNameToDelete = $qualityName;
        $this->dispatch('show-delete-modal');
    }

    public function delete()
    {
        VideoQualities::find($this->deleteQualityId)?->delete();
        $this->deleteQualityId = null;
        $this->dispatch('toast-notification', [
            'message' => 'لینک حذف شد.',
            'duration' => 5000
        ]);
        $this->dispatch('close-delete-modal');
        $this->loadTrailers();
        $this->deleteQualityId = null;
        $this->qualityNameToDelete = '';
    }


    public function resetForm()
    {
        $this->editingQualityId = null;
        $this->quality = '';
        $this->quality_is_sub = false;
        $this->quality_is_dub = false;
        $this->quality_file_size = '';
        $this->quality_file_url = '';
    }


    public function render()
    {
        return view('livewire.user-admin.relation-manager.video-quality-relation-manager');
    }
}
