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
        Schema::create('persons', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('e_name');
            $table->string('slug');
            $table->string('file_name')->nullable(); // نام فایل اصلی
            $table->string('file_hash_name')->nullable(); // نام فایل اصلی
            $table->string('file_path')->nullable(); // مسیر فایل public
            $table->string('file_url')->nullable(); // آدرس دسترسی از طریق مرورگر
            $table->date('date_of_birth');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persons');
    }
};