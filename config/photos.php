<?php

/*
|--------------------------------------------------------------------------
| Photos
|--------------------------------------------------------------------------
|
| Every photo the new pages use, by key. Tours and destinations store the key
| (card_image, hero_image, gallery, tour_days.image), and <x-photo name="..."> renders it.
|
| Files: public/images/photos/{key}-{width}.webp, one per width listed, made from
| design/photos/{key}.jpg by `php scripts/make-photos.php` (which prints width, height and widths).
| crop:  optional [left, top, right, bottom] as fractions of the original, cut before resizing.
| focus: which part stays in view when the photo is cropped further on the page (center or upper).
| Alt text describes the photo itself. None of the people shown are our guests or staff.
| All are from Unsplash, free to use under the Unsplash License; source is the photo's page.
|
*/

return [

    'hero' => [
        'alt' => 'The Taj Mahal in Agra rising from river mist at sunrise',
        'width' => 2000,
        'height' => 1125,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'upper',
        'source' => 'https://unsplash.com/photos/taj-mahal-monument-emerges-from-morning-mist-fU_RObkfzSs',
    ],

    'jaipur' => [
        'alt' => 'Decorated horses passing Hawa Mahal in Jaipur',
        'width' => 2000,
        'height' => 1334,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/men-riding-decorated-horses-past-hawa-mahal-6rDbvXzIVpQ',
    ],

    'taj-day' => [
        'alt' => 'The Taj Mahal and its reflecting pool at sunrise',
        'width' => 2000,
        'height' => 1440,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/reflections-of-white-mosque-on-water-DDiLYt_F88w',
    ],

    'jaisalmer' => [
        'alt' => 'The sandstone walls and towers of Jaisalmer Fort above the city',
        'width' => 2000,
        'height' => 1067,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'crop' => [0, 0.2, 1, 1],
        'source' => 'https://unsplash.com/photos/a-view-of-a-city-from-a-hill-top-ZITclJkZQc0',
    ],

    'manali' => [
        'alt' => 'Snowy mountains behind cedar trees in Manali',
        'width' => 2000,
        'height' => 1334,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/snow-capped-mountains-behind-pine-trees-under-a-blue-sky-Tv3Vr1ikRyU',
    ],

    'taj-gate' => [
        'alt' => 'A woman looking at the Taj Mahal through a carved red archway',
        'width' => 2000,
        'height' => 1760,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'upper',
        'source' => 'https://unsplash.com/photos/woman-in-white-and-pink-dress-standing-on-red-and-white-concrete-building-during-daytime-_Qtgj2nXqyY',
    ],

    'delhi' => [
        'alt' => "Humayun's Tomb in Delhi, at the end of a long garden path",
        'width' => 2000,
        'height' => 1381,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/a-large-building-sitting-on-top-of-a-dirt-road-7cY25VIvq7k',
    ],

    'amer-fort' => [
        'alt' => 'Amer Fort near Jaipur, reflected in Maota Lake',
        'width' => 2000,
        'height' => 1334,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/a-large-body-of-water-with-buildings-on-top-of-it-1aU12W8kcu0',
    ],

    'varanasi' => [
        'alt' => 'Wooden boats moored below the ghat steps in Varanasi',
        'width' => 2000,
        'height' => 1334,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'crop' => [0, 0.4, 1, 0.9],
        'source' => 'https://unsplash.com/photos/boats-on-ganges-river-in-varanasi-T5s48osIQTU',
    ],

    'dal-lake' => [
        'alt' => 'Houseboats on Dal Lake in Srinagar, with snowy mountains behind',
        'width' => 2000,
        'height' => 1334,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/green-and-brown-wooden-house-on-lake-near-snow-covered-mountain-during-daytime-72GwiojCwoI',
    ],

    'shimla' => [
        'alt' => 'The hillside town of Shimla among cedar forest',
        'width' => 2000,
        'height' => 1000,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'crop' => [0, 0.25, 1, 1],
        'source' => 'https://unsplash.com/photos/city-near-mountain-under-blue-sky-during-daytime-y3nWJ-QznP4',
    ],

    'udaipur' => [
        'alt' => 'The white Lake Palace on Lake Pichola in Udaipur, seen past an old battlement',
        'width' => 1587,
        'height' => 1058,
        'widths' => [480, 800, 1200, 1587],
        'focus' => 'center',
        'crop' => [0, 0.3, 0.62, 0.92],
        'source' => 'https://unsplash.com/photos/red-and-white-house-near-body-of-water-during-daytime-S-4fVO3vC3c',
    ],

];
