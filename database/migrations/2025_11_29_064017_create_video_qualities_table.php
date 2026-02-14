<?php

use App\Enums\VideoQualities;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('video_qualities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('movie_id');
            $table->string('movie_type'); // movie OR series
            $table->string('quality')->default(VideoQualities::HD->value);
            $table->string('file_url', 1000 );
            $table->unsignedSmallInteger('file_size')->nullable();
            $table->boolean('is_dub')->default(false);
            $table->boolean('is_sub')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_qualities');
    }
};