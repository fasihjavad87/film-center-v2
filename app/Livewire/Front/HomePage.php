<?php

namespace App\Livewire\Front;

use App\Models\HomeSection;
use App\Models\Movies;
use App\Models\Series;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

class HomePage extends Component
{

//    public $name;
//    public $email;
//    public $avatar;
//    public bool $isActive = false;
    public $sliderOne = [];
    public $sections = [];

    public function mount(): void
    {
        $movies = Movies::query()
            ->with(['details', 'primaryMedia', 'categories'])
            ->latest()
            ->take(5)
            ->get();

        $series = Series::query()
            ->with(['details', 'primaryMedia', 'categories'])
            ->latest()
            ->take(5)
            ->get();

// فقط الحاق (بدون شافل)
        $this->sliderOne = collect($movies->concat($series)->all());


        $sections = HomeSection::query()
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $this->sections = $sections->map(function ($section) {
            return [
                'id' => $section->id,
                'title' => $section->title,
                'items' => $this->getItemsForSection($section),
            ];
        });
//        dd($this->sections);

//dd($this->sliderOne);

//        $user = Auth::user(); // گرفتن اطلاعات کاربر لاگین شده
//
//        if ($user) {
//            $this->name = $user->name;
//            $this->email = $user->email;
//            $this->avatar = $user->avatar;
//        }
//        $this->isActive = UserSubscriptions::hasActiveSubscription();
    }


    public function getItemsForSection($section)
    {
        $model = $section->type === 'series' ? Series::query() : Movies::query();

        $model->with(['details', 'primaryMedia']);
        if ($section->type === 'series') {
            $model->with('seasons');
        }

        switch ($section->filter_type) {
            case 'latest':
                $model->latest();
                break;

            case 'trending':
                $model->orderByDesc('views'); // فرض بر اینه که ستون views داری
                break;

            case 'high_imdb':
                $minImdb = (float)($section->filter_value ?? 7);
//                dd($minImdb);
                $model->withAggregate('details as imdb_rating', 'imdb_rating')
                    ->having('imdb_rating', '>=', $minImdb)
                    ->orderByDesc('imdb_rating');
                break;

            case 'category':
                $categoryId = (int)($section->filter_value ?? 0);
                if ($categoryId) {
                    $model->whereHas('categories', function ($q) use ($categoryId) {
                        $q->where('categories.id', $categoryId);
                    });
                }
                break;

            case 'moviesonly':
                $model = Movies::query();
                break;

            case 'seriesonly':
                $model = Series::query();
                break;
        }

        return $model->take($section->limit)->get();
    }


    #[Layout('front.master')]
    public function render(): View
    {
        return view('livewire.front.home-page');
    }
}
