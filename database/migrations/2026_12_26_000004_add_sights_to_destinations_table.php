<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            // Four to six real sights: [{"name": "...", "text": "one line", "photo": "key in config/photos.php"}]
            $table->json('sights')->nullable()->after('days_needed');
        });
    }

    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn('sights');
        });
    }
};
