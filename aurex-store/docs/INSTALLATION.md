# AUREX 2.0 installation guide

Target: WordPress with WooCommerce on InfinityFree (PHP 8.x). The theme needs no paid plugin and no Elementor.

## New site
1. Install and activate WooCommerce (free).
2. Appearance > Themes > Add New Theme > Upload Theme > choose `aurex-store-2.0.0.zip` > Install Now > Activate.
3. Appearance > AUREX Demo Import > Import demo content (24 products, 8 categories, pages, menus, settings).
4. Appearance > AUREX v2 Setup: press "Create and assign v2 menu" and "Attach 3D model".
5. Settings > Permalinks > Post name > Save.

## Existing store with AUREX 1.3.0
Do not install over it blindly. Follow `MIGRATION.md` (backup first).

## What the ZIP must look like
The ZIP root contains one folder, `aurex-store/`, with `style.css` and `functions.php` directly inside it.
There is no ZIP inside the ZIP.

## Customizer (Appearance > Customize)
Hero text and buttons, optional hero GLB URL, homepage section switches, footer text, contact details, social links
and the WhatsApp number (digits with country code; the floating button appears only when set).

## Optional: 3D models
On any product, WooCommerce edit screen > General tab > "3D model (GLB)". Paste the URL of a .glb file from your
Media Library (your host may need .glb allowed in uploads) or `theme:aurex-headphones.glb` for the bundled model.
Keep models under about 1 MB. Products without a model simply show photos.

## Hosting notes
* `assets/js/vendor/aurex-3d.js` (Three.js, about 700 KB, about 180 KB gzipped) loads only when the 3D hero or a 3D product viewer is used.
* Email (order emails, contact form, password reset) depends on your host; free plans often block it. Use a free SMTP plugin if needed.
* Turn `WP_DEBUG` off on a public site.
