# PROJECT_STATE.md: AUREX Store theme

Last updated: 19 December 2026. Theme version: **1.1.0**. Resume phrase: `CONTINUE AUREX FROM PROJECT_STATE.md`

## Status
| Phase | Status |
|---|---|
| 1 Architecture and foundation | DONE |
| 2 Design system, global CSS, header, footer | DONE |
| 3 Homepage and premium sections | NEXT |
| 4 Shop and category pages | not started |
| 5 Single product and interactions | not started |
| 6 Cart, checkout, account | not started |
| 7 Responsive, 3D animation, accessibility | not started |
| 8 SEO, security, performance, compatibility | not started |
| 9 Testing, 15-product CSV, final ZIP | not started |

## Baseline decisions (do not change without a technical reason)
- Built on top of the uploaded `aurex-phase1-phase2-theme.zip`. Naming kept: functions `aurex_store_*`, constants `AUREX_STORE_*`, CSS `.aurex-*`, tokens `--aurex-*`, text domain `aurex-store`.
- Classic PHP theme, no build step, no Node/Composer/React, vanilla JS, WooCommerce through hooks. No bundle script.
- `header.php` opens `<main id="primary" class="aurex-main">`; `footer.php` closes it. Templates add containers only.
- Later-phase CSS/JS (`homepage, shop, product, cart, checkout, account, animations`, `cart.js, product-gallery.js, animations.js`) are enqueued by `inc/enqueue.php` only when the file exists and the page needs it. Just add the file.
- Checkout: support the WooCommerce Checkout/Cart **blocks** (default in WooCommerce 10.x); style, never replace.
- Currency is WooCommerce's setting (PKR for the demo); never hardcode.
- WordPress default image sizes untouched until tested; GD only; WebP optional.
- No sidebar.php (not needed). Shop filters, if built, use their own widget area.
- Fonts self-hosted (Plus Jakarta Sans, Inter, Latin variable WOFF2).

## Files delivered
See `docs/ARCHITECTURE.md` (master tree with status), `docs/AUDIT.md`, `docs/TASK_CHECKLIST.md`, `docs/TESTING.md`, `docs/KNOWN_LIMITATIONS.md`, `docs/INSTALLATION.md`.

## Next exact task (Phase 3, start here)
1. Create `inc/homepage.php` (loaded from `functions.php` list) with Customizer fields for homepage sections and promo banners, plus helpers that query real WooCommerce products (best sellers, new arrivals, featured, categories).
2. Build `template-parts/homepage/` parts for the 18 sections in order: announcement bar and header (done), hero, featured product, shop by category, best sellers, new arrivals, promo banner, collections, brand story, technology benefits, testimonials, newsletter, trust and service info, footer (done).
3. Replace the body of `front-page.php` with those parts (fall back to page content if WooCommerce is off).
4. Add `assets/css/homepage.css`. Newsletter form, if made functional, needs a nonce and a sanitized handler.
5. Run the same checks as `docs/TESTING.md` plus a 64-combination overflow pass.

## Decisions I need from you before Phase 3 or Phase 9
1. **Product and hero imagery.** I cannot make realistic product photos and the brief forbids mockups. Please supply real JPG photos (your own, or licensed). Until then the homepage uses WooCommerce's own placeholder and a typographic hero.
2. **Testimonials.** Brief wants them, rules forbid fake ones. Default: section is editable and hidden until real quotes are entered. OK?
3. **Newsletter.** Visual only, or a working signup stored safely in WordPress?

## Known issues and unresolved
- None open in the theme code. Not tested on PHP 8.4.28 / WordPress 7.0.2 / your host (see docs/TESTING.md, "NOT TESTED").
- Sandbox note: my test WooCommerce emitted one early-translation PHP notice only during a WP-CLI activation; page requests logged none.

## Test environment (rebuild if needed)
PHP 8.3, MariaDB 10.11, WordPress trunk, WooCommerce 10.6.0, headless Chromium (puppeteer-core with @sparticuz/chromium) for overflow and behaviour checks, jsdom for script tests.

## How to resume
In a new chat, upload the latest theme ZIP and this file, then send: `CONTINUE AUREX FROM PROJECT_STATE.md`.
