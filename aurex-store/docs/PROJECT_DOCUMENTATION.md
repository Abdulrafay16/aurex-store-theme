# AUREX 2.0 project documentation

Classic PHP WordPress theme for a WooCommerce electronics store. Dark futuristic design: background #080D1A, secondary #111D35,
surface #17243D, electric blue #1769FF, light blue #56A3FF, text #F5F8FF and #A8B5CC. Heading font Sora, body font Inter (both bundled, no external requests).

## Structure
```
aurex-store/
  style.css functions.php index.php header.php footer.php front-page.php page.php single.php archive.php search.php 404.php
  inc/       setup, enqueue, security, images, template-functions, customizer, homepage, woocommerce, woocommerce-hooks,
             wishlist, live-search, v2 (2.0 features), demo-data, demo-import
  template-parts/  header, footer, homepage/ (hero, trust, category-showcase, featured, product-section, brands, offers,
                   collections, discovery, story, newsletter), products/product-card, components/
  page-templates/  about, contact, help-center, track-order, wishlist
  woocommerce/     content-product.php (the only template override)
  assets/css       global, header, footer, product-card, homepage, shop, product, cart, checkout, account, pages, responsive, v2
  assets/js        navigation, interactions, search, wishlist, cart, v2, hero3d, quickview, viewer, vendor/aurex-3d.js
  assets/models    aurex-headphones.glb      assets/images  aurex-hero-headphones.webp      assets/fonts
  demo/images      72 JPGs used by the importer
  docs/
```
The suggested `templates/` and `woocommerce/archive-product.php` layout was not used: WordPress theme page templates live in `page-templates/`, and WooCommerce pages are restyled with hooks and CSS rather than copying WooCommerce templates, which keeps updates safe.

## Homepage order
Glass header, 3D hero, trust strip, category showcase (tabs), featured (lead + grid), new arrivals (rail), AUREX range (brand showcase), best sellers (ranked), special offers, collections, product discovery, brand story, newsletter, footer. Every product section reads live WooCommerce data; sections can be switched off in the Customizer.

## How the main pieces work
* **Design layer:** `global.css` holds the colour tokens; `v2.css` loads last and refines components. White product JPGs sit on a light "studio" tile using `mix-blend-mode: multiply`.
* **3D:** `assets/js/vendor/aurex-3d.js` is a Three.js bundle built from `build/src/aurex3d.js` with esbuild (development tool only; not needed on the server). `hero3d.js` loads it lazily when the hero is visible, WebGL exists, the device has at least 4 cores/4 GB (when reported) and Data Saver is off. `viewer.js` does the same for product GLBs. The static hero image is always present.
* **Filters:** category chips, native WooCommerce `min_price`/`max_price`, plus `in_stock` and `on_sale` handled in `pre_get_posts`. On phones the same filter block opens as a drawer.
* **Quick View:** read-only AJAX endpoint `aurex_quick_view`, output built from escaped WooCommerce data.
* **Buy Now:** a second submit button on the product form; a filter on `woocommerce_add_to_cart_redirect` sends it to checkout.
* **Wishlist, live search, mini cart, order tracking, WhatsApp button, contact form:** carried over from 1.3.0.
* **Demo importer** (Appearance > AUREX Demo Import) and **v2 setup** (Appearance > AUREX v2 Setup) only add data.

## Security
Escaped output throughout; nonces on the wishlist AJAX, importer, setup actions and contact form; `manage_options` checks on admin screens; sanitised inputs; read-only public AJAX (search, quick view) limited to published, visible products; no payment details are stored; the GLB meta field accepts only `.glb` URLs or `theme:` files.

## Accessibility and motion
Tabs, dialog and drawers use ARIA roles, Escape and focus handling. `prefers-reduced-motion` stops the float/tilt/rotation and renders the 3D scene once. Low-end devices and Data Saver skip 3D and tilt.

## Versions
2.0.0 dark redesign, 3D hero and viewer, quick view, buy now, filters drawer, new homepage. 1.3.0 full store. 1.2.0 homepage. 1.1.0 foundation.
