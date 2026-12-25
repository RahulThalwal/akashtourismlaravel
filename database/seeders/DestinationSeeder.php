<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

/**
 * The five destination pages that already exist on the live site.
 *
 * Safe to run again: it creates rows that are missing, and fills in fields that are still
 * empty (the page text, sights and photos were added later). It never overwrites edits.
 */
class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->destinations() as $order => $data) {
            $destination = Destination::firstOrCreate(
                ['slug' => $data['slug']],
                $data + ['sort_order' => $order + 1, 'published_at' => now()],
            );

            foreach ($data as $field => $value) {
                if (blank($destination->{$field}) && filled($value)) {
                    $destination->{$field} = $value;
                }
            }
            $destination->save();
        }
    }

    private function destinations(): array
    {
        return [
            [
                'slug' => 'delhi',
                'card_image' => 'delhi',
                'hero_image' => 'delhi',
                'name' => 'Delhi',
                'summary' => 'Old Delhi lanes, Mughal tombs and New Delhi avenues. Most North India trips start here.',
                'description' => 'Most trips to North India begin in Delhi. Old Delhi is a maze of lanes and markets around the Red Fort and Jama Masjid. New Delhi, laid out in the early twentieth century, has wide avenues, government buildings and green parks, with Mughal tombs between them.',
                'best_months' => 'October to March',
                'days_needed' => '1 to 2 days',
                'sights' => [
                    ['name' => 'Red Fort', 'text' => 'The red sandstone Mughal fort at the edge of Old Delhi. Closed on Mondays.'],
                    ['name' => 'Jama Masjid', 'text' => 'One of the largest mosques in India, in the heart of Old Delhi.'],
                    ['name' => 'Chandni Chowk', 'text' => 'The old market street, best explored on foot or by cycle rickshaw.'],
                    ['name' => 'Humayun\'s Tomb', 'text' => 'A sixteenth-century Mughal garden tomb, often called a forerunner of the Taj Mahal.'],
                    ['name' => 'Qutub Minar', 'text' => 'A tall stone minaret begun around 1200, in the south of the city.'],
                    ['name' => 'India Gate', 'text' => 'The war memorial at the end of Kartavya Path, busy on summer evenings.'],
                ],
            ],
            [
                'slug' => 'agra',
                'card_image' => 'taj-gate',
                'name' => 'Agra',
                'summary' => 'The Taj Mahal, Agra Fort and the river views behind them.',
                'description' => 'Agra is the city of the Taj Mahal, on the Yamuna river about four hours by road from Delhi. Agra Fort, the tomb of Itimad-ud-Daulah and the Mehtab Bagh garden across the river are all close by, and Fatehpur Sikri is about an hour away. The Taj Mahal is closed on Fridays.',
                'best_months' => 'October to March',
                'days_needed' => '1 to 2 days',
                'hero_image' => 'hero',
                'sights' => [
                    ['name' => 'Taj Mahal', 'text' => 'Best at sunrise, when it is cool and quiet. Closed on Fridays.', 'photo' => 'taj-gate'],
                    ['name' => 'Agra Fort', 'text' => 'The red sandstone Mughal fort, with views of the Taj Mahal along the river.'],
                    ['name' => 'Mehtab Bagh', 'text' => 'A garden across the river, facing the Taj Mahal. Good at sunset.'],
                    ['name' => 'Itimad-ud-Daulah', 'text' => 'A small marble tomb with fine inlay work, often called the Baby Taj.'],
                    ['name' => 'Fatehpur Sikri', 'text' => 'The abandoned Mughal capital, about an hour west of Agra.'],
                ],
            ],
            [
                'slug' => 'rajasthan-tour',
                'card_image' => 'udaipur',
                'hero_image' => 'udaipur',
                'name' => 'Rajasthan',
                'summary' => 'Forts, palaces and desert cities: Jaipur, Jodhpur, Jaisalmer and Udaipur.',
                'description' => 'Rajasthan is India\'s largest state, a land of hill forts, palaces and the Thar desert. Most trips link Jaipur, Jodhpur, Jaisalmer and Udaipur, with long but rewarding drives between them. Summers are very hot, so most people travel between October and March.',
                'best_months' => 'October to March',
                'days_needed' => '7 to 12 days for the main cities',
                'sights' => [
                    ['name' => 'Amber Fort, Jaipur', 'text' => 'A hilltop fort and palace above Maota Lake, just outside Jaipur.'],
                    ['name' => 'Hawa Mahal, Jaipur', 'text' => 'The pink, many-windowed facade in Jaipur\'s old city.'],
                    ['name' => 'Mehrangarh Fort, Jodhpur', 'text' => 'A fort high on a rock above the blue houses of the old city.'],
                    ['name' => 'Jaisalmer Fort', 'text' => 'A golden sandstone fort where people still live inside the walls.'],
                    ['name' => 'Ranakpur', 'text' => 'A carved marble Jain temple on the road between Jodhpur and Udaipur.'],
                    ['name' => 'Lake Pichola, Udaipur', 'text' => 'A lake lined with palaces, best seen from a boat late in the day.'],
                ],
            ],
            [
                'slug' => 'himachal-pradesh',
                'card_image' => 'shimla',
                'hero_image' => 'shimla',
                'name' => 'Himachal Pradesh',
                'short_name' => 'Himachal',
                'summary' => 'Shimla, Manali and Dharamshala, with mountain roads between them.',
                'description' => 'Himachal Pradesh is a mountain state in the western Himalaya. Shimla, the old British summer capital, sits on a ridge a few hours from Chandigarh. Manali lies further north at the head of the Kullu valley, with forest walks, old villages and snow peaks close by.',
                'best_months' => 'March to June, and September to November',
                'days_needed' => '5 to 7 days',
                'sights' => [
                    ['name' => 'The Ridge and Mall Road, Shimla', 'text' => 'The car-free heart of Shimla, with Christ Church at one end.'],
                    ['name' => 'Jakhu Temple, Shimla', 'text' => 'A hilltop Hanuman temple above the town, known for its monkeys.'],
                    ['name' => 'Kullu valley', 'text' => 'The road along the Beas river between Mandi and Manali.'],
                    ['name' => 'Hadimba Temple, Manali', 'text' => 'A sixteenth-century wooden temple in the cedar forest.'],
                    ['name' => 'Old Manali', 'text' => 'Village lanes, guesthouses and cafés above the town.'],
                    ['name' => 'Solang Valley', 'text' => 'Meadows and slopes a short drive north of Manali.'],
                ],
            ],
            [
                'slug' => 'jammu-kashmir',
                'card_image' => 'dal-lake',
                // No top photo until a bright landscape Kashmir photo is chosen (CONTENT-NEEDED.md).
                'name' => 'Jammu & Kashmir',
                'short_name' => 'Kashmir',
                'summary' => 'Dal Lake in Srinagar, the meadows of Gulmarg and the valleys of Pahalgam and Sonamarg.',
                'description' => 'The Kashmir valley is known for Dal Lake and its houseboats in Srinagar, terraced Mughal gardens, and mountain meadows at Gulmarg, Pahalgam and Sonamarg. Check your government\'s travel advice for Jammu and Kashmir before you book, and again before you travel.',
                'best_months' => 'April to October, or December to February for snow',
                'days_needed' => '4 to 6 days',
                'sights' => [
                    ['name' => 'Dal Lake, Srinagar', 'text' => 'Houseboats and shikara boats on the lake at the edge of the city.'],
                    ['name' => 'Mughal gardens', 'text' => 'Nishat Bagh and Shalimar Bagh, terraced gardens above the lake.'],
                    ['name' => 'Gulmarg', 'text' => 'A high meadow with one of the highest cable cars in the world.'],
                    ['name' => 'Pahalgam', 'text' => 'A riverside town and the base for walks in the Lidder valley.'],
                    ['name' => 'Sonamarg', 'text' => 'The "meadow of gold", on the road towards Ladakh.'],
                ],
            ],
        ];
    }
}
