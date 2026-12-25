# Content needed

Facts, photos and approvals the site is waiting for. Nothing on this list is shown in
production until it is supplied. On a local preview, missing text shows as `[CONFIRM: ...]`.

Each line says where it appears and what is needed. Tick it off and say where the source is
when you supply it.

## Business facts (config/site.php)

| Field | Used on | Needed |
| --- | --- | --- |
| `address` | Footer, contact, about | Office address, if you want it shown |
| `reply_time` | Contact, get a quote, thank you | How quickly you reply, for example "within one working day" |
| `contact_person` | Homepage "Your contact person" | Name, role, photo and WhatsApp number of the person who replies |
| Registration | About, footer | Company or tourism registration number, if any |

## Homepage promises (config/site.php, `claims`)

The approved homepage design makes five promises. All are switched off until you confirm them
(your Phase 2 answers left every one blank). Set a line to `true` to show it. With all off, the
promise row is hidden and the other lines use plain wording instead.

| Setting | Promise | Where |
| --- | --- | --- |
| `private_car_all_day` | "Private, never a group bus. The car is yours all day." | Promise row; "a car that stays with you" in the two paths |
| `quoted_price_is_final` | "The price we quote is the price you pay." | Promise row |
| `whatsapp_help_during_trip` | "Message us on WhatsApp during the trip." | Promise row |
| `driver_details_before_arrival` | "You have the name, number and car details before you land." | How it works, step 4 ("Meet your driver") |
| `local_guide_at_taj` | "Your local guide meets you at the gate." | What one day looks like, 6:00 am |

Removed for good, as asked: "Your driver suggests a good place for dinner."

## Claims removed from the old site until there is a source link

- [ ] "4.9 from 280+ journeys": link to the review page it comes from
- [ ] "48 handpicked stays": source
- [ ] The three testimonials: link to each original review, with the guest's country
- [ ] Tripadvisor, GetYourGuide, Klook and Airbnb logos: link to our listing on each

## Homepage and tour FAQs waiting for an answer

These are in the `faqs` table with `needs_confirmation` set. They are hidden in production.

| Question | Where | Needed |
| --- | --- | --- |
| Is it safe to tour North India with a private driver? | Homepage | How drivers are chosen and checked; how guests reach you during the trip |
| How do I pay, and when? | Homepage | Deposit, when the balance is due, payment methods |
| What if I need to cancel? | Homepage | Cancellation terms and refunds |
| How early do we leave Delhi? | Taj Mahal day trip | Usual pickup time |

## Tours: draft itineraries for approval

Updated in Phase 3A with your changes. All seven tours are seeded as drafts and stay hidden in
production; they are published only on the local review site. While a tour's
`itinerary_is_draft` is true, re-running the seeder refreshes its text and days; once you approve
it (set the flag to false) the seeder never touches it again. Drive hours are door to door,
without stops. Each plan and its "Good to know" notes are marked "owner to confirm".

| Tour | Days | Route, with drive hours | Still doubtful |
| --- | --- | --- | --- |
| [ ] Golden Triangle | 6 days / 5 nights | Delhi, 4 h Agra, 5 h Jaipur, 5–6 h Delhi | Day 6 suits flights after about 6 pm, otherwise an extra night in Delhi. If day 3 or 4 is a Friday, the Taj is visited on the other day. "Airport pickup and drop" to confirm. |
| [ ] Taj Mahal day trip | 1 day | Delhi, 4 h Agra, 4 h Delhi | A long day, about 8 h in the car. Not on Fridays. Pickup time still needed. |
| [ ] Rajasthan | 10 days / 9 nights | Jaipur, 6 h Jodhpur, 5 h Jaisalmer, 5 h Jodhpur, 3 h Ranakpur, 2.5 h Udaipur | Starts in Jaipur and ends in Udaipur: guests travel there and back themselves (stated as not included). Day 8 is long: about 5.5 h of driving plus the Ranakpur temple. Desert camp night to confirm. |
| [ ] Golden Triangle with Ranthambore | 8 days / 7 nights | Delhi, 4 h Agra, 6 h Ranthambore, 4 h Jaipur, 5–6 h Delhi | Taj on the afternoon of day 3; leave after breakfast on day 4 (early Taj visit on day 4 if day 3 is a Friday, which makes the 6 h drive start late). Season October to June; safari permits limited and booked early. |
| [ ] Golden Triangle with Varanasi | 8 days / 7 nights | Delhi, 5–6 h Jaipur, 5 h Agra, 4 h Delhi, flight Varanasi, flight Delhi | Day 6 is tight: Taj at sunrise, 4 h to Delhi, then an evening flight. Taj on day 5 if day 6 is a Friday. Flights not included; we help choose them. The local guide was removed until you confirm it. |
| [ ] Himachal | 6 days / 5 nights | Chandigarh, 3–4 h Shimla, 7–8 h Manali, 8 h Chandigarh | Extra night in Manali added. Two long mountain drives. Snow can close roads near Manali in winter. Price on request (see Prices). |
| [ ] Kashmir | 4 days / 3 nights | Srinagar, 1.5 h Gulmarg, 1.5 h Srinagar | Gondola tickets not included; we help book them. Note added to check your government's travel advice. "Airport pickup and drop in Srinagar" to confirm. Its old price (₹28,900) is still shown: confirm it. |

## Guides

Every claim that we arrange guides is hidden until you confirm it (`claims.guides_arranged` in
`config/site.php`, now false). Removed: the homepage "hotels and guides", the Varanasi guide
inclusion, and "guides" in the services page list.

## Prices

Only two old prices were carried over, because only these match an old package of the same length.
Both need confirming, with what the price covers (hotel level, number of people sharing).

The Himachal price is stored with `needs_confirmation` set, so the site shows "Price on request"
everywhere until you confirm it. To show it, clear that flag on the price in `tour_prices`.

| Tour | Price | Source |
| --- | --- | --- |
| Kashmir, 4 days / 3 nights | ₹28,900 per person | Old services page, "Kashmir, softly", 4 days / 3 nights: Dal Lake, houseboat, Gulmarg |
| Himachal, 5 days / 4 nights | ₹31,500 per person | Old services page, "Himachal, slowly", 5 days / 4 nights. The tour is now 6 days / 5 nights, so this price no longer matches: it stays hidden until you give a new one |

All other tours show "Price on request" until you give a price and its basis.
The old Delhi (₹12,500, 2 days / 1 night), Agra (₹14,800, 2 days / 1 night) and Rajasthan
(₹32,500, 6 days / 5 nights) prices do not match any new tour's length, so they are not used.

## Photos

Twelve Unsplash photos are in use (all "Free to use under the Unsplash License"; each photo's page
is its `source` in `config/photos.php`). The originals are in `design/photos/`, reduced to at most
2560px wide; `php scripts/make-photos.php` makes the WebP files and applies the crops listed in
`config/photos.php` (Jaisalmer without the dusty sky, Varanasi on the boats and ghat steps,
Udaipur on the Lake Palace and water, Shimla on the town). No page shows the same photo twice.

Still needed: two photos, now shown without a photo (no empty box). Save each into
`design/photos/` under the name given, from `https://unsplash.com/photos/<ID>/download?force=true`,
then run the script and add the key to the tour or destination. The pages below were read on
2026-12-25 and are free under the Unsplash License, not Unsplash+; the pages do not show the
size or orientation, so check it is landscape and at least 2000px wide when you download it.

- [ ] `ranthambore.jpg`, Ranthambore tour card, a clear tiger:
  - SLyVj5uz6_I, Praniket Desai, "Ranthambore National Park, Rajasthan, India", tiger walking on a
    forest path: https://unsplash.com/photos/brown-and-black-tiger-walking-on-brown-soil-SLyVj5uz6_I
  - w7Lgv6nWSps, Annie Spratt, "Ranthambore National Park, India", tiger standing on rocky ground:
    https://unsplash.com/photos/brown-and-white-tiger-w7Lgv6nWSps
  - XCg1BQf-fso, Kartik Iyer, "Ranthambore Tiger Reserve, Sawai Madhopur, Rajasthan, India", tigress
    by a tree in grass: https://unsplash.com/photos/tiger-on-brown-grass-during-daytime-XCg1BQf-fso
  - OhtREEDbxGo, Hrishikesh Gangoli, "Ranthambore National Park, Rajasthan, India", yawning tiger:
    https://unsplash.com/photos/a-tiger-standing-in-a-field-with-trees-in-the-background-OhtREEDbxGo
- [ ] `kashmir.jpg`, Kashmir top photo, bright and landscape:
  - iMnIu-GoEeE, Yasser Mir, "Sonamarg", valley below the Thajwas Glacier:
    https://unsplash.com/photos/green-and-gray-mountains-under-white-clouds-during-daytime-iMnIu-GoEeE
  - NO9I3SiTP1w, Abdul Muiz Khan, "Pahalgam", river through a forested valley:
    https://unsplash.com/photos/a-river-with-a-house-in-the-background-NO9I3SiTP1w
  - 4TgTWo1VJek, Akshat Vats, "Gulmarg", summer flower meadow:
    https://unsplash.com/photos/4TgTWo1VJek
  - VV0fF4EoZaI, Divya Agrawal, "Dal Lake, Srinagar", shikara (Dal Lake is already the Kashmir
    card photo, so a mountain view is better here):
    https://unsplash.com/photos/man-in-red-shirt-riding-on-brown-boat-on-lake-during-daytime-VV0fF4EoZaI
- `gulmarg.jpg` and `ranthambore.jpg` were rejected and deleted.

## Pages rebuilt in Phase 3B

- [ ] About: who you are, where you are based and since when; how drivers (and guides, if any)
  are chosen and checked; the team (names, roles, photos); office address; company or tourism
  registration number. Each part stays hidden until supplied (`config/site.php`: `address`,
  `contact_person`).
- [ ] Booking terms (`/booking-terms`): booking, payment, changes and cancellation. The page is
  built but returns 404 until you supply the terms and set `booking_terms_published` to true.
- [ ] Privacy policy: please review it. It describes what the forms actually store. Still to
  confirm: how long enquiries and bookings are kept. Until you confirm it, the live page states no
  retention period (the section shows only on local previews). If analytics is added in Phase 4, the policy
  must say so.
- [ ] Blog photos. The old blog photos had no known source or owner and were removed. The Agra post
  now uses `hero` and the Kashmir and Rajasthan posts use their confirmed photos. For the others,
  save the file into `design/photos/` from `https://unsplash.com/photos/<ID>/download?force=true`
  (each page checked: free under the Unsplash License, location quoted from the page):
  - `blog-delhi-food.jpg`, "A plate-by-plate guide to Delhi": JZg6JVZW0DE, Brijender Dua,
    "Chandni Chowk, New Delhi, Delhi, India", street vendor serving choley-kulchey:
    https://unsplash.com/photos/a-group-of-people-cooking-in-a-kitchen-JZg6JVZW0DE
  - `blog-himachal.jpg`, "A café trail through the Himachal hills": F_JmfiVXxnE, Utkarxh Rathore,
    "Old Manali, Manali, Himachal Pradesh, India", village beside a mountain river:
    https://unsplash.com/photos/F_JmfiVXxnE (no café photo from Himachal was found)
  - `blog-islands.jpg`, "Skip the Maldives": LQ_SoWQDk84, Anuj Chauhan, "Lakshadweep, India",
    a lagoon: https://unsplash.com/photos/islet-on-sea-LQ_SoWQDk84
  - The Nirmal Purja post stays without a photo.
- [ ] Arrival pickups are not confirmed, so "We meet you at arrivals", the "Airport pickup and
  drop" inclusions and the airport pickups in the day plans were removed. Tell us if pickups are
  offered and we will add them back.
- [ ] Blog posts, for you to check (not rewritten):
  - Read times are too long: Delhi food "6 min", Agra "5 min", Kashmir "7 min" and Himachal
    "4 min" are two short paragraphs each; Nirmal Purja "7 min" is about 300 words.
  - Nirmal Purja: "six months and six days" (2019) is no longer the record; Kristin Harila and
    Tenjen Sherpa climbed all 14 in 92 days in 2023.
  - Islands: the title's "Cost Half the Price" is an unchecked saving; "hidden" is a stretch for
    Gili Air and Koh Rong. It is also off-topic for a North India business.
  - Rajasthan: Mandawa Fort is now a hotel (Castle Mandawa); the 7-day sample plan differs from
    the 10-day tour; the "Rajasthan Tourism describes..." quotes have no source.
  - No airport transfer offers, contact details, prices or reviews were found in the posts.

## Other images

- [ ] Photos of your own drivers, cars and guests (with permission), which the brief prefers to
  empty monuments.
- `DSC_2298.jpeg` and the five old airport-page images were deleted (owner unknown, unused).
- [ ] Logo as SVG. Only `public/images/icon.png` (792 x 677, 570 KB) exists.
