# Content needed

Facts, photos and approvals the site is waiting for. Nothing on this list is shown in
production until it is supplied. On a local preview, missing text shows as `[CONFIRM: ...]`.

Each line says where it appears and what is needed. Tick it off and say where the source is
when you supply it.

## Design files

- [ ] `design/home.html`, `design/home-desktop.png`, `design/home-phone.png`, `design/README.md`
  and `design/photos/` are named in REDESIGN.md but are not in the repository yet.

## Business facts (config/site.php)

| Field | Used on | Needed |
| --- | --- | --- |
| `address` | Footer, contact, about | Office address, if you want it shown |
| `reply_time` | Contact, get a quote, thank you | How quickly you reply, for example "within one working day" |
| `contact_person` | Homepage "Your contact person" | Name, role, photo and WhatsApp number of the person who replies |
| `promises` | Homepage promise row | Three or four short facts you can stand behind |
| Registration | About, footer | Company or tourism registration number, if any |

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

- [ ] All six starting photos from REDESIGN.md, full size, once `design/photos/` is added.
- [ ] `public/images/DSC_2298.jpeg`: who owns it? Not used until confirmed.
- [ ] Logo as SVG. Only `public/images/icon.png` (792 x 677, 570 KB) exists.
