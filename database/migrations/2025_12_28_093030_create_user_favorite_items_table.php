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
        Schema::create('user_favorite_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('list_id')
                ->constrained('user_favorite_lists')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('item_id'); // movie_id یا series_id
            $table->string('item_type');
            $table->timestamps();
            $table->unique(['list_id','item_id','item_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_favorite_items');
    }
};
