<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('name', 150);
            // Short name for menus, for example "Golden Triangle".
            $table->string('short_name', 80)->nullable();
            $table->string('summary', 255)->nullable();
            $table->unsignedTinyInteger('days');
            $table->unsignedTinyInteger('nights');
            $table->string('start_city', 100)->nullable();
            $table->string('end_city', 100)->nullable();
            $table->string('pace', 100)->nullable();
            $table->string('best_months', 100)->nullable();
            // Read after "Best for", for example "a first trip to India".
            $table->string('best_for', 255)->nullable();
            // Filter values for the tours list.
            $table->string('region', 50)->nullable()->index();
            $table->json('interests')->nullable();
            // Route stops with the drive time from the previous stop:
            // [{"name": "Delhi"}, {"name": "Agra", "drive": "about 4 h"}]
            $table->json('route')->nullable();
            $table->json('highlights')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('gallery')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('card_image')->nullable();
            // The basis of the from-price, for example "per person, two people sharing, 3-star hotels".
            $table->string('price_basis', 255)->nullable();
            // True while the day-by-day plan is a draft waiting for owner approval.
            $table->boolean('itinerary_is_draft')->default(true);
            $table->string('seo_title', 120)->nullable();
            $table->string('seo_description', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
