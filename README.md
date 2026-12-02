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
php artisan test
```

## Architecture
- `app/Http/Controllers/Public` / `Admin` — thin controllers; business rules in `app/Services`.
- Admin auth is session based (`AdminAuthenticated`, `SuperAdminAuthenticated`); the user is re-read from the
  database on every request so removed or demoted admins lose access immediately.
- Rich article HTML is sanitised by `App\Support\HtmlSanitizer` on save and on render.
- `SecurityHeaders` middleware adds standard headers; login, OTP and public forms are rate limited.

## Files and privacy
- Payment proofs and receipts (contain PAN) are on the **private** `local` disk and are only served to logged-in
  admins (`/admin/donations/{id}/screenshot`). Public media (articles, gallery, poojas) use the `public` disk.
- Only donors who tick "show my name" appear in the website's recent contributions.

## Payments
- Razorpay orders are created server-side; the redirect callback verifies the signature and is idempotent.
- Configure a webhook (`POST /razorpay/webhook`, events `payment.captured`, `order.paid`) with
  `RAZORPAY_WEBHOOK_SECRET` so payments are recorded even if the donor closes the browser.
- Receipt numbers (`AG-YYYY-00001`) are allocated inside a locked transaction with a unique index.

## Production checklist
`APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, working `MAIL_*`, `RAZORPAY_*` secrets,
change/rotate any seeded admin password, `php artisan config:cache route:cache`.
