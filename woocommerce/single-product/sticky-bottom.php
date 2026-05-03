<?php
/**
 * Mobile Sticky Bottom Bar Template
 * 
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! $product ) {
	return;
}

$is_variable_product    = $product->is_type( 'variable' );
$in_stock               = $product->is_in_stock();
$has_price              = $product->get_price() > 0;

// Get initial price values
$initial_price_value         = (float) $product->get_price();
$initial_regular_price_value = (float) $product->get_regular_price();
$initial_sale_price_value    = (float) $product->get_sale_price();

if ( $is_variable_product ) {
	$available_variations = $product->get_available_variations();
	$has_available_variations = ! empty( $available_variations );
	
	if ( ! empty( $available_variations ) ) {
		$default_variation_data = $available_variations[0];
		
		if ( isset( $default_variation_data['variation_id'] ) ) {
			$default_variation_product = wc_get_product( $default_variation_data['variation_id'] );
			
			if ( $default_variation_product ) {
				$initial_price_value         = (float) $default_variation_product->get_price();
				$initial_regular_price_value = (float) $default_variation_product->get_regular_price();
				$initial_sale_price_value    = (float) $default_variation_product->get_sale_price();
			}
		}
	}
}

$has_initial_sale       = $initial_sale_price_value && $initial_sale_price_value < $initial_regular_price_value && $initial_regular_price_value > 0;
$display_initial_price  = $has_initial_sale ? $initial_sale_price_value : $initial_price_value;

// Format prices
if ( $product->is_type( 'simple' ) ) {
	$formatted_current_price = wc_price( $product->get_price() );
	if ( $has_initial_sale && $initial_regular_price_value ) {
		$formatted_regular_price = wc_price( $initial_regular_price_value );
	} else {
		$formatted_regular_price = '';
	}
} else {
	$formatted_current_price = $display_initial_price ? wc_price( $display_initial_price ) : '';
	$formatted_regular_price = $initial_regular_price_value ? wc_price( $initial_regular_price_value ) : '';
}

// Get product ID
$product_id = $product->get_id();
?>

<div class="mobile-sticky-bottom-content">
	<?php if ( $in_stock && $has_price ) : ?>
		<button 
			type="button" 
			class="mobile-sticky-add-to-cart product-cart-button"
			data-product-id="<?php echo esc_attr( $product_id ); ?>"
			<?php echo ( $is_variable_product ) ? 'data-is-variable="true" disabled' : ''; ?>
			aria-label="<?php echo esc_attr__( 'افزودن به سبد خرید', 'hello-elementor' ); ?>"
		>
			<svg class="product-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
			</svg>
		</button>
	<?php else : ?>
		<button 
			type="button" 
			class="mobile-sticky-add-to-cart product-cart-button" 
			disabled
			aria-label="<?php echo esc_attr__( 'ناموجود', 'hello-elementor' ); ?>"
		>
			<svg class="product-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
			</svg>
		</button>
	<?php endif; ?>
	
	<div class="mobile-sticky-price">
		<?php if ( $has_initial_sale && $formatted_regular_price ) : ?>
			<p class="mobile-sticky-price-old"><?php echo $formatted_regular_price; // wp_kses_post removes SVG ?></p>
		<?php endif; ?>
		<?php if ( $display_initial_price ) : ?>
			<p class="mobile-sticky-price-current" data-default-price="<?php echo esc_attr( $display_initial_price ); ?>" data-default-regular-price="<?php echo esc_attr( $initial_regular_price_value ); ?>">
				<?php echo $formatted_current_price; // wp_kses_post removes SVG ?>
			</p>
		<?php else : ?>
			<p class="mobile-sticky-price-current"><?php esc_html_e( 'ناموجود', 'hello-elementor' ); ?></p>
		<?php endif; ?>
	</div>
</div>

