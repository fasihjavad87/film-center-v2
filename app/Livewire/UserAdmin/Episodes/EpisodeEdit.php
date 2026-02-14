<?php

namespace App\Livewire\UserAdmin\Episodes;

use App\Models\Series;
use App\Models\Season;
use App\Models\Episode;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class EpisodeEdit extends Component
{
    use WithFileUploads;

    public Episode $episode;
    public $series_id = null;
    public $season_id = null;
    public $title;
    public $episode_number;
    public $runtime;
    public $is_free;

    public $seasons = []; // همه فصل‌ها
    public $filteredSeasons = []; // فصل‌های فیلتر شده بر اساس سریال
    public $showSeasons = false; // کنترل نمایش فیلد فصل‌ها

    // فیلدهای مربوط به لینک و فایل
//    public $source_type_episode = 'episode-url'; // پیش فرض
//    public $episode_url, $episode_file;
//    public $existing_file = null; // فایل موجود

    public function mount(Episode $episode)
    {
        $this->episode = $episode;

        // لود کردن اطلاعات قسمت با relations
        $episode->load('season.series');

        // پر کردن فیلدها با اطلاعات موجود
        $this->season_id = $episode->season_id;
        $this->series_id = $episode->season->series_id;
        $this->title = $episode->title;
        $this->episode_number = $episode->episode_number;
        $this->runtime = $episode->runtime;
        $this->is_free = (bool)$episode->is_free;

        // مدیریت لینک و فایل
//        if ($episode->episode_url) {
//            $this->source_type_episode = 'episode-url';
//            $this->episode_url = $episode->episode_url;
//            $this->existing_file = null;
//        } elseif ($episode->episode_file) {
//            $this->source_type_episode = 'episode-file';
//            $this->existing_file = $episode->episode_file;
//            $this->episode_url = null;
//        }

        // لود کردن همه فصل‌ها در ابتدا
        $this->seasons = Season::with('series')
            ->select('id', 'series_id', 'title', 'season_number')
            ->get()
            ->map(function ($season) {
                return [
                    'id' => $season->id,
                    'series_id' => $season->series_id,
                    'title' => $season->title,
                    'season_number' => $season->season_number,
                    'display_title' => "{$season->title} (فصل {$season->season_number}) - {$season->series->title}",
                    'year' => "{$season->title} (فصل {$season->season_number})"
                ];
            })->toArray();

        // فیلتر کردن فصل‌ها بر اساس سریال انتخاب شده
        if ($this->series_id) {
            $this->filteredSeasons = collect($this->seasons)
                ->where('series_id', $this->series_id)
                ->values()
                ->toArray();
            $this->showSeasons = true;
        }
    }

    // وقتی سریال تغییر کرد
    public function updatedSeriesId($value)
    {
        if ($value) {
            // فیلتر کردن فصل‌ها بر اساس سریال انتخاب شده
            $this->filteredSeasons = collect($this->seasons)
                ->where('series_id', $value)
                ->values()
                ->toArray();

            // نمایش فیلد فصل‌ها
            $this->showSeasons = true;

            // اگر فصل انتخاب شده مربوط به سریال جدید نیست، آن را ریست کن
            $currentSeason = collect($this->filteredSeasons)->firstWhere('id', $this->season_id);
            if (!$currentSeason) {
                $this->season_id = null;
            }
        } else {
            // پنهان کردن فیلد فصل‌ها
            $this->filteredSeasons = [];
            $this->showSeasons = false;
            $this->season_id = null;
        }
    }

    public function update()
    {
        // تعریف قوانین پایه
        $rules = [
            'series_id' => 'required|integer|exists:series,id',
            'season_id' => 'required|integer|exists:seasons,id',
            'title' => 'required|string|max:255',
            'episode_number' => 'required|integer|min:1',
            'runtime' => 'nullable|integer|min:1',
            'is_free' => 'boolean',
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
//            if (!$this->episode_file && !$this->existing_file) {
//                $rules['episode_file'] = 'required|file|max:512000|mimes:mp4,mkv,avi,mov,wmv';
//            }
//        }

        $this->validate($rules);

        // آماده کردن داده‌ها برای آپدیت
        $payload = [
            'season_id' => $this->season_id,
            'title' => $this->title,
            'episode_number' => $this->episode_number,
            'runtime' => $this->runtime,
            'is_free' => $this->is_free,
        ];

        // مدیریت لینک یا فایل
//        if ($this->source_type_episode === 'episode-url') {
//            $payload['episode_url'] = $this->episode_url;
//            $payload['episode_file'] = null;
//        } elseif ($this->source_type_episode === 'episode-file') {
//            $payload['episode_url'] = null;
//            if ($this->episode_file) {
//                // آپلود فایل جدید
//                $payload['episode_file'] = $this->episode_file->store('series_episode', 'filament');
//            } else {
//                // نگه داشتن فایل موجود
//                $payload['episode_file'] = $this->existing_file;
//            }
//        }

        // آپدیت قسمت
        $this->episode->update($payload);

        session()->flash('success', 'قسمت با موفقیت ویرایش شد.');
        return redirect()->route('panelAdmin.episodes.index');
    }

//    public function resetFile()
//    {
//        $this->episode_file = null;
//        $this->existing_file = null;
//        $this->episode_url = '';
//        $this->source_type_episode = 'episode-url';
//    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $series = Series::select('id', 'title')->get();

        $this->dispatch('init-custom-select');
        return view('livewire.user-admin.episodes.episode-edit', [
            'series' => $series
        ]);
    }
}
