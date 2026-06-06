<?php
/**
 * محتوای صفحه تسویه حساب (بدون هدر/فوتر) — فرم‌ها از ووکامرس.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );

if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
	return;
}

$checkout = WC()->checkout();

do_action( 'woocommerce_before_checkout_form', $checkout );

if ( WC()->cart->is_empty() && ! is_customize_preview() && apply_filters( 'woocommerce_checkout_redirect_empty_cart', true ) ) {
	?>
	<main class="tasviye-main" id="content">
		<div class="tasviye-container">
			<div class="tasviye-card tasviye-empty">
				<p><?php esc_html_e( 'سبد خرید شما خالی است.', 'hello-elementor' ); ?></p>
				<a class="tasviye-btn" href="<?php echo esc_url( $cart_url ); ?>"><?php esc_html_e( 'بازگشت به سبد خرید', 'hello-elementor' ); ?></a>
			</div>
		</div>
	</main>
	<?php
	return;
}

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'برای تسویه حساب باید وارد شوید.', 'woocommerce' ) ) );
	return;
}

$cart           = WC()->cart;
$cart_count     = (int) $cart->get_cart_contents_count();
$subtotal       = (float) $cart->get_subtotal();
$shipping_total = (float) $cart->get_shipping_total();
$total          = (float) $cart->get_total( 'edit' );

$format_price = function_exists( 'hello_elementor_format_cart_price_html' )
	? 'hello_elementor_format_cart_price_html'
	: 'wc_price';
?>

<form
	name="checkout"
	method="post"
	class="checkout woocommerce-checkout tasviye-checkout"
	action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
	enctype="multipart/form-data"
	aria-label="<?php echo esc_attr__( 'تسویه حساب', 'hello-elementor' ); ?>"
>
	<main class="tasviye-main" id="content">
		<div class="tasviye-container">
			<?php if ( function_exists( 'woocommerce_output_all_notices' ) ) : ?>
				<div class="tasviye-checkout-notices">
					<?php woocommerce_output_all_notices(); ?>
				</div>
			<?php endif; ?>

			<header class="tasviye-page-head">
				<h1 class="tasviye-page-head__title">
					<span class="tasviye-icon tasviye-icon--xl tasviye-icon--primary" aria-hidden="true">receipt_long</span>
					<?php esc_html_e( 'تسویه حساب', 'hello-elementor' ); ?>
				</h1>
			</header>

			<div class="tasviye-layout">
				<div class="tasviye-layout__main">
					<div class="tasviye-stepper" aria-label="<?php esc_attr_e( 'مراحل تسویه حساب', 'hello-elementor' ); ?>">
						<div class="tasviye-stepper__step">
							<div class="tasviye-stepper__circle tasviye-stepper__circle--done">
								<span class="tasviye-icon tasviye-icon--sm tasviye-icon--filled" aria-hidden="true">check</span>
							</div>
							<a class="tasviye-stepper__label" href="<?php echo esc_url( $cart_url ); ?>"><?php esc_html_e( 'سبد خرید', 'hello-elementor' ); ?></a>
						</div>
						<div class="tasviye-stepper__step">
							<div class="tasviye-stepper__circle tasviye-stepper__circle--active">
								<span>۲</span>
							</div>
							<span class="tasviye-stepper__label tasviye-stepper__label--active"><?php esc_html_e( 'آدرس و ارسال', 'hello-elementor' ); ?></span>
						</div>
						<div class="tasviye-stepper__step">
							<div class="tasviye-stepper__circle tasviye-stepper__circle--pending">
								<span>۳</span>
							</div>
							<span class="tasviye-stepper__label"><?php esc_html_e( 'پرداخت', 'hello-elementor' ); ?></span>
						</div>
					</div>

					<?php if ( $checkout->get_checkout_fields() ) : ?>
						<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

						<div id="customer_details" class="tasviye-customer-details">
							<section class="tasviye-card">
								<h2 class="tasviye-card__title">
									<span class="tasviye-icon tasviye-icon--primary tasviye-icon--filled" aria-hidden="true">person</span>
									<?php esc_html_e( 'اطلاعات تحویل گیرنده', 'hello-elementor' ); ?>
								</h2>
								<?php do_action( 'woocommerce_checkout_billing' ); ?>
							</section>

							<?php if ( WC()->cart->needs_shipping_address() ) : ?>
								<section class="tasviye-card tasviye-card--address">
									<h2 class="tasviye-card__title">
										<span class="tasviye-icon tasviye-icon--primary tasviye-icon--filled" aria-hidden="true">location_on</span>
										<?php echo wc_ship_to_billing_address_only() ? esc_html__( 'آدرس و ارسال', 'hello-elementor' ) : esc_html__( 'آدرس ارسال', 'hello-elementor' ); ?>
									</h2>
									<?php do_action( 'woocommerce_checkout_shipping' ); ?>
								</section>
							<?php endif; ?>
						</div>

						<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
					<?php endif; ?>
				</div>

				<aside class="tasviye-layout__aside">
					<?php if ( $cart->needs_shipping() ) : ?>
					<section class="tasviye-card tasviye-card--shipping-methods">
						<h2 class="tasviye-card__title">
							<span class="tasviye-icon tasviye-icon--primary tasviye-icon--filled" aria-hidden="true">local_shipping</span>
							<?php esc_html_e( 'روش ارسال', 'hello-elementor' ); ?>
						</h2>
						<div class="tasviye-wc-shipping-methods" id="tasviye-shipping-methods">
							<?php include get_theme_file_path( 'tasviye/shipping-methods.php' ); ?>
						</div>
					</section>
					<?php endif; ?>

					<div class="tasviye-card tasviye-summary">
						<h3 class="tasviye-summary__title"><?php esc_html_e( 'خلاصه سفارش', 'hello-elementor' ); ?></h3>
						<div class="tasviye-summary__rows">
							<div class="tasviye-summary__row">
								<span>
									<?php
									printf(
										/* translators: %s: items count */
										esc_html__( 'قیمت کالاها (%s)', 'hello-elementor' ),
										esc_html( number_format_i18n( $cart_count ) )
									);
									?>
								</span>
								<span class="tasviye-summary__amount">
									<?php echo wp_kses_post( $format_price( $subtotal ) ); ?>
								</span>
							</div>
							<?php if ( $cart->needs_shipping() ) : ?>
								<div class="tasviye-summary__row tasviye-summary__row--shipping">
									<span><?php esc_html_e( 'هزینه ارسال', 'hello-elementor' ); ?></span>
									<span class="tasviye-summary__amount" id="tasviye-summary-shipping">
										<?php
										if ( $shipping_total > 0 ) {
											echo wp_kses_post( $format_price( $shipping_total ) );
										} else {
											esc_html_e( 'محاسبه می‌شود', 'hello-elementor' );
										}
										?>
									</span>
								</div>
							<?php endif; ?>
						</div>
						<div class="tasviye-summary__total">
							<span><?php esc_html_e( 'مبلغ قابل پرداخت', 'hello-elementor' ); ?></span>
							<span class="tasviye-summary__total-value" id="tasviye-summary-total">
								<?php echo wp_kses_post( $format_price( $total ) ); ?>
							</span>
						</div>

						<h3 class="tasviye-summary__section-title"><?php esc_html_e( 'روش پرداخت', 'hello-elementor' ); ?></h3>
						<div class="tasviye-wc-payment" id="tasviye-payment-methods">
							<?php woocommerce_checkout_payment(); ?>
						</div>

						<p class="tasviye-summary__note">
							<span class="tasviye-icon tasviye-icon--sm" aria-hidden="true">verified_user</span>
							<?php esc_html_e( 'پرداخت امن و تضمین شده', 'hello-elementor' ); ?>
						</p>
					</div>

					<div class="tasviye-wc-order-review-host" aria-hidden="true">
						<div id="order_review" class="woocommerce-checkout-review-order">
							<?php
							if ( function_exists( 'woocommerce_order_review' ) ) {
								woocommerce_order_review();
							}
							?>
						</div>
					</div>
				</aside>
			</div>
		</div>
	</main>
</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
