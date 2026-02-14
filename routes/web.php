<?php

use App\Livewire\Front\ArchivePage;
use App\Livewire\Front\HomePage;
use App\Livewire\Front\Single;
use App\Livewire\Front\VideoPlay;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//})->name('welcome');


Route::get('/', HomePage::class)->name('welcome');
Route::get('/archive/{section}', ArchivePage::class)
    ->name('archive.index');
Route::get('/movie/{imdbId}-{slug}', Single::class)
    ->name('movie.single')->defaults('type', 'movie');
Route::get('/series/{imdbId}-{slug}', Single::class)
    ->name('series.single')->defaults('type', 'series');

// صفحه پلیر (کامپوننت Livewire)
Route::get('/play/{media_type}/{media_id}/{quality_id}', \App\Livewire\Front\VideoPlay::class)
    ->name('video.play');

// Proxy برای استریم
Route::get('/proxy/{token}', [App\Http\Controllers\VideoController::class, 'proxyStream'])
    ->name('video.proxy');

// دانلود
Route::get('/download/{token}', [App\Http\Controllers\VideoController::class, 'download'])
    ->name('video.download');
