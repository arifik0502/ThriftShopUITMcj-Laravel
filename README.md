# ThriftShop UiTMCJ — Laravel Conversion

This is a Laravel 11 rewrite of [`arifik0502/ThriftShopUITMcj`](https://github.com/arifik0502/ThriftShopUITMcj),
a 24-file procedural PHP student marketplace app (mysqli + raw HTML). Every
page, form, and AJAX endpoint from the original has a corresponding
controller/route/view here, restructured into Laravel's MVC conventions.

This file explains **what changed and why** — read it before assuming a
behavioural difference is a mistake; several are intentional fixes.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` — point at a fresh MySQL/MariaDB database (any name; `thriftshop_db` by default).
- `MAIL_USERNAME` / `MAIL_PASSWORD` — a Gmail address + [App Password](https://myaccount.google.com/apppasswords) if you want real verification emails. Leave blank and set `MAIL_MAILER=log` to just write emails to `storage/logs/laravel.log` instead.

Then:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build   # or `npm run dev` while developing
php artisan serve
```

`--seed` creates the 8 original categories and one working admin account:
**admin@admin.thrift.com / Admin@12345** — change this password immediately
if this ever runs anywhere besides your own machine.

## Bugs found in the original app and fixed here

These aren't stylistic nitpicks — the original app could not actually run
correctly against its own shipped `thriftshop_db.sql`:

1. **Admin login compared passwords as plain text.** `admin-login.php` did
   `$password === $user['password']`, never `password_verify()`. Every
   seeded user row (including the admin) stores a bcrypt hash, so the
   original admin login could never succeed with a real password. Fixed
   with `Hash::check()` in `AdminAuthController`.

2. **`users.email_verified`, `verification_code`, `verification_expires`
   didn't exist in the shipped schema**, despite `login.php` and
   `verify-email.php` reading/writing them on every registration and
   login. Running the original code against its own SQL dump would throw
   "Unknown column" errors. Added to the `users` migration.

3. **Two conflicting signup forms.** `signup.php` inserted `first_name` /
   `last_name` (not real columns) and required a 6-character password;
   the registration form embedded in `login.php` used the real schema and
   required 8 chars + mixed case + a number, plus UiTM email validation
   and an email-verification code. `signup.php` was dead, inconsistent
   code and has been dropped — `RegisterController` keeps only the
   working flow.

4. **`reports.report_type` enum didn't match what the app inserts.** The
   schema allowed `product/user/order/other`; `report-issue.php` actually
   submits `scam/fraud/bug` too, and the admin report dashboard
   filters/aggregates on those same values. The enum is widened to match.

5. **Hardcoded secrets committed to source**: a Gmail App Password in
   `mailer.php`, a Groq API key in `admin-functions.php`. Both now live
   only in `.env` (see `.env.example`).

6. **No checkout flow existed at all.** `orders` / `order_items` tables
   were read by `track.php`, `sales-dashboard.php`, and the
   review-eligibility check in `item.php` — but nothing anywhere ever
   inserted into them. The cart page had no way to actually buy anything.
   `CheckoutController` (new) turns cart contents into orders per seller,
   decrements stock, and sends the confirmation/payment emails that
   `mailer.php` defined but never called.

7. **State-changing actions used unprotected GET requests.**
   `cart.php?remove=5` and `my-products.php?delete=5` were plain links —
   no CSRF token, triggerable from a third-party page. Both are now POST/
   DELETE routes covered by Laravel's CSRF middleware like every form.

8. **Duplicated, inconsistent upload logic** in four places (product
   images, avatars, chat images) — consolidated into `App\Support\ImageUploader`.

9. **`my-product.php` was a dead duplicate** of `my-products.php` (same
   list/delete logic, missing the update handler). Dropped; `MyProductController`
   covers everything the working version did.

10. **Raw string-built SQL** in a few filters (`item.php`'s category/search
    query, `report.php`'s status/type filters) relied on manual escaping
    rather than parameter binding. Everything here goes through Eloquent
    query bindings instead.

11. **The admin login page publicly displayed the default admin email and
    password** in a "Default Credentials" box. Removed.

12. **Session-based rate limiting** (`$_SESSION['rate_limit']`) reset the
    moment a client cleared cookies. Replaced with Laravel's `RateLimiter`
    (cache-backed, keyed by IP), and extended to the admin login too
    (the original only rate-limited the student login).

13. **A hand-rolled "remember me" cookie** duplicated what Laravel's own
    remember-token mechanism already does more safely — replaced with
    `Auth::login($user, $remember)`.

## Feature additions beyond a literal port

- **Checkout / orders** (see bug #6 above) — genuinely new functionality, not present in the original.
- **Wishlist** — the `wishlist` table existed in the original schema with full foreign keys, but zero UI or logic anywhere used it. `WishlistController` + views are new.
- Everything else is a structural port of existing behaviour: browsing/search/filter, seller product CRUD, cart, chat with polling, seller reviews, ticket booking, user-submitted reports, admin dashboard + report moderation.

## Structure

Standard Laravel layout. A few things worth knowing:

- `config/thriftshop.php` — the business constants that used to be `define()`d in `config.php` (allowed email domains, lockout policy, ticket pricing, upload limits).
- `app/Http/Middleware/EnsureEmailIsVerifiedCode.php` — the original's code-based (not link-based) email verification, as middleware.
- `app/Models/*` — one Eloquent model per original table, including `Review` and `Wishlist`, which the original schema defined but never used (kept for schema parity; `Review` still has no UI wired up, since nothing in the original did either — `SellerReview` is the review feature that's actually live).
- Emails are Blade-templated Mailables (`app/Mail/`) instead of raw HTML strings piped through a manually-required PHPMailer.
- Chat polling and the product-detail popup are in `resources/js/app.js`, calling the same JSON endpoints (`/chat/new-messages`, `/chat/conversations`, `/products/{id}`) that the original's inline `<script>` blocks called via `get-new-messages.php` etc.

## Known gaps / suggested next steps

- No password-reset flow — the original linked to a `forgot-password.php` that never existed in the repo either, so this isn't a regression, but it's an obvious next feature.
- `DuitNow` payment is simulated (see `CheckoutController`) — the original never had real gateway credentials wired up (just placeholder constants), so this is a stand-in until real merchant credentials exist.
- The plain `reviews` table (as opposed to `seller_reviews`) still has no UI, matching the original.
- Consider adding automated tests (`tests/Feature`) before extending this further — none were ported since the original had none to port.
