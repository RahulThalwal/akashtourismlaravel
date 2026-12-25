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

All seven tours are seeded as drafts (not published) with draft day-by-day plans. Please check
the route, drive times, sights and inclusions of each, then they can be published.

- [ ] Golden Triangle, 6 days / 5 nights (plan from REDESIGN.md)
- [ ] Taj Mahal day trip from Delhi, 1 day
- [ ] Rajasthan, 10 days / 9 nights (plan from REDESIGN.md)
- [ ] Golden Triangle with Ranthambore, 8 days / 7 nights (proposed)
- [ ] Golden Triangle with Varanasi, 8 days / 7 nights (proposed; Jaipur to Varanasi and Varanasi to Delhi by air)
- [ ] Himachal, 5 days / 4 nights, Chandigarh to Shimla and Manali (proposed)
- [ ] Kashmir, 4 days / 3 nights from Srinagar, with Gulmarg (proposed)

## Prices

Only two old prices were carried over, because only these match an old package of the same length.
Both need confirming, with what the price covers (hotel level, number of people sharing).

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
- [ ] Golden Triangle day photos: the brief asks for a photo on every second day. Day 4 uses
  `hero`. Still needed: Old Delhi or Humayun's Tomb (day 2) and a Jaipur sight other than Hawa
  Mahal, such as Amber Fort (day 6 or 5), landscape, at least 1200px wide.
- [ ] Card photos for Golden Triangle with Ranthambore, Golden Triangle with Varanasi and Kashmir
  (4:3, at least 1200px wide). Better still: photos of your own drivers, cars and guests (with
  permission), which the brief prefers to empty monuments.
- [ ] `public/images/DSC_2298.jpeg`: who owns it? Not used until confirmed.
- [ ] Logo as SVG. Only `public/images/icon.png` (792 x 677, 570 KB) exists.
