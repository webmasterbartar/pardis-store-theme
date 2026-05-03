<?php
/**
 * لیست محصولات تازهٔ فوتر (بر اساس تاریخ انتشار).
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * رندر <ul class="ps-footer__best-list"> با آخرین محصولات منتشرشده.
 *
 * @param int $limit تعداد آیتم (پیش‌فرض ۶).
 * @return string
 */
function hello_elementor_footer_latest_products_html( $limit = 6 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return '';
	}

	$limit = (int) apply_filters( 'hello_elementor_footer_latest_products_limit', max( 1, min( 20, (int) $limit ) ) );

	$args = array(
		'status'  => 'publish',
		'limit'   => $limit,
		'orderby' => 'date',
		'order'   => 'DESC',
		'return'  => 'objects',
	);

	$args = apply_filters( 'hello_elementor_footer_latest_products_args', $args );

	$products = wc_get_products( $args );
	if ( empty( $products ) ) {
		return '';
	}

	ob_start();
	echo '<ul class="ps-footer__best-list">';
	foreach ( $products as $product ) {
		if ( ! $product instanceof WC_Product ) {
			continue;
		}
		$url   = esc_url( $product->get_permalink() );
		$title = esc_html( wp_strip_all_tags( $product->get_name() ) );
		$price = $product->get_price_html();
		echo '<li class="ps-footer__best-item">';
		echo '<a class="ps-footer__best-name" href="' . $url . '">' . $title . '</a>';
		echo '<span class="ps-footer__best-price">' . wp_kses_post( $price ) . '</span>';
		echo '</li>';
	}
	echo '</ul>';

	return ob_get_clean();
}

add_shortcode(
	'hello_footer_latest_products',
	static function ( $atts ) {
		$atts = shortcode_atts(
			array( 'limit' => 6 ),
			$atts,
			'hello_footer_latest_products'
		);
		return hello_elementor_footer_latest_products_html( (int) $atts['limit'] );
	}
);
