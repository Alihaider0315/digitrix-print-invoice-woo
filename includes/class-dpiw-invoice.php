<?php
/**
 * Invoice number handling and print-view rendering.
 *
 * @package DigitrixPrintInvoiceWoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generates sequential invoice numbers and renders print documents.
 */
class DPIW_Invoice {

	/**
	 * Singleton instance.
	 *
	 * @var DPIW_Invoice|null
	 */
	private static $instance = null;

	/**
	 * Order meta key that stores the invoice number.
	 *
	 * @var string
	 */
	const META_INVOICE_NUMBER = '_dpiw_invoice_number';

	/**
	 * Get the singleton instance.
	 *
	 * @return DPIW_Invoice
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor: register hooks.
	 */
	private function __construct() {
		add_action( 'admin_post_dpiw_print', array( $this, 'handle_print_request' ) );
	}

	/**
	 * Build the print URL for an order.
	 *
	 * @param int    $order_id Order ID.
	 * @param string $type     Document type: invoice or packing-slip.
	 * @return string
	 */
	public static function get_print_url( $order_id, $type = 'invoice' ) {
		$type = ( 'packing-slip' === $type ) ? 'packing-slip' : 'invoice';

		return wp_nonce_url(
			add_query_arg(
				array(
					'action'   => 'dpiw_print',
					'order_id' => absint( $order_id ),
					'type'     => $type,
				),
				admin_url( 'admin-post.php' )
			),
			'dpiw_print_' . absint( $order_id )
		);
	}

	/**
	 * Get the existing invoice number for an order, or generate and store one.
	 *
	 * @param WC_Order $order WooCommerce order.
	 * @return string Formatted invoice number, e.g. INV-1001.
	 */
	public function get_or_create_invoice_number( $order ) {
		$existing = $order->get_meta( self::META_INVOICE_NUMBER );
		if ( is_string( $existing ) && '' !== $existing ) {
			return $existing;
		}

		$settings = DPIW_Settings::get_settings();
		$prefix   = isset( $settings['invoice_prefix'] ) ? (string) $settings['invoice_prefix'] : 'INV-';
		$next     = isset( $settings['next_number'] ) ? max( 1, absint( $settings['next_number'] ) ) : 1;

		// Sequence is prefix + next counter; the order ID is kept in the
		// document as the order reference, keeping numbers gap-free.
		$number = $prefix . $next;

		$order->update_meta_data( self::META_INVOICE_NUMBER, $number );
		$order->save();

		$settings['next_number'] = $next + 1;
		update_option( DPIW_Settings::OPTION_KEY, $settings );

		return $number;
	}

	/**
	 * Handle a print request from admin-post.php.
	 *
	 * Verifies capability and nonce, loads the order, then renders a
	 * standalone print-ready document and exits.
	 *
	 * @return void
	 */
	public function handle_print_request() {
		if ( ! current_user_can( 'edit_shop_orders' ) && ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You do not have permission to print this document.', 'digitrix-print-invoice-woo' ) );
		}

		$order_id = isset( $_GET['order_id'] ) ? absint( wp_unslash( $_GET['order_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nonce verified below.
		if ( $order_id <= 0 ) {
			wp_die( esc_html__( 'Invalid order.', 'digitrix-print-invoice-woo' ) );
		}

		check_admin_referer( 'dpiw_print_' . $order_id );

		$type  = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'invoice'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nonce verified above via check_admin_referer.
		$type  = ( 'packing-slip' === $type ) ? 'packing-slip' : 'invoice';
		$order = wc_get_order( $order_id );

		if ( ! $order instanceof WC_Order ) {
			wp_die( esc_html__( 'Order not found.', 'digitrix-print-invoice-woo' ) );
		}

		$invoice_number = $this->get_or_create_invoice_number( $order );
		$settings       = DPIW_Settings::get_settings();

		$logo_url = isset( $settings['logo_url'] ) ? (string) $settings['logo_url'] : '';
		if ( '' === $logo_url ) {
			$logo_id = get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				$url = wp_get_attachment_image_url( $logo_id, 'full' );
				if ( $url ) {
					$logo_url = $url;
				}
			}
		}

		$data = array(
			'order'          => $order,
			'invoice_number' => $invoice_number,
			'shop_name'      => get_bloginfo( 'name' ),
			'logo_url'       => $logo_url,
			'shop_address'   => isset( $settings['shop_address'] ) ? (string) $settings['shop_address'] : '',
			'footer_note'    => isset( $settings['footer_note'] ) ? (string) $settings['footer_note'] : '',
		);

		$template = ( 'packing-slip' === $type )
			? DPIW_PLUGIN_DIR . 'templates/packing-slip.php'
			: DPIW_PLUGIN_DIR . 'templates/invoice.php';

		// $data is extracted inside the template scope only.
		$dpiw_data = $data;
		include $template;
		exit;
	}
}
