=== Print Invoice & Packing Slip for WooCommerce — Digitrix ===
Contributors: digitrixplugins
Tags: woocommerce, invoice, packing slip, print invoice, order invoice
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Print clean invoices and packing slips for WooCommerce orders straight from your browser. No heavy PDF library, no bloat.

== Description ==

Print Invoice & Packing Slip for WooCommerce — Digitrix adds simple, print-ready documents to your WooCommerce store:

* **Print Invoice** and **Print Packing Slip** buttons on the orders list and on each single order screen.
* A clean print layout that works with your browser's Print / Save as PDF dialog.
* Your shop logo (from the settings or your Customizer site logo), shop address and a custom footer note.
* Sequential invoice numbers with a custom prefix (for example `INV-1`, `INV-2`), stored on the order so reprints always show the same number.
* Full item, shipping, tax, discount and total breakdown on invoices; prices are hidden on packing slips, which include SKU, quantity and a "packed" checkbox column.

Printing requires the `edit_shop_orders` or `manage_woocommerce` capability and every print link is protected with a nonce.

== Privacy and external services ==

This plugin contacts no external service, contains no tracking, and sends no data anywhere. Invoices are generated on your own site and printed through the browser. The plugin stores its settings and, on each order that is printed, the assigned invoice number.

== Installation ==

1. Upload the `digitrix-print-invoice-woo` folder to `/wp-content/plugins/`, or install the plugin through the WordPress plugins screen.
2. Activate the plugin through the 'Plugins' screen in WordPress. WooCommerce must be installed and active.
3. Go to **WooCommerce → Print Invoice** to set your logo, shop address, footer note and invoice numbering.
4. Open any order and use **Print Invoice** or **Print Packing Slip**.

== Frequently Asked Questions ==

= Does this plugin generate PDF files? =

No. It renders a print-ready page and your browser's print dialog can print it or save it as a PDF. This keeps the plugin light and avoids bundled PDF libraries.

= Will invoice numbers change if I reprint an order? =

No. The invoice number is generated once and stored on the order. Reprints always show the same number.

= What happens if WooCommerce is not active? =

The plugin shows an admin notice and disables its print features. It will never cause a fatal error.

== Screenshots ==

1. Print Invoice and Print Packing Slip buttons on the single order screen.
2. A clean, print-ready invoice.
3. A packing slip with SKU, quantity and packed checkboxes.
4. Settings under WooCommerce → Print Invoice.

== Changelog ==

= 1.0.0 =
* Initial release: print invoices, print packing slips, sequential invoice numbers, settings page.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
