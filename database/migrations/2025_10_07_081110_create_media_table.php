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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // نام فایل اصلی
            $table->string('file_name'); // نام فایل اصلی
            $table->string('slug')->nullable(); // نامک یا نام یکتا
            $table->string('path'); // مسیر فایل public
            $table->string('url'); // آدرس دسترسی از طریق مرورگر
            $table->string('mime_type')->nullable(); // نوع MIME مثل image/jpeg
            $table->string('extension', 10)->nullable(); // پسوند فایل
            $table->string('title')->nullable(); // عنوان نمایشی
            $table->text('description')->nullable();
            $table->unsignedBigInteger('size')->nullable(); // سایز به بایت
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // آپلودکننده
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
