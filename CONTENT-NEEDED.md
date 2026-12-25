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

## Photos to download (Phase 3B, step 1)

Downloading from Unsplash is blocked from this machine's tools (the site answers scripts with a
bot check), so the files must be downloaded in a browser. For each row, open
`https://unsplash.com/photos/<ID>/download?force=true`, save the full-size file into
`design/photos/` under the name given, and the next step converts it to WebP.

Every page below was read on 2026-12-25: each says "Free to use under the Unsplash License"
(none is Unsplash+), and the location is quoted from the page. The photos themselves have not
been looked at yet: each is checked for blur, darkness, heavy filters and watermarks before use.

Full-size versions of the six starting photos (replace the small previews):

| File | ID | Page |
| --- | --- | --- |
| `hero.jpg` | fU_RObkfzSs | https://unsplash.com/photos/taj-mahal-monument-emerges-from-morning-mist-fU_RObkfzSs |
| `jaipur.jpg` | 6rDbvXzIVpQ | https://unsplash.com/photos/men-riding-decorated-horses-past-hawa-mahal-6rDbvXzIVpQ |
| `taj-day.jpg` | DDiLYt_F88w | https://unsplash.com/photos/reflections-of-white-mosque-on-water-DDiLYt_F88w |
| `jaisalmer.jpg` | ZITclJkZQc0 | https://unsplash.com/photos/a-view-of-a-city-from-a-hill-top-ZITclJkZQc0 |
| `manali.jpg` | Tv3Vr1ikRyU | https://unsplash.com/photos/snow-capped-mountains-behind-pine-trees-under-a-blue-sky-Tv3Vr1ikRyU |
| `taj-gate.jpg` | _Qtgj2nXqyY | https://unsplash.com/photos/woman-in-white-and-pink-dress-standing-on-red-and-white-concrete-building-during-daytime-_Qtgj2nXqyY |

New photos, first choice (alternatives after each):

| File | Use | ID | Photographer, location on the page | Page |
| --- | --- | --- | --- | --- |
| `delhi.jpg` | Delhi top photo; Golden Triangle day 2 | 7cY25VIvq7k | Aamir Ahmad, "Humayun's Tomb, Nizamuddin, Nizamuddin East, New Delhi, Delhi, India" | https://unsplash.com/photos/a-large-building-sitting-on-top-of-a-dirt-road-7cY25VIvq7k |
| `amer-fort.jpg` | Golden Triangle day 5 | 1aU12W8kcu0 | Prashant Bamnawat, "Amer Fort, Devisinghpura, Amer, Jaipur, Rajasthan, India" | https://unsplash.com/photos/a-large-body-of-water-with-buildings-on-top-of-it-1aU12W8kcu0 |
| `ranthambore.jpg` | Ranthambore tour card | Yc7rCKPmtRU | Dilip's Visual Journal, "Ranthambore National Park, Rajasthan, India" | https://unsplash.com/photos/tiger-hiding-in-tall-dry-grass-near-water-Yc7rCKPmtRU |
| `varanasi.jpg` | Varanasi tour card | T5s48osIQTU | Srivatsan Balaji, "Varanasi, India" | https://unsplash.com/photos/boats-on-ganges-river-in-varanasi-T5s48osIQTU |
| `dal-lake.jpg` | Kashmir tour card | 72GwiojCwoI | Isa, "Srinagar, Jammu and Kashmir" (houseboats on Dal Lake) | https://unsplash.com/photos/green-and-brown-wooden-house-on-lake-near-snow-covered-mountain-during-daytime-72GwiojCwoI |
| `gulmarg.jpg` | Kashmir top photo | pseikeQ2gSk | Mohammad Harris, "Gulmarg, Gulmarg" | https://unsplash.com/photos/pseikeQ2gSk |
| `shimla.jpg` | Himachal top photo | y3nWJ-QznP4 | Naman Pandey, "Shimla, Himachal Pradesh, India" | https://unsplash.com/photos/city-near-mountain-under-blue-sky-during-daytime-y3nWJ-QznP4 |
| `udaipur.jpg` | Rajasthan top photo | S-4fVO3vC3c | Pranav Panchal, "Lake Pichola, Pichola, Udaipur, Rajasthan" | https://unsplash.com/photos/red-and-white-house-near-body-of-water-during-daytime-S-4fVO3vC3c |

Alternatives, also checked:
- Ranthambore: OhtREEDbxGo (Hrishikesh Gangoli, yawning tiger), SLyVj5uz6_I (Praniket Desai,
  tiger on a forest path); both "Ranthambore National Park, Rajasthan, India".
- Varanasi: nuZgg_nz3W4 (Martijn Vonk, "Varanasi, Uttar Pradesh, India", boats at sunset).
  Rejected: msYvynSumB8, whose page gives no location.
- Kashmir: VV0fF4EoZaI (Divya Agrawal, "Dal Lake, Srinagar", shikara);
  4TgTWo1VJek (Akshat Vats, "Gulmarg", summer flower meadow).
- Himachal: kULT8pZzlyk (Abhi Gupta, "Shimla, Himachal Pradesh, India", wooden house).

## Photos for Phase 3A

- [ ] `delhi.jpg` and `amer-fort.jpg` are not in `design/photos/`, so they are not used. Add them there
  and they can be converted and placed on the Delhi page and the Golden Triangle.
- [ ] Ranthambore, Varanasi and Kashmir tours have no card photo: their cards show a plain grey block.
- [ ] Destination hero photos are missing for Delhi, Rajasthan, Himachal and Kashmir. Agra uses
  `hero`. A page never repeats a photo its tour cards already show, so Rajasthan cannot use
  `jaipur` or `jaisalmer`, and Himachal cannot use `manali`.

## Photos

The six starting photos are in use as WebP (`public/images/photos/`, listed in `config/photos.php`
with alt text and focal point). They are the small previews from `design/photos/`, so the
homepage hero is only 1217px wide and looks soft on large screens.

- [ ] Download each at full size from Unsplash and replace the WebP files (at least 1920px wide
  for the hero, 1200px for gallery photos), then update the widths in `config/photos.php`:
  - `hero`: https://unsplash.com/photos/taj-mahal-monument-emerges-from-morning-mist-fU_RObkfzSs
  - `jaipur`: https://unsplash.com/photos/men-riding-decorated-horses-past-hawa-mahal-6rDbvXzIVpQ
  - `taj-day`: https://unsplash.com/photos/reflections-of-white-mosque-on-water-DDiLYt_F88w
  - `jaisalmer`: https://unsplash.com/photos/a-view-of-a-city-from-a-hill-top-ZITclJkZQc0
  - `manali`: https://unsplash.com/photos/snow-capped-mountains-behind-pine-trees-under-a-blue-sky-Tv3Vr1ikRyU
  - `taj-gate`: https://unsplash.com/photos/woman-in-white-and-pink-dress-standing-on-red-and-white-concrete-building-during-daytime-_Qtgj2nXqyY
- [ ] Golden Triangle day photos (a photo on every second day; day 4 already uses `hero`).
  All candidates below were checked on their Unsplash page: each says "Free to use under the
  Unsplash License" (not Unsplash+), and the location shown on the page is quoted. Orientation
  and size are not shown on the pages: check them when downloading (landscape, at least 1200px).
  Pick one Delhi and one Jaipur photo:

  Delhi (day 2, Old and New Delhi):
  - Chandni Chowk market, by Zoshua Colah. Location: "Chandni Chowk, Delhi, India".
    https://unsplash.com/photos/busy-street-market-with-many-people-and-stalls-rCePgT0X9vc
  - Street food stall (choley-kulchey) in Chandni Chowk, by Brijender Dua. Location:
    "Chandni Chowk, New Delhi, Delhi, India".
    https://unsplash.com/photos/a-group-of-people-cooking-in-a-kitchen-JZg6JVZW0DE
  - Jama Masjid, by Mayur Sable. Location: "Jama Masjid, Chandni Chowk, New Delhi, Delhi, India".
    https://unsplash.com/photos/HeRVEJWOgo4
  - Humayun's Tomb, by Aamir Ahmad. Location: "Humayun's Tomb, Nizamuddin, Nizamuddin East,
    New Delhi, Delhi, India".
    https://unsplash.com/photos/a-large-building-sitting-on-top-of-a-dirt-road-7cY25VIvq7k
  - Humayun's Tomb entrance, by Zoshua Colah. Location: "Humayun's Tomb, Mathura Road,
    Nizamuddin, Nizamuddin East, New Delhi, Delhi, India".
    https://unsplash.com/photos/intricate-red-sandstone-archway-of-an-indian-monument-StvJdf9321I

  Jaipur (day 5, Amber Fort and the old city):
  - Amer Fort across the water, by Prashant Bamnawat. Location: "Amer Fort, Devisinghpura,
    Amer, Jaipur, Rajasthan, India".
    https://unsplash.com/photos/a-large-body-of-water-with-buildings-on-top-of-it-1aU12W8kcu0
  - Amber Fort, by Vijay Solanki. Location: "Amber Fort, Amer, India".
    https://unsplash.com/photos/a-bird-flying-over-a-fence-baSmXB2YFew
  - Sheesh Mahal garden at Amer, by Nikunj Mundra. Location: "Amber Fort, Amer, India".
    https://unsplash.com/photos/a-large-building-with-a-fountain-in-the-middle-of-it-gyveQB-LU7w
  - Painted facade at Amer, by Annie Spratt. Location: "Amber Palace, Jaipur, India".
    https://unsplash.com/photos/structure-under-clear-sky-w3CyGs-keEM
  - City Palace doorway, by Johan Mouchet. Location: "The City Palace, Gangori Bazaar,
    J.D.A. Market, Pink City, Jaipur, Rajasthan, India".
    https://unsplash.com/photos/a-large-wooden-door-in-a-colorful-building-b2TXfsby-rg

  Rejected: a "City Palace" door that the page places in Udaipur (y4jrjaWH1BE), and a City
  Palace photo with no location on its page (UIm5UdiKKKU).
- [ ] Card photos for Golden Triangle with Ranthambore, Golden Triangle with Varanasi and Kashmir
  (4:3, at least 1200px wide). Better still: photos of your own drivers, cars and guests (with
  permission), which the brief prefers to empty monuments.
- [ ] `public/images/DSC_2298.jpeg`: who owns it? Not used until confirmed.
- [ ] Logo as SVG. Only `public/images/icon.png` (792 x 677, 570 KB) exists.
