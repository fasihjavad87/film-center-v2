<?php

use App\Enums\ContentType;
use App\Enums\MoviesStatus;
use App\Enums\SeriesStatus;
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
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('e_name');
            $table->string('slug');
            $table->string('content_type')->default(ContentType::Movie->value);
            $table->string('status')->default(MoviesStatus::Publish->value);
            $table->string('playback_status')->default(SeriesStatus::Ongoing->value)->nullable();
            $table->unsignedSmallInteger('runtime')->nullable();
            // $table->string('movie_url', 500)->nullable();
            // $table->string('movie_file')->nullable();
            $table->dateTime('publish_at')->nullable();
            $table->boolean('is_free')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};