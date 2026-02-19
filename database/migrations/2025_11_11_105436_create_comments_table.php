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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Polymorphic relation
            $table->morphs('commentable');

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('comments')
                ->cascadeOnDelete();

            $table->text('content');
            $table->boolean('is_spoiler')->default(false);
            $table->boolean('is_approved')->default(true);
            $table->boolean('is_visible')->default(true);

            $table->timestamps();

            // ایندکس‌های تکمیلی
            $table->index(['commentable_id', 'commentable_type', 'is_approved'], 'comments_main_index');
            $table->index(['user_id', 'commentable_type'], 'comments_user_index');
            $table->index(['parent_id', 'is_visible'], 'comments_replies_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};