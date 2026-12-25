<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            // "home" for the homepage set. Tour and destination FAQs use the foreign keys instead.
            $table->string('group', 30)->nullable()->index();
            $table->foreignId('tour_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('question', 255);
            $table->text('answer');
            // True when the answer states a policy or fact the owner has not confirmed.
            // Such answers are never shown in production.
            $table->boolean('needs_confirmation')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
