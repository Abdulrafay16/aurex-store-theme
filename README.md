# AUREX Store (WordPress / WooCommerce theme)

Custom-coded classic theme for the AUREX premium electronics store. PHP, semantic HTML5, CSS3 and vanilla JavaScript. No page builder, no build step, no paid dependencies. Works without WooCommerce; WooCommerce features switch on when the plugin is active.

**Version 1.1.0 (checkpoint after Phase 2 of 9).** This release contains the foundation, design system, header and footer. The homepage sections, shop, product, cart, checkout and account designs are later phases (see `docs/PROJECT_STATE.md`).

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

## What is in this release
- Design system: colour, type, spacing, shadow and motion tokens, buttons, forms, cards, badges, glass surface.
- Self-hosted variable fonts (Plus Jakarta Sans, Inter, Latin subset, SIL OFL licence files included).
- Sticky glass header with announcement bar, search panel, account link and WooCommerce cart count, accessible mobile menu and dropdown submenus.
- Footer with brand, two menus, optional contact details, social links and an oversized wordmark.
- Standard templates: index, front page, page, single, archive, search, 404, comments.
- WooCommerce: theme support, shared page container, live cart-count refresh. Shop layouts come in Phase 4 onward.
- Security helpers, admin-only environment report (Tools, Site Health, Info).

## Structure
See `docs/ARCHITECTURE.md` for the master file tree and phase plan.

## Performance notes
Four small stylesheets and two deferred scripts on every page, two preloaded font files, no jQuery, no external requests. Page-specific styles from later phases load only where needed. Core Web Vitals are targets, not guarantees, especially on free shared hosting.

## Security notes
All output is escaped, all Customizer input is sanitized, no custom forms exist yet (any future one must use nonces and capability checks). Set `define( 'DISALLOW_FILE_EDIT', true );` in `wp-config.php` to disable the in-dashboard file editor.

## Licence
GPL v2 or later. Fonts: SIL Open Font License 1.1 (see `assets/fonts/`).
