<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            // The slug is also the public URL path, for example "rajasthan-tour".
            $table->string('slug', 100)->unique();
            $table->string('name', 100);
            // Short name for menus and cards, for example "Rajasthan".
            $table->string('short_name', 60)->nullable();
            $table->string('summary', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('best_months', 100)->nullable();
            $table->string('days_needed', 100)->nullable();
            $table->string('hero_image')->nullable();
            $table->string('card_image')->nullable();
            $table->string('seo_title', 120)->nullable();
            $table->string('seo_description', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
