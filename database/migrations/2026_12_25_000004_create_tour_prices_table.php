<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            // standard, superior or luxury (App\Models\TourPrice::HOTEL_LEVELS). Null: any level.
            $table->string('hotel_level', 30)->nullable();
            // Number of travellers the price assumes. Null: any group size.
            $table->unsignedTinyInteger('group_size')->nullable();
            // Whole currency units, per person.
            $table->unsignedInteger('price_per_person');
            $table->char('currency', 3)->default('INR');
            $table->string('basis', 255)->nullable();
            // Where the price came from, so it can be checked, for example "Old services page".
            $table->string('source', 255)->nullable();
            $table->timestamps();

            $table->index(['tour_id', 'currency']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_prices');
    }
};
