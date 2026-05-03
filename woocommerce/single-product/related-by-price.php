<?php
/**
 * Related products by price (custom layout)
 *
 * @package HelloElementor
 *
 * @var WC_Product[] $products
 * @var WC_Product   $current_product
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $products ) || ! is_array( $products ) ) {
	return;
}
?>

<div class="related-by-price-wrapper">
	<h2 class="related-by-price-title"><?php esc_html_e( 'محصولات مرتبط', 'hello-elementor' ); ?></h2>

	<div class="related-by-price-grid">
		<?php foreach ( $products as $product ) : ?>
			<?php
			if ( ! $product instanceof WC_Product ) {
				continue;
			}

			$is_current    = ( $current_product && $product->get_id() === $current_product->get_id() );
			$is_simple     = $product->is_type( 'simple' );
			$is_in_stock   = $product->is_in_stock();
			$price_raw     = $product->get_price();
			$has_price     = '' !== $price_raw && null !== $price_raw;
			$regular       = (float) $product->get_regular_price();
			$sale          = (float) $product->get_sale_price();
			$has_discount  = $has_price && $regular && $sale && $sale < $regular;
			$discount_pct  = $has_discount ? round( ( ( $regular - $sale ) / $regular ) * 100 ) : 0;
			?>
			<div class="related-by-price-card<?php echo $is_current ? ' is-current' : ''; ?>"<?php echo $is_current ? ' data-current="true"' : ''; ?>>
				<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="related-by-price-image-link">
					<?php echo $product->get_image( 'full' ); ?>
					<?php if ( $has_discount ) : ?>
						<span class="related-by-price-discount-badge">
							<?php echo esc_html( sprintf( '-%d%%', $discount_pct ) ); ?>
						</span>
					<?php endif; ?>
					<?php if ( $is_current ) : ?>
						<span class="related-by-price-current-pill"><?php esc_html_e( 'محصول فعلی', 'hello-elementor' ); ?></span>
					<?php endif; ?>
				</a>

				<div class="related-by-price-name-container">
					<h3 class="related-by-price-name">
						<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" title="<?php echo esc_attr( $product->get_name() ); ?>">
							<?php echo esc_html( $product->get_name() ); ?>
						</a>
					</h3>
				</div>

				<div class="related-by-price-footer">
					<?php if ( ! $has_price || ! $is_in_stock ) : ?>
						<div class="related-by-price-price-row">
							<div class="related-by-price-meta">
								<span class="related-by-price-out-of-stock"><?php esc_html_e( 'ناموجود', 'hello-elementor' ); ?></span>
							</div>
						</div>
					<?php else : ?>
						<div class="related-by-price-price-row">
							<div class="related-by-price-meta">
								<?php 
								if ( $has_discount ) {
									echo wc_price( $product->get_price() ); // Show only current price
								} else {
									echo $product->get_price_html(); // Show standard price (or range)
								}
								?>
							</div>
							<?php if ( $has_discount ) : ?>
								<span class="related-by-price-regular">
									<?php echo wc_price( $regular ); // wp_kses_post removes SVG ?>
								</span>
							<?php endif; ?>
						</div>

						<?php if ( ! $is_current && $is_simple ) : ?>
							<button
								type="button"
								class="related-by-price-add-to-cart"
								data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
							>
								<span class="material-symbols-outlined" aria-hidden="true">add_shopping_cart</span>
								<span><?php esc_html_e( 'افزودن به سبد خرید', 'hello-elementor' ); ?></span>
							</button>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>


