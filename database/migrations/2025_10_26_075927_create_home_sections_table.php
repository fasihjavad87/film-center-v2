<?php

use App\Enums\FilterTypeSection;
use App\Enums\TypeSection;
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
        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type')->default(TypeSection::Movies->value);
            $table->string('filter_type')->default(FilterTypeSection::Latest->value);
            $table->string('filter_value')->nullable();
            $table->unsignedTinyInteger('limit')->default(6);
            $table->unsignedTinyInteger('order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_sections');
    }
};
