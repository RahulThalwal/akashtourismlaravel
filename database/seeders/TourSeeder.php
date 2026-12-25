<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Seeder;

/**
 * The seven tours from REDESIGN.md. Every tour starts as a draft (published_at null)
 * with a draft itinerary, until the owner approves it. See CONTENT-NEEDED.md.
 *
 * Safe to run again: it only creates tours, days and prices that are missing, and only
 * fills photo and card-line fields that are still empty. It never overwrites edits.
 */
class TourSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = Destination::pluck('id', 'slug');

        foreach ($this->tours() as $order => $data) {
            $days = $data['days_plan'];
            $prices = $data['prices'] ?? [];
            $destinationSlugs = $data['destinations'];
            unset($data['days_plan'], $data['prices'], $data['destinations']);

            $tour = Tour::firstOrCreate(
                ['slug' => $data['slug']],
                $data + ['sort_order' => $order + 1, 'itinerary_is_draft' => true, 'published_at' => null],
            );

            // Photos and card lines were added after the first release of this seeder: fill them in where empty.
            foreach (['card_image', 'gallery', 'card_line'] as $field) {
                if (blank($tour->{$field}) && filled($data[$field] ?? null)) {
                    $tour->{$field} = $data[$field];
                }
            }
            $tour->save();

            foreach ($days as $number => $day) {
                $tourDay = $tour->itinerary()->firstOrCreate(['day_number' => $number + 1], $day);

                if (blank($tourDay->image) && filled($day['image'] ?? null)) {
                    $tourDay->update(['image' => $day['image']]);
                }
            }

            if ($tour->prices()->doesntExist()) {
                foreach ($prices as $price) {
                    $tour->prices()->create($price);
                }
            }

            $tour->destinations()->syncWithoutDetaching(
                collect($destinationSlugs)
                    ->filter(fn ($slug) => isset($destinations[$slug]))
                    ->mapWithKeys(fn ($slug, $i) => [$destinations[$slug] => ['sort_order' => $i + 1]])
                    ->all()
            );
        }
    }

    private function tours(): array
    {
        $tajFriday = 'The Taj Mahal is closed on Fridays, so the plan is arranged around it.';

        return [
            [
                'slug' => 'golden-triangle-tour',
                'card_line' => 'The Taj Mahal at sunrise, Agra Fort, and the forts and bazaars of Jaipur.',
                'name' => 'Golden Triangle tour',
                'short_name' => 'Golden Triangle',
                'summary' => 'Delhi, Agra and Jaipur in six days, with your own car and driver.',
                'days' => 6,
                'nights' => 5,
                'start_city' => 'Delhi',
                'end_city' => 'Delhi',
                'pace' => 'Moderate',
                'best_for' => 'a first trip to India',
                'region' => 'golden-triangle',
                'interests' => ['heritage', 'food'],
                'is_featured' => true,
                // Keys from config/photos.php. Each photo appears once on the tour page.
                'card_image' => 'jaipur',
                'gallery' => ['jaipur', 'taj-day', 'taj-gate'],
                'route' => [
                    ['name' => 'Delhi'],
                    ['name' => 'Agra', 'drive' => 'about 4 h'],
                    ['name' => 'Jaipur', 'drive' => 'about 5 h'],
                    ['name' => 'Delhi', 'drive' => 'about 5 to 6 h'],
                ],
                'highlights' => [
                    'Old Delhi by cycle rickshaw, and Humayun\'s Tomb',
                    'Sunset view of the Taj Mahal from Mehtab Bagh, across the river',
                    'The Taj Mahal at sunrise',
                    'Fatehpur Sikri on the road to Jaipur',
                    'Amber Fort, City Palace and Hawa Mahal in Jaipur',
                ],
                'inclusions' => [
                    'Private air-conditioned car and driver for the whole trip',
                    'Airport pickup and drop in Delhi',
                    '5 nights in hotels at the level you choose',
                ],
                'exclusions' => [
                    'International flights and your India visa',
                    'Monument entry fees',
                    'Lunches and dinners',
                ],
                'days_plan' => [
                    ['title' => 'Arrive in Delhi', 'description' => 'Your driver meets you at the airport and takes you to your hotel. The rest of the day is yours to rest.', 'overnight' => 'Delhi'],
                    ['title' => 'Old and New Delhi', 'description' => 'Jama Masjid and the lanes of Chandni Chowk in the morning, then Humayun\'s Tomb, India Gate and Qutub Minar.', 'overnight' => 'Delhi'],
                    ['title' => 'Drive to Agra', 'description' => 'Drive to Agra on the expressway. Agra Fort in the afternoon, then the Taj Mahal from Mehtab Bagh at sunset.', 'drive_time' => 'about 4 h', 'overnight' => 'Agra'],
                    ['title' => 'Taj Mahal at sunrise, drive to Jaipur', 'description' => 'The Taj Mahal at sunrise, back to the hotel for breakfast, then the drive to Jaipur with a stop at Fatehpur Sikri. '.$tajFriday, 'drive_time' => 'about 5 h', 'overnight' => 'Jaipur', 'image' => 'hero'],
                    ['title' => 'Jaipur', 'description' => 'Amber Fort in the morning, then City Palace, Jantar Mantar, Hawa Mahal and the old city bazaars.', 'overnight' => 'Jaipur'],
                    ['title' => 'Drive to Delhi and fly home', 'description' => 'Drive back to Delhi for your flight. Your driver takes you straight to the airport.', 'drive_time' => 'about 5 to 6 h'],
                ],
                'destinations' => ['delhi', 'agra', 'rajasthan-tour'],
            ],
            [
                'slug' => 'taj-mahal-day-trip-from-delhi',
                'card_line' => 'Early pickup at your Delhi hotel, back the same evening.',
                'card_image' => 'taj-day',
                'name' => 'Taj Mahal day trip from Delhi',
                'short_name' => 'Taj Mahal day trip',
                'summary' => 'The Taj Mahal and Agra Fort in one long day, there and back by private car.',
                'days' => 1,
                'nights' => 0,
                'start_city' => 'Delhi',
                'end_city' => 'Delhi',
                'pace' => 'Full day, early start',
                'best_for' => 'a short stay in Delhi',
                'region' => 'golden-triangle',
                'interests' => ['heritage'],
                'is_featured' => true,
                'route' => [
                    ['name' => 'Delhi'],
                    ['name' => 'Agra', 'drive' => 'about 4 h'],
                    ['name' => 'Delhi', 'drive' => 'about 4 h'],
                ],
                'highlights' => [
                    'The Taj Mahal, with time to walk the gardens',
                    'Agra Fort',
                    'Lunch in Agra',
                ],
                'inclusions' => [
                    'Private air-conditioned car and driver',
                    'Pickup and drop at your Delhi hotel',
                ],
                'exclusions' => [
                    'Monument entry fees',
                    'Lunch',
                ],
                'days_plan' => [
                    ['title' => 'Delhi to Agra and back', 'description' => 'An early pickup at your Delhi hotel, then the expressway to Agra. The Taj Mahal, lunch, then Agra Fort before the drive back to Delhi in the evening. '.$tajFriday, 'drive_time' => 'about 4 h each way'],
                ],
                'destinations' => ['agra', 'delhi'],
            ],
            [
                'slug' => 'rajasthan-private-tour',
                'card_line' => 'A night at a desert camp near Jaisalmer and two days by Lake Pichola in Udaipur.',
                'card_image' => 'jaisalmer',
                'name' => 'Rajasthan private tour',
                'short_name' => 'Rajasthan',
                'summary' => 'Jaipur, Jodhpur, Jaisalmer and Udaipur in ten days, at a pace that leaves time to look around.',
                'days' => 10,
                'nights' => 9,
                'start_city' => 'Delhi',
                'end_city' => 'Udaipur',
                'pace' => 'Relaxed',
                'best_for' => 'slow travellers who want forts, palaces and the desert',
                'region' => 'rajasthan',
                'interests' => ['heritage', 'desert'],
                'is_featured' => true,
                'route' => [
                    ['name' => 'Delhi'],
                    ['name' => 'Jaipur', 'drive' => 'about 5 h'],
                    ['name' => 'Jodhpur', 'drive' => 'about 6 h'],
                    ['name' => 'Jaisalmer', 'drive' => 'about 5 h'],
                    ['name' => 'Udaipur', 'drive' => 'about 9 h'],
                ],
                'highlights' => [
                    'Amber Fort and the old city of Jaipur',
                    'Mehrangarh Fort above the blue houses of Jodhpur',
                    'Jaisalmer Fort and a night at a desert camp',
                    'Lake Pichola and the City Palace in Udaipur',
                ],
                'inclusions' => [
                    'Private air-conditioned car and driver for the whole trip',
                    '9 nights in hotels at the level you choose, one of them at a desert camp',
                ],
                'exclusions' => [
                    'Flights',
                    'Monument entry fees',
                    'Lunches and dinners',
                ],
                'days_plan' => [
                    ['title' => 'Delhi to Jaipur', 'description' => 'Pickup in Delhi and the drive to Jaipur. Evening free in the old city.', 'drive_time' => 'about 5 h', 'overnight' => 'Jaipur'],
                    ['title' => 'Jaipur', 'description' => 'Amber Fort, City Palace, Hawa Mahal and the bazaars.', 'overnight' => 'Jaipur'],
                    ['title' => 'Drive to Jodhpur', 'description' => 'A long road day across Rajasthan, with stops on the way.', 'drive_time' => 'about 6 h', 'overnight' => 'Jodhpur'],
                    ['title' => 'Jodhpur', 'description' => 'Mehrangarh Fort, Jaswant Thada and the clock tower market.', 'overnight' => 'Jodhpur'],
                    ['title' => 'Drive to Jaisalmer', 'description' => 'Into the Thar desert. Sunset at Bada Bagh.', 'drive_time' => 'about 5 h', 'overnight' => 'Jaisalmer'],
                    ['title' => 'Jaisalmer and the desert camp', 'description' => 'Jaisalmer Fort and the havelis in the morning, then out to the dunes for the night.', 'overnight' => 'Desert camp near Jaisalmer'],
                    ['title' => 'Long drive to Udaipur', 'description' => 'A full day on the road with stops for meals and rest. No sightseeing today.', 'drive_time' => 'about 9 h', 'overnight' => 'Udaipur'],
                    ['title' => 'Udaipur', 'description' => 'City Palace, Jagdish Temple and a boat on Lake Pichola.', 'overnight' => 'Udaipur'],
                    ['title' => 'Udaipur, an easy day', 'description' => 'A free day to rest after the long drive, or to see Saheliyon ki Bari and the old city at your own pace.', 'overnight' => 'Udaipur'],
                    ['title' => 'Leave from Udaipur', 'description' => 'Drop at Udaipur airport or station.'],
                ],
                'destinations' => ['rajasthan-tour'],
            ],
            [
                'slug' => 'golden-triangle-ranthambore',
                'card_line' => 'Two jeep safaris in Ranthambore National Park between Agra and Jaipur.',
                'name' => 'Golden Triangle with Ranthambore',
                'short_name' => 'Golden Triangle with Ranthambore',
                'summary' => 'Delhi, Agra and Jaipur, with two safaris in Ranthambore National Park between them.',
                'days' => 8,
                'nights' => 7,
                'start_city' => 'Delhi',
                'end_city' => 'Delhi',
                'pace' => 'Moderate',
                'best_for' => 'history with a chance to see tigers',
                'region' => 'golden-triangle',
                'interests' => ['heritage', 'wildlife'],
                'route' => [
                    ['name' => 'Delhi'],
                    ['name' => 'Agra', 'drive' => 'about 4 h'],
                    ['name' => 'Ranthambore', 'drive' => 'about 6 h'],
                    ['name' => 'Jaipur', 'drive' => 'about 4 h'],
                    ['name' => 'Delhi', 'drive' => 'about 5 to 6 h'],
                ],
                'highlights' => [
                    'Old Delhi and Humayun\'s Tomb',
                    'The Taj Mahal at sunrise',
                    'Two jeep safaris in Ranthambore National Park',
                    'Amber Fort and the old city of Jaipur',
                ],
                'inclusions' => [
                    'Private air-conditioned car and driver for the whole trip',
                    'Airport pickup and drop in Delhi',
                    '7 nights in hotels at the level you choose',
                ],
                'exclusions' => [
                    'International flights and your India visa',
                    'Monument entry fees and safari permits',
                    'Lunches and dinners',
                ],
                'days_plan' => [
                    ['title' => 'Arrive in Delhi', 'description' => 'Airport pickup and transfer to your hotel.', 'overnight' => 'Delhi'],
                    ['title' => 'Old and New Delhi', 'description' => 'Chandni Chowk, Jama Masjid, Humayun\'s Tomb and Qutub Minar.', 'overnight' => 'Delhi'],
                    ['title' => 'Drive to Agra', 'description' => 'Agra Fort in the afternoon and the Taj Mahal from Mehtab Bagh at sunset.', 'drive_time' => 'about 4 h', 'overnight' => 'Agra'],
                    ['title' => 'Taj Mahal at sunrise, drive to Ranthambore', 'description' => 'The Taj Mahal at sunrise, then the drive to Ranthambore. '.$tajFriday, 'drive_time' => 'about 6 h', 'overnight' => 'Ranthambore'],
                    ['title' => 'Ranthambore safaris', 'description' => 'A morning and an afternoon jeep safari in the national park. Sightings are never certain.', 'overnight' => 'Ranthambore'],
                    ['title' => 'Drive to Jaipur', 'description' => 'Drive to Jaipur and spend the afternoon in the old city bazaars.', 'drive_time' => 'about 4 h', 'overnight' => 'Jaipur'],
                    ['title' => 'Jaipur', 'description' => 'Amber Fort, City Palace and Hawa Mahal.', 'overnight' => 'Jaipur'],
                    ['title' => 'Drive to Delhi and fly home', 'description' => 'Drive back to Delhi and straight to the airport.', 'drive_time' => 'about 5 to 6 h'],
                ],
                'destinations' => ['delhi', 'agra', 'rajasthan-tour'],
            ],
            [
                'slug' => 'golden-triangle-varanasi',
                'card_line' => 'A short flight from Jaipur for the evening aarti and a sunrise boat on the Ganges.',
                'name' => 'Golden Triangle with Varanasi',
                'short_name' => 'Golden Triangle with Varanasi',
                'summary' => 'Delhi, Agra and Jaipur by road, then a short flight to Varanasi on the Ganges.',
                'days' => 8,
                'nights' => 7,
                'start_city' => 'Delhi',
                'end_city' => 'Delhi',
                'pace' => 'Moderate',
                'best_for' => 'history and the ghats of Varanasi',
                'region' => 'golden-triangle',
                'interests' => ['heritage', 'spiritual'],
                'route' => [
                    ['name' => 'Delhi'],
                    ['name' => 'Agra', 'drive' => 'about 4 h'],
                    ['name' => 'Jaipur', 'drive' => 'about 5 h'],
                    ['name' => 'Varanasi', 'drive' => 'flight'],
                    ['name' => 'Delhi', 'drive' => 'flight'],
                ],
                'highlights' => [
                    'Old Delhi and Humayun\'s Tomb',
                    'The Taj Mahal at sunrise',
                    'Amber Fort in Jaipur',
                    'Evening aarti on the ghats and a sunrise boat on the Ganges',
                    'Sarnath, where the Buddha gave his first sermon',
                ],
                'inclusions' => [
                    'Private air-conditioned car and driver in Delhi, Agra and Jaipur',
                    'Car and local guide in Varanasi',
                    '7 nights in hotels at the level you choose',
                ],
                'exclusions' => [
                    'Domestic flights from Jaipur to Varanasi and Varanasi to Delhi',
                    'International flights and your India visa',
                    'Monument entry fees',
                ],
                'days_plan' => [
                    ['title' => 'Arrive in Delhi', 'description' => 'Airport pickup and transfer to your hotel.', 'overnight' => 'Delhi'],
                    ['title' => 'Old and New Delhi', 'description' => 'Chandni Chowk, Jama Masjid, Humayun\'s Tomb and Qutub Minar.', 'overnight' => 'Delhi'],
                    ['title' => 'Drive to Agra', 'description' => 'Agra Fort in the afternoon and the Taj Mahal from Mehtab Bagh at sunset.', 'drive_time' => 'about 4 h', 'overnight' => 'Agra'],
                    ['title' => 'Taj Mahal at sunrise, drive to Jaipur', 'description' => 'The Taj Mahal at sunrise, then the drive to Jaipur via Fatehpur Sikri. '.$tajFriday, 'drive_time' => 'about 5 h', 'overnight' => 'Jaipur', 'image' => 'hero'],
                    ['title' => 'Jaipur', 'description' => 'Amber Fort, City Palace and Hawa Mahal.', 'overnight' => 'Jaipur'],
                    ['title' => 'Fly to Varanasi', 'description' => 'Drop at Jaipur airport for the flight to Varanasi. Evening aarti on the ghats.', 'overnight' => 'Varanasi'],
                    ['title' => 'Varanasi and Sarnath', 'description' => 'A boat on the Ganges at sunrise, the old city lanes, then Sarnath in the afternoon.', 'overnight' => 'Varanasi'],
                    ['title' => 'Fly to Delhi', 'description' => 'Flight back to Delhi for your connection home.'],
                ],
                'destinations' => ['delhi', 'agra', 'rajasthan-tour'],
            ],
            [
                'slug' => 'himachal-tour-package',
                'card_line' => 'Shimla and Manali, with the road through the Kullu valley between them.',
                'card_image' => 'manali',
                'name' => 'Himachal tour package',
                'short_name' => 'Himachal',
                'summary' => 'Shimla and Manali in five days, by private car on the mountain roads.',
                'days' => 5,
                'nights' => 4,
                'start_city' => 'Chandigarh',
                'end_city' => 'Chandigarh',
                'pace' => 'Moderate, with long mountain drives',
                'best_for' => 'families and couples who want cooler mountain air',
                'region' => 'himalaya',
                'interests' => ['mountains'],
                'route' => [
                    ['name' => 'Chandigarh'],
                    ['name' => 'Shimla', 'drive' => 'about 3 to 4 h'],
                    ['name' => 'Manali', 'drive' => 'about 7 to 8 h'],
                    ['name' => 'Chandigarh', 'drive' => 'about 8 h'],
                ],
                'highlights' => [
                    'Mall Road and the Ridge in Shimla',
                    'The road along the Beas river through the Kullu valley',
                    'Hadimba Temple and Old Manali',
                    'Solang Valley',
                ],
                'inclusions' => [
                    'Private car and driver for the whole trip',
                    '4 nights in hotels at the level you choose',
                ],
                'exclusions' => [
                    'Travel to Chandigarh',
                    'Activity fees in Solang Valley',
                    'Lunches and dinners',
                ],
                'days_plan' => [
                    ['title' => 'Chandigarh to Shimla', 'description' => 'Pickup in Chandigarh and the climb into the hills. Evening on Mall Road.', 'drive_time' => 'about 3 to 4 h', 'overnight' => 'Shimla'],
                    ['title' => 'Shimla and Kufri', 'description' => 'The Ridge, Christ Church and Jakhu Temple, with a trip out to Kufri.', 'overnight' => 'Shimla'],
                    ['title' => 'Drive to Manali', 'description' => 'A long mountain road through the Kullu valley, with stops on the way.', 'drive_time' => 'about 7 to 8 h', 'overnight' => 'Manali'],
                    ['title' => 'Manali and Solang Valley', 'description' => 'Hadimba Temple and Old Manali, then Solang Valley.', 'overnight' => 'Manali'],
                    ['title' => 'Drive to Chandigarh', 'description' => 'The drive back down to Chandigarh for your onward travel.', 'drive_time' => 'about 8 h'],
                ],
                // Same length as the old "Himachal, slowly" package, but that card names no places.
                // Hidden ("Price on request") until the owner confirms it is this route.
                'prices' => [
                    ['price_per_person' => 31500, 'currency' => 'INR', 'source' => 'Old services page: Himachal, 5 days / 4 nights', 'needs_confirmation' => true],
                ],
                'destinations' => ['himachal-pradesh'],
            ],
            [
                'slug' => 'kashmir-tour-package',
                'card_line' => 'A night on a houseboat on Dal Lake and a day trip to Gulmarg.',
                'name' => 'Kashmir tour package',
                'short_name' => 'Kashmir',
                'summary' => 'Dal Lake, a night on a houseboat and a day in Gulmarg, in four days from Srinagar.',
                'days' => 4,
                'nights' => 3,
                'start_city' => 'Srinagar',
                'end_city' => 'Srinagar',
                'pace' => 'Relaxed',
                'best_for' => 'lakes and mountain meadows',
                'region' => 'himalaya',
                'interests' => ['mountains'],
                'route' => [
                    ['name' => 'Srinagar'],
                    ['name' => 'Gulmarg', 'drive' => 'about 1.5 h'],
                    ['name' => 'Srinagar', 'drive' => 'about 1.5 h'],
                ],
                'highlights' => [
                    'A shikara ride on Dal Lake',
                    'A night on a houseboat',
                    'The Gulmarg gondola',
                    'The Mughal gardens of Srinagar',
                ],
                'inclusions' => [
                    'Private car and driver for the whole trip',
                    'Airport pickup and drop in Srinagar',
                    '3 nights, one of them on a houseboat',
                ],
                'exclusions' => [
                    'Flights to and from Srinagar',
                    'Gondola tickets',
                    'Lunches and dinners',
                ],
                'days_plan' => [
                    ['title' => 'Arrive in Srinagar', 'description' => 'Airport pickup, then a shikara ride on Dal Lake and a night on a houseboat.', 'overnight' => 'Houseboat on Dal Lake'],
                    ['title' => 'Day trip to Gulmarg', 'description' => 'The meadows of Gulmarg and the gondola ride, then back to Srinagar.', 'drive_time' => 'about 1.5 h each way', 'overnight' => 'Srinagar'],
                    ['title' => 'Srinagar', 'description' => 'The Mughal gardens of Nishat and Shalimar Bagh, and the old city.', 'overnight' => 'Srinagar'],
                    ['title' => 'Leave from Srinagar', 'description' => 'Drop at Srinagar airport.'],
                ],
                // The old "Kashmir, softly" package: 4 days / 3 nights with Dal Lake, a houseboat and Gulmarg.
                'prices' => [
                    ['price_per_person' => 28900, 'currency' => 'INR', 'source' => 'Old services page: Kashmir, 4 days / 3 nights'],
                ],
                'destinations' => ['jammu-kashmir'],
            ],
        ];
    }
}
