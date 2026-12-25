# Deploying the redesign

Short checklist for putting the `redesign` branch live. Nothing here has been run on the live server yet.

## 1. Environment variables

Add these to the live `.env` (see `.env.example` for comments). The `SITE_*` defaults already match the live details, so only set them if something changes.

| Variable | Live value |
| --- | --- |
| `APP_NAME` | `"Akash Journey"` |
| `APP_ENV` | `production` (hides every `[CONFIRM: ...]` note and unconfirmed FAQ) |
| `APP_DEBUG` | `false` |
| `MAIL_FROM_ADDRESS` | an address on akashjourney.com |
| `LEADS_NOTIFY_EMAIL` | the inbox that receives enquiries |
| `LEADS_MAIL_MODE` | `sync` (no worker needed) or `queue` (see step 4) |
| `GA4_ID` | leave empty until Phase 4 adds analytics |

## 2. Back up, then migrate

Take a database backup first. Then:

```
php artisan down
php artisan migrate --force
```

Never run `migrate:fresh`, `migrate:reset`, `db:wipe` or `migrate:rollback` on the live database: they delete data.

## 3. Seed the content

```
php artisan db:seed --force
```

Safe to run more than once: it adds rows that are missing and fills empty fields. A tour whose `itinerary_is_draft` is still true is refreshed from the seeder (its text and day-by-day plan), so edit a tour only after setting that flag to false; from then on the seeder never touches it. Photos are filled only where none are set, prices are added only to a tour with none, and nothing is deleted or published. It adds 5 destinations, the FAQs and 7 tours. **All tours start as drafts** and stay hidden until `published_at` is set, after their details are confirmed (see `CONTENT-NEEDED.md`).

## 4. Email: queue mode only

With `LEADS_MAIL_MODE=sync`, skip this step.

With `queue`, set `QUEUE_CONNECTION=database` and keep a worker running, for example with Supervisor:

```
php artisan queue:work --tries=3 --max-time=3600
```

On shared hosting without Supervisor, run it from cron every minute instead:

```
* * * * * cd /path/to/site && php artisan queue:work --stop-when-empty --tries=3 >> /dev/null 2>&1
```

After every deploy, run `php artisan queue:restart` so the worker picks up the new code.

## 5. Caches and going live

`public/build` is committed, so no `npm` step is needed on the server.

```
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan up
```

After changing `.env`, run `php artisan config:cache` again.

## 6. Check

- Send a test enquiry from `/get-a-quote`. Both emails should arrive, and the enquiry should be saved in the `leads` table even if mail fails.
- `/_preview/components` must return 404 (it exists only in local and testing).
- Old URLs still load.
