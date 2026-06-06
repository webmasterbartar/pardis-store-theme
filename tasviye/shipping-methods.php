<?php
/**
 * Wrapper: خروجی استاندارد shipping ووکامرس برای UI تسویه.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
	return;
}

if ( ! WC()->cart->needs_shipping() ) {
	echo '<p class="tasviye-wc-placeholder">' . esc_html__( 'برای این سفارش ارسال لازم نیست.', 'hello-elementor' ) . '</p>';
	return;
}

if ( ! wc_shipping_enabled() || 0 === wc_get_shipping_method_count( true ) ) {
	echo '<p class="tasviye-wc-placeholder">' . esc_html__( 'هیچ روش ارسالی در فروشگاه فعال نیست. لطفاً با پشتیبانی تماس بگیرید.', 'hello-elementor' ) . '</p>';
	return;
}

ob_start();
wc_cart_totals_shipping_html();
$shipping_html = ob_get_clean();

if ( '' !== trim( $shipping_html ) ) {
	echo $shipping_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WC template output.
} elseif ( ! WC()->cart->show_shipping() ) {
	echo '<p class="tasviye-wc-placeholder">' . esc_html__( 'استان و شهر را وارد کنید تا روش‌های ارسال نمایش داده شوند.', 'hello-elementor' ) . '</p>';
} else {
	echo '<p class="tasviye-wc-placeholder">' . esc_html__( 'روش ارسالی برای آدرس شما یافت نشد. لطفاً با پشتیبانی تماس بگیرید.', 'hello-elementor' ) . '</p>';
}
