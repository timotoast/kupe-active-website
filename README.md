# Kupe Active website

The new kupeactive.com: a custom WordPress theme for the existing WooCommerce store, built from the approved design prototype.

| Folder | What it is |
| --- | --- |
| `design-prototype/` | The static design prototype (HTML, CSS, JS). Deployed to Cloudflare Pages as the clickable preview. No build step. |
| `theme/kupe/` | The WordPress theme. Replaces Astra and Elementor on the store. Needs WordPress 6.5+ and WooCommerce 9+. |
| `tools/` | Scripts for setting up a **test or staging** store, and for regenerating theme pages from the prototype. |
| `docs/` | The list of changes made to the design (`tweaks.md`) and the launch plan (`launch-plan.md`). |

## How the theme works

- Pages are rendered on the server (good for Google), then `assets/js/site.js` adds the interactive parts: the bag drawer, quick add, search, colour and size pickers.
- Products, prices, stock and sales all come from WooCommerce. Change them in WooCommerce as usual and the site follows.
  - Colours and sizes are the product attributes **Colour** (`pa_colour`) and **Size** (`pa_size`). Junior sizes are just variations with a lower price.
  - Sales are WooCommerce sale prices. There is no hard-coded promo.
  - Combos have a **Kupe details** box on the product edit screen: "Worth" (the price of the pieces bought separately) and "Options" (the picks a customer must make, such as sock colours).
- The free-delivery figure shown everywhere is read from the WooCommerce free shipping method, so there is one place to change it.
- The homepage offer banner is set under **Appearance → Customize → Kupe offer**.
- GA4 ecommerce events are pushed to the `dataLayer` for Google Tag Manager: `view_item_list`, `view_item`, `add_to_cart`, `remove_from_cart`, `view_cart`, `begin_checkout`, `purchase`. Values are the prices actually paid.
- Forms (contact, reseller, VIP list) post to WordPress and email the store. If `KUPE_MAILCHIMP_API_KEY` and `KUPE_MAILCHIMP_LIST_ID` are defined in `wp-config.php`, VIP sign-ups go straight into Mailchimp.

## Setting up a test store

```sh
# in a fresh WordPress + WooCommerce install, with this theme copied to wp-content/themes/kupe
wp theme activate kupe
wp eval-file tools/setup-store.php        # South Africa, rand, VAT, shipping, pages
node tools/export-catalogue.js > tools/content/catalogue.json
wp eval-file tools/import-products.php    # the 18 products from the design
```

Never run the `tools/` scripts on the live store. See `docs/launch-plan.md`.

## Regenerating theme pages from the prototype

`python3 tools/build-theme.py` copies shared CSS and images from the prototype and regenerates the static pages (Gear, Our story, Contact, Reseller, Size guide, Find a store) and the policy text.

## No secrets in this repo

API keys, passwords and payment credentials go in `wp-config.php` or the WordPress admin on the server, never in this repository.
