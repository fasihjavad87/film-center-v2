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
    // فقط یک فیلد publish_at داریم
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

        // ارسال مقدار اولیه به کامپوننت MediaRelationManager
        if ($this->indexMediaId !== null) {
            $this->dispatch('set-primary-media', mediaId: $this->indexMediaId)->to('user-admin.relation-manager.media-relation-manager');
        }
    }

    public function primaryMediaChanged($mediaId)
    {
        $this->indexMediaId = $mediaId;

        // ارسال مقدار جدید به کامپوننت MediaRelationManager
        // $this->dispatch('set-primary-media', mediaId: $mediaId)->to('user-admin.relation-manager.media-relation-manager');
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
        // اگر وضعیت FutureDate نبود، publish_at رو خالی کن (اختیاری)
        if ($value !== MoviesStatus::FutureDate->value) {
            // می‌تونیم خالی کنیم یا مقدار پیش‌فرض بدیم
            // $this->publish_at = null;
        }

        $this->dispatch('status-changed');
    }

    public function save()
    {
        // اگر status future_date نیست، publish_at رو با تاریخ الان پر کن
        if ($this->status !== MoviesStatus::FutureDate->value) {
            $this->publish_at = Carbon::now()->format('Y-m-d\TH:i');
        }

        $rules = [
            'title' => 'required|string|max:255',
            'e_name' => 'required|string|max:255',
            'slug' => 'required|unique:movies,slug',
            'status' => 'required|in:' . implode(',', array_column(MoviesStatus::cases(), 'value')),
            'description' => 'required|string',
            'content_type' => 'required|in:' . implode(',', array_column(ContentType::cases(), 'value')),
            // 'runtime' => 'required_if:content_type,movie|nullable|numeric|min:1',
            'is_free' => 'boolean',
            'categories' => 'required|array|min:1',
            'countries' => 'required|array|min:1',
            'imdb_id' => 'required|string|max:50',
            'imdb_rating' => 'required|numeric|min:0|max:10',
            'release_year' => 'required|integer|min:1900|max:' . (now()->year + 5),
            'language' => 'required|string|max:100',
            'age_rating' => 'required|string|max:20',
        ];

        // قوانین مخصوص سریال
        if ($this->content_type === ContentType::Series->value) {
            $rules['playback_status'] = 'required|in:' . implode(',', array_column(SeriesStatus::cases(), 'value'));
        }

        // اگر status future_date باشه، publish_at باید الزامی باشه و بعد از now
        if ($this->status === MoviesStatus::FutureDate->value) {
            $rules['publish_at'] = 'required|date_format:Y-m-d\TH:i|after:now';
        }

        $this->validate($rules);

        // تبدیل publish_at به فرمت مناسب دیتابیس
        $publishAtFormatted = Carbon::parse($this->publish_at)->format('Y-m-d H:i:s');
        // dd('متد save صدا زده شد');

        // dd([
        //     'title' => $this->title,
        //     'e_name' => $this->e_name,
        //     'slug' => $this->slug,
        //     'content_type' => $this->content_type,
        //     'status' => $this->status,
        //     'description' => $this->description,
        //     'runtime' => $this->content_type === ContentType::Movie->value ? $this->runtime : null,
        //     'playback_status' => $this->content_type === ContentType::Series->value ? $this->playback_status : null,
        //     // فقط از publish_at استفاده می‌کنیم
        //     'publish_at' => $publishAtFormatted,
        //     'is_free' => $this->is_free ?? false,

        //     'imdb_id' => $this->imdb_id,
        //     'imdb_rating' => $this->imdb_rating,
        //     'release_year' => $this->release_year,
        //     'language' => $this->language,
        //     'age_rating' => $this->age_rating,
        // ]);

        $contentData = [
            'title' => $this->title,
            'e_name' => $this->e_name,
            'slug' => $this->slug,
            'content_type' => $this->content_type,
            'status' => $this->status,
            'description' => $this->description,
            'runtime' => $this->content_type === ContentType::Movie->value ? $this->runtime : null,
            'playback_status' => $this->content_type === ContentType::Series->value ? $this->playback_status : null,
            // فقط از publish_at استفاده می‌کنیم
            'publish_at' => $publishAtFormatted,
            'is_free' => $this->is_free ?? false,
        ];

        // اگر status future_date هست، scheduled_publish_at رو هم مقداردهی می‌کنیم
        // if ($this->status === MoviesStatus::FutureDate->value) {
        //     $contentData['scheduled_publish_at'] = $publishAtFormatted;
        // }

        $content = Movies::create($contentData);
        // sync categories و countries با آرایه‌های دریافتی
        // $content->categories()->sync($this->categories);
        // $content->categories()->syncWithPivotValues(
        //     $this->categories,
        //     ['movie_type' => $this->content_type]
        // );
        // $categoriesWithPivot = array_fill_keys(
        //     $this->categories,
        //     ['movie_type' => $this->content_type] // 👈 دقیقاً همینه
        // );

        // $content->categories()->sync($categoriesWithPivot);

        // dd('متد save صدا زده شد');
        $content->categories()->sync($this->categories);
        $content->countries()->sync($this->countries);

        // $countriesWithPivot = array_fill_keys(
        //     $this->countries,
        //     ['movie_type' => $this->content_type] // 👈 دقیقاً همینه
        // );

        // $content->countries()->sync($countriesWithPivot);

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

        // آماده‌سازی seriesStatuses با ساختار یکسان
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