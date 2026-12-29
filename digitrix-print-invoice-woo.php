<?php
/**
 * Plugin Name:       Print Invoice & Packing Slip for WooCommerce — Digitrix
 * Plugin URI:        https://digitrix.net
 * Description:       Print clean, print-ready invoices and packing slips for WooCommerce orders using your browser print dialog. No heavy PDF library required.
 * Version:           1.0.0
 * Author:            Digitrix
 * Author URI:        https://digitrix.net
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       digitrix-print-invoice-woo
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * WC requires at least: 7.0
 * WC tested up to:   9.0
 *
 * @package DigitrixPrintInvoiceWoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DPIW_VERSION', '1.0.0' );
define( 'DPIW_PLUGIN_FILE', __FILE__ );
define( 'DPIW_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'DPIW_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Load the plugin text domain for translations.
 *
 * @return void
 */
function dpiw_load_textdomain() {
	load_plugin_textdomain( 'digitrix-print-invoice-woo', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'dpiw_load_textdomain', 1 );

/**
 * Check whether WooCommerce is active.
 *
 * @return bool
 */
function dpiw_is_woocommerce_active() {
	return class_exists( 'WooCommerce' );
}

/**
 * Show an admin notice when WooCommerce is missing. Never fatal.
 *
 * @return void
 */
function dpiw_woocommerce_missing_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	?>
	<div class="notice notice-warning">
		<p>
			<?php
			echo esc_html__( 'Print Invoice & Packing Slip for WooCommerce — Digitrix requires WooCommerce to be installed and active. The print features are disabled until WooCommerce is active.', 'digitrix-print-invoice-woo' );
			?>
		</p>
	</div>
	<?php
}

/**
 * Bootstrap the plugin once all plugins are loaded.
 *
 * @return void
 */
function dpiw_bootstrap() {
	if ( ! dpiw_is_woocommerce_active() ) {
		add_action( 'admin_notices', 'dpiw_woocommerce_missing_notice' );
		return;
	}

	require_once DPIW_PLUGIN_DIR . 'includes/class-dpiw-settings.php';
	require_once DPIW_PLUGIN_DIR . 'includes/class-dpiw-invoice.php';
	require_once DPIW_PLUGIN_DIR . 'includes/class-dpiw-admin.php';

	DPIW_Settings::instance();
	DPIW_Invoice::instance();
	DPIW_Admin::instance();
}
add_action( 'plugins_loaded', 'dpiw_bootstrap', 20 );

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage.
 *
 * @return void
 */
function dpiw_declare_hpos_compatibility() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
}
add_action( 'before_woocommerce_init', 'dpiw_declare_hpos_compatibility' );

/**
 * Activation hook: set sensible default options.
 *
 * @return void
 */
function dpiw_activate() {
	$defaults = array(
		'logo_url'      => '',
		'shop_address'  => '',
		'footer_note'   => __( 'Thank you for your business.', 'digitrix-print-invoice-woo' ),
		'invoice_prefix' => 'INV-',
		'next_number'   => 1,
	);

	if ( false === get_option( 'dpiw_settings', false ) ) {
		add_option( 'dpiw_settings', $defaults );
	}
}
register_activation_hook( __FILE__, 'dpiw_activate' );
