# Installation

1. Back up files and database (InfinityFree control panel, or a backup plugin you already have).
2. wp-admin > Appearance > Themes > Add New > Upload Theme > aurex-store-2.3.0.zip > "Replace active with uploaded".
   If the upload is too large for the host, extract it and upload the `aurex-store` folder over
   `wp-content/themes/aurex-store` by FTP.
3. Do NOT run the demo importer again.
4. Purge all caches (W3 Total Cache: Performance > Purge All Caches). Hard refresh the browser.
5. WooCommerce > Settings > Accounts & Privacy: enable account creation on "My account".
6. Set up email: EMAIL_CONFIGURATION.md.
7. In a private window: register, log out, log in, open Orders, try Track Order, try Lost password.

Rollback: upload the 2.2.0 ZIP the same way. No database changes to undo.
If you edited theme files directly on the server, those edits will be overwritten.
