# Changes made to the design

The design prototype was built faithfully. These are the small fixes made where something was wrong or would have caused a problem once the site was live.

## Fixed in the prototype and the theme

1. **Black November promo switched off.** The prototype still applied the Black November discount, which ended on 30 November 2026. It is now off by default (`PROMO.active = false` in `data.js`). On the live site, sales are normal WooCommerce sale prices, so nothing expires by accident. The homepage headings and buttons ("Shop the sale", "25% off bestsellers") now only appear while a sale is on.
2. **Combos are never dearer than buying singles.** During a sitewide percentage sale, the singles were discounted but the combos weren't, so a combo could cost more than its pieces. Combo prices now follow the same rules, and the WordPress admin shows a warning if a combo is not cheaper than its pieces bought separately.
3. **Combo pricing is honest.** Combos showed a crossed-out "was" price, but that figure was never a past selling price (it is the pieces bought separately). It now reads "bought separately", with the saving shown as "Save R…". This also keeps the site clear of misleading-price complaints.
4. **One shoe-size format.** Sizes were written as both "UK 4–12" and "UK4–UK12". It is now UK4–UK12 everywhere.
5. **Size guide fits on phones.** The size tables pushed the page sideways on a 390px-wide phone. They now stay inside the screen.
6. **VIP sign-up tells the truth.** The design showed "You're in, here's your code" without sending anything. It now says the code will be emailed, and the form really sends (to the store's email, or to Mailchimp once connected).
7. **Free delivery is R799 everywhere.** The shipping policy said R1,000 while checkout gives free delivery from R799. Every mention now reads the figure from WooCommerce's shipping settings, so they can't drift apart again.
8. **Search button added.** The design had a search panel but nothing to open it except the "/" key. There is now a search icon in the header.
9. **No "wrong size? exchange it" promise on socks.** The product perks offered size exchanges on socks, but the exchange policy excludes socks for hygiene reasons. The perk is no longer shown on socks.
10. **No separate cart page.** The bag drawer already does what the cart page would, so the cart page goes straight to checkout. That removes a step, which matters because checkout was the slowest part of the old site.

11. **The preview stays out of Google.** The pages.dev preview tells search engines not to index it, so it can't compete with kupeactive.com.

## Added because the live store needs them

- Search results, a 404 page, and sign-in and account pages in the design's style.
- Checkout, order received and My Account pages styled to match (on a light panel so forms read clearly).
- Product structured data for Google (price, stock, brand) from WooCommerce.
- Spam protection on all forms (a hidden field plus a limit of 5 sends per 10 minutes).
- GA4 ecommerce tracking with the price actually paid. The old site sent R249 to GA when a customer paid the sale price.

## For Kupe to confirm (not changed)

- **Processing time.** The shipping policy says orders are processed in 1–2 business days, and in another place 2–5 business days. Which is right?
- **Size chart.** It doesn't cover XXS or the junior sock sizes. Measurements are needed for those.
- **Delivery fee.** The test setup uses a flat R120. Kupe's real courier rates are needed.
