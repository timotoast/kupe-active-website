/* Kupe Active — site behaviour (no dependencies).
   Sections: helpers · theme · chrome (header/footer/dialogs) · cart · cards · quick add · search ·
   motion · page inits (home / shop / product / stockists) · forms */
(() => {
  'use strict';

  const K = window.KUPE;
  if (!K) return;

  /* ───────────────────────── helpers ───────────────────────── */
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const up = p => K.uploads + p;
  const sized = (p, n) => /-\d+x\d+\.\w+$/.test(p) ? p.replace(/-\d+x\d+(\.\w+)$/, `-${n}x${n}$1`) : p.replace(/(\.\w+)$/, `-${n}x${n}$1`);
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;
  const round2 = n => Math.round(n * 100) / 100;
  const money = n => {
    const [a, b] = round2(n).toFixed(2).replace(/\.00$/, '').split('.');
    return 'R' + a.replace(/\B(?=(\d{3})+(?!\d))/g, ',') + (b ? '.' + b : '');
  };
  const store = {
    get(k, d) { try { const v = JSON.parse(localStorage.getItem(k)); return v == null ? d : v; } catch (e) { return d; } },
    set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) { /* private mode */ } }
  };
  const params = new URLSearchParams(location.search);
  const page = document.body.dataset.page || '';

  const ICON = {
    search: '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/>',
    instagram: '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.3 6.7h.01"/>',
    facebook: '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
    tiktok: '<path d="M14 3v11.2a4.2 4.2 0 1 1-4.2-4.2"/><path d="M14 3c.3 2.9 2.3 4.9 5.2 5.2"/>',
    youtube: '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><path d="M9.75 15.02l5.75-3.27-5.75-3.27v6.54z"/>',
    bag: '<path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V7a3 3 0 0 1 6 0v1"/>',
    bagPlus: '<path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V7a3 3 0 0 1 6 0v1"/><path d="M12 11.5v5M9.5 14h5"/>',
    menu: '<path d="M4 8h16M4 16h16"/>',
    x: '<path d="M6 6l12 12M18 6L6 18"/>',
    arrow: '<path d="M5 12h14M13 6l6 6-6 6"/>',
    arrowUR: '<path d="M7 17L17 7M8 7h9v9"/>',
    plus: '<path d="M12 5v14M5 12h14"/>',
    minus: '<path d="M5 12h14"/>',
    check: '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
    chev: '<path d="M6 9l6 6 6-6"/>',
    truck: '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="17.5" cy="17.5" r="1.5"/>',
    swap: '<path d="M4 8h13l-3-3M20 16H7l3 3"/>',
    pin: '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    alert: '<circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/>',
    pause: '<path d="M9 6v12M15 6v12"/>',
    play: '<path d="M8 6l10 6-10 6z"/>',
    user: '<circle cx="12" cy="8.5" r="3.75"/><path d="M4.5 20c1.2-3.6 4-5.5 7.5-5.5s6.3 1.9 7.5 5.5"/>'
  };
  const icon = n => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">${ICON[n]}</svg>`;

  const LOGO_D = 'M8.09.06l416.44,212.99L0,429.26h165.3l266.16-136.45s54.62-19.94,54.62-81.21-65.31-82.94-65.31-82.94L170.22.06H8.09ZM505.74,429.26h73.55V.06h-73.55v429.2ZM914.22,0l-250.56,128.6s-65.31,21.67-65.31,82.94,54.62,81.21,54.62,81.21l266.16,136.45h165.3l-424.53-216.21L1076.34,0h-162.13Z';
  const logo = id => `<svg viewBox="0 0 1084.43 429.26" aria-hidden="true" focusable="false">${id ? `<defs><linearGradient id="${id}" x1="0" x2="1084" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#545eaa"/><stop offset=".25" stop-color="#b44198"/><stop offset=".5" stop-color="#d22730"/><stop offset=".72" stop-color="#fbad18"/><stop offset=".88" stop-color="#dfe32d"/><stop offset="1" stop-color="#61bb46"/></linearGradient></defs>` : ''}<path fill="${id ? `url(#${id})` : 'currentColor'}" d="${LOGO_D}"/></svg>`;

  /* ───────────────────────── catalogue helpers ───────────────────────── */
  const product = id => K.products.find(p => p.id === id);
  const colour = c => K.colours[c] || K.colours.multi;
  const category = id => K.categories.find(c => c.id === id);
  const swBg = c => {
    const k = colour(c);
    if (k.multi) return 'conic-gradient(#61bb46,#545eaa,#b44198,#d22730,#fbad18,#dfe32d,#61bb46)';
    return k.hex2 ? `linear-gradient(135deg, ${k.hex} 50%, ${k.hex2} 50%)` : k.hex;
  };
  const pickVariant = (p, pref) => p.variants.find(v => v.c === pref && !v.out) || p.variants.find(v => !v.out) || p.variants[0];
  const inStock = p => p.variants.filter(v => !v.out);
  const purl = (p, c) => `product.html?id=${p.id}${c && c !== 'multi' ? `&colour=${c}` : ''}`;
  const basePrice = (p, size) => (size && p.kidsPrice && p.kidsSizes && p.kidsSizes.includes(size)) ? p.kidsPrice : p.price;
  const priceOf = (p, size) => {
    /* Combos: the sitewide discount applies to them too, so a combo is never dearer than buying the pairs on their own. */
    if (p.was) return K.promo.active ? { now: round2(p.price * (1 - K.promo.pct / 100)), was: p.was } : { now: p.price, was: p.was };
    const b = basePrice(p, size);
    return K.promo.active ? { now: round2(b * (1 - K.promo.pct / 100)), was: b } : { now: b };
  };
  const fromPrice = p => (p.kidsPrice ? priceOf(p, p.kidsSizes[0]) : priceOf(p));
  const hasRange = p => !!p.kidsPrice;
  const priceHTML = (pr, from) => `<span class="price">${from ? '<small>From</small> ' : ''}<b>${money(pr.now)}</b>${pr.was ? ` <s><span class="sr">was </span>${money(pr.was)}</s>` : ''}</span>`;
  const saving = p => (p.was ? `Save ${money(p.was - priceOf(p).now)}` : (K.promo.active ? `−${K.promo.pct}%` : ''));
  const imgTag = (path, alt, extra = '') => `<img src="${up(path)}" alt="${esc(alt)}" width="800" height="800" loading="lazy" decoding="async" ${extra}>`;

  /* ───────────────────────── theme: “Pick your fire” ───────────────────────── */
  const FIRE_KEY = 'kupe.fire';
  /* The colour picker was removed for a calmer page: the site always uses the brand lime,
     and any colour saved by the old picker is cleared. */
  let fire = 'lime';
  try { localStorage.removeItem(FIRE_KEY); } catch (e) { /* private mode */ }
  const fireListeners = [];
  function setFire(id, persist = true) {
    if (!K.core.includes(id)) return;
    fire = id;
    const c = colour(id);
    const root = document.documentElement.style;
    root.setProperty('--fire', c.accent);
    root.setProperty('--tint', c.tint);
    if (persist) store.set(FIRE_KEY, { id, accent: c.accent, tint: c.tint });
    $$('[data-fire-name]').forEach(el => { el.textContent = c.name; });
    fireListeners.forEach(fn => fn(id));
  }

  /* ───────────────────────── chrome: header, footer, dialogs ───────────────────────── */
  function renderChrome() {
    const cats = K.categories;
    const here = location.pathname.split('/').pop() || 'index.html';
    const cur = (file, cat) => (here === file && (cat ? params.get('cat') === cat : true)) ? ' aria-current="page"' : '';
    const promo = K.promo.active ? `<span><b>${esc(K.promo.label)}</b> — ${K.promo.pct}% off sitewide</span>` : '';

    const fromOf = c => Math.min(...K.products.filter(p => p.cat === c.id).map(p => fromPrice(p).now));
    const gearItem = c => `<li><a class="gear__item" href="shop.html?cat=${c.id}"${cur('shop.html', c.id)}>
          <span class="gear__thumb"><img src="${up(c.img)}" alt="" loading="lazy"></span>
          <span class="gear__text"><b>${esc(c.nav)}</b><small>From ${money(fromOf(c))}</small></span>
          ${c.id === 'combos' ? '<span class="pill pill--sale">Sale</span>' : ''}
        </a></li>`;
    const onGear = here === 'gear.html' || here === 'shop.html' || here === 'product.html';

    const head = $('#site-header');
    if (head) {
      head.outerHTML = `
<div class="announce${K.promo.active ? ' announce--sale' : ''}" role="region" aria-label="Current offers">${promo}<span>Free SA shipping over ${money(K.freeShip)}</span></div>
<header class="site-header" id="top">
  <div class="wrap site-header__in">
    <a class="brand" href="index.html" aria-label="Kupe Active — home">${logo('lg-head')}<span>Kupe Active</span></a>
    <nav class="nav" aria-label="Main">
      <ul>
        <li><a href="index.html"${cur('index.html')}>Home</a></li>
        <li class="has-gear" data-gear>
          <a class="nav__btn" href="gear.html"${onGear ? ' data-current' : ''}>Gear ${icon('chev')}</a>
          <div class="gear" id="gear-menu">
            <ul class="gear__list">${cats.map(gearItem).join('')}</ul>
            <a class="gear__all" href="shop.html">Shop all gear ${icon('arrow')}</a>
          </div>
        </li>
        <li><a href="about.html"${cur('about.html')}>Story</a></li>
        <li><a href="contact.html"${cur('contact.html')}>Contact</a></li>
      </ul>
    </nav>
    <div class="header-tools">
      <button class="icon-btn" type="button" data-open="search" aria-label="Search products">${icon('search')}</button>
      <a class="icon-btn" href="account.html" aria-label="My account"${cur('account.html')}>${icon('user')}</a>
      <button class="icon-btn" type="button" data-open="cart" data-cart-btn aria-label="Open bag">${icon('bag')}<span class="cart-count num" data-count="0" aria-hidden="true">0</span></button>
      <button class="icon-btn burger" type="button" data-open="menu" aria-label="Open menu">${icon('menu')}</button>
    </div>
  </div>
</header>`;

      /* Gear: the word itself opens the Gear page; its dropdown opens on hover or keyboard focus (CSS). Escape closes it. */
      $$('[data-gear]').forEach(gear => gear.addEventListener('keydown', e => { if (e.key === 'Escape' && gear.contains(document.activeElement)) document.activeElement.blur(); }));
    }

    const foot = $('#site-footer');
    if (foot) {
      const ct = K.contact;
      foot.outerHTML = `
<footer class="site-footer">
  <div class="wrap">
    <div class="footer__grid">
      <div class="footer__lead">
        <a class="brand" href="index.html" aria-label="Kupe Active — home">${logo('lg-foot')}<span>Kupe Active</span></a>
        <div class="footer__social">
          <p class="mono footer__follow">Follow us on social</p>
          <ul class="socials">
            ${Object.entries(ct.social).map(([n, u]) => `<li><a class="social" href="${u}" target="_blank" rel="noopener" title="${n}" aria-label="${n} (opens in a new tab)">${icon(n.toLowerCase())}</a></li>`).join('')}
          </ul>
        </div>
      </div>
      <nav aria-label="Shop links"><h2>Shop</h2><ul>
        <li><a href="shop.html">All gear</a></li>
      </ul></nav>
      <nav aria-label="Company links"><h2>Company</h2><ul>
        <li><a href="about.html">Story</a></li>
        <li><a href="reseller.html">Become a reseller</a></li>
      </ul></nav>
      <nav aria-label="Help links"><h2>Help</h2><ul>
        ${(h => { h.splice(3, 0, ['Find a store', 'stockists.html']); return h; })(Object.entries(ct.legal)).map(([n, u]) => `<li><a href="${u}">${n}</a></li>`).join('')}
      </ul></nav>
      <div><h2>Talk to us</h2><address>
        <a href="contact.html">Contact</a>
        <a href="tel:${ct.tel}">${ct.phone}</a>
        <a href="mailto:${ct.email}">${ct.email}</a>
        <a href="${ct.map}" target="_blank" rel="noopener">${esc(ct.address)}</a>
      </address></div>
    </div>
  </div>
  <div class="footer__wordwrap" aria-hidden="true"><span class="footer__word display">Kupe Active</span></div>
  <div class="wrap footer__base">
    <span>© ${new Date().getFullYear()} Kupe Active. All rights reserved.</span>
    <span>Believe in your fire.®</span>
  </div>
</footer>`;
    }

    document.body.insertAdjacentHTML('beforeend', `
<dialog class="drawer" id="cart" aria-labelledby="cart-title">
  <div class="drawer__head">
    <h2 class="drawer__title" id="cart-title">Your bag</h2>
    <button class="icon-btn" type="button" data-close aria-label="Close bag">${icon('x')}</button>
  </div>
  <div class="ship-meter" data-ship></div>
  <div class="drawer__body" data-cart-items></div>
  <div class="drawer__foot" data-cart-foot></div>
</dialog>

<dialog class="menu" id="menu" aria-label="Menu">
  <div class="menu__head">
    <a class="brand" href="index.html" aria-label="Kupe Active — home">${logo('lg-menu')}<span>Kupe Active</span></a>
    <button class="icon-btn" type="button" data-close aria-label="Close menu">${icon('x')}</button>
  </div>
  <div class="menu__body">
    <nav class="menu__main" aria-label="Main">
      <a class="display" href="index.html">Home</a>
      <a class="display" href="gear.html">Gear</a>
      <ul class="gear__list gear__list--menu">${cats.map(gearItem).join('')}</ul>
      <a class="display" href="about.html">Story</a>
      <a class="display" href="contact.html">Contact</a>
    </nav>
    <nav class="menu__sub" aria-label="Account">
      <a href="account.html">${icon('user')} My account</a><a href="shop.html">Shop all gear</a>
    </nav>
  </div>
</dialog>

<dialog class="search" id="search" aria-label="Search products">
  <form class="search__bar" role="search" onsubmit="return false">
    ${icon('search')}
    <label class="sr" for="q">Search products</label>
    <input id="q" type="search" placeholder="Search socks, skins, colours…" autocomplete="off" enterkeyhint="search">
    <button class="icon-btn" type="button" data-close aria-label="Close search">${icon('x')}</button>
  </form>
  <div class="search__results" data-results aria-live="polite"></div>
</dialog>

<dialog class="sheet" id="quick" aria-labelledby="quick-title"></dialog>
<div class="toasts" aria-live="polite" aria-atomic="false"></div>`);
  }

  /* dialogs: open / close / backdrop click */
  function openDialog(id) {
    const d = document.getElementById(id);
    if (!d || d.open) return;
    $$('dialog[open]').forEach(o => o.close());
    d.showModal();
    if (id === 'search') { renderSearch(''); const q = $('#q'); q.value = ''; q.focus(); }
  }
  document.addEventListener('click', e => {
    const opener = e.target.closest('[data-open]');
    if (opener) { openDialog(opener.dataset.open); return; }
    const closer = e.target.closest('[data-close]');
    if (closer) { const d = closer.closest('dialog'); if (d) d.close(); return; }
    if (e.target instanceof HTMLDialogElement && e.target.open) {
      const r = e.target.getBoundingClientRect();
      const inside = e.clientX >= r.left && e.clientX <= r.right && e.clientY >= r.top && e.clientY <= r.bottom;
      if (!inside) e.target.close();
    }
  });

  /* toast */
  function toast(msg) {
    const host = $('.toasts');
    if (!host) return;
    const t = document.createElement('div');
    t.className = 'toast';
    t.innerHTML = `${icon('check')}<span>${esc(msg)}</span>`;
    host.appendChild(t);
    setTimeout(() => { t.classList.add('is-out'); setTimeout(() => t.remove(), 320); }, 3600);
  }

  /* ───────────────────────── cart ───────────────────────── */
  const CART_KEY = 'kupe.cart';
  let cart = store.get(CART_KEY, []).filter(i => product(i.id));
  const lineKey = i => [i.id, i.c, i.size || '', i.opts || ''].join('|');
  const linePrice = i => priceOf(product(i.id), i.size).now;
  const cartCount = () => cart.reduce((n, i) => n + i.qty, 0);
  const cartTotal = () => round2(cart.reduce((n, i) => n + linePrice(i) * i.qty, 0));

  function addToCart(item, quiet) {
    const found = cart.find(i => lineKey(i) === lineKey(item));
    if (found) found.qty = Math.min(20, found.qty + item.qty); else cart.push(item);
    store.set(CART_KEY, cart);
    renderCart(true);
    if (!quiet) {
      const p = product(item.id);
      toast(`Added — ${p.name}${item.c !== 'multi' ? ', ' + colour(item.c).name : ''}`);
    }
  }

  function renderCart(bump) {
    const n = cartCount();
    const total = cartTotal();
    $$('.cart-count').forEach(el => {
      el.textContent = n; el.dataset.count = n;
      if (bump) { el.classList.remove('bump'); void el.offsetWidth; el.classList.add('bump'); }
    });
    $$('[data-cart-btn]').forEach(b => b.setAttribute('aria-label', `Open bag, ${n} item${n === 1 ? '' : 's'}`));

    const ship = $('[data-ship]'); const list = $('[data-cart-items]'); const foot = $('[data-cart-foot]');
    if (!list) return;
    const left = round2(K.freeShip - total);
    ship.classList.toggle('is-free', left <= 0 && n > 0);
    ship.style.setProperty('--p', n ? Math.min(1, total / K.freeShip) : 0);
    ship.innerHTML = `<p>${!n ? `Free SA shipping on orders over <b>${money(K.freeShip)}</b>` : left > 0 ? `You’re <b>${money(left)}</b> away from free shipping` : '<b>You’ve unlocked free SA shipping</b>'}</p><div class="ship-meter__bar" aria-hidden="true"><i></i></div>`;

    if (!n) {
      list.innerHTML = `<div class="empty"><p class="h3">Your bag is empty.</p><p>Start with SA’s No.1 grip sock — fourteen colours, one size.</p><a class="btn btn--ink" href="shop.html?cat=socks">Shop grip socks ${icon('arrow')}</a></div>`;
      foot.hidden = true;
      return;
    }
    foot.hidden = false;
    list.innerHTML = `<ul>${cart.map(i => {
      const p = product(i.id); const v = p.variants.find(x => x.c === i.c) || p.variants[0]; const c = colour(i.c);
      const meta = [i.c !== 'multi' ? c.name : '', i.size ? 'Size ' + i.size : '', i.opts || ''].filter(Boolean).join(' · ');
      return `<li class="line-item" data-key="${esc(lineKey(i))}">
        <a class="line-item__img" href="${purl(p, i.c)}" style="--tint:${c.tint}" tabindex="-1" aria-hidden="true"><img src="${up(v.img)}" alt="" loading="lazy"></a>
        <div>
          <a class="line-item__name" href="${purl(p, i.c)}">${esc(p.name)}</a>
          <p class="line-item__meta">${esc(meta)}</p>
          <div class="line-item__row">
            <div class="qty qty--sm" role="group" aria-label="Quantity for ${esc(p.name)}">
              <button type="button" data-qty="-1" aria-label="Decrease quantity">${icon('minus')}</button>
              <output class="num">${i.qty}</output>
              <button type="button" data-qty="1" aria-label="Increase quantity">${icon('plus')}</button>
            </div>
            <span class="line-item__price">${money(linePrice(i) * i.qty)}</span>
          </div>
          <button class="line-item__remove" type="button" data-remove>Remove</button>
        </div>
      </li>`;
    }).join('')}</ul>`;
    foot.innerHTML = `
      <div class="cart-total"><span>Subtotal</span><span class="num">${money(total)}</span></div>
      <p class="cart-note">${left > 0 ? 'Shipping is calculated at checkout.' : 'Free SA shipping applied.'} Prices include VAT.</p>
      <button class="btn btn--ink btn--block" type="button" data-checkout>Checkout ${icon('arrow')}</button>
      <p class="cart-note" data-checkout-note role="status"></p>`;
  }

  document.addEventListener('click', e => {
    const li = e.target.closest('.line-item');
    if (li) {
      const item = cart.find(i => lineKey(i) === li.dataset.key);
      if (!item) return;
      const q = e.target.closest('[data-qty]');
      if (q) {
        item.qty += Number(q.dataset.qty);
        if (item.qty < 1) cart = cart.filter(i => i !== item);
        else item.qty = Math.min(20, item.qty);
        store.set(CART_KEY, cart); renderCart();
        const again = $(`.line-item[data-key="${CSS.escape(li.dataset.key)}"] [data-qty="${q.dataset.qty}"]`);
        if (again) again.focus();
        return;
      }
      if (e.target.closest('[data-remove]')) {
        cart = cart.filter(i => i !== item);
        store.set(CART_KEY, cart); renderCart();
        toast(`Removed — ${product(item.id).name}`);
        const closeBtn = $('#cart [data-close]'); if (closeBtn) closeBtn.focus();
      }
      return;
    }
    if (e.target.closest('[data-checkout]')) {
      const note = $('[data-checkout-note]');
      if (note) note.textContent = 'Design preview: at launch this button opens the store’s existing WooCommerce checkout.';
    }
  });

  /* ───────────────────────── product cards ───────────────────────── */
  function cardHTML(p, pref, i = 0, flip = true) {
    const v = pickVariant(p, pref);
    const c = colour(v.c);
    const avail = inStock(p);
    const showDots = avail.length > 1 && !p.sameImage;
    const MAX = 5;
    const vs = showDots ? avail.slice().sort((a, b) => (b.c === v.c) - (a.c === v.c)).slice(0, MAX) : [];
    const badges = [saving(p) ? `<span class="pill pill--sale">${saving(p)}</span>` : '', p.badge ? `<span class="pill">${esc(p.badge)}</span>` : ''].join('');
    const quickLabel = (p.sizes || p.selects) ? `Choose options for ${p.name}` : `Add ${p.name} to bag`;
    return `
<article class="card reveal${flip ? ' card--flip' : ''}" data-id="${p.id}" data-colour="${v.c}"${flip ? ` data-base="${v.c}"` : ''} style="--i:${i % 4}">
  <div class="card__top">
    <div class="card__media tile" style="--tint:${flip ? '#FFFFFF' : c.tint}">${imgTag(v.img, '')}</div>
    <div class="card__badges">${badges}</div>
    <button class="card__add" type="button" data-quick aria-label="${esc(quickLabel)}">${icon('bagPlus')}</button>
  </div>
  <div class="card__body">
    <div class="card__row">
      <h3 class="card__name"><a href="${purl(p, v.c)}" data-card-link>${esc(p.name)}</a></h3>
      ${priceHTML(fromPrice(p), hasRange(p))}
    </div>
    ${p.cat === 'combos' ? `<p class="card__kicker">${esc(p.kicker)}${p.sameImage ? ` · ${avail.length} colours` : ''}</p>` : ''}
    ${showDots ? `<div class="card__dots" role="group" aria-label="Colours for ${esc(p.name)}">
      ${vs.map(x => `<button class="dot" type="button" data-c="${x.c}" aria-pressed="${x.c === v.c}" aria-label="${esc(colour(x.c).name)}" title="${esc(colour(x.c).name)}" style="--sw:${swBg(x.c)}"><i></i></button>`).join('')}
      ${avail.length > MAX ? `<span class="card__more num">+${avail.length - MAX}</span>` : ''}
    </div>` : ''}
  </div>
</article>`;
  }
  const renderCards = (host, list, pref, flip = true) => { host.innerHTML = list.map((p, i) => cardHTML(p, pref, i, flip)).join(''); flipInit(host); watch(host); };

  function setCardColour(card, c) {
    const p = product(card.dataset.id); const v = p.variants.find(x => x.c === c);
    if (!v) return;
    card.dataset.colour = c;
    const media = $('.card__media', card); const img = $('img', media);
    if (card.classList.contains('card--flip')) paintFlip(card, media, img, c, up(v.img));
    else { media.style.setProperty('--tint', colour(c).tint); swapImage(img, up(v.img)); }
    $('[data-card-link]', card).href = purl(p, c);
    $$('.dot', card).forEach(d => d.setAttribute('aria-pressed', String(d.dataset.c === c)));
  }
  /* ───────── photo cut-out: lets a white-background product photo sit on a black tile ─────────
     Background = near-white pixels connected to the edge of the photo; they are made transparent,
     so white products keep their own whites. Results are cached per image. If the photo cannot be
     read (e.g. served from another domain without permission) the promise rejects and the card stays on white. */
  const cutouts = new Map();
  function cutout(src) {
    if (cutouts.has(src)) return cutouts.get(src);
    const job = new Promise((resolve, reject) => {
      const im = new Image();
      im.crossOrigin = 'anonymous';
      im.onerror = () => reject(new Error('image'));
      im.onload = () => {
        try {
          const w = Math.min(700, im.naturalWidth); const h = Math.round(w * im.naturalHeight / im.naturalWidth); const n = w * h;
          const cv = document.createElement('canvas'); cv.width = w; cv.height = h;
          const cx = cv.getContext('2d', { willReadFrequently: true }); cx.drawImage(im, 0, 0, w, h);
          const data = cx.getImageData(0, 0, w, h); const d = data.data;
          const bg = new Uint8Array(n); const stack = [];
          const push = i => {
            if (bg[i]) return;
            const r = d[i * 4], g = d[i * 4 + 1], b = d[i * 4 + 2];
            const mn = Math.min(r, g, b);
            if (mn >= 246 && Math.max(r, g, b) - mn <= 12) { bg[i] = 1; stack.push(i); }
          };
          for (let x = 0; x < w; x++) { push(x); push(n - w + x); }
          for (let y = 0; y < h; y++) { push(y * w); push(y * w + w - 1); }
          while (stack.length) { const i = stack.pop(); const x = i % w; if (x > 0) push(i - 1); if (x < w - 1) push(i + 1); if (i >= w) push(i - w); if (i < n - w) push(i + w); }
          for (let i = 0; i < n; i++) if (bg[i]) d[i * 4 + 3] = 0;
          /* soften the cut edge so no white fringe is left around the product */
          for (let y = 1; y < h - 1; y++) for (let x = 1; x < w - 1; x++) {
            const i = y * w + x;
            if (bg[i] || !(bg[i - 1] || bg[i + 1] || bg[i - w] || bg[i + w])) continue;
            const mn = Math.min(d[i * 4], d[i * 4 + 1], d[i * 4 + 2]);
            if (mn > 150) d[i * 4 + 3] = Math.round(255 * (1 - (mn - 150) / 105 * .85));
          }
          cx.putImageData(data, 0, 0);
          cv.toBlob(b => (b ? resolve(URL.createObjectURL(b)) : reject(new Error('blob'))), 'image/png');
        } catch (e) { reject(e); }
      };
      im.src = src;
    });
    cutouts.set(src, job);
    return job;
  }

  /* Product cards everywhere: every colour sits on a white tile, except white, which gets a black tile so it shows. */
  const isWhite = c => c === 'white' || String(c).indexOf('white-') === 0;
  function paintFlip(card, media, img, c, src) {
    const dark = isWhite(c);
    const toWhite = () => { card.classList.remove('is-dark'); media.style.setProperty('--tint', '#FFFFFF'); };
    if (!dark) { toWhite(); swapImage(img, src); return; }
    img.classList.add('is-swapping');
    card.classList.add('is-dark');
    media.style.setProperty('--tint', '#0A0A0B');
    cutout(src).then(url => { if (card.dataset.colour === c) swapImage(img, url); }).catch(() => {
      if (card.dataset.colour !== c) return;
      toWhite();
      if (img.getAttribute('src') === src) img.classList.remove('is-swapping'); else swapImage(img, src);
    });
  }

  /* Product page photos: white tile for every colour; white products get black tiles with the photo cut out. */
  function pdpShow(main, img, src, dark) {
    const wrap = main.closest('.pdp');
    const tone = on => {
      if (wrap) wrap.classList.toggle('is-dark', on);
      const t = on ? '#0A0A0B' : '#FFFFFF';
      main.style.setProperty('--tint', t);
      $$('.pdp__thumb', wrap || document).forEach(b => b.style.setProperty('--tint', t));
    };
    img.dataset.want = src;
    if (!dark) { tone(false); swapImage(img, src); return; }
    tone(true);
    img.classList.add('is-swapping');
    cutout(src).then(url => { if (img.dataset.want === src) swapImage(img, url); }).catch(() => {
      if (img.dataset.want !== src) return;
      tone(false);
      if (img.getAttribute('src') === src) img.classList.remove('is-swapping'); else swapImage(img, src);
    });
  }
  function pdpThumbs(root, dark) {
    if (!dark || !root) return;
    $$('.pdp__thumb', root).forEach(b => {
      const im = $('img', b);
      cutout(b.dataset.full).then(url => { im.onerror = null; im.src = url; }).catch(() => b.style.setProperty('--tint', '#FFFFFF'));
    });
  }

  /* a flip card that starts on white needs its black tile straight away */
  function flipInit(root = document) {
    $$('.card--flip', root).forEach(card => { const media = $('.card__media', card); const img = $('img', media); if (isWhite(card.dataset.colour) && !card.classList.contains('is-dark')) paintFlip(card, media, img, card.dataset.colour, img.getAttribute('src')); });
  }

  function swapImage(img, src) {
    if (img.getAttribute('src') === src) return;
    const token = (img._swap = (img._swap || 0) + 1);
    img.classList.add('is-swapping');
    const pre = new Image();
    const done = () => { if (img._swap !== token) return; img.src = src; requestAnimationFrame(() => img.classList.remove('is-swapping')); };
    pre.onload = done; pre.onerror = done; pre.src = src;
  }

  document.addEventListener('click', e => {
    const dot = e.target.closest('.card .dot');
    if (dot) { setCardColour(dot.closest('.card'), dot.dataset.c); return; }
    const quick = e.target.closest('[data-quick]');
    if (quick) {
      const card = quick.closest('.card, .combo'); const p = product(card.dataset.id); const c = card.dataset.colour;
      if (p.selects) { location.href = purl(p, c); return; }
      if (p.sizes) { openQuick(p, c); return; }
      const v = p.variants.find(x => x.c === c);
      if (v && v.out) { toast(`${colour(c).name} is sold out`); return; }
      addToCart({ id: p.id, c, qty: 1 });
      return;
    }
    const link = e.target.closest('[data-card-link]');
    if (link && !reduce) {
      const main = $('.pdp__main'); if (main) main.style.viewTransitionName = 'none';
      const img = $('.card__media img', link.closest('.card'));
      if (img) img.style.viewTransitionName = 'pdp-image';
    }
  });
  window.addEventListener('pageshow', () => $$('.card__media img').forEach(i => { i.style.viewTransitionName = ''; }));

  /* ───────────────────────── quick add (sizes) ───────────────────────── */
  function openQuick(p, c) {
    const d = $('#quick'); const v = pickVariant(p, c); const col = colour(v.c);
    d.innerHTML = `
      <div class="sheet__head">
        <span class="t" style="--tint:${col.tint}"><img src="${up(v.img)}" alt=""></span>
        <div><h2 class="h3" id="quick-title">${esc(p.name)}</h2><p class="card__kicker">${esc(col.name)} · <span data-quick-price>${priceHTML(fromPrice(p), hasRange(p))}</span></p></div>
        <button class="icon-btn" type="button" data-close aria-label="Close">${icon('x')}</button>
      </div>
      <fieldset class="opt"><legend>Select a size</legend>
        <div class="chips">${p.sizes.map(s => `<label class="chip"><input type="radio" name="quick-size" value="${s}"><span>${s}</span></label>`).join('')}</div>
        <p class="hint mono">${esc(p.fit)}</p>
      </fieldset>
      <button class="btn btn--ink btn--block" type="button" data-quick-add disabled>Select a size</button>`;
    const btn = $('[data-quick-add]', d);
    d.onchange = ev => {
      if (ev.target.name !== 'quick-size') return;
      btn.disabled = false;
      btn.innerHTML = `Add to bag — ${money(priceOf(p, ev.target.value).now)}`;
      $('[data-quick-price]', d).innerHTML = priceHTML(priceOf(p, ev.target.value));
    };
    btn.onclick = () => {
      const s = $('input[name="quick-size"]:checked', d);
      if (!s) return;
      addToCart({ id: p.id, c: v.c, size: s.value, qty: 1 });
      d.close();
    };
    openDialog('quick');
  }

  /* ───────────────────────── search ───────────────────────── */
  function renderSearch(q) {
    const host = $('[data-results]'); if (!host) return;
    const term = q.trim().toLowerCase();
    const hay = p => [p.name, p.kicker, (category(p.cat) || {}).name, p.variants.map(v => colour(v.c).name).join(' '), (p.tags || []).join(' ')].join(' ').toLowerCase();
    const hits = term ? K.products.filter(p => term.split(/\s+/).every(w => hay(p).includes(w))) : K.products.filter(p => p.badge).slice(0, 5);
    if (!hits.length) { host.innerHTML = `<p class="search__hint">Nothing matches “${esc(q)}”. Try “socks”, “skins” or a colour like “lime”.</p>`; return; }
    host.innerHTML = (term ? '' : '<p class="search__hint mono">Popular right now</p>') + hits.map(p => {
      const cMatch = p.variants.find(v => term && colour(v.c).name.toLowerCase().includes(term));
      const v = cMatch || pickVariant(p, fire);
      return `<a class="search__hit" href="${purl(p, v.c)}"><span class="t" style="--tint:${colour(v.c).tint}"><img src="${up(v.img)}" alt="" loading="lazy"></span><span><b>${esc(p.name)}</b><small>${esc((category(p.cat) || {}).name || '')} · ${inStock(p).length > 1 ? inStock(p).length + ' colours' : esc(p.kicker)}</small></span>${priceHTML(fromPrice(p), hasRange(p))}</a>`;
    }).join('');
  }
  document.addEventListener('input', e => { if (e.target.id === 'q') renderSearch(e.target.value); });
  document.addEventListener('keydown', e => {
    if (e.key === '/' && !/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName) && !$('dialog[open]')) { e.preventDefault(); openDialog('search'); }
  });

  /* ───────────────────────── motion ───────────────────────── */
  let io;
  function watch(root = document) {
    const els = $$('.reveal:not(.is-in), .lines:not(.is-in)', root);
    if (reduce || !('IntersectionObserver' in window)) { els.forEach(el => el.classList.add('is-in')); return; }
    io = io || new IntersectionObserver(entries => entries.forEach(en => {
      if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px', threshold: .08 });
    els.forEach(el => io.observe(el));
  }

  function scrollFx() {
    const header = $('.site-header'); if (!header) return;
    const pars = $$('[data-par]'); const spin = $$('[data-spin]');
    let last = scrollY, ticking = false;
    const run = () => {
      ticking = false;
      const y = scrollY; const max = document.documentElement.scrollHeight - innerHeight;
      header.style.setProperty('--progress', max > 0 ? (y / max).toFixed(4) : 0);
      const hide = y > 420 && y > last + 2 && !header.contains(document.activeElement);
      const show = y < last - 2 || y <= 420;
      if (hide) { header.classList.add('is-hidden'); document.body.classList.add('header-hidden'); }
      else if (show) { header.classList.remove('is-hidden'); document.body.classList.remove('header-hidden'); }
      last = y;
      if (reduce) return;
      spin.forEach(el => el.style.setProperty('--spin', (y * .18).toFixed(1) + 'deg'));
      pars.forEach(el => {
        const r = el.getBoundingClientRect();
        if (r.bottom < 0 || r.top > innerHeight) return;
        el.style.setProperty('--par', (((r.top + r.height / 2) - innerHeight / 2) / innerHeight).toFixed(3));
      });
    };
    addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(run); } }, { passive: true });
    header.addEventListener('focusin', () => { header.classList.remove('is-hidden'); document.body.classList.remove('header-hidden'); });
    run();
  }

  function marquees() {
    $$('.marquee').forEach(m => {
      const track = $('.marquee__track', m); if (!track) return;
      const clone = track.cloneNode(true); clone.setAttribute('aria-hidden', 'true'); m.appendChild(clone);
      const btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'marquee__pause'; btn.setAttribute('aria-label', 'Pause scrolling text'); btn.innerHTML = icon('pause');
      btn.addEventListener('click', () => {
        const paused = m.classList.toggle('is-paused');
        btn.innerHTML = icon(paused ? 'play' : 'pause');
        btn.setAttribute('aria-label', paused ? 'Play scrolling text' : 'Pause scrolling text');
      });
      m.appendChild(btn);
    });
  }

  function countUp() {
    const els = $$('[data-count-to]'); if (!els.length) return;
    if (reduce || !('IntersectionObserver' in window)) { els.forEach(el => { el.textContent = el.dataset.countTo + (el.dataset.suffix || ''); }); return; }
    const o = new IntersectionObserver(entries => entries.forEach(en => {
      if (!en.isIntersecting) return;
      const el = en.target; o.unobserve(el);
      const to = Number(el.dataset.countTo); const t0 = performance.now(); const dur = 1400;
      const tick = t => { const k = Math.min(1, (t - t0) / dur); el.textContent = Math.round(to * (1 - Math.pow(1 - k, 4))) + (el.dataset.suffix || ''); if (k < 1) requestAnimationFrame(tick); };
      requestAnimationFrame(tick);
    }), { threshold: .6 });
    els.forEach(el => o.observe(el));
  }

  /* ───────────────────────── home ───────────────────────── */
  /* Range tiles (home "Shop by gear" and the Gear page) */
  function initTiles() {
    const tiles = $('[data-tiles]'); if (!tiles) return;
    const promo = K.promo.active;
    tiles.innerHTML = K.categories.map((c, i) => {
      return `<li class="reveal" style="--i:${i}"><a class="tile-link${c.id === 'combos' ? ' tile-link--sale' : ''}" href="shop.html?cat=${c.id}">
        <img src="${up(c.img)}" alt="" loading="lazy">
        ${c.id === 'combos' || promo ? `<span class="pill pill--sale">${c.id === 'combos' ? 'Save up to ' + money(Math.max(...K.products.filter(p => p.was).map(p => p.was - priceOf(p).now))) : '−' + K.promo.pct + '%'}</span>` : ''}
        <span class="tile-link__text"><b>${esc(c.nav)}</b></span>
      </a></li>`;
    }).join('');
  }

  function initHome() {
    const calf = product('calf-grip-socks');
    const promo = K.promo.active;

    /* on sale: bestsellers */
    const eyebrow = $('[data-sale-eyebrow]'); const title = $('[data-sale-title]');
    if (!promo) { if (eyebrow) eyebrow.textContent = 'Bestsellers'; if (title) title.textContent = 'Most-loved gear'; }
    else {
      if (eyebrow) eyebrow.textContent = K.promo.label;
      if (title) title.textContent = `${K.promo.pct}% off bestsellers`;
      const cta = $('[data-hero-cta]'); if (cta) cta.firstChild.textContent = 'Shop the sale ';
      const more = $('[data-sale-link]'); if (more) more.firstChild.textContent = 'See everything on sale ';
    }
    const best = $('[data-bestsellers]');
    if (best) renderCards(best, ['calf-grip-socks', 'long-sleeve-skins', 'short-skins', 'secret-grip-socks', 'anti-sweat-cap', 'quick-dry-sweat-towel', 'knee-grip-socks', 'three-quarter-skins'].map(product), 'black', true);

    /* combos */
    const combos = $('[data-combos]');
    if (combos) {
      combos.innerHTML = ['doubles-combo', 'relay-combo', 'team-combo'].map(product).map((p, i) => `
        <article class="combo reveal" data-id="${p.id}" data-colour="${pickVariant(p, 'black').c}" style="--i:${i}">
          <div class="combo__media">${imgTag(p.variants[0].img, '')}</div>
          <div class="combo__badges"><span class="pill pill--sale">${saving(p)}</span>${p.badge ? `<span class="pill">${esc(p.badge)}</span>` : ''}</div>
          <div class="combo__body">
            <div><p class="combo__pairs display">${p.pairs}<small>pairs</small></p></div>
            <div class="combo__foot">
              <div><h3 class="h3"><a href="${purl(p)}">${esc(p.name)}</a></h3><p class="card__kicker" style="color:var(--text-inv-dim)">Any of the 14 colours</p></div>
              ${priceHTML(priceOf(p))}
            </div>
          </div>
          <button class="card__add combo__add" type="button" data-quick aria-label="${esc((p.sizes || p.selects) ? `Choose options for ${p.name}` : `Add ${p.name} to bag`)}">${icon('bagPlus')}</button>
        </article>`).join('');
    }

    /* grip-dot canvas (only if a page still has one) */
    const cv = $('[data-grip]');
    if (cv) gripCanvas(cv, cv.parentElement);
    setFire(fire, false);
  }

  function gripCanvas(cv, stage) {
    const ctx = cv.getContext('2d'); const GAP = 26;
    let w = 0, h = 0, pts = [], mx = -9999, my = -9999, raf = 0;
    const draw = () => {
      ctx.clearRect(0, 0, w, h);
      let moving = false;
      for (const p of pts) {
        const t = Math.max(0, 1 - Math.hypot(p.x - mx, p.y - my) / 180);
        p.s += (t - p.s) * .14;
        if (Math.abs(t - p.s) > .004) moving = true;
        ctx.beginPath(); ctx.arc(p.x, p.y, 1.7 + p.s * 6.5, 0, 6.2832);
        ctx.fillStyle = `rgba(10,10,11,${(.1 + p.s * .55).toFixed(3)})`; ctx.fill();
      }
      raf = moving ? requestAnimationFrame(draw) : 0;
    };
    const kick = () => { if (!raf) raf = requestAnimationFrame(draw); };
    const size = () => {
      const r = cv.getBoundingClientRect(); const dpr = Math.min(devicePixelRatio || 1, 2);
      w = r.width; h = r.height; cv.width = Math.round(w * dpr); cv.height = Math.round(h * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      pts = [];
      for (let row = 0, y = GAP / 2; y < h; y += GAP * .866, row++) for (let x = GAP / 2 + (row % 2 ? GAP / 2 : 0); x < w; x += GAP) pts.push({ x, y, s: 0 });
      draw();
    };
    if ('ResizeObserver' in window) new ResizeObserver(size).observe(cv); else size();
    if (reduce || !finePointer) return;
    stage.addEventListener('pointermove', e => { const r = cv.getBoundingClientRect(); mx = e.clientX - r.left; my = e.clientY - r.top; kick(); });
    stage.addEventListener('pointerleave', () => { mx = my = -9999; kick(); });
  }

  /* ───────────────────────── shop ───────────────────────── */
  function initShop() {
    const grid = $('[data-shop-grid]'); if (!grid) return;
    const title = $('[data-shop-title]'); const blurb = $('[data-shop-blurb]'); const count = $('[data-shop-count]'); const crumb = $('[data-shop-crumb]');
    /* The range comes from the address (shop.html?cat=socks); people move between ranges with the Gear menu or the Gear page. */
    const paint = () => {
      const c = category(new URLSearchParams(location.search).get('cat'));
      const list = K.products.filter(p => !c || p.cat === c.id);
      title.textContent = c ? c.nav : 'All gear';
      blurb.textContent = c ? c.blurb : 'Grip socks, skins, headwear and towels — every piece built to keep you locked in.';
      crumb.textContent = c ? c.nav : 'All gear';
      document.title = `${c ? c.nav : 'Shop all gear'} — Kupe Active`;
      count.textContent = `${list.length} product${list.length === 1 ? '' : 's'}`;
      renderCards(grid, list, 'black');   /* same as the home page: start on black, white tiles */
      $$('.gear__item').forEach(a => { const u = new URL(a.href); if (c && u.searchParams.get('cat') === c.id) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current'); });
    };
    addEventListener('popstate', paint);
    paint();
  }

  /* ───────────────────────── product page ───────────────────────── */
  function initProduct() {
    const host = $('[data-pdp]'); if (!host) return;
    const p = product(params.get('id'));
    if (!p) {
      host.innerHTML = `<div class="wrap page-head"><h1 class="display h1">We couldn’t find that product.</h1><p class="lede">It may have moved. Have a look through the full range instead.</p><p><a class="btn btn--fire" href="shop.html">Shop all gear ${icon('arrow')}</a></p></div>`;
      return;
    }
    const cat = category(p.cat);
    let v = p.variants.find(x => x.c === params.get('colour') && !x.out) || pickVariant(p, fire);
    let size = '';
    let qty = 1;
    const avail = inStock(p);
    const many = avail.length > 1;
    document.title = `${p.name} — Kupe Active`;
    const md = $('meta[name="description"]'); if (md) md.content = p.blurb;

    host.innerHTML = `
<div class="wrap">
  <nav aria-label="Breadcrumb" style="padding-block:20px"><ol class="crumbs"><li><a href="shop.html">Shop</a></li><li><a href="shop.html?cat=${cat.id}">${esc(cat.nav)}</a></li><li aria-current="page">${esc(p.name)}</li></ol></nav>
  <div class="pdp">
    <div class="pdp__gallery">
      <div class="pdp__main tile" data-main><img src="${up(v.img)}" alt="" width="1000" height="1000" fetchpriority="high"><div class="pdp__badges">${saving(p) ? `<span class="pill pill--sale">${saving(p)}</span>` : ''}${p.badge ? `<span class="pill">${esc(p.badge)}</span>` : ''}</div></div>
      <div class="pdp__thumbs" data-thumbs></div>
    </div>
    <div class="pdp__info">
      <p class="eyebrow">${esc(p.kicker)}</p>
      <h1 class="pdp__title display">${esc(p.name)}</h1>
      <div class="pdp__price-row"><span class="pdp__price" data-price></span><span data-stock></span></div>
      ${saving(p) ? `<p class="pdp__save">${K.promo.active && !p.was ? `<b>${esc(K.promo.label)}:</b> ${K.promo.pct}% off — price already reduced` : `<b>Combo saving:</b> ${saving(p)} vs buying separately`}</p>` : ''}
      <p class="pdp__blurb">${esc(p.blurb)}</p>
      <form class="pdp__form" data-buy novalidate style="display:grid;gap:inherit">
        ${many ? `<fieldset class="opt"><legend>Colour <b data-colour-name></b></legend><div class="swatches">
          ${avail.map(x => `<label class="swatch" style="--sw:${swBg(x.c)}" title="${esc(colour(x.c).name)}"><input type="radio" name="colour" value="${x.c}"${x.c === v.c ? ' checked' : ''}><i></i><span class="sr">${esc(colour(x.c).name)}</span></label>`).join('')}
        </div></fieldset>` : ''}
        ${p.sizes ? `<fieldset class="opt" data-size-group><legend>Size <b data-size-name>Select a size</b></legend><div class="chips on-dark">
          ${p.sizes.map(s => `<label class="chip"><input type="radio" name="size" value="${s}" required><span>${s}</span></label>`).join('')}
        </div><p class="opt__err" data-size-err hidden>${icon('alert')}<span>Choose a size to continue.</span></p></fieldset>` : ''}
        ${p.selects ? `<div class="opt-grid">${p.selects.map(s => `<div class="opt"><label for="sel-${s.id}">${esc(s.label)}</label><span class="select select--block"><select id="sel-${s.id}" name="${s.id}" required><option value="">Choose…</option>${s.values.map(x => `<option>${esc(x)}</option>`).join('')}</select>${icon('chev')}</span></div>`).join('')}</div><p class="opt__err" data-sel-err hidden>${icon('alert')}<span>Choose an option for each piece to continue.</span></p>` : ''}
        <div class="pdp__buy">
          <div class="qty" role="group" aria-label="Quantity"><button type="button" data-step="-1" aria-label="Decrease quantity">${icon('minus')}</button><output class="num" data-qty-out>1</output><button type="button" data-step="1" aria-label="Increase quantity">${icon('plus')}</button></div>
          <button class="btn btn--fire btn--block" type="submit" data-add>Add to bag</button>
        </div>
      </form>
      <ul class="perks">
        <li>${icon('truck')}<span>Free SA shipping on orders over ${money(K.freeShip)}</span></li>
        <li>${icon('swap')}<span>Wrong size? See the <a href="${K.contact.legal['Exchange policy']}">exchange policy</a></span></li>
        <li>${icon('pin')}<span>Rather try it on? <a href="stockists.html">Find a store</a> near you</span></li>
      </ul>
      <div>
        <details class="acc" open><summary>Why you’ll love it ${icon('plus')}</summary><div class="acc__body"><ul class="ticks">${p.features.map(f => `<li>${icon('check')}<span>${esc(f)}</span></li>`).join('')}</ul><p><strong style="color:var(--text)">${esc(p.sign)}</strong></p></div></details>
        <details class="acc"><summary>Fit &amp; sizing ${icon('plus')}</summary><div class="acc__body"><p>${esc(p.fit)}.</p>${p.kidsPrice ? `<table class="size-table"><thead><tr><th scope="col">Size</th><th scope="col">Price</th></tr></thead><tbody><tr><td>Junior (${p.kidsSizes.join(', ')})</td><td>${money(priceOf(p, p.kidsSizes[0]).now)}</td></tr><tr><td>All other sizes</td><td>${money(priceOf(p).now)}</td></tr></tbody></table>` : ''}<p>Skins are cut to fit close to the body. Between sizes? Go up for a more relaxed fit.</p></div></details>
        <details class="acc"><summary>Shipping &amp; exchanges ${icon('plus')}</summary><div class="acc__body"><p>Free shipping on South African orders over ${money(K.freeShip)}. Full details are in the <a href="${K.contact.legal['Shipping policy']}" style="text-decoration:underline">shipping policy</a> and <a href="${K.contact.legal['Exchange policy']}" style="text-decoration:underline">exchange policy</a>.</p></div></details>
      </div>
    </div>
  </div>
</div>
<section class="section section--tight" aria-labelledby="rel-h" style="border-top:1px solid var(--line)">
  <div class="wrap"><div class="section__head"><p class="eyebrow">Complete the kit</p><h2 class="display h2" id="rel-h">Pairs well with</h2></div><div class="grid-products" data-related></div></div>
</section>
<div class="buybar" data-buybar><div><b>${esc(p.name)}</b><span data-bar-price></span></div><button class="btn btn--ink btn--sm" type="button" data-bar-add>Add to bag</button></div>`;

    const main = $('[data-main]'); const mainImg = $('img', main); const thumbs = $('[data-thumbs]');
    const priceEl = $('[data-price]'); const stock = $('[data-stock]'); const addBtn = $('[data-add]'); const form = $('[data-buy]');
    const barPrice = $('[data-bar-price]');

    const paintPrice = () => {
      const pr = size ? priceOf(p, size) : fromPrice(p);
      const html = priceHTML(pr, !size && hasRange(p));
      priceEl.innerHTML = html; barPrice.innerHTML = html;
    };
    const paintVariant = () => {
      const c = colour(v.c);
      mainImg.alt = `${p.name}${p.variants.length > 1 ? ' in ' + c.name : ''}`;
      const nm = $('[data-colour-name]'); if (nm) nm.textContent = c.name + (v.out ? ' — sold out' : '');
      const gal = [v.img].concat(v.gal || []);
      thumbs.innerHTML = gal.length > 1 ? gal.map((g, i) => `<button class="pdp__thumb tile" type="button" data-full="${up(g)}" aria-pressed="${i === 0}" aria-label="View image ${i + 1} of ${gal.length}"><img src="${up(sized(g, 300))}" alt="" loading="lazy" onerror="this.onerror=null;this.src=this.parentNode.dataset.full"></button>`).join('') : '';
      pdpShow(main, mainImg, up(v.img), isWhite(v.c));
      pdpThumbs(thumbs, isWhite(v.c));
      stock.innerHTML = v.out ? '<span class="pill pill--line">Sold out</span>' : '';
      addBtn.disabled = !!v.out; addBtn.textContent = v.out ? 'Sold out' : 'Add to bag';
      $('[data-bar-add]').disabled = !!v.out;
      const q = new URLSearchParams(location.search); if (v.c !== 'multi') q.set('colour', v.c); history.replaceState(null, '', 'product.html?' + q.toString());
    };

    thumbs.addEventListener('click', e => {
      const b = e.target.closest('.pdp__thumb'); if (!b) return;
      $$('.pdp__thumb', thumbs).forEach(t => t.setAttribute('aria-pressed', String(t === b)));
      pdpShow(main, mainImg, b.dataset.full, isWhite(v.c));
    });
    form.addEventListener('change', e => {
      if (e.target.name === 'colour') { v = p.variants.find(x => x.c === e.target.value); paintVariant(); }
      if (e.target.name === 'size') { size = e.target.value; $('[data-size-name]').textContent = size; $('[data-size-err]').hidden = true; paintPrice(); }
      if (e.target.tagName === 'SELECT') { const er = $('[data-sel-err]'); if (er) er.hidden = true; }
    });
    form.addEventListener('click', e => {
      const s = e.target.closest('[data-step]'); if (!s) return;
      qty = Math.max(1, Math.min(20, qty + Number(s.dataset.step)));
      $('[data-qty-out]').textContent = qty;
    });
    const submit = () => {
      if (v.out) return;
      if (p.sizes && !size) { $('[data-size-err]').hidden = false; $('input[name="size"]', form).focus(); $('[data-size-group]').scrollIntoView({ block: 'center', behavior: reduce ? 'auto' : 'smooth' }); return; }
      let opts = '';
      if (p.selects) {
        const missing = p.selects.map(s => form.elements[s.id]).find(el => !el.value);
        if (missing) { $('[data-sel-err]').hidden = false; missing.focus(); return; }
        opts = p.selects.map(s => `${s.label}: ${form.elements[s.id].value}`).join(' · ');
      }
      addToCart({ id: p.id, c: v.c, size, opts, qty });
      openDialog('cart');
    };
    form.addEventListener('submit', e => { e.preventDefault(); submit(); });
    $('[data-bar-add]').addEventListener('click', submit);

    if ('IntersectionObserver' in window) {
      const bar = $('[data-buybar]');
      new IntersectionObserver(([en]) => bar.classList.toggle('is-on', !en.isIntersecting && en.boundingClientRect.top < 0), { threshold: 0 }).observe(addBtn);
    }

    const related = K.products.filter(x => x.id !== p.id && x.cat === p.cat).concat(K.products.filter(x => x.cat !== p.cat && x.badge)).slice(0, 4);
    renderCards($('[data-related]'), related, v.c);
    paintVariant(); paintPrice();
    watch(host);
  }

  /* ───────────────────────── stockists ───────────────────────── */
  function initStockists() {
    const host = $('[data-stockists]'); const all = window.KUPE_STOCKISTS;
    if (!host || !all) return;
    const input = $('[data-stock-q]'); const count = $('[data-stock-count]');
    const paint = () => {
      const t = input.value.trim().toLowerCase();
      const list = t ? all.filter(s => (s.name + ' ' + s.area).toLowerCase().includes(t)) : all;
      count.textContent = t ? `${list.length} of ${all.length} stores match “${input.value.trim()}”` : `${all.length} stores across South Africa and Botswana`;
      host.innerHTML = list.length ? list.map(s => `<li class="stock"><div><b>${esc(s.name)}</b>${s.area ? `<span>${esc(s.area)}</span>` : ''}</div><a class="btn btn--ghost btn--sm" href="${esc(s.url)}" target="_blank" rel="noopener">Directions<span class="sr"> to ${esc(s.name)}${s.area ? ', ' + esc(s.area) : ''} (opens Google Maps)</span>${icon('arrowUR')}</a></li>`).join('')
        : `<li class="empty" style="grid-column:1/-1"><p class="h3">No store matches that yet.</p><p>Try a suburb or club name — or order online with free SA shipping over ${money(K.freeShip)}.</p><a class="btn btn--ink" href="shop.html">Shop online ${icon('arrow')}</a></li>`;
    };
    input.addEventListener('input', paint);
    $$('[data-stock-quick]').forEach(b => b.addEventListener('click', () => { input.value = b.dataset.stockQuick; paint(); input.focus(); }));
    paint();
  }

  /* ───────────────────────── forms ─────────────────────────
     Add data-endpoint="https://…" to a <form data-form> to POST JSON there.
     Without an endpoint the form falls back to opening the visitor’s email app. */
  function initForms() {
    $$('form[data-form]').forEach(form => {
      const fields = () => $$('input, textarea, select', form).filter(el => el.name && el.type !== 'hidden');
      const wrapOf = el => el.closest('.field');
      const message = el => {
        if (el.validity.valueMissing) return `${el.tagName === 'SELECT' ? 'Choose' : 'Enter'} ${el.dataset.label || 'a value'}.`;
        if (el.validity.typeMismatch && el.type === 'email') return 'Enter an email address like name@example.com.';
        if (el.validity.patternMismatch) return el.title || 'Check the format.';
        if (el.validity.tooShort) return `Add a little more detail (at least ${el.minLength} characters).`;
        return '';
      };
      const check = el => {
        const w = wrapOf(el); if (!w) return true;
        const msg = message(el); const err = $('.err span', w);
        w.classList.toggle('is-invalid', !!msg);
        el.setAttribute('aria-invalid', String(!!msg));
        if (err) err.textContent = msg;
        return !msg;
      };
      $$('.field', form).forEach(w => {
        const el = $('input, textarea, select', w);
        if (!el || $('.err', w)) return;
        const id = el.id + '-err';
        w.insertAdjacentHTML('beforeend', `<p class="err" id="${id}">${icon('alert')}<span></span></p>`);
        el.setAttribute('aria-describedby', [el.getAttribute('aria-describedby'), id].filter(Boolean).join(' '));
      });
      form.setAttribute('novalidate', '');
      form.addEventListener('focusout', e => { if (e.target.name && (e.target.value || wrapOf(e.target)?.classList.contains('is-invalid'))) check(e.target); });
      form.addEventListener('submit', async e => {
        e.preventDefault();
        const bad = fields().filter(el => !check(el));
        const summary = $('[data-summary]', form); const ok = $('[data-ok]', form);
        if (ok) ok.hidden = true;
        if (bad.length) {
          if (summary) {
            summary.hidden = false;
            summary.innerHTML = `<p><b>${bad.length === 1 ? 'There’s 1 thing to fix' : `There are ${bad.length} things to fix`}:</b></p><ul>${bad.map(el => `<li><a href="#${el.id}">${esc(message(el))}</a></li>`).join('')}</ul>`;
            if (bad.length > 1) { summary.tabIndex = -1; summary.focus(); } else bad[0].focus();
          } else bad[0].focus();
          return;
        }
        if (summary) summary.hidden = true;
        const data = {};
        fields().forEach(el => { if (el.type === 'checkbox') { if (el.checked) (data[el.name] = data[el.name] || []).push(el.value); } else if (el.value) data[el.name] = el.value; });
        const btn = $('[type="submit"]', form); const label = btn.innerHTML;
        btn.disabled = true; btn.textContent = 'Sending…';
        let note;
        try {
          if (form.dataset.demo) {
            note = form.dataset.demo;
            form.reset();
          } else if (form.dataset.endpoint) {
            const res = await fetch(form.dataset.endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
            if (!res.ok) throw new Error('Request failed');
            note = form.dataset.success || 'Thanks — we’ve got your message and will be in touch.';
            form.reset();
          } else {
            const body = Object.entries(data).map(([k, val]) => `${k}: ${Array.isArray(val) ? val.join(', ') : val}`).join('\n');
            location.href = `mailto:${K.contact.email}?subject=${encodeURIComponent(form.dataset.subject || 'Website enquiry')}&body=${encodeURIComponent(body)}`;
            note = `Your email app should now be open with your details filled in — press send to finish. If nothing opened, email ${K.contact.email} directly.`;
          }
          if (ok) { ok.hidden = false; ok.innerHTML = `<b>${form.dataset.demo ? 'Design preview.' : 'Almost there.'}</b><span>${esc(note)}</span>`; ok.tabIndex = -1; ok.focus(); }
        } catch (err) {
          if (summary) { summary.hidden = false; summary.innerHTML = `<p><b>That didn’t send.</b> Check your connection and try again, or email <a href="mailto:${K.contact.email}">${K.contact.email}</a>.</p>`; summary.tabIndex = -1; summary.focus(); }
        } finally { btn.disabled = false; btn.innerHTML = label; }
      });
    });
  }

  /* ───────── footer: social buttons line up with the last line of the address ─────────
     CSS already drops them to the bottom of the footer columns; this fine-tunes them to the
     address itself, which matters when another column (e.g. Help) is the tallest one. */
  function alignFooter() {
    const lead = $('.footer__lead'); const chips = lead && $('.footer__social', lead); const addr = $('.footer__grid address');
    if (!lead || !chips || !addr) return;
    const run = () => {
      lead.style.alignContent = ''; chips.style.marginTop = '';
      if (!matchMedia('(min-width: 1140px)').matches) return;
      lead.style.alignContent = 'start';
      const last = addr.lastElementChild || addr;
      const range = document.createRange(); range.selectNodeContents(last);
      const rects = range.getClientRects();
      const target = rects.length ? rects[rects.length - 1].bottom : addr.getBoundingClientRect().bottom;
      const delta = target - chips.getBoundingClientRect().bottom;
      if (delta > 0) chips.style.marginTop = delta.toFixed(1) + 'px';
    };
    run();
    if ('ResizeObserver' in window) new ResizeObserver(run).observe($('.footer__grid'));
    else addEventListener('resize', run);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(run);
  }

  /* ───────────────────────── boot ───────────────────────── */
  renderChrome();
  alignFooter();
  renderCart();
  $$('[data-k]').forEach(el => { el.innerHTML = logo(); });
  marquees();
  initTiles();
  if (page === 'home') initHome(); else setFire(fire, false);
  if (page === 'shop') initShop();
  if (page === 'product') initProduct();
  if ($('[data-stockists]')) initStockists();
  initForms();
  countUp();
  scrollFx();
  watch();
  document.documentElement.classList.add('is-ready');
})();
