# AUREX architecture and master file tree

Classic PHP theme, WordPress template hierarchy, WooCommerce through hooks and filters. Template overrides in `/woocommerce` are added only where a hook cannot do the job, each with the WooCommerce template version documented in the file header.

## Master file tree (target) and status
Legend: DONE = delivered in v1.1.0, TODO(n) = planned in phase n.

```
aurex-store/
  style.css                 DONE   theme header only
  functions.php             DONE   constants + module loader
  header.php footer.php     DONE
  index.php front-page.php page.php single.php archive.php search.php 404.php comments.php   DONE
  front-page.php            DONE (baseline) / TODO(3) premium homepage
  sidebar.php               not planned: no sidebars in a store theme. Shop filters in TODO(4) will use a dedicated widget area.
  screenshot.png            DONE (rendered from the theme's own CSS)
  README.md                 DONE
  assets/css/  global header footer responsive   DONE
               homepage        TODO(3)   shop product  TODO(4,5)   cart checkout account  TODO(6)   animations  TODO(7)
  assets/js/   navigation interactions            DONE
               animations      TODO(7)   product-gallery  TODO(5)   cart  TODO(6)
  assets/fonts/ Plus Jakarta Sans, Inter (+ OFL licences)   DONE
  assets/images/  TODO(3) brand and site imagery (JPG)
  inc/  setup enqueue security images customizer template-functions woocommerce   DONE
        homepage.php (section data + customizer)  TODO(3)
        woocommerce-hooks.php (shop/product hooks) TODO(4,5)
  template-parts/components/  announcement-bar page-article post-card no-results   DONE
  template-parts/homepage/    TODO(3)     template-parts/products/  TODO(4)
  woocommerce/                TODO(4-6)  only necessary overrides
  docs/  AUDIT ARCHITECTURE PROJECT_STATE TASK_CHECKLIST TESTING KNOWN_LIMITATIONS INSTALLATION   DONE
```

## Design decisions
- **Assets**: separate CSS/JS files, loaded conditionally; later-phase files are enqueued only if they exist, so a half-built theme never requests a missing file. No build step (per brief). The earlier bundle idea was dropped.
- **Markup**: `header.php` opens `<main id="primary">`, `footer.php` closes it. Templates and WooCommerce pages only add containers, so every page has exactly one `<main>`.
- **Menus**: three locations (primary, footer, support) with page-based fallbacks that list only existing pages.
- **Images**: WordPress default image sizes untouched until tested; GD only; WebP optional.
- **WooCommerce checkout**: WooCommerce 10.x ships the Checkout and Cart **blocks** by default. Decision: support the block checkout (style it, never replace it). See Phase 6.

## Phase plan
1. Architecture and foundation (done) 
2. Design system, global CSS, header, footer (done)
3. Homepage and premium sections
4. WooCommerce shop and category pages
5. Single product page and product interactions
6. Cart, checkout and account pages
7. Responsive polish, 3D animations, accessibility
8. SEO, security, performance, compatibility
9. Testing, corrections, final ZIP
