<?php
/**
 * Admin order UI: list actions and single-order meta box.
 *
 * @package DigitrixPrintInvoiceWoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds Print Invoice / Print Packing Slip entry points in WooCommerce admin.
 */
class DPIW_Admin {

	/**
	 * Singleton instance.
	 *
	 * @var DPIW_Admin|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return DPIW_Admin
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
		// Row actions on the orders list (classic and HPOS screens both
		// expose this filter through the list table).
		add_filter( 'woocommerce_admin_order_actions', array( $this, 'add_order_actions' ), 20, 2 );

		// Meta box on the single order screen.
		add_action( 'add_meta_boxes', array( $this, 'register_meta_box' ) );

		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	/**
	 * Enqueue small admin styles on WooCommerce order screens only.
	 *
	 * @param string $hook Current admin page hook.
	 * @return void
	 */
	public function enqueue_admin_assets( $hook ) {
		unset( $hook );
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen ) {
			return;
		}
		$allowed = array( 'shop_order', 'woocommerce_page_wc-orders', 'edit-shop_order' );
		if ( ! in_array( $screen->id, $allowed, true ) ) {
			return;
		}
		wp_enqueue_style( 'dpiw-admin', DPIW_PLUGIN_URL . 'assets/css/admin.css', array(), DPIW_VERSION );
	}

	/**
	 * Add print actions to the orders list.
	 *
	 * @param array    $actions Existing order actions.
	 * @param WC_Order $order   Current order.
	 * @return array<string,array<string,string>>
	 */
	public function add_order_actions( $actions, $order ) {
		if ( ! current_user_can( 'edit_shop_orders' ) && ! current_user_can( 'manage_woocommerce' ) ) {
			return $actions;
		}

		$order_id = $order->get_id();

		$actions['dpiw_invoice'] = array(
			'url'    => DPIW_Invoice::get_print_url( $order_id, 'invoice' ),
			'name'   => __( 'Print Invoice', 'digitrix-print-invoice-woo' ),
			'action' => 'dpiw-invoice',
			'target' => '_blank',
		);

		$actions['dpiw_packing_slip'] = array(
			'url'    => DPIW_Invoice::get_print_url( $order_id, 'packing-slip' ),
			'name'   => __( 'Print Packing Slip', 'digitrix-print-invoice-woo' ),
			'action' => 'dpiw-packing-slip',
			'target' => '_blank',
		);

		return $actions;
	}

	/**
	 * Register the print meta box on order screens.
	 *
	 * @return void
	 */
	public function register_meta_box() {
		$screen = class_exists( '\Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController' )
			? wc_get_page_screen_id( 'shop-order' )
			: 'shop_order';

		add_meta_box(
			'dpiw-print-box',
			__( 'Print documents — Digitrix', 'digitrix-print-invoice-woo' ),
			array( $this, 'render_meta_box' ),
			$screen,
			'side',
			'default'
		);
	}

	/**
	 * Render the print meta box.
	 *
	 * @param WP_Post|object $post_or_order Post object or order object (HPOS).
	 * @return void
	 */
	public function render_meta_box( $post_or_order ) {
		$order = null;

		if ( $post_or_order instanceof WC_Order ) {
			$order = $post_or_order;
		} elseif ( isset( $post_or_order->ID ) ) {
			$order = wc_get_order( absint( $post_or_order->ID ) );
		}

		if ( ! $order instanceof WC_Order ) {
			echo '<p>' . esc_html__( 'Save the order first to print documents.', 'digitrix-print-invoice-woo' ) . '</p>';
			return;
		}

		if ( ! current_user_can( 'edit_shop_orders' ) && ! current_user_can( 'manage_woocommerce' ) ) {
			echo '<p>' . esc_html__( 'You do not have permission to print documents for this order.', 'digitrix-print-invoice-woo' ) . '</p>';
			return;
		}

		$order_id        = $order->get_id();
		$invoice_number  = $order->get_meta( DPIW_Invoice::META_INVOICE_NUMBER );
		$invoice_url     = DPIW_Invoice::get_print_url( $order_id, 'invoice' );
		$packing_url     = DPIW_Invoice::get_print_url( $order_id, 'packing-slip' );
		?>
		<p>
			<a class="button button-primary" target="_blank" rel="noopener" href="<?php echo esc_url( $invoice_url ); ?>">
				<?php echo esc_html__( 'Print Invoice', 'digitrix-print-invoice-woo' ); ?>
			</a>
		</p>
		<p>
			<a class="button" target="_blank" rel="noopener" href="<?php echo esc_url( $packing_url ); ?>">
				<?php echo esc_html__( 'Print Packing Slip', 'digitrix-print-invoice-woo' ); ?>
			</a>
		</p>
		<?php if ( is_string( $invoice_number ) && '' !== $invoice_number ) : ?>
			<p class="description">
				<?php
				printf(
					/* translators: %s: invoice number. */
					esc_html__( 'Invoice number: %s', 'digitrix-print-invoice-woo' ),
					esc_html( $invoice_number )
				);
				?>
			</p>
		<?php endif; ?>
		<?php
	}
}
