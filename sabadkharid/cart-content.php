<?php
/**
 * محتوای صفحه سبد خرید (بدون هدر/فوتر) — داده از ووکامرس.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cart = function_exists( 'WC' ) && WC()->cart ? WC()->cart : null;
$cart_count = $cart ? (int) $cart->get_cart_contents_count() : 0;
?>

<main class="cart-main" id="content">
	<div class="cart-container">
		<div class="cart-layout">

			<section class="cart-items-col" id="cart-items-container" aria-label="<?php esc_attr_e( 'اقلام سبد خرید', 'hello-elementor' ); ?>">
				<div class="cart-items-col__header">
					<h1 class="cart-items-col__title">
						<span class="cart-icon cart-icon--xl cart-icon--primary" aria-hidden="true">shopping_bag</span>
						<?php esc_html_e( 'سبد خرید شما', 'hello-elementor' ); ?>
					</h1>
					<span class="cart-items-col__count" id="total-items-badge">
						<?php echo esc_html( number_format_i18n( $cart_count ) . ' ' . __( 'کالا', 'hello-elementor' ) ); ?>
					</span>
				</div>

				<?php if ( ! $cart || $cart->is_empty() ) : ?>
					<div class="cart-empty-message">
						<span class="cart-icon cart-icon--xl cart-icon--muted" aria-hidden="true">shopping_cart_off</span>
						<p><?php esc_html_e( 'سبد خرید شما خالی است.', 'hello-elementor' ); ?></p>
						<a class="cart-btn cart-btn--shop" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>">
							<?php esc_html_e( 'مشاهده فروشگاه', 'hello-elementor' ); ?>
						</a>
					</div>
				<?php else : ?>
					<div class="cart-items-list">
						<?php
						foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
							$product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
							if ( ! $product || ! $product->exists() ) {
								continue;
							}

							$product_id     = $product->get_id();
							$quantity       = max( 1, (int) $cart_item['quantity'] );
							$regular_price  = (float) $product->get_regular_price();
							$sale_price     = (float) $product->get_price();
							$line_regular   = $regular_price > 0 ? (int) round( $regular_price * $quantity ) : 0;
							$line_price     = (int) round( (float) $cart_item['line_total'] );
							if ( $line_price <= 0 ) {
								$line_price = (int) round( $sale_price * $quantity );
							}
							$has_discount   = $regular_price > $sale_price && $regular_price > 0;
							$image_url      = function_exists( 'hello_elementor_get_product_image_url' )
								? hello_elementor_get_product_image_url( $product )
								: wc_placeholder_img_src( 'full' );
							$product_link   = $product->is_visible() ? $product->get_permalink() : '';
							$warranty_text  = function_exists( 'hello_elementor_get_product_warranty_text' )
								? hello_elementor_get_product_warranty_text( $product_id )
								: '';

							$context = array(
								'cart_item_key' => $cart_item_key,
								'cart_item'     => $cart_item,
								'product'       => $product,
								'product_id'    => $product_id,
								'quantity'      => $quantity,
								'line_price'    => $line_price,
								'line_regular'  => $line_regular,
								'has_discount'  => $has_discount,
								'image_url'     => $image_url,
								'product_link'  => $product_link,
								'warranty_text' => $warranty_text,
							);

							wc_get_template(
								'sabadkharid/cart-item-card.php',
								$context,
								'',
								get_stylesheet_directory() . '/'
							);
						}
						?>
					</div>
				<?php endif; ?>
			</section>

			<?php if ( $cart && ! $cart->is_empty() ) : ?>
				<?php
				$cart->calculate_totals();
				$subtotal        = (float) $cart->get_subtotal();
				$total           = (float) $cart->get_total( 'edit' );
				$items_count     = $cart_count;
				$regular_subtotal = 0.0;

				foreach ( $cart->get_cart() as $cart_item ) {
					$product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
					if ( ! $product || ! $product->exists() ) {
						continue;
					}

					$quantity      = max( 1, (int) $cart_item['quantity'] );
					$regular_price = (float) $product->get_regular_price();
					$active_price  = (float) $product->get_price();
					$base_price    = $regular_price > 0 ? $regular_price : $active_price;

					$regular_subtotal += $base_price * $quantity;
				}

				$discount = max( 0, $regular_subtotal - $subtotal );
				?>
				<aside class="cart-summary-col" aria-label="<?php esc_attr_e( 'خلاصه سفارش', 'hello-elementor' ); ?>">
					<div class="cart-summary">
						<h2 class="cart-summary__title">
							<span class="cart-icon cart-icon--primary" aria-hidden="true">receipt_long</span>
							<?php esc_html_e( 'خلاصه سفارش', 'hello-elementor' ); ?>
						</h2>
						<div class="cart-summary__rows">
							<div class="cart-summary__row">
								<span class="cart-summary__row-label" id="summary-items-count">
									<?php
									printf(
										/* translators: %s: items count */
										esc_html__( 'قیمت کالاها (%s)', 'hello-elementor' ),
										esc_html( number_format_i18n( $items_count ) )
									);
									?>
								</span>
								<span class="cart-summary__row-value" id="summary-original-price"><?php echo hello_elementor_format_cart_price_html( $subtotal ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</div>
						</div>
						<div class="cart-summary__total-block">
							<div class="cart-summary__total-row">
								<span class="cart-summary__total-label"><?php esc_html_e( 'مبلغ قابل پرداخت', 'hello-elementor' ); ?></span>
								<div class="cart-summary__total-amount-wrap">
									<span class="cart-summary__total-amount" id="summary-total-price"><?php echo hello_elementor_format_cart_price_html( $total ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</div>
							</div>
							<?php if ( $discount > 0 ) : ?>
								<div class="cart-summary__profit" id="summary-profit-container">
									<span>
										<?php esc_html_e( 'سود شما از این خرید:', 'hello-elementor' ); ?>
										<span id="summary-profit"><?php echo hello_elementor_format_cart_price_html( $discount ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									</span>
								</div>
							<?php endif; ?>
						</div>
						<a class="cart-btn" href="<?php echo esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : ( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'checkout' ) : home_url( '/' ) ) ); ?>">
							<?php esc_html_e( 'ادامه خرید', 'hello-elementor' ); ?>
						</a>
					</div>
				</aside>
			<?php endif; ?>

		</div>
	</div>
</main>
