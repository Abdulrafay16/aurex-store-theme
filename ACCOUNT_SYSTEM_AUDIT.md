# AUREX 2.3.0: Account System Audit and Changelog

Audited: the v2.2.0 theme ZIP, run on WordPress 7.2 + WooCommerce 11.4.1 (clean install, SQLite, PHP 8.3).
The live site https://aurex.page.gd/ was NOT accessed. Findings about hosting come from your screenshots and InfinityFree's forum.

## Root causes

### Responsive layout (reproduced)
1. `account.css` made `.woocommerce` and `.u-columns` CSS grids. WooCommerce's clearfix `::before`/`::after`
   became grid items and took cells. Desktop: the menu moved into the wide column and the content into the
   240px column (163px wide at 1366px). Login and Register were staggered on separate rows.
2. WooCommerce's float widths (48%, 30%, 68%) still applied inside the grid cells.
3. On phones the grid had no `minmax(0, 1fr)` column, so the one-line menu stretched the page content to
   660px on a 375px screen, hidden by `overflow-x: clip`.
4. Card inside a card (column border plus form border), grey buttons, and dashboard card titles running into
   their descriptions ("OrdersTrack and review").

### Registration (account creation itself NOT reproduced as failing)
On a clean install, v2.2.0 created the account and logged the customer in. The likely live problem:
- WooCommerce was set to generate the password and email a set-password link (your screenshots do not show
  this setting; it is the WooCommerce default and the theme text "link will be sent" depends on it).
- InfinityFree's free plan does not deliver PHP mail(). So the customer never receives the link and cannot
  log in again after logging out. To the customer this looks like the account was not created.
Other possibilities that could not be checked on your host:
- A cache plugin serving an old page. Your admin bar shows a "Performance" menu (usually W3 Total Cache).
  WooCommerce silently ignores a form with an expired token.
- "Allow customers to create an account on My account" switched off.
- Testing while logged in as admin: logged-in users never see the Register form.

### Email
The theme had no code that blocks or alters WooCommerce email. The cause is delivery: see EMAIL_CONFIGURATION.md.

## Changelog
Added
- `inc/account.php`: `aurex_store_account_customize`, `aurex_store_choose_password`, `aurex_store_password_length`,
  `aurex_store_expired_form_notice`, `aurex_store_auth_switch`, form anchors.
- `inc/mail.php`: `aurex_store_smtp_configured`, `aurex_store_smtp`, `aurex_store_smtp_from`,
  `aurex_store_mail_failed`, `aurex_store_mail_menu`, `aurex_store_mail_screen`, `aurex_store_mail_test`,
  `aurex_store_email_styles`.
Changed
- `assets/css/account.css`: rewritten. `assets/css/pages.css`: two order-tracking rules moved out.
- `inc/enqueue.php`: `aurex_store_enqueue_assets` also loads account.css on Track Order.
- `functions.php`: version constant (was still 2.0.0) and two includes. `style.css`: version 2.3.0.
No WooCommerce template overrides. No database tables, products, orders, pages or saved settings are changed.

## Security
- Login, registration, reset, orders and tracking remain native WooCommerce.
- Server-side 8-character minimum at registration.
- Expired-token submissions now show an error instead of doing nothing.
- Email test screen: administrators only, nonce protected, sends only to your own address.
- SMTP credentials live only in wp-config.php. The stored "last error" holds no recipient or message body.

## One behaviour change to know about
On My Account, customers now choose their password, even if WooCommerce is set to generate it. This is a
switch: Appearance > Customize > AUREX customer accounts (on by default). The saved WooCommerce setting is
not changed, and checkout keeps following it.
