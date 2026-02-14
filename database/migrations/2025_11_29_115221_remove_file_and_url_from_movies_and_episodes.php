<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn(['movie_file', 'movie_url']);
        });

        Schema::table('episodes', function (Blueprint $table) {
            $table->dropColumn(['episode_file', 'episode_url']);
        });
    }

    public function down()
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->string('movie_file')->nullable();
            $table->string('movie_url')->nullable();
        });

        Schema::table('episodes', function (Blueprint $table) {
            $table->string('episode_file')->nullable();
            $table->string('episode_url')->nullable();
        });
    }
};
