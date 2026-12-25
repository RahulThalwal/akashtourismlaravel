<?php

/*
|--------------------------------------------------------------------------
| Photos
|--------------------------------------------------------------------------
|
| Every photo the new pages use, by key. Tours and destinations store the key
| (card_image, hero_image, gallery, tour_days.image), and <x-photo name="..."> renders it.
|
| Files: public/images/photos/{key}-{width}.webp, one per width listed.
| focus: which part stays in view when the photo is cropped (center or upper).
| Alt text describes the photo itself. None of the people shown are our guests or staff.
|
| All six are small Unsplash previews from design/photos. Replace them with full-size
| downloads (at least 1920px for the hero, 1200px for galleries) before launch, then
| update the widths here. See CONTENT-NEEDED.md.
|
*/

return [

    'hero' => [
        'alt' => 'The Taj Mahal in Agra rising from river mist at sunrise',
        'width' => 1217,
        'height' => 611,
        'widths' => [480, 800, 1217],
        'focus' => 'upper',
        'source' => 'https://unsplash.com/photos/taj-mahal-monument-emerges-from-morning-mist-fU_RObkfzSs',
    ],

    'jaipur' => [
        'alt' => 'Decorated horses passing Hawa Mahal in Jaipur',
        'width' => 909,
        'height' => 682,
        'widths' => [480, 800, 909],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/men-riding-decorated-horses-past-hawa-mahal-6rDbvXzIVpQ',
    ],

    'taj-day' => [
        'alt' => 'The Taj Mahal and its reflecting pool at sunrise',
        'width' => 909,
        'height' => 682,
        'widths' => [480, 800, 909],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/reflections-of-white-mosque-on-water-DDiLYt_F88w',
    ],

    'jaisalmer' => [
        'alt' => 'The sandstone walls of Jaisalmer Fort above the city',
        'width' => 707,
        'height' => 530,
        'widths' => [480, 707],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/a-view-of-a-city-from-a-hill-top-ZITclJkZQc0',
    ],

    'manali' => [
        'alt' => 'Snowy mountains behind cedar trees in Manali',
        'width' => 909,
        'height' => 682,
        'widths' => [480, 800, 909],
        'focus' => 'center',
        'source' => 'https://unsplash.com/photos/snow-capped-mountains-behind-pine-trees-under-a-blue-sky-Tv3Vr1ikRyU',
    ],

    'taj-gate' => [
        'alt' => 'A woman looking at the Taj Mahal through a carved red archway',
        'width' => 777,
        'height' => 683,
        'widths' => [480, 777],
        'focus' => 'upper',
        'source' => 'https://unsplash.com/photos/woman-in-white-and-pink-dress-standing-on-red-and-white-concrete-building-during-daytime-_Qtgj2nXqyY',
    ],

];
