<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_prices', function (Blueprint $table) {
            // A price waiting for the owner: never shown, the tour says "Price on request".
            $table->boolean('needs_confirmation')->default(false)->after('source');
        });

        // The Himachal price was carried over from the old services page, whose card names
        // no places. Hold it back until the owner confirms it is the same route.
        $himachal = DB::table('tours')->where('slug', 'himachal-tour-package')->value('id');

        if ($himachal) {
            DB::table('tour_prices')
                ->where('tour_id', $himachal)
                ->where('source', 'Old services page: Himachal, 5 days / 4 nights')
                ->update(['needs_confirmation' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('tour_prices', function (Blueprint $table) {
            $table->dropColumn('needs_confirmation');
        });
    }
};
