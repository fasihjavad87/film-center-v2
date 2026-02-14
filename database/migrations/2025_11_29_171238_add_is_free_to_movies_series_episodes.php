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
            $table->boolean('is_free')->default(false)->after('id');
        });

        Schema::table('series', function (Blueprint $table) {
            $table->boolean('is_free')->default(false)->after('id');
        });

        Schema::table('episodes', function (Blueprint $table) {
            $table->boolean('is_free')->default(false)->after('id');
        });
    }

    public function down()
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn('is_free');
        });

        Schema::table('series', function (Blueprint $table) {
            $table->dropColumn('is_free');
        });

        Schema::table('episodes', function (Blueprint $table) {
            $table->dropColumn('is_free');
        });
    }
};
