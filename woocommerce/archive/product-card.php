<?php
/**
 * Product Card Template
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

global $product;

if ( ! $product ) {
	return;
}

$is_in_stock = $product->is_in_stock();
$has_price = $product->get_price() > 0;
$regular_price = (float) $product->get_regular_price();
$sale_price = (float) $product->get_sale_price();
$has_discount = $regular_price && $sale_price && $sale_price < $regular_price;
$discount_percent = $has_discount ? round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 ) : 0;

// Get stock status
$stock_status = $product->get_stock_status();
$stock_quantity = $product->get_stock_quantity();

// Determine badge type
$badge_type = '';
$badge_text = '';
if ( ! $is_in_stock ) {
	$badge_type = 'out-of-stock';
	$badge_text = __( 'موجود نیست', 'hello-elementor' );
} elseif ( $has_discount && $discount_percent > 0 ) {
	$badge_type = 'discount';
	$badge_text = sprintf( __( '%d%% تخفیف', 'hello-elementor' ), $discount_percent );
} elseif ( $stock_quantity && $stock_quantity < 5 ) {
	$badge_type = 'limited';
	$badge_text = __( 'موجودی محدود', 'hello-elementor' );
} elseif ( $product->is_on_sale() ) {
	$badge_type = 'discount';
	$badge_text = __( 'حراج', 'hello-elementor' );
}

// Get product attributes for specs (Dynamic based on category settings)
$specs = array();

// Get product categories
$product_categories = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'ids' ) );

// Get category display attributes configuration (with parent inheritance)
$display_attributes = array();
if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) && class_exists( 'Hello_Category_Display_Attributes_Admin' ) ) {
	// Try to get attributes from all product categories (check each one)
	foreach ( $product_categories as $category_id ) {
		$category_attrs = Hello_Category_Display_Attributes_Admin::get_category_display_attributes_with_parents( $category_id );
		// If we found attributes for this category, use them (most specific)
		if ( ! empty( $category_attrs ) && is_array( $category_attrs ) ) {
			$display_attributes = $category_attrs;
			break;
		}
	}
}

// If display attributes are configured, use them
if ( ! empty( $display_attributes ) && is_array( $display_attributes ) ) {
	$product_attributes = $product->get_attributes();
	
	foreach ( $display_attributes as $attribute_config ) {
		$attribute_icon = isset( $attribute_config['icon'] ) ? $attribute_config['icon'] : '';
		$list_a = array();
		$list_b = array();
		if ( isset( $attribute_config['attributes_a'] ) && is_array( $attribute_config['attributes_a'] ) ) {
			$list_a = $attribute_config['attributes_a'];
		}
		if ( isset( $attribute_config['attributes_b'] ) && is_array( $attribute_config['attributes_b'] ) ) {
			$list_b = $attribute_config['attributes_b'];
		}
		// Old format: single "attributes" → part A only
		if ( empty( $list_a ) && empty( $list_b ) ) {
			if ( is_string( $attribute_config ) ) {
				$list_a = array( $attribute_config );
			} elseif ( is_array( $attribute_config ) ) {
				if ( isset( $attribute_config['attribute'] ) ) {
					$list_a = array( $attribute_config['attribute'] );
				} elseif ( isset( $attribute_config['attributes'] ) && is_array( $attribute_config['attributes'] ) ) {
					$list_a = $attribute_config['attributes'];
				}
			}
		}
		if ( empty( $list_a ) && empty( $list_b ) ) {
			continue;
		}

		$result_a = class_exists( 'Hello_Category_Display_Attributes_Admin' )
			? Hello_Category_Display_Attributes_Admin::get_first_attribute_value_for_product( $product, $list_a )
			: array( 'value' => '', 'label' => '' );
		$result_b = class_exists( 'Hello_Category_Display_Attributes_Admin' )
			? Hello_Category_Display_Attributes_Admin::get_first_attribute_value_for_product( $product, $list_b )
			: array( 'value' => '', 'label' => '' );

		$value_a = isset( $result_a['value'] ) ? trim( (string) $result_a['value'] ) : '';
		$value_b = isset( $result_b['value'] ) ? trim( (string) $result_b['value'] ) : '';
		if ( $value_a !== '' && $value_b !== '' ) {
			$slot_value = $value_a . ' | ' . $value_b;
		} elseif ( $value_a !== '' ) {
			$slot_value = $value_a;
		} else {
			$slot_value = $value_b;
		}
		$first_label = ( $value_a !== '' && isset( $result_a['label'] ) ) ? $result_a['label'] : ( isset( $result_b['label'] ) ? $result_b['label'] : '' );

		if ( $slot_value !== '' ) {
			$icon = '';
			if ( ! empty( $attribute_icon ) ) {
				if ( filter_var( $attribute_icon, FILTER_VALIDATE_URL ) ) {
					$icon = '<img src="' . esc_url( $attribute_icon ) . '" alt="' . esc_attr( $first_label ) . '" class="spec-icon" style="width: 20px; height: 20px;" />';
				} elseif ( is_numeric( $attribute_icon ) ) {
					$icon_url = wp_get_attachment_url( absint( $attribute_icon ) );
					if ( $icon_url ) {
						$icon = '<img src="' . esc_url( $icon_url ) . '" alt="' . esc_attr( $first_label ) . '" class="spec-icon" style="width: 20px; height: 20px;" />';
					}
				} else {
					$icon = wp_kses_post( $attribute_icon );
				}
			}
			if ( empty( $icon ) ) {
				$icon = '<svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>';
			}
			$specs[] = array(
				'value' => $slot_value,
				'label' => $first_label,
				'icon'  => $icon,
			);
		}
	}
}
// No else - if category has no display attributes configured, don't show any specs

// Get color variations for color dots
$color_terms = array();
$color_attr = '';
if ( isset( $attributes['pa_switch-color'] ) || isset( $attributes['pa_color'] ) ) {
	$color_attr = isset( $attributes['pa_switch-color'] ) ? 'pa_switch-color' : 'pa_color';
	$color_terms = wp_get_post_terms( $product->get_id(), $color_attr );
}

$card_classes = array( 'product-card' );
if ( ! $is_in_stock || ! $has_price ) {
	$card_classes[] = 'disabled';
}
?>

<div class="<?php echo esc_attr( implode( ' ', $card_classes ) ); ?>">

	<div class="product-content">
		
		<div class="product-image-wrapper">
			<div class="product-image-container">
				<div class="skeleton-image"></div>
				<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="product-image-link">
					<?php 
					$image_id = $product->get_image_id();
					if ( $image_id ) {
						// Use full-size image URL (بدون سایز 50x50 یا بندانگشتی)
						$image_url = wp_get_attachment_image_url( $image_id, 'full' );
						$image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
						if ( empty( $image_alt ) ) {
							$image_alt = $product->get_name();
						}
						?>
						<img 
							src="<?php echo esc_url( $image_url ); ?>" 
							alt="<?php echo esc_attr( $image_alt ); ?>" 
							class="product-image" 
							loading="lazy"
							onload="this.classList.add('loaded'); var skeleton = this.closest('.product-image-container').querySelector('.skeleton-image'); if(skeleton) skeleton.classList.add('hidden');"
						/>
						<?php
					} else {
						echo wc_placeholder_img( 'woocommerce_thumbnail', array( 'class' => 'product-image' ) );
					}
					?>
				</a>
				
				<?php
				/**
				 * Color Dots (only for variable products with colors)
				 */
				if ( $product->is_type( 'variable' ) && ! empty( $color_terms ) && ! is_wp_error( $color_terms ) ) :
					$color_count = count( $color_terms );
					$display_colors = array_slice( $color_terms, 0, 3 );
					?>
					<div class="product-colors">
						<?php foreach ( $display_colors as $index => $color_term ) : ?>
							<?php
							$color_code = get_term_meta( $color_term->term_id, 'product_attribute_color', true );
							if ( empty( $color_code ) ) {
								$color_code = '#CCCCCC';
							}
							?>
							<div 
								class="color-dot <?php echo $index === 0 ? 'active' : ''; ?>" 
								title="<?php echo esc_attr( $color_term->name ); ?>"
								style="background-color: <?php echo esc_attr( $color_code ); ?>;"
							></div>
						<?php endforeach; ?>
						<?php if ( $color_count > 3 ) : ?>
							<span class="text-xs text-gray-400 font-medium">+<?php echo esc_html( $color_count - 3 ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			
			<?php if ( $badge_type && $badge_text ) : ?>
				<div class="product-badge-mobile">
					<span class="product-badge <?php echo esc_attr( $badge_type ); ?>"><?php echo esc_html( $badge_text ); ?></span>
				</div>
			<?php endif; ?>
		</div>

		<div class="product-info">
			<h3 class="product-title">
				<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
					<?php echo esc_html( $product->get_name() ); ?>
				</a>
			</h3>

			<?php if ( ! empty( $specs ) ) : ?>
				<div class="product-specs">
					<?php 
					// Check if specs is new format (array of arrays) or old format (associative array)
					$is_new_format = ! empty( $specs ) && isset( $specs[0] ) && is_array( $specs[0] );
					
					if ( $is_new_format ) :
						// New format: dynamic attributes from category settings
						foreach ( $specs as $spec ) :
							if ( ! empty( $spec['value'] ) ) :
								// Use custom icon if provided, otherwise use default
								$icon = isset( $spec['icon'] ) && ! empty( $spec['icon'] ) ? $spec['icon'] : '<svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>';
								?>
								<div class="spec-item">
									<?php echo wp_kses_post( $icon ); ?>
									<span class="spec-text"><?php echo esc_html( $spec['value'] ); ?></span>
								</div>
								<?php
							endif;
						endforeach;
					else :
						// Old format: backward compatibility
						if ( isset( $specs['cpu'] ) ) : ?>
							<div class="spec-item">
								<svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
								</svg>
								<span class="spec-text"><?php echo esc_html( $specs['cpu'] ); ?></span>
							</div>
						<?php endif; ?>

						<?php if ( isset( $specs['gpu'] ) ) : ?>
							<div class="spec-item">
								<svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
								</svg>
								<span class="spec-text"><?php echo esc_html( $specs['gpu'] ); ?></span>
							</div>
						<?php endif; ?>

						<?php if ( isset( $specs['ram'] ) ) : ?>
							<div class="spec-item">
								<svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
								</svg>
								<span class="spec-text"><?php echo esc_html( $specs['ram'] ); ?></span>
							</div>
						<?php endif; ?>

						<?php if ( isset( $specs['storage'] ) ) : ?>
							<div class="spec-item">
								<svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
								</svg>
								<span class="spec-text"><?php echo esc_html( $specs['storage'] ); ?></span>
							</div>
						<?php endif;
					endif;
					?>
				</div>
			<?php endif; ?>

			<div class="product-footer">
				<div class="product-price-wrapper">
					<?php if ( $has_price && $is_in_stock ) : ?>
						<?php if ( $has_discount ) : ?>
							<div class="product-price-old"><?php echo wc_price( $regular_price ); ?></div>
						<?php endif; ?>
						<div class="product-price"><?php echo wc_price( $product->get_price() ); ?></div>
					<?php else : ?>
						<div class="product-price disabled">
							<?php esc_html_e( 'ناموجود', 'hello-elementor' ); ?>
						</div>
					<?php endif; ?>
				</div>
				
				<?php if ( $is_in_stock && $has_price ) : ?>
					<button 
						class="product-cart-button" 
						data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
						aria-label="<?php echo esc_attr__( 'افزودن به سبد خرید', 'hello-elementor' ); ?>"
					>
						<svg class="product-cart-icon product-cart-icon--cart" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
						</svg>
						<svg class="product-cart-icon product-cart-icon--check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
						</svg>
						<svg class="product-cart-icon product-cart-icon--spinner" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path d="M12 2a10 10 0 100 20" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
						</svg>
					</button>
				<?php else : ?>
					<button class="product-cart-button" disabled aria-label="<?php echo esc_attr__( 'ناموجود', 'hello-elementor' ); ?>">
						<svg class="product-cart-icon product-cart-icon--cart" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
						</svg>
					</button>
				<?php endif; ?>
			</div>

		</div>

	</div>

</div>

