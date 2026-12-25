# Akash Journey: full website redesign brief

You are redesigning an existing Laravel + Blade website, https://akashjourney.com, inside this repository. Read this whole file before touching code.

## 1. Goal

Turn an attractive brochure site into one that brings tour enquiries.

- **Business:** private North India tours (Delhi, Agra, Jaipur and Rajasthan, Himachal, Kashmir). Airport transfer is no longer sold as a separate service.
- **Main audience:** first-time visitors from the UK, USA, Canada and Australia, often planning on a phone, worried about safety, scams, drivers and hidden costs.
- **Second audience:** Indian families and couples.
- **Main action:** send an enquiry (form or WhatsApp). There is no online checkout in this project.
- **Positioning:** mid-range private tours with a trusted driver and a real person replying. Not the cheapest, not ultra-luxury.

Every page must answer: What is it? What does it cost? What is included? Can I trust you? How do I ask?

## 2. How to work

Work in phases and stop where marked. Do not redesign everything in one pass.

**Phase 0: audit, then STOP.** Change nothing yet.
1. Report the Laravel and PHP versions, CSS and JS setup, routes, controllers, models, migrations, Blade layouts and partials, and how each form is handled today.
2. Search the project for `wanderly`, `akashtourism.in`, `9876543210` and `mailto:` and list every match.
3. List which content is hard-coded in Blade and which comes from a database.
4. Give a short plan with the files you will add, change and delete. Ask me about anything that blocks you, then wait for my approval.

**Phase 1: foundation.** Contact config, design tokens, layout, header, footer, buttons, cards, form component, enquiry storage.
**Phase 2: homepage and the Golden Triangle tour page (see "Layout of each page type"), then STOP** so I can approve the look on desktop and mobile.
**Phase 3:** all other pages.
**Phase 4:** SEO, performance, accessibility, tests and final check.

Rules for all phases:
- Create a git branch `redesign` and commit at the end of each phase. Do not push or deploy.
- Never run `migrate:fresh`, `db:wipe` or anything else that deletes data. Add new migrations only.
- Do not edit or print `.env`. Tell me which variables to add and update `.env.example`.
- Keep the current stack. Ask before adding any package or JavaScript framework.
- Keep existing URLs working. If a URL must change, add a 301 redirect.
- Follow the naming and folder patterns already in the project.

### Decisions already made

These answer the Phase 0 questions. Where they differ from another line in this file, follow these.

- `dev` deploys to production. Do all redesign work in `redesign`. Never commit it to `dev`, and never push or merge without asking.
- Remove Tailwind and axios. Remove dark mode.
- Migrations must work on MySQL and SQLite. A config setting must allow mail without a queue worker.
- Admin: Filament, latest stable version that supports our Laravel and PHP. Build it after Phase 2 is approved. Named admin users only.
- Prices in INR only for now, with a currency column in `tour_prices`. Do not build the currency switch yet.
- Off-topic posts stay on `/blog` but are not featured elsewhere.
- `leads` also has a nullable `destination_id`.
- Remove the Goa, Kerala and Andaman FAQs and their structured data.
- Do not use `DSC_2298.jpeg` until I confirm who owns it.
- Rebuild and commit `public/build` at the end of each phase.
- Restore the `/blog/delhi-food-trail` post from git history. Check it for wrong links and unproven claims.
- New migrations are approved, including tours, destinations, prices, FAQs and leads. Never run `migrate:fresh` or `db:wipe`.
- The old CSS (`legacy.css`) may stay only until its pages are rebuilt. None may load at the end of Phase 4.

## 3. Content honesty

This matters as much as the design.

- Never invent reviews, ratings, guest counts, awards, licences, years in business, staff, hotel names or partner logos.
- The live site shows "4.9 from 280+ journeys", "48 handpicked stays", three testimonials, and Tripadvisor, GetYourGuide, Klook and Airbnb logos with no links. Treat all of these as unverified. Keep them out of the new design until I give you a real source link for each.
- Build the review, rating, team and accreditation blocks as components that render **nothing** when they have no data. No empty boxes, no sample people.
- For a missing fact, do not guess. Add it to `CONTENT-NEEDED.md` with the page and field. For local previews only, show `[CONFIRM: ...]`. Unconfirmed text must never appear when `APP_ENV=production`.
- Existing from-prices on the Services page (INR per person: Delhi 12,500; Agra 14,800; Kashmir 28,900; Himachal 31,500; Rajasthan 32,500) may be reused only for the same trip and length. Do not apply them to new tours.

## 4. What competitors do, and what to take

Learn from the patterns. Do not copy any competitor's text, photos, logo or exact layout.

| Site | UI pattern seen | Use here | Avoid |
| --- | --- | --- | --- |
| tajmahaldaytour.net | Hero with proof badge, three actions and a row of booking promises; price label on the tour photo; "Best for" line; currency switch in header | Clear promise row under the hero, price on cards, "Best for" line | Dark overlay hiding the photo, too many button colours, very long text |
| highlightstravel.com | Tour page with quick facts, highlights, route map, day-by-day plan with meals and drive hours, inclusions, hotel level choice, sticky Inquire button | This information order and the hotel level field | Crowded, plain page styling |
| intrepidtravel.com | Clean white header, breadcrumb, large rounded photo with real travellers, rating near the top, traveller FAQs on visa, safety, food and water | Photos of people travelling, practical FAQs, calm header | Hiding the offer below the first screen |
| audleytravel.com | Tour cards that state "11-day trip from £3,610pp"; always-visible phone and Request a quote; enquiry box beside the intro; named specialists | Length and price in one line, persistent quote action, named contact person | Several promotional blocks on one page |
| indianholiday.com | Full photo hero, separate paths for foreign and Indian travellers, three-step planning process | Separate paths for the two audiences, simple process | Repeating carousels |

The gap to own: none of these combine a calm, modern, fast mobile page with upfront prices, honest drive times and a named person who replies.

## 5. Problems on the current site to fix

1. Contact page: the call link shows +91 94592 32875 but dials +919876543210.
2. Services page: "Plan my journey" goes to `hello@wanderly.in`.
3. Delhi, Kashmir, Himachal and Rajasthan pages: quote buttons are `mailto:hello@akashtourism.in`. Replace every quote `mailto:` with the enquiry form, with the tour already selected.
4. About page: "Plan your journey" goes to Services. Send it to the enquiry form.
5. Rajasthan page: the H1 word "Rajasthan" is dark on a dark background and cannot be seen. Check every other destination hero.
6. Button shapes, corner radius and heading styles differ between the homepage and tour pages. Use one system.
7. Small grey monospace labels are hard to read. Remove the monospace font.
8. The yellow vertical "Enquire Now" tab covers content on mobile. Remove it.
9. Tour pages have almost no photos: one image for a six-day trip.
10. The Agra page has no packages, itinerary or price.
11. The Rajasthan plan does Jaisalmer to Udaipur by road plus sightseeing on one day. Do not carry this over.
12. The enquiry form asks only name, email and message.
13. Remove the airport transfer service: its page, booking form, FAQs, menu and footer links, sitemap entry, and any mention in Services or blog posts. Delete views, routes and assets only if nothing else uses them. Airport pickup and drop may still appear as an inclusion within a tour.
14. The logo and domain say Akash Journey, the text says Akash Tourism. Use **Akash Journey**, read from config so it can be changed in one place.

## 6. Design direction

**Idea: "the road between places".** The product is a private car, a good driver and a well-planned route, so the route is the visual thread. Not a generic luxury travel template.

**Signature element:** a route line. A thin orange line links stops, with real drive times between them (Delhi, 4 h, Agra, 5 h, Jaipur). Use it in three places only: homepage hero, tour cards (small version) and the tour itinerary. It must carry real information, never decoration.

**Secondary motif:** the arched window shape already on the current Rajasthan page. Use it for at most one image per page.

**Colour tokens**

| Token | Hex | Use |
| --- | --- | --- |
| `--ink` | #132a2e | Text, dark sections, footer logo and headings |
| `--muted` | #4d6064 | Secondary text |
| `--paper` | #ffffff | Page background |
| `--mist` | #eef3f1 | Alternate sections |
| `--line` | #d5dfdc | Borders |
| `--field-border` | #7f9390 | Borders of inputs and outline buttons |
| `--brand` | #e7623a | Route line, icons, large accents. Not behind small white text (3.4:1) |
| `--action` | #b9421d | Buttons and links; white text on it passes AA (5.4:1) |
| `--sun` | #f2b84b | Small highlights on dark areas only |
| `--whatsapp` | #0b7a3b | WhatsApp actions |

**Footer colours** (approved with homepage version 2; used only in the footer)

| Token | Hex | Use |
| --- | --- | --- |
| `--sand` | #f8eedd | Footer background (the only cream on the site) |
| `--brand` | #e7623a | 4px solid top border |
| `--ink` | #132a2e | Logo and column headings |
| `--sand-text` | #5b4f3f | Links and text (6.9:1 on sand) |
| `--action` | #b9421d | Link hover (4.7:1), and the keyboard focus outline in the footer, because the brand orange is under 3:1 on sand |
| `--sand-line` | #e6d6bb | Rule above the copyright |

Move away from the cream background. Let white space and photographs set the mood.

**Type**
- Headings: Anek Latin, 600 to 700, tight line height (1.05 to 1.15). It comes from an Indian type foundry and stays readable at small sizes.
- Body: Mukta, 400, 500 and 600 (600 for labels, buttons and links), 18px, line height 1.6.
- Two families only. Self-host as WOFF2 with `font-display: swap`. No monospace, no italic coloured word inside headings, no letter-spaced uppercase label above every section.
- Sentence case everywhere.

**Layout and components**
- Container 1200px, 12 columns, spacing scale 4, 8, 12, 16, 24, 32, 48, 72, 104.
- One radius for cards and images (12px), one for buttons and inputs (8px).
- One primary button style, one outline style, one text link. One primary action per section.
- Light borders instead of heavy shadows. No glass effects, gradients behind text, floating blobs or number labels such as 01, 02, 03 unless the content is a real sequence.
- Icons: one simple line set, only where they aid scanning. No emoji.
- Motion: a short route line draw in the hero, and gentle hover states. Nothing else. Respect `prefers-reduced-motion`.
- Dark mode: remove the toggle and its styles.

**Photography**
- Prefer people, drivers, cars, roads, hotel rooms and food over empty monuments.
- Use images already in the repository first. List every image still needed in `CONTENT-NEEDED.md` with subject, orientation and size.
- Do not hotlink images or take them from competitors. Never caption a stock photo as our own guest, driver or vehicle.

**Writing**
- Plain, specific and warm. Short sentences. Name places, hours and what happens next.
- Avoid: "curated", "unforgettable", "hidden gems", "seamless", "bespoke", "embark".
- Buttons say what happens: "Get my quote", "Ask on WhatsApp", "See the day-by-day plan".

### Approved homepage design

**Version 2 is the approved homepage design** and replaces version 1 (see `design/README.md`). `design/photos-v2/` holds small crops for that file only and is never used on the site. Durations, prices, routes and FAQs always come from the database, never from the design file. Where this brief still describes version 1 (for example the route line in the hero, or the promise row), version 2 wins on looks; the rules on facts and unconfirmed claims still apply.

The main reference is `design/home.html`, a working page with the exact sizes, colours, spacing and text. `design/home-desktop.png` (1440px) and `design/home-phone.png` (390px) show the same page. Rebuild it with our Blade components, tokens and CSS files. Do not copy its inline styles, and never serve the `design/` folder publicly. Match its layout, spacing, type and section order, and use the same style for every other page. If a file is missing, ask me for it. If the design and this text differ on looks, follow the design. On facts, links, accessibility and form fields, follow this text.

Starting photos, all under the Unsplash License. The files now in `design/photos/` are small previews: fine for local work, but replace them with full-size downloads from these links before launch. List that in `CONTENT-NEEDED.md`. Convert them to WebP in several sizes and record the links there too.

| Use | Shows | Source |
| --- | --- | --- |
| Home hero (`hero.jpg`) | Taj Mahal in morning mist | https://unsplash.com/photos/taj-mahal-monument-emerges-from-morning-mist-fU_RObkfzSs |
| Golden Triangle (`jaipur.jpg`) | Hawa Mahal, Jaipur | https://unsplash.com/photos/men-riding-decorated-horses-past-hawa-mahal-6rDbvXzIVpQ |
| Taj Mahal day trip (`taj-day.jpg`) | Taj Mahal and pool | https://unsplash.com/photos/reflections-of-white-mosque-on-water-DDiLYt_F88w |
| Rajasthan (`jaisalmer.jpg`) | Jaisalmer Fort | https://unsplash.com/photos/a-view-of-a-city-from-a-hill-top-ZITclJkZQc0 |
| Himachal (`manali.jpg`) | Mountains near Manali | https://unsplash.com/photos/snow-capped-mountains-behind-pine-trees-under-a-blue-sky-Tv3Vr1ikRyU |
| What one day looks like (`taj-gate.jpg`) | Taj Mahal through the red arch | https://unsplash.com/photos/woman-in-white-and-pink-dress-standing-on-red-and-white-concrete-building-during-daytime-_Qtgj2nXqyY |

The people in these photos are not our guests or staff. Never say or suggest that they are.

### Visual specification

These values come from the approved homepage. Use them on every page so the whole site looks like one design.

**Type sizes** (phone to desktop)

| Element | Size | Weight and line height |
| --- | --- | --- |
| Home H1 | `clamp(40px, 5.6vw, 72px)` | 700, 1.02 |
| Inner page H1 | `clamp(36px, 4.6vw, 60px)` | 700, 1.05 |
| H2 | `clamp(32px, 3.6vw, 46px)` | 700, 1.1 |
| Smaller H2, for paired sections | `clamp(28px, 3vw, 38px)` | 700, 1.12 |
| Card title | 25px | 600, 1.15 |
| Step, day and list title | 22px | 600, 1.25 |
| FAQ question | 20px | 600, 1.4 |
| Body | 18px | 400, 1.6 |
| Labels and small text | 16px minimum | 400 or 600 |

Headings use letter-spacing `-0.015em` and `text-wrap: balance`.

**Spacing**
- Section padding: `clamp(56px, 7vw, 96px)` top and bottom, 24px at the sides.
- Heading to content 32px. Between cards 24px across and 32px down. Inside cards 14px.
- Buttons: 13px by 26px, 8px radius, weight 600. Inputs: 50px high, 8px radius, border `#7f9390`.

**Section backgrounds**
- Alternate white and `--mist`. Use one or two dark `--ink` sections per page, plus the footer. Never place two dark sections next to each other, and keep a white or mist section above the footer.

**Rhythm:** do not repeat the same layout in neighbouring sections. Follow a card grid with a split text section, a list or a wide photo.

### Layout of each page type

**Inner page hero.** Breadcrumb, H1 on the left, short text and one button on the right, then a wide photo below. The same shape as the homepage hero, with a lower photo: `clamp(240px, 32vw, 460px)`. No text over photos.

**Tours list.** Short hero without a photo. One filter row that wraps on phones. Cards in three columns on desktop, two on tablet, one on phone. End with "Not sure which tour? Tell us your dates" and the form.

**Tour page.**
1. Hero: H1, route in orange (Delhi, Agra, Jaipur), days, from-price and "Get my quote".
2. Gallery: one large photo with two stacked beside it on desktop; a swipe row on phones.
3. Dark route strip with drive times.
4. Two columns: content 8 of 12, sticky quote card 4 of 12 with price, what it covers, quote and WhatsApp buttons. One column on phones, using the bottom bar.
5. Day-by-day plan with a vertical orange line. Each day: number, title, short text, then drive time, meals and overnight city on one line. A photo on every second day.
6. Included and not included side by side, with tick and cross icons plus words.
7. Price table, hotels, FAQs, form, related tours.

**Destination page.** Hero, a two-column introduction with best time and days needed, a photo grid of four to six real sights with one line each, matching tour cards, FAQs, closing section.

**About.** Hero, story beside a photo, how drivers and guides are chosen, team, address and registration. Hide missing parts.

**Contact and Get a quote.** Form on the right, contact details on the left, as in the homepage form section. No hero photo. The form is visible without scrolling on desktop.

**Blog list.** One large first post, then a two-column list. **Blog post.** 720px text column, 20px body text, wide photos, one tour card inside the text.

**Thank you.** Clear confirmation, what happens next in three steps, WhatsApp button, two tour cards.

**404.** Short message, search or tours link, three popular tours.

**Emails.** White background, brand name, one column, the same button colour, a copy of the guest's answers.

**Things that make a site look cheap. Never do these:**
- Pop-ups on arrival, countdown timers, "only 2 left", fake discounts or crossed-out prices
- Sliding hero banners, autoplay sound, bouncing icons, several floating buttons
- More than one accent colour for buttons, or centred long paragraphs
- Badge or partner logos without a link that proves them
- Different photo styles, heavy filters or text inside photos

### Professional finish

The site must stand beside Audley Travel and Intrepid without looking unfinished. Match their level of care, not their layouts. Judge every page against this list.

**Consistency**
- The same container width, grid, section spacing, button, radius and card style on every page.
- Card photos in a row share one ratio (4:3 for tours, 3:4 for destinations), and card titles, prices and links line up even when text length differs.
- Left-aligned text by default. Body text lines stay between 45 and 75 characters.

**Photos**
- Sharp, well lit and similar in colour tone. At least 1920px wide for heroes and 1200px for galleries, before optimising.
- Set a focal point so faces and monuments are not cropped badly on mobile.
- No stretched, blurred, watermarked or repeated photos. The same photo must not appear twice on one page.
- Text over a photo needs a dark area behind it that passes contrast on every screen size.

**Every state is designed**
- Buttons and links: normal, hover, focus, active, disabled.
- Forms: empty, filled, error, sending, sent. The submit button shows progress and cannot be pressed twice.
- Lists: no results. Images: a plain colour while loading. Long names and missing prices must not break a card.

**Details people notice**
- Prices, dates and durations use one format everywhere: "6 days / 5 nights", "from US$1,200 per person" (format examples only).
- Favicon, touch icon, social share image, branded 404 page and branded emails.
- No lorem ipsum, dead links, "coming soon" pages, spelling mistakes or console errors.
- Logo sharp at every size; use SVG if the source file exists, otherwise add it to `CONTENT-NEEDED.md`.

**Design review before each stop**
1. Take screenshots at 390, 768 and 1440px and look at them critically.
2. Name the three weakest things on each page and fix them.
3. Compare spacing, hierarchy and photo quality with the reference sites in section 4.
4. Show me the screenshots with a short note on what is still weak. Say plainly if missing photos or facts are the reason.

### CSS approach
Use plain, modern CSS. Do not add Bootstrap, Tailwind, Sass, a UI kit or an animation library. The site already uses its own CSS variables and class names, so build on that. If Phase 0 shows Tailwind or another library is already used widely in the views, tell me before choosing.

Files in `resources/css/`:

```
app.css            imports the files below, in this order
tokens.css         colours, fonts, spacing, radius
base.css           reset, body, headings, links, focus style
layout.css         container, grid, section spacing, header, footer
components/        one file each: button, card, form, accordion, route-line, mobile-bar
pages/             only styles that one page truly needs
```

`app.css` sets the order once: `@layer reset, base, layout, components, pages;`

Rules:
- Load through Vite (`@vite`) if the project has it, so CSS is minified and versioned. If it does not, tell me in Phase 0 and propose the simplest option.
- Use tokens for every colour, font size, space and radius. Hex codes appear only in `tokens.css`.
- Component class names: `.tour-card`, `.tour-card__title`, `.tour-card--compact`. Match each reusable component to one Blade component, such as `<x-tour-card>`.
- Mobile first, with `min-width` breakpoints at 640, 768, 1024 and 1280px. Use grid, flexbox and `clamp()` for fluid type.
- No inline styles, no `<style>` blocks in Blade, no IDs as selectors, no `!important` except in a reduced-motion or utility rule. Keep nesting to two levels.
- Move old styles across page by page. Delete an old rule only after searching the views to confirm nothing uses it. No old stylesheet should be loaded at the end of Phase 4.
- Target under 40 KB of minified CSS before compression, and report the real size.
- JavaScript: small plain modules for the menu, gallery and form steps. Use `<details>` for accordions.

## 7. Site structure

Header: Tours, Destinations, About, Reviews (only if reviews exist), Contact, and a "Get a quote" button. Privacy goes in the footer.

Mobile: a sticky bottom bar with Call, WhatsApp and Get a quote. It must not cover form buttons or the footer, and must respect safe-area insets. Do not also show a floating WhatsApp bubble on mobile.

| Page | URL |
| --- | --- |
| Home | `/` |
| All tours, with filters | `/tours` |
| Golden Triangle, 5N/6D | `/tours/golden-triangle-tour` |
| Same-day Agra from Delhi | `/tours/taj-mahal-day-trip-from-delhi` |
| Rajasthan, 9N/10D | `/tours/rajasthan-private-tour` |
| Golden Triangle with Ranthambore | `/tours/golden-triangle-ranthambore` |
| Golden Triangle with Varanasi | `/tours/golden-triangle-varanasi` |
| Himachal | `/tours/himachal-tour-package` |
| Kashmir | `/tours/kashmir-tour-package` |
| Destinations (keep these URLs) | `/delhi`, `/agra`, `/jammu-kashmir`, `/himachal-pradesh`, `/rajasthan-tour` |
| Airport transfer (remove) | `/airport-pickup-drop-service`: 301 redirect to `/tours` |
| Existing pages (keep) | `/services`, `/about`, `/contact`, `/blog`, `/blog/{slug}`, `/privacy` |
| Quote form and thank you | `/get-a-quote`, `/thank-you` |
| Booking and cancellation terms | `/booking-terms`; unpublished until I supply terms |

Destination pages describe the place and list matching tours. Tour pages sell one trip.

### Full structure

**Page tree**

```
Home
├── Tours
│   ├── Golden Triangle
│   ├── Same-day Agra from Delhi
│   ├── Rajasthan
│   ├── Golden Triangle with Ranthambore
│   ├── Golden Triangle with Varanasi
│   ├── Himachal
│   └── Kashmir
├── Destinations: Delhi, Agra, Rajasthan, Himachal Pradesh, Jammu & Kashmir
├── Services
├── About
├── Reviews          (only when real reviews exist)
├── Blog > posts
├── Contact
├── Get a quote > Thank you
└── Privacy, Booking terms, 404 and 500 pages
```

**Menus**
- Header: Tours opens a dropdown of published tours plus "All tours"; Destinations opens a dropdown of the five places. Dropdowns work by click, keyboard and touch. On mobile they become an accordion menu.
- Footer (version 2), five columns: brand line; Tours; Destinations; Company (About, Services, Blog, Reviews, Contact, Privacy, Booking terms when published); Contact us. Then the copyright under a thin rule. Colours: see "Footer colours".
- Menus are built from published records, so a draft tour never appears.

**Links between pages**

| From | Must link to |
| --- | --- |
| Home | Main tours, all destinations, quote form |
| Destination | Every tour that visits it, related posts |
| Tour | Its destinations, two related tours, quote form with the tour selected |
| Blog post | One matching tour and one destination |
| Services | Tours list and quote form |
| 404 | Home, tours list, contact |

Every published page is reachable within three clicks from Home, and no page is without an incoming link.

**HTML of every page**
- One layout: skip link, `<header>`, `<nav>`, breadcrumb (all pages except Home), one `<main>`, `<footer>`.
- One H1, then H2 for sections and H3 inside them, with no skipped levels.
- Each `<section>` has a heading. Use `<article>` for tour cards and posts, `<ol>` for the itinerary, `<table>` for prices, `<address>` for contact details.

**Laravel folders** (adapt to the existing project; do not rename working files only for style)

```
app/
  Http/Controllers/    Home, Tour, Destination, Page, Blog, Lead
  Http/Requests/       StoreLeadRequest
  Models/              Tour, TourDay, TourPrice, Destination, Faq, Lead
  Mail/                LeadReceived, LeadConfirmation
config/site.php
resources/views/
  layouts/app.blade.php
  components/          see "Reusable components" below
  pages/               home, about, services, contact, quote, thank-you, terms, privacy
  tours/               index, show
  destinations/        show
  blog/                index, show
  errors/              404, 500
routes/web.php         every route named; views use route(), never typed URLs
```

One `tours/show` view serves all tours and one `destinations/show` view serves all destinations. Do not make a separate Blade file for each tour. Controllers stay thin and views contain no database queries.

### Reusable components

If the same block appears on two or more pages, build it once as a Blade component and reuse it. Never copy and paste the markup.

| Component | Used on |
| --- | --- |
| `<x-page-hero>` | All inner pages |
| `<x-breadcrumb>` | All pages except Home |
| `<x-button>` | Everywhere |
| `<x-tour-card>` | Home, tours list, destinations, related tours, blog |
| `<x-destination-card>` | Home, tour pages |
| `<x-route-line>` | Home hero, tour card, tour page |
| `<x-lead-form>` | Home, tour pages, contact, get a quote |
| `<x-faq>` | Home, tour pages, destinations |
| `<x-review-card>` | Home, tour pages, reviews |
| `<x-cta-band>` | End of destination, services, about and blog pages |
| `<x-mobile-bar>`, `<x-seo>` | Main layout |

Rules:
- Pass differences in as props or slots, for example `<x-tour-card :tour="$tour" compact />`. Do not make a second copy for a small change.
- A component receives its data. It does not run database queries.
- Each component has one CSS file and looks right wherever it is placed. Outer spacing belongs to the page section, not the component.
- Keep a block that is used on only one page inside that page. If a component needs more than about six props, split it.
- Before creating a component, check whether an existing one already does the job.

## 8. Page specifications

### Home
1. **Hero.** H1: "Discover North India at Your Own Pace, with Journeys Made Just for You." One line of support text. Primary "Get my quote", secondary "See tours". Large photo with the Delhi, Agra, Jaipur route line. The offer must be readable without scrolling on a 390 x 844 phone.
2. **Promise row.** Three or four short facts I have confirmed. Hide any that are unconfirmed.
3. **Popular tours.** Three or four tour cards.
4. **Two paths.** "Visiting India from abroad" and "Travelling within India".
5. **How it works.** Tell us your dates; get a plan and price; adjust it; travel. A true sequence, so numbers are fine here.
6. **What a day looks like.** One real tour day by time, with photos: pickup, drive, guide, lunch, hotel. Label it as an example.
7. **Your contact person.** Name, photo, WhatsApp. Hidden until supplied.
8. **Reviews.** Real, linked, with country. Hidden until supplied.
9. **Before you book.** Six FAQs: safety, visa, payment, cancellation, food and water, changing the plan.
10. **Short enquiry form,** then footer.

### Tour card
Photo, tour name, "6 days, private, from {price} per person", mini route line, "Best for ...", link. With no confirmed price show "Price on request". The whole card is clickable with one accessible link.

### Tour page
1. Breadcrumb, H1, one-line summary, from-price with its basis ("per person, two people sharing, 3-star hotels")
2. Quick facts: days, start and end, private, pace, best months, best for
3. Photo gallery (one large, up to four small; swipe on mobile)
4. Desktop: sticky quote card on the right. Mobile: sticky bottom bar
5. Highlights: four to six, specific
6. Route line with drive times
7. Day-by-day accordion: title, plan, drive hours, meals, overnight city. First day open. All text present in the HTML
8. Included and not included, side by side
9. Price table by hotel level and group size, only if confirmed
10. Hotels by level: style and city, names only if confirmed
11. Ways to change this trip: add Ranthambore, Varanasi, extra night
12. Reviews for this tour, if any
13. Payment and cancellation summary, if confirmed
14. Tour FAQs
15. Enquiry form with this tour selected, then two related tours

### Tours list
Filters for length, region and interest that work through query strings without JavaScript. Show the result count and a helpful empty state.

### About
The story, real team, how drivers and guides are chosen, office address and registration. Hide missing parts.

### Contact and Get a quote
Form first, with phone, WhatsApp and email beside it. State the reply time only after I confirm it.

### Blog
Readable article width, author, updated date, contents list, proper H2 and H3 headings, one related tour in the text and one at the end. Do not delete existing posts.

## 9. Draft itineraries

Use as first drafts and list them in `CONTENT-NEEDED.md` for owner approval.

**Golden Triangle, 5N/6D**
- Day 1: arrive in Delhi, airport pickup, hotel
- Day 2: Old and New Delhi
- Day 3: drive to Agra (about 4 h), Agra Fort, Taj view from Mehtab Bagh at sunset
- Day 4: Taj Mahal at sunrise, drive to Jaipur (about 5 h) with a stop at Fatehpur Sikri
- Day 5: Amber Fort, City Palace, Hawa Mahal, bazaars
- Day 6: drive to Delhi (about 5 to 6 h), airport drop

Show this note on every tour with Agra: the Taj Mahal is closed on Fridays, so the plan is arranged around it.

**Rajasthan, 9N/10D**
- Day 1 Delhi to Jaipur; Day 2 Jaipur; Day 3 to Jodhpur; Day 4 Jodhpur; Day 5 to Jaisalmer; Day 6 Jaisalmer and desert camp; Day 7 long drive to Udaipur with stops, no sightseeing; Day 8 Udaipur; Day 9 Udaipur, easy day; Day 10 depart from Udaipur

For the other tours, propose a realistic plan with drive hours and mark it as a draft.

## 10. Enquiries and data

**Contact details:** `config/site.php` holds the name, email (`info@akashjourney.com`), phone (`+919459232875`), WhatsApp (`919459232875`) and address. No contact detail may be hard-coded in Blade.

**Main enquiry form, two short steps:**
1. Trip: tour or destination, travel month or exact dates, "dates are flexible", adults, children, hotel level
2. You: name, email, country, phone or WhatsApp with country code (optional), message, privacy consent

It must work as a normal single-page form without JavaScript.

**`leads` table:** type (tour, contact), name, email, phone, country, tour_id nullable, travel_date nullable, travel_month nullable, flexible_dates, adults, children, hotel_level, message, page_url, referrer, utm_source, utm_medium, utm_campaign, utm_term, utm_content, gclid, consent_at, status (new, contacted, quoted, won, lost), timestamps.

**Behaviour**
- Validate in Form Request classes. Clear errors beside each field; keep typed values.
- Save the lead first, then queue the team email and the guest confirmation. A mail failure must never lose a lead or show an error page. Tell me what queue setup the server needs.
- Redirect to `/thank-you` with next steps and a prefilled WhatsApp link.
- Honeypot field, rate limiting and CSRF. Turnstile only if I supply keys.
- Never put personal data in URLs or log it.
- WhatsApp links include a short prefilled message naming the current tour.

**Tours:** `tours`, `tour_days`, `tour_prices`, `destinations`, `destination_tour` and `faqs` tables with models and seeders, plus `published_at` so drafts stay hidden. If the project has no database, tell me in Phase 0 and propose the simplest option.

**Admin:** in Phase 0, recommend the simplest secure way to view leads and edit tours with the installed versions. Build it only after I agree. Any admin route needs authentication.

## 11. SEO

- Unique title and description for each page. Example: "Golden Triangle Tour, 6 Days: Private Car and Guide | Akash Journey".
- One H1 per page, canonical URLs, Open Graph images, breadcrumbs.
- JSON-LD: Organization, BreadcrumbList, TouristTrip for tours, BlogPosting for posts. No review or rating markup without real, visible reviews.
- Generate `sitemap.xml` from published pages only. Keep `robots.txt` open.
- Fire analytics events `enquiry_submitted`, `whatsapp_click` and `call_click`. Read the GA4 ID from config and load nothing if it is empty. Load analytics only after consent.

## 12. Quality targets

- Mobile Lighthouse on home and one tour page: performance 85+, accessibility 95+, SEO 95+. Report the real scores and never claim a score you did not measure.
- LCP under 2.5 s and CLS under 0.1 in Lighthouse mobile.
- Images: WebP or AVIF, `srcset`, width and height set, lazy loading below the fold only. Hero image preloaded.
- WCAG 2.2 AA: contrast, visible focus, full keyboard use, labelled fields, touch targets at least 44px.
- Works at 360, 390, 768, 1024 and 1440px with no sideways scroll.

## 13. Tests and definition of done

Write feature tests for: every public URL returns 200; each form saves a lead; invalid input shows errors; a mail failure still saves the lead; draft tours return 404; old URLs redirect.

Before you say the work is finished:
- [ ] No match for `wanderly`, `akashtourism.in` or `9876543210` in views, config or seeders
- [ ] No link to the airport transfer page remains, and its old URL redirects to `/tours`
- [ ] Every page in the page tree exists, or is listed as unpublished with the reason
- [ ] No broken internal links and no page without an incoming link
- [ ] Each page has one H1, correct heading order and a breadcrumb (except Home)
- [ ] No block of markup is repeated across pages; shared blocks are components
- [ ] No CSS library was added, no hex codes outside `tokens.css`, and no unused old stylesheet is loaded
- [ ] No quote button uses `mailto:`
- [ ] Every button on every page goes to the right place
- [ ] Every hero heading is readable on its background
- [ ] The homepage matches the approved design on desktop and phone
- [ ] Every page follows the "Visual specification" and its page layout
- [ ] Every page passes the "Professional finish" list
- [ ] No invented claims; missing facts are in `CONTENT-NEEDED.md`
- [ ] Screenshots reviewed at 390px and 1440px for each page type, if browser tools are available. If not, say so
- [ ] Tests pass, and you show me the output
- [ ] A short `DEPLOY.md` covers environment variables, migrations, seeding, queue and cache commands

Start with the phase I name in my message. If I name none, check the git log and ask me which phase is next. Stop at the end of each phase.
