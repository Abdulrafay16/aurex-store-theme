# Responsive testing

Browser: headless Chromium. Widths: 320, 360, 375, 390, 414, 430, 768, 1024, 1280, 1366, 1440, 1920.
Pages: login/register, lost password, track order, dashboard, orders, order detail, downloads, addresses,
billing edit, account details. 120 combinations.

Automated checks, all passed: no element outside the viewport, no horizontal scroll, inputs and form buttons at
least 44px high, login/register equal width (stacked under 768px, side by side from 768px), page title clear of
the header at page load, no JavaScript console errors.

Screenshots were also reviewed for a sample of widths (not all 120). That review found three defects the
automated check missed (narrow order tables, a broken notice, a hidden order number on phones). All were fixed.

Unchanged pages: home, shop, one product, cart and checkout screenshots at 375 and 1366px were pixel-identical
between 2.2.0 and 2.3.0 (logged out, small test catalogue). The order-number rule was in place for this.

Not tested: real phones, iOS Safari, Firefox, the on-screen keyboard, admin-bar layout, your live plugins.
