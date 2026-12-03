# Launch plan

Nothing here touches the live store, its hosting, DNS or payment accounts until Tim gives the go-ahead and Midnight Monkey is on board. Each step can be undone until the last one.

## 1. Preview (now)

- The design prototype is on Cloudflare Pages, linked to this GitHub repo. Every push to `main` updates the preview.
- Purpose: Tim, Kupe and Midnight Monkey click through the design and agree on it.

## 2. Staging store

A copy of the live store where the new theme is tested with real products and orders.

1. Ask Midnight Monkey for a staging copy of kupeactive.com (most WordPress hosts do this in one click), or a fresh WordPress install on a subdomain such as `staging.kupeactive.com`.
2. Upload `theme/kupe` to `wp-content/themes/` and activate it on staging only.
3. On a fresh install, run the `tools/` scripts (see README). On a copy of the live store, skip them: products already exist.
4. Test on phone and desktop: browse, add to bag, combos with options, checkout with Payfast sandbox, emails, My Account.

## 3. Payments: Payfast (recommended)

Why Payfast: it is South African, takes cards, Instant EFT, SnapScan, Zapper, Apple Pay and others in one account, has no monthly fee, and has an official WooCommerce plugin. Indicative fees from public sources are about 3.2% + R2 per card payment and about 2% for Instant EFT. **Check current fees on payfast.io before signing up.**

1. Kupe (the business owner) signs up at payfast.io with the company and bank details. Nobody else should enter those.
2. Install the "Payfast Gateway for WooCommerce" plugin on staging, in **sandbox** mode, and test a few orders.
3. On launch day, switch the plugin to live mode with the Merchant ID, Merchant Key and passphrase. These go into WooCommerce settings on the server, never into this repo or chat.
4. If Kupe already has a gateway on the live store, keep it until Payfast is tested, then turn the old one off.

Alternatives if Payfast doesn't suit: Yoco (good if Kupe already uses Yoco card machines in store), Peach Payments, Ozow (EFT only, add-on).

## 4. Product clean-up on the live store

The live store lists products differently from the design (some colours are separate products). Before launch:

1. Make the socks and skins **variable products** with Colour and Size attributes, as the design expects.
2. Add a 301 redirect from each old product URL to the new one (Redirection plugin or Yoast), so Google rankings and old links keep working.
3. Keep SKUs that Takealot uses unchanged, and check stock syncing with whoever manages Takealot.
4. Fill in the **Kupe details** box for each product (kicker, features, fit, badge), and Worth and Options on each combo.
5. Set the free shipping method's minimum to R799 and the real courier fee on the flat rate.

## 5. Tracking

1. In Google Tag Manager, set the GA4 ecommerce event tags to read the theme's `dataLayer` events.
2. Remove the duplicate Meta pixel that is installed outside Tag Manager, and check Pixel Manager isn't sending the same events twice.
3. Test a sandbox order with GA4 DebugView and Meta Events Manager.

## 6. Launch day

1. Back up the live site (host backup plus a database export).
2. Upload the theme and activate it. Keep Astra installed for a week so it is one click to switch back.
3. Switch Payfast to live, place a real low-value order and refund it.
4. Check the checkout speed. The old checkout took over 8 seconds before the server responded.

## 7. Later: Cloudflare in front of the store

Putting kupeactive.com behind Cloudflare speeds up pages worldwide and adds protection. It needs a DNS change at the domain registrar, so it is done with Midnight Monkey once the new theme is stable. Cache rules must skip `/cart`, `/checkout`, `/my-account`, `wc-ajax` and logged-in users.

## Mailchimp (optional)

To send VIP sign-ups straight to Mailchimp, add to `wp-config.php` on the server:

```php
define( 'KUPE_MAILCHIMP_API_KEY', '...' );
define( 'KUPE_MAILCHIMP_LIST_ID', '...' );
```
