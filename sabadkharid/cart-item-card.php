<?php
/**
 * Single cart item card markup.
 *
 * Expected vars: $cart_item_key, $cart_item, $product, $product_id, $quantity,
 * $line_price, $line_regular, $has_discount, $image_url, $product_link, $warranty_text.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$max_qty = $product->get_max_purchase_quantity();
if ( $max_qty < 0 ) {
	$max_qty = 99;
}

$variant_display = function_exists( 'hello_elementor_get_cart_item_variation_display' )
	? hello_elementor_get_cart_item_variation_display( $cart_item )
	: null;

$warranty_label = apply_filters(
	'hello_elementor_cart_item_warranty_text',
	$warranty_text,
	$product,
	$cart_item
);
if ( '' === trim( (string) $warranty_label ) ) {
	$warranty_label = function_exists( 'hello_elementor_get_cart_default_warranty_text' )
		? hello_elementor_get_cart_default_warranty_text()
		: __( 'اصالت و سلامت فیزیکی کالا', 'hello-elementor' );
}

$show_insurance = apply_filters( 'hello_elementor_cart_item_show_insurance', false, $product, $cart_item );
$insurance_title = apply_filters( 'hello_elementor_cart_item_insurance_title', __( 'بیمه یکساله سامان', 'hello-elementor' ), $product, $cart_item );
$insurance_price = apply_filters( 'hello_elementor_cart_item_insurance_price', 450000, $product, $cart_item );
$selected_services = function_exists( 'hello_elementor_get_cart_item_services' )
	? hello_elementor_get_cart_item_services( $cart_item )
	: array();
$has_services = ! empty( $selected_services );
?>
<article
	class="cart-item<?php echo $show_insurance ? ' cart-item--has-addon' : ''; ?><?php echo $has_services ? ' cart-item--has-services' : ''; ?>"
	data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"
	data-original-price="<?php echo esc_attr( $line_regular > 0 ? $line_regular : $line_price ); ?>"
	data-price="<?php echo esc_attr( $line_price ); ?>"
	data-product-id="<?php echo esc_attr( $product_id ); ?>"
	data-max-qty="<?php echo esc_attr( $max_qty ); ?>"
	<?php echo $show_insurance ? 'data-insurance-price="' . esc_attr( $insurance_price ) . '"' : ''; ?>
>
	<div class="cart-item__main">
		<div class="cart-item__media">
			<?php if ( $product_link ) : ?>
				<a href="<?php echo esc_url( $product_link ); ?>">
					<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>"/>
				</a>
			<?php else : ?>
				<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>"/>
			<?php endif; ?>
		</div>

		<div class="cart-item__info">
			<?php if ( $product_link ) : ?>
				<h2 class="cart-item__title">
					<a href="<?php echo esc_url( $product_link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
				</h2>
			<?php else : ?>
				<h2 class="cart-item__title"><?php echo esc_html( $product->get_name() ); ?></h2>
			<?php endif; ?>

			<div class="cart-item__warranty" role="note">
				<span class="cart-item__warranty-icon" aria-hidden="true">
					<span class="cart-icon cart-icon--sm">verified_user</span>
				</span>
				<span class="cart-item__warranty-text"><?php echo esc_html( $warranty_label ); ?></span>
			</div>

			<?php if ( $has_services ) : ?>
				<div class="cart-item__services">
					<div class="cart-item__services-head">
						<span class="cart-icon cart-icon--sm cart-icon--primary" aria-hidden="true">extension</span>
						<span class="cart-item__services-title"><?php esc_html_e( 'افزونه‌های انتخابی', 'hello-elementor' ); ?></span>
					</div>
					<ul class="cart-item__services-list">
						<?php foreach ( $selected_services as $service ) : ?>
							<li class="cart-item__services-item">
								<span class="cart-item__services-name"><?php echo esc_html( $service['name'] ); ?></span>
								<?php if ( $service['price'] > 0 ) : ?>
									<span class="cart-item__services-price">+ <?php echo esc_html( number_format_i18n( $service['price'] ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="cart-item__bottom">
		<div class="cart-item__panel cart-item__panel--price">
			<div class="cart-item__panel-price">
				<?php if ( $has_discount && $line_regular > $line_price ) : ?>
					<div class="cart-item__price-old item-original-price-display"><?php echo hello_elementor_format_cart_price_html( $line_regular ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
				<div class="cart-item__price-current item-price-display"><?php echo hello_elementor_format_cart_price_html( $line_price ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</div>

			<div class="cart-item__panel-actions">
				<div class="cart-item__qty-wrap">
					<button type="button" class="cart-item__qty-btn btn-increase" aria-label="<?php esc_attr_e( 'افزایش تعداد', 'hello-elementor' ); ?>" <?php disabled( $quantity >= $max_qty ); ?>>
						<span class="cart-icon cart-icon--md" aria-hidden="true">add</span>
					</button>
					<div class="cart-item__qty-center">
						<span class="cart-item__qty-max"><?php esc_html_e( 'حداکثر', 'hello-elementor' ); ?></span>
						<span class="cart-item__qty-value item-quantity"><?php echo esc_html( number_format_i18n( $quantity ) ); ?></span>
					</div>
					<button type="button" class="cart-item__qty-btn btn-decrease<?php echo $quantity <= 1 ? ' is-trash' : ''; ?>" aria-label="<?php echo esc_attr( $quantity <= 1 ? __( 'حذف از سبد', 'hello-elementor' ) : __( 'کاهش تعداد', 'hello-elementor' ) ); ?>">
						<span class="cart-icon cart-icon--md" aria-hidden="true"><?php echo $quantity <= 1 ? 'delete_outline' : 'remove'; ?></span>
					</button>
				</div>

				<button type="button" class="cart-item__remove-inline btn-remove" aria-label="<?php esc_attr_e( 'حذف از سبد', 'hello-elementor' ); ?>">
					<span class="cart-icon cart-icon--md" aria-hidden="true">delete_outline</span>
				</button>

				<?php if ( ! empty( $variant_display['label'] ) ) : ?>
					<div class="cart-item__variant" title="<?php echo esc_attr( $variant_display['label'] ); ?>">
						<span class="cart-item__variant-swatch" style="background-color: <?php echo esc_attr( $variant_display['color'] ); ?>;"></span>
						<span class="cart-item__variant-label"><?php echo esc_html( $variant_display['label'] ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $show_insurance ) : ?>
			<div class="cart-item__panel cart-item__panel--insurance">
				<div class="cart-item__insurance-head">
					<span class="cart-item__insurance-title"><?php echo esc_html( $insurance_title ); ?></span>
				</div>
				<div class="cart-item__insurance-foot">
					<div class="cart-item__insurance-price"><?php echo wp_kses_post( wc_price( $insurance_price ) ); ?></div>
					<label class="cart-item__insurance-toggle">
						<input class="cart-item__insurance-input insurance-toggle" type="checkbox" value="1"/>
						<span class="cart-item__insurance-toggle-ui" aria-hidden="true"></span>
					</label>
				</div>
			</div>
		<?php endif; ?>
	</div>
</article>
