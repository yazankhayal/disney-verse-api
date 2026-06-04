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
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('disney_id')->unique();
            $table->string('name');
            $table->string('image_url')->nullable();
            $table->json('films')->nullable();
            $table->json('short_films')->nullable();
            $table->json('tv_shows')->nullable();
            $table->json('video_games')->nullable();
            $table->json('park_attractions')->nullable();
            $table->json('allies')->nullable();
            $table->json('enemies')->nullable();
            $table->timestamps();
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
