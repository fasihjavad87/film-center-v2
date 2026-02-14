<?php

namespace App\Enums;

enum FilterTypeSection:string
{
    case Latest = 'latest';   // جدیدترین‌ها
    case Trending = 'trending';  // پربازدیدترین‌ها
//    case Genre = 'genre'; // بر اساس ژانر
    case Category = 'category';  // بر اساس دسته‌بندی
//    case TopRated = 'top_rated';  // برترین امتیازها
    case HighImdb = 'high_imdb';  // IMDB بالا
//    case ComingSoon = 'coming_soon';  // به زودی
//    case ThisWeek = 'this_week';  // اضافه شده در این هفته
//    case EditorPick = 'editor_pick';  // انتخاب ادمین
    case MoviesOnly = 'movies_only';  // فقط فیلم‌ها
    case SeriesOnly = 'series_only';  // فقط سریال‌ها
//    case WithTrailer = 'with_trailer';  // دارای تریلر
//    case Decade = 'decade';   // دهه خاص

    public function label(): string
    {
        return match ($this) {
            self::Latest => 'جدید ترین‌ها',
            self::Trending => 'پربازدیدترین‌ها',
            self::HighImdb => 'IMDB بالا',
            self::MoviesOnly => 'فقط فیلم‌ها',
            self::SeriesOnly => 'فقط سریال‌ها',
            self::Category => 'دسته بندی',
        };
    }
}
