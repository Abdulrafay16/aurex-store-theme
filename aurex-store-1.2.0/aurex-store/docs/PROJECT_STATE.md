# PROJECT_STATE.md: AUREX Store theme

Last updated: 20 December 2026. Theme version: **1.2.0**. Branch: `feature/phase-3-homepage` (not merged into `main`). Resume phrase: `CONTINUE AUREX FROM PROJECT_STATE.md`

## Status
| Phase | Status |
|---|---|
| 1 Architecture and foundation | DONE (v1.1.0) |
| 2 Design system, global CSS, header, footer | DONE (v1.1.0) |
| 3 Homepage | DONE, awaiting your review (v1.2.0) |
| 4 Shop and category pages | NEXT, not started (waits for your Phase 3 approval) |
| 5 Single product and interactions | not started |
| 6 Cart, checkout, account | not started |
| 7 Responsive, 3D animation, accessibility | not started |
| 8 SEO, security, performance, compatibility | not started |
| 9 Testing, 15-product CSV, final ZIP | not started |

## Phase 3 delivered
- `inc/homepage.php`: Customizer panel "AUREX Homepage" (hero, section switches and counts, trust items, two banners, brand story, newsletter text) and WooCommerce data helpers.
- `front-page.php` plus `template-parts/homepage/` (hero, trust, categories, product-section, showcase, promos, story, newsletter) and `template-parts/products/product-card.php`.
- `assets/css/homepage.css` (front page only). No new JavaScript.
- Small extensions to Phase 2 code: defaults filter, four icons, brand mark helper, shop URL helper, version 1.2.0.
- Docs updated: README, AUDIT, ARCHITECTURE, TASK_CHECKLIST, TESTING, KNOWN_LIMITATIONS, this file.

## Baseline decisions (do not change without a technical reason)
- Naming: functions `aurex_store_*`, constants `AUREX_STORE_*`, CSS `.aurex-*`, tokens `--aurex-*`, text domain `aurex-store`.
- Classic PHP theme, no build step, no Node/Composer/React, vanilla JS, WooCommerce through hooks.
- `header.php` opens `<main id="primary" class="aurex-main">`, `footer.php` closes it; templates only add containers.
- Page CSS/JS for later phases is enqueued by `inc/enqueue.php` only if the file exists and the page needs it. Add `shop.css`, `product.css`, `cart.css`, `checkout.css`, `account.css`, `animations.css` and `cart.js`, `product-gallery.js`, `animations.js` and they load automatically.
- Page-specific CSS keeps its own tablet and desktop media queries inside the file.
- Checkout: style the WooCommerce Cart/Checkout **blocks**, never replace them.
- Currency is WooCommerce's setting (PKR); never hardcode.
- Default WordPress image sizes untouched; GD only; WebP optional; all product and banner images JPG.
- Homepage product panels use `mix-blend-mode: multiply`, so product photos need white or light backgrounds.
- No testimonials or fake reviews. Newsletter is visual only (disabled controls plus a visible note).
- No sidebar.php.

## Next exact task (Phase 4, start here, only after you approve Phase 3)
1. Add `assets/css/shop.css` and `inc/woocommerce-hooks.php` (loaded from `functions.php`), using hooks first.
2. Shop and category archives: header block (title, description, result count), toolbar (sorting, optional price filter), responsive product grid reusing `template-parts/products/product-card.php`, pagination, empty state, product search results.
3. Style WooCommerce notices and breadcrumbs.
4. Template overrides in `woocommerce/` only if a hook cannot do the job; document the WooCommerce template version in each file header.
5. Run the same checks as `docs/TESTING.md`, including the 64-combination overflow pass.

## What I need from you
1. **Review Phase 3** (desktop and phone) and tell me what to change.
2. **Real JPG product photos** (and ideally one image per category): white or light-grey background, about 1000 x 1000 px, under 500 KB. Needed for the final catalogue and CSV in Phase 9.
3. Say whether banner 1 and 2 should link to specific categories (default is the shop page).

## Known issues and unresolved
- Not tested on PHP 8.4.28, WordPress 7.0.2 or the live host (see docs/TESTING.md).
- Sandbox test data (products, images, one order) is not part of the theme.
- I could not push to GitHub from my environment (no credentials). The branch is delivered as a git bundle and a patch (see the final message).

## Test environment (rebuild if needed)
PHP 8.3, MariaDB 10.11, WordPress trunk, WooCommerce 10.6.0, headless Chromium via puppeteer-core with @sparticuz/chromium, jsdom for script tests, css-tree for CSS parsing.

## How to resume
Upload the latest theme ZIP and this file in a new chat, then send: `CONTINUE AUREX FROM PROJECT_STATE.md`.
