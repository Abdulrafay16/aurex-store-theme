# Installation and deployment (InfinityFree)

## Before you start
1. Take a full backup: the database (phpMyAdmin export) and `wp-content` (File Manager or FTP download).
2. Note your current theme name so you can switch back.
3. Do not delete products, orders, pages or categories. Switching themes does not remove them.

## Install the theme
1. Dashboard, Appearance, Themes, Add New Theme, Upload Theme.
2. Choose `aurex-store.zip` (the ZIP root contains the `aurex-store` folder). Install now.
3. Use **Live Preview** first if you prefer; then **Activate**.
4. If the upload fails on the free host, unzip locally and upload the `aurex-store` folder to `wp-content/themes/` with FTP, then activate in the dashboard.

## First setup (5 minutes)
1. Appearance, Menus: create the Primary menu (Home, Shop, About Us, FAQ, Contact Us) and assign it to **Primary Menu**. Optionally create two footer menus and assign them.
2. Appearance, Customize: Site Identity (logo, title, tagline), **AUREX Header**, **AUREX Footer and Contact**.
3. WooCommerce, Settings, General: set currency to **Pakistani rupee (PKR)** if you want it. The theme never hardcodes currency; it uses WooCommerce's price formatting.
4. Settings, Reading: choose "A static page" for the homepage if you want the page content as the front page.

## Switching back
Appearance, Themes, activate the previous theme. Nothing is deleted.

## Update the theme later
Upload the new folder over the old one with FTP, or install the new ZIP (WordPress asks to replace). CSS and JS use file-modified-time versions, so browsers fetch fresh files after an update.

## Troubleshooting
- White screen: rename the `aurex-store` folder in `wp-content/themes/` through FTP; WordPress falls back to another theme.
- Odd layout after an update: hard-refresh (Ctrl+Shift+R) or clear any caching plugin.
- Debugging: add `define( 'WP_DEBUG', true ); define( 'WP_DEBUG_LOG', true ); define( 'WP_DEBUG_DISPLAY', false );` to `wp-config.php`, reproduce the problem, read `wp-content/debug.log`, then turn it off.
- Do **not** create public `phpinfo.php` files. Use Tools, Site Health, Info.
