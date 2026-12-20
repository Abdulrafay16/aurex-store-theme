# Known limitations (v1.1.0)

1. **Phase 3 to 9 are not built yet.** The homepage is a baseline (page content or latest posts). Shop, product, cart, checkout and account have WooCommerce's own layout inside the theme header and footer; only the shared container and cart count are themed.
2. **No product photography.** I cannot create realistic commercial product photos, and the brief forbids fake mockups. Product images must be real photos you supply or licensed images. This blocks the 15-product import (Phase 9) until images exist.
3. **Customer testimonials.** The brief asks for a testimonials section and also forbids fake testimonials. Phase 3 will make the section editable and empty-by-default unless you provide real quotes.
4. **Checkout type.** WooCommerce 10.x uses the Checkout block by default. The theme will style it and never replace it. Classic checkout is not the target.
5. **Email on InfinityFree** is unreliable; transactional emails likely need an SMTP plugin.
6. **Fonts** are the Latin subset only; other scripts fall back to system fonts.
7. **Sandbox tests** used PHP 8.3 and a WordPress trunk build, not your exact server.
8. **Social icons** show as inactive dashed placeholders until URLs are entered in the Customizer.
9. **Search**: when WooCommerce is active the header search looks in products only.
10. **Free hosting**: no guaranteed resources, undisclosed CPU/IO limits, 50,000 daily hits, an inbound JavaScript security challenge that can block external services and distort speed tests. Core Web Vitals are targets, not guarantees.

11. **Product photos are not included.** The homepage needs real JPG photos you provide. Without them WooCommerce's placeholder is used. Photos should have white or light-grey backgrounds (the layout blends them into the panels).
12. **Best sellers** shows only products that have sold, or products tagged `best-seller`. A new store with neither shows no best-sellers section (the owner sees a hint).
13. **Hero product** needs a product with an image; otherwise a typographic panel is shown.
14. **Newsletter is visual only.** Its fields are disabled on purpose, and a visible note says so. Making it work (with a nonce, sanitising and storage or a mail service) is a separate decision.
15. **No testimonials or reviews** on the homepage by design. Real WooCommerce product reviews will appear on product pages in Phase 5.
16. **Scroll reveal, 3D tilt and parallax** are not built yet (Phase 7), so the homepage is static apart from simple hover effects.
