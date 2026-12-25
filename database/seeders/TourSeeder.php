<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Seeder;

/**
 * The seven tours from REDESIGN.md. Every tour starts as a draft (published_at null)
 * with a draft itinerary, until the owner approves it. See CONTENT-NEEDED.md.
 *
 * Safe to run again:
 * - While a tour's itinerary is still a draft (itinerary_is_draft = true), its text, route
 *   and day-by-day plan are refreshed from this file, so draft changes reach every copy.
 * - Once the owner approves a plan (itinerary_is_draft = false), the tour is never changed.
 * - Tour photos are only filled in where empty. Prices are only added to a tour that has none.
 *   Nothing is ever deleted, and published_at is never changed.
 */
class TourSeeder extends Seeder
{
    /** Fields that are only set when empty, so a chosen photo is never replaced. */
    private const FILL_ONLY = ['card_image', 'gallery'];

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

            if ($tour->itinerary_is_draft) {
                $tour->fill(collect($data)->except(self::FILL_ONLY)->all());
            }
            foreach (self::FILL_ONLY as $field) {
                if (blank($tour->{$field}) && filled($data[$field] ?? null)) {
                    $tour->{$field} = $data[$field];
                }
            }
            $tour->save();

            foreach ($days as $number => $day) {
                $image = $day['image'] ?? null;
                unset($day['image']);

                $tourDay = $tour->itinerary()->firstOrNew(['day_number' => $number + 1]);
                if (! $tourDay->exists || $tour->itinerary_is_draft) {
                    // A draft day is replaced whole, its photo too: days move when a plan changes.
                    $tourDay->fill($day + ['drive_time' => null, 'meals' => null, 'overnight' => null, 'image' => $image]);
                } elseif (blank($tourDay->image) && $image) {
                    $tourDay->image = $image;
                }
                $tourDay->save();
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
                'notes' => [
                    'If day 3 or day 4 is a Friday, when the Taj Mahal is closed, we visit it on the other day.',
                    'Day 6 suits flights after about 6 pm. For an earlier flight, add a night in Delhi.',
                ],
                'days_plan' => [
                    ['title' => 'Arrive in Delhi', 'description' => 'Your driver meets you at the airport and takes you to your hotel. The rest of the day is yours to rest.', 'overnight' => 'Delhi'],
                    ['title' => 'Old and New Delhi', 'description' => 'Jama Masjid and the lanes of Chandni Chowk in the morning, then Humayun\'s Tomb, India Gate and Qutub Minar.', 'overnight' => 'Delhi', 'image' => 'delhi'],
                    ['title' => 'Drive to Agra', 'description' => 'Drive to Agra on the expressway. Agra Fort in the afternoon, then the Taj Mahal from Mehtab Bagh at sunset. If day 4 is a Friday, we visit the Taj Mahal itself this afternoon.', 'drive_time' => 'about 4 h', 'overnight' => 'Agra'],
                    ['title' => 'Taj Mahal at sunrise, drive to Jaipur', 'description' => 'The Taj Mahal at sunrise, back to the hotel for breakfast, then the drive to Jaipur with a stop at Fatehpur Sikri. '.$tajFriday, 'drive_time' => 'about 5 h', 'overnight' => 'Jaipur', 'image' => 'hero'],
                    ['title' => 'Jaipur', 'description' => 'Amber Fort in the morning, then City Palace, Jantar Mantar, Hawa Mahal and the old city bazaars.', 'overnight' => 'Jaipur', 'image' => 'amer-fort'],
                    ['title' => 'Drive to Delhi and fly home', 'description' => 'Drive back to Delhi and straight to the airport. This suits flights after about 6 pm; for an earlier flight, add a night in Delhi.', 'drive_time' => 'about 5 to 6 h'],
                ],
                'destinations' => ['delhi', 'agra', 'rajasthan-tour'],
            ],
            [
                'slug' => 'taj-mahal-day-trip-from-delhi',
                'gallery' => ['taj-day', 'hero', 'taj-gate'],
                'card_line' => 'A long day: about 8 hours in the car, back in Delhi the same evening.',
                'card_image' => 'taj-day',
                'name' => 'Taj Mahal day trip from Delhi',
                'short_name' => 'Taj Mahal day trip',
                'summary' => 'The Taj Mahal and Agra Fort in one long day, there and back by private car.',
                'days' => 1,
                'nights' => 0,
                'start_city' => 'Delhi',
                'end_city' => 'Delhi',
                'pace' => 'A long day, with about 8 hours in the car',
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
                'notes' => [
                    'This is a long day, with about 8 hours in the car: about 4 hours each way.',
                    'Not available on Fridays, when the Taj Mahal is closed.',
                ],
                'days_plan' => [
                    ['title' => 'Delhi to Agra and back', 'description' => 'An early pickup at your Delhi hotel, then the expressway to Agra. The Taj Mahal, lunch, then Agra Fort before the drive back to Delhi in the evening. A long day, with about 8 hours in the car. Not on Fridays, when the Taj Mahal is closed.', 'drive_time' => 'about 4 h each way'],
                ],
                'destinations' => ['agra', 'delhi'],
            ],
            [
                'slug' => 'rajasthan-private-tour',
                'gallery' => ['jaisalmer', 'udaipur', 'amer-fort'],
                'card_line' => 'A night at a desert camp near Jaisalmer, the Ranakpur temple and two nights in Udaipur.',
                'card_image' => 'jaisalmer',
                'name' => 'Rajasthan private tour',
                'short_name' => 'Rajasthan',
                'summary' => 'Jaipur, Jodhpur, Jaisalmer and Udaipur in ten days, with the Ranakpur temple on the way.',
                'days' => 10,
                'nights' => 9,
                'start_city' => 'Jaipur',
                'end_city' => 'Udaipur',
                'pace' => 'Relaxed, with some long drives',
                'best_for' => 'slow travellers who want forts, palaces and the desert',
                'region' => 'rajasthan',
                'interests' => ['heritage', 'desert'],
                'is_featured' => true,
                'route' => [
                    ['name' => 'Jaipur'],
                    ['name' => 'Jodhpur', 'drive' => 'about 6 h'],
                    ['name' => 'Jaisalmer', 'drive' => 'about 5 h'],
                    ['name' => 'Jodhpur', 'drive' => 'about 5 h'],
                    ['name' => 'Ranakpur', 'drive' => 'about 3 h'],
                    ['name' => 'Udaipur', 'drive' => 'about 2.5 h'],
                ],
                'highlights' => [
                    'Amber Fort and the old city of Jaipur',
                    'Mehrangarh Fort above the blue houses of Jodhpur',
                    'Jaisalmer Fort and a night at a desert camp',
                    'The carved marble Jain temple at Ranakpur',
                    'Lake Pichola and the City Palace in Udaipur',
                ],
                'inclusions' => [
                    'Private air-conditioned car and driver for the whole trip',
                    'Pickup in Jaipur and drop in Udaipur',
                    '9 nights in hotels at the level you choose, one of them at a desert camp',
                ],
                'exclusions' => [
                    'Travel to Jaipur and from Udaipur',
                    'Monument entry fees',
                    'Lunches and dinners',
                ],
                'notes' => [
                    'The tour starts in Jaipur and ends in Udaipur, so you need a flight or train to Jaipur and from Udaipur.',
                ],
                'days_plan' => [
                    ['title' => 'Arrive in Jaipur', 'description' => 'Pickup at Jaipur airport or station and transfer to your hotel. Evening free in the old city.', 'overnight' => 'Jaipur'],
                    ['title' => 'Jaipur', 'description' => 'Amber Fort, City Palace, Hawa Mahal and the bazaars.', 'overnight' => 'Jaipur'],
                    ['title' => 'Drive to Jodhpur', 'description' => 'A long road day across Rajasthan, with stops on the way.', 'drive_time' => 'about 6 h', 'overnight' => 'Jodhpur'],
                    ['title' => 'Jodhpur', 'description' => 'Mehrangarh Fort, Jaswant Thada and the clock tower market.', 'overnight' => 'Jodhpur'],
                    ['title' => 'Drive to Jaisalmer', 'description' => 'Into the Thar desert. Sunset at Bada Bagh.', 'drive_time' => 'about 5 h', 'overnight' => 'Jaisalmer'],
                    ['title' => 'Jaisalmer and the desert camp', 'description' => 'Jaisalmer Fort and the havelis in the morning, then out to the dunes for the night.', 'overnight' => 'Desert camp near Jaisalmer'],
                    ['title' => 'Back to Jodhpur', 'description' => 'Drive back to Jodhpur, which breaks the long road to Udaipur in two. Evening free.', 'drive_time' => 'about 5 h', 'overnight' => 'Jodhpur'],
                    ['title' => 'To Udaipur via Ranakpur', 'description' => 'Drive south through the Aravalli hills to the Jain temple at Ranakpur, then on to Udaipur.', 'drive_time' => 'about 3 h, then 2.5 h', 'overnight' => 'Udaipur'],
                    ['title' => 'Udaipur', 'description' => 'City Palace, Jagdish Temple and a boat on Lake Pichola.', 'overnight' => 'Udaipur'],
                    ['title' => 'Leave from Udaipur', 'description' => 'Drop at Udaipur airport or station.'],
                ],
                'destinations' => ['rajasthan-tour'],
            ],
            [
                'slug' => 'golden-triangle-ranthambore',
                // No card photo until a clear Ranthambore tiger photo is chosen (CONTENT-NEEDED.md).
                'gallery' => ['taj-day', 'amer-fort', 'delhi'],
                'card_line' => 'Two jeep safaris in Ranthambore National Park between Agra and Jaipur.',
                'name' => 'Golden Triangle with Ranthambore',
                'short_name' => 'Golden Triangle with Ranthambore',
                'summary' => 'Delhi, Agra and Jaipur, with two safaris in Ranthambore National Park between them.',
                'days' => 8,
                'nights' => 7,
                'start_city' => 'Delhi',
                'end_city' => 'Delhi',
                'pace' => 'Moderate',
                'best_months' => 'October to June',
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
                    'The Taj Mahal',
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
                'notes' => [
                    'Ranthambore\'s season is October to June. The park\'s main zones close in the monsoon.',
                    'Safari permits are limited and sell out, so they are booked as early as possible.',
                    'If day 3 is a Friday, when the Taj Mahal is closed, we visit it early on day 4 instead.',
                ],
                'days_plan' => [
                    ['title' => 'Arrive in Delhi', 'description' => 'Airport pickup and transfer to your hotel.', 'overnight' => 'Delhi'],
                    ['title' => 'Old and New Delhi', 'description' => 'Chandni Chowk, Jama Masjid, Humayun\'s Tomb and Qutub Minar.', 'overnight' => 'Delhi'],
                    ['title' => 'Drive to Agra, the Taj Mahal', 'description' => 'Drive to Agra. Agra Fort, then the Taj Mahal in the afternoon.', 'drive_time' => 'about 4 h', 'overnight' => 'Agra'],
                    ['title' => 'Drive to Ranthambore', 'description' => 'Leave after breakfast for Ranthambore. If day 3 was a Friday, we visit the Taj Mahal early this morning before we go. '.$tajFriday, 'drive_time' => 'about 6 h', 'overnight' => 'Ranthambore'],
                    ['title' => 'Ranthambore safaris', 'description' => 'A morning and an afternoon jeep safari in the national park. Sightings are never certain.', 'overnight' => 'Ranthambore'],
                    ['title' => 'Drive to Jaipur', 'description' => 'Drive to Jaipur and spend the afternoon in the old city bazaars.', 'drive_time' => 'about 4 h', 'overnight' => 'Jaipur'],
                    ['title' => 'Jaipur', 'description' => 'Amber Fort, City Palace and Hawa Mahal.', 'overnight' => 'Jaipur'],
                    ['title' => 'Drive to Delhi and fly home', 'description' => 'Drive back to Delhi and straight to the airport. This suits flights after about 6 pm.', 'drive_time' => 'about 5 to 6 h'],
                ],
                'destinations' => ['delhi', 'agra', 'rajasthan-tour'],
            ],
            [
                'slug' => 'golden-triangle-varanasi',
                'card_image' => 'varanasi',
                'gallery' => ['varanasi', 'taj-day', 'amer-fort'],
                'card_line' => 'Delhi, Jaipur and Agra by road, then an evening flight to Varanasi for a day on the Ganges.',
                'name' => 'Golden Triangle with Varanasi',
                'short_name' => 'Golden Triangle with Varanasi',
                'summary' => 'Delhi, Jaipur and Agra by road, then a flight to Varanasi on the Ganges.',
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
                    ['name' => 'Jaipur', 'drive' => 'about 5 to 6 h'],
                    ['name' => 'Agra', 'drive' => 'about 5 h'],
                    ['name' => 'Delhi', 'drive' => 'about 4 h'],
                    ['name' => 'Varanasi', 'drive' => 'flight'],
                    ['name' => 'Delhi', 'drive' => 'flight'],
                ],
                'highlights' => [
                    'Old Delhi and Humayun\'s Tomb',
                    'Amber Fort in Jaipur',
                    'The Taj Mahal',
                    'A sunrise boat on the Ganges and the evening aarti on the ghats',
                    'Sarnath, where the Buddha gave his first sermon',
                ],
                'inclusions' => [
                    'Private air-conditioned car and driver in Delhi, Jaipur and Agra',
                    'Car and driver in Varanasi',
                    '7 nights in hotels at the level you choose',
                ],
                'exclusions' => [
                    'Flights from Delhi to Varanasi and back (we help you choose them)',
                    'International flights and your India visa',
                    'Monument entry fees',
                ],
                'notes' => [
                    'Flights to and from Varanasi are not included. We help you choose them.',
                    'If day 6 is a Friday, when the Taj Mahal is closed, we visit it on day 5 instead.',
                ],
                'days_plan' => [
                    ['title' => 'Arrive in Delhi', 'description' => 'Airport pickup and transfer to your hotel.', 'overnight' => 'Delhi'],
                    ['title' => 'Old and New Delhi', 'description' => 'Chandni Chowk, Jama Masjid, Humayun\'s Tomb and Qutub Minar.', 'overnight' => 'Delhi'],
                    ['title' => 'Drive to Jaipur', 'description' => 'Drive to Jaipur. Afternoon in the old city bazaars.', 'drive_time' => 'about 5 to 6 h', 'overnight' => 'Jaipur'],
                    ['title' => 'Jaipur', 'description' => 'Amber Fort, City Palace and Hawa Mahal.', 'overnight' => 'Jaipur'],
                    ['title' => 'Drive to Agra', 'description' => 'Drive to Agra with a stop at Fatehpur Sikri. Agra Fort in the afternoon. If day 6 is a Friday, we visit the Taj Mahal this afternoon instead.', 'drive_time' => 'about 5 h', 'overnight' => 'Agra'],
                    ['title' => 'Taj Mahal, then an evening flight to Varanasi', 'description' => 'The Taj Mahal in the morning, then the drive to Delhi airport for an evening flight to Varanasi. '.$tajFriday, 'drive_time' => 'about 4 h, then a flight', 'overnight' => 'Varanasi', 'image' => 'hero'],
                    ['title' => 'Varanasi and Sarnath', 'description' => 'A boat on the Ganges at sunrise and the old city lanes, Sarnath in the afternoon, then the evening aarti on the ghats.', 'overnight' => 'Varanasi'],
                    ['title' => 'Fly to Delhi', 'description' => 'Flight back to Delhi for your connection home.'],
                ],
                'destinations' => ['delhi', 'agra', 'rajasthan-tour'],
            ],
            [
                'slug' => 'himachal-tour-package',
                'gallery' => ['manali', 'shimla'],
                'card_line' => 'Shimla, then two full days around Manali, with the Kullu valley road between them.',
                'card_image' => 'manali',
                'name' => 'Himachal tour package',
                'short_name' => 'Himachal',
                'summary' => 'Shimla and Manali in six days, by private car on the mountain roads.',
                'days' => 6,
                'nights' => 5,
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
                    'A free day in Manali',
                ],
                'inclusions' => [
                    'Private car and driver for the whole trip',
                    '5 nights in hotels at the level you choose',
                ],
                'exclusions' => [
                    'Travel to Chandigarh',
                    'Activity fees in Solang Valley',
                    'Lunches and dinners',
                ],
                'notes' => [
                    'Two days are long mountain drives. Snow can close roads near Manali and Solang in winter.',
                ],
                'days_plan' => [
                    ['title' => 'Chandigarh to Shimla', 'description' => 'Pickup in Chandigarh and the climb into the hills. Evening on Mall Road.', 'drive_time' => 'about 3 to 4 h', 'overnight' => 'Shimla'],
                    ['title' => 'Shimla and Kufri', 'description' => 'The Ridge, Christ Church and Jakhu Temple, with a trip out to Kufri.', 'overnight' => 'Shimla'],
                    ['title' => 'Drive to Manali', 'description' => 'A long mountain road through the Kullu valley, with stops on the way.', 'drive_time' => 'about 7 to 8 h', 'overnight' => 'Manali'],
                    ['title' => 'Manali and Solang Valley', 'description' => 'Hadimba Temple and Old Manali, then Solang Valley.', 'overnight' => 'Manali'],
                    ['title' => 'Manali at your own pace', 'description' => 'A free day: the hot springs at Vashisht, a walk in the cedar forest, or the cafés of Old Manali.', 'overnight' => 'Manali'],
                    ['title' => 'Drive to Chandigarh', 'description' => 'The drive back down to Chandigarh for your onward travel.', 'drive_time' => 'about 8 h'],
                ],
                // From the old "Himachal, slowly" package (5 days / 4 nights, no places named).
                // The tour is now 6 days, so it is held back: the site shows "Price on request".
                'prices' => [
                    ['price_per_person' => 31500, 'currency' => 'INR', 'source' => 'Old services page: Himachal, 5 days / 4 nights', 'needs_confirmation' => true],
                ],
                'destinations' => ['himachal-pradesh'],
            ],
            [
                'slug' => 'kashmir-tour-package',
                'card_image' => 'dal-lake',
                'gallery' => ['dal-lake'],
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
                    'Gulmarg gondola tickets (we help you book them)',
                    'Lunches and dinners',
                ],
                'notes' => [
                    'Check your government\'s travel advice for Jammu and Kashmir before you book, and again before you travel.',
                    'Gondola tickets are not included and often sell out. We help you book them.',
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
