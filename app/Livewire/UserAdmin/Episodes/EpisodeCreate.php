<?php

namespace App\Livewire\UserAdmin\Episodes;

use App\Enums\ContentType;
use App\Enums\MoviesStatus;
use App\Models\Episode;
use App\Models\Movies;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Carbon\Carbon;

class EpisodeCreate extends Component
{
    #[Validate()]
    public $movie_id = null;
    public $multi_select = [];
    #[Validate]
    public $title;
    #[Validate]
    public $episode_number;
    #[Validate]
    public $runtime;
    #[Validate]
    public $is_free = false;
    #[Validate]
    public $status = 'publish';
    // public $status = null;

    // فقط یک فیلد publish_at داریم
    public $publish_at;

    public $filterItem = '';
    public $selectedMovie = null;
    public $selectedMultiMovies = [];

    protected function rules()
    {
        $rules = [
            'movie_id' => 'required|integer|exists:movies,id',
            'status' => 'required|in:' . implode(',', array_column(MoviesStatus::cases(), 'value')),
            'title' => 'required|string|max:255',
            'episode_number' => 'required|integer|min:1',
            'runtime' => 'nullable|integer|min:1',
            'is_free' => 'boolean',
        ];

        // اگه status future_date باشه، publish_at باید الزامی باشه و بعد از now
        if ($this->status === MoviesStatus::FutureDate->value) {
            $rules['publish_at'] = 'required|date_format:Y-m-d\TH:i|after:now';
        }

        return $rules;
    }

    public function updatedStatus($value)
    {
        // اگه status تغییر کرد و future_date نبود، publish_at رو خالی کن
        if ($value !== MoviesStatus::FutureDate->value) {
            $this->publish_at = null;
        }

        $this->dispatch('status-changed');
    }

    public function updatedMovieId($value)
    {
        if ($value) {
            $this->selectedMovie = Movies::find($value);
        } else {
            $this->selectedMovie = null;
        }
        $this->dispatch('movie-changed', movieId: $value);
    }

    public function syncMovieId($value)
    {
        $this->movie_id = $value;
        $this->updatedMovieId($value);
    }

    public function updatedMultiSelect($value)
    {
        $this->selectedMultiMovies = [];
        if (is_array($value) && count($value) > 0) {
            $this->selectedMultiMovies = Movies::whereIn('id', $value)->get();
        }
        $this->dispatch('multi-select-changed', selectedIds: $value);
    }

    public function syncMultiSelect($value)
    {
        $this->multi_select = $value;
        $this->updatedMultiSelect($value);
    }

    public function updatedIsFree($value)
    {
        $this->dispatch('is-free-changed');
    }

    public function save()
    {
        // اگه status future_date نیست، publish_at رو با تاریخ الان پر کن
        if ($this->status !== MoviesStatus::FutureDate->value) {
            $this->publish_at = Carbon::now()->format('Y-m-d\TH:i');
        }

        // validation رو اجرا کن
        $validated = $this->validate();

        if ($this->publish_at) {
            $this->publish_at = Carbon::parse($this->publish_at)->format('Y-m-d H:i:s');
        }


        // بررسی اینکه فیلم انتخاب شده از نوع سریال باشد
        $movie = Movies::find($this->movie_id);
        if ($movie->content_type !== ContentType::Series) {
            session()->flash('error', 'فقط برای محتوای سریال می‌توانید قسمت اضافه کنید.');
            return;
        }

        // dd([
        // 'movie_id' => $this->movie_id,
        // 'title' => $this->title,
        // 'episode_number' => $this->episode_number,
        // 'runtime' => $this->runtime,
        // 'is_free' => $this->is_free,
        // 'status' => $this->status,
        // 'publish_at' => $this->publish_at,
        // ]);

        // آماده کردن داده‌ها برای ذخیره
        $payload = [
            'movie_id' => $this->movie_id,
            'title' => $this->title,
            'episode_number' => $this->episode_number,
            'runtime' => $this->runtime,
            'is_free' => $this->is_free,
            'status' => $this->status,
            'publish_at' => $this->publish_at, // همیشه از همین یک فیلد استفاده می‌کنیم
        ];

        Episode::create($payload);

        session()->flash('success', 'قسمت با موفقیت ایجاد شد.');
        return redirect()->route('panelAdmin.episodes.index');
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $series = Movies::where('content_type', ContentType::Series->value)
            ->select('id', 'title', 'e_name')
            ->get();

        $movies = Movies::where('content_type', ContentType::Movie->value)
            ->select('id', 'title', 'e_name')
            ->get();

        if ($this->movie_id && !$this->selectedMovie) {
            $this->selectedMovie = Movies::find($this->movie_id);
        }

        if (count($this->multi_select) > 0 && count($this->selectedMultiMovies) === 0) {
            $this->selectedMultiMovies = Movies::whereIn('id', $this->multi_select)->get();
        }

        $statusOptions = collect(MoviesStatus::cases())->map(function ($status) {
            return [
                'id' => $status->value,
                'value' => $status->value,
                'label' => $status->label(),
                'title' => $status->label(),
                'name' => $status->name,
            ];
        })->toArray();

        $this->dispatch('init-custom-select');

        return view('livewire.user-admin.episodes.episode-create', [
            'series' => $series,
            'movies' => $movies,
            'episodeStatuses' => MoviesStatus::cases(),
            'selectedMultiMovies' => $this->selectedMultiMovies,
            'statusOptions' => $statusOptions,
        ]);
    }
}