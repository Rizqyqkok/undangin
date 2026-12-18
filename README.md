# Undangin — self-service online wedding & event invitations

Clients pick a template, fill in their event data, add a guest list, pay, and get a shareable link. No admin needed.

| Area | Stack |
| --- | --- |
| Backend, client dashboard, editor | Laravel 12, Livewire 3, Tailwind 3, MySQL/MariaDB, database queue |
| Admin panel | Filament 3 (`/admin`) |
| Public invitation pages | Server-rendered Blade components, Alpine.js, GSAP + ScrollTrigger (lazy-loaded via Vite code splitting) |
| Storage | Laravel Filesystem (`MEDIA_DISK=public`, switchable to `s3` / `r2`) |
| Payments | Midtrans Snap (sandbox), plus a signed local simulator for offline development |

> **Why Laravel 12 instead of 11?** As of Dec 2026, Packagist blocks every `laravel/framework` 11.x release because of
> unpatched security advisories (Laravel 11 no longer gets security fixes). Laravel 12 has the same application
> skeleton and APIs as 11 (`bootstrap/app.php`, no Kernel, same Livewire/Filament support), so nothing in the
> architecture changes.

---

## 1. Setup

Requirements: PHP 8.2+ with the extensions `gd` (WebP), `intl`, `zip`, `pdo_mysql`, `fileinfo`, `mbstring`, `bcmath`, `exif`; Composer 2; Node 20+; MySQL 8 or MariaDB 10.6+.

```bash
composer install
cp .env.example .env          # then edit DB_* and MIDTRANS_* values
php artisan key:generate
php artisan storage:link
php artisan migrate --seed    # 3 templates, 2 plans, 2 vouchers, 1 demo invitation, admin and client users
npm install
npm run build                 # or: npm run dev
```

Run the app (three processes):

```bash
php artisan serve             # http://127.0.0.1:8000
php artisan queue:work        # image → WebP conversion (database queue driver)
php artisan schedule:work     # expires unpaid orders every 15 minutes
```

### Seeded accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin (Filament `/admin`) | `admin@undangin.test` | `password` |
| Client | `client@undangin.test` | `password` |

Demo invitation: `http://127.0.0.1:8000/rina-dimas`. The seeder prints a personalised `?to=` guest link.

Vouchers: `HEMAT20` (20%, max Rp50.000) and `DISKON50K` (Rp50.000 off, Premium only).

### Midtrans

* **Sandbox:** set `MIDTRANS_SERVER_KEY` / `MIDTRANS_CLIENT_KEY` from https://dashboard.sandbox.midtrans.com (Settings → Access Keys), set `MIDTRANS_SIMULATOR=false`, and set the *Payment Notification URL* to `https://<your-host>/webhooks/midtrans`. For local work, expose it with a tunnel such as `cloudflared tunnel --url http://127.0.0.1:8000`. Snap offers QRIS, VA (BCA/BNI/BRI/Permata/Mandiri) and GoPay/ShopeePay.
* **Offline (default in `.env.example`):** `MIDTRANS_SIMULATOR=true` replaces the Snap popup with `/payment/simulator/{order}`. It builds Midtrans-shaped notifications signed with your server key (`SHA512(order_id+status_code+gross_amount+server_key)`) and the browser POSTs them to the real `/webhooks/midtrans` endpoint, so signature verification and idempotency are tested end to end. The simulator is disabled automatically when `APP_ENV=production`.

### Tests

```bash
php artisan test   # uses the `undangin_test` database (see phpunit.xml)
```

The tests cover webhook signature rejection, idempotency (duplicate and late `expire` notifications after payment), amount-mismatch rejection, plan activation, voucher usage, schema validation (unknown keys stripped, strict mode on publish), owner-only signed preview, policies, wish rate limiting, OG and noindex tags, and cache headers.

---

## 2. Main flow

1. **Template catalog** (`/templates`): grid with a category filter. "Pratinjau" opens a live preview rendered with the template's dummy data, with a 375px phone / desktop toggle.
2. **Editor wizard** (`/invitations/{ulid}/edit`, Livewire) has 7 steps: couple/host, parents, events (akad/resepsi with date, time, timezone, venue, map link), gallery (uploads are converted to WebP on the queue), music (MP3), digital envelope (bank accounts, QRIS, gift address), and section toggles plus template switching.
   * Every change autosaves the draft (debounced `wire:model.live`) after validating it against the template schema.
   * The right-hand iframe loads `/preview/{ulid}` (signed URL, owner only). It renders **the same Blade component** as the public page and reloads, debounced, after every save. Scroll position and the opened cover are kept between reloads.
3. **Guests** (`/invitations/{ulid}/guests`): add manually or import CSV (template download, `,` or `;` delimiter, header detection, de-duplication, plan limit). Each guest gets an unguessable token (20 random base62 chars). Also: categories, an editable WhatsApp message with `{nama}` and `{link}`, a wa.me button per guest, and bulk copy of links or full messages.
4. **Payment** (`/invitations/{ulid}/checkout`): Basic/Premium plans with feature limits and an active period, vouchers, and Midtrans Snap. Order status moves `pending → paid` or `expired`/`failed`. Paid orders activate the plan automatically (renewals extend the active period).
5. **Publish** (`/invitations/{ulid}/publish`): custom slug with a real-time availability check (format, reserved words, uniqueness), publish/unpublish, QR code (SVG, downloadable), copy link, and an Open Graph share preview.
6. **Public page** (`/{slug}?to={guest-token}`): mobile-first. Includes a cover with "Buka Undangan" (music starts on that tap), countdown, RSVP, guestbook with rate limiting and a honeypot, Add to Calendar (Google + `.ics`), lazy images with intrinsic sizes, and `prefers-reduced-motion` support.
7. **Dashboard** (`/dashboard`): invitation list with payment status and stats. Per invitation: views, opened/sent guests, RSVP breakdown and pax total, wish moderation (hide/show/delete), and RSVP CSV export.
8. **Admin** (`/admin`, Filament): CRUD for templates (with "sync from folders"), plans, vouchers, and users (including suspend). Also orders (detail with webhook log, manual "mark paid"), the webhook log, and invitations (takedown/restore/extend). The dashboard shows stats and a 12-month revenue chart; the revenue report has a date filter, per-plan and per-voucher breakdowns, and CSV export.

---

## 3. Architecture

### Templates are self-contained folders

```
resources/views/components/invitation/
├── _base-schema.json          # shared field + section schema
├── sakura/
│   ├── index.blade.php        # <x-invitation.sakura :inv :ctx />  (anonymous Blade component)
│   ├── manifest.json          # name, category, premium flag, schema (extends base), sample_data
│   ├── theme.css              # CSS variables + decorations, inlined in <head> (no extra request)
│   ├── animations.js          # optional GSAP module, lazy-loaded via import.meta.glob
│   └── thumbnail.svg          # catalog thumbnail (svg/webp/png/jpg)
├── keraton/ …
└── minimalis/ …
```

To **add a template**, create a folder with these files and run `php artisan templates:sync` (or click "Sinkronkan dari folder" in Filament). No controller, route, or migration changes are needed: the `templates.component` key maps directly to the Blade component, and `resources/js/invitation.js` discovers `animations.js` modules with `import.meta.glob`, so Vite emits each one as a separate chunk.

Shared building blocks (`resources/views/components/inv/*`: cover, couple, countdown, events, gallery, rsvp, wishes, envelope, music, closing) let templates focus on layout and style.

### Data stored as JSON, validated by a per-template schema

`invitations.data` is JSON. `App\Support\SchemaValidator` turns `templates.schema` into Laravel rules:

```json
"couple.groom.name": {"type": "string", "max": 100, "required": "type=wedding"},
"events":            {"type": "list", "min": 1, "max": 5, "required": true},
"events.*.date":     {"type": "date", "required": true},
"envelope.qris":     {"type": "media", "collection": "qris"}
```

Supported types are `string`, `text`, `enum`, `date`, `time`, `url`, `list`, `bool`, `integer`, and `media` (which must belong to the same invitation). Drafts are validated leniently on every autosave. Publishing uses strict mode, which applies the `required` rules. Unknown keys are always stripped.

### Public page performance and caching

* Plain CSS (~3 KB gzip) plus the template's inlined `theme.css`; Alpine (~22 KB gzip) is the only eagerly loaded JS.
* GSAP (~45 KB gzip) and the template module load **only** when the user hasn't requested reduced motion, and only after the page is idle or the cover is opened. This keeps them off the critical path (TBT). Animations use only `transform`/`opacity`, so CLS stays 0.
* The cover is a fixed overlay that slides away with a transform, not a layout change. Images carry `width`/`height` and `loading="lazy"`.
* **Progressive enhancement:** without JS the cover is a normal first section, every section is readable, and the "Buka Undangan" link jumps to `#main`. RSVP and wishes fall back to `/{slug}/respond`, a classic form page with session CSRF.
* **Cloudflare-friendly:** `/{slug}`, `/{slug}/wishes`, `.ics`, template previews and thumbnails run **without the session middleware**. They send no cookies and no CSRF token in the HTML, plus `Cache-Control: public, max-age=60, s-maxage=300, stale-while-revalidate=600` and an `ETag`. Forms fetch a fresh token from `/csrf-token` (no-store) right before submitting. Views are counted with a `sendBeacon` to `/{slug}/view`, so edge caching doesn't hide traffic. Every invitation response sends `X-Robots-Tag: noindex` and `<meta name="robots" content="noindex, nofollow">`.
* Suggested Cloudflare rules: cache everything for `/*` paths without the `undangin_session` cookie, *bypass* for `/admin*`, `/dashboard*`, `/invitations*`, `/preview*`, `/livewire*`, `/webhooks*`. `/build/*` is fingerprinted, so it can be cached for a year.

### Security

* All primary keys are **ULIDs**. Public URLs use slugs and guest tokens, so no sequential IDs are exposed.
* Policies (`InvitationPolicy`, `OrderPolicy`, `WishPolicy`, `GuestPolicy`) are checked in every Livewire component and controller. Livewire model properties are `#[Locked]`.
* CSRF applies to all forms. Exempt are only `/webhooks/midtrans` (verified by SHA-512 signature + exact amount match) and the analytics beacon.
* Webhook handling is idempotent: there is a unique key per (order, transaction, status, fraud status), the order row is locked during the transition, and a paid order never regresses.
* Uploads are validated by extension, MIME type, size, and image dimensions; images are re-encoded to WebP. MP3 files are capped at 10 MB and CSV at 1 MB. CSV exports are protected against formula injection.
* Rate limits: wishes 3/min and 20/day per IP per invitation; RSVP 5/min; webhook 120/min.
* Signed, expiring preview URLs combined with an owner policy. `X-Frame-Options: SAMEORIGIN` applies to app pages.

### Storage: switching to S3 / Cloudflare R2

```bash
composer require league/flysystem-aws-s3-v3 "^3.0"
# .env
MEDIA_DISK=r2
R2_ACCESS_KEY_ID=…  R2_SECRET_ACCESS_KEY=…  R2_BUCKET=…
R2_ENDPOINT=https://<account>.r2.cloudflarestorage.com
R2_PUBLIC_URL=https://media.example.com
```

---

## 4. Useful commands

| Command | Purpose |
| --- | --- |
| `php artisan templates:sync` | Register or refresh templates from their folders |
| `php artisan orders:expire` | Expire unpaid orders past `expires_at` (scheduled every 15 min) |
| `php artisan queue:work` | Process image conversions |
| `php artisan test` | Run the feature tests |
