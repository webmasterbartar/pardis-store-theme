<?php
/**
 * Shipping methods – cart table row OR checkout tasviye cards.
 *
 * @package HelloElementor
 * @version 8.8.0
 */

defined( 'ABSPATH' ) || exit;

$formatted_destination    = isset( $formatted_destination ) ? $formatted_destination : WC()->countries->get_formatted_address( $package['destination'], ', ' );
$has_calculated_shipping  = ! empty( $has_calculated_shipping );
$show_shipping_calculator = ! empty( $show_shipping_calculator );
$calculator_text          = '';
$available_methods        = isset( $available_methods ) ? $available_methods : array();
$index                    = isset( $index ) ? (int) $index : 0;
$chosen_method            = isset( $chosen_method ) ? $chosen_method : '';
$package_name             = isset( $package_name ) ? $package_name : '';

/**
 * Checkout: کارت‌های سفارشی (همان name/class استاندارد WC برای JS و ثبت سفارش).
 */
if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_cart() ) {
	if ( ! empty( $available_methods ) && is_array( $available_methods ) ) {
		?>
		<div class="tasviye-option-list tasviye-option-list--shipping" data-package-index="<?php echo esc_attr( $index ); ?>">
			<ul id="shipping_method" class="woocommerce-shipping-methods tasviye-wc-shipping-methods-list">
				<?php foreach ( $available_methods as $method ) : ?>
					<?php
					$method_id = $method->get_id();
					$input_id  = 'shipping_method_' . $index . '_' . sanitize_title( $method_id );
					?>
					<li class="tasviye-shipping-method-item">
						<label class="tasviye-option" for="<?php echo esc_attr( $input_id ); ?>">
							<span class="tasviye-option__main">
								<?php if ( count( $available_methods ) > 1 ) : ?>
									<input
										type="radio"
										name="shipping_method[<?php echo esc_attr( $index ); ?>]"
										data-index="<?php echo esc_attr( $index ); ?>"
										id="<?php echo esc_attr( $input_id ); ?>"
										value="<?php echo esc_attr( $method_id ); ?>"
										class="shipping_method tasviye-option__radio"
										<?php checked( $method->get_id(), $chosen_method, false ); ?>
									/>
								<?php else : ?>
									<input
										type="hidden"
										name="shipping_method[<?php echo esc_attr( $index ); ?>]"
										data-index="<?php echo esc_attr( $index ); ?>"
										id="<?php echo esc_attr( $input_id ); ?>"
										value="<?php echo esc_attr( $method_id ); ?>"
										class="shipping_method"
									/>
								<?php endif; ?>
								<span class="tasviye-option__text">
									<span class="tasviye-option__title"><?php echo wp_kses_post( $method->get_label() ); ?></span>
								</span>
							</span>
						</label>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	} elseif ( ! $has_calculated_shipping || ! $formatted_destination ) {
		echo '<p class="tasviye-wc-placeholder">' . esc_html__( 'آدرس را تکمیل کنید تا روش‌های ارسال نمایش داده شوند.', 'hello-elementor' ) . '</p>';
	} else {
		echo '<p class="tasviye-wc-placeholder">' . esc_html__( 'روش ارسالی برای آدرس شما یافت نشد.', 'hello-elementor' ) . '</p>';
	}
	return;
}

/* Cart page – ردیف جدول پیش‌فرض ووکامرس */
?>
<tr class="woocommerce-shipping-totals shipping">
	<th><?php echo wp_kses_post( $package_name ); ?></th>
	<td data-title="<?php echo esc_attr( $package_name ); ?>">
		<?php if ( ! empty( $available_methods ) && is_array( $available_methods ) ) : ?>
			<ul id="shipping_method" class="woocommerce-shipping-methods">
				<?php foreach ( $available_methods as $method ) : ?>
					<li>
						<?php
						if ( 1 < count( $available_methods ) ) {
							printf( '<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" %4$s />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ), checked( $method->id, $chosen_method, false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						} else {
							printf( '<input type="hidden" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						printf( '<label for="shipping_method_%1$s_%2$s">%3$s</label>', $index, esc_attr( sanitize_title( $method->id ) ), wc_cart_totals_shipping_method_label( $method ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						do_action( 'woocommerce_after_shipping_rate', $method, $index );
						?>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( is_cart() ) : ?>
				<p class="woocommerce-shipping-destination">
					<?php
					if ( $formatted_destination ) {
						printf( esc_html__( 'Shipping to %s.', 'woocommerce' ) . ' ', '<strong>' . esc_html( $formatted_destination ) . '</strong>' );
						$calculator_text = esc_html__( 'Change address', 'woocommerce' );
					} else {
						echo wp_kses_post( apply_filters( 'woocommerce_shipping_estimate_html', __( 'Shipping options will be updated during checkout.', 'woocommerce' ) ) );
					}
					?>
				</p>
			<?php endif; ?>
			<?php
		elseif ( ! $has_calculated_shipping || ! $formatted_destination ) :
			if ( is_cart() && 'no' === get_option( 'woocommerce_enable_shipping_calc' ) ) {
				echo wp_kses_post( apply_filters( 'woocommerce_shipping_not_enabled_on_cart_html', __( 'Shipping costs are calculated during checkout.', 'woocommerce' ) ) );
			} else {
				echo wp_kses_post( apply_filters( 'woocommerce_shipping_may_be_available_html', __( 'Enter your address to view shipping options.', 'woocommerce' ) ) );
			}
		elseif ( ! is_cart() ) :
			echo wp_kses_post( apply_filters( 'woocommerce_no_shipping_available_html', __( 'There are no shipping options available. Please ensure that your address has been entered correctly, or contact us if you need any help.', 'woocommerce' ) ) );
		else :
			echo wp_kses_post(
				apply_filters(
					'woocommerce_cart_no_shipping_available_html',
					sprintf( esc_html__( 'No shipping options were found for %s.', 'woocommerce' ) . ' ', '<strong>' . esc_html( $formatted_destination ) . '</strong>' ),
					$formatted_destination
				)
			);
			$calculator_text = esc_html__( 'Enter a different address', 'woocommerce' );
		endif;
		?>

		<?php if ( ! empty( $show_package_details ) ) : ?>
			<?php echo '<p class="woocommerce-shipping-contents"><small>' . esc_html( $package_details ) . '</small></p>'; ?>
		<?php endif; ?>

		<?php if ( $show_shipping_calculator ) : ?>
			<?php woocommerce_shipping_calculator( $calculator_text ); ?>
		<?php endif; ?>
	</td>
</tr>
