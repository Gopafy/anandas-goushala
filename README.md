# Ananda's Goushala

Laravel 13 / PHP 8.3 website for a goushala (cow shelter): donations with 80G receipts, pooja bookings,
gallery, articles, contact enquiries and an admin panel. Planning docs live in [`Docs/`](Docs).

## Stack
Laravel 13, Blade, Tailwind 4, Alpine, GSAP, Swiper, Lenis (Vite 8). PDFs via dompdf. Payments via Razorpay
or a manual UPI/bank flow with screenshot proof (`PAYMENT_FLOW`).

## Local setup
```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed       # prints a generated admin password once (or set ADMIN_SEED_PASSWORD)
php artisan storage:link
npm install --ignore-scripts && npm run dev
php artisan serve
php artisan test                 # always runs on an in-memory DB, never your real one
```

## Architecture
- `app/Http/Controllers/Public` / `Admin` — thin controllers; business rules in `app/Services`
  (`DonationService`, `PoojaService`, `RazorpayService`, `ReceiptService`, ...).
- Admin auth uses Laravel's session guard (`AdminAuthenticated`, `SuperAdminAuthenticated`); the user and role are
  reloaded from the database on every request, so removed or demoted admins lose access immediately.
- Rich article HTML is sanitised by `App\Support\HtmlSanitizer` on save and on render.
- `SecurityHeaders` middleware sends a Content-Security-Policy and standard headers; login, OTP and public forms
  are rate limited. Passwords need 12+ characters (mixed case, letters, numbers).

## Files and privacy
- Payment proofs and receipts (contain PAN) are on the **private** `local` disk and only served to logged-in admins
  (`/admin/donations/{id}/screenshot`). Public media (articles, gallery, poojas) use the `public` disk and are also
  served by a `/storage/*` fallback route when the storage link is missing.
- PAN numbers are encrypted at rest (`App\Casts\SafeEncrypted`; the migration encrypts existing rows).
- Gallery photos are always compressed **WebP** (max 1920 px, quality 78, plus 720 px thumbnails): bundled ones live in `public/assets/gallery`, admin uploads are converted automatically (`App\Support\ImageWebp`), and `php artisan gallery:import <folder>` converts a folder of photos.
- Only donors who tick "show my name" appear in the website's recent contributions.

## Payments
- Razorpay orders are created server-side; the redirect callback verifies the signature and is idempotent.
- Configure a webhook (`POST /razorpay/webhook`, events `payment.captured`, `order.paid`, `payment.failed`) with
  `RAZORPAY_WEBHOOK_SECRET` so payments are recorded even if the donor closes the browser.
- Receipt numbers (`AG-YYYY-00001`) are allocated inside a locked transaction with a unique index.
- Abandoned gateway checkouts are marked failed after 24h (`payments:expire-pending`, scheduled daily).

## Operations
| Command | Purpose |
|---|---|
| `php artisan app:preflight` | Fails on unsafe production config (debug on, no HTTPS, default admin passwords, missing Razorpay secrets) |
| `php artisan backup:run` | Zips DB dump + all uploads into `storage/backups` (weekly via scheduler); copy it off the server |
| `php artisan files:privatize` | One-off: move legacy payment proofs/receipts from the public disk to private storage |
| `php artisan payments:expire-pending` | Mark abandoned Razorpay checkouts as failed |

Scheduled tasks need the standard cron: `* * * * * php /path/to/artisan schedule:run`.

## Deploying
Only code is deployed through git. Uploaded files and database content live on the server and are **not** in git, so
make real content in the live admin. After deploying: `php artisan migrate --force`, `php artisan app:preflight`,
`php artisan config:cache route:cache view:cache`. CI (`.github/workflows/ci.yml`) runs Pint, tests and dependency audits.

## Production checklist
`APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, working `MAIL_*`, `RAZORPAY_*` secrets,
change/rotate any seeded admin password, then run `php artisan app:preflight`.
