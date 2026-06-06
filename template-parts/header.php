<?php
/**
 * The template for displaying header.
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$user_label = is_user_logged_in() && function_exists( 'pardis_get_user_display_text' )
	? pardis_get_user_display_text()
	: 'ورود / ثبت نام';
$user_url   = function_exists( 'pardis_get_user_account_url' ) ? pardis_get_user_account_url() : site_url( '/login/' );
$header_cart_payload = function_exists( 'hello_elementor_get_header_cart_payload' )
	? hello_elementor_get_header_cart_payload()
	: [
		'count'         => 0,
		'subtotal_html' => '۰ تومان',
		'total_html'    => '۰ تومان',
		'items_html'    => '<div class="cart-empty-state">سبد خرید شما خالی است.</div>',
	];
?>
<header class="ps-header">
	<div class="ps-header-wrapper">
		<div class="ps-header-top">
			<div class="ps-mobile-brand-side">
				<button class="ps-mobile-menu-trigger" type="button" aria-label="<?php echo esc_attr__( 'باز کردن منو', 'hello-elementor' ); ?>">
					<span class="material-symbols-outlined" aria-hidden="true">menu</span>
				</button>
				<div class="ps-brand-block">
					<a class="ps-brand-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Pardis Store' ); ?>">
						<img
							class="ps-brand-logo"
							src="<?php echo esc_url( get_template_directory_uri() . '/ui header/logo.webp' ); ?>"
							alt="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Pardis Store' ); ?>"
							width="280"
							height="38"
							style="width:auto;max-width:100%;display:block;"
							loading="eager"
							decoding="async"
						/>
					</a>
				</div>
			</div>

			<div class="ps-search-block">
				<?php echo do_shortcode( '[live_product_search]' ); ?>
			</div>

			<div class="ps-header-actions">
				<a class="ps-login-button" href="<?php echo esc_url( $user_url ); ?>">
					<span class="material-symbols-outlined ps-icon-lg" aria-hidden="true">person</span>
					<span class="ps-login-label"><?php echo esc_html( $user_label ); ?></span>
				</a>
				<div class="ps-vertical-divider"></div>
				<a class="ps-cart-button" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr__( 'Cart', 'hello-elementor' ); ?>">
					<span class="material-symbols-outlined ps-icon-xl" aria-hidden="true">shopping_cart</span>
					<span class="ps-cart-badge" data-count="<?php echo esc_attr( (int) $header_cart_payload['count'] ); ?>"><?php echo esc_html( (int) $header_cart_payload['count'] ); ?></span>
				</a>
			</div>
		</div>

		<nav class="ps-header-nav" aria-label="<?php echo esc_attr__( 'Main menu', 'hello-elementor' ); ?>">
			<div class="ps-nav-left">
				<?php
				if ( shortcode_exists( 'mega_menu' ) ) {
					echo do_shortcode( '[mega_menu]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>

			<a class="ps-location-picker" href="tel:021882278009" aria-label="<?php echo esc_attr__( 'تماس با ما', 'hello-elementor' ); ?>">
				<span class="ps-location-label">۰۲۱-۸۸۲۲۷۸۰۰-۹</span>
				<span class="material-symbols-outlined ps-location-icon" aria-hidden="true">call</span>
			</a>
		</nav>
	</div>
</header>

<?php
if ( function_exists( 'hello_elementor_render_ps_mobile_nav' ) ) {
	hello_elementor_render_ps_mobile_nav();
}
?>

<div class="cart-backdrop"></div>

<aside class="cart-drawer" aria-label="سبد خرید">
	<header class="cart-drawer-header">
		<div class="cart-drawer-title-wrap">
			<span class="material-symbols-outlined cart-icon-filled" aria-hidden="true">shopping_cart</span>
			<h2 class="cart-drawer-title">سبد خرید شما</h2>
			<span class="cart-items-count js-cart-count"><?php echo esc_html( (int) $header_cart_payload['count'] ); ?></span>
		</div>
		<button class="cart-close-button" type="button" aria-label="<?php echo esc_attr__( 'بستن سبد خرید', 'hello-elementor' ); ?>">
			<span class="material-symbols-outlined" aria-hidden="true">close</span>
		</button>
	</header>

	<div class="cart-drawer-body js-cart-items">
		<?php echo wp_kses_post( $header_cart_payload['items_html'] ); ?>
	</div>

	<footer class="cart-drawer-footer">
		<div class="cart-summary">
			<div class="summary-row summary-row-total">
				<span>مبلغ قابل پرداخت</span>
				<span class="summary-total-value js-cart-total"><?php echo wp_kses_post( $header_cart_payload['total_html'] ); ?></span>
			</div>
		</div>

		<a class="checkout-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'cart' ) : ( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ) ); ?>">
			تکمیل خرید
			<span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
		</a>
	</footer>
</aside>
