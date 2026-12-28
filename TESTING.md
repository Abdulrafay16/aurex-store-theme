# Testing

Environment: WordPress 7.2, WooCommerce 11.4.1, SQLite, PHP 8.3, built-in PHP server, outgoing mail captured
in a file. Scripts are in tests/ inside aurex-source-code.zip.

## 1. Tested and passed (44/44)
Registration: password field, show/hide, weak password (browser and server), empty, invalid email, existing
email, valid signup, customer role, redirect, no temporary-password warning, without JavaScript, expired token.
Login: email, username, wrong password, unknown account, empty, logout, re-login, remember-me cookie.
Account: order history shows only own orders, own order detail, another customer's order blocked, billing
address save, name save, password change.
Tracking: guest order with right and wrong email, unknown number, account order (asks to log in; wrong email
refused), logged-in customer tracks own order.
Reset: request, key link generated, new-password form, mismatch, new password works, used key rejected, no form
without key.

## 2. Partially tested
- Email: messages were handed to wp_mail() and captured. SMTP constants were exercised against a local server
  up to the TLS step, where sending correctly stopped. No authenticated send.
- PHP 8.4: not available. Run on 8.3 with no warnings; a search for implicitly nullable parameters found none.
- Weak password: the 8-character rule is enforced by the server at registration only; elsewhere WooCommerce's
  browser meter applies.

## 3. Not tested
Live site, real email delivery, MySQL, username-field and duplicate-username setting, shipping address save,
downloadable files, email change in account details, a naturally expired reset key (a used key was tested),
checkout account creation, wishlist merge, your 24 products and orders.

## 4. Environment limitations
No access to aurex.page.gd or its settings. No mail service. No real devices.

## Behaviour that is native to WooCommerce
Tracking an order that belongs to an account requires that customer to be logged in.
