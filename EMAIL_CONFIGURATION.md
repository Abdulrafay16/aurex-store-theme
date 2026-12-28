# Email configuration

## Finding
InfinityFree states that PHP mail() is not supported on free hosting and that an external SMTP service must be
used (port 587 with TLS works):
https://forum.infinityfree.com/t/emails-from-my-website-arent-working/49242
https://forum.infinityfree.com/t/support-for-php-mailer/115366
No real email was sent or received during this work. Email delivery is NOT verified.

## Setup (no plugin, no paid service required)
1. Create a free account with a provider such as Brevo, SMTP2GO, MailerSend or Resend (InfinityFree lists
   these). Verify the sender they ask for. Some require a domain you control, which a free subdomain may not
   satisfy, so check that before signing up.
2. Add to wp-config.php, above "That's all, stop editing":

       define( 'AUREX_SMTP_HOST', 'your-provider-smtp-host' );
       define( 'AUREX_SMTP_PORT', 587 );
       define( 'AUREX_SMTP_USER', 'your-smtp-login' );
       define( 'AUREX_SMTP_PASS', 'your-smtp-key' );
       define( 'AUREX_SMTP_FROM', 'your-verified-sender@example.com' );
       define( 'AUREX_SMTP_FROM_NAME', 'AUREX' );

   Never put these values in the theme or share them.
3. wp-admin > Tools > AUREX Email Test > send. Check inbox and spam. "Server accepted" is not delivery.
4. Then test a real registration and a real password reset.

If you already use a free SMTP plugin, keep it and leave these constants out.

## Notes
- WooCommerce > Settings > Emails > "New account" must be enabled (its default).
- The WooCommerce templates are kept, with AUREX header and link colours. No password is added to any email by
  the theme.
- The reset page says an email was sent even if the host drops it. Check the test screen for the last error.
- Also check the store address under WooCommerce > Settings > General: it appears in email footers.
