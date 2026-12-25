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
        'focus' => 'upper',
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

    // Blog photos. These were hot-linked from the Unsplash image server by the old blog; their
    // Unsplash pages are not known, so the source is the image address. Photos with an
    // "images.unsplash.com/photo-" address are standard Unsplash License photos (Unsplash+
    // photos use "plus.unsplash.com/premium_photo-").

    'blog-delhi-food' => [
        'alt' => 'Bowls of curry and rice on a table',
        'width' => 2000,
        'height' => 1600,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'crop' => [0, 0.2, 1, 0.8],
        'source' => 'https://images.unsplash.com/photo-1585937421612-70a008356fbe',
    ],

    'blog-agra' => [
        'alt' => 'The Taj Mahal behind its long reflecting pool under a blue sky',
        'width' => 2000,
        'height' => 1334,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'source' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523',
    ],

    'blog-himachal' => [
        'alt' => 'Walkers on a snowy ridge above the clouds in the Himalaya',
        'width' => 2000,
        'height' => 1600,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'crop' => [0, 0.25, 1, 0.85],
        'source' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23',
    ],

    'blog-islands' => [
        'alt' => 'Waves on a sandy beach at sunset',
        'width' => 2000,
        'height' => 1330,
        'widths' => [480, 800, 1200, 1600, 2000],
        'focus' => 'center',
        'source' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
    ],

    // From the old site (public/images/nirmal.jpg). Who owns it is not known: see CONTENT-NEEDED.md.
    'blog-nirmal' => [
        'alt' => 'Nirmal Purja in a red hat and climbing jacket, above the clouds',
        'width' => 1000,
        'height' => 500,
        'widths' => [480, 800, 1000],
        'focus' => 'upper',
        'source' => 'public/images/nirmal.jpg (old site, owner unknown)',
    ],

];
