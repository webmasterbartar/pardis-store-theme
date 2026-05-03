<?php
/**
 * Desktop Sidebar Template (Sticky)
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

$is_variable_product    = $product->is_type( 'variable' );
$variation_attributes   = $is_variable_product ? $product->get_variation_attributes() : array();
$color_attribute_slug   = 'pa_switch-color';
$color_attribute_source = null;

foreach ( $variation_attributes as $attribute_name => $options ) {
	if ( false !== strpos( $attribute_name, 'color' ) ) {
		$color_attribute_slug = str_replace( 'attribute_', '', $attribute_name );
		break;
	}
}

// Get product attributes for color selection
$attributes = $product->get_attributes();
foreach ( $attributes as $attribute ) {
	if ( $attribute->get_name() === $color_attribute_slug ) {
		$color_attribute_source = $attribute;
		break;
	}
}

// Get stock status
$stock_status   = $product->get_stock_status();
$stock_quantity = $product->get_stock_quantity();
$in_stock       = $product->is_in_stock();

// Establish initial price values (respect default variation if needed)
$initial_price_value         = (float) $product->get_price();
$initial_regular_price_value = (float) $product->get_regular_price();
$initial_sale_price_value    = (float) $product->get_sale_price();
$default_variation_product   = null;
$has_available_variations   = true;

if ( $is_variable_product ) {
	$available_variations = $product->get_available_variations();
	$has_available_variations = ! empty( $available_variations );

	if ( ! empty( $available_variations ) ) {
		$default_variation_data = $available_variations[0];

		if ( isset( $default_variation_data['variation_id'] ) ) {
			$default_variation_product = wc_get_product( $default_variation_data['variation_id'] );
		}

		if ( $default_variation_product ) {
			$initial_price_value         = (float) $default_variation_product->get_price();
			$initial_regular_price_value = (float) $default_variation_product->get_regular_price();
			$initial_sale_price_value    = (float) $default_variation_product->get_sale_price();
		}
	}
}

$has_initial_sale       = $initial_sale_price_value && $initial_sale_price_value < $initial_regular_price_value && $initial_regular_price_value > 0;
$display_initial_price  = $has_initial_sale ? $initial_sale_price_value : $initial_price_value;
$initial_discount_ratio = ( $has_initial_sale && $initial_regular_price_value > 0 )
	? round( ( ( $initial_regular_price_value - $initial_sale_price_value ) / $initial_regular_price_value ) * 100 )
	: 0;

// For simple products, use wc_price to ensure consistent formatting and SVG currency symbol
if ( $product->is_type( 'simple' ) ) {
	$formatted_current_price = wc_price( $product->get_price() );
	// Extract regular price if needed
	if ( $has_initial_sale && $initial_regular_price_value ) {
		$formatted_regular_price = wc_price( $initial_regular_price_value );
	} else {
		$formatted_regular_price = '';
	}
} else {
	$formatted_current_price = $display_initial_price ? wc_price( $display_initial_price ) : '';
	$formatted_regular_price = $initial_regular_price_value ? wc_price( $initial_regular_price_value ) : '';
}
?>


<div class="sidebar-wrapper">
	
	<?php
	// 1. COLOR SECTION
	$color_terms = wp_get_post_terms( $product->get_id(), $color_attribute_slug );
	
	if ( ! empty( $color_terms ) && ! is_wp_error( $color_terms ) ) :
		$color_attribute_name = 'attribute_' . $color_attribute_slug;
		?>
		<div class="sidebar-color-section" data-attribute-name="<?php echo esc_attr( $color_attribute_name ); ?>">
			<p class="color-label">
				<?php echo esc_html__( 'رنگ:', 'hello-elementor' ); ?> 
				<span class="color-selected-name">
					<?php echo esc_html( $color_terms[0]->name ); ?>
				</span>
			</p>
			<div class="color-swatches">
				<?php foreach ( $color_terms as $index => $term ) :
					// Get color code from Variation Swatches meta
					$color_code = get_term_meta( $term->term_id, 'product_attribute_color', true );
					
					// Fallback to default if empty
					if ( empty( $color_code ) ) {
						$color_code = '#CCCCCC';
					}
					
					$is_selected = $index === 0;
					?>
					<button 
						type="button"
						aria-label="<?php echo esc_attr( $term->name ); ?>"
						class="color-swatch <?php echo $is_selected ? 'is-selected' : ''; ?>"
						style="background-color: <?php echo esc_attr( $color_code ); ?>;"
						data-color="<?php echo esc_attr( $term->name ); ?>"
						data-color-id="<?php echo esc_attr( $term->term_id ); ?>"
						data-variation-value="<?php echo esc_attr( $term->slug ); ?>"
						data-color-name="<?php echo esc_attr( $term->name ); ?>"
						title="<?php echo esc_attr( $term->name ); ?>"
					></button>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
	
	<?php
	// 2. ROTATING MESSAGES (STOCK STATUS)
	?>
	<div class="sidebar-stock-section">
		<div class="stock-status-box <?php echo $in_stock ? 'in-stock' : 'out-of-stock'; ?>">
			<?php if ( $in_stock ) : ?>
				<div class="stock-label rotating-messages-container">
					<div class="rotating-messages-wrapper">
						<!-- Message 1 -->
						<div class="rotating-message">
							<span class="material-symbols-outlined">shopping_cart</span>
							<p><?php echo esc_html__( 'در سبد خرید ۲۰+ نفر', 'hello-elementor' ); ?></p>
						</div>
						<!-- Message 2 -->
						<div class="rotating-message">
							<span class="material-symbols-outlined">visibility</span>
							<p><?php echo esc_html__( '۵۰۰۰+ بازدید در ۲۴ ساعت اخیر', 'hello-elementor' ); ?></p>
						</div>
						<!-- Message 1 Clone for smooth loop -->
						<div class="rotating-message">
							<span class="material-symbols-outlined">shopping_cart</span>
							<p><?php echo esc_html__( 'در سبد خرید ۲۰+ نفر', 'hello-elementor' ); ?></p>
						</div>
					</div>
				</div>
			<?php else : ?>
				<div class="stock-label">
					<span class="material-symbols-outlined">block</span>
					<p><?php echo esc_html__( 'ناموجود', 'hello-elementor' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
	
	<?php if ( $display_initial_price ) : ?>
		<div class="sidebar-price-section">
			<div
				class="price-display"
				data-default-price="<?php echo esc_attr( $display_initial_price ); ?>"
				data-default-regular-price="<?php echo esc_attr( $initial_regular_price_value ); ?>"
			>
				<div class="price-top-row">
					<span class="price-discount-badge" <?php echo $has_initial_sale ? '' : 'style="display:none;"'; ?>>
						<?php echo $has_initial_sale ? esc_html( $initial_discount_ratio ) . esc_html__( '%', 'hello-elementor' ) : ''; ?>
					</span>

					<span class="price-regular-wrapper price-regular" <?php echo $has_initial_sale ? '' : 'style="display:none;"'; ?>>
						<?php echo $formatted_regular_price; // wp_kses_post removes SVG ?>
					</span>
				</div>

				<p
					class="price-current"
					data-currency="<?php echo esc_attr( get_woocommerce_currency_symbol() ); ?>"
				>
					<?php echo $formatted_current_price; // wp_kses_post removes SVG ?>
				</p>
			</div>
		</div>
	<?php endif; ?>
	
	<?php
	// 4. ADD TO CART BUTTON
	// فرم و دکمهٔ پیش‌فرض ووکامرس + یک دکمهٔ جدا برای AJAX
	?>
	<div class="sidebar-add-to-cart-original">
		<?php woocommerce_template_single_add_to_cart(); ?>
	</div>

	<div class="sidebar-add-to-cart-custom">
		<button 
			type="button" 
			class="single_add_to_cart_button button alt sidebar-ajax-add-to-cart<?php echo ( ! $in_stock || ( $is_variable_product && ! $has_available_variations ) ) ? ' disabled' : ''; ?>"
			<?php echo ( ! $in_stock || ( $is_variable_product && ! $has_available_variations ) ) ? 'disabled' : ''; ?>
		>
			<?php echo esc_html__( 'افزودن به سبد خرید', 'hello-elementor' ); ?>
		</button>
	</div>
	
	<?php
	// 5. PRICE UPDATE DATE
	if ( $display_initial_price ) : ?>
		<div class="sidebar-price-update">
			<p class="price-update-date">
				<?php echo esc_html__( 'قیمت به‌روزرسانی شده:', 'hello-elementor' ); ?> <?php echo date_i18n( 'd/m/Y' ); ?>
			</p>
		</div>
	<?php endif; ?>
	
	<div class="sidebar-share-section">
		<p class="share-label">
			<?php echo esc_html__( 'اشتراک‌گذاری این محصول:', 'hello-elementor' ); ?>
		</p>
		<div class="share-buttons">
			<?php
			$product_url   = get_permalink();
			$product_title = get_the_title();

			// Telegram share link.
			$telegram_url = 'https://t.me/share/url?url=' . urlencode( $product_url ) . '&text=' . urlencode( $product_title );

			// WhatsApp share link.
			$whatsapp_url = 'https://api.whatsapp.com/send?text=' . rawurlencode( $product_title . ' - ' . $product_url );

			$instagram_url = 'https://www.instagram.com/';
			?>
			
			<a 
				aria-label="<?php echo esc_attr__( 'اشتراک‌گذاری در تلگرام', 'hello-elementor' ); ?>"
				class="share-button telegram"
				href="<?php echo esc_url( $telegram_url ); ?>"
				target="_blank"
				rel="noopener noreferrer"
			>
				<svg width="30" height="30" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
					<path d="M12 4C10.4178 4 8.87103 4.46919 7.55544 5.34824C6.23985 6.22729 5.21447 7.47672 4.60897 8.93853C4.00347 10.4003 3.84504 12.0089 4.15372 13.5607C4.4624 15.1126 5.22433 16.538 6.34315 17.6569C7.46197 18.7757 8.88743 19.5376 10.4393 19.8463C11.9911 20.155 13.5997 19.9965 15.0615 19.391C16.5233 18.7855 17.7727 17.7602 18.6518 16.4446C19.5308 15.129 20 13.5823 20 12C20 9.87827 19.1571 7.84344 17.6569 6.34315C16.1566 4.84285 14.1217 4 12 4ZM15.93 9.48L14.62 15.67C14.52 16.11 14.26 16.21 13.89 16.01L11.89 14.53L10.89 15.46C10.8429 15.5215 10.7824 15.5715 10.7131 15.6062C10.6438 15.6408 10.5675 15.6592 10.49 15.66L10.63 13.66L14.33 10.31C14.5 10.17 14.33 10.09 14.09 10.23L9.55 13.08L7.55 12.46C7.12 12.33 7.11 12.03 7.64 11.83L15.35 8.83C15.73 8.72 16.05 8.94 15.93 9.48Z" fill="currentColor"/>
				</svg>
			</a>
			
			<a 
				aria-label="<?php echo esc_attr__( 'اشتراک‌گذاری در واتساپ', 'hello-elementor' ); ?>"
				class="share-button whatsapp"
				href="<?php echo esc_url( $whatsapp_url ); ?>"
				target="_blank"
				rel="noopener noreferrer"
			>
				<svg fill="currentColor" width="20" height="20" viewBox="0 0 30.667 30.667" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
					<path d="M30.667,14.939c0,8.25-6.74,14.938-15.056,14.938c-2.639,0-5.118-0.675-7.276-1.857L0,30.667l2.717-8.017 c-1.37-2.25-2.159-4.892-2.159-7.712C0.559,6.688,7.297,0,15.613,0C23.928,0.002,30.667,6.689,30.667,14.939z M15.61,2.382 c-6.979,0-12.656,5.634-12.656,12.56c0,2.748,0.896,5.292,2.411,7.362l-1.58,4.663l4.862-1.545c2,1.312,4.393,2.076,6.963,2.076 c6.979,0,12.658-5.633,12.658-12.559C28.27,8.016,22.59,2.382,15.61,2.382z M23.214,18.38c-0.094-0.151-0.34-0.243-0.708-0.427 c-0.367-0.184-2.184-1.069-2.521-1.189c-0.34-0.123-0.586-0.185-0.832,0.182c-0.243,0.367-0.951,1.191-1.168,1.437 c-0.215,0.245-0.43,0.276-0.799,0.095c-0.369-0.186-1.559-0.57-2.969-1.817c-1.097-0.972-1.838-2.169-2.052-2.536 c-0.217-0.366-0.022-0.564,0.161-0.746c0.165-0.165,0.369-0.428,0.554-0.643c0.185-0.213,0.246-0.364,0.369-0.609 c0.121-0.245,0.06-0.458-0.031-0.643c-0.092-0.184-0.829-1.984-1.138-2.717c-0.307-0.732-0.614-0.611-0.83-0.611 c-0.215,0-0.461-0.03-0.707-0.03S9.897,8.215,9.56,8.582s-1.291,1.252-1.291,3.054c0,1.804,1.321,3.543,1.506,3.787 c0.186,0.243,2.554,4.062,6.305,5.528c3.753,1.465,3.753,0.976,4.429,0.914c0.678-0.062,2.184-0.885,2.49-1.739 C23.307,19.268,23.307,18.533,23.214,18.38z"/>
				</svg>
			</a>
			
			<a 
				aria-label="<?php echo esc_attr__( 'اشتراک‌گذاری در اینستاگرام', 'hello-elementor' ); ?>"
				class="share-button instagram"
				href="<?php echo esc_url( $instagram_url ); ?>"
				target="_blank"
				rel="noopener noreferrer"
			>
				<svg fill="currentColor" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg">
					<path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8A3.6 3.6 0 0 0 7.6 20h8.8A3.6 3.6 0 0 0 20 16.4V7.6A3.6 3.6 0 0 0 16.4 4H7.6Zm4.6 3.2c-2.9 0-5.2 2.3-5.2 5.2s2.3 5.2 5.2 5.2 5.2-2.3 5.2-5.2-2.3-5.2-5.2-5.2Zm0 2a3.2 3.2 0 1 1 0 6.4 3.2 3.2 0 0 1 0-6.4Zm4.9-3.2c-.8 0-1.5.7-1.5 1.5s.7 1.5 1.5 1.5 1.5-.7 1.5-1.5-.7-1.5-1.5-1.5Z"></path>
				</svg>
			</a>
			
			<button 
				aria-label="<?php echo esc_attr__( 'کپی لینک محصول', 'hello-elementor' ); ?>"
				class="share-button copy-link copy-product-link"
				data-url="<?php echo esc_url( $product_url ); ?>"
			>
				<span class="material-symbols-outlined">link</span>
			</button>
		</div>
	</div>
	
</div>

