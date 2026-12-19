# Testing report: v1.1.0 (Phase 1 and 2)

Labels: **TESTED** = actually run by me and passed. **REVIEWED** = read and checked, not executed. **NOT TESTED** = needs you, with exact steps.

## Test environment (sandbox, not your host)
PHP 8.3.6, MariaDB 10.11.14, WordPress development build 7.3-alpha (GitHub trunk), WooCommerce 10.6.0, PHP built-in server, headless Chromium, `WP_DEBUG` and `WP_DEBUG_LOG` on. This is **not** your InfinityFree stack (WordPress 7.0.2, PHP 8.4.28, MariaDB 11.8.10).

## TESTED
| Area | Result |
|---|---|
| PHP syntax, all 22 PHP files | Pass (PHP 8.3) |
| JavaScript syntax (2 files) | Pass |
| CSS parse (4 files) | 0 errors |
| Theme activation in a real WordPress | Activates; no PHP notices from the theme in `debug.log` |
| Template hierarchy: front page, page, single post, archive, search, 404 | Each returns the right status; exactly one `<main>` and one `<h1>` per page |
| Missing files / paths | All enqueued CSS, JS and font URLs return 200 |
| WooCommerce off | Theme renders, no cart link, search is not product-only, no errors |
| WooCommerce on | Shop, category, cart, my-account render inside the theme with one `<main>`; checkout renders the WooCommerce Checkout block |
| Cart count | Real add-to-cart request returned the `span.aurex-cart-count` fragment with the right count; header showed it |
| Menu with submenu | Real WordPress menu: toggle button markup, `aria-expanded`, `aria-current` present |
| Navigation and search behaviour (JavaScript) | 24 of 24 checks pass in jsdom: open/close, Escape, focus return, focus trap, click outside, submenu, one panel at a time, desktop dropdown |
| Mobile menu in a real browser | Touch tap opens it, Escape closes it and returns focus to the toggle |
| Sticky header | Stays at top after scroll; shadow class applied |
| Horizontal overflow | None, across 8 widths (1920, 1440, 1024, 768, 430, 390, 375, 360) and 8 page types (64 combinations) |
| Navigation switching | Hamburger shows below 1024px and hides above; desktop nav visible above 1024px |
| Web fonts | Plus Jakarta Sans and Inter load in the browser |
| Escaping and sanitising | `<script>` in an announcement text is escaped; `javascript:` links are dropped; phone, email and address are escaped; sanitize callbacks return clean values |
| Security headers | `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options` sent |
| File sizes | No file over 1 MB; theme folder is 388 KB before the ZIP |

## REVIEWED (not executed)
- PHP 8.4: no deprecated constructs found (explicit nullable types, no dynamic properties, no removed functions). Runtime on 8.4 is **not tested**.
- Keyboard order and visible focus styles (read from the CSS; focus ring defined for all interactive elements).
- Colour contrast of text on white and navy (values chosen above 4.5:1; not measured with a tool).
- Reduced motion: global rule in `global.css` disables transitions and animations.

## NOT TESTED: needs you on aurex.page.gd
1. **Install and activate** on InfinityFree (WordPress 7.0.2, PHP 8.4.28). Open Tools, Site Health, Info, "AUREX Store theme" to confirm GD, JPEG, PNG and WebP flags. Turn on `WP_DEBUG_LOG` temporarily and check `wp-content/debug.log` for PHP 8.4 deprecations.
2. **Image generation with GD**: upload a JPG, confirm sizes are created in the Media Library.
3. **Customizer**: Appearance, Customize. Change the announcement text, switch it off and on, add a logo, fill contact and social fields; confirm the live preview updates.
4. **Menus**: assign Primary, Footer and Customer Care menus; confirm fallback links disappear when a menu is assigned.
5. **Real devices and browsers**: iPhone Safari, Android Chrome, desktop Firefox and Safari. I only ran Chromium.
6. **Screen reader and keyboard pass**: Tab through the header; open the menu; use Escape. Try NVDA or VoiceOver.
7. **Orders**: place a Cash on Delivery order, check the order, the admin email and the customer email. Email delivery on free hosting is unreliable; an SMTP plugin is likely needed.
8. **Performance**: run PageSpeed Insights. Expect host effects on server response time; free-host security pages can distort lab tests.
9. **Block checkout and coupons**: only rendering was checked, not completing a purchase.
10. **Small note**: the dropdown chevron button is 32 px on desktop (above the 24 px WCAG 2.2 minimum, below the 44 px used elsewhere); mobile buttons are 44 px.
