=== Ninja Quick Contact ===
Contributors: 7ussamninja
Tags: contact, floating button, whatsapp, click to chat, contact widget
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Professional floating contact widget with WhatsApp, phone, email, Telegram and social buttons, plus click analytics and marketing pixel events.

== Description ==

Ninja Quick Contact adds a floating button to your WordPress site that opens quick
contact options such as WhatsApp, phone, email, Telegram, social media, and a map
location. It includes a modern admin dashboard with a live preview, click analytics,
and marketing pixel event integration.

= Features =

* Floating, responsive contact widget with smooth animations.
* 9 contact button types: phone, WhatsApp, email, Telegram, Facebook, Instagram, Twitter/X, location, and a custom link.
* 4 corner positions and 3 animation styles (pulse, bounce, shake), plus "none".
* Per-button colors, icons, labels, and (for WhatsApp) a default message.
* Drag-and-drop ordering and per-button enable/disable.
* Built-in inline SVG icons on the frontend (no external icon font required).
* Click analytics: per button, per day, per device, and per browser, with CSV export.
* Timeline and performance charts in the admin.
* Pixel events for Facebook Pixel, Google Analytics 4, TikTok, and Snapchat, plus custom JavaScript.
* Translation ready (English source). Arabic translation included.

This plugin does not require WooCommerce or any other plugin.

== Installation ==

1. Upload the `ninja-quick-contact` folder to `/wp-content/plugins/`.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **Quick Contact > Settings** to configure the widget.
4. Add your phone/WhatsApp/email values, choose a position and animation, and save.
5. View the widget on the frontend.

== Frequently Asked Questions ==

= Does this plugin require WooCommerce? =

No. Ninja Quick Contact works on any WordPress site and has no plugin dependencies.

= Where is click data stored? =

In a dedicated database table (`{prefix}_ninja_qc_analytics`). All plugin data is
removed when you uninstall the plugin.

= Does the frontend load external assets? =

The public widget uses bundled inline SVG icons and does not load an external icon
font. The admin screens load Font Awesome and Chart.js from public CDNs for the
editor preview and charts.

= How do I translate the plugin? =

Copy `languages/ninja-quick-contact.pot` to `ninja-quick-contact-<locale>.po`,
translate it, and compile a `.mo`. An Arabic translation is included.

== Screenshots ==

1. The floating contact widget on the frontend.
2. The admin dashboard with click analytics.
3. The settings screen with live preview.
4. The pixel events configuration screen.

== Changelog ==

= 1.0.1 =
* Fixed the launcher z-index so the widget no longer floats on top of site modals/popups; it now sits below full-screen overlays.

= 1.0.0 =
* Initial release: floating contact widget, 9 button types, admin dashboard, click analytics, pixel events, and Arabic translation.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
