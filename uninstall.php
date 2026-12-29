<?php
/**
 * Uninstall cleanup for Print Invoice & Packing Slip for WooCommerce — Digitrix.
 *
 * Removes the plugin settings option. Per-order invoice numbers stored in
 * order meta are intentionally left in place so historical documents and
 * accounting records are not destroyed on uninstall.
 *
 * @package DigitrixPrintInvoiceWoo
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'dpiw_settings' );
