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

All seven tours are seeded as drafts with draft day-by-day plans (only the Golden Triangle is
published, on local previews). Drive hours are door to door, without stops. Tick a tour once its
route, days and inclusions are right.

| Tour | Days | Route, with drive hours | Doubtful |
| --- | --- | --- | --- |
| [ ] Golden Triangle | 6 days / 5 nights | Delhi, 4 h Agra, 5 h Jaipur, 5–6 h Delhi | Day 4 is long: Taj at sunrise, then 5 h to Jaipur with Fatehpur Sikri. Day 6 drives 5–6 h before the flight, so only evening flights work. Taj closed Fridays: the order depends on arrival day. "Airport pickup and drop" is an inclusion to confirm. |
| [ ] Taj Mahal day trip | 1 day | Delhi, 4 h Agra, 4 h Delhi | About 8 h in the car in one day. Pickup time not confirmed. Not possible on Fridays. |
| [ ] Rajasthan | 10 days / 9 nights | Delhi, 5 h Jaipur, 6 h Jodhpur, 5 h Jaisalmer, 9 h Udaipur | Day 7 (Jaisalmer to Udaipur, about 9 h) is very long; a night in Jodhpur or Ranakpur would split it. No night in Delhi. Ends in Udaipur, so guests need a flight or train out. Desert camp night to confirm. |
| [ ] Golden Triangle with Ranthambore | 8 days / 7 nights | Delhi, 4 h Agra, 6 h Ranthambore, 4 h Jaipur, 5–6 h Delhi | Day 4: Taj at sunrise, then 6 h. Safari permits must be booked well ahead, and the main park zones close in the monsoon (about July to September): check dates. |
| [ ] Golden Triangle with Varanasi | 8 days / 7 nights | Delhi, 4 h Agra, 5 h Jaipur, flight Varanasi, flight Delhi | Direct Jaipur to Varanasi flights are few and may need a change. "Car and local guide in Varanasi" is listed as included: confirm the guide. Flights are excluded: say who books them. |
| [ ] Himachal | 5 days / 4 nights | Chandigarh, 3–4 h Shimla, 7–8 h Manali, 8 h Chandigarh | Two of five days are long mountain drives. Snow can close roads near Manali and Solang in winter. Price held back (see Prices). |
| [ ] Kashmir | 4 days / 3 nights | Srinagar, 1.5 h Gulmarg, 1.5 h Srinagar | Gondola tickets sell out: who books them? "Airport pickup and drop in Srinagar" to confirm. |

## Prices

Only two old prices were carried over, because only these match an old package of the same length.
Both need confirming, with what the price covers (hotel level, number of people sharing).

The Himachal price is stored with `needs_confirmation` set, so the site shows "Price on request"
everywhere until you confirm it. To show it, clear that flag on the price in `tour_prices`.

| Tour | Price | Source |
| --- | --- | --- |
| Kashmir, 4 days / 3 nights | ₹28,900 per person | Old services page, "Kashmir, softly", 4 days / 3 nights: Dal Lake, houseboat, Gulmarg |
| Himachal, 5 days / 4 nights | ₹31,500 per person | Old services page, "Himachal, slowly", 5 days / 4 nights. The old card names no places, so please confirm it is the same trip |

All other tours show "Price on request" until you give a price and its basis.
The old Delhi (₹12,500, 2 days / 1 night), Agra (₹14,800, 2 days / 1 night) and Rajasthan
(₹32,500, 6 days / 5 nights) prices do not match any new tour's length, so they are not used.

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
