<?php
/**
 * Print-ready packing slip template. No prices are shown.
 *
 * Expects $dpiw_data with: order, invoice_number, shop_name, logo_url,
 * shop_address, footer_note.
 *
 * @package DigitrixPrintInvoiceWoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$order          = $dpiw_data['order'];
$invoice_number = $dpiw_data['invoice_number'];
$shop_name      = $dpiw_data['shop_name'];
$logo_url       = $dpiw_data['logo_url'];
$shop_address   = $dpiw_data['shop_address'];
$footer_note    = $dpiw_data['footer_note'];

$print_css_url = DPIW_PLUGIN_URL . 'assets/css/print.css';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>
		<?php
		printf(
			/* translators: %s: order number. */
			esc_html__( 'Packing Slip — Order %s', 'digitrix-print-invoice-woo' ),
			esc_html( $order->get_order_number() )
		);
		?>
	</title>
	<link rel="stylesheet" href="<?php echo esc_url( add_query_arg( 'ver', DPIW_VERSION, $print_css_url ) ); ?>" />
</head>
<body class="dpiw-document dpiw-packing-slip">
	<div class="dpiw-toolbar no-print">
		<button type="button" onclick="window.print();"><?php echo esc_html__( 'Print / Save as PDF', 'digitrix-print-invoice-woo' ); ?></button>
	</div>

	<header class="dpiw-header">
		<div class="dpiw-shop">
			<?php if ( '' !== $logo_url ) : ?>
				<img class="dpiw-logo" src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $shop_name ); ?>" />
			<?php endif; ?>
			<h1><?php echo esc_html( $shop_name ); ?></h1>
			<?php if ( '' !== $shop_address ) : ?>
				<p class="dpiw-shop-address"><?php echo nl2br( esc_html( $shop_address ) ); ?></p>
			<?php endif; ?>
		</div>
		<div class="dpiw-meta">
			<h2><?php echo esc_html__( 'Packing Slip', 'digitrix-print-invoice-woo' ); ?></h2>
			<p>
				<?php echo esc_html__( 'Order number:', 'digitrix-print-invoice-woo' ); ?>
				<strong><?php echo esc_html( $order->get_order_number() ); ?></strong>
			</p>
			<p>
				<?php echo esc_html__( 'Invoice number:', 'digitrix-print-invoice-woo' ); ?>
				<?php echo esc_html( $invoice_number ); ?>
			</p>
			<p>
				<?php echo esc_html__( 'Date:', 'digitrix-print-invoice-woo' ); ?>
				<?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?>
			</p>
		</div>
	</header>

	<section class="dpiw-addresses">
		<div class="dpiw-address">
			<h3><?php echo esc_html__( 'Ship to', 'digitrix-print-invoice-woo' ); ?></h3>
			<?php if ( $order->get_formatted_shipping_address() ) : ?>
				<p><?php echo wp_kses_post( $order->get_formatted_shipping_address( '<br/>' ) ); ?></p>
			<?php else : ?>
				<p><?php echo wp_kses_post( $order->get_formatted_billing_address( '<br/>' ) ); ?></p>
			<?php endif; ?>
			<?php if ( $order->get_billing_phone() ) : ?>
				<p><?php echo esc_html( $order->get_billing_phone() ); ?></p>
			<?php endif; ?>
		</div>
		<div class="dpiw-address">
			<h3><?php echo esc_html__( 'Shipping method', 'digitrix-print-invoice-woo' ); ?></h3>
			<p><?php echo esc_html( $order->get_shipping_method() ? $order->get_shipping_method() : __( '—', 'digitrix-print-invoice-woo' ) ); ?></p>
		</div>
	</section>

	<table class="dpiw-items">
		<thead>
			<tr>
				<th><?php echo esc_html__( 'Item', 'digitrix-print-invoice-woo' ); ?></th>
				<th><?php echo esc_html__( 'SKU', 'digitrix-print-invoice-woo' ); ?></th>
				<th class="dpiw-qty"><?php echo esc_html__( 'Qty', 'digitrix-print-invoice-woo' ); ?></th>
				<th class="dpiw-check"><?php echo esc_html__( 'Packed', 'digitrix-print-invoice-woo' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $order->get_items( 'line_item' ) as $item ) : ?>
				<?php
				$product = $item->get_product();
				$sku     = $product ? $product->get_sku() : '';
				?>
				<tr>
					<td><?php echo esc_html( $item->get_name() ); ?></td>
					<td><?php echo esc_html( '' !== $sku ? $sku : '—' ); ?></td>
					<td class="dpiw-qty"><?php echo esc_html( (string) $item->get_quantity() ); ?></td>
					<td class="dpiw-check"><span class="dpiw-checkbox" aria-hidden="true"></span></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( $order->get_customer_note() ) : ?>
		<section class="dpiw-note">
			<h3><?php echo esc_html__( 'Customer note', 'digitrix-print-invoice-woo' ); ?></h3>
			<p><?php echo nl2br( esc_html( $order->get_customer_note() ) ); ?></p>
		</section>
	<?php endif; ?>

	<?php if ( '' !== $footer_note ) : ?>
		<footer class="dpiw-footer">
			<p><?php echo nl2br( esc_html( $footer_note ) ); ?></p>
		</footer>
	<?php endif; ?>
</body>
</html>
