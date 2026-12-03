#!/usr/bin/env python3
"""Builds the parts of the WordPress theme that come straight from the design prototype.

    python3 tools/build-theme.py

- copies site.css, stockists.js, the favicon and the non-product images into theme/kupe/assets
- turns each content page of the prototype into a page template (theme/kupe/page-<slug>.php),
  with prototype links (about.html, shop.html?cat=socks …) swapped for the WordPress links
- writes the policy pages' text to tools/content/<slug>.html for tools/setup-store.php to import

Edit the prototype, then run this again. Do not edit the generated templates by hand.
"""
import html
import pathlib
import re
import shutil

ROOT = pathlib.Path(__file__).resolve().parent.parent
PROTO = ROOT / "design-prototype"
THEME = ROOT / "theme" / "kupe"
CONTENT = ROOT / "tools" / "content"

PAGE_LINKS = {
    "index.html": "home", "gear.html": "gear", "shop.html": "shop", "about.html": "about",
    "contact.html": "contact", "account.html": "account", "reseller.html": "reseller",
    "stockists.html": "stockists", "size-guide.html": "sizes", "shipping-policy.html": "shipping",
    "exchange-policy.html": "exchange", "terms-of-service.html": "terms", "privacy-policy.html": "privacy",
}

# prototype page -> (template file, page slug in WordPress)
TEMPLATES = {
    "gear.html": "page-gear.php",
    "about.html": "page-about.php",
    "contact.html": "page-contact.php",
    "reseller.html": "page-become-a-reseller.php",
    "size-guide.html": "page-size-guide.php",
    "stockists.html": "page-find-a-store.php",
}
POLICIES = {
    "shipping-policy.html": "shipping-policy",
    "exchange-policy.html": "exchange-policy",
    "terms-of-service.html": "terms-of-service",
    "privacy-policy.html": "privacy-policy",
}
FORMS = {"Website enquiry": "contact", "Reseller application": "reseller", "VIP list sign-up": "vip"}

HEADER = """<?php
/**
 * GENERATED from design-prototype/{src} by tools/build-theme.py. Edit the prototype and rebuild.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
"""
FOOTER = "\n<?php get_footer();\n"


def php_link(key):
    return f"<?php echo esc_url( kupe_link( '{key}' ) ); ?>"


def convert_links(s):
    def href(m):
        url = html.unescape(m.group(1))
        if url.startswith(("http", "mailto:", "tel:", "#")):
            return m.group(0)
        if url.startswith("shop.html?cat="):
            rid = url.split("=", 1)[1]
            return f'href="<?php echo esc_url( kupe_range_url( \'{rid}\' ) ); ?>"'
        base, _, frag = url.partition("#")
        if base in PAGE_LINKS:
            return f'href="{php_link(PAGE_LINKS[base])}' + (f"#{frag}" if frag else "") + '"'
        if base.startswith("assets/"):
            return f'href="<?php echo esc_url( kupe_asset( \'{base[7:]}\' ) ); ?>"'
        raise SystemExit(f"Unknown link in prototype: {url}")

    s = re.sub(r'href="([^"]*)"', href, s)
    s = re.sub(r'src="assets/([^"]+)"', lambda m: f'src="<?php echo esc_url( kupe_asset( \'{m.group(1)}\' ) ); ?>"', s)
    # Free delivery figure always comes from WooCommerce.
    s = s.replace("over R799", "over <?php echo esc_html( kupe_money( kupe_free_ship_threshold() ) ); ?>")
    return s


def convert_forms(s):
    def form(m):
        tag = m.group(0)
        subject = re.search(r'data-subject="([^"]+)"', tag)
        if subject and subject.group(1) in FORMS:
            key = FORMS[subject.group(1)]
            tag = tag.replace("data-form", f'data-form data-endpoint="<?php echo esc_url( kupe_form_endpoint( \'{key}\' ) ); ?>"', 1)
            tag = re.sub(r' data-demo="[^"]*"', "", tag)
            tag += "\n<?php kupe_form_guard(); ?>"
        return tag

    s = re.sub(r"<form [^>]*data-form[^>]*>", form, s)
    return s


def main_of(path):
    text = path.read_text(encoding="utf-8")
    m = re.search(r"(<main\b.*?</main>)", text, re.S)
    if not m:
        raise SystemExit(f"No <main> in {path}")
    return m.group(1)


def build_templates():
    for src, out in TEMPLATES.items():
        main = convert_forms(convert_links(main_of(PROTO / src)))
        # gear tiles are drawn on the server too
        main = main.replace('<ul class="tiles" data-tiles></ul>', '<ul class="tiles" data-tiles><?php kupe_range_tiles(); ?></ul>')
        (THEME / out).write_text(HEADER.format(src=src) + main + FOOTER, encoding="utf-8")
        print("wrote", out)


def build_policies():
    CONTENT.mkdir(parents=True, exist_ok=True)
    for src, slug in POLICIES.items():
        main = main_of(PROTO / src)
        title = re.search(r'<h1[^>]*>(.*?)</h1>', main, re.S).group(1).strip()
        body = re.search(r'<div class="policy">(.*?)</div>\s*</div>\s*</main>', main, re.S)
        if not body:
            raise SystemExit(f"No policy body in {src}")
        text = convert_links(body.group(1).strip())
        if "<?php" in text:
            # policy pages are plain WordPress content: write real URLs as placeholders the importer fills in
            text = re.sub(r"<\?php echo esc_url\( kupe_link\( '(\w+)' \) \); \?>", r"{{link:\1}}", text)
            text = text.replace("<?php echo esc_html( kupe_money( kupe_free_ship_threshold() ) ); ?>", "R799")
        (CONTENT / f"{slug}.html").write_text(f"<!-- title: {title.rstrip('.')} -->\n" + text + "\n", encoding="utf-8")
        print("wrote content", slug)


def copy_assets():
    a = THEME / "assets"
    (a / "css").mkdir(parents=True, exist_ok=True)
    (a / "js").mkdir(parents=True, exist_ok=True)
    (a / "img" / "ranges").mkdir(parents=True, exist_ok=True)
    shutil.copy(PROTO / "assets/css/site.css", a / "css/site.css")
    shutil.copy(PROTO / "assets/js/stockists.js", a / "js/stockists.js")
    shutil.copy(PROTO / "assets/favicon.svg", a / "favicon.svg")
    for f in ["hero-padel.jpg", "hero-padel-wide.jpg", "hero-padel-640.webp", "hero-padel-960.webp", "hero-padel-1280.webp", "hero-padel-2000.webp", "hero-padel-wide-1600.webp", "hero-padel-wide-2581.webp", "story-jason-rowen.webp", "size-guide.webp"]:
        shutil.copy(PROTO / "assets/img" / f, a / "img" / f)
    (a / "img/2024/12").mkdir(parents=True, exist_ok=True)
    shutil.copy(PROTO / "assets/img/2024/12/Our-Stockists-Kupe-Active.webp", a / "img/2024/12/Our-Stockists-Kupe-Active.webp")
    # range tile fallbacks (WooCommerce category thumbnails win when set)
    data = (PROTO / "assets/js/data.js").read_text(encoding="utf-8")
    for rid, img in re.findall(r"\{\s*id:\s*'(\w+)',.*?img:\s*'([^']+)'\s*\}", data):
        ext = pathlib.Path(img).suffix
        shutil.copy(PROTO / "assets/img" / img, a / "img/ranges" / f"{rid}{ext}")
        print("range image", rid, img)


if __name__ == "__main__":
    copy_assets()
    build_templates()
    build_policies()
