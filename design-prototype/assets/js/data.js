/* Kupe Active — catalogue data.
   One entry per product FAMILY; each colour is a variant (the old site listed every colour as its own product).
   Prices are regular ZAR prices taken from the live store. `was` marks a fixed combo saving.
   Edit PROMO below to switch the sitewide discount on or off. */
(function () {
  'use strict';

  /* Images live in site/assets/img, mirroring the folder layout of the old store's media library. */
  var UP = 'assets/img/';

  /* Black November (25% off sitewide) ended on 30 Nov 2026, so the sitewide discount is off. */
  var PROMO = { active: false, label: 'Black November', pct: 25 };
  var FREE_SHIP = 799;

  /* hex = true product colour · tint = pale tile behind product photos · accent = bright version that reads on black */
  var COLOURS = {
    black:        { name: 'Black',      hex: '#151516', tint: '#D6D5D0', accent: '#FFFFFF' },
    white:        { name: 'White',      hex: '#FFFFFF', tint: '#E7E5DF', accent: '#FFFFFF' },
    grey:         { name: 'Grey',       hex: '#8D9299', tint: '#DCDEE1', accent: '#C3C7CE' },
    navy:         { name: 'Navy Blue',  hex: '#1C2B52', tint: '#CCD4E8', accent: '#7C9BEA' },
    blue:         { name: 'Blue',       hex: '#1E5BD6', tint: '#CFDDF8', accent: '#5B93FF' },
    'light-blue': { name: 'Light Blue', hex: '#7FBDEB', tint: '#D8EBF9', accent: '#8ECBFB' },
    green:        { name: 'Green',      hex: '#1FA14C', tint: '#CDEBD6', accent: '#3DD070' },
    lime:         { name: 'Lime',       hex: '#C8F031', tint: '#EBF8B5', accent: '#C8F031' },
    yellow:       { name: 'Yellow',     hex: '#FFD60A', tint: '#FFF1AD', accent: '#FFD60A' },
    orange:       { name: 'Orange',     hex: '#FF7A1A', tint: '#FFDCC3', accent: '#FF8A33' },
    red:          { name: 'Red',        hex: '#E22B2B', tint: '#F8CECE', accent: '#FF5A5A' },
    pink:         { name: 'Pink',       hex: '#FF4FA3', tint: '#FFD3E8', accent: '#FF66B0' },
    purple:       { name: 'Purple',     hex: '#6C3FA3', tint: '#DED1EF', accent: '#B08AF0' },
    maroon:       { name: 'Maroon',     hex: '#7B1E33', tint: '#E9CBD3', accent: '#E0647F' },
    /* two-tone headwear */
    'pink-white':  { name: 'Pink / White',  hex: '#FF4FA3', hex2: '#FFFFFF', tint: '#FFD3E8' },
    'navy-white':  { name: 'Navy / White',  hex: '#1C2B52', hex2: '#FFFFFF', tint: '#CCD4E8' },
    'white-black': { name: 'White / Black', hex: '#FFFFFF', hex2: '#151516', tint: '#E7E5DF' },
    'black-pink':  { name: 'Black / Pink',  hex: '#151516', hex2: '#FF4FA3', tint: '#E4D4DC' },
    'black-lime':  { name: 'Black / Lime',  hex: '#151516', hex2: '#C8F031', tint: '#E3E8CC' },
    'black-white': { name: 'Black / White', hex: '#151516', hex2: '#FFFFFF', tint: '#D6D5D0' },
    multi:         { name: 'Your choice',   hex: '#151516', tint: '#E4E2DC', multi: true }
  };

  /* The 14 core colours, in rainbow order — drives the “Pick your fire” selector. */
  var CORE = ['black', 'white', 'grey', 'navy', 'blue', 'light-blue', 'green', 'lime', 'yellow', 'orange', 'red', 'pink', 'purple', 'maroon'];

  var CATEGORIES = [
    { id: 'socks',    name: 'Grip Socks',          short: 'Socks',    nav: 'Grip Socks',    blurb: 'SA’s No.1 grip sock.', img: '2024/12/Socks-683x1024.webp' },
    { id: 'skins',    name: 'Skins & Base Layers', short: 'Skins',    nav: 'Baselayer / Skins',    blurb: 'Fitted, sweat-wicking, UV-protective layers with four-way stretch.',       img: '2024/12/Long-Sleeve-Skins-683x1024.webp' },
    { id: 'headwear', name: 'Caps & Visors',       short: 'Headwear', nav: 'Anti-Sweat Caps', blurb: 'Anti-sweat caps and visors that keep you cool and focused.',               img: '2025/11/7264eb71-b97d-4b78-8d4f-99b7e1382429-690dafc0a09f3-683x1024.webp' },
    { id: 'towels',   name: 'Sweat Towels',        short: 'Towels',   nav: 'Kupe Dry Sweat Towels',   blurb: 'Ultra-absorbent, quick-dry towels that pack down small.',                  img: '2025/12/Kupe-Active-Sweat-Towels-1024x585.webp' },
    { id: 'combos',   name: 'Combos',              short: 'Combos',   nav: 'Sales & Combos', blurb: 'Bundle socks and skins and save more on every piece.',                           img: '2024/05/Short-Skins-Home.webp' }
  ];

  /* file-name fragments used by the live media library */
  var CALF = { black: 'Black', blue: 'Blue', green: 'Green', grey: 'Grey', 'light-blue': 'Light-Blue', lime: 'Bright-Green', maroon: 'Maroon', navy: 'Navy-Blue', orange: 'Orange', pink: 'Pink', purple: 'Purple', red: 'Red', white: 'White', yellow: 'Yellow' };
  var TOP = { black: '2023/09/Long-Top-1', blue: '2023/09/Long-Top-2', lime: '2023/09/Long-Top-3', grey: '2023/09/Long-Top-4', green: '2023/09/Long-Top-5', maroon: '2023/09/Long-Top-6', navy: '2023/09/Long-Top-7', orange: '2023/09/Long-Top-8', purple: '2023/09/Long-Top-9', red: '2023/09/Long-Top-10', white: '2023/09/Long-Top-11', yellow: '2023/09/Long-Top-12', 'light-blue': '2024/03/Long-Top-4', pink: '2024/03/Long-Top-10' };
  var SHORT = { black: 'Short-Skins-3', blue: 'Kupe-Active-Short-Skins-Blue', green: 'Short-Skins-7', grey: 'Short-Skins-6', 'light-blue': 'Short-Skins-1', lime: 'Short-Skins-5', maroon: 'Short-Skins-8', navy: 'Short-Skins-9', orange: 'Short-Skins-10', pink: 'Short-Skins-2', purple: 'Short-Skins-11', red: 'Short-Skins-12', white: 'Short-Skins-13', yellow: 'Short-Skins-14' };

  function calfVariants() {
    return CORE.map(function (c) {
      var f = '2023/09/Grip-Socks-' + CALF[c] + '-';
      return { c: c, img: f + '4.webp', gal: [f + '1.webp', f + '3.webp', f + '2.webp', f + '5.webp'] };
    });
  }
  function headwear(kind, oos) {
    return ['black-white', 'black-lime', 'black-pink', 'white-black', 'navy-white', 'pink-white'].map(function (c) {
      var part = c.split('-').map(function (s) { return s.charAt(0).toUpperCase() + s.slice(1); }).join('_');
      var f = '2025/11/Anti-Sweat-Sports-' + kind + '-' + part;
      return { c: c, img: f + '.webp', gal: [f + '-2.webp', f + '-3.webp', f + '-4.webp', '2025/11/Anti-Sweat-Sports-' + kind + '-Strap.webp'], out: oos.indexOf(c) > -1 };
    });
  }
  function knee(c, name, main) {
    var f = '2024/08/Knee-Socks-' + name + '-';
    return { c: c, img: f + main + '.webp', gal: [1, 2, 3, 4].filter(function (n) { return n !== main; }).map(function (n) { return f + n + '.webp'; }) };
  }
  function secret(c, name) {
    var f = '2024/05/' + name + '-Secret-';
    return { c: c, img: f + 'Instep-1024x1024.webp', gal: [f + 'Undergrip.webp', f + 'Side.webp', f + 'Raised-Grip.webp', f + 'Front.webp'] };
  }
  function kidz(c, name) {
    var f = '2025/10/Grip-Socks-Kidz-' + name + '-';
    return { c: c, img: f + '1.webp', gal: [f + '2.webp', f + '3.webp', f + '4.webp', f + '5.webp'] };
  }

  var SOCK_COLOURS = CORE.map(function (c) { return COLOURS[c].name; });
  var ADULT = ['XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL'];

  var PRODUCTS = [
    /* ───────── Grip socks ───────── */
    {
      id: 'calf-grip-socks', cat: 'socks', name: 'Calf Grip Socks', kicker: 'SA’s No.1 grip sock', price: 249, badge: 'Bestseller',
      blurb: 'Strategically placed rubber grips lock your feet in place — reducing movement, preventing blisters and boosting performance across any sport. From dynamic cuts to explosive sprints, they’re your edge on the pitch, court or gym floor.',
      features: ['Calf-length fit for style and support', 'Anti-slip rubber grips for max stability', 'Compression improves circulation', 'Blister-free comfort with every wear', 'Trusted by pros, loved by athletes across all sports'],
      fit: 'One size fits most (UK4–UK12)', sign: 'Stay locked in. Stay ahead.',
      variants: calfVariants()
    },
    {
      id: 'ankle-grip-socks', cat: 'socks', name: 'Ankle Grip Socks', kicker: 'Low profile, full grip', price: 249,
      blurb: 'Built for speed, agility and all-day comfort. Low-profile ankle coverage and strategically placed rubber grips keep your feet secure — no slipping, no blisters, just pure performance.',
      features: ['Sleek ankle-length fit', 'Anti-slip rubber grips for max control', 'Compression improves circulation', 'Blister-free comfort all day long', 'Trusted by athletes across every sport'],
      fit: 'One size fits most (UK4–UK12)', sign: 'Minimal look. Maximum grip. All action.',
      variants: [
        { c: 'white', img: '2024/03/Ankle-Grip-Socks-White-3.webp', gal: ['2024/03/Ankle-Grip-Socks-White-1.webp', '2024/03/Ankle-Grip-Socks-White-2.webp'] },
        { c: 'black', img: '2025/12/DSC08517-1-1024x1024.webp', gal: ['2025/12/DSC08530-1-1024x1024.webp', '2025/12/DSC08518-1-1024x1024.webp'] }
      ]
    },
    {
      id: 'secret-grip-socks', cat: 'socks', name: 'Secret Grip Socks', kicker: 'Hidden below the shoe line', price: 249,
      blurb: 'Designed to stay hidden just above your shoe line, these anti-slip socks use strategically placed rubber grips to stop sliding and eliminate blisters — all while delivering all-day comfort.',
      features: ['Low cut for discreet wear', 'Compression improves circulation', 'Anti-slip rubber grips prevent unwanted movement', 'Blister-free comfort and breathability', 'Trusted by athletes across every level'],
      fit: 'One size fits most (UK4–UK12)', sign: 'Low-key look. High-impact performance.',
      variants: [
        secret('black', 'Black'), secret('lime', 'Lime'), secret('orange', 'Orange'), secret('pink', 'Pink'),
        { c: 'white', img: '2024/03/Secret-Grip-Socks-White-2.webp', gal: ['2024/03/Secret-Grip-Socks-White-1.webp', '2024/03/Secret-Grip-Socks-White-3.webp'] }
      ]
    },
    {
      id: 'knee-grip-socks', cat: 'socks', name: 'Knee Grip Socks', kicker: 'Full coverage, full control', price: 299,
      blurb: 'A knee-length cut and targeted rubber grips lock your feet in place — no slipping, no blisters, just power and precision on every play.',
      features: ['Knee-length fit for full coverage and support', 'Compression improves circulation', 'Anti-slip rubber grips prevent foot movement', 'All-day comfort and blister protection', 'Worn and trusted by athletes in high-intensity sports'],
      fit: 'One size fits most (UK4–UK12)', sign: 'Stand tall. Stay locked in. Play your best.',
      variants: [knee('black', 'Black', 4), knee('white', 'White', 1), knee('lime', 'Lime', 4), knee('orange', 'Orange', 4), knee('maroon', 'Maroon', 4)]
    },
    {
      id: 'kidz-grip-socks', cat: 'socks', name: 'Kidz Grip Socks', kicker: 'Same grip, smaller feet', price: 199, tags: ['kidz'],
      blurb: 'The same strategically placed rubber grips as the adult sock, sized for young athletes — reducing movement, preventing blisters and boosting confidence in every sport.',
      features: ['Calf-length fit for style and support', 'Anti-slip rubber grips for max stability', 'Compression improves circulation', 'Blister-free comfort with every wear'],
      fit: 'Kidz sizing', sign: 'Stay locked in. Stay ahead.',
      variants: [kidz('black', 'Black'), kidz('white', 'White'), kidz('navy', 'Navy-Blue')]
    },

    /* ───────── Skins ───────── */
    {
      id: 'long-sleeve-skins', cat: 'skins', name: 'Long Sleeve Skins', kicker: 'All-weather base layer', price: 495, kidsPrice: 450,
      blurb: 'Built for athletes who demand performance, comfort and protection in every condition. Breathable, moisture-wicking fabric keeps you cool and dry, built-in UV protection shields your skin, and four-way stretch gives total freedom of movement.',
      features: ['Fitted, athletic cut', 'All-weather comfort', 'UV-protective, sweat-wicking fabric', 'Full mobility with four-way stretch'],
      fit: 'Junior 5–6 and 7–9, adult XXS–XXL', sign: 'Engineered to move. Styled to stand out.',
      sizes: ['5-6', '7-9'].concat(ADULT), kidsSizes: ['5-6', '7-9'],
      variants: CORE.map(function (c) { return { c: c, img: TOP[c] + '.webp' }; })
    },
    {
      id: 'short-skins', cat: 'skins', name: 'Short Skins', kicker: 'Move with purpose', price: 395, kidsPrice: 350,
      blurb: 'Designed for athletes who need freedom, flexibility and a clean, fitted look. A slim cut and stretch-enhanced fabric move with you — never against you — while moisture-wicking keeps you dry and focused.',
      features: ['Fitted, performance-ready design', 'Stretch fabric for total freedom of movement', 'Moisture-wicking to keep you dry and fresh', 'Shields skin from the elements', 'Prevents chafing'],
      fit: 'Junior 5–6 and 7–9, adult XXS–XXL', sign: 'Your fit. Your freedom. Your fire.',
      sizes: ['5-6', '7-9'].concat(ADULT), kidsSizes: ['5-6', '7-9'],
      variants: CORE.map(function (c) { return { c: c, img: '2023/09/' + SHORT[c] + '.webp' }; })
    },
    {
      id: 'three-quarter-skins', cat: 'skins', name: '3/4 Skins', kicker: 'Below-the-knee cut', price: 449, kidsPrice: 400,
      blurb: 'A below-the-knee cut for the perfect balance of coverage and flexibility. Premium stretch fabric moves effortlessly with your body while moisture-wicking tech keeps you cool, dry and locked in.',
      features: ['Performance-fit ¾ length design', 'Flexible stretch fabric for total freedom', 'Moisture-wicking for cool, dry comfort', 'Shields skin from harsh elements'],
      fit: 'Junior 5–6 to 13–15, adult S–L', sign: 'Built to perform. Made to last.',
      sizes: ['5-6', '7-9', '10-12', '13-15', 'S', 'M', 'L'], kidsSizes: ['5-6', '7-9'],
      variants: [{ c: 'black', img: '2023/09/34-Tights.webp' }, { c: 'grey', img: '2026/02/3-quarters-grey-front.webp' }]
    },
    {
      id: 'long-skins', cat: 'skins', name: 'Long Skins', kicker: 'Full-length coverage', price: 495, kidsPrice: 450,
      blurb: 'Full-length coverage in lightweight, stretchable fabric that moves as hard as you do. They wick away sweat, breathe easy and keep you cool and dry — no matter the grind.',
      features: ['Full-length fit for complete coverage', 'Flexible stretch fabric for zero-restriction movement', 'Breathable and moisture-wicking for lasting comfort', 'Ideal for all-weather training'],
      fit: 'Junior 5–6 to 13–15, adult XS–XL', sign: 'Train harder. Stay fresher. Feel better.',
      sizes: ['5-6', '7-9', '10-12', '13-15', 'XS', 'S', 'M', 'L', 'XL'], kidsSizes: ['5-6', '7-9'],
      variants: [
        { c: 'black', img: '2023/09/Long-Tights-1.webp' }, { c: 'grey', img: '2023/09/Long-Tights-2.webp' },
        { c: 'blue', img: '2026/02/longs-blue-front.webp' }, { c: 'red', img: '2023/09/Long-Tights-4.webp' },
        { c: 'white', img: '2023/09/Long-Tights-5.webp' }, { c: 'navy', img: '2023/09/Long-Tights-3.webp', out: true }
      ]
    },

    /* ───────── Headwear ───────── */
    {
      id: 'anti-sweat-cap', cat: 'headwear', name: 'Anti-Sweat Sports Cap', kicker: 'Train harder, stay cooler', price: 349, badge: 'New',
      blurb: 'Moisture-wicking fabric and a breathable design fight sweat build-up, while the curved visor blocks glare and sharpens visibility. Unisex.',
      features: ['Moisture-wicking fabric keeps sweat at bay', 'Lightweight and breathable for max comfort', 'Adjustable back strap for a secure fit', 'Curved visor for sun protection', 'Unisex design'],
      fit: 'One size, adjustable strap', sign: 'Focused. Fresh. Whatever the workout.',
      variants: headwear('Cap', ['white-black', 'black-lime'])
    },
    {
      id: 'anti-sweat-visor', cat: 'headwear', name: 'Anti-Sweat Sports Visor', kicker: 'Open-top airflow', price: 349, badge: 'New',
      blurb: 'An open-top design boosts airflow while the inner sweatband keeps moisture away from your eyes. Unisex.',
      features: ['Moisture-wicking inner band absorbs sweat', 'Open top for superior ventilation', 'Adjustable strap ensures a secure fit', 'Lightweight and flexible design'],
      fit: 'One size, adjustable strap', sign: 'Train in total comfort.',
      variants: headwear('Visor', ['pink-white', 'black-pink'])
    },

    /* ───────── Towels ───────── */
    {
      id: 'quick-dry-sweat-towel', cat: 'towels', name: 'Quick Dry Sweat Towel', kicker: 'Built to keep you dry', price: 199, badge: 'New',
      blurb: 'Designed for game days, training days and everything in between. Ultra-absorbent, fast-drying and easy to pack — the towel you’ll reach for every session.',
      features: ['Ultra-absorbent fabric dries you off fast', 'Quick-dry technology for that fresh-towel feeling', 'Lightweight and durable for daily training or travel', 'Elastic band for compact, easy carry', 'Soft on skin, tough enough for repeated use'],
      fit: 'One size', sign: 'Ideal for any activity.',
      variants: [
        { c: 'black', img: '2026/02/sweat-towel-black-flow-1024x1024.webp', gal: ['2026/02/Sweat-towel-black-front-1024x1024.webp'] },
        { c: 'pink', img: '2026/02/sweat-towel-pink-flow-1024x1024.webp' }
      ]
    },

    /* ───────── Combos ───────── */
    {
      id: 'doubles-combo', cat: 'combos', name: 'Doubles Combo', kicker: '2 pairs of calf grip socks', price: 419, was: 498, pairs: 2,
      blurb: 'Two pairs of SA’s No.1 grip sock. Calf-length, with strategically placed rubber nodes for maximum grip and unmatched stability during quick movements.',
      features: ['2 pairs of Kupe anti-slip calf grip socks', 'Pick any of the 14 colours', 'Fits UK4–UK12'],
      fit: 'One size (UK4–UK12)', sign: 'Gear up. Push forward.',
      variants: CORE.map(function (c) { return { c: c, img: '2026/08/Doubles-Combo.jpeg' }; }), sameImage: true
    },
    {
      id: 'relay-combo', cat: 'combos', name: 'Relay Combo', kicker: '4 pairs of calf grip socks', price: 749, was: 996, pairs: 4, badge: 'Most popular',
      blurb: 'Four pairs of SA’s No.1 grip sock — enough to rotate through a full week of training without doing laundry mid-week.',
      features: ['4 pairs of Kupe anti-slip calf grip socks', 'Pick any of the 14 colours', 'Fits UK4–UK12'],
      fit: 'One size (UK4–UK12)', sign: 'Gear up. Push forward.',
      variants: CORE.map(function (c) { return { c: c, img: '2026/08/Relay-Combo.jpeg' }; }), sameImage: true
    },
    {
      id: 'team-combo', cat: 'combos', name: 'Team Combo', kicker: '11 pairs of calf grip socks', price: 1979, was: 2739, pairs: 11,
      blurb: 'Eleven pairs — kit out the whole starting line-up in one go.',
      features: ['11 pairs of Kupe anti-slip calf grip socks', 'Pick any of the 14 colours', 'Fits UK4–UK12'],
      fit: 'One size (UK4–UK12)', sign: 'One team. One grip.',
      variants: CORE.map(function (c) { return { c: c, img: '2026/08/Team-Combo.jpeg' }; }), sameImage: true
    },
    {
      id: 'mix-match-combo', cat: 'combos', name: 'Mix & Match Combo', kicker: '1 top + 1 shorts + 1 pair of socks', price: 999, was: 1139,
      blurb: 'Choose any long sleeve skin, any short skin and any pair of calf grip socks — a powerhouse trio for comfort, support and performance.',
      features: ['1 × Long Sleeve Skins — 14 colours, XXS–XXL', '1 × Short Skins — 14 colours, XXS–XXL', '1 × pair of calf grip socks — 14 colours'],
      fit: 'Choose a size for each piece', sign: 'Your kit. Your colours.',
      variants: [{ c: 'multi', img: '2025/03/Kupe-Active-Combo.webp' }],
      selects: [
        { id: 'top-colour', label: 'Top colour', values: SOCK_COLOURS }, { id: 'top-size', label: 'Top size', values: ADULT },
        { id: 'shorts-colour', label: 'Shorts colour', values: SOCK_COLOURS }, { id: 'shorts-size', label: 'Shorts size', values: ADULT },
        { id: 'socks-colour', label: 'Sock colour', values: SOCK_COLOURS }
      ]
    },
    {
      id: 'colour-kit-combo', cat: 'combos', name: 'Full Kit Combo', kicker: 'Matching top, shorts and socks', price: 899, was: 1139,
      blurb: 'A matching long sleeve skin, short skin and pair of calf grip socks in one colour. The complete Kupe kit at the best price per piece.',
      features: ['1 × Long Sleeve Skins', '1 × Short Skins', '1 × pair of calf grip socks', 'All three in your chosen colour'],
      fit: 'Choose a size for the top and the shorts', sign: 'Head to toe. One colour.',
      variants: [
        { c: 'navy', img: '2026/10/Navy-Full-set-combo-768x768.webp' }, { c: 'pink', img: '2026/10/Pink-Full-set-combo-768x768.webp' },
        { c: 'light-blue', img: '2026/10/Light-Blue-Full-set-combo-768x768.webp' }, { c: 'maroon', img: '2025/04/maroon-combo-latest-768x768.webp' }
      ],
      selects: [
        { id: 'top-size', label: 'Top size', values: ['5-6', '7-9', '10-12', 'XS', 'S', 'M', 'L', 'XL', 'XXL'] },
        { id: 'shorts-size', label: 'Shorts size', values: ['10-12', 'XS', 'S', 'M', 'L', 'XL'] }
      ]
    },
    {
      id: 'secret-combo', cat: 'combos', name: 'Secret Sock Combo', kicker: '3 pairs of secret grip socks', price: 599, was: 747, pairs: 3,
      blurb: 'Three pairs of the low-cut secret grip sock — hidden below the shoe line, locked in on every step.',
      features: ['3 pairs of secret grip socks', 'One colour per combo', 'One size fits most (UK4–UK12)'],
      fit: 'One size fits most (UK4–UK12)', sign: 'Low-key look. High-impact performance.',
      variants: [{ c: 'black', img: '2025/10/11-768x768.webp' }, { c: 'white', img: '2025/10/10-768x768.webp' }]
    }
  ];

  window.KUPE = {
    uploads: UP, promo: PROMO, freeShip: FREE_SHIP,
    colours: COLOURS, core: CORE, categories: CATEGORIES, products: PRODUCTS,
    contact: {
      phone: '010 498 6228', tel: '+27104986228', email: 'info@kupeactive.com',
      address: '3 Suttie Ave, Halfway House, Midrand, 1685',
      map: 'https://www.google.com/maps/search/?api=1&query=Kupe+Active+3+Suttie+Ave+Halfway+House+Midrand',
      social: {
        Instagram: 'https://www.instagram.com/kupe_active/', Facebook: 'https://www.facebook.com/KupeActive',
        TikTok: 'https://www.tiktok.com/@kupe_active',
        YouTube: 'https://www.youtube.com/@Kupe_Active'
      },
      legal: {
        'Size guide': 'size-guide.html',
        'Exchange policy': 'exchange-policy.html', 'Shipping policy': 'shipping-policy.html',
        'Privacy policy': 'privacy-policy.html', 'Terms of service': 'terms-of-service.html'
      }
    }
  };
})();
