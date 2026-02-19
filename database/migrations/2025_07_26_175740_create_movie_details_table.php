<?php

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
        Schema::create('movie_details', function (Blueprint $table) {
            $table->id();

            // ستون‌های Polymorphic با دستور morphs
            $table->morphs('movieable'); // خودش می‌سازه: movieable_id + movieable_type + ایندکس

            $table->string('imdb_id', 15)->nullable();
            $table->decimal('imdb_rating', 3, 1)->nullable();
            $table->integer('release_year')->nullable();
            $table->string('language', 50)->nullable();
            $table->string('age_rating', 10)->nullable();
            $table->string('poster')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movie_details');
    }
};