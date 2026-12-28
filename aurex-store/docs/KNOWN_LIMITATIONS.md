# Known limitations (2.0.0)

* **3D model:** the hero and viewer use an AUREX headphones model built from procedural geometry and exported to GLB by the build script. It is a stylised model, not a scan or a designer-made asset. You can replace it with your own GLB (Customizer for the hero, product edit screen for products).
* **Static hero image** (`assets/images/aurex-hero-headphones.webp`) is a render of the same model.
* **Product photos:** the theme does not replace your product images. The 72 bundled demo JPGs have white backgrounds, so product tiles show them on a light studio panel inside the dark cards. If your store uses different images with white or light backgrounds they work the same way. The bundled demo images are stylised illustrations; real renders or photos are better.
* **Three.js size:** about 700 KB (180 KB gzipped) loaded lazily; it is not loaded on pages without 3D, on weak devices or when Data Saver is on.
* "Featured brands" shows AUREX product lines, not third-party brands. Newsletter is visual only. No fake reviews or testimonials are created.
* Cart and Checkout use WooCommerce blocks (styled, not replaced).
* Old v1 homepage promo-banner Customizer fields are kept in the database but not shown by v2.
* Card gateways are not bundled (see `PAYMENTS.md`).
