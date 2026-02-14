<?php

namespace App\Livewire\Front;

use App\Http\Traits\LoadsMediaByType;
use App\Models\Episode;
use App\Models\Movies;
use App\Models\Series;
use App\Models\Trailers;
use App\Models\UserFavoriteItem;
use App\Models\UserFavoriteList;
use App\Models\UserSubscriptions;
use App\Services\FavoriteService;
use App\Services\VideoAccessService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Illuminate\Support\Collection;
use Livewire\Component;

class Single extends Component
{
    use LoadsMediaByType;

    // ========== PROPERTIES ==========
    public $type;
    public $imdbId;
    public $slug;
    public $item;
    public $country;
    public $itemLink;
    public $mediaExtraLink;
    public $isLoadingLinks = false;
    public $isActiveSubscriptions;
    public $activeTab = 'summary';
    public $showDownloadModal = false;
    public $showQualityModal = false;
    public Collection $seasons;
    public $openSeason = 1;
    public $similarItems;
    public $favoriteId;
    public $favoriteType;
    public Collection $favoriteLists;
    public $newListName = '';
    public $activeFavoriteTab = 'allLists';
    public $isInAnyList = false;

    public Collection $limitedFavoriteLists;
    protected ?VideoAccessService $videoService = null;
    protected ?FavoriteService $favoriteService = null; // تغییر به nullable

    // ========== HELPER METHOD ==========
    private function getFavoriteService(): FavoriteService
    {
        if (!$this->favoriteService) {
            $this->favoriteService = app(FavoriteService::class);
        }

        return $this->favoriteService;
    }

    // ========== MOUNT ==========
    public function mount($type, $imdbId, $slug)
    {
        $this->type = $type;
        $this->imdbId = $imdbId;
        $this->slug = $slug;
        $this->isActiveSubscriptions = UserSubscriptions::hasActiveSubscription();
        $this->item = $this->loadMedia($type, $imdbId, $slug)
            ->load('trailers');

        $this->favoriteLists = collect();
        $this->limitedFavoriteLists = collect();
        $this->favoriteId = $this->item->id;
        $this->favoriteType = $type;

        if (auth()->check()) {
            $this->loadLists();

            $this->isInAnyList = $this->getFavoriteService()->isItemInAnyList(
                $this->favoriteId,
                $this->favoriteType,
                auth()->user()
            );
        }

        $this->loadSimilarItems();

        $this->seasons = collect();

        if ($this->type === 'series') {
            $this->loadSeasons();
        }
    }

    public function loadLists()
    {
        if (auth()->check()) {
            // گرفتن لیست با آیتم‌های محدود شده
            $this->favoriteLists = $this->getFavoriteService()->getUserLists(auth()->user());

            $this->isInAnyList = $this->getFavoriteService()->isItemInAnyList(
                $this->favoriteId,
                $this->favoriteType,
                auth()->user()
            );
        } else {
            $this->favoriteLists = collect();
        }
    }

    public function updateLists()
    {
        if (auth()->check()) {
            // فقط داده‌ها رو دوباره بگیر
            $this->favoriteLists = $this->getFavoriteService()->getUserLists(auth()->user());
        }
    }

    public function toggleList($listId)
    {
        $result = $this->getFavoriteService()->toggleItem(
            $listId,
            $this->favoriteId,
            $this->favoriteType,
            auth()->user()
        );

        if ($result === false) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'دسترسی غیرمجاز',
                'type' => 'error',
                'duration' => 5000
            ]);
            return;
        }

        // به جای loadLists کامل، فقط آپدیت کن
        $this->updateLists();

        $this->dispatch('toast-notification', [
            'title' => 'موفق',
            'message' => $result === 'added' ? 'به لیست افزوده شد' : 'از لیست حذف شد',
            'type' => 'success',
            'duration' => 3000
        ]);
    }

    public function isInList($listId)
    {
        if (!$listId || !$this->favoriteId || !$this->favoriteType) {
            return false;
        }

        // مستقیماً از دیتابیس چک کنید
        return UserFavoriteItem::where('list_id', $listId)
            ->where('item_id', $this->favoriteId)
            ->where('item_type', $this->favoriteType)
            ->exists();
    }

    public function createList()
    {
        $this->validate([
            'newListName' => 'required|string|min:2|max:50'
        ]);

        try {
            UserFavoriteList::create([
                'user_id' => auth()->id(),
                'name' => $this->newListName,
                'show_all_users' => false
            ]);

            // آپدیت لیست‌ها بدون رندر کامل
            $this->updateLists();

            // ریست فیلد و تغییر تب
            $this->newListName = '';
            $this->activeFavoriteTab = 'allLists';

            // dispatch event برای Alpine.js
            $this->dispatch('list-created');

            $this->dispatch('toast-notification', [
                'title' => 'موفق',
                'message' => 'لیست جدید با موفقیت ایجاد شد',
                'type' => 'success',
                'duration' => 5000
            ]);

        } catch (\Exception $e) {
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'خطا در ایجاد لیست',
                'type' => 'error',
                'duration' => 5000
            ]);
        }
    }

    public function setActiveTab($tab)
    {
        $this->activeFavoriteTab = $tab;
    }

    public function getFavoriteListsProperty()
    {
        // از favoriteLists استفاده کنید که حالا با limitedItems لود شده
        return $this->favoriteLists ?? collect();
    }


//    private function loadSimilarItems()
//    {
//        if (!$this->item || !$this->item->categories || $this->item->categories->isEmpty()) {
//            $this->similarItems = collect();
//            return;
//        }
//
//        // گرفتن ID دسته‌بندی‌های آیتم فعلی
//        $categoryIds = $this->item->categories->pluck('id')->toArray();
//
//        // حداقل باید ۲ دسته‌بندی مشترک داشته باشند
//        $minCommonCategories = 2;
//
//        if ($this->type === 'movie') {
//            $query = Movies::where('id', '!=', $this->item->id)
//                ->whereHas('categories', function ($q) use ($categoryIds) {
//                    $q->whereIn('categories.id', $categoryIds);
//                }, '>=', $minCommonCategories)
//                ->with(['details', 'primaryMedia', 'categories'])
////                ->active() // اگر scope active دارید
//                ->limit(5);
//
//            $this->similarItems = $query->get();
//        } else {
//            $query = Series::where('id', '!=', $this->item->id)
//                ->whereHas('categories', function ($q) use ($categoryIds) {
//                    $q->whereIn('categories.id', $categoryIds);
//                }, '>=', $minCommonCategories)
//                ->with(['details', 'primaryMedia', 'categories'])
////                ->active() // اگر scope active دارید
//                ->limit(5);
//
//            $this->similarItems = $query->get();
//        }
//
//        // اگر آیتم‌های مشابه کافی نبود، آیتم‌های بیشتری با ۱ دسته‌بندی مشترک اضافه کن
//        if ($this->similarItems->count() < 5) {
//            $remaining = 5 - $this->similarItems->count();
//
//            if ($this->type === 'movie') {
//                $additional = Movies::where('id', '!=', $this->item->id)
//                    ->whereNotIn('id', $this->similarItems->pluck('id'))
//                    ->whereHas('categories', function ($q) use ($categoryIds) {
//                        $q->whereIn('categories.id', $categoryIds);
//                    })
//                    ->with(['details', 'primaryMedia', 'categories'])
////                    ->active()
//                    ->limit($remaining)
//                    ->get();
//            } else {
//                $additional = Series::where('id', '!=', $this->item->id)
//                    ->whereNotIn('id', $this->similarItems->pluck('id'))
//                    ->whereHas('categories', function ($q) use ($categoryIds) {
//                        $q->whereIn('categories.id', $categoryIds);
//                    })
//                    ->with(['details', 'primaryMedia', 'categories'])
////                    ->active()
//                    ->limit($remaining)
//                    ->get();
//            }
//
//            $this->similarItems = $this->similarItems->merge($additional);
//        }
//    }

    private function loadSimilarItems()
    {
        if (!$this->item || !$this->item->categories || $this->item->categories->isEmpty()) {
            $this->similarItems = collect();
            return;
        }

        $categoryIds = $this->item->categories->pluck('id')->toArray();
        $minCommonCategories = 2;

        // تبدیل به آرایه ساده با دسترسی به اولین primaryMedia
        $movies = Movies::where('id', '!=', $this->item->id)
            ->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            }, '>=', $minCommonCategories)
            ->with(['details', 'primaryMedia', 'categories'])
            ->limit(3)
            ->get()
            ->map(function ($movie) {
                return [
                    'id' => $movie->id,
                    'title' => $movie->title,
                    'slug' => $movie->slug,
                    'media_type' => 'movie',
                    'details' => $movie->details,
                    'primary_media_url' => $movie->primaryMedia->first()->url ?? null, // تغییر اینجا
                    'categories' => $movie->categories,
                    'imdb_id' => $movie->details->imdb_id ?? null,
                    'release_year' => $movie->details->release_year ?? null,
                    'imdb_rating' => $movie->details->imdb_rating ?? null,
                ];
            })->toArray();

        $series = Series::where('id', '!=', $this->item->id)
            ->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            }, '>=', $minCommonCategories)
            ->with(['details', 'primaryMedia', 'categories'])
            ->limit(3)
            ->get()
            ->map(function ($series) {
                return [
                    'id' => $series->id,
                    'title' => $series->title,
                    'slug' => $series->slug,
                    'media_type' => 'series',
                    'details' => $series->details,
                    'primary_media_url' => $series->primaryMedia->first()->url ?? null, // تغییر اینجا
                    'categories' => $series->categories,
                    'imdb_id' => $series->details->imdb_id ?? null,
                    'release_year' => $series->details->release_year ?? null,
                    'imdb_rating' => $series->details->imdb_rating ?? null,
                ];
            })->toArray();

        // ترکیب و مخلوط کردن
        $allItems = array_merge($movies, $series);
        shuffle($allItems);
        $this->similarItems = collect(array_slice($allItems, 0, 5));

        // اگر آیتم‌های مشابه کافی نبود...
        if ($this->similarItems->count() < 5) {
            $remaining = 5 - $this->similarItems->count();

            // گرفتن از هر دو مدل با ۱ دسته‌بندی مشترک
            $additionalMovies = Movies::where('id', '!=', $this->item->id)
                ->whereNotIn('id', $this->similarItems->where('media_type', 'movie')->pluck('id'))
                ->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                })
                ->with(['details', 'primaryMedia', 'categories'])
                ->limit(ceil($remaining / 2))
                ->get()
                ->map(function ($movie) {
                    return [
                        'id' => $movie->id,
                        'title' => $movie->title,
                        'slug' => $movie->slug,
                        'media_type' => 'movie',
                        'details' => $movie->details,
                        'primary_media_url' => $movie->primaryMedia->first()->url ?? null,
                        'categories' => $movie->categories,
                        'imdb_id' => $movie->details->imdb_id ?? null,
                        'release_year' => $movie->details->release_year ?? null,
                        'imdb_rating' => $movie->details->imdb_rating ?? null,
                    ];
                })->toArray();

            $additionalSeries = Series::where('id', '!=', $this->item->id)
                ->whereNotIn('id', $this->similarItems->where('media_type', 'series')->pluck('id'))
                ->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                })
                ->with(['details', 'primaryMedia', 'categories'])
                ->limit(floor($remaining / 2))
                ->get()
                ->map(function ($series) {
                    return [
                        'id' => $series->id,
                        'title' => $series->title,
                        'slug' => $series->slug,
                        'media_type' => 'series',
                        'details' => $series->details,
                        'primary_media_url' => $series->primaryMedia->first()->url ?? null,
                        'categories' => $series->categories,
                        'imdb_id' => $series->details->imdb_id ?? null,
                        'release_year' => $series->details->release_year ?? null,
                        'imdb_rating' => $series->details->imdb_rating ?? null,
                    ];
                })->toArray();

            $additional = array_merge($additionalMovies, $additionalSeries);
            $this->similarItems = $this->similarItems->merge($additional)->take(5);
        }
    }

// متد computed برای property جدید
    public function getSimilarItemsProperty()
    {
        return $this->similarItems ?? collect();
    }

//    public function getQuality($type, $id)
//    {
//        $videoService = $this->getVideoService();
//        $this->isLoadingLinks = true;
//        if ($videoService->checkAccessNew($id, Auth::user()->id))
//        {
//            try {
//
//                $this->itemLink = $videoService->getMovieLinkDownload($type, $id) ?? collect();
//            } catch (\Exception $e) {
//                $this->itemLink = collect();
//            } finally {
//                $this->isLoadingLinks = false;
//            }
//
//            $this->dispatch('open-dwn-modal');
//        }else{
//            $this->dispatch('toast-notification', [
//                'title' => 'خطا',
//                'message' => 'برای دانلود این ویدیو نیاز به اشتراک فعال دارید',
//                'type' => 'error',
//                'duration' => 5000
//            ]);
//
////            $this->dispatch(
////                'show-toast',
////                type: 'error',
////                message: 'برای دانلود این ویدیو نیاز به اشتراک فعال دارید'
////            );
//        }

        // dd($this->itemLink);
//    }

    public function getQuality($type, $id)
    {
        $videoService = $this->getVideoService();
        $this->isLoadingLinks = true;

        // بر اساس نوع، مدل مربوطه رو پیدا کن
        $video = null;
        if ($type === 'movie') {
            $video = Movies::find($id);
        } elseif ($type === 'episode') {
            $video = Episode::find($id);
        } elseif ($type === 'series') {
            $video = Series::find($id);
        }

        if (!$video) {
            $this->isLoadingLinks = false;
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'ویدیو پیدا نشد',
                'type' => 'error',
                'duration' => 5000
            ]);
            return;
        }

        // چک دسترسی با شیء کامل
        if ($videoService->checkAccessNew($video, Auth::user()->id ?? null)) {
            try {
                $this->itemLink = $videoService->getMovieLinkDownload($type, $id) ?? collect();
                $this->mediaExtraLink = $videoService->getMediaExtraLinkDownload($type, $id) ?? collect();
            } catch (\Exception $e) {
                $this->itemLink = collect();
                $this->mediaExtraLink = collect();
            } finally {
                $this->isLoadingLinks = false;
            }

            $this->dispatch('open-dwn-modal');
        } else {
            $this->isLoadingLinks = false;
            $this->dispatch('toast-notification', [
                'title' => 'خطا',
                'message' => 'برای دانلود این ویدیو نیاز به اشتراک فعال دارید',
                'type' => 'error',
                'duration' => 5000
            ]);
        }
    }


    // متد جدید برای باز کردن لینک دانلود
    public function openDownloadLink($fileUrl)
    {
        // باز کردن لینک در تب جدید
        return redirect()->away($fileUrl);
    }

    public function getTrailersProperty()
    {
        if (!$this->item) {
            return collect();
        }

        $trailerableType = $this->type === 'movie' ? 'Movie' : 'Series';

        return Trailers::where('trailerable_id', $this->item->id)
            ->where('trailerable_type', $trailerableType)
            ->orderBy('order', 'asc')
            ->get();
    }

    //    private function loadTrailers()
    //    {
    //        // تعیین نوع بر اساس type صفحه
    //        $trailerableType = $this->type === 'movie' ? 'Movie' : 'Series';
    //
    //        // کوئری مستقیم به جدول Trailers
    //        $this->trailers = Trailers::where('trailerable_id', $this->item->id)
    //            ->where('trailerable_type', $trailerableType )
    //            ->orderBy('order', 'asc')
    //            ->get();
    //        dd($this->trailers);
    //    }

    // ========== HELPER METHOD ==========
    //    private function getTrailerableType($type)
    //    {
    //        // اگر namespace مدل‌ها متفاوت است، باید تنظیم کنی
    //        // معمولاً چیزی شبیه 'App\Models\Movie' یا 'App\Models\Series'
    //
    //        // حالت پیش‌فرض:
    //        if ($type === 'movie') {
    //            return 'App\Models\Movie';
    //        } else {
    //            return 'App\Models\Series';
    //        }
    //
    //        // اگر namespace متفاوتی داری، اینجا باید درستش کنی
    //        // مثلاً: return "App\\Models\\" . $type;
    //    }

    // ========== SEASONS METHODS ==========
    private function loadSeasons()
    {
        // بررسی کنیم که آیتم و رابطه seasons وجود داره
        if ($this->item && method_exists($this->item, 'seasons')) {
            $this->seasons = $this->item->seasons()
                ->with(['episodes' => function ($query) {
                    $query->orderBy('episode_number');
                }])
                ->orderBy('season_number')
                ->get();
        }
        // اگر سریال نبود یا seasons وجود نداشت، seasons همچنان یک Collection خالی خواهد بود
    }

    /**
     * گرفتن تعداد کل قسمت‌ها (computed property)
     */
    public function getTotalEpisodesProperty()
    {
        if ($this->type !== 'series' || $this->seasons->isEmpty()) {
            return 0;
        }

        $total = 0;
        foreach ($this->seasons as $season) {
            if ($season->episodes && $season->episodes->count() > 0) {
                $total += $season->episodes->count();
            }
        }
        return $total;
    }

    /**
     * تعداد فصل‌ها
     */
    public function getTotalSeasonsProperty()
    {
        return $this->seasons->count();
    }

    /**
     * تغییر وضعیت باز/بسته بودن فصل
     */
    public function toggleSeason($seasonNumber)
    {
        if ($this->openSeason == $seasonNumber) {
            $this->openSeason = null; // بستن فصل
        } else {
            $this->openSeason = $seasonNumber; // باز کردن فصل
        }
    }

    // ========== HELPER METHODS ==========

    /**
     * گرفتن instance سرویس (lazy loading)
     */
    private function getVideoService(): VideoAccessService
    {
        if (!$this->videoService) {
            $this->videoService = new VideoAccessService();
        }

        return $this->videoService;
    }

    // ========== MAIN METHODS ==========

    /**
     * پخش آنلاین ویدیو
     */
    public function play()
    {
        $videoService = $this->getVideoService();

        // بررسی لاگین (اگر ویدیو رایگان نیست)
        if (!$this->item->is_free && !auth()->check()) {
            $this->dispatch(
                'show-toast',
                type: 'error',
                message: 'برای پخش ویدیو ابتدا وارد حساب کاربری خود شوید'
            );
            return;
        }

        // بررسی دسترسی
        if (!$videoService->checkAccess($this->item, auth()->id())) {
            $this->dispatch(
                'show-toast',
                type: 'error',
                message: 'برای پخش این ویدیو نیاز به اشتراک فعال دارید'
            );
            return;
        }

        // گرفتن کیفیت‌های موجود
        $qualities = $this->getQualitiesProperty();

        if ($qualities->isEmpty()) {
            $this->dispatch(
                'show-toast',
                type: 'error',
                message: 'هیچ لینک پخشی برای این ویدیو موجود نیست'
            );
            return;
        }

        // اولین کیفیت رو انتخاب کن
        $firstQuality = $qualities->first();

        // گرفتن لینک مستقیم از سرویس
        $directUrl = $videoService->getDirectStreamUrl($firstQuality->id, auth()->id());

        if (!$directUrl) {
            $this->dispatch(
                'show-toast',
                type: 'error',
                message: 'خطا در دریافت لینک پخش'
            );
            return;
        }

        // هدایت به صفحه پلیر
        return redirect()->route('video.play', [
            'media_type' => $this->type,
            'media_id' => $this->item->id,
            'quality_id' => $firstQuality->id
        ]);
    }

    /**
     * نمایش مودال دانلود
     */
    public function showDownloadModal()
    {
        $videoService = $this->getVideoService();

        // بررسی لاگین (اگر ویدیو رایگان نیست)
        if (!$this->item->is_free && !auth()->check()) {
            $this->dispatch(
                'show-toast',
                type: 'error',
                message: 'برای دانلود ابتدا وارد حساب کاربری خود شوید'
            );
            return;
        }

        // بررسی دسترسی
        if (!$videoService->checkAccess($this->item, auth()->id())) {
            $this->dispatch(
                'show-toast',
                type: 'error',
                message: 'برای دانلود این ویدیو نیاز به اشتراک فعال دارید'
            );
            return;
        }

        $this->showDownloadModal = true;
    }

    /**
     * ایجاد لینک دانلود
     */
    public function createDownload($qualityId)
    {
        $videoService = $this->getVideoService();

        // بررسی دسترسی
        if (!$videoService->checkAccess($this->item, auth()->id())) {
            $this->dispatch(
                'show-toast',
                type: 'error',
                message: 'شما دسترسی لازم برای دانلود این ویدیو را ندارید'
            );
            return;
        }

        // استفاده از سرویس برای ساخت توکن دانلود
        $tokenInfo = $videoService->createDownloadToken($qualityId, auth()->id());

        $this->showDownloadModal = false;

        // هدایت به دانلود
        return redirect()->route('video.download', ['token' => $tokenInfo['token']]);
    }

    /**
     * گرفتن کیفیت‌ها برای نمایش در مودال
     */
    public function getQualitiesProperty()
    {
        // مرتب‌سازی بر اساس کیفیت (1080p, 720p, 480p, ...)
        return \App\Models\VideoQualities::where('video_id', $this->item->id)
            ->where('video_type', $this->type)
            ->orderByRaw("CAST(SUBSTRING_INDEX(quality, 'p', 1) AS UNSIGNED) DESC")
            ->get();
    }

    public function getCommentableTypeNameProperty()
    {
        return $this->type === 'movie' ? 'فیلم' : 'سریال';
    }

    #[Layout('front.master')]
    public function render()
    {
        return view('livewire.front.single', [
            'totalEpisodes' => $this->totalEpisodes,
            'totalSeasons' => $this->totalSeasons
        ]);
    }
}
