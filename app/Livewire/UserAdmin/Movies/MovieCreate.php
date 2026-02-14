<?php

namespace App\Livewire\UserAdmin\Movies;

use App\Models\Category;
use App\Models\Countries;
use App\Models\Movies;
use App\Enums\ContentType;
use App\Enums\MoviesStatus;
use App\Enums\SeriesStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Modelable;
use Livewire\Component;
use Livewire\WithFileUploads;
use Carbon\Carbon;

class MovieCreate extends Component
{
    use WithFileUploads;

    public $title, $e_name, $slug, $description, $runtime;
    public $content_type = ContentType::Movie->value;
    public $status = MoviesStatus::Publish->value;
    public $playback_status = SeriesStatus::Ongoing->value;
    public $scheduled_publish_at;
    public $publish_at;
    public $categories = [], $countries = [];
    public $imdb_id, $imdb_rating, $release_year, $language, $age_rating;
    public $is_free = false;

    public array $selectedMediaIds = [];
    #[Modelable]
    public ?int $indexMediaId = null;

    protected $listeners = ['primaryMediaChanged'];

    public function mount()
    {
        // تنظیم تاریخ انتشار پیش‌فرض به الان
        $this->publish_at = now()->format('Y-m-d\TH:i');
    }

    public function primaryMediaChanged($mediaId)
    {
        $this->indexMediaId = $mediaId;
    }

    public function updatedEName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function updatedContentType($value)
    {
        // اگر نوع محتوا فیلم بود، فیلدهای سریال رو ریست کن
        if ($value === ContentType::Movie->value) {
            $this->playback_status = null;
        }
    }

    public function updatedStatus($value)
    {
        // اگر وضعیت FutureDate نبود، زمان‌بندی رو پاک کن
        if ($value !== MoviesStatus::FutureDate->value) {
            $this->scheduled_publish_at = null;
        }
    }

    public function save()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'e_name' => 'required|string|max:255',
            'slug' => 'required|unique:movies,slug', // changed from contents to movies
            'status' => 'required|in:' . implode(',', array_column(MoviesStatus::cases(), 'value')),
            'description' => 'required|string',
            'content_type' => 'required|in:' . implode(',', array_column(ContentType::cases(), 'value')),
            'runtime' => 'required_if:content_type,movie|nullable|numeric|min:1',
            'is_free' => 'boolean',
            'categories' => 'required|array|min:1',
            'countries' => 'required|array|min:1',
            'imdb_id' => 'required|string|max:50',
            'imdb_rating' => 'required|numeric|min:0|max:10',
            'release_year' => 'required|integer|min:1900|max:' . (now()->year + 5),
            'language' => 'required|string|max:100',
            'age_rating' => 'required|string|max:20',
            'publish_at' => 'required|date_format:Y-m-d\TH:i',
        ];

        // قوانین مخصوص سریال
        if ($this->content_type === ContentType::Series->value) {
            $rules['playback_status'] = 'required|in:' . implode(',', array_column(SeriesStatus::cases(), 'value'));
        }

        // قانون برای زمان‌بندی انتشار
        if ($this->status === MoviesStatus::FutureDate->value) {
            $rules['scheduled_publish_at'] = 'required|date_format:Y-m-d\TH:i|after:now';
        }

        $this->validate($rules);

        $contentData = [
            'title' => $this->title,
            'e_name' => $this->e_name,
            'slug' => $this->slug,
            'content_type' => $this->content_type,
            'status' => $this->status,
            'description' => $this->description,
            'runtime' => $this->content_type === ContentType::Movie->value ? $this->runtime : null,
            'playback_status' => $this->content_type === ContentType::Series->value ? $this->playback_status : null,
            'scheduled_publish_at' => $this->status === MoviesStatus::FutureDate->value ? $this->scheduled_publish_at : null,
            'publish_at' => Carbon::parse($this->publish_at)->format('Y-m-d H:i:s'),
            'is_free' => $this->is_free ?? false,
        ];

        $content = Movies::create($contentData);

        // sync categories و countries با آرایه‌های دریافتی
        $content->categories()->sync($this->categories);
        $content->countries()->sync($this->countries);

        // ایجاد جزئیات
        $content->details()->create([
            'imdb_id' => $this->imdb_id,
            'imdb_rating' => $this->imdb_rating,
            'release_year' => $this->release_year,
            'language' => $this->language,
            'age_rating' => $this->age_rating,
        ]);

        // attached media with pivot data
        if (!empty($this->selectedMediaIds)) {
            foreach ($this->selectedMediaIds as $mediaId) {
                $pivotData = ['index' => ($mediaId == $this->indexMediaId)];
                $content->media()->attach($mediaId, $pivotData);
            }
        }

        session()->flash('success', 'فیلم با موفقیت ایجاد شد.');
        return redirect()->route('panelAdmin.movies.index');
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $this->dispatch('init-custom-select');

        $this->dispatch('init-custom-select');

        $allCategories = Category::select('id', 'name', 'e_name')->get();
        $allCountries = Countries::select('id', 'name_fa', 'name_en')->get();

        // آماده‌سازی years برای searchable-select با ساختار یکسان
        $years = collect(range(1970, now()->addYears(6)->year))->map(function ($year) {
            return [
                'id' => $year,
                'value' => $year,
                'year' => $year,
                'label' => $year,
                'title' => $year,
                'name' => $year,
            ];
        })->values()->toArray();

        // آماده‌سازی contentTypes با ساختار یکسان
        $contentTypes = collect(ContentType::cases())->map(function ($type) {
            return [
                'id' => $type->value,
                'value' => $type->value,
                'label' => $type->label(),
                'title' => $type->label(),
                'name' => $type->name,
            ];
        })->toArray();

        // آماده‌سازی contentStatuses با ساختار یکسان
        $contentStatuses = collect(MoviesStatus::cases())->map(function ($status) {
            return [
                'id' => $status->value,
                'value' => $status->value,
                'label' => $status->label(),
                'title' => $status->label(),
                'name' => $status->name,
            ];
        })->toArray();

        // آماده‌سازی seriesStatuses با ساختار یکسان (نه mapWithKeys)
        $seriesStatuses = collect(SeriesStatus::cases())->map(function ($status) {
            return [
                'id' => $status->value,
                'value' => $status->value,
                'label' => $status->label(),
                'title' => $status->label(),
                'name' => $status->name,
            ];
        })->toArray();

        return view('livewire.user-admin.movies.movie-create', [
            'allCategories' => $allCategories,
            'allCountries' => $allCountries,
            'years' => $years,
            'contentTypes' => $contentTypes,
            'contentStatuses' => $contentStatuses,
            'seriesStatuses' => $seriesStatuses,
        ]);
    }
}