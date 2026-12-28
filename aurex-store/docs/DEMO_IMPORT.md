# Demo import guide

## One-click import (recommended)
1. Activate WooCommerce and the AUREX theme.
2. Open Appearance > AUREX Demo Import.
3. Leave "Apply recommended settings" ticked (see below) and press Import demo content.
4. Keep the tab open. The page moves through about 7 short steps by itself and ends with a green
   "Demo import finished" message. The last report lists exactly what was created or skipped.

### What it creates
* 8 product categories with images.
* 24 demo products: unique SKUs (AUR-xx-nnn), PKR prices, sale prices on many, stock quantities, tags, short and full
  descriptions, a main image and two gallery images each (72 JPG files, copied from `demo/images/` into the Media Library).
* 2 variable products with real variations: the phone case (Colour) and the smartwatch (Strap colour).
* Pages: Home, About Us, Contact Us, Help Center (FAQ, Shipping, Returns, Privacy), Track Order, Wishlist.
* Menus: AUREX Primary Menu (with a category mega menu), AUREX Footer Explore, AUREX Customer Care.

### Recommended settings (tick box)
* Currency PKR with no decimals. Store country becomes Pakistan (Sindh) only if it is still the WooCommerce default.
* Store is switched out of "Coming soon" mode so visitors can see it.
* Reviews, customer registration, coupons enabled. Tax calculation off.
* Payments: Cash on Delivery and Bank Transfer enabled and labelled "(demo)". The bank account is a placeholder.
* Shipping zone "Pakistan (demo)": flat rate PKR 250, free over PKR 10,000, plus a PKR 1,500 international demo rate.
* Coupon WELCOME10 (10% off).
* Homepage set to the "Home" page only if no static homepage is set.

Untick the box if you want to keep your own settings. Products, images, pages and menus are still created.

### Safety rules the importer follows
* It only adds. It never deletes or edits existing products, orders, customers, pages or menus.
* A product is skipped if its SKU already exists. An image is reused if it was imported before. A page is skipped if its slug exists.
  A menu is skipped if a menu with the same name exists. So running it twice does not create duplicates.
* Your own product with SKU AUR-HP-001 (if any) is not touched; the demo headphones use AUR-AH-101.

## Separate demo package
`aurex-demo-content.zip` contains the 72 product JPGs and a WooCommerce `products.csv`.
It is an alternative for people who prefer WooCommerce's own importer (Products > Import).
The CSV references the images by file name, so upload the JPGs to the Media Library first.
The CSV path has NOT been tested; the one-click importer is the tested path.

## Removing the demo content later
Trash the products and categories in WooCommerce, delete the three AUREX menus and the demo pages by hand.
The importer deliberately has no delete button.
