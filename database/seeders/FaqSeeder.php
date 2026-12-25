<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Tour;
use Illuminate\Database\Seeder;

/**
 * FAQs about our own tours. Answers that state a policy the owner has not confirmed
 * are marked needs_confirmation and never appear in production.
 *
 * Safe to run again: it matches on the question and never overwrites edits.
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $home = [
            [
                // Added for the homepage design. sort_order 0 puts it first on databases seeded earlier too.
                'question' => 'Is the Taj Mahal open every day?',
                'answer' => 'No. It is closed on Fridays, so we plan your Agra day around it.',
                'sort_order' => 0,
            ],
            [
                'question' => 'Is it safe to tour North India with a private driver?',
                'answer' => '[CONFIRM: how drivers are chosen and checked, and how guests reach us during the trip]',
                'needs_confirmation' => true,
            ],
            [
                'question' => 'Do I need a visa for India?',
                'answer' => 'Most visitors do, including those from the UK, USA, Canada and Australia. Many nationalities can apply for an e-Visa online on the Government of India website, indianvisaonline.gov.in. Apply well before you travel, and check the rules for your passport there.',
            ],
            [
                'question' => 'How do I pay, and when?',
                'answer' => '[CONFIRM: deposit amount, when the balance is due, and accepted payment methods]',
                'needs_confirmation' => true,
            ],
            [
                'question' => 'What if I need to cancel?',
                'answer' => '[CONFIRM: cancellation terms and refund amounts]',
                'needs_confirmation' => true,
            ],
            [
                'question' => 'Is the food and water safe?',
                'answer' => 'Drink bottled or filtered water, and use it to brush your teeth too. Freshly cooked, hot food from busy places is usually the safest choice, and peeled fruit is safer than salad.',
            ],
            [
                'question' => 'Can I change the plan?',
                'answer' => 'Yes. We send you a day-by-day plan with a price, and you can change the stops, the pace or the hotels before you book.',
            ],
        ];

        foreach ($home as $order => $faq) {
            Faq::firstOrCreate(
                ['group' => 'home', 'question' => $faq['question']],
                $faq + ['sort_order' => $order + 1, 'published_at' => now()],
            );
        }

        $tours = [
            'golden-triangle-tour' => [
                [
                    'question' => 'Is the Taj Mahal open every day?',
                    'answer' => 'No. The Taj Mahal is closed on Fridays, so the plan is arranged around it. Agra Fort and Mehtab Bagh stay open.',
                ],
                [
                    'question' => 'Can the tour start on any day?',
                    'answer' => 'Yes. Tell us your arrival date and we will plan the days so you are in Agra on a day the Taj Mahal is open.',
                ],
                [
                    'question' => 'How long are the drives?',
                    'answer' => 'Delhi to Agra takes about 4 hours, Agra to Jaipur about 5 hours with the stop at Fatehpur Sikri, and Jaipur to Delhi about 5 to 6 hours, depending on traffic.',
                ],
            ],
            'taj-mahal-day-trip-from-delhi' => [
                [
                    'question' => 'Can I do this trip on a Friday?',
                    'answer' => 'No. The Taj Mahal is closed on Fridays. Pick any other day.',
                ],
                [
                    'question' => 'How early do we leave Delhi?',
                    'answer' => '[CONFIRM: usual pickup time from Delhi hotels]',
                    'needs_confirmation' => true,
                ],
            ],
        ];

        $tourIds = Tour::whereIn('slug', array_keys($tours))->pluck('id', 'slug');

        foreach ($tours as $slug => $faqs) {
            if (! isset($tourIds[$slug])) {
                continue;
            }

            foreach ($faqs as $order => $faq) {
                Faq::firstOrCreate(
                    ['tour_id' => $tourIds[$slug], 'question' => $faq['question']],
                    $faq + ['sort_order' => $order + 1, 'published_at' => now()],
                );
            }
        }

        // Destination pages: short, checkable facts only.
        $destinations = [
            'delhi' => [
                ['question' => 'Is the Red Fort open every day?', 'answer' => 'No. The Red Fort is closed on Mondays, so Old Delhi days are planned around it.'],
                ['question' => 'How do I get around Old Delhi?', 'answer' => 'On foot or by cycle rickshaw. Many lanes are too narrow for cars, so cars stop at the edge of the old city.'],
            ],
            'agra' => [
                ['question' => 'Is the Taj Mahal open every day?', 'answer' => 'No. It is closed on Fridays. On other days it opens about 30 minutes before sunrise.'],
                ['question' => 'Can I see the Taj Mahal on a Friday?', 'answer' => 'Not from inside the grounds. Mehtab Bagh, across the river, has a clear view of it.'],
            ],
            'rajasthan-tour' => [
                ['question' => 'How long are the drives in Rajasthan?', 'answer' => 'Most drives between the main cities take 4 to 6 hours. Jaisalmer is the farthest, so routes often spend a night in Jodhpur on the way in and out.'],
                ['question' => 'Is Rajasthan very hot?', 'answer' => 'From April to June days are very hot, often over 40°C. October to March is cooler and the most popular time to go.'],
            ],
            'himachal-pradesh' => [
                ['question' => 'Are the mountain roads open all year?', 'answer' => 'Most are, but snow can close roads near Manali and Solang between December and February.'],
                ['question' => 'How high are Shimla and Manali?', 'answer' => 'Both are at about 2,000 to 2,300 metres, which most people manage well.'],
            ],
            'jammu-kashmir' => [
                ['question' => 'Is it safe to visit Kashmir?', 'answer' => 'Check your government\'s travel advice for Jammu and Kashmir before you book, and again before you travel.'],
                ['question' => 'When is there snow in Gulmarg?', 'answer' => 'Usually from December to March.'],
            ],
        ];

        $destinationIds = Destination::whereIn('slug', array_keys($destinations))->pluck('id', 'slug');

        foreach ($destinations as $slug => $faqs) {
            if (! isset($destinationIds[$slug])) {
                continue;
            }

            foreach ($faqs as $order => $faq) {
                Faq::firstOrCreate(
                    ['destination_id' => $destinationIds[$slug], 'question' => $faq['question']],
                    $faq + ['sort_order' => $order + 1, 'published_at' => now()],
                );
            }
        }
    }
}
