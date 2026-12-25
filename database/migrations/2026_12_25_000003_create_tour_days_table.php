<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_number');
            $table->string('title', 150);
            $table->text('description')->nullable();
            // Free text so it can say "about 4 h" or "5 to 6 h".
            $table->string('drive_time', 50)->nullable();
            $table->string('meals', 100)->nullable();
            $table->string('overnight', 100)->nullable();
            $table->string('image')->nullable();
            $table->timestamps();

            $table->unique(['tour_id', 'day_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_days');
    }
};
