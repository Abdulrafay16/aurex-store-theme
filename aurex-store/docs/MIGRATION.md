# Upgrading an existing store from AUREX 1.3.0 to 2.0.0

The new theme only changes how the site looks and adds features. It does not delete or edit products, prices, stock,
categories, variations, orders, customers, coupons, WooCommerce settings or media.

## 1. Back up first (required)
* Database: phpMyAdmin (InfinityFree control panel) > Export > Quick > SQL, or a backup plugin.
* Files: download `wp-content/uploads` and the old `wp-content/themes/aurex-store` folder by FTP or File Manager.
* Keep the old theme ZIP (`aurex-store-1.3.0.zip`). You can switch back at any time.

## 2. Install v2 next to v1
Upload and install `aurex-store-2.0.0.zip` through Appearance > Themes. Because both themes use the folder name
`aurex-store`, WordPress will offer to REPLACE the existing theme. Accept (this replaces theme files only; your content
lives in the database and uploads). If you want to keep v1 files too, first rename the old folder to `aurex-store-1.3.0`
in File Manager.

## 3. Check before and after
Compare product count, a few prices, stock, the coupon list and the latest order. Nothing should change.

## 4. What may still look old
* Theme settings you saved in the Customizer for v1 (hero title, button texts) are kept and override the new defaults.
  To see the v2 hero text, Customizer > Homepage hero > "Reset" the fields (or clear them) and publish.
* Your existing menu keeps working. For the new "New Arrivals / Categories" menu run Appearance > AUREX v2 Setup >
  "Create and assign v2 menu". It adds a new menu named "AUREX v2 Primary"; your old menu stays saved.
* Old homepage promo/banner Customizer fields from v1 are no longer used by the new homepage sections.

## 5. Optional features
AUREX v2 Setup > "Attach 3D model" sets a meta field on products with SKU AUR-AH-101 and AUR-HP-001 only if empty.
Nothing else is changed. Remove it by clearing the "3D model (GLB)" field on the product.

## 6. Rolling back
Appearance > Themes > activate the old theme. If needed restore the database/uploads backup from step 1.

## What was tested here
See `TESTING.md`. The upgrade path was tested on a local WordPress copy: a database backup was taken, the theme activated,
and prices, SKUs, categories, coupons, pages, media and WooCommerce options were compared afterwards (identical; only the
stock of one product dropped by one unit because a test order was placed). It was NOT tested on InfinityFree.
