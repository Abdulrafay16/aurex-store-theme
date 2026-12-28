# Payment configuration guide

AUREX is a portfolio store. It never processes real money by itself and contains no payment credentials.

## Enabled by the demo import
WooCommerce > Settings > Payments
* **Cash on Delivery (demo)**: offline method, nothing is charged.
* **Bank Transfer (demo)**: offline method. WooCommerce > Settings > Payments > Direct bank transfer shows a
  placeholder account named "AUREX Demo Store (placeholder)". Replace it only if you run a real store.
* Cheque payments are switched off.

Every checkout and order-confirmation page shows a notice that the order is a demo and no real payment was taken.

## Adding a card gateway in test mode (optional)
1. Install a gateway plugin from wordpress.org, for example the official WooCommerce Stripe or PayPal Payments plugin.
2. Open its settings in WooCommerce > Settings > Payments and switch on **Test mode / Sandbox**.
3. Paste the gateway's TEST keys into the gateway's own settings screen (never into theme files).
4. Pay with the gateway's published test card numbers. The gateway documents them.
5. Rename the method title to include "(test mode)" so visitors can see it is not real.

Rules: never put live keys on a portfolio site, never add a custom card form, and keep test mode on.
Card gateways need HTTPS (InfinityFree provides it) and were NOT tested in this build.
