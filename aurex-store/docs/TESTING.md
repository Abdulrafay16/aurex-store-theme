# AUREX 2.0.0 testing report

## Test environment (what was really used)
| Item | Used here | Your host |
|---|---|---|
| WordPress | 7.3-alpha (WordPress GitHub master) | your installed version |
| WooCommerce | 11.4.1 | your installed version |
| PHP | 8.3.6 (CLI + built-in server) | 8.4.28 |
| Database | MariaDB 10.11 | 11.8.10 |
| Browser | headless Chromium (viewport emulation, software WebGL) | real devices |

**Nothing was tested on InfinityFree.** PHP 8.4 and MariaDB 11.8 were not available.

## 1. Tests actually completed (passed)
**Static:** `php -l` on every PHP file; `node --check` on every theme JavaScript file; every stylesheet parsed with css-tree (no errors); WP_DEBUG + log on while browsing all pages (no theme warnings).

**Install and data safety:** a database dump, the uploads folder and the v1.3.0 theme were backed up; v2 theme activated on the existing store (25 products, 2 orders, coupon, 12 pages). After activation and a full test session, product SKUs and prices, category count, coupon, pages, media and all `woocommerce_*` options were identical to the backup. The only difference was one product's stock (40 to 39) from a test order.

**Pages and features (browser-driven):**
* Homepage: all 14 sections render; floating glass header; category tabs switch; rail, ranked and offers layouts.
* 3D hero: with a capable device profile the WebGL canvas loads lazily and fades in over the static image; with WebGL disabled the static image stays and no error occurs; on this 1-core test machine the low-end guard skipped 3D by design.
* Shop: category chips, price filter, in-stock and on-sale filters (11 results for a combined filter, all within the price range), sorting, pagination, search results page, mobile filter drawer opens.
* Product card: Quick View dialog loads and closes with Escape; wishlist; AJAX add to cart opens the mini-cart drawer.
* Single product: SKU, price, stock, variations (phone case, smartwatch), Buy Now goes to checkout, "View in 3D" opens the GLB viewer (canvas created, loaded), Add to Cart.
* Live search returns matching products.
* Wishlist for a visitor; header counter updates.
* Registration of a new customer reaches the account dashboard (dashboard shortcut cards added).
* Cart page and block checkout; a Cash on Delivery order was placed through checkout on a 390 px viewport and reached the order-received page with the demo notice.
* Order tracking with order number and email returned the order status (previous build, same template).
* v2 setup screen: "Create and assign v2 menu" and "Attach 3D model" both ran from the admin UI and reported success.
* Browser console: no JavaScript errors and no failed requests during these runs.
* Responsive overflow check on 14 pages at 360, 375, 390, 430, 768, 1024, 1280, 1440 and 1920 px: 0 px horizontal overflow (one real bug, the mega menu overflowing at 1024 px, was found and fixed).

## 2. Tests partially completed
* Password reset: the form renders; no reset email was sent or followed (no mail on the test server).
* Coupons: the coupon field and the WELCOME10 coupon exist and the cart/checkout "Add coupons" control renders; applying a code was not exercised in this build.
* Customer login/logout: the login happens automatically after registration; a separate logout/login cycle was not repeated in this build.
* Product 3D viewer: tested with the bundled headphones GLB only, in software WebGL.
* Accessibility: keyboard handling written for tabs, dialogs and drawers; Escape closing and focus return were exercised in Quick View only. No screen reader was used.

## 3. Tests not performed
* Any test on InfinityFree (hosting limits, caching, free-host script injection, PHP 8.4.28, MariaDB 11.8.10).
* Real email delivery.
* Real phones/tablets, Safari, Firefox, Edge. Only Chromium was used.
* Lighthouse or other speed scores; no real low-end device test.
* WordPress Coding Standards (PHPCS): the tool could not be installed here. Code was written to follow them by hand.
* Card payment gateways (none installed; Cash on Delivery and Bank Transfer only).
* Logged-in wishlist merge, order emails, refunds.

## Live smoke test (10 minutes)
1. Activate the theme and open the homepage on desktop and phone.
2. Add two products, apply WELCOME10, check out with Cash on Delivery.
3. Register, log out, log in, open Orders. Try password reset.
4. Open a headphones product and press View in 3D.
