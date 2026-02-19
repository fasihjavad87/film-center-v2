<?php

namespace App\Livewire\UserAdmin\Movies;

use App\Models\Category;
use App\Models\Countries;
use App\Models\Movies;
use App\Enums\ContentType;
use App\Enums\MoviesStatus;
use App\Enums\SeriesStatus;
use App\Enums\PersonRoles;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Modelable;
use Livewire\Component;
use Livewire\WithFileUploads;
use Carbon\Carbon;

class MovieEdite extends Component
{
    use WithFileUploads;

    public $movie; // نگهداری مدل فیلم
    public $title, $e_name, $slug, $description, $runtime;
    public $content_type;
    public $status;
    public $playback_status;
    public $publish_at;
    public $categories = [], $countries = [];
    public $imdb_id, $imdb_rating, $release_year, $language, $age_rating;
    public $is_free;

    // برای بازیگران
    public array $actorPersonIds = [];
    public array $actorIndexPersonIds = []; // برای بازیگران اصلی

    public array $directorPersonIds = [];
    public array $authorPersonIds = [];
    public array $doublerPersonIds = [];

    public array $selectedMediaIds = [];
    #[Modelable]
    public ?int $indexMediaId = null;

    protected $listeners = [
        'primaryMediaChanged',
        'indexIdsUpdated' => 'handleIndexIdsUpdate'
    ];

    public function mount(Movies $movie)
    {
        // Eager loading تمام روابط مورد نیاز
        $this->movie = $movie->load([
            'categories',
            'countries',
            'details',
            'media',
            'persons'
        ]);

        // اطلاعات اصلی
        $this->title = $this->movie->title;
        $this->e_name = $this->movie->e_name;
        $this->slug = $this->movie->slug;
        $this->content_type = $this->movie->content_type instanceof ContentType
            ? $this->movie->content_type->value
            : $this->movie->content_type;
        $this->status = $this->movie->status instanceof MoviesStatus
            ? $this->movie->status->value
            : $this->movie->status;
        $this->description = $this->movie->description;
        $this->runtime = $this->movie->runtime;
        $this->playback_status = $this->movie->playback_status instanceof SeriesStatus
            ? $this->movie->playback_status->value
            : $this->movie->playback_status;
        $this->publish_at = $this->movie->publish_at ? Carbon::parse($this->movie->publish_at)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i');
        $this->is_free = (bool)$this->movie->is_free;

        $this->categories = $this->movie->categories->pluck('id')->toArray();
        $this->countries = $this->movie->countries->pluck('id')->toArray();

        // اطلاعات IMDb
        if ($this->movie->details) {
            $this->imdb_id = $this->movie->details->imdb_id;
            $this->imdb_rating = $this->movie->details->imdb_rating;
            $this->release_year = $this->movie->details->release_year;
            $this->language = $this->movie->details->language;
            $this->age_rating = $this->movie->details->age_rating;
        }

        // رسانه‌ها
        $this->selectedMediaIds = $this->movie->media->pluck('id')->toArray();
        $primaryMedia = $this->movie->media->where('pivot.index', true)->first();
        $this->indexMediaId = $primaryMedia ? $primaryMedia->id : null;

        // اشخاص
        $this->loadExistingPersons();

        // ارسال مقدار اولیه به کامپوننت MediaRelationManager
        if ($this->indexMediaId !== null) {
            $this->dispatch('set-primary-media', mediaId: $this->indexMediaId)->to('user-admin.relation-manager.media-relation-manager');
        }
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
        if ($value === ContentType::Movie->value) {
            $this->playback_status = null;
        }
    }

    public function updatedStatus($value)
    {
        $this->dispatch('status-changed');
    }

    /**
     * متد دریافت indexهای به‌روز شده از کامپوننت PersonRelationManager
     */
    public function handleIndexIdsUpdate($role, $indexIds)
    {
        if ($role === PersonRoles::Actor->value) {
            $this->actorIndexPersonIds = $indexIds;

            // اطمینان حاصل کن که همه indexها در actorPersonIds هستند
            $missingInAll = array_diff($indexIds, $this->actorPersonIds);
            if (!empty($missingInAll)) {
                $this->actorPersonIds = array_merge($this->actorPersonIds, $missingInAll);
            }
        }
    }

    /**
     * بارگذاری اشخاص موجود از مدل
     */
    private function loadExistingPersons()
    {
        $persons = $this->movie->persons;

        // بازیگران - همه بازیگران (اصلی و فرعی)
        $actorPersons = $persons->where('pivot.role', PersonRoles::Actor->value);
        $this->actorPersonIds = $actorPersons->pluck('id')->toArray();

        // بازیگران اصلی - فقط آنهایی که index = true هستند
        $this->actorIndexPersonIds = $actorPersons
            ->where('pivot.index', true)
            ->pluck('id')
            ->toArray();

        // کارگردانان
        $this->directorPersonIds = $persons
            ->where('pivot.role', PersonRoles::Director->value)
            ->pluck('id')
            ->toArray();

        // نویسندگان
        $this->authorPersonIds = $persons
            ->where('pivot.role', PersonRoles::Author->value)
            ->pluck('id')
            ->toArray();

        // دوبلورها
        $this->doublerPersonIds = $persons
            ->where('pivot.role', PersonRoles::Doubler->value)
            ->pluck('id')
            ->toArray();
    }

    /**
     * متد ذخیره‌سازی نهایی
     */
    public function save()
    {
        // اگر status future_date نیست، publish_at رو با تاریخ الان پر کن
        if ($this->status !== MoviesStatus::FutureDate->value) {
            $this->publish_at = Carbon::now()->format('Y-m-d\TH:i');
        }

        $rules = [
            'title' => 'required|string|max:255',
            'e_name' => 'required|string|max:255',
            'slug' => 'required|unique:movies,slug,' . $this->movie->id,
            'content_type' => 'required|in:' . implode(',', array_column(ContentType::cases(), 'value')),
            'status' => 'required|in:' . implode(',', array_column(MoviesStatus::cases(), 'value')),
            'description' => 'required|string',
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
        } else {
            $rules['runtime'] = 'required|numeric|min:1';
        }

        // اگر status future_date باشه، publish_at باید الزامی باشه و بعد از now
        if ($this->status === MoviesStatus::FutureDate->value) {
            $rules['publish_at'] = 'required|date_format:Y-m-d\TH:i|after:now';
        }

        $this->validate($rules);

        // تبدیل publish_at به فرمت مناسب دیتابیس
        $publishAtFormatted = $this->publish_at ? Carbon::parse($this->publish_at)->format('Y-m-d H:i:s') : now();

        // به‌روزرسانی اطلاعات فیلم
        $this->movie->update([
            'title' => $this->title,
            'e_name' => $this->e_name,
            'slug' => $this->slug,
            'content_type' => $this->content_type,
            'status' => $this->status,
            'description' => $this->description,
            'runtime' => $this->content_type === ContentType::Movie->value ? $this->runtime : null,
            'playback_status' => $this->content_type === ContentType::Series->value ? $this->playback_status : null,
            'publish_at' => $publishAtFormatted,
            'is_free' => $this->is_free ?? false,
        ]);

        // sync دسته‌بندی‌ها و کشورها
        $this->movie->categories()->sync($this->categories);
        $this->movie->countries()->sync($this->countries);

        // به‌روزرسانی جزئیات
        if ($this->movie->details) {
            $this->movie->details()->update([
                'imdb_id' => $this->imdb_id,
                'imdb_rating' => $this->imdb_rating,
                'release_year' => $this->release_year,
                'language' => $this->language,
                'age_rating' => $this->age_rating,
            ]);
        }

        // آپدیت رسانه‌ها
        if (!empty($this->selectedMediaIds)) {
            $mediaData = [];
            foreach ($this->selectedMediaIds as $mediaId) {
                $mediaData[$mediaId] = ['index' => $mediaId == $this->indexMediaId];
            }
            $this->movie->media()->sync($mediaData);
        } else {
            $this->movie->media()->detach();
        }

        // آپدیت اشخاص
        $this->ensureIndexIdsAreInSync();
        $this->updateMoviePersons();

        session()->flash('success', 'فیلم با موفقیت به‌روزرسانی شد.');
        return redirect()->route('panelAdmin.movies.index');
    }

    /**
     * اطمینان از sync بودن indexها
     */
    private function ensureIndexIdsAreInSync()
    {
        // فقط indexهایی که در selectedPersonIds هستند معتبرند
        $this->actorIndexPersonIds = array_intersect(
            $this->actorIndexPersonIds,
            $this->actorPersonIds
        );
    }

    /**
     * آپدیت اشخاص در دیتابیس
     */
    // private function updateMoviePersons()
    // {
    //     $roles = [
    //         PersonRoles::Actor->value => [
    //             'ids' => $this->actorPersonIds,
    //             'primary_ids' => $this->actorIndexPersonIds,
    //         ],
    //         PersonRoles::Director->value => [
    //             'ids' => $this->directorPersonIds,
    //         ],
    //         PersonRoles::Author->value => [
    //             'ids' => $this->authorPersonIds,
    //         ],
    //         PersonRoles::Doubler->value => [
    //             'ids' => $this->doublerPersonIds,
    //         ],
    //     ];

    //     foreach ($roles as $role => $data) {
    //         // حذف کامل روابط قبلی برای این نقش
    //         $this->movie->persons()
    //             ->wherePivot('role', $role)
    //             ->detach();

    //         // ایجاد روابط جدید
    //         if (!empty($data['ids'])) {
    //             $syncData = [];
    //             foreach ($data['ids'] as $personId) {
    //                 $syncData[$personId] = [
    //                     'role' => $role,
    //                     'index' => isset($data['primary_ids']) && in_array($personId, $data['primary_ids'])
    //                 ];
    //             }
    //             $this->movie->persons()->attach($syncData);
    //         }
    //     }
    // }
    private function updateMoviePersons()
    {
        $roles = [
            'actors' => [
                'ids' => $this->actorPersonIds,
                'primary_ids' => $this->actorIndexPersonIds,
                'relation' => 'actors',
                'role_value' => PersonRoles::Actor->value
            ],
            'directors' => [
                'ids' => $this->directorPersonIds,
                'relation' => 'directors',
                'role_value' => PersonRoles::Director->value
            ],
            'authors' => [
                'ids' => $this->authorPersonIds,
                'relation' => 'authors',
                'role_value' => PersonRoles::Author->value
            ],
            'doublers' => [
                'ids' => $this->doublerPersonIds,
                'relation' => 'doublers',
                'role_value' => PersonRoles::Doubler->value
            ],
        ];

        foreach ($roles as $config) {
            if (empty($config['ids'])) {
                // اگر خالی بود، همه رو حذف کن
                $this->movie->{$config['relation']}()->detach();
                continue;
            }

            $syncData = [];
            foreach ($config['ids'] as $personId) {
                $syncData[$personId] = [
                    'role' => $config['role_value'],
                    'index' => isset($config['primary_ids']) && in_array($personId, $config['primary_ids'])
                ];
            }

            // sync کار می‌کنه! نیازی به detach قبلی نیست
            $this->movie->{$config['relation']}()->sync($syncData);
        }
    }

    #[Layout('panel-admin.master')]
    public function render(): View
    {
        $this->dispatch('init-custom-select');

        $allCategories = Category::select('id', 'name', 'e_name')->get();
        $allCountries = Countries::select('id', 'name_fa', 'name_en')->get();

        // آماده‌سازی years برای searchable-select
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

        // آماده‌سازی contentTypes
        $contentTypes = collect(ContentType::cases())->map(function ($type) {
            return [
                'id' => $type->value,
                'value' => $type->value,
                'label' => $type->label(),
                'title' => $type->label(),
                'name' => $type->name,
            ];
        })->toArray();

        // آماده‌سازی contentStatuses
        $contentStatuses = collect(MoviesStatus::cases())->map(function ($status) {
            return [
                'id' => $status->value,
                'value' => $status->value,
                'label' => $status->label(),
                'title' => $status->label(),
                'name' => $status->name,
            ];
        })->toArray();

        // آماده‌سازی seriesStatuses
        $seriesStatuses = collect(SeriesStatus::cases())->map(function ($status) {
            return [
                'id' => $status->value,
                'value' => $status->value,
                'label' => $status->label(),
                'title' => $status->label(),
                'name' => $status->name,
            ];
        })->toArray();

        return view('livewire.user-admin.movies.movie-edite', [
            'allCategories' => $allCategories,
            'allCountries' => $allCountries,
            'years' => $years,
            'contentTypes' => $contentTypes,
            'contentStatuses' => $contentStatuses,
            'seriesStatuses' => $seriesStatuses,
        ]);
    }
}