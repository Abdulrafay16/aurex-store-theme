# AUREX Store (WordPress / WooCommerce theme)

Custom-coded classic theme for the AUREX premium electronics store. PHP, semantic HTML5, CSS3 and vanilla JavaScript. No page builder, no build step, no paid dependencies. Works without WooCommerce; WooCommerce features switch on when the plugin is active.

**Version 1.2.0 (checkpoint after Phase 3 of 9).** This release adds the complete homepage on top of the Phase 1 and 2 foundation. Shop, product, cart, checkout and account designs are later phases (see `docs/PROJECT_STATE.md`).

## Requirements
- WordPress 6.5 or newer, PHP 8.0 or newer (written for PHP 8.4).
- WooCommerce is optional.
- GD image library is enough. Imagick is not used. WebP is optional.

## Install
1. Back up the site first (files and database).
2. Dashboard, Appearance, Themes, Add New Theme, Upload Theme, choose `aurex-store.zip`, Install, Activate.
3. Appearance, Menus: create a menu and assign it to **Primary Menu**. Optionally assign **Footer: Explore** and **Footer: Customer Care**. If no menu is assigned, the theme lists only pages that exist (Home, Shop, About Us, FAQ, Contact Us, and so on), so it never prints a dead link.
4. Appearance, Customize: **AUREX Header** (announcement bar, search and account buttons) and **AUREX Footer and Contact** (description, copyright, contact details, social links). The logo is under Site Identity.

Full guide: `docs/INSTALLATION.md`.

## Homepage (Phase 3)
Sections, in order: hero (headline, buttons and a WooCommerce product), trust indicators, shop by category, best sellers, featured product showcase, two promotional banners, new arrivals, brand story and a newsletter block. There are no testimonials or reviews. The newsletter is **visual only**: its fields are disabled and a note says nothing is collected.

- **Products and categories come from WooCommerce.** Nothing is hardcoded. Prices, sale state and add-to-cart buttons are WooCommerce's own, so variable products show "Select options" and out-of-stock products cannot be bought.
- **Hero product**: the product ID set in the Customizer, else a featured product, else the newest product that has an image.
- **Best sellers** use real sales. Until the store has sales, products tagged **best-seller** are shown; if there are none, the section stays hidden rather than showing a wrong label.
- **Featured showcase**: a product marked Featured (star in the products list), different from the hero product when possible.
- **Edit it all** in Appearance, Customize, **AUREX Homepage**: texts, buttons, banner images and links, trust items, brand story, and a switch for every section. Empty sections are hidden from visitors; only users who can edit the theme see a short hint explaining why.
- **Product photos must be JPG.** Use a white or light-grey background, square or near square, ideally 1000 x 1000 px and under 500 KB. The layout blends white photo backgrounds into the grey panels; photos with dark or coloured backgrounds will not blend.
- Works without WooCommerce: the hero, trust items, banners, story and newsletter block still appear and the product sections are skipped.

## What is in this release
- Design system: colour, type, spacing, shadow and motion tokens, buttons, forms, cards, badges, glass surface.
- Self-hosted variable fonts (Plus Jakarta Sans, Inter, Latin subset, SIL OFL licence files included).
- Sticky glass header with announcement bar, search panel, account link and WooCommerce cart count, accessible mobile menu and dropdown submenus.
- Footer with brand, two menus, optional contact details, social links and an oversized wordmark.
- Homepage sections as template parts in `template-parts/homepage/` and a reusable product card in `template-parts/products/`.
- Standard templates: index, front page, page, single, archive, search, 404, comments.
- WooCommerce: theme support, shared page container, live cart-count refresh. Shop layouts come in Phase 4 onward.
- Security helpers, admin-only environment report (Tools, Site Health, Info).

## Structure
See `docs/ARCHITECTURE.md` for the master file tree and phase plan.

## Performance notes
Four small stylesheets and two deferred scripts on every page (plus `homepage.css` on the front page only; no new JavaScript in Phase 3), two preloaded font files, no jQuery, no external requests. Page-specific styles from later phases load only where needed. Core Web Vitals are targets, not guarantees, especially on free shared hosting.

## Security notes
All output is escaped, all Customizer input is sanitized, no custom forms exist yet (any future one must use nonces and capability checks). Set `define( 'DISALLOW_FILE_EDIT', true );` in `wp-config.php` to disable the in-dashboard file editor.

## Licence
GPL v2 or later. Fonts: SIL Open Font License 1.1 (see `assets/fonts/`).
