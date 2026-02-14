<?php

use App\Enums\personRoles;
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
        Schema::create('personables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('persons')->onDelete('cascade');

            $table->unsignedBigInteger('movie_id');
            $table->string('movie_type'); // movie OR series
            $table->string('role')->default(personRoles::Actor->value);
            // فقط برای بازیگران استفاده می‌شود
            $table->boolean('index')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personables');
    }
};