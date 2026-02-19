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

            // Polymorphic relation
            $table->morphs('item');

            $table->timestamps();

            // یکتا کردن هر آیتم در یک لیست
            $table->unique(['list_id', 'item_id', 'item_type']);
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