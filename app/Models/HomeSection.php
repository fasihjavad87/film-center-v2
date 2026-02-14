<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    protected $fillable = ['title', 'type', 'filter_type', 'filter_value', 'limit', 'order', 'is_active'];

    public function filterTypeLabel(): string
    {
        return match ($this->filter_type) {
            'latest' => 'جدید ترین‌ها',
            'trending' => 'پربازدیدترین‌ها',
            'high_imdb' => 'IMDB بالا',
            'movies_only' => 'فقط فیلم‌ها',
            'series_only' => 'فقط سریال‌ها',
            'category' => 'دسته بندی',
            default => 'نامشخص',
        };
    }

    public function typeSelectLabel(): string
    {
        return match ($this->type) {
            'movies' => 'فیلم',
            'series' => 'سریال',
            default => 'نامشخص',
        };
    }


    // App\Models\HomeSection.php

    public function getItems()
    {
        $model = $this->getBaseQuery();   // مدل فیلم یا سریال
        $model = $this->applyFilter($model); // اعمال فیلتر
        return $model->take($this->limit)->get();  // محدودیت سقف
    }

    public function getAllItems()
    {
        $model = $this->getBaseQuery();
        $model = $this->applyFilter($model);
        return $model->get();
    }

    public function getBaseQuery()
    {
        return $this->type === 'series'
            ? \App\Models\Series::query()->with(['details', 'primaryMedia' , 'seasons'])
            : \App\Models\Movies::query()->with(['details', 'primaryMedia']);
    }

    public function applyFilter($model)
    {
        switch ($this->filter_type) {

            case 'latest':
                $model->latest();
                break;

            case 'trending':
                $model->orderByDesc('views');
                break;

            case 'high_imdb':
                $minImdb = (float)($this->filter_value ?? 7);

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

            case 'movies_only':
                $model = \App\Models\Movies::query()->with(['details', 'primaryMedia']);
                break;

            case 'series_only':
                $model = \App\Models\Series::query()->with(['details', 'primaryMedia']);
                break;
        }

        return $model;
    }

}
