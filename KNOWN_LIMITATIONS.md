# Known limitations

- Email does not work until SMTP is configured; password reset depends on it.
- No email verification of new accounts, and no added rate limiting or CAPTCHA.
- Guest orders are not attached to a new account automatically. WooCommerce 11.4 offers "Confirm email address"
  on the Orders page, which needs working email.
- Creating an account during checkout still follows the WooCommerce password setting.
- Order statuses change only when an admin changes them; there is no courier tracking.
- Older documents in the theme's docs/ folder describe earlier versions.
- See TESTING.md for what was not tested.
