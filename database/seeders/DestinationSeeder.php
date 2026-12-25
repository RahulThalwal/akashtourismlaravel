<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

/**
 * The five destination pages that already exist on the live site.
 * Safe to run again: it only creates rows that are missing and never overwrites edits.
 */
class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            [
                'slug' => 'delhi',
                'name' => 'Delhi',
                'summary' => 'Old Delhi lanes, Mughal tombs and New Delhi avenues. Most North India trips start here.',
            ],
            [
                'slug' => 'agra',
                'name' => 'Agra',
                'summary' => 'The Taj Mahal, Agra Fort and the river views behind them.',
            ],
            [
                'slug' => 'rajasthan-tour',
                'name' => 'Rajasthan',
                'summary' => 'Forts, palaces and desert cities: Jaipur, Jodhpur, Jaisalmer and Udaipur.',
            ],
            [
                'slug' => 'himachal-pradesh',
                'name' => 'Himachal Pradesh',
                'short_name' => 'Himachal',
                'summary' => 'Shimla, Manali and Dharamshala, with mountain roads between them.',
            ],
            [
                'slug' => 'jammu-kashmir',
                'name' => 'Jammu & Kashmir',
                'short_name' => 'Kashmir',
                'summary' => 'Dal Lake in Srinagar, the meadows of Gulmarg and the valleys of Pahalgam and Sonamarg.',
            ],
        ];

        foreach ($destinations as $order => $data) {
            Destination::firstOrCreate(
                ['slug' => $data['slug']],
                $data + ['sort_order' => $order + 1, 'published_at' => now()],
            );
        }
    }
}
