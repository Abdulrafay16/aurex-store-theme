# Technical audit of the uploaded theme (aurex-phase1-phase2-theme.zip)

Scope: static review of every file plus PHP lint. Result of lint: all PHP files parse without errors.

## What was good (kept)
- Clean modular layout (`inc/`, `assets/`), ABSPATH guards, text domain, escaping used in templates.
- Prefix and naming scheme (`aurex_store_*`, `AUREX_STORE_*`, `.aurex-*` classes). **Kept**, so nothing approved earlier was renamed.
- Sensible token names in CSS (`--aurex-*`).

## Problems found
| # | Finding | Impact | Resolution (v1.1.0) |
|---|---|---|---|
| 1 | Fonts were named in CSS but never loaded (no `@font-face`, no enqueue) | Site showed system fonts, not Plus Jakarta Sans / Inter | Self-hosted variable WOFF2, `font-display: swap`, preload, metric-matched fallback |
| 2 | `style.css` enqueued although it holds no styles | Wasted request | Removed from enqueue; header kept |
| 3 | Header "Search" and "Account" were plain text links, search was a link to an empty search | No real search interface | Search panel with real form (products when WooCommerce is on), icon buttons, cart link with live count |
| 4 | Announcement text hard-coded | Not editable | Customizer controls |
| 5 | No skip link, no submenu handling, no no-JS fallback | Accessibility and usability gaps | Skip link, submenu toggles, focus trap, Escape handling, no-JS CSS |
| 6 | Footer links hard-coded to `/contact/`, `/shipping-returns/`, `/privacy-policy/` | Could point to pages that do not exist | Menu locations with a fallback that lists only existing pages |
| 7 | Footer widget area registered but never displayed | Dead code | Removed; footer uses menus and Customizer fields |
| 8 | Missing files from the required structure: `front-page.php`, `comments.php`, `screenshot.png`, customizer, most CSS/JS, `woocommerce/` | Incomplete theme | Added or scheduled (see checklist) |
| 9 | Theme header claimed "Tested up to: 7.0.2" | Untested claim | Removed |
| 10 | WooCommerce: gallery features declared but nothing else (no cart count, no wrapper) | WooCommerce pages not integrated | Wrapper, cart fragment, support registration |
| 11 | Templates were minimal (no cards, no search form on 404/search) | Weak fallback pages | Card grid, search form, pagination, comments |

## Not changed on purpose
- Version history and naming. The PHP minimum stays 8.0.


---

# Phase 3 review (homepage, v1.2.0)

Scope: review of the Phase 1 and 2 code before building on it, then review of the new Phase 3 code. Lint: all 32 PHP files parse without errors.

## Phase 1 and 2 code: checked before building
- No structural problems found. The module loader, enqueue map, helper naming and design tokens were reused as they are. Nothing from Phase 1 or 2 was removed or rewritten.
- Two small, backward-compatible extensions were made: `aurex_store_defaults()` now passes through a filter so feature modules can add their own defaults, and `aurex_store_brand_mark()` / `aurex_store_shop_url()` / four icons were added to `template-functions.php`.
- `front-page.php` changed from the Phase 2 baseline (page content or latest posts) to the homepage. Content written in a static front page is still shown after the sections.

## Issues found during Phase 3 and fixed
| # | Finding | Fix |
|---|---|---|
| 1 | The decorative "A" mark in the promo banners inherited the header's blue (`.aurex-brand__mark`): bright blue on the navy banner and invisible on the blue one. Found in the screenshot review | Separate class `aurex-decor-mark` for decorative uses |
| 2 | Hero product panel was taller than the screen at 1440px, pushing the product chip below the fold | Panel is square on desktop |
| 3 | Text links such as "View all products" were 26px tall | Padding added so the hit area is larger without moving the layout |
| 4 | On a 390px screen the hero "View product" button wrapped to two lines | `white-space: nowrap` on that button |

## Design constraint to know about
The product panels use `mix-blend-mode: multiply` so JPG product photos with a white background blend into the grey panels. Photos with dark or coloured backgrounds will look muddy. Use white or light-grey backgrounds (documented in the README).

## Reviewed and left as is
- Best sellers shows fewer than the chosen count when fewer products have sold. This is intentional: it never pads with products that have not sold.
- Hero and showcase use WooCommerce's `woocommerce_single` image size (600px by default). Default image sizes were not changed.
