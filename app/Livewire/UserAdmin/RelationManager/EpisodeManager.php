<?php

namespace App\Livewire\UserAdmin\RelationManager;

use App\Models\Episode;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;

class EpisodeManager extends Component
{

    use WithFileUploads;

    public $episodeableId;

    public $episodes = [];
    public $text;

    // فرم
    public $editingEpisodeId = null;
    public $episode_title, $episode_number, $episode_runtime;
    public $episode_is_free = false;
//    public $source_type_episode = 'episode-url'; // پیش فرض
//    public $episode_url, $episode_file;

    // مدال‌ها
    public $deleteEpisodeId = null;
    public $episodeNameToDelete = '';

    public function mount($episodeableId)
    {
        $this->episodeableId = $episodeableId;
        $this->loadEpisodes();
    }

    public function loadEpisodes()
    {
        $this->episodes = Episode::with('season.series')
            ->where('season_id', $this->episodeableId)
            ->get();
    }

    public function openAddModal()
    {
        $this->resetForm(); // فرم پاک می‌شود
        $this->dispatch('open-episode-modal');
    }

    public function editEpisode($id)
    {
        $episode = Episode::findOrFail($id);

        $this->editingEpisodeId = $id;
        $this->episode_title = $episode->title;
        $this->episode_number = $episode->episode_number;
        $this->episode_runtime = $episode->runtime;
        $this->episode_is_free = (bool)$episode->is_free;

        // نگاشت به radio button
//        if ($episode->episode_url) {
//            $this->source_type_episode = 'episode-url';
//            $this->episode_url = $episode->episode_url;
//            $this->episode_file = null;
//        } elseif ($episode->episode_file) {
//            $this->source_type_episode = 'episode-file';
//            // برای ویرایش، مقدار فایل موجود را به رشته filename نگه می‌داریم تا در فرم نمایش داده شود
//            $this->episode_file = $episode->episode_file;
//            $this->episode_url = null;
//        } else {
//            $this->source_type_episode = 'episode-url';
//            $this->episode_url = $this->episode_file = null;
//        }

        $this->dispatch('open-episode-modal');
    }

    public function saveEpisode()
    {
        // تعریف قوانین پایه
        $rules = [
            'episode_title' => 'required|string|max:255',
            'episode_number' => 'nullable|integer',
            'episode_runtime' => 'nullable|integer',
            'episode_is_free' => 'boolean',
//            'source_type_episode' => 'required|in:episode-file,episode-url',
//            'episode_url' => 'nullable',
//            'episode_file' => 'nullable|file|max:512000|mimes:mp4,mkv,avi,mov,wmv',
        ];

        // قوانین شرطی برای episode_url
//        if ($this->source_type_episode === 'episode-url') {
//            $rules['episode_url'] = 'required|url';
//        }
//
//        // قوانین شرطی برای episode_file
//        if ($this->source_type_episode === 'episode-file') {
//            // فقط زمانی required باشه که فایل جدید آپلود میشه
//            if (!($this->editingEpisodeId && is_string($this->episode_file))) {
//                $rules['episode_file'] = 'required|file|max:512000|mimes:mp4,mkv,avi,mov,wmv';
//            }
//        }

        $data = $this->validate($rules);

        // بقیه کد بدون تغییر...
        $payload = [
            'season_id' => $this->episodeableId,
            'title' => $this->episode_title,
            'episode_number' => $this->episode_number,
            'runtime' => $this->episode_runtime,
            'is_free' => $this->episode_is_free,
        ];

//        if ($this->source_type_episode === 'episode-url') {
//            $payload['episode_url'] = $this->episode_url;
//            $payload['episode_file'] = null;
//        } elseif ($this->source_type_episode === 'episode-file') {
//            $payload['episode_url'] = null;
//            if ($this->episode_file && !is_string($this->episode_file)) {
//                $payload['episode_file'] = $this->episode_file->store('series_episode', 'filament');
//            } elseif (is_string($this->episode_file)) {
//                $payload['episode_file'] = $this->episode_file;
//            }
//        }

        if ($this->editingEpisodeId) {
            Episode::find($this->editingEpisodeId)->update($payload);
            $message = 'قسمت ویرایش شد.';
        } else {
            Episode::create($payload);
            $message = 'قسمت ایجاد شد.';
        }

        $this->resetForm();
        $this->dispatch('close-episode-modal');
        $this->dispatch('toast-notification', [
            'message' => $message,
            'duration' => 5000
        ]);
        $this->loadEpisodes();
    }

    public function openDeleteModal($id , $episodeName)
    {
        $this->deleteEpisodeId = $id;
        $this->episodeNameToDelete = $episodeName;
        $this->dispatch('show-episode-delete-modal');
    }

    public function delete()
    {
        Episode::find($this->deleteEpisodeId)?->delete();
        $this->deleteEpisodeId = null;
        $this->dispatch('toast-notification', [
            'message' => 'قسمت حذف شد.',
            'duration' => 5000
        ]);
        $this->dispatch('close-episode-delete-modal');
        $this->loadEpisodes();
        $this->deleteEpisodeId = null;
        $this->episodeNameToDelete = '';
    }


    public function resetForm()
    {
        $this->editingEpisodeId = null;
        $this->episode_title = '';
        $this->episode_number = '';
        $this->episode_runtime = '';
//        $this->source_type_episode = 'episode-url';
//        $this->episode_url = '';
//        $this->episode_file = null;
    }


    public function render():View
    {
        return view('livewire.user-admin.relation-manager.episode-manager');
    }
}
