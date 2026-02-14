<?php

use App\Enums\FormatMediaExtras;
use App\Enums\TypeMediaExtras;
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
        Schema::create('media_extras', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('movie_id');
            $table->string('movie_type'); // movie OR series
            // نوع
//            $table->enum('type', ['subtitle', 'dub']);
            $table->string('type')->default(TypeMediaExtras::Subtitle->value);

            // زبان (fa, en, ar, tr)
            $table->string('language', 50)->nullable();

            // نام قابل‌نمایش
            $table->string('title', 200)->nullable();

            // مسیر فایل
            $table->string('file_url', 500)->nullable();
            $table->string('file_path')->nullable();

            // فرمت (srt, vtt, mp3, m4a ...)
//            $table->string('format', 10)->nullable();
            $table->string('format')->default(FormatMediaExtras::Vtt->value);

            // فعال بودن
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_extras');
    }
};