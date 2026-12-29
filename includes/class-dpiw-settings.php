<?php
/**
 * Settings for Print Invoice & Packing Slip for WooCommerce — Digitrix.
 *
 * @package DigitrixPrintInvoiceWoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles the WooCommerce submenu settings page and stored options.
 */
class DPIW_Settings {

	/**
	 * Singleton instance.
	 *
	 * @var DPIW_Settings|null
	 */
	private static $instance = null;

	/**
	 * Option key.
	 *
	 * @var string
	 */
	const OPTION_KEY = 'dpiw_settings';

	/**
	 * Get the singleton instance.
	 *
	 * @return DPIW_Settings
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
		add_action( 'admin_menu', array( $this, 'register_menu' ), 99 );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Get all settings merged with defaults.
	 *
	 * @return array<string,mixed>
	 */
	public static function get_settings() {
		$defaults = array(
			'logo_url'       => '',
			'shop_address'   => '',
			'footer_note'    => '',
			'invoice_prefix' => 'INV-',
			'next_number'    => 1,
		);

		$saved = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		return array_merge( $defaults, $saved );
	}

	/**
	 * Get a single setting value.
	 *
	 * @param string $key     Setting key.
	 * @param mixed  $default Fallback value.
	 * @return mixed
	 */
	public static function get( $key, $default = '' ) {
		$settings = self::get_settings();
		return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
	}

	/**
	 * Register the submenu under WooCommerce.
	 *
	 * @return void
	 */
	public function register_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Print Invoice', 'digitrix-print-invoice-woo' ),
			__( 'Print Invoice', 'digitrix-print-invoice-woo' ),
			'manage_woocommerce',
			'dpiw-settings',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Register settings, section and fields.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			'dpiw_settings_group',
			self::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => array(),
			)
		);

		add_settings_section(
			'dpiw_main_section',
			__( 'Shop details shown on printed documents', 'digitrix-print-invoice-woo' ),
			'__return_false',
			'dpiw-settings'
		);

		add_settings_field( 'logo_url', __( 'Logo URL', 'digitrix-print-invoice-woo' ), array( $this, 'field_logo_url' ), 'dpiw-settings', 'dpiw_main_section' );
		add_settings_field( 'shop_address', __( 'Shop address', 'digitrix-print-invoice-woo' ), array( $this, 'field_shop_address' ), 'dpiw-settings', 'dpiw_main_section' );
		add_settings_field( 'footer_note', __( 'Footer note', 'digitrix-print-invoice-woo' ), array( $this, 'field_footer_note' ), 'dpiw-settings', 'dpiw_main_section' );
		add_settings_field( 'invoice_prefix', __( 'Invoice prefix', 'digitrix-print-invoice-woo' ), array( $this, 'field_invoice_prefix' ), 'dpiw-settings', 'dpiw_main_section' );
		add_settings_field( 'next_number', __( 'Next invoice number', 'digitrix-print-invoice-woo' ), array( $this, 'field_next_number' ), 'dpiw-settings', 'dpiw_main_section' );
	}

	/**
	 * Sanitize submitted settings.
	 *
	 * @param mixed $input Raw input from the settings form.
	 * @return array<string,mixed>
	 */
	public function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return self::get_settings();
		}

		$current = self::get_settings();

		$current['logo_url']       = isset( $input['logo_url'] ) ? esc_url_raw( $input['logo_url'] ) : '';
		$current['shop_address']   = isset( $input['shop_address'] ) ? sanitize_textarea_field( $input['shop_address'] ) : '';
		$current['footer_note']    = isset( $input['footer_note'] ) ? sanitize_textarea_field( $input['footer_note'] ) : '';
		$current['invoice_prefix'] = isset( $input['invoice_prefix'] ) ? sanitize_text_field( $input['invoice_prefix'] ) : 'INV-';
		$current['next_number']    = isset( $input['next_number'] ) ? max( 1, absint( $input['next_number'] ) ) : 1;

		return $current;
	}

	/**
	 * Render the logo URL field.
	 *
	 * @return void
	 */
	public function field_logo_url() {
		$value = (string) self::get( 'logo_url', '' );
		if ( '' === $value ) {
			$logo_id = get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				$url = wp_get_attachment_image_url( $logo_id, 'full' );
				if ( $url ) {
					$value = $url;
				}
			}
		}
		printf(
			'<input type="url" class="regular-text" name="%1$s[logo_url]" value="%2$s" placeholder="https://" />' .
			'<p class="description">%3$s</p>',
			esc_attr( self::OPTION_KEY ),
			esc_url( $value ),
			esc_html__( 'Leave the saved value empty to fall back to your Customizer site logo at print time.', 'digitrix-print-invoice-woo' )
		);
	}

	/**
	 * Render the shop address field.
	 *
	 * @return void
	 */
	public function field_shop_address() {
		printf(
			'<textarea class="large-text" rows="3" name="%1$s[shop_address]">%2$s</textarea>',
			esc_attr( self::OPTION_KEY ),
			esc_textarea( (string) self::get( 'shop_address', '' ) )
		);
	}

	/**
	 * Render the footer note field.
	 *
	 * @return void
	 */
	public function field_footer_note() {
		printf(
			'<textarea class="large-text" rows="2" name="%1$s[footer_note]">%2$s</textarea>',
			esc_attr( self::OPTION_KEY ),
			esc_textarea( (string) self::get( 'footer_note', '' ) )
		);
	}

	/**
	 * Render the invoice prefix field.
	 *
	 * @return void
	 */
	public function field_invoice_prefix() {
		printf(
			'<input type="text" class="regular-text" name="%1$s[invoice_prefix]" value="%2$s" />',
			esc_attr( self::OPTION_KEY ),
			esc_attr( (string) self::get( 'invoice_prefix', 'INV-' ) )
		);
	}

	/**
	 * Render the next invoice number field.
	 *
	 * @return void
	 */
	public function field_next_number() {
		printf(
			'<input type="number" min="1" step="1" name="%1$s[next_number]" value="%2$d" />' .
			'<p class="description">%3$s</p>',
			esc_attr( self::OPTION_KEY ),
			absint( self::get( 'next_number', 1 ) ),
			esc_html__( 'The next new invoice will use this number, then it increases by one.', 'digitrix-print-invoice-woo' )
		);
	}

	/**
	 * Render the settings page.
	 *
	 * @return void
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'digitrix-print-invoice-woo' ) );
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'Print Invoice — Settings', 'digitrix-print-invoice-woo' ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'dpiw_settings_group' );
				do_settings_sections( 'dpiw-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
