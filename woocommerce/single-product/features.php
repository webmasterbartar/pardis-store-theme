<?php
/**
 * Product features section (guarantee, shipping, payment, etc.)
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allow developers to override / inject their own feature cards via filter.
 *
 * Each feature should include:
 * - icon   => Material Symbols name
 * - title  => Heading text
 * - text   => Supporting description
 */
global $product;

$warranty_title = '';
if ( $product instanceof WC_Product ) {
	// مقدار گارانتی از فیلد سفارشی (کد کاربر در functions.php)
	$warranty_title = get_post_meta( $product->get_id(), '_warranty', true );
}

// اگر خالی بود، مقدار پیش‌فرض
if ( '' === trim( $warranty_title ) ) {
	$warranty_title = __( 'گارانتی', 'hello-elementor' );
}

$features = apply_filters(
	'hello_elementor_single_product_features',
	array(
		array(
			'icon'  => 'verified_user',
			'title' => $warranty_title,
			'text'  => __( 'پشتیبانی کامل پس از خرید', 'hello-elementor' ),
		),
		array(
			'icon'  => 'local_shipping',
			'title' => __( 'ارسال سریع و رایگان', 'hello-elementor' ),
			'text'  => __( 'تحویل در سراسر کشور', 'hello-elementor' ),
		),
		array(
			'icon'  => 'lock',
			'title' => __( 'پرداخت امن', 'hello-elementor' ),
			'text'  => __( 'محافظت از اطلاعات شما', 'hello-elementor' ),
		),
	)
);

if ( empty( $features ) || ! is_array( $features ) ) {
	return;
}
?>

<div class="product-features-grid">
	<?php foreach ( $features as $feature ) : ?>
		<div class="product-feature-card">
			<div class="product-feature-icon" aria-hidden="true">
				<span class="material-symbols-outlined">
					<?php echo esc_html( $feature['icon'] ?? 'verified_user' ); ?>
				</span>
			</div>
			<div class="product-feature-text">
				<h4><?php echo esc_html( $feature['title'] ?? '' ); ?></h4>
				<?php if ( ! empty( $feature['text'] ) ) : ?>
					<p><?php echo esc_html( $feature['text'] ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>

