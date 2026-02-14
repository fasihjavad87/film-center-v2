<?php

namespace App\Livewire\UserAdmin\Episodes;

use App\Models\Episode;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class EpisodeList extends Component
{
    use WithPagination;

    public $search = '';
    public $episodeIdToDelete = null;
    public $episodeNameToDelete = '';

    public function openDeleteModal($episodeId, $episodeName)
    {
        $this->episodeIdToDelete = $episodeId;
        $this->episodeNameToDelete = $episodeName;
        $this->dispatch('show-delete-modal');
    }

    public function delete()
    {
        $episode = Episode::find($this->episodeIdToDelete);
        if ($episode) {
            $episode->delete();

            $this->dispatch('toast-notification', [
                'message' => 'قسمت حذف شد.',
                'duration' => 5000
            ]);
        }
        $this->dispatch('close-delete-modal');
        $this->resetPage();
        $this->episodeIdToDelete = null;
        $this->episodeNameToDelete = '';
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $episodes = Episode::query()
            ->with(['season.series']) // لود کردن رابطه‌ها
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhereHas('season.series', function ($q) {
                        $q->where('title', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('season', function ($q) {
                        $q->where('title', 'like', '%' . $this->search . '%');
                    });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.user-admin.episodes.episode-list', ['episodes' => $episodes]);
    }
}
