<?php

namespace App\View\Composers;

use App\Models\Tour;
use Illuminate\View\View;

/** Three popular published tours for the 404 page, which has no controller. */
class NotFoundComposer
{
    public function compose(View $view): void
    {
        $view->with('popularTours', Tour::published()->with('prices')->orderByDesc('is_featured')->ordered()->take(3)->get());
    }
}
