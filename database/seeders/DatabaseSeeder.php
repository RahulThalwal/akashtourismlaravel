<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the site content. Every seeder only adds missing rows, so this is safe
     * to run on a live database: php artisan db:seed --force
     */
    public function run(): void
    {
        $this->call([
            DestinationSeeder::class,
            TourSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
