<?php

namespace App\Http\Traits;

use App\Models\Movies;
use App\Models\Series;
trait LoadsMediaByType
{
    /**
     * Load movie or series by slug + imdbId (imdbId is stored in related details table).
     *
     * @param  string  $type   'movie'|'series'
     * @param  string|int $imdbId
     * @param  string $slug
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function loadMedia(string $type, $imdbId, string $slug)
    {
        $imdbId = (string) $imdbId;

        return match ($type) {
            'movie' => Movies::where('slug', $slug)
                ->whereHas('details', fn($q) => $q->where('imdb_id', $imdbId))
                ->with(['details', 'primaryMedia', 'categories' , 'countries']) // هر ریلیشنی که لازم داری
                ->firstOrFail(),

            'series' => Series::where('slug', $slug)
                ->whereHas('details', fn($q) => $q->where('imdb_id', $imdbId))
                ->with(['details', 'primaryMedia', 'seasons' , 'categories' , 'countries'])
                ->firstOrFail(),

//            default => abort(404, 'Invalid media type.')
        };
    }
}
