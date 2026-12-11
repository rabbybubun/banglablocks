=== BanglaBlocks – Bangla Templates & Offer Popups ===
Contributors: smrabby
Tags: gutenberg, block patterns, popup, woocommerce, bangla
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.8
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Bangla Gutenberg block patterns and offer popups for Bangladeshi online shops — COD offers, WhatsApp ordering, seasonal sale templates.

== Description ==

BanglaBlocks gives Bangladeshi WordPress shops ready-made Bangla sections and a polite offer popup, without any heavy page builder. Everything is in Bangla, designed for how Bangladeshi shops actually sell: cash on delivery, bKash payments, WhatsApp orders and seasonal sales (Eid, Pohela Boishakh, 11.11).

**20 Bangla block patterns** (find them in the editor under Patterns → BanglaBlocks):

* Eid offer hero, Pohela Boishakh offer, Qurbani Eid offer, winter collection, 11.11 sale, new collection hero
* Product features, product cards with prices, customer reviews, pricing table
* COD (cash on delivery) order CTA, bKash payment offer, free delivery banner, delivery info
* WhatsApp contact section and more — each with its own colour identity

**Offer popup with a visual designer:**

* Layouts: centre card, corner slide-in, bottom bar
* Gradient colours, icons, entrance animations, festive effects (stars, confetti, snow)
* Ready-made presets, including an Eid special
* Live preview in wp-admin with desktop/mobile toggle

**Smart triggers:**

* Show after a delay, on scroll percentage, on exit intent, after N page views, when idle, or on a button click
* Combine rules with OR / AND logic
* Target by device (all / mobile / desktop) and by URL text
* Limit how many times per day each visitor sees it (type any number; 0 = unlimited)

**Built for Bangladeshi shops:**

* Countdown timer in Bangla digits, using your site's timezone
* Coupon code with a copy button
* One-click WhatsApp order button and an optional floating WhatsApp button
* Demo mode (`?bb_demo=1`) and a `[banglablocks_demo_button]` shortcode to test the popup anytime

Lightweight vanilla JS/CSS (under 30 KB), mobile-first design that stays smooth on low-end Android phones. Works with any block theme; patterns use your theme's colours and fonts. No external services, no tracking.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install from the WordPress plugin screen.
2. Activate BanglaBlocks.
3. Add templates from the editor: **+ → Patterns → BanglaBlocks**.
4. Set up the popup under **Settings → BanglaBlocks**: headline, text, WhatsApp number, design and triggers.

== Frequently Asked Questions ==

= How do I add a template to a page? =

Edit any page, click the **+** inserter, open the **Patterns** tab and choose the **BanglaBlocks** category. Click a pattern to insert it, then change the text, prices and images.

= The popup only shows once. Is that a bug? =

No — by default the popup shows once per day per visitor so it does not annoy customers. You can change "times per day" in the settings (0 means unlimited). To test anytime, add `?bb_demo=1` to any page URL.

= Does it work with WooCommerce? =

Yes. You can show the popup on all pages, only the homepage, or only shop/product pages.

= Does the plugin send data anywhere? =

No. BanglaBlocks makes no external requests and collects no data.

== Screenshots ==

1. BanglaBlocks patterns in the block editor
2. Popup settings and trigger rules
3. Popup designer with presets, colours and effects
4. Live preview with desktop/mobile toggle
5. The offer popup on the frontend with Bangla countdown and coupon

== Changelog ==

= 1.2.8 =
* Popup close button label now follows the visitor's language

= 1.2.7 =
* English/Bangla language support: per-language popup headline, text and button text (Polylang/WPML aware), English countdown/copy/WhatsApp labels for English visitors

= 1.2.6 =
* Inline bootstrap keeps countdown, close and copy working even when a site delays external JavaScript

= 1.2.5 =
* Countdown and effects now start in server-rendered demo mode too

= 1.2.4 =
* Demo mode renders the popup visible server-side, so demos work even when a site delays JavaScript

= 1.2.3 =
* Optimizer opt-out attributes now actually applied to the popup script tag

= 1.2.2 =
* Popup script now opts out of JS combine/delay optimizers so it fires for logged-out visitors on optimized sites

= 1.2.1 =
* Demo mode now also works on JS-delay optimized sites (LiteSpeed guest mode)

= 1.2.0 =
* WordPress.org release: removed license field, added uninstall cleanup, updated documentation

= 1.1.6 =
* Demo mode popup fix

= 1.1.5 =
* Demo mode (?bb_demo=1) and [banglablocks_demo_button] shortcode
* Mobile corner-popup overflow fix

= 1.1.4 =
* Distinct colour identity per template, section padding fix

= 1.1.2 =
* Corner and bottom-bar layout fix

= 1.1.1 =
* Invisible cover text fix, professional card designs

= 1.1.0 =
* Popup designer, live preview, multi-rule triggers, presets

= 1.0.1 =
* Countdown timezone fix

= 1.0.0 =
* Triggers, coupon, page targeting, floating WhatsApp button, 20 patterns

= 0.1.2 =
* Typed "times per day" setting

= 0.1.1 =
* Author information update

= 0.1.0 =
* First release: 10 patterns + offer popup
