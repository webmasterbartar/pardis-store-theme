<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_VERSION', '3.4.5' );
define( 'EHP_THEME_SLUG', 'hello-elementor' );

define( 'HELLO_THEME_PATH', get_template_directory() );
define( 'HELLO_THEME_URL', get_template_directory_uri() );
define( 'HELLO_THEME_ASSETS_PATH', HELLO_THEME_PATH . '/assets/' );
define( 'HELLO_THEME_ASSETS_URL', HELLO_THEME_URL . '/assets/' );
define( 'HELLO_THEME_SCRIPTS_PATH', HELLO_THEME_ASSETS_PATH . 'js/' );
define( 'HELLO_THEME_SCRIPTS_URL', HELLO_THEME_ASSETS_URL . 'js/' );
define( 'HELLO_THEME_STYLE_PATH', HELLO_THEME_ASSETS_PATH . 'css/' );
define( 'HELLO_THEME_STYLE_URL', HELLO_THEME_ASSETS_URL . 'css/' );
define( 'HELLO_THEME_IMAGES_PATH', HELLO_THEME_ASSETS_PATH . 'images/' );
define( 'HELLO_THEME_IMAGES_URL', HELLO_THEME_ASSETS_URL . 'images/' );

require_once HELLO_THEME_PATH . '/includes/mobile-nav-panel.php';
$footer_bestsellers_file = HELLO_THEME_PATH . '/includes/footer-bestsellers.php';
if ( is_readable( $footer_bestsellers_file ) ) {
	require_once $footer_bestsellers_file;
}

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'hello_elementor_setup' ) ) {
	/**
	 * Set up theme support.
	 *
	 * @return void
	 */
	function hello_elementor_setup() {
		if ( is_admin() ) {
			hello_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'hello_elementor_register_menus', true ) ) {
			register_nav_menus( [ 'menu-1' => esc_html__( 'Header', 'hello-elementor' ) ] );
			register_nav_menus( [ 'menu-2' => esc_html__( 'Footer', 'hello-elementor' ) ] );
		}

		if ( apply_filters( 'hello_elementor_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'hello_elementor_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
					'navigation-widgets',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );

			/*
			 * Editor Styles
			 */
			add_theme_support( 'editor-styles' );
			add_editor_style( 'assets/css/editor-styles.css' );

			/*
			 * WooCommerce.
			 */
			if ( apply_filters( 'hello_elementor_add_woocommerce_support', true ) ) {
				// WooCommerce in general.
				add_theme_support( 'woocommerce' );
				// Enabling WooCommerce product gallery features (are off by default since WC 3.0.0).
				// zoom.
				add_theme_support( 'wc-product-gallery-zoom' );
				// lightbox.
				add_theme_support( 'wc-product-gallery-lightbox' );
				// swipe.
				add_theme_support( 'wc-product-gallery-slider' );
			}
		}
	}
}
add_action( 'after_setup_theme', 'hello_elementor_setup' );

function hello_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'hello_theme_version';
	// The theme version saved in the database.
	$hello_theme_db_version = get_option( $theme_version_option_name );

	// If the 'hello_theme_version' option does not exist in the DB, or the version needs to be updated, do the update.
	if ( ! $hello_theme_db_version || version_compare( $hello_theme_db_version, HELLO_ELEMENTOR_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, HELLO_ELEMENTOR_VERSION );
	}
}

if ( ! function_exists( 'hello_elementor_display_header_footer' ) ) {
	/**
	 * Check whether to display header footer.
	 *
	 * @return bool
	 */
	function hello_elementor_display_header_footer() {
		$hello_elementor_header_footer = true;

		return apply_filters( 'hello_elementor_header_footer', $hello_elementor_header_footer );
	}
}

if ( ! function_exists( 'hello_elementor_scripts_styles' ) ) {
	/**
	 * Theme Scripts & Styles.
	 *
	 * @return void
	 */
	function hello_elementor_scripts_styles() {
		if ( apply_filters( 'hello_elementor_enqueue_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor',
				HELLO_THEME_STYLE_URL . 'reset.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( apply_filters( 'hello_elementor_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor-theme-style',
				HELLO_THEME_STYLE_URL . 'theme.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		wp_enqueue_style(
			'hello-elementor-header-footer',
			HELLO_THEME_STYLE_URL . 'header-footer.css',
			[],
			HELLO_ELEMENTOR_VERSION
		);

		wp_enqueue_style(
			'hello-elementor-custom-header',
			HELLO_THEME_URL . '/ui header/headerr.css',
			[ 'hello-elementor-header-footer' ],
			HELLO_ELEMENTOR_VERSION
		);

		// تضمین استایل لینک «همه محصولات / آرشیو» در زیرمنوی موبایل حتی اگر headerr.css قدیمی کش شده باشد.
		wp_add_inline_style(
			'hello-elementor-custom-header',
			'@media (max-width:767px){'
			. '#ps-mobile-nav .ps-mobile-nav__nest-archive{display:inline-flex;align-items:center;gap:4px;margin:0 0 10px;padding:2px 0;'
			. 'font-family:"YekanBakhFaNum",sans-serif;font-size:.78rem;font-weight:600;color:#13369d!important;text-decoration:none;line-height:1.4;}'
			. '#ps-mobile-nav .ps-mobile-nav__nest-archive-icon{font-size:16px;}'
			. '#ps-mobile-nav a.ps-mobile-nav__nest-archive,#ps-mobile-nav a.ps-mobile-nav__nest-archive:visited{color:#13369d!important;}'
			. '#ps-mobile-nav a.ps-mobile-nav__nest-archive:hover,#ps-mobile-nav a.ps-mobile-nav__nest-archive:focus-visible,'
			. '#ps-mobile-nav a.ps-mobile-nav__nest-archive:active{color:#0f2d7a!important;}'
			. '}'
		);

		wp_enqueue_style(
			'hello-elementor-cart-drawer',
			HELLO_THEME_URL . '/ui header/sabad.css',
			[ 'hello-elementor-custom-header' ],
			HELLO_ELEMENTOR_VERSION
		);

		wp_enqueue_script(
			'hello-elementor-cart-drawer',
			HELLO_THEME_ASSETS_URL . 'js/header-cart-drawer.js',
			[ 'jquery' ],
			HELLO_ELEMENTOR_VERSION,
			true
		);

		wp_enqueue_script(
			'hello-elementor-mobile-nav',
			HELLO_THEME_ASSETS_URL . 'js/mobile-nav.js',
			[],
			HELLO_ELEMENTOR_VERSION,
			true
		);

		if ( apply_filters( 'hello_elementor_force_ps_footer', true ) ) {
			wp_enqueue_style(
				'hello-elementor-ps-footer',
				esc_url( get_theme_file_uri( 'footer ui/footer.css' ) ),
				[ 'hello-elementor-custom-header' ],
				HELLO_ELEMENTOR_VERSION
			);

			wp_enqueue_script(
				'hello-elementor-ps-footer',
				HELLO_THEME_SCRIPTS_URL . 'ps-footer.js',
				[],
				HELLO_ELEMENTOR_VERSION,
				true
			);
		}

		wp_localize_script(
			'hello-elementor-cart-drawer',
			'helloHeaderCart',
			[
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'hello_header_cart_nonce' ),
			]
		);
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_scripts_styles' );

/**
 * Enqueue test/home front page assets (styles + carousel script).
 * Used when front-page.php template displays test/asli.html content.
 */
function hello_elementor_front_page_assets() {
	if ( ! is_front_page() ) {
		return;
	}
	$test_url = HELLO_THEME_URL . '/test/';
	wp_enqueue_style(
		'hello-elementor-front-page',
		$test_url . 'styles.css',
		array(),
		HELLO_ELEMENTOR_VERSION
	);
	wp_enqueue_script(
		'hello-elementor-front-page',
		$test_url . 'home-page.js',
		array(),
		HELLO_ELEMENTOR_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_front_page_assets', 15 );

/**
 * Assets for custom Pardis cart page UI (WooCommerce cart + page template + sabad.php preview).
 */
function hello_elementor_should_load_pardis_cart_assets() {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return true;
	}
	if ( is_page_template( 'template-pardis-cart.php' ) ) {
		return true;
	}
	if ( ! empty( $_SERVER['SCRIPT_NAME'] ) ) {
		$script = wp_normalize_path( wp_unslash( $_SERVER['SCRIPT_NAME'] ) );
		if ( false !== strpos( $script, '/sabadkharid/sabad.php' ) ) {
			return true;
		}
	}
	return false;
}

function hello_elementor_pardis_cart_page_assets() {
	if ( ! hello_elementor_should_load_pardis_cart_assets() ) {
		return;
	}

	wp_enqueue_style(
		'hello-pardis-cart-page',
		get_theme_file_uri( 'sabadkharid/sabad.css' ),
		array( 'hello-elementor-custom-header', 'hello-elementor-ps-footer' ),
		HELLO_ELEMENTOR_VERSION
	);

	wp_enqueue_script(
		'hello-pardis-cart-page',
		get_theme_file_uri( 'sabadkharid/sabad.js' ),
		array(),
		HELLO_ELEMENTOR_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_pardis_cart_page_assets', 30 );

/**
 * @param string[] $classes Body classes.
 * @return string[]
 */
function hello_elementor_pardis_cart_body_class( $classes ) {
	if ( hello_elementor_should_load_pardis_cart_assets() ) {
		$classes[] = 'cart-page';
	}
	return $classes;
}
add_filter( 'body_class', 'hello_elementor_pardis_cart_body_class' );

/**
 * Force custom Pardis cart page template on WooCommerce cart URL.
 * Without this, index.php + Elementor or the Cart block override our cart/cart.php.
 *
 * @param string $template Current template path.
 * @return string
 */
function hello_elementor_force_pardis_cart_template( $template ) {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return $template;
	}

	$pardis_cart = get_theme_file_path( 'page-templates/template-pardis-cart.php' );
	if ( file_exists( $pardis_cart ) ) {
		return $pardis_cart;
	}

	return $template;
}
add_filter( 'template_include', 'hello_elementor_force_pardis_cart_template', PHP_INT_MAX - 5 );

/**
 * Prevent Elementor theme builder from replacing the cart page layout.
 *
 * @param bool   $need_override Whether Elementor handles this location.
 * @param string $location      Theme location.
 * @return bool
 */
function hello_elementor_skip_elementor_on_cart( $need_override, $location ) {
	if ( function_exists( 'is_cart' ) && is_cart() && 'single' === $location ) {
		return false;
	}
	return $need_override;
}
add_filter( 'elementor/theme/need_override_location', 'hello_elementor_skip_elementor_on_cart', 10, 2 );

/**
 * Localize cart AJAX for the full cart page script.
 */
function hello_elementor_pardis_cart_page_localize_script() {
	if ( ! hello_elementor_should_load_pardis_cart_assets() ) {
		return;
	}

	wp_localize_script(
		'hello-pardis-cart-page',
		'helloHeaderCart',
		array(
			'ajax_url'        => admin_url( 'admin-ajax.php' ),
			'nonce'           => wp_create_nonce( 'hello_header_cart_nonce' ),
			'currency_label'  => hello_elementor_get_cart_currency_label(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_pardis_cart_page_localize_script', 31 );

/**
 * Assets for custom Pardis checkout page UI.
 */
function hello_elementor_should_load_pardis_checkout_assets() {
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url() ) {
		return true;
	}
	if ( is_page_template( 'template-pardis-checkout.php' ) ) {
		return true;
	}
	if ( ! empty( $_SERVER['SCRIPT_NAME'] ) ) {
		$script = wp_normalize_path( wp_unslash( $_SERVER['SCRIPT_NAME'] ) );
		if ( false !== strpos( $script, '/tasviye/tasviye.php' ) ) {
			return true;
		}
	}
	return false;
}

function hello_elementor_pardis_checkout_page_assets() {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return;
	}

	$style_deps = array( 'hello-elementor-custom-header', 'hello-elementor-ps-footer' );
	if ( wp_style_is( 'woocommerce-general', 'registered' ) ) {
		$style_deps[] = 'woocommerce-general';
	}

	wp_enqueue_style(
		'hello-pardis-checkout-page',
		get_theme_file_uri( 'tasviye/tasviye.css' ),
		$style_deps,
		HELLO_ELEMENTOR_VERSION
	);

	if ( function_exists( 'WC' ) ) {
		wp_enqueue_script( 'wc-checkout' );
		if ( wp_script_is( 'wc-country-select', 'registered' ) ) {
			wp_enqueue_script( 'wc-country-select' );
		}
		if ( wp_script_is( 'selectWoo', 'registered' ) ) {
			wp_enqueue_script( 'selectWoo' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_pardis_checkout_page_assets', 30 );

/**
 * Checkout hooks: پرداخت فقط یک‌بار (سایدبار)، order_review مخفی فقط برای AJAX.
 */
function hello_elementor_tasviye_checkout_configure_hooks() {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return;
	}

	remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
	remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
}
add_action( 'wp', 'hello_elementor_tasviye_checkout_configure_hooks' );

/**
 * انتخاب خودکار اولین روش ارسال اگر کاربر چیزی انتخاب نکرده (جلوگیری از خطای ثبت سفارش).
 */
function hello_elementor_tasviye_set_default_shipping_methods() {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() || ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->cart->needs_shipping() ) {
		return;
	}

	if ( ! WC()->session ) {
		return;
	}

	$packages = WC()->shipping()->get_packages();
	if ( empty( $packages ) ) {
		return;
	}

	$chosen = WC()->session->get( 'chosen_shipping_methods', array() );
	$updated = false;

	foreach ( $packages as $index => $package ) {
		$rates = isset( $package['rates'] ) ? $package['rates'] : array();
		if ( empty( $rates ) ) {
			continue;
		}

		if ( empty( $chosen[ $index ] ) || ! isset( $rates[ $chosen[ $index ] ] ) ) {
			$rate_ids            = array_keys( $rates );
			$chosen[ $index ]    = (string) reset( $rate_ids );
			$updated             = true;
		}
	}

	if ( $updated ) {
		WC()->session->set( 'chosen_shipping_methods', $chosen );
	}
}
add_action( 'woocommerce_before_checkout_form', 'hello_elementor_tasviye_set_default_shipping_methods', 5 );
add_action( 'woocommerce_checkout_update_order_review', 'hello_elementor_tasviye_set_default_shipping_methods', 5 );

/**
 * اعتبارسنجی روش ارسال قبل از ثبت سفارش.
 *
 * @param array<string,mixed> $data Posted data.
 * @param WP_Error            $errors Errors.
 */
function hello_elementor_tasviye_validate_checkout_shipping( $data, $errors ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() || ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->cart->needs_shipping() ) {
		return;
	}

	hello_elementor_tasviye_set_default_shipping_methods();

	$packages = WC()->shipping()->get_packages();
	$chosen   = WC()->session ? WC()->session->get( 'chosen_shipping_methods', array() ) : array();

	foreach ( $packages as $index => $package ) {
		$rates = isset( $package['rates'] ) ? $package['rates'] : array();
		if ( empty( $rates ) ) {
			continue;
		}

		$selected = isset( $chosen[ $index ] ) ? $chosen[ $index ] : '';
		if ( '' === $selected || ! isset( $rates[ $selected ] ) ) {
			$errors->add(
				'shipping',
				__( 'لطفاً یک روش ارسال انتخاب کنید.', 'hello-elementor' )
			);
			break;
		}
	}
}
add_action( 'woocommerce_after_checkout_validation', 'hello_elementor_tasviye_validate_checkout_shipping', 10, 2 );

/**
 * حذف فیلد «توضیحات سفارش» از چک‌اوت پردیس.
 *
 * @param bool $enabled Whether order notes are enabled.
 * @return bool
 */
function hello_elementor_tasviye_disable_order_notes( $enabled ) {
	if ( hello_elementor_should_load_pardis_checkout_assets() ) {
		return false;
	}
	return $enabled;
}
add_filter( 'woocommerce_enable_order_notes_field', 'hello_elementor_tasviye_disable_order_notes' );

/** کد کشور ثابت فروشگاه (ایران). */
const HELLO_ELEMENTOR_TASVIYE_COUNTRY = 'IR';

/**
 * کشور پیش‌فرض چک‌اوت: ایران.
 *
 * @param string $country Country code.
 * @return string
 */
function hello_elementor_tasviye_default_checkout_country( $country = '' ) {
	if ( hello_elementor_should_load_pardis_checkout_assets() ) {
		return HELLO_ELEMENTOR_TASVIYE_COUNTRY;
	}
	return $country;
}
add_filter( 'default_checkout_billing_country', 'hello_elementor_tasviye_default_checkout_country' );
add_filter( 'default_checkout_shipping_country', 'hello_elementor_tasviye_default_checkout_country' );

/**
 * مقدار کشور در فرم (برای استان و اعتبارسنجی WC).
 *
 * @param mixed  $value Field value.
 * @param string $input Field key.
 * @return mixed
 */
function hello_elementor_tasviye_checkout_country_value( $value, $input ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return $value;
	}
	if ( 'billing_country' === $input || 'shipping_country' === $input ) {
		return HELLO_ELEMENTOR_TASVIYE_COUNTRY;
	}
	return $value;
}
add_filter( 'woocommerce_checkout_get_value', 'hello_elementor_tasviye_checkout_country_value', 10, 2 );

/**
 * حذف فیلد انتخاب کشور از چک‌اوت (ایران ثابت است).
 *
 * @param array<string,array<string,mixed>> $fields Checkout fields.
 * @return array<string,array<string,mixed>>
 */
function hello_elementor_tasviye_hide_country_fields( $fields ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return $fields;
	}

	unset( $fields['billing']['billing_country'] );

	if ( isset( $fields['shipping']['shipping_country'] ) ) {
		unset( $fields['shipping']['shipping_country'] );
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'hello_elementor_tasviye_hide_country_fields', 20 );

/**
 * @param array<string,mixed> $field  Field definition.
 * @param string              $layout first|last|wide.
 * @return array<int,string>
 */
function hello_elementor_tasviye_checkout_field_row_class( $field, $layout ) {
	$classes = isset( $field['class'] ) ? $field['class'] : array();

	if ( is_string( $classes ) ) {
		$classes = preg_split( '/\s+/', trim( $classes ) );
	}

	$classes = array_filter( (array) $classes );
	$classes = array_diff( $classes, array( 'form-row-wide', 'form-row-first', 'form-row-last' ) );

	if ( 'wide' === $layout ) {
		$classes[] = 'form-row-wide';
	} elseif ( 'first' === $layout ) {
		$classes[] = 'form-row-first';
	} elseif ( 'last' === $layout ) {
		$classes[] = 'form-row-last';
	}

	return array_values( array_unique( $classes ) );
}

/**
 * چیدمان دو ستونه فیلدهای چک‌اوت در دسکتاپ.
 *
 * @param array<string,array<string,mixed>> $fields Checkout fields.
 * @return array<string,array<string,mixed>>
 */
function hello_elementor_tasviye_pair_checkout_fields( $fields ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return $fields;
	}

	$wide_keys = array(
		'billing_address_1',
		'billing_national_id',
		'shipping_address_1',
	);

	$pair_map = array(
		'billing'  => array(
			'billing_first_name' => 'first',
			'billing_last_name'  => 'last',
			'billing_state'      => 'first',
			'billing_city'       => 'last',
			'billing_postcode'   => 'first',
			'billing_phone'      => 'last',
		),
		'shipping' => array(
			'shipping_first_name' => 'first',
			'shipping_last_name'  => 'last',
			'shipping_state'      => 'first',
			'shipping_city'       => 'last',
			'shipping_postcode'   => 'first',
		),
	);

	foreach ( array( 'billing', 'shipping' ) as $section ) {
		if ( empty( $fields[ $section ] ) || ! is_array( $fields[ $section ] ) ) {
			continue;
		}

		foreach ( $fields[ $section ] as $key => $field ) {
			if ( in_array( $key, $wide_keys, true ) ) {
				$fields[ $section ][ $key ]['class'] = hello_elementor_tasviye_checkout_field_row_class( $field, 'wide' );
			} elseif ( isset( $pair_map[ $section ][ $key ] ) ) {
				$fields[ $section ][ $key ]['class'] = hello_elementor_tasviye_checkout_field_row_class(
					$field,
					$pair_map[ $section ][ $key ]
				);
			}
		}
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'hello_elementor_tasviye_pair_checkout_fields', 9999 );

/**
 * استان به‌صورت فیلد متنی (بدون دراپ‌داون).
 *
 * @param array<string,array<string,mixed>> $fields Checkout fields.
 * @return array<string,array<string,mixed>>
 */
function hello_elementor_tasviye_state_field_as_text( $fields ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return $fields;
	}

	$state_keys = array( 'billing_state', 'shipping_state' );

	foreach ( array( 'billing', 'shipping' ) as $section ) {
		if ( empty( $fields[ $section ] ) || ! is_array( $fields[ $section ] ) ) {
			continue;
		}

		foreach ( $state_keys as $state_key ) {
			if ( ! isset( $fields[ $section ][ $state_key ] ) ) {
				continue;
			}

			$fields[ $section ][ $state_key ]['type'] = 'text';

			if ( isset( $fields[ $section ][ $state_key ]['validate'] ) ) {
				$validate = (array) $fields[ $section ][ $state_key ]['validate'];
				$fields[ $section ][ $state_key ]['validate'] = array_values(
					array_diff( $validate, array( 'state' ) )
				);
			}

			unset( $fields[ $section ][ $state_key ]['country'], $fields[ $section ][ $state_key ]['country_field'] );
		}
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'hello_elementor_tasviye_state_field_as_text', 10000 );

/**
 * ساخت ایمیل فیک/داخلی از شماره موبایل (برای الزامات ووکامرس).
 *
 * @param string $phone Phone number.
 * @return string
 */
function hello_elementor_tasviye_phone_to_billing_email( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );

	if ( '' === $digits ) {
		return '';
	}

	if ( str_starts_with( $digits, '98' ) && strlen( $digits ) >= 12 ) {
		$digits = '0' . substr( $digits, 2 );
	} elseif ( str_starts_with( $digits, '9' ) && 10 === strlen( $digits ) ) {
		$digits = '0' . $digits;
	}

	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! is_string( $host ) || '' === $host ) {
		$host = 'pardis.local';
	}

	$host = strtolower( preg_replace( '/[^a-z0-9.-]/', '', $host ) );

	return sanitize_email( $digits . '@' . $host );
}

/**
 * @param array<string,mixed>|null $data Posted checkout data.
 * @return string
 */
function hello_elementor_tasviye_resolve_checkout_billing_email( $data = null ) {
	$phone = '';

	if ( is_array( $data ) && isset( $data['billing_phone'] ) ) {
		$phone = $data['billing_phone'];
	} elseif ( function_exists( 'WC' ) && WC()->checkout() ) {
		$phone = WC()->checkout()->get_value( 'billing_phone' );
	}

	return hello_elementor_tasviye_phone_to_billing_email( $phone );
}

/**
 * موبایل اجباری، ایمیل مخفی (ساخته‌شده از موبایل)، فیلد کد ملی/اقتصادی.
 *
 * @param array<string,array<string,mixed>> $fields Checkout fields.
 * @return array<string,array<string,mixed>>
 */
function hello_elementor_tasviye_customize_billing_identity_fields( $fields ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return $fields;
	}

	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['required']     = true;
		$fields['billing']['billing_phone']['label']        = __( 'شماره موبایل', 'hello-elementor' );
		$fields['billing']['billing_phone']['placeholder'] = __( 'مثال: 09121234567', 'hello-elementor' );
	}

	unset( $fields['billing']['billing_email'] );
	unset( $fields['billing']['billing_company'] );
	unset( $fields['billing']['billing_address_2'] );

	if ( isset( $fields['shipping']['shipping_company'] ) ) {
		unset( $fields['shipping']['shipping_company'] );
	}
	if ( isset( $fields['shipping']['shipping_address_2'] ) ) {
		unset( $fields['shipping']['shipping_address_2'] );
	}

	$fields['billing']['billing_national_id'] = array(
		'type'              => 'text',
		'label'             => __( 'کد ملی / شماره اقتصادی', 'hello-elementor' ),
		'placeholder'       => __( 'کد ملی ۱۰ رقمی یا شماره اقتصادی', 'hello-elementor' ),
		'required'          => true,
		'class'             => array( 'form-row-wide' ),
		'validate'          => array(),
		'autocomplete'      => 'off',
		'priority'          => 102,
		'custom_attributes' => array(
			'inputmode' => 'numeric',
		),
	);

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'hello_elementor_tasviye_customize_billing_identity_fields', 10001 );

/**
 * فقط مبلغ روش ارسال (بدون تکرار عنوان).
 *
 * @param WC_Shipping_Rate $method Shipping rate.
 * @return string
 */
function hello_elementor_tasviye_shipping_method_price_html( $method ) {
	if ( ! $method instanceof WC_Shipping_Rate ) {
		return '';
	}

	$cost = (float) $method->get_cost();

	if ( $cost <= 0 ) {
		return esc_html__( 'رایگان', 'hello-elementor' );
	}

	if ( function_exists( 'WC' ) && WC()->cart && WC()->cart->display_prices_including_tax() ) {
		$cost += (float) $method->get_shipping_tax();
	}

	return wc_price( $cost );
}

/**
 * مقدار ایمیل در چک‌اوت از روی موبایل.
 *
 * @param mixed  $value Field value.
 * @param string $input Field key.
 * @return mixed
 */
function hello_elementor_tasviye_checkout_email_from_phone_value( $value, $input ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() || 'billing_email' !== $input ) {
		return $value;
	}

	$generated = hello_elementor_tasviye_resolve_checkout_billing_email();

	return $generated ? $generated : $value;
}
add_filter( 'woocommerce_checkout_get_value', 'hello_elementor_tasviye_checkout_email_from_phone_value', 15, 2 );

/**
 * ارسال کشور ایران هنگام ثبت سفارش (فیلد از UI حذف شده).
 *
 * @param array<string,mixed> $data Posted checkout data.
 * @return array<string,mixed>
 */
function hello_elementor_tasviye_force_country_in_posted_data( $data ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return $data;
	}

	$data['billing_country']  = HELLO_ELEMENTOR_TASVIYE_COUNTRY;
	$data['shipping_country'] = HELLO_ELEMENTOR_TASVIYE_COUNTRY;

	$email = hello_elementor_tasviye_resolve_checkout_billing_email( $data );
	if ( $email && is_email( $email ) ) {
		$data['billing_email'] = $email;
	}

	return $data;
}
add_filter( 'woocommerce_checkout_posted_data', 'hello_elementor_tasviye_force_country_in_posted_data' );

/**
 * اعتبارسنجی موبایل و ایمیل ساخته‌شده از موبایل.
 *
 * @param array<string,mixed> $data   Posted data.
 * @param WP_Error            $errors Errors.
 */
function hello_elementor_tasviye_validate_billing_identity( $data, $errors ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return;
	}

	$phone = isset( $data['billing_phone'] ) ? trim( (string) $data['billing_phone'] ) : '';
	if ( '' === $phone ) {
		$errors->add( 'billing_phone', __( 'شماره موبایل الزامی است.', 'hello-elementor' ) );
	} elseif ( function_exists( 'WC_Validation' ) && ! WC_Validation::is_phone( $phone ) ) {
		$errors->add( 'billing_phone', __( 'شماره موبایل معتبر نیست.', 'hello-elementor' ) );
	}

	$national_id = isset( $data['billing_national_id'] ) ? preg_replace( '/\s+/', '', (string) $data['billing_national_id'] ) : '';
	if ( '' === $national_id ) {
		$errors->add( 'billing_national_id', __( 'کد ملی یا شماره اقتصادی الزامی است.', 'hello-elementor' ) );
	}

	$email = hello_elementor_tasviye_resolve_checkout_billing_email( $data );
	if ( ! $email || ! is_email( $email ) ) {
		$errors->add( 'billing_email', __( 'برای ثبت سفارش شماره موبایل معتبر وارد کنید.', 'hello-elementor' ) );
	}
}
add_action( 'woocommerce_after_checkout_validation', 'hello_elementor_tasviye_validate_billing_identity', 10, 2 );

/**
 * @param WC_Order            $order Order.
 * @param array<string,mixed> $data  Checkout data.
 */
function hello_elementor_tasviye_set_order_country_iran( $order, $data ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return;
	}

	$order->set_billing_country( HELLO_ELEMENTOR_TASVIYE_COUNTRY );

	if ( $order->needs_shipping_address() ) {
		$order->set_shipping_country( HELLO_ELEMENTOR_TASVIYE_COUNTRY );
	}

	$email = hello_elementor_tasviye_resolve_checkout_billing_email( $data );
	if ( $email && is_email( $email ) ) {
		$order->set_billing_email( $email );
	}

	if ( ! empty( $data['billing_national_id'] ) ) {
		$national_id = sanitize_text_field( $data['billing_national_id'] );
		$order->update_meta_data( '_billing_national_id', $national_id );
	}
}
add_action( 'woocommerce_checkout_create_order', 'hello_elementor_tasviye_set_order_country_iran', 10, 2 );

/**
 * کشور مشتری در سشن چک‌اوت (محاسبه استان / حمل‌ونقل).
 */
function hello_elementor_tasviye_set_customer_country_iran() {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() || ! function_exists( 'WC' ) || ! WC()->customer ) {
		return;
	}

	$customer = WC()->customer;

	$customer->set_billing_country( HELLO_ELEMENTOR_TASVIYE_COUNTRY );
	$customer->set_shipping_country( HELLO_ELEMENTOR_TASVIYE_COUNTRY );

	if ( function_exists( 'wc_ship_to_billing_address_only' ) && wc_ship_to_billing_address_only() ) {
		$address_props = array( 'first_name', 'last_name', 'company', 'address_1', 'address_2', 'city', 'state', 'postcode' );
		foreach ( $address_props as $prop ) {
			$getter = 'get_billing_' . $prop;
			$setter = 'set_shipping_' . $prop;
			if ( is_callable( array( $customer, $getter ) ) && is_callable( array( $customer, $setter ) ) ) {
				$customer->$setter( $customer->$getter() );
			}
		}
	}
}
add_action( 'woocommerce_before_checkout_form', 'hello_elementor_tasviye_set_customer_country_iran', 1 );
add_action( 'woocommerce_checkout_update_order_review', 'hello_elementor_tasviye_set_customer_country_iran', 1 );

/**
 * همگام‌سازی ایمیل مشتری با موبایل هنگام به‌روزرسانی AJAX چک‌اوت.
 *
 * @param string $posted_data Serialized form data.
 */
function hello_elementor_tasviye_sync_customer_email_from_phone( $posted_data ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() || ! function_exists( 'WC' ) || ! WC()->customer ) {
		return;
	}

	$posted = array();
	if ( is_string( $posted_data ) ) {
		parse_str( $posted_data, $posted );
	}

	$email = hello_elementor_tasviye_resolve_checkout_billing_email( $posted );
	if ( $email && is_email( $email ) ) {
		WC()->customer->set_billing_email( $email );
	}
}
add_action( 'woocommerce_checkout_update_order_review', 'hello_elementor_tasviye_sync_customer_email_from_phone', 20 );

/**
 * محاسبه حمل‌ونقل پس از تنظیم کشور/آدرس (نمایش روش‌های ارسال در سایدبار).
 */
function hello_elementor_tasviye_calculate_checkout_shipping() {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() || ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->cart->needs_shipping() ) {
		return;
	}

	hello_elementor_tasviye_set_customer_country_iran();

	if ( WC()->cart->show_shipping() ) {
		WC()->cart->calculate_shipping();
		hello_elementor_tasviye_set_default_shipping_methods();
	}
}
add_action( 'woocommerce_before_checkout_form', 'hello_elementor_tasviye_calculate_checkout_shipping', 15 );
add_action( 'woocommerce_checkout_update_order_review', 'hello_elementor_tasviye_calculate_checkout_shipping', 15 );

/**
 * @param array<string,string> $args Field args.
 * @param string               $key  Field key.
 * @param mixed                $value Value.
 * @return array<string,string>
 */
function hello_elementor_tasviye_checkout_form_field_args( $args, $key, $value ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() ) {
		return $args;
	}

	if ( false !== strpos( $key, '_state' ) && ( ! isset( $args['type'] ) || 'state' === $args['type'] ) ) {
		$args['type'] = 'text';
	}

	$input_class   = isset( $args['input_class'] ) ? (array) $args['input_class'] : array();
	$input_class   = array_diff( $input_class, array( 'state_select', 'select2-hidden-accessible' ) );
	$input_class[] = 'tasviye-field__input';

	$ltr_types      = array( 'tel', 'email', 'number', 'date', 'time' );
	$ltr_field_keys = array(
		'billing_phone',
		'shipping_phone',
		'billing_postcode',
		'shipping_postcode',
		'billing_email',
	);
	$is_ltr         = in_array( $args['type'] ?? '', $ltr_types, true ) || in_array( $key, $ltr_field_keys, true );

	if ( $is_ltr ) {
		$input_class[] = 'tasviye-field__input--ltr';
	}

	$args['input_class'] = array_unique( $input_class );

	$label_class   = isset( $args['label_class'] ) ? (array) $args['label_class'] : array();
	$label_class[] = 'tasviye-field__label';
	$args['label_class'] = array_unique( $label_class );

	$row_class   = isset( $args['class'] ) ? (array) $args['class'] : array();
	$row_class[] = 'tasviye-field';
	$args['class'] = array_unique( $row_class );

	return $args;
}
add_filter( 'woocommerce_form_field_args', 'hello_elementor_tasviye_checkout_form_field_args', 20, 3 );

/**
 * AJAX fragments for custom checkout sidebar blocks.
 *
 * @param array<string,string> $fragments Fragments.
 * @return array<string,string>
 */
function hello_elementor_tasviye_checkout_fragments( $fragments ) {
	if ( ! hello_elementor_should_load_pardis_checkout_assets() || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $fragments;
	}

	ob_start();
	$shipping_methods_template = get_theme_file_path( 'tasviye/shipping-methods.php' );
	if ( is_readable( $shipping_methods_template ) ) {
		include $shipping_methods_template;
	}
	$fragments['#tasviye-shipping-methods'] = ob_get_clean();

	$cart            = WC()->cart;
	$shipping_total  = (float) $cart->get_shipping_total();
	$total           = (float) $cart->get_total( 'edit' );
	$format_callback = function_exists( 'hello_elementor_format_cart_price_html' ) ? 'hello_elementor_format_cart_price_html' : 'wc_price';

	if ( $cart->needs_shipping() ) {
		$shipping_label = __( 'محاسبه می‌شود', 'hello-elementor' );
		if ( $shipping_total > 0 ) {
			$shipping_label = $format_callback( $shipping_total );
		} elseif ( $cart->show_shipping() && 0.0 === $shipping_total ) {
			$shipping_label = __( 'رایگان', 'hello-elementor' );
		}

		$fragments['#tasviye-summary-shipping'] = '<span class="tasviye-summary__amount" id="tasviye-summary-shipping">' . wp_kses_post( $shipping_label ) . '</span>';
	}

	$fragments['#tasviye-summary-total'] = '<span class="tasviye-summary__total-value" id="tasviye-summary-total">' . wp_kses_post(
		$format_callback( $total )
	) . '</span>';

	return $fragments;
}
add_filter( 'woocommerce_update_order_review_fragments', 'hello_elementor_tasviye_checkout_fragments' );

/**
 * @param string[] $classes Body classes.
 * @return string[]
 */
function hello_elementor_pardis_checkout_body_class( $classes ) {
	if ( hello_elementor_should_load_pardis_checkout_assets() ) {
		$classes[] = 'tasviye-page';
	}
	return $classes;
}
add_filter( 'body_class', 'hello_elementor_pardis_checkout_body_class' );

/**
 * Force custom Pardis checkout template on WooCommerce checkout URL.
 *
 * @param string $template Current template path.
 * @return string
 */
function hello_elementor_force_pardis_checkout_template( $template ) {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url() ) {
		return $template;
	}

	$pardis_checkout = get_theme_file_path( 'page-templates/template-pardis-checkout.php' );
	if ( file_exists( $pardis_checkout ) ) {
		return $pardis_checkout;
	}

	return $template;
}
add_filter( 'template_include', 'hello_elementor_force_pardis_checkout_template', PHP_INT_MAX - 5 );

/**
 * Prevent Elementor theme builder from replacing the checkout page layout.
 *
 * @param bool   $need_override Whether Elementor handles this location.
 * @param string $location      Theme location.
 * @return bool
 */
function hello_elementor_skip_elementor_on_checkout( $need_override, $location ) {
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url() && 'single' === $location ) {
		return false;
	}

	if ( function_exists( 'hello_elementor_should_load_pardis_magazine_assets' ) && hello_elementor_should_load_pardis_magazine_assets() && 'single' === $location ) {
		return false;
	}

	if ( function_exists( 'hello_elementor_should_load_pardis_blog_archive_assets' ) && hello_elementor_should_load_pardis_blog_archive_assets() && 'archive' === $location ) {
		return false;
	}

	return $need_override;
}
add_filter( 'elementor/theme/need_override_location', 'hello_elementor_skip_elementor_on_checkout', 10, 2 );

/**
 * Assets for custom Pardis single blog post UI.
 */
function hello_elementor_should_load_pardis_magazine_assets() {
	return is_singular( 'post' );
}

/**
 * Blog posts index (not the site front page).
 *
 * @return bool
 */
function hello_elementor_is_blog_posts_index() {
	return is_home() && ! is_front_page();
}

/**
 * جستجوی محصول (هدر فروشگاه) — نه جستجوی مقالات مجله.
 *
 * @param WP_Query|null $query کوئری؛ در pre_get_posts پاس بده.
 * @return bool
 */
function hello_elementor_is_product_search_request( $query = null ) {
	if ( isset( $_GET['s'], $_GET['post_type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$search_term    = sanitize_text_field( wp_unslash( (string) $_GET['s'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$requested_type = sanitize_text_field( wp_unslash( (string) $_GET['post_type'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( '' !== $search_term && hello_elementor_query_includes_post_type( $requested_type, 'product' ) ) {
			return true;
		}
	}

	// /shop/?s=... بدون post_type (فرم استاندارد ووکامرس).
	if ( isset( $_GET['s'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$search_term = sanitize_text_field( wp_unslash( (string) $_GET['s'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $search_term && function_exists( 'is_shop' ) && is_shop() ) {
			return true;
		}
	}

	if ( $query instanceof WP_Query ) {
		$locked_term = $query->get( 'hello_ps_title_search' );
		if ( is_string( $locked_term ) && '' !== trim( $locked_term ) ) {
			return true;
		}

		if ( ! $query->is_search() ) {
			return false;
		}

		return hello_elementor_query_includes_post_type( $query->get( 'post_type' ), 'product' );
	}

	if ( is_search() ) {
		return hello_elementor_query_includes_post_type( get_query_var( 'post_type' ), 'product' );
	}

	return false;
}

/**
 * عبارت جستجوی محصول از کوئری یا URL.
 *
 * @param WP_Query|null $query کوئری.
 * @return string
 */
function hello_elementor_get_product_search_term( $query = null ) {
	if ( $query instanceof WP_Query ) {
		$locked_term = $query->get( 'hello_ps_title_search' );
		if ( is_string( $locked_term ) && '' !== trim( $locked_term ) ) {
			return trim( $locked_term );
		}

		$term = $query->get( 's' );
		if ( is_string( $term ) && '' !== trim( $term ) ) {
			return trim( $term );
		}
	}

	if ( isset( $_GET['s'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$term = sanitize_text_field( wp_unslash( (string) $_GET['s'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $term ) {
			return $term;
		}
	}

	return trim( (string) get_search_query( false ) );
}

/**
 * @param mixed  $post_type مقدار post_type کوئری.
 * @param string $needle    نوع پست مورد نظر.
 * @return bool
 */
function hello_elementor_query_includes_post_type( $post_type, $needle ) {
	if ( is_array( $post_type ) ) {
		return in_array( $needle, $post_type, true );
	}

	return (string) $post_type === $needle;
}

/**
 * @return bool
 */
function hello_elementor_should_load_pardis_blog_archive_assets() {
	if ( is_admin() ) {
		return false;
	}

	if ( hello_elementor_is_blog_posts_index() || is_category() || is_tag() || is_author() || is_date() ) {
		return true;
	}

	if ( is_search() && ! hello_elementor_is_product_search_request() ) {
		return true;
	}

	return false;
}

/**
 * @return string
 */
function hello_elementor_magazine_get_blog_url() {
	$posts_page_id = (int) get_option( 'page_for_posts' );

	if ( $posts_page_id ) {
		return (string) get_permalink( $posts_page_id );
	}

	return (string) home_url( '/' );
}

/**
 * @return string
 */
function hello_elementor_magazine_get_archive_title() {
	if ( is_search() ) {
		/* translators: %s: search query. */
		return sprintf( __( 'نتایج جستجو: %s', 'hello-elementor' ), get_search_query() );
	}

	if ( is_category() ) {
		return (string) single_cat_title( '', false );
	}

	if ( is_tag() ) {
		return (string) single_tag_title( '', false );
	}

	if ( is_author() ) {
		$author = get_queried_object();

		if ( $author instanceof WP_User ) {
			/* translators: %s: author name. */
			return sprintf( __( 'نویسنده: %s', 'hello-elementor' ), $author->display_name );
		}
	}

	if ( is_year() ) {
		/* translators: %s: year. */
		return sprintf( __( 'آرشیو %s', 'hello-elementor' ), get_the_date( _x( 'Y', 'yearly archives date format', 'hello-elementor' ) ) );
	}

	if ( is_month() ) {
		/* translators: %s: month and year. */
		return sprintf( __( 'آرشیو %s', 'hello-elementor' ), get_the_date( _x( 'F Y', 'monthly archives date format', 'hello-elementor' ) ) );
	}

	if ( is_day() ) {
		/* translators: %s: day. */
		return sprintf( __( 'آرشیو %s', 'hello-elementor' ), get_the_date() );
	}

	$posts_page_id = (int) get_option( 'page_for_posts' );

	if ( $posts_page_id ) {
		return (string) get_the_title( $posts_page_id );
	}

	return __( 'مجله', 'hello-elementor' );
}

/**
 * @return string
 */
function hello_elementor_magazine_get_archive_description() {
	if ( is_category() || is_tag() ) {
		$description = term_description();

		if ( is_string( $description ) ) {
			return wp_strip_all_tags( $description );
		}
	}

	if ( is_author() ) {
		$author = get_queried_object();

		if ( $author instanceof WP_User ) {
			$bio = get_the_author_meta( 'description', $author->ID );

			if ( is_string( $bio ) && '' !== trim( $bio ) ) {
				return wp_strip_all_tags( $bio );
			}
		}
	}

	return '';
}

function hello_elementor_pardis_magazine_assets() {
	if ( ! hello_elementor_should_load_pardis_magazine_assets() && ! hello_elementor_should_load_pardis_blog_archive_assets() ) {
		return;
	}

	wp_enqueue_style(
		'hello-pardis-magazine',
		get_theme_file_uri( 'magazine/magazine.css' ),
		array(),
		HELLO_ELEMENTOR_VERSION
	);

	if ( hello_elementor_should_load_pardis_blog_archive_assets() ) {
		wp_enqueue_style(
			'hello-pardis-magazine-archive',
			get_theme_file_uri( 'magazine/archive.css' ),
			array( 'hello-pardis-magazine' ),
			HELLO_ELEMENTOR_VERSION
		);
	}

	if ( hello_elementor_should_load_pardis_magazine_assets() ) {
		wp_enqueue_script(
			'hello-pardis-magazine',
			get_theme_file_uri( 'magazine/magazine.js' ),
			array(),
			HELLO_ELEMENTOR_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_pardis_magazine_assets', 30 );

/**
 * @param string[] $classes Body classes.
 * @return string[]
 */
function hello_elementor_pardis_magazine_body_class( $classes ) {
	if ( hello_elementor_should_load_pardis_magazine_assets() || hello_elementor_should_load_pardis_blog_archive_assets() ) {
		$classes[] = 'magazine-page';
	}

	if ( hello_elementor_should_load_pardis_blog_archive_assets() ) {
		$classes[] = 'blog-archive-page';
	}

	return $classes;
}
add_filter( 'body_class', 'hello_elementor_pardis_magazine_body_class' );

/**
 * @param WP_Query $query Main query.
 */
function hello_elementor_magazine_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ( $query->is_home() && ! $query->is_front_page() ) || $query->is_category() || $query->is_tag() || $query->is_author() || $query->is_date() ) {
		$query->set( 'posts_per_page', 12 );
	}

	if ( $query->is_search() || hello_elementor_is_product_search_request( $query ) ) {
		if ( hello_elementor_is_product_search_request( $query ) ) {
			$search_term = hello_elementor_get_product_search_term( $query );
			if ( '' !== $search_term ) {
				$query->set( 's', $search_term );
				$query->set( 'hello_ps_title_search', $search_term );
			}
			$query->set( 'post_type', 'product' );
			$query->set( 'search_columns', array( 'post_title' ) );
			return;
		}

		if ( $query->is_search() ) {
			$query->set( 'post_type', 'post' );
		}
	}
}
add_action( 'pre_get_posts', 'hello_elementor_magazine_archive_query' );

/**
 * جستجوی محصول هدر — اطمینان از اعمال s بعد از هوک‌های ووکامرس.
 *
 * @param WP_Query $query کوئری اصلی.
 */
function hello_elementor_product_search_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! hello_elementor_is_product_search_request( $query ) ) {
		return;
	}

	$search_term = hello_elementor_get_product_search_term( $query );
	if ( '' === $search_term ) {
		return;
	}

	$query->set( 's', $search_term );
	$query->set( 'hello_ps_title_search', $search_term );
	$query->set( 'post_type', 'product' );
	$query->set( 'search_columns', array( 'post_title' ) );

	// پرچم‌ها در parse_query زودتر ست شده‌اند؛ برای ووکامرس دوباره هماهنگ کن.
	$query->is_search           = true;
	$query->is_archive           = true;
	$query->is_post_type_archive = true;
}
add_action( 'pre_get_posts', 'hello_elementor_product_search_query', 5 );

/**
 * ID محصولاتی که همهٔ کلمات جستجو در post_title دارند.
 *
 * @param string $search_term عبارت جستجو.
 * @param int    $limit       حداکثر نتیجه؛ 0 = بدون محدودیت (صفحه Enter).
 * @return int[]
 */
function hello_elementor_product_search_query_title_ids( $search_term, $limit = 0 ) {
	global $wpdb;

	$search_term = trim( (string) $search_term );
	if ( '' === $search_term ) {
		return array();
	}

	$words = preg_split( '/\s+/u', $search_term, -1, PREG_SPLIT_NO_EMPTY );
	if ( empty( $words ) ) {
		return array();
	}

	$like_parts = array();
	$prepare    = array();

	foreach ( $words as $word ) {
		$like_parts[] = 'post_title LIKE %s';
		$prepare[]    = '%' . $wpdb->esc_like( $word ) . '%';
	}

	$sql = "SELECT ID FROM {$wpdb->posts}
		WHERE post_type = 'product'
		AND post_status = 'publish'
		AND " . implode( ' AND ', $like_parts ) . '
		ORDER BY post_title ASC';

	if ( $limit > 0 ) {
		$sql .= $wpdb->prepare( ' LIMIT %d', (int) $limit );
	}

	// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$ids = $wpdb->get_col( $wpdb->prepare( $sql, $prepare ) );

	return array_values( array_filter( array_map( 'absint', (array) $ids ) ) );
}

/**
 * قفل نتایج جستجو با post__in (بعد از همهٔ هوک‌های ووکامرس).
 *
 * @param WP_Query $query کوئری اصلی.
 */
function hello_elementor_product_search_lock_results( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! hello_elementor_is_product_search_request( $query ) ) {
		return;
	}

	$search_term = hello_elementor_get_product_search_term( $query );
	if ( '' === $search_term ) {
		return;
	}

	$query->set( 'hello_ps_title_search', $search_term );
	$query->set( 'post_type', 'product' );

	$matching_ids = hello_elementor_product_search_query_title_ids( $search_term );
	$query->set( 'post__in', ! empty( $matching_ids ) ? $matching_ids : array( 0 ) );
	$query->set( 'orderby', 'post__in' );
	$query->set( 's', $search_term );
}
add_action( 'pre_get_posts', 'hello_elementor_product_search_lock_results', 9999 );

/**
 * جلوگیری از کش شدن صفحهٔ نتایج جستجو (LiteSpeed / WP Rocket / …).
 */
function hello_elementor_product_search_bypass_cache() {
	if ( ! hello_elementor_is_product_search_request() ) {
		return;
	}

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	if ( ! defined( 'DONOTCACHEOBJECT' ) ) {
		define( 'DONOTCACHEOBJECT', true );
	}

	nocache_headers();

	if ( has_action( 'litespeed_control_set_nocache' ) ) {
		do_action( 'litespeed_control_set_nocache', 'hello product title search' );
	}
}
add_action( 'template_redirect', 'hello_elementor_product_search_bypass_cache', 0 );

/**
 * SQL جستجوی محصول: فقط post_title و همهٔ کلمات (AND).
 *
 * @param string   $search SQL فعلی.
 * @param WP_Query $query  کوئری.
 * @return string
 */
function hello_elementor_product_search_posts_search( $search, $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! hello_elementor_is_product_search_request( $query ) ) {
		return $search;
	}

	$term = hello_elementor_get_product_search_term( $query );
	if ( '' === $term ) {
		return $search;
	}

	global $wpdb;

	$words = preg_split( '/\s+/u', $term, -1, PREG_SPLIT_NO_EMPTY );
	if ( empty( $words ) ) {
		return $search;
	}

	$conditions = array();
	foreach ( $words as $word ) {
		$like         = '%' . $wpdb->esc_like( $word ) . '%';
		$conditions[] = $wpdb->prepare( "{$wpdb->posts}.post_title LIKE %s", $like );
	}

	$search = ' AND (' . implode( ' AND ', $conditions ) . ') ';

	if ( ! is_user_logged_in() ) {
		$search .= " AND ({$wpdb->posts}.post_password = '') ";
	}

	return $search;
}
add_filter( 'posts_search', 'hello_elementor_product_search_posts_search', 999, 2 );

/**
 * جستجوی محصولات هدر (Enter) — محدود به ستون post_title.
 *
 * @param string[] $search_columns ستون‌های جستجو.
 * @param string   $search         عبارت جستجو.
 * @param WP_Query $query          کوئری.
 * @return string[]
 */
function hello_elementor_product_search_title_columns( $search_columns, $search, $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! hello_elementor_is_product_search_request( $query ) ) {
		return $search_columns;
	}

	return array( 'post_title' );
}
add_filter( 'post_search_columns', 'hello_elementor_product_search_title_columns', 10, 3 );

/**
 * Force custom Pardis blog archive templates.
 *
 * @param string $template Current template path.
 * @return string
 */
function hello_elementor_force_pardis_blog_archive_template( $template ) {
	if ( ! hello_elementor_should_load_pardis_blog_archive_assets() ) {
		return $template;
	}

	if ( is_search() && ! hello_elementor_is_product_search_request() ) {
		$search_template = get_theme_file_path( 'search.php' );
		if ( file_exists( $search_template ) ) {
			return $search_template;
		}
	}

	if ( hello_elementor_is_blog_posts_index() ) {
		$home_template = get_theme_file_path( 'home.php' );
		if ( file_exists( $home_template ) ) {
			return $home_template;
		}
	}

	if ( is_category() || is_tag() || is_author() || is_date() ) {
		$archive_template = get_theme_file_path( 'archive.php' );
		if ( file_exists( $archive_template ) ) {
			return $archive_template;
		}
	}

	return $template;
}
add_filter( 'template_include', 'hello_elementor_force_pardis_blog_archive_template', PHP_INT_MAX - 5 );

/**
 * قالب آرشیو محصول برای جستجوی هدر (Enter).
 *
 * @param string $template مسیر قالب.
 * @return string
 */
function hello_elementor_force_product_search_template( $template ) {
	if ( ! hello_elementor_is_product_search_request() ) {
		return $template;
	}

	$archive_template = get_theme_file_path( 'woocommerce/archive-product.php' );
	if ( file_exists( $archive_template ) ) {
		return $archive_template;
	}

	return $template;
}
add_filter( 'template_include', 'hello_elementor_force_product_search_template', 99 );

/**
 * @param int $post_id Post ID.
 * @return int
 */
function hello_elementor_magazine_reading_time( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );

	if ( ! is_string( $content ) || '' === $content ) {
		return 1;
	}

	$plain   = wp_strip_all_tags( $content );
	$minutes = (int) ceil( mb_strlen( $plain ) / 800 );

	return max( 1, $minutes );
}

/**
 * @param int $post_id Post ID.
 * @param int $limit   Max posts.
 * @return WP_Query|null
 */
function hello_elementor_magazine_get_related_posts( $post_id, $limit = 4 ) {
	$post_id    = (int) $post_id;
	$categories = wp_get_post_categories( $post_id );

	if ( empty( $categories ) ) {
		return null;
	}

	return new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => max( 1, (int) $limit ),
			'post__not_in'        => array( $post_id ),
			'category__in'        => $categories,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

/**
 * Prepare post HTML for heading extraction (mirrors core content filters).
 *
 * @param int $post_id Post ID.
 * @return string
 */
function hello_elementor_magazine_get_parsed_content_html( $post_id ) {
	$content = get_post_field( 'post_content', (int) $post_id );

	if ( ! is_string( $content ) || '' === trim( $content ) ) {
		return '';
	}

	if ( function_exists( 'do_blocks' ) ) {
		$content = do_blocks( $content );
	}

	$content = shortcode_unautop( $content );
	$content = do_shortcode( $content );

	if ( function_exists( 'wp_filter_content_tags' ) ) {
		$content = wp_filter_content_tags( $content );
	}

	$content = wptexturize( $content );
	$content = convert_smilies( $content );
	$content = wpautop( $content );
	$content = capital_P_dangit( $content );

	return $content;
}

/**
 * @param string $html Post HTML.
 * @return array<int, array{id: string, text: string}>
 */
function hello_elementor_magazine_parse_h2_toc( $html ) {
	$items = array();
	$index = 0;

	if ( ! preg_match_all( '/<h2(\s[^>]*)?>(.*?)<\/h2>/is', $html, $matches, PREG_SET_ORDER ) ) {
		return $items;
	}

	foreach ( $matches as $match ) {
		$text = trim( html_entity_decode( wp_strip_all_tags( $match[2] ), ENT_QUOTES, 'UTF-8' ) );

		if ( '' === $text ) {
			continue;
		}

		++$index;
		$id = 'mag-section-' . $index;
		$attrs = isset( $match[1] ) ? $match[1] : '';

		if ( preg_match( '/\sid=[\'"]([^\'"]+)[\'"]/i', $attrs, $id_match ) ) {
			$id = sanitize_html_class( $id_match[1] );
		}

		$items[] = array(
			'id'   => $id,
			'text' => $text,
		);
	}

	return $items;
}

/**
 * @param int $post_id Post ID.
 * @return array<int, array{id: string, text: string}>
 */
function hello_elementor_magazine_get_toc_items( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	return hello_elementor_magazine_parse_h2_toc(
		hello_elementor_magazine_get_parsed_content_html( $post_id )
	);
}

/**
 * @param string $content Post content.
 * @return string
 */
function hello_elementor_magazine_add_h2_ids( $content ) {
	if ( ! hello_elementor_should_load_pardis_magazine_assets() || ! in_the_loop() ) {
		return $content;
	}

	$index = 0;

	return preg_replace_callback(
		'/<h2(\s[^>]*)?>(.*?)<\/h2>/is',
		static function ( $matches ) use ( &$index ) {
			$attrs = isset( $matches[1] ) ? $matches[1] : '';

			if ( preg_match( '/\sid=[\'"][^\'"]+[\'"]/i', $attrs ) ) {
				return $matches[0];
			}

			++$index;

			return '<h2 id="' . esc_attr( 'mag-section-' . $index ) . '"' . $attrs . '>' . $matches[2] . '</h2>';
		},
		$content
	);
}
add_filter( 'the_content', 'hello_elementor_magazine_add_h2_ids', 20 );

/**
 * Global YekanBakhFaNum font faces for all pages (front, archive, single, etc.).
 */
function hello_elementor_global_yekanbakh_fonts() {
	$test_url = HELLO_THEME_URL . '/test/';

	$yekanbakh_fonts_css = '
	@font-face {
		font-family: "YekanBakhFaNum";
		src: url("' . $test_url . 'font/YekanBakhFaNum-Thin.woff2") format("woff2");
		font-weight: 100;
		font-style: normal;
		font-display: swap;
	}
	@font-face {
		font-family: "YekanBakhFaNum";
		src: url("' . $test_url . 'font/YekanBakhFaNum-Light.woff2") format("woff2");
		font-weight: 300;
		font-style: normal;
		font-display: swap;
	}
	@font-face {
		font-family: "YekanBakhFaNum";
		src: url("' . $test_url . 'font/YekanBakhFaNum-Regular.woff2") format("woff2");
		font-weight: 400;
		font-style: normal;
		font-display: swap;
	}
	@font-face {
		font-family: "YekanBakhFaNum";
		src: url("' . $test_url . 'font/YekanBakhFaNum-SemiBold.woff2") format("woff2");
		font-weight: 600;
		font-style: normal;
		font-display: swap;
	}
	@font-face {
		font-family: "YekanBakhFaNum";
		src: url("' . $test_url . 'font/YekanBakhFaNum-Bold.woff2") format("woff2");
		font-weight: 700;
		font-style: normal;
		font-display: swap;
	}
	@font-face {
		font-family: "YekanBakhFaNum";
		src: url("' . $test_url . 'font/YekanBakhFaNum-ExtraBold.woff2") format("woff2");
		font-weight: 800;
		font-style: normal;
		font-display: swap;
	}
	@font-face {
		font-family: "YekanBakhFaNum";
		src: url("' . $test_url . 'font/YekanBakhFaNum-Black.woff2") format("woff2");
		font-weight: 900;
		font-style: normal;
		font-display: swap;
	}
	@font-face {
		font-family: "YekanBakhFaNum";
		src: url("' . $test_url . 'font/YekanBakhFaNum-ExtraBlack.woff2") format("woff2");
		font-weight: 950;
		font-style: normal;
		font-display: swap;
	}
	';

	// Attach to main theme stylesheet so همهٔ صفحات از آن استفاده کنند.
	wp_add_inline_style( 'hello-elementor-theme-style', $yekanbakh_fonts_css );
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_global_yekanbakh_fonts', 14 );

if ( ! function_exists( 'hello_elementor_woocommerce_scripts_styles' ) ) {
	/**
	 * WooCommerce Single Product Scripts & Styles
	 *
	 * @return void
	 */
	function hello_elementor_woocommerce_scripts_styles() {
		// Only load on single product pages
		if ( ! is_product() ) {
			return;
		}

		// First: Load Material Symbols font (highest priority - icons load first)
		$material_symbols_css = '
		@font-face {
			font-family: "Material Symbols Outlined";
			font-style: normal;
			font-weight: 100 700;
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/MaterialSymbolsOutlined[FILL,GRAD,opsz,wght].woff2") format("woff2");
			font-display: swap;
		}
		';
		wp_add_inline_style( 'woocommerce-general', $material_symbols_css );

		// Second: Load IRANYekan fonts (after icons)
		$iranyekan_fonts_css = '
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebThin.woff2") format("woff2");
			font-weight: 100;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebLight.woff2") format("woff2");
			font-weight: 300;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebRegular.woff2") format("woff2");
			font-weight: 400;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebMedium.woff2") format("woff2");
			font-weight: 500;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebBold.woff2") format("woff2");
			font-weight: 700;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebExtraBold.woff2") format("woff2");
			font-weight: 800;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebBlack.woff2") format("woff2");
			font-weight: 900;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebExtraBlack.woff2") format("woff2");
			font-weight: 950;
			font-style: normal;
			font-display: swap;
		}
		';
		wp_add_inline_style( 'woocommerce-general', $iranyekan_fonts_css );

		// Enqueue single product CSS with high priority after WooCommerce styles
		wp_enqueue_style(
			'hello-elementor-woocommerce-single-product',
			HELLO_THEME_STYLE_URL . 'woocommerce-single-product.css',
			array( 'woocommerce-general', 'woocommerce-layout' ),
			HELLO_ELEMENTOR_VERSION,
			'all'
		);

		// Enqueue single product JavaScript
		wp_enqueue_script(
			'hello-elementor-woocommerce-single-product',
			HELLO_THEME_SCRIPTS_URL . 'woocommerce-single-product.js',
			array( 'jquery' ),
			HELLO_ELEMENTOR_VERSION,
			true
		);

		// Localize data for AJAX calls on single product page.
		global $post;
		if ( $post instanceof WP_Post ) {
			wp_localize_script(
				'hello-elementor-woocommerce-single-product',
				'helloSingle',
				array(
					'ajax_url'             => admin_url( 'admin-ajax.php' ),
					'ajax_add_to_cart_url' => function_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( 'add_to_cart' ) : admin_url( 'admin-ajax.php?action=wc_ajax_add_to_cart' ),
					'nonce'                => wp_create_nonce( 'hello_single_nonce' ),
					'product_id'           => $post->ID,
				)
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_woocommerce_scripts_styles', 25 );

/**
 * WooCommerce Archive Product Scripts & Styles
 *
 * @return void
 */
if ( ! function_exists( 'hello_elementor_woocommerce_archive_scripts_styles' ) ) {
	function hello_elementor_woocommerce_archive_scripts_styles() {
		// Only load on shop/archive pages and product search.
		if ( ! is_shop() && ! is_product_category() && ! is_product_tag() && ! is_product_taxonomy() && ! hello_elementor_is_product_search_request() ) {
			return;
		}

		// Load IRANYekan fonts for archive pages
		$iranyekan_fonts_css = '
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebThin.woff2") format("woff2");
			font-weight: 100;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebLight.woff2") format("woff2");
			font-weight: 300;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebRegular.woff2") format("woff2");
			font-weight: 400;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebMedium.woff2") format("woff2");
			font-weight: 500;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebBold.woff2") format("woff2");
			font-weight: 700;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebExtraBold.woff2") format("woff2");
			font-weight: 800;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebBlack.woff2") format("woff2");
			font-weight: 900;
			font-style: normal;
			font-display: swap;
		}
		@font-face {
			font-family: "IRANYekan";
			src: url("' . HELLO_THEME_ASSETS_URL . 'fonts/IRANYekanWebExtraBlack.woff2") format("woff2");
			font-weight: 950;
			font-style: normal;
			font-display: swap;
		}
		';
		wp_add_inline_style( 'woocommerce-general', $iranyekan_fonts_css );

		// Enqueue archive CSS with high priority after WooCommerce styles
		wp_enqueue_style(
			'hello-elementor-woocommerce-archive',
			HELLO_THEME_STYLE_URL . 'woocommerce-archive.css',
			array( 'woocommerce-general', 'woocommerce-layout', 'hello-elementor-custom-header' ),
			HELLO_ELEMENTOR_VERSION,
			'all'
		);

		// Enqueue archive JavaScript
		wp_enqueue_script(
			'hello-elementor-woocommerce-archive',
			HELLO_THEME_SCRIPTS_URL . 'woocommerce-archive.js',
			array( 'jquery' ),
			HELLO_ELEMENTOR_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_woocommerce_archive_scripts_styles', 25 );

/**
 * Filter WooCommerce products by category, price, brand and attributes in archive (optimized)
 */
if ( ! function_exists( 'hello_elementor_filter_products_by_category' ) ) {
	function hello_elementor_filter_products_by_category( $query ) {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}

		// Only apply on shop/archive pages and product search.
		if ( ! is_shop() && ! is_product_category() && ! is_product_tag() && ! is_product_taxonomy() && ! hello_elementor_is_product_search_request( $query ) ) {
			return;
		}

		// Initialize query arrays
		$tax_query = $query->get( 'tax_query' );
		$meta_query = $query->get( 'meta_query' );
		
		if ( ! is_array( $tax_query ) ) {
			$tax_query = array();
		}
		if ( ! is_array( $meta_query ) ) {
			$meta_query = array();
		}

		// Get category filter from URL
		$filter_category = isset( $_GET['filter_category'] ) ? absint( $_GET['filter_category'] ) : 0;

		if ( $filter_category > 0 ) {
			// If we're already in a category page, we need to override it
			if ( is_product_category() ) {
				// Remove existing category from query
				$query->set( 'product_cat', '' );
				$query->set( 'taxonomy', '' );
				$query->set( 'term', '' );
			}

			// Add category filter
			$tax_query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'term_id',
				'terms'    => $filter_category,
				'operator' => 'IN',
			);
		}

		// Get brand filter from URL
		$filter_brand = isset( $_GET['filter_brand'] ) ? sanitize_text_field( wp_unslash( $_GET['filter_brand'] ) ) : '';
		if ( ! empty( $filter_brand ) ) {
			$brand_taxonomy = taxonomy_exists( 'pa_brand' ) ? 'pa_brand' : ( taxonomy_exists( 'brand' ) ? 'brand' : '' );
			if ( $brand_taxonomy ) {
				$tax_query[] = array(
					'taxonomy' => $brand_taxonomy,
					'field'    => 'slug',
					'terms'    => $filter_brand,
					'operator' => 'IN',
				);
			}
		}

		// Get price filters from URL
		$min_price = isset( $_GET['min_price'] ) ? floatval( $_GET['min_price'] ) : 0;
		$max_price = isset( $_GET['max_price'] ) ? floatval( $_GET['max_price'] ) : 0;

		if ( $min_price > 0 || $max_price > 0 ) {
			// Optimized price query
			if ( $min_price > 0 && $max_price > 0 ) {
				// Both min and max
				$price_query = array(
					'key'     => '_price',
					'value'   => array( $min_price, $max_price ),
					'compare' => 'BETWEEN',
					'type'    => 'NUMERIC',
				);
			} elseif ( $min_price > 0 ) {
				// Only min
				$price_query = array(
					'key'     => '_price',
					'value'   => $min_price,
					'compare' => '>=',
					'type'    => 'NUMERIC',
				);
			} else {
				// Only max
				$price_query = array(
					'key'     => '_price',
					'value'   => $max_price,
					'compare' => '<=',
					'type'    => 'NUMERIC',
				);
			}

			$meta_query[] = $price_query;
		}

		// Get dynamic attribute filters from URL (optimized - only check active filters)
		if ( function_exists( 'wc_get_attribute_taxonomies' ) ) {
			// Get all attributes once
			$attributes = wc_get_attribute_taxonomies();
			$attribute_map = array();
			
			// Build map for faster lookup
			foreach ( $attributes as $attribute ) {
				$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
				$filter_key = 'filter_' . $attribute->attribute_name;
				
				// Only process if filter is in URL
				if ( isset( $_GET[ $filter_key ] ) && ! empty( $_GET[ $filter_key ] ) ) {
					$filter_value = sanitize_text_field( wp_unslash( $_GET[ $filter_key ] ) );
					
					if ( taxonomy_exists( $taxonomy ) && ! empty( $filter_value ) ) {
						$tax_query[] = array(
							'taxonomy' => $taxonomy,
							'field'    => 'slug',
							'terms'    => $filter_value,
							'operator' => 'IN',
						);
					}
				}
			}
		}

		// Apply tax_query if we have any filters
		if ( ! empty( $tax_query ) ) {
			// If multiple tax queries, use AND relation
			if ( count( $tax_query ) > 1 ) {
				$tax_query['relation'] = 'AND';
			}
			$query->set( 'tax_query', $tax_query );
		}

		// Apply meta_query if we have price filter
		if ( ! empty( $meta_query ) ) {
			$query->set( 'meta_query', $meta_query );
		}
	}
}
add_action( 'pre_get_posts', 'hello_elementor_filter_products_by_category', 20 );

/**
 * Move out of stock products to the end using posts_clauses for complete control
 * This ensures out of stock products are always at the end on every page
 */
add_filter( 'posts_clauses', 'hello_elementor_order_products_by_stock_clauses', 9999, 2 );
function hello_elementor_order_products_by_stock_clauses( $clauses, $query ) {
	// Only apply on shop/archive pages
	if ( is_admin() || ! $query->is_main_query() ) {
		return $clauses;
	}

	if ( ! is_shop() && ! is_product_category() && ! is_product_tag() && ! is_product_taxonomy() && ! hello_elementor_is_product_search_request( $query ) ) {
		return $clauses;
	}

	// Check if this is a product query (WooCommerce might use different post_type checks)
	$post_type = $query->get( 'post_type' );
	if ( $post_type !== 'product' && ( is_array( $post_type ) && ! in_array( 'product', $post_type ) ) ) {
		return $clauses;
	}

	global $wpdb;
	
	// Add join for stock status if not already present
	if ( strpos( $clauses['join'], 'stock_status_meta' ) === false ) {
		$clauses['join'] .= " LEFT JOIN {$wpdb->postmeta} AS stock_status_meta ON ({$wpdb->posts}.ID = stock_status_meta.post_id AND stock_status_meta.meta_key = '_stock_status')";
	}
	
	// Add join for price if not already present
	if ( strpos( $clauses['join'], 'price_meta' ) === false ) {
		$clauses['join'] .= " LEFT JOIN {$wpdb->postmeta} AS price_meta ON ({$wpdb->posts}.ID = price_meta.post_id AND price_meta.meta_key = '_price')";
	}
	
	// Add stock status and price ordering:
	// Priority 0: instock + has price (first)
	// Priority 1: instock without price
	// Priority 2: outofstock (last)
	$stock_order = "
		CASE 
			WHEN (stock_status_meta.meta_value = 'instock' OR stock_status_meta.meta_value IS NULL OR stock_status_meta.meta_value = '') 
				AND (price_meta.meta_value IS NOT NULL AND price_meta.meta_value != '' AND CAST(price_meta.meta_value AS DECIMAL(10,2)) > 0) THEN 0
			WHEN stock_status_meta.meta_value = 'instock' OR stock_status_meta.meta_value IS NULL OR stock_status_meta.meta_value = '' THEN 1
			WHEN stock_status_meta.meta_value = 'outofstock' THEN 2
			ELSE 1
		END ASC
	";
	
	// Always prepend stock ordering FIRST - this is critical
	// Remove any existing stock ordering first to avoid duplicates
	$clauses['orderby'] = preg_replace( '/CASE\s+WHEN\s+(stock_status_meta|price_meta)[^,]+END\s+(ASC|DESC)\s*,?\s*/i', '', $clauses['orderby'] );
	
	// Now prepend our stock ordering
	if ( ! empty( trim( $clauses['orderby'] ) ) ) {
		$clauses['orderby'] = $stock_order . ', ' . trim( $clauses['orderby'] );
	} else {
		$clauses['orderby'] = $stock_order . ', ' . $wpdb->posts . '.post_date DESC';
	}
	
	return $clauses;
}

/**
 * Also hook into WooCommerce product query to ensure stock ordering
 */
add_action( 'woocommerce_product_query', 'hello_elementor_woocommerce_product_query_stock_order', 999 );
function hello_elementor_woocommerce_product_query_stock_order( $query ) {
	// This ensures the posts_clauses filter is applied to WooCommerce queries
	// The actual ordering is handled by posts_clauses filter above
}

/**
 * صفحهٔ فروشگاه با ?hello_on_sale=1 فقط محصولات تخفیف‌خورده (برای لینک «مشاهده همه» کاروسل محصولات ویژه).
 *
 * @param WP_Query $query کوئری اصلی آرشیو محصول.
 * @return void
 */
function hello_elementor_shop_on_sale_query_var( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! function_exists( 'is_shop' ) || ! is_shop() ) {
		return;
	}
	if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		return;
	}
	if ( empty( $_GET['hello_on_sale'] ) || '1' !== sanitize_text_field( wp_unslash( (string) $_GET['hello_on_sale'] ) ) ) {
		return;
	}
	if ( ! function_exists( 'wc_get_product_ids_on_sale' ) ) {
		return;
	}

	$sale_ids = array_values( array_filter( array_map( 'absint', (array) wc_get_product_ids_on_sale() ) ) );
	if ( empty( $sale_ids ) ) {
		$query->set( 'post__in', array( 0 ) );
		return;
	}

	$existing = $query->get( 'post__in' );
	if ( is_array( $existing ) && ! empty( $existing ) ) {
		$sale_ids = array_values( array_intersect( $existing, $sale_ids ) );
		if ( empty( $sale_ids ) ) {
			$query->set( 'post__in', array( 0 ) );
			return;
		}
	}

	$query->set( 'post__in', $sale_ids );
}
add_action( 'woocommerce_product_query', 'hello_elementor_shop_on_sale_query_var', 5 );

/**
 * Override WooCommerce product images template
 */
if ( ! function_exists( 'hello_elementor_show_product_images' ) ) {
	/**
	 * Show custom product images
	 */
	function hello_elementor_show_product_images() {
		get_template_part( 'woocommerce/single-product/product-images' );
	}
}

// Remove default WooCommerce product images and add our custom template
add_action( 'wp', function() {
	if ( is_product() ) {
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
		add_action( 'woocommerce_before_single_product_summary', 'hello_elementor_show_product_images', 20 );
	}
}, 15 );

/**
 * Custom Single Product Summary
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

add_action( 'woocommerce_single_product_summary', 'hello_elementor_custom_single_product_title_rating', 5 );
add_action( 'woocommerce_single_product_summary', 'hello_elementor_custom_single_product_excerpt', 10 );
add_action( 'woocommerce_single_product_summary', 'hello_elementor_custom_single_product_meta', 15 ); // Desktop (hidden on mobile by guard)
add_action( 'woocommerce_single_product_summary', 'hello_elementor_custom_single_product_meta_mobile', 25 ); // Mobile after services
// Price and Add to Cart removed from main content - they will be in sidebar only

function hello_elementor_custom_single_product_title_rating() {
	global $product;
	?>
	<div class="single-product-header">
		<div class="product-title-wrapper">
			<h1 class="product-title"><?php the_title(); ?></h1>
		</div>
		<div class="product-rating-stock-wrapper">
			<?php if ( $rating_count = $product->get_rating_count() ) : ?>
				<div class="product-rating-stars">
					<?php
					$average = $product->get_average_rating();
					for ( $i = 1; $i <= 5; $i++ ) {
						if ( $i <= $average ) {
							echo '<span class="material-symbols-outlined star-filled">star</span>';
						} elseif ( $i - 0.5 <= $average ) {
							echo '<span class="material-symbols-outlined star-half">star_half</span>';
						} else {
							echo '<span class="material-symbols-outlined star-empty">star</span>';
						}
					}
					?>
				</div>
				<a class="product-rating-link" href="#reviews">
					<?php printf( _n( '%s نظر', '%s نظر', $rating_count, 'hello-elementor' ), number_format_i18n( $rating_count ) ); ?>
				</a>
				<div class="product-meta-separator"></div>
			<?php endif; ?>
			
			<?php if ( $product->is_in_stock() ) : ?>
				<p class="product-stock-status in-stock">
					<?php esc_html_e( 'موجود در انبار', 'hello-elementor' ); ?>
				</p>
			<?php else : ?>
				<p class="product-stock-status out-of-stock">
					<?php esc_html_e( 'ناموجود', 'hello-elementor' ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

function hello_elementor_custom_single_product_excerpt() {
	if ( has_excerpt() ) :
		?>
		<div class="product-short-description">
			<?php the_excerpt(); ?>
		</div>
		<?php
	endif;
}

function hello_elementor_custom_single_product_meta( $is_desktop_column = false, $force_output = false ) {
	global $product;

	// Desktop: اگر در خلاصه است و نسخه دسکتاپ نیست، هیچ خروجی نده
	if ( ! $is_desktop_column && ! $force_output && ! wp_is_mobile() ) {
		return;
	}

	// Mobile: این تابع در اولویت 15 نباید چیزی چاپ کند؛ متای موبایل در اولویت 25 چاپ می‌شود
	if ( ! $is_desktop_column && wp_is_mobile() && doing_action( 'woocommerce_single_product_summary' ) && ! $force_output ) {
		return;
	}

	$wrapper_classes = array( 'product-meta-wrapper' );
	if ( $is_desktop_column ) {
		$wrapper_classes[] = 'hidden';
		$wrapper_classes[] = 'lg:flex';
		$wrapper_classes[] = 'flex-col';
		$wrapper_classes[] = 'gap-3';
	} else {
		$wrapper_classes[] = 'lg:hidden';
	}
	?>
	<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
		<?php
		// Product Categories (show all)
		$categories = get_the_terms( $product->get_id(), 'product_cat' );
		if ( $categories && ! is_wp_error( $categories ) ) {
			echo '<div class="product-meta-item"><h4 class="product-meta-label">دسته‌بندی‌ها</h4><div class="product-meta-links product-categories">';

			foreach ( $categories as $index => $category ) {
				printf(
					'<a href="%1$s">%2$s</a>',
					esc_url( get_term_link( $category ) ),
					esc_html( $category->name )
				);
			}

			echo '</div></div>';
		}
		
		// Brand attribute output (supports both "pa_brand" and "brand" taxonomies).
		$brand_taxonomy = taxonomy_exists( 'pa_brand' ) ? 'pa_brand' : ( taxonomy_exists( 'brand' ) ? 'brand' : '' );
		if ( $brand_taxonomy ) {
			$brand_terms = wc_get_product_terms(
				$product->get_id(),
				$brand_taxonomy,
				array(
					'fields' => 'all',
				)
			);

			if ( ! empty( $brand_terms ) && ! is_wp_error( $brand_terms ) ) {
				echo '<div class="product-meta-item"><h4 class="product-meta-label">' . esc_html__( 'برند', 'hello-elementor' ) . '</h4><div class="product-meta-links">';
				foreach ( $brand_terms as $term ) {
					printf(
						'<a href="%1$s">%2$s</a>',
						esc_url( get_term_link( $term ) ),
						esc_html( $term->name )
					);
				}
				echo '</div></div>';
			}
		}

		$tags = get_the_terms( $product->get_id(), 'product_tag' );
		if ( $tags && ! is_wp_error( $tags ) ) {
			$tag_count = count( $tags );
			echo '<div class="product-meta-item"><h4 class="product-meta-label">' . _n( 'برچسب', 'برچسب‌ها', $tag_count, 'hello-elementor' ) . '</h4><div class="product-meta-links product-tags">';

			foreach ( $tags as $tag ) {
				printf(
					'<a href="%1$s"><span class="tag-icon" style="display: inline-flex; vertical-align: middle; margin-left: 4px; color: var(--primary-color);"><svg xmlns="http://www.w3.org/2000/svg" height="14px" viewBox="0 -960 960 960" width="14px" fill="currentColor"><path d="M863-404 557-97q-9 8.5-20.25 12.75T514.25-80Q503-80 492-84.5T472-97L98-472q-8-8-13-18.96-5-10.95-5-23.04v-306q0-24.75 17.63-42.38Q115.25-880 140-880h307q12.07 0 23.39 4.87Q481.7-870.25 490-862l373 373q9.39 9 13.7 20.25 4.3 11.25 4.3 22.5t-4.5 22.75Q872-412 863-404ZM516-138l306-307-375-375H140v304l376 378ZM245-664q21 0 36.5-15.5T297-716q0-21-15.5-36.5T245-768q-21 0-36.5 15.5T193-716q0 21 15.5 36.5T245-664Zm236 185Z"/></svg></span>%2$s</a>',
					esc_url( get_term_link( $tag ) ),
					esc_html( $tag->name )
				);
			}

			echo '</div></div>';
		}
		?>
	</div>
	<?php
}

/**
 * Mobile-only meta after services (priority 25)
 */
function hello_elementor_custom_single_product_meta_mobile() {
	if ( ! wp_is_mobile() ) {
		return;
	}
	hello_elementor_custom_single_product_meta( false, true );
}
/**
 * Remove price and add to cart button from main product summary and move to sidebar
 */
if ( ! function_exists( 'hello_elementor_remove_price_from_summary' ) ) {
	function hello_elementor_remove_price_from_summary() {
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	}
}
add_action( 'init', 'hello_elementor_remove_price_from_summary' );

if ( ! function_exists( 'hello_elementor_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function hello_elementor_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'hello_elementor_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'hello_elementor_register_elementor_locations' );

if ( ! function_exists( 'hello_elementor_content_width' ) ) {
	/**
	 * Set default content width.
	 *
	 * @return void
	 */
	function hello_elementor_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'hello_elementor_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'hello_elementor_content_width', 0 );

if ( ! function_exists( 'hello_elementor_child_enqueue_scripts' ) ) {
	/**
	 * Enqueue child theme scripts and styles.
	 *
	 * @return void
	 */
	function hello_elementor_child_enqueue_scripts() {
		wp_enqueue_style( 'hello-elementor-child-style', get_stylesheet_directory_uri() . '/style.css', [ 'hello-elementor-theme-style' ], '1.0.0' );
		// Material Symbols is now self-hosted, no need to enqueue from Google Fonts
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_scripts' );

if ( ! function_exists( 'hello_elementor_add_description_meta_tag' ) ) {
	/**
	 * Add description meta tag with excerpt text.
	 *
	 * @return void
	 */
	function hello_elementor_add_description_meta_tag() {
		if ( ! apply_filters( 'hello_elementor_description_meta_tag', true ) ) {
			return;
		}

		if ( ! is_singular() ) {
			return;
		}

		$post = get_queried_object();
		if ( empty( $post->post_excerpt ) ) {
			return;
		}

		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $post->post_excerpt ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );

// Settings page
require get_template_directory() . '/includes/settings-functions.php';

// Header & footer styling option, inside Elementor
require get_template_directory() . '/includes/elementor-functions.php';

// Category Filters Admin - Load in both admin and frontend
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/includes/admin-category-filters.php';
	require get_template_directory() . '/includes/admin-category-display-attributes.php';
}

if ( ! function_exists( 'hello_elementor_customizer' ) ) {
	// Customizer controls
	function hello_elementor_customizer() {
		if ( ! is_customize_preview() ) {
			return;
		}

		if ( ! hello_elementor_display_header_footer() ) {
			return;
		}

		require get_template_directory() . '/includes/customizer-functions.php';
	}
}
add_action( 'init', 'hello_elementor_customizer' );

if ( ! function_exists( 'hello_elementor_check_hide_title' ) ) {
	/**
	 * Check whether to display the page title.
	 *
	 * @param bool $val default value.
	 *
	 * @return bool
	 */
	function hello_elementor_check_hide_title( $val ) {
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			$current_doc = Elementor\Plugin::instance()->documents->get( get_the_ID() );
			if ( $current_doc && 'yes' === $current_doc->get_settings( 'hide_title' ) ) {
				$val = false;
			}
		}
		return $val;
	}
}
add_filter( 'hello_elementor_page_title', 'hello_elementor_check_hide_title' );

/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

require HELLO_THEME_PATH . '/theme.php';

// Load admin color fields
if ( is_admin() && file_exists( HELLO_THEME_PATH . '/includes/admin-color-fields.php' ) ) {
	require HELLO_THEME_PATH . '/includes/admin-color-fields.php';
}

HelloTheme\Theme::instance();

add_filter( 'woocommerce_currency_symbol', 'custom_svg_currency_symbol', 10, 2 );
function custom_svg_currency_symbol( $currency_symbol, $currency ) {

    // واحد دلخواه—در صورت نیاز IRR یا IRT را وارد کنید
	// بررسی گسترده‌تر برای شامل شدن کدهای مختلف (مثل TOMAN که برخی افزونه‌ها اضافه می‌کنند)
	if ( in_array( $currency, array( 'IRT', 'IRR', 'TOMAN', 'PRT' ), true ) ) {

        $currency_symbol = '
		<span class="toman-icon">
		<svg xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg" style="width: 24px;height: 24px;fill: currentColor;" width="16" height="16" viewBox="0 0 14 14">
        <path fill-rule="evenodd" d="M3.057 1.742L3.821 1l.78.75-.776.741-.768-.749zm3.23 2.48c0 .622-.16 1.111-.478 1.467-.201.221-.462.39-.783.505a3.251 3.251 0 01-1.083.163h-.555c-.421 0-.801-.074-1.139-.223a2.045 2.045 0 01-.9-.738A2.238 2.238 0 011 4.148c0-.059.001-.117.004-.176.03-.55.204-1.158.525-1.827l1.095.484c-.257.532-.397 1-.419 1.403-.002.04-.004.08-.004.12 0 .252.055.458.166.618a.887.887 0 00.5.354c.085.028.178.048.278.06.079.01.16.014.243.014h.555c.458 0 .769-.081.933-.244.14-.139.21-.383.21-.731V2.02h1.2v2.202zm5.433 3.184l-.72-.7.709-.706.735.707-.724.7zm-2.856.308c.542 0 .973.19 1.293.569.297.346.445.777.445 1.293v.364h.18v-.004h.41c.221 0 .377-.028.467-.084.093-.055.14-.14.14-.258v-.069c.004-.243.017-1.044 0-1.115L13 8.05v1.574a1.4 1.4 0 01-.287.863c-.306.405-.804.607-1.495.607h-.627c-.061.733-.434 1.257-1.117 1.573-.267.122-.58.21-.937.265a5.845 5.845 0 01-.914.067v-1.159c.612 0 1.072-.082 1.38-.247.25-.132.376-.298.376-.499h-.515c-.436 0-.807-.113-1.113-.339-.367-.273-.55-.667-.55-1.18 0-.488.122-.901.367-1.24.296-.415.728-.622 1.296-.622zm.533 2.226v-.364c0-.217-.048-.389-.143-.516a.464.464 0 00-.39-.187.478.478 0 00-.396.187.705.705 0 00-.136.449.65.65 0 00.003.067c.008.125.066.22.177.283.093.054.21.08.352.08h.533zM9.5 6.707l.72.7.724-.7L10.209 6l-.709.707zm-6.694 4.888h.03c.433-.01.745-.106.937-.29.024.012.065.035.12.068l.074.039.081.042c.135.073.261.133.379.18.345.146.67.22.977.22a1.216 1.216 0 00.87-.34c.3-.285.449-.714.449-1.286a2.19 2.19 0 00-.335-1.145c-.299-.457-.732-.685-1.3-.685-.502 0-.916.192-1.242.575-.113.132-.21.284-.294.456-.032.062-.06.125-.084.191a.504.504 0 00-.03.078 1.67 1.67 0 00-.022.06c-.103.309-.171.485-.205.53-.072.09-.214.14-.427.147-.123-.005-.209-.03-.256-.076-.057-.054-.085-.153-.085-.297V7l-1.201-.5v3.562c0 .261.048.496.143.703.071.158.168.296.29.413.123.118.266.211.43.28.198.084.42.13.665.136v.001h.036zm2.752-1.014a.778.778 0 00.044-.353.868.868 0 00-.165-.47c-.1-.134-.217-.201-.35-.201-.18 0-.33.103-.447.31-.042.071-.80.158-.114.262a2.434 2.434 0 00-.04.12l-.015.053-.015.046c.142.118.323.216.544.293.18.062.325.092.433.092.044 0 .086-.05.125-.152z" />
        </svg>
        </span>';

    }

    return $currency_symbol;
}

/**
 * Move currency symbol to the left of the price (e.g. 64,000,000 ﷼)
 * for better RTL visual alignment.
 */
add_filter( 'woocommerce_price_format', 'hello_elementor_price_format_rtl', 10, 2 );
function hello_elementor_price_format_rtl( $format, $currency_pos ) {
	// همیشه الگو را "عدد + سمبل" قرار می‌دهیم تا خواناتر شود.
	// %1$s = currency symbol, %2$s = price.
	return '%1$s %2$s';
}

/**
 * Ensure currency symbol is always displayed in price HTML for simple products
 */
add_filter( 'woocommerce_get_price_html', 'hello_elementor_ensure_currency_symbol', 10, 2 );
function hello_elementor_ensure_currency_symbol( $price, $product ) {
	if ( empty( $price ) ) {
		return $price;
	}

	// Only for simple products - ensure currency symbol
	if ( $product->is_type( 'simple' ) ) {
		// Check if currency symbol already exists in price HTML
		if ( strpos( $price, 'woocommerce-Price-currencySymbol' ) !== false || strpos( $price, 'toman-icon' ) !== false ) {
			return $price;
		}

		// If no currency symbol found, add it
		$currency_symbol = get_woocommerce_currency_symbol();
		if ( ! empty( $currency_symbol ) && strpos( $price, $currency_symbol ) === false ) {
			// Extract the price amount (number) from HTML
			preg_match( '/<span[^>]*class="[^"]*woocommerce-Price-amount[^"]*"[^>]*>([^<]+)<\/span>/', $price, $matches );
			if ( ! empty( $matches[1] ) ) {
				$price_amount = $matches[1];
				// Add currency symbol after the amount
				$price = str_replace( $matches[0], $matches[0] . ' ' . $currency_symbol, $price );
			} else {
				// Fallback: append currency symbol
				$price = $price . ' ' . $currency_symbol;
			}
		}
	}

	return $price;
}

/**
 * Remove "view cart" link text from add-to-cart messages on single product page.
 */
add_filter(
	'wc_add_to_cart_message_html',
	function ( $message, $products, $show_qty ) {
		if ( is_product() ) {
			// حذف لینک "مشاهده سبد خرید" (wc-forward) و نگه داشتن متن اصلی پیام
			$message = preg_replace( '#<a[^>]*class="[^"]*wc-forward[^"]*"[^>]*>.*?</a>#u', '', $message );
		}

		return $message;
	},
	10,
	3
);

/**
 * Custom product field: Warranty title for features section.
 */
add_action( 'woocommerce_product_options_general_product_data', function () {
	global $post;

	echo '<div class="options_group">';

	woocommerce_wp_text_input(
		array(
			'id'          => '_hello_warranty_title',
			'label'       => __( 'عنوان گارانتی (سکشن ویژگی‌ها)', 'hello-elementor' ),
			'placeholder' => __( 'مثلاً: گارانتی اصالت و سلامت فیزیکی', 'hello-elementor' ),
			'desc_tip'    => true,
			'description' => __( 'فقط عنوان کارت گارانتی در سکشن ویژگی‌ها از اینجا خوانده می‌شود. متن زیر آن ثابت می‌ماند.', 'hello-elementor' ),
		)
	);

	echo '</div>';
} );

add_action( 'woocommerce_process_product_meta', function ( $post_id ) {
	if ( isset( $_POST['_hello_warranty_title'] ) ) {
		$title = wp_kses_post( wp_unslash( $_POST['_hello_warranty_title'] ) );
		update_post_meta( $post_id, '_hello_warranty_title', $title );
	}
} );

// Remove default related products from tabs hook; we'll render custom related section instead.
add_action(
	'wp',
	function () {
		if ( is_product() ) {
			remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
		}
	},
	20
);

/**
 * AJAX: Load related products by price within same deepest category.
 */
function hello_elementor_get_deepest_product_cat_id( WC_Product $product ) {
	$terms = wp_get_post_terms( $product->get_id(), 'product_cat' );
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return 0;
	}

	$deepest     = null;
	$max_depth   = -1;
	foreach ( $terms as $term ) {
		$depth  = 0;
		$parent = $term->parent;
		while ( $parent ) {
			$depth++;
			$parent_term = get_term( $parent, 'product_cat' );
			if ( ! $parent_term || is_wp_error( $parent_term ) ) {
				break;
			}
			$parent = $parent_term->parent;
		}
		if ( $depth > $max_depth ) {
			$max_depth = $depth;
			$deepest   = $term;
		}
	}

	return $deepest ? (int) $deepest->term_id : (int) $terms[0]->term_id;
}

function hello_elementor_get_related_products_by_price( WC_Product $product ) {
	$product_id = $product->get_id();
	$cache_key  = 'hello_related_price_' . $product_id;

	$cached_ids = get_transient( $cache_key );
	if ( is_array( $cached_ids ) && ! empty( $cached_ids ) ) {
		return array_map( 'wc_get_product', $cached_ids );
	}

	$term_id = hello_elementor_get_deepest_product_cat_id( $product );
	if ( ! $term_id ) {
		return array();
	}

	$query = new WP_Query(
		array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'posts_per_page'      => -1,
			'fields'              => 'ids',
			'ignore_sticky_posts' => true,
			'tax_query'           => array(
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => $term_id,
				),
			),
			'meta_key'            => '_price',
			'orderby'             => 'meta_value_num',
			'order'               => 'ASC',
		)
	);

	if ( empty( $query->posts ) ) {
		return array();
	}

	$ids         = array_values( $query->posts );
	$current_id  = $product_id;
	$current_idx = array_search( $current_id, $ids, true );

	if ( false === $current_idx ) {
		// Ensure current product is in the list for positioning.
		$ids[] = $current_id;
		$ids   = array_unique( $ids );
		sort( $ids );
		$current_idx = array_search( $current_id, $ids, true );
	}

	$cheaper = array();
	$higher  = array();

	// Collect up to 2 cheaper.
	for ( $i = $current_idx - 1; $i >= 0 && count( $cheaper ) < 2; $i-- ) {
		$cheaper[] = $ids[ $i ];
	}
	$cheaper = array_reverse( $cheaper );

	// Collect up to 2 more expensive.
	for ( $i = $current_idx + 1; $i < count( $ids ) && count( $higher ) < 2; $i++ ) {
		$higher[] = $ids[ $i ];
	}

	// If not enough on one side, fill from the other side.
	if ( count( $cheaper ) < 2 ) {
		for ( $i = $current_idx + 1 + count( $higher ); $i < count( $ids ) && count( $cheaper ) < 2; $i++ ) {
			$cheaper[] = $ids[ $i ];
		}
	}

	if ( count( $higher ) < 2 ) {
		for ( $i = $current_idx - 1 - count( $cheaper ); $i >= 0 && count( $higher ) < 2; $i-- ) {
			$higher[] = $ids[ $i ];
		}
		$higher = array_reverse( $higher );
	}

	$final_ids = array_merge( array_slice( $cheaper, -2 ), array( $current_id ), array_slice( $higher, 0, 2 ) );
	$final_ids = array_values( array_unique( array_filter( $final_ids ) ) );

	set_transient( $cache_key, $final_ids, HOUR_IN_SECONDS * 12 );

	return array_map( 'wc_get_product', $final_ids );
}

function hello_elementor_ajax_load_related_by_price() {
	check_ajax_referer( 'hello_single_nonce', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id ) {
		wp_send_json_error();
	}

	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		wp_send_json_error();
	}

	$related_products = hello_elementor_get_related_products_by_price( $product );

	if ( empty( $related_products ) ) {
		wp_send_json_error();
	}

	ob_start();
	wc_get_template(
		'single-product/related-by-price.php',
		array(
			'products'        => $related_products,
			'current_product' => $product,
		)
	);
	$html = ob_get_clean();

	wp_send_json_success(
		array(
			'html' => $html,
		)
	);
}
add_action( 'wp_ajax_hello_load_related_by_price', 'hello_elementor_ajax_load_related_by_price' );
add_action( 'wp_ajax_nopriv_hello_load_related_by_price', 'hello_elementor_ajax_load_related_by_price' );
/**
 * جلوگیری از رندر بلوک‌های گوتنبرگ در تب توضیحات محصول
 * برای رفع خطای WP_Script_Modules::get_queue در محتوای محصولات.
 */
add_action( 'wp', function() {
	if ( is_product() ) {
		// وردپرس قبل از the_content → do_blocks را روی محتوای محصول اجرا می‌کند.
		// این خطا از همان‌جا می‌آید، بنابراین روی صفحهٔ محصول فقط do_blocks را برمی‌داریم.
		remove_filter( 'the_content', 'do_blocks', 9 );
	}
} );

// توجه: اعتبارسنجی افزودن به سبد خرید ووکامرس به‌صورت پیش‌فرض دست‌نخورده مانده است.

/**
 * Customize WooCommerce product tabs:
 * - Make "additional information" the first tab.
 * - Rename it to "ویژگی محصول".
 */
add_filter( 'woocommerce_product_tabs', function( $tabs ) {
	// Change titles (labels)
	if ( isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information']['title'] = __( 'ویژگی محصول', 'hello-elementor' );
	}

	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['title'] = __( 'توضیحات محصول', 'hello-elementor' );
	}

	if ( isset( $tabs['reviews'] ) ) {
		$tabs['reviews']['title'] = __( 'نظرات', 'hello-elementor' );
	}

	// Use custom renderer for "additional information" tab (grouped attributes).
	if ( isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information']['callback'] = 'hello_elementor_render_attribute_groups_tab';
	}

	// Reorder: additional_information first, then description, then reviews.
	$priority = 10;

	if ( isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information']['priority'] = $priority;
		$priority += 10;
	}

	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['priority'] = $priority;
		$priority += 10;
	}

	if ( isset( $tabs['reviews'] ) ) {
		$tabs['reviews']['priority'] = $priority;
	}

	return $tabs;
}, 20 );

/**
 * Attribute groups configuration for "ویژگی محصول" tab.
 *
 * اینجا گروه‌ها، آیکن هر گروه و لیست عنوان اتریبیوت‌هایی که زیرمجموعه آن هستند تعریف می‌شود.
 * می‌توانی از طریق فیلتر 'hello_elementor_attribute_groups' این آرایه را در چایلد تم یا پلاگین تغییر دهی.
 */
function hello_elementor_get_attribute_groups_config() {
	$groups = array(
		'country'        => array(
			'title'      => __( 'مشخصات برند', 'hello-elementor' ),
			'icon'       => 'public',
			'attributes' => array(
				'کشور سازنده',
				'کشور برند',
				'برند',
			),
		),
		'physical_specs' => array(
			'title'      => __( 'مشخصات فیزیکی', 'hello-elementor' ),
			'icon'       => 'monitor_weight',
			'attributes' => array(
				'وزن (کیلوگرم)',
				'ساختار بدنه',
			),
		),
		'appearance'     => array(
			'title'      => __( 'مشخصات ظاهری', 'hello-elementor' ),
			'icon'       => 'surgical',
			'attributes' => array(
				'جنس بدنه',
				'وزن (کیلوگرم)',
				'وزن',
				'جنس فریم',
				'نور پردازی بدنه',
				'گواهی های بدنه',
				'نحوه عملکرد دکمه',
			),
		),
		'smart_service'  => array(
			'title'      => __( 'سرویس هوشمند', 'hello-elementor' ),
			'icon'       => 'smart_display',
			'attributes' => array(
				'Universal Guide',
				'TV Plus',
			),
		),
		'lighting'       => array(
			'title'      => __( 'نورپردازی', 'hello-elementor' ),
			'icon'       => 'wb_twilight',
			'attributes' => array(
				'نورپردازی',
			),
		),
		'dimensions'     => array(
			'title'      => __( 'ابعاد', 'hello-elementor' ),
			'icon'       => 'straighten',
			'attributes' => array(
				'ابعاد بدون پایه (میلی متر)',
				'ابعاد',
				'ابعاد با پایه (میلی متر)',
				'ابعاد با پایه',
				'ابعاد بدون پایه',
				'ابعاد جعبه مانیتور',
				'وزن با پایه (کیلوگرم)',
				'وزن بدون پایه (کیلوگرم)',
			),
		),
		'weight_group'   => array(
			'title'      => __( 'وزن', 'hello-elementor' ),
			'icon'       => 'monitor_weight',
			'attributes' => array(
				'وزن (کیلوگرم)',
				'وزن با پایه (کیلوگرم)',
				'وزن بدون پایه (کیلوگرم)',
				'وزن با پایه',
				'وزن بدون پایه',
				'وزن هر ستلایت (تکه)',
			),
		),
		'processor'      => array(
			'title'      => __( 'پردازنده مرکزی ', 'hello-elementor' ),
			'icon'       => 'memory',
			'attributes' => array(
				'شرکت سازنده پردازنده',
				'سازنده پردازنده',
				'نام سری پردازنده',
				'پردازنده',
				'نسل پردازنده',
				'سری پردازنده',
				'مدل پردازنده',
				'فرکانس پایه',
				'سرعت پردازنده',
				'فرکانس افزایشی',
				'فرکانس پردازنده',
				'حافظه کش',
				'حافظه Cache',
				'تعداد هسته',
				'تعداد رشته',
				'فناوری ساخت پردازنده',
				'معماری ساخت',
				'مصرف برق پردازنده',
				'توضیح پردازنده',
				'ویژگی های پردارنده',
				'سایر توضیحات پردازنده مرکزی',
			),
		),
		'hardware'       => array(
			'title'      => __( 'سخت افزار', 'hello-elementor' ),
			'icon'       => 'memory_alt',
			'attributes' => array(
				'چیپست',
				'فرکانس پردازنده مرکزی',
				'مدل پردازنده گرافیکی',
				'تعداد هسته پردازنده مرکزی',
			),
		),
		'ram'            => array(
			'title'      => __( 'حافظه رم', 'hello-elementor' ),
			'icon'       => 'sd_card',
			'attributes' => array(
				'مقدار حافظه رم',
				'ظرفیت حافظه RAM',
				'رم',
				'ظرفيت حافظه RAM',
				'نوع رم',
				'نوع حافظه RAM',
				'باس رم',
				'تعداد اسلات رم',
				'قابلیت ارتقاء رم',
				'سایر توضیحات رم',
			),
		),
		'storage'        => array(
			'title'      => __( 'حافظه داخلی', 'hello-elementor' ),
			'icon'       => 'save',
			'attributes' => array(
				'نوع حافظه',
				'نوع حافظه داخلی',
				'ظرفیت SSD',
				'ظرفیت حافظه',
				'نوع اتصال SSD',
				'تعداد اسلات SSD',
				'قابلیت ارتقاء SSD',
				'ظرفیت HDD',
				'قابلیت ارتقاء HDD',
				'نسل حافظه',
				'مشخصات حافظه داخلی',
				'قابلیت اتصال کارت حافظه',
			),
		),
		'memory_ram_storage' => array(
			'title'      => __( 'حافظه داخلی و رم', 'hello-elementor' ),
			'icon'       => 'sd_storage',
			'attributes' => array(
				'مقدار حافظه رم',
				'مقدار حافظه داخلی',
				'اسلات کارت حافظه',
				'کارت حافظه جانبی',
			),
		),
		'gpu'            => array(
			'title'      => __( 'پردازنده گرافیکی ', 'hello-elementor' ),
			'icon'       => 'monitoring',
			'attributes' => array(
				'شرکت سازنده گرافیک',
				'سازنده پردازنده گرافيکی',
				'سازنده پردازنده گرافیکی',
				'نوع گرافیک',
				'نوع پردازنده گرافیکی',
				'مدل گرافیک',
				'مدل پردازنده گرافيکی',
				'حجم گرافیک',
				'حافظه گرافیکی',
				'حافظه اختصاصی',
				'رم گرافیک',
				'توان ماکسیموم گرافیک',
				'توان گرافیک',
				'رابط حافظه',
				'DirectX',
				'ماکس سوئیچ',
				'Optimus',
				'G-Sync',
			),
		),
		'display'        => array(
			'title'      => __( 'صفحه نمایش', 'hello-elementor' ),
			'icon'       => 'display_settings',
			'attributes' => array(
				'سایز صفحه نمایش (اینچ)',
				'اندازه صفحه نمايش',
				'رزولوشن',
				'دقت صفحه نمایش',
				'نرخ بروزرسانی تصویر',
				'روشنایی صفحه نمایش',
				'پنل صفحه نمایش',
				'نوع نمایش تصویر',
				'دیگر ویژگی های صفحه نمایش',
				'نسبت صفحه نمایش',
				'تراکم پیکسلی',
				'زاویه بازگشایی',
				'نسبت نمایشگر به بدنه',
				'محافظ صفحه نمایش',
				'پنل تصویر',
				'وضوح تصویر',
				'نسبت تصویر',
				'صفحه نمایش لمسی',
				'صفحه نمایش مات',
				'توضیحات صفحه نمایش',
			),
		),
		'display_specs'  => array(
			'title'      => __( 'مشخصات نمایشگر', 'hello-elementor' ),
			'icon'       => 'personal_video',
			'attributes' => array(
				'سایز صفحه نمایش (اینچ)',
				'بازه اندازه صفحه نمایش',
				'اندازه',
				'تعداد رنگ قابل نمايش',
				'ابعاد پنل نمایش',
				'تعداد پیکسل در هر اینچ',
				'نوع پنل',
				'رزولوشن',
				'وضوح تصویر',
				'نرخ بروزرسانی تصویر',
				'نرخ به روزرسانی تصویر',
				'زمان پاسخگویی',
				'نسبت تصویر',
				'sRGB',
				'Adobe RGB',
				'DCI-P3',
				'نوع سطح نمایشگر',
				'نوع صفحه نمایش اصلی',
				'شدت روشنایی',
				'نسبت کنتراست',
				'زاویه دید',
				'بازه نمایش رنگ',
				'صفحه نمایش لمسی',
				'ابعاد پنل نمایش (میلی متر)',
				'نوع Backlight',
				'تکنولوژی Flicker free',
				'گواهی های نمایشگر',
				'پشتیبانی از نمایشگر خارجی',
				'کنتراست',
				'HDR support',
				'QuickFit plus',
				'QuickFit',
				'Pixel pitch (میلیمتر)',
			),
		),
		'camera_back'    => array(
			'title'      => __( 'دوربین پشت', 'hello-elementor' ),
			'icon'       => 'photo_camera',
			'attributes' => array(
				'امکانات دیگر دوربین پشت',
				'وضوح فیلم برداری دوربین پشت',
				'تعداد دوربین پشت',
				'مشخصات دوربین واید',
				'مشخصات دوربین اولترا واید',
				'فاقد دوربین ماکرو',
				'کیفیت فیلمبرداری',
				'رزولوشن دوربین',
			),
		),
		'camera_front'   => array(
			'title'      => __( 'دوربین جلو', 'hello-elementor' ),
			'icon'       => 'face_retouching_natural',
			'attributes' => array(
				'کیفیت دوربین سلفی',
				'وضوح فیلم برداری دوربین سلفی',
				'تعداد دوربین سلفی',
				'مشخصات دیگر دوربین سلفی',
				'دوربین سلفی',
			),
		),
		'usage'          => array(
			'title'      => __( 'کلاس کاربری', 'hello-elementor' ),
			'icon'       => 'workspace_premium',
			'attributes' => array(
				'کاربری',
				'طبقه بندی',
			),
		),
		'connectivity'   => array(
			'title'      => __( 'ارتباطات', 'hello-elementor' ),
			'icon'       => 'wifi',
			'attributes' => array(
				'تعداد سیم کارت',
				'پشتیبانی از سیم کارت',
				'شبکه های ارتباطی',
				'نوع اتصال',
				'اتصالات بی سیم',
				'Bluetooth',
				'نسخه بلوتوث',
				'بلوتوث',
				'شبکه اینترنت',
				'NFC',
				'رادیو',
				'USB',
				'نسخه usb',
				'تعداد پورت Usb',
				'WLAN',
				'Wi-Fi',
				'رابط ها',
				'نوع وای فای',
				'توضیح شبکه Wi-Fi',
				'موقعیت شناسی',
			),
		),
		'battery'        => array(
			'title'      => __( 'باتری', 'hello-elementor' ),
			'icon'       => 'battery_full',
			'attributes' => array(
				'ظرفیت باطری',
				'ظرفیت باتری',
				'باتری',
				'قابلیت Wireless Charge',
				'قابلیت Fast Charge',
				'جنس باطری',
				'قابلیت شارژ معکوس',
				'ظرفیت و نوع',
				'نوع باتری',
				'میزان شارژ دهی',
				'شارژدهي باتری',
				'توان آداپتور',
				'توضیحات باتری',
				'کارکرد باتری',
				'باتری',
			),
		),
		'ports'          => array(
			'title'      => __( 'پورت‌ها', 'hello-elementor' ),
			'icon'       => 'cable',
			'attributes' => array(
				'Type-C',
				'پورت USB Type-C',
				'درگاه ارتباطی',
				'درگاه‌ ارتباطی',
				'USB 4.0',
				'USB 3.2',
				'پورت USB 3.2',
				'USB 3.0',
				'تعداد پورت USB 3.0',
				'USB 2.0',
				'تعداد پورت USB 2.0',
				'HDMI',
				'پورت HDMI',
				'Mini HDMI',
				'تعداد پورت HDMI',
				'VGA',
				'پورت VGA',
				'LAN',
				'پورت DVI',
				'توضیح پورت شبکه',
				'پورت شبکه Lan',
				'جک 3.5 میلیمتری',
				'جک 3.5 ميلی متری',
				'درگاه حافظه',
				'Kensington Lock',
                'پورت Usb Type A',
				'رابط ها',
			),
		),
		'monitor_ports'  => array(
			'title'      => __( 'پورت مانیتور', 'hello-elementor' ),
			'icon'       => 'settings_input_hdmi',
			'attributes' => array(
				'Display Port',
				'HDMI (v2.1)',
				'HDMI (v2.0)',
				'HDMI (v1.4)',
				'تعداد پورت HDMI',
				'VGA',
				'DVI',
				'USB 2.0',
				'USB 3.0',
				'USB 3.1',
				'USB 3.2',
				'جک 3.5 میلیمتری',
				'SPDIF out',
				'Type-C',
				'USB Hub',
				'Mini DisplayPort',
				'Kensington Lock',
				'LAN',
			),
		),
		'sensors'        => array(
			'title'      => __( 'سنسورها', 'hello-elementor' ),
			'icon'       => 'sensors',
			'attributes' => array(
				'حسگر اثر انگشت',
				'دیگر سنسور ها',
				'حسگر تشخیص چهره',
				'حس‌گرها',
				'سنسورها',
				'مکان یابی',
			),
		),
		'audio_system'   => array(
			'title'      => __( 'سیستم صوتی', 'hello-elementor' ),
			'icon'       => 'volume_up',
			'attributes' => array(
				'اسپیکر',
				'مشخصات اسپیکر',
				'تعداد اسپیکر',
				'نوع اسپیکر (بلندگو)',
				'توان خروجی اسپیکر',
				'توضیحات بلندگو',
				'بلندگو',
			),
		),
		'technical_specs' => array(
			'title'      => __( 'مشخصات فنی', 'hello-elementor' ),
			'icon'       => 'settings_suggest',
			'attributes' => array(
				'پخش صدای 360 درجه',
				'حساسیت',
				'منبع انرژی',
				'مشخصات فنی',
				'توان خروجی صدا',
				'توان ورودی',
				'تعداد اجزاء ساب ووفر',
				'ابعاد ساب‌ووفر',
				'توان خروجی',
				'نوع درایور',
				'قابلیت تنظیم ارتفاع',
				'نسبت سیگنال به نویز',
				'فرکانس پاسخگویی',
				'قابلیت کنترل صدا',
				'Bluetooth',
				'نوع اتصال به اسپیکر',
				'قابلیت اتصال چند اسپیکر باهم TWS',
				'کارائوکه',
				'گواهی های دستگاه',
				'سیستم های قابل پشتیبانی',
				'فرکانس افقی',
				'فرکانس عمودی',
				'نرخ به روز رسانی تصویر در کنسول PS4',
				'نرخ به روز رسانی تصویر در کنسول PS5',
				'برخی نرم افزارهای نصب شده',
				'برخی نرم افزار های نصب شده',
				'ساير مشخصات',
				'فرکانس پاسخ‌گويی اسپيکر',
			),
		),
		'battery_specs'  => array(
			'title'      => __( 'مشخصات باتری', 'hello-elementor' ),
			'icon'       => 'battery_std',
			'attributes' => array(
				'زمان شارژ شدن',
				'نحوه شارژ شدن',
				'منبع تغذیه',
			),
		),
		'features'       => array(
			'title'      => __( 'امکانات', 'hello-elementor' ),
			'icon'       => 'widgets',
			'attributes' => array(
				'نور صفحه کلید',
                'امکانات و قابلیت‌ها',
				'قابلیت های اسپیکر',
				'امکانات',
				'قابلیت دستگاه',
				'نوع نمایش نور کیبورد',
				'صفحه کلید اعداد',
				'تاچ پد چند لمسی',
				'نمایشگر تاچ پد',
				'وب کم',
				'تعداد فن',
				'ویژگی های خاص اسپیکر',
				'Keystone',
				'درایو نوری',
			),
		),
		'video_features' => array(
			'title'      => __( 'ویژگی های ویدئویی', 'hello-elementor' ),
			'icon'       => 'movie_filter',
			'attributes' => array(
				'Trace free technology',
				'Gamma adjustment',
				'ProArt Chroma Tune',
				'ProArt Palette',
				'ProArt Preset',
				'Color Accuracy',
				'Game Plus',
				'Low blue light',
				'Shadow Boost',
				'Display widget',
				'Extreme low motion blur',
				'HDCP support',
				'VRR Technology',
				'QuickFit',
				'SPLENDID Technology',
				'Eye Care+ Technology',
				'Motion Sync',
				'Dark Boost',
				'تکنولوژی PIP/PBP',
				'KVM Switch',
				'ROG A.I. Assistant Technology',
				'Aspect Control',
				'Game Visual',
				'GameFast Input technology',
				'HDR Mode',
				'Multiple HDR Mode',
			),
		),
		'power_usage'    => array(
			'title'      => __( 'میزان مصرف برق', 'hello-elementor' ),
			'icon'       => 'bolt',
			'attributes' => array(
				'میزان مصرف برق در حالت روشن',
				'میزان مصرف برق در حالت خاموش',
				'میزان مصرف برق در حالت ذخیره انرژی',
			),
		),
		'mechanical'     => array(
			'title'      => __( 'طراحی مکانیکی', 'hello-elementor' ),
			'icon'       => 'construction',
			'attributes' => array(
				'تغییر اندازه عمودی',
				'تغییر زاویه بالا و پایین (Tilt)',
				'تغییر زاویه چرخشی (Swivel)',
				'چرخش ساعت گرد (Pivot)',
				'قابلیت نصب بر روی دیوار',
				'نوع نورپردازی',
			),
		),
		'pen'            => array(
			'title'      => __( 'قلم', 'hello-elementor' ),
			'icon'       => 'stylus_note',
			'attributes' => array(
				'ویژگی های قلم',
			),
		),
		'os'             => array(
			'title'      => __( 'سیستم عامل', 'hello-elementor' ),
			'icon'       => 'terminal',
			'attributes' => array(
				'سیستم عامل',
				'نسخه OS',
				'نسخه سیستم عامل',
			),
		),
		'inbox'          => array(
			'title'      => __( 'اقلام همراه', 'hello-elementor' ),
			'icon'       => 'inventory_2',
			'attributes' => array(
				'رنگ',
				'محتویات جعبه',
				'اقلام همراه',
				'سایر توضیحات',
				'اقلام همراه بلندگو',
			),
		),
		'warranty'       => array(
			'title'      => __( 'گارانتی', 'hello-elementor' ),
			'icon'       => 'verified_user',
			'attributes' => array(
				'گارانتی',
			),
		),
		// رنگ به‌صورت پیش‌فرض زیر اقلام همراه نمایش داده می‌شود.
	);

	/**
	 * فیلتر برای سفارشی‌سازی/افزودن گروه‌ها.
	 *
	 * @param array $groups
	 */
	return apply_filters( 'hello_elementor_attribute_groups', $groups );
}

/**
 * Custom renderer for "ویژگی محصول" tab with grouped attributes and icons.
 *
 * این تابع به جای خروجی پیش‌فرض ووکامرس، اتریبیوت‌های محصول را خوانده و
 * بر اساس نام عنوان (label) آن‌ها را در گروه‌های مشخص‌شده نمایش می‌دهد.
 */
function hello_elementor_render_attribute_groups_tab() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$attributes = $product->get_attributes();

	if ( empty( $attributes ) ) {
		echo '<p class="woocommerce-info">' . esc_html__( 'هیچ ویژگی‌ای برای این محصول ثبت نشده است.', 'hello-elementor' ) . '</p>';
		return;
	}

	// فلت کردن اتریبیوت‌ها: [label => value]
	$flat_attributes = array();

	foreach ( $attributes as $attribute ) {
		if ( ! $attribute instanceof WC_Product_Attribute ) {
			continue;
		}

		$label = wc_attribute_label( $attribute->get_name(), $product );
		if ( '' === trim( $label ) ) {
			continue;
		}

		// مقدارها: برای اتریبیوت دستی، get_options() یک آرایه از استرینگ‌ها است.
		$options = $attribute->get_options();
		if ( empty( $options ) ) {
			continue;
		}

		// اگر taxonomy نبود، همان مقدار خام را نمایش بده؛ اگر taxonomy بود، نام ترم‌ها را بیاور.
		if ( $attribute->is_taxonomy() ) {
			$terms = array();
			foreach ( $options as $term_id ) {
				$term = get_term( $term_id );
				if ( $term && ! is_wp_error( $term ) ) {
					$terms[] = $term->name;
				}
			}
			if ( empty( $terms ) ) {
				continue;
			}
			$value = implode( '، ', $terms );
		} else {
			$value = implode( '، ', $options );
		}

		$flat_attributes[ $label ] = $value;
	}

	if ( empty( $flat_attributes ) ) {
		echo '<p class="woocommerce-info">' . esc_html__( 'هیچ ویژگی‌ای برای این محصول ثبت نشده است.', 'hello-elementor' ) . '</p>';
		return;
	}

	$groups_config = hello_elementor_get_attribute_groups_config();

	echo '<div class="product-specs-groups">';

	// ابتدا گروه‌های تعریف‌شده را نمایش بده.
	foreach ( $groups_config as $group_key => $group ) {
		if ( empty( $group['attributes'] ) || ! is_array( $group['attributes'] ) ) {
			continue;
		}

		$group_items = array();

		foreach ( $group['attributes'] as $attr_label ) {
			if ( isset( $flat_attributes[ $attr_label ] ) ) {
				$group_items[ $attr_label ] = $flat_attributes[ $attr_label ];
				unset( $flat_attributes[ $attr_label ] );
			}
		}

		if ( empty( $group_items ) ) {
			continue;
		}

		$group_title = isset( $group['title'] ) ? $group['title'] : '';
		$icon_name   = isset( $group['icon'] ) ? $group['icon'] : 'widgets';

		echo '<section class="product-spec-group">';
		echo '<div class="product-spec-group-header">';
		
		// Custom SVG for inbox (اقلام همراه)
		if ( $group_key === 'inbox' ) {
			echo '<span class="product-spec-group-icon product-spec-group-icon-svg" aria-hidden="true">';
			echo '<svg xmlns="http://www.w3.org/2000/svg" height="48px" viewBox="0 -960 960 960" width="48px" fill="currentColor"><path d="M220-80q-24 0-42-18t-18-42v-520q0-24 18-42t42-18h110v-10q0-63 43.5-106.5T480-880q63 0 106.5 43.5T630-730v10h110q24 0 42 18t18 42v520q0 24-18 42t-42 18H220Zm0-60h520v-520H630v90q0 12.75-8.68 21.37-8.67 8.63-21.5 8.63-12.82 0-21.32-8.63-8.5-8.62-8.5-21.37v-90H390v90q0 12.75-8.68 21.37-8.67 8.63-21.5 8.63-12.82 0-21.32-8.63-8.5-8.62-8.5-21.37v-90H220v520Zm170-580h180v-10q0-38-26-64t-64-26q-38 0-64 26t-26 64v10ZM220-140v-520 520Z"/></svg>';
			echo '</span>';
		} else {
			// Material Symbols for other groups
			echo '<span class="material-symbols-outlined product-spec-group-icon" aria-hidden="true">' . esc_attr( $icon_name ) . '</span>';
		}
		
		echo '<h3 class="product-spec-group-title">' . esc_html( $group_title ) . '</h3>';
		echo '</div>';

		echo '<div class="product-spec-group-body">';
		foreach ( $group_items as $label => $value ) {
			echo '<div class="product-spec-row">';
			echo '<div class="product-spec-label">' . esc_html( $label ) . '</div>';
			echo '<div class="product-spec-value">' . hello_elementor_format_attribute_value( $value ) . '</div>';
			echo '</div>';
		}
		echo '</div>';
		echo '</section>';
	}

	// اگر اتریبیوتی باقی مانده، به‌صورت یک گروه "سایر ویژگی‌ها" نمایش بده.
	if ( ! empty( $flat_attributes ) ) {
		echo '<section class="product-spec-group product-spec-group--others">';
		echo '<div class="product-spec-group-header">';
		echo '<span class="material-symbols-outlined product-spec-group-icon" aria-hidden="true">tune</span>';
		echo '<h3 class="product-spec-group-title">' . esc_html__( 'سایر ویژگی‌ها', 'hello-elementor' ) . '</h3>';
		echo '</div>';

		echo '<div class="product-spec-group-body">';
		foreach ( $flat_attributes as $label => $value ) {
			echo '<div class="product-spec-row">';
			echo '<div class="product-spec-label">' . esc_html( $label ) . '</div>';
			echo '<div class="product-spec-value">' . hello_elementor_format_attribute_value( $value ) . '</div>';
			echo '</div>';
		}
		echo '</div>';
		echo '</section>';
	}

	echo '</div>'; // .product-specs-groups
}

/**
 * Format attribute values, converting "دارد/ندارد" to pills with icons.
 *
 * @param string $raw_value Raw attribute value.
 * @return string HTML-safe output.
 */
function hello_elementor_format_attribute_value( $raw_value ) {
	$value = trim( wp_strip_all_tags( (string) $raw_value ) );
	$normalized = mb_strtolower( $value );

	$has_available  = in_array( $normalized, array( 'دارد', 'yes', '✓', 'true', '1' ), true );
	$has_unavailable = in_array( $normalized, array( 'ندارد', 'no', '✗', 'false', '0' ), true );

	if ( $has_available ) {
		return sprintf(
			'<span class="spec-value-pill is-available"><span class="material-symbols-outlined" aria-hidden="true">check_circle</span>%s</span>',
			esc_html__( 'دارد', 'hello-elementor' )
		);
	}

	if ( $has_unavailable ) {
		return sprintf(
			'<span class="spec-value-pill is-unavailable"><span class="material-symbols-outlined" aria-hidden="true">cancel</span>%s</span>',
			esc_html__( 'ندارد', 'hello-elementor' )
		);
	}

	return esc_html( $value );
}


require HELLO_THEME_PATH . '/includes/features-button.php';

/**
 * Add 'Windows and Software' selection section
 */
add_action( 'woocommerce_single_product_summary', 'hello_elementor_add_service_selection', 20 );

function hello_elementor_add_service_selection() {
	global $product;
	
	// فقط برای محصولاتی که در دسته‌بندی با ID 47 هستند نمایش بده
	$target_category_id = 47;
	$product_categories = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'ids' ) );
	
	// بررسی اینکه آیا محصول در دسته‌بندی 47 است یا نه
	$is_in_target_category = false;
	if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) {
		$is_in_target_category = in_array( $target_category_id, $product_categories, true );
	}
	
	// اگر محصول در دسته‌بندی 47 نبود، چیزی نمایش نده
	if ( ! $is_in_target_category ) {
		return;
	}
	
	?>
	<div class="service-selection-container">
		<div class="service-selection-header">
			<span class="service-header-title"><?php esc_html_e( 'ویندوز و نرم افزارها', 'hello-elementor' ); ?></span>
			<span class="material-symbols-outlined service-header-icon">settings</span>
		</div>
		
		<div class="service-selection-box" id="service-selection-trigger">
			<div class="service-selection-content">
				<div class="service-status-title"><?php esc_html_e( 'بدون گزینه انتخاب شده', 'hello-elementor' ); ?></div>
				<div class="service-status-desc"><?php esc_html_e( 'تاکنون هیچ سرویسی از جمله ویندوز، نرم‌افزار و... به سبد خرید خود اضافه نکرده اید.', 'hello-elementor' ); ?></div>
			</div>
			<div class="service-action">
				<button type="button" class="service-add-btn">
					<?php esc_html_e( 'افزودن', 'hello-elementor' ); ?>
					<span class="material-symbols-outlined">chevron_left</span>
				</button>
			</div>
		</div>
	</div>

	<style>
		.service-selection-container {
			margin-bottom: 0px;
			margin-top: 12px;
		}
		.service-selection-header {
			display: flex;
			align-items: center;
			justify-content: flex-end; /* Align to right for RTL */
			flex-direction: row-reverse;
			gap: 8px;
			margin-bottom: 8px;
			color: var(--text-primary, #333);
		}
		.service-header-title {
			font-weight: 500;
			font-size: 16px;
			color: var(--text-primary, #1A1A1A);
		}
		.service-header-icon {
			font-size: 20px;
			color: var(--primary-color, #13369D);
		}
		.service-selection-box {
			border: 1px solid var(--primary-color, #13369D);
			border-radius: 12px;
			padding: 16px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			cursor: pointer;
			transition: all 0.2s ease;
			background-color: rgba(19, 54, 157, 0.05);
		}
		.service-selection-box:hover {
			border-color: var(--primary-color, #13369D);
			box-shadow: 0 2px 8px rgba(19, 54, 157, 0.15);
			background-color: rgba(19, 54, 157, 0.08);
		}
		.service-selection-content {
			flex: 1;
			text-align: right;
		}
		.service-status-title {
			font-weight: 500;
			font-size: 14px;
			color: var(--text-primary, #333);
			margin-bottom: 4px;
		}
		.service-status-desc {
			font-size: 12px;
			color: var(--text-secondary, #6b7280);
			line-height: 1.5;
		}
		.service-add-btn {
			display: flex;
			align-items: center;
			gap: 4px;
			color: var(--primary-color, #007bff);
			font-weight: 500;
			font-size: 14px;
			background: none;
			border: none;
			cursor: pointer;
			padding: 0;
		}
		.service-add-btn .material-symbols-outlined {
			font-size: 20px;
		}
	</style>
	<?php
}


require HELLO_THEME_PATH . '/includes/service-modal.php';


/**
 * @param array $cart_item Cart item.
 * @return array<int, array{name: string, price: int}>
 */
function hello_elementor_get_cart_item_services( $cart_item ) {
	if ( ! isset( $cart_item['selected_services'] ) || ! is_array( $cart_item['selected_services'] ) ) {
		return array();
	}

	$services = array();

	foreach ( $cart_item['selected_services'] as $service ) {
		if ( empty( $service['name'] ) ) {
			continue;
		}

		$services[] = array(
			'name'  => (string) $service['name'],
			'price' => isset( $service['price'] ) ? (int) $service['price'] : 0,
		);
	}

	return $services;
}

/**
 * Add selected services to cart item data
 */
add_filter( 'woocommerce_add_cart_item_data', 'hello_elementor_add_services_to_cart_item', 10, 3 );
function hello_elementor_add_services_to_cart_item( $cart_item_data, $product_id, $variation_id ) {
	if ( isset( $_POST['selected_services'] ) && ! empty( $_POST['selected_services'] ) ) {
		$services = json_decode( stripslashes( $_POST['selected_services'] ), true );
		if ( is_array( $services ) && ! empty( $services ) ) {
			$cart_item_data['selected_services'] = $services;
		}
	}
	return $cart_item_data;
}

/**
 * Add service prices to cart item price
 */
add_action( 'woocommerce_before_calculate_totals', 'hello_elementor_add_services_price_to_cart' );
function hello_elementor_add_services_price_to_cart( $cart ) {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
		return;
	}

	if ( did_action( 'woocommerce_before_calculate_totals' ) >= 2 ) {
		return;
	}

	foreach ( $cart->get_cart() as $cart_item ) {
		if ( isset( $cart_item['selected_services'] ) && is_array( $cart_item['selected_services'] ) ) {
			$services_total = 0;
			foreach ( $cart_item['selected_services'] as $service ) {
				if ( isset( $service['price'] ) ) {
					$services_total += (float) $service['price'];
				}
			}
			
			if ( $services_total > 0 ) {
				$original_price = (float) $cart_item['data']->get_price();
				$new_price = $original_price + $services_total;
				$cart_item['data']->set_price( $new_price );
			}
		}
	}
}

/**
 * Display selected services in cart
 */
add_filter( 'woocommerce_get_item_data', 'hello_elementor_display_services_in_cart', 10, 2 );
function hello_elementor_display_services_in_cart( $item_data, $cart_item ) {
	if ( isset( $cart_item['selected_services'] ) && is_array( $cart_item['selected_services'] ) ) {
		$item_data[] = array(
			'key'   => 'سرویس‌های انتخابی',
			'value' => '',
		);
		
		foreach ( $cart_item['selected_services'] as $service ) {
			if ( isset( $service['name'] ) && isset( $service['price'] ) ) {
				$formatted_price = number_format( $service['price'] ) . ' تومان';
				$item_data[] = array(
					'key'   => '',
					'value' => '• ' . $service['name'] . ' (+' . $formatted_price . ')',
				);
			}
		}
	}
	return $item_data;
}

/**
 * Save services to order item meta
 */
add_action( 'woocommerce_checkout_create_order_line_item', 'hello_elementor_save_services_to_order_item', 10, 4 );
function hello_elementor_save_services_to_order_item( $item, $cart_item_key, $values, $order ) {
	if ( isset( $values['selected_services'] ) && is_array( $values['selected_services'] ) ) {
		$item->add_meta_data( 'سرویس‌های انتخابی', $values['selected_services'], true );
	}
}


// warranty
// افزودن فیلد گارانتی به صفحه ویرایش محصول
function add_warranty_custom_field() {
    global $post;

    // بررسی اینکه نوع نوشته، محصول است
    if ('product' === $post->post_type) {
        $warranty = get_post_meta($post->ID, '_warranty', true); // واکشی مقدار قبلی
        ?>
        <div class="options_group">
            <p class="form-field">
                <label for="warranty_field">گارانتی</label>
                <input type="text" id="warranty_field" name="warranty_field" value="<?php echo esc_attr($warranty); ?>" placeholder="مثال: 12 ماه">
                <span class="description">مدت زمان گارانتی محصول را وارد کنید.</span>
            </p>
        </div> 
        <?php
    }
}
add_action('woocommerce_product_options_general_product_data', 'add_warranty_custom_field');

// ذخیره مقدار فیلد گارانتی
function save_warranty_custom_field($post_id) {
    $warranty = isset($_POST['warranty_field']) ? sanitize_text_field($_POST['warranty_field']) : '';

    // ذخیره مقدار در متای '_warranty'
    update_post_meta($post_id, '_warranty', $warranty);
}
add_action('woocommerce_process_product_meta', 'save_warranty_custom_field');


// warranty showing
// شورتکد برای نمایش مقدار گارانتی
function display_warranty_custom_field() {
    global $post;

    // دریافت مقدار گارانتی از متای محصول
    $warranty = get_post_meta($post->ID, '_warranty', true);

    // اگر مقدار گارانتی موجود بود، آن را نمایش می‌دهیم
    if (!empty($warranty)) {
        return '<div class="product-warranty"><span class="warranty-title">گارانتی</span><span class="warranty"> '. esc_html($warranty) .'</span></div>';
    } else {
        return ''; // اگر گارانتی موجود نیست، هیچ چیزی نمایش داده نمی‌شود
    }
}
add_shortcode('product_warranty', 'display_warranty_custom_field');


function custom_change_cart_button_color_from_variations_shortcode() {
    global $product;

    // بررسی اینکه آیا محصول متغیر است یا نه
    if ($product->is_type('variable')) {
        $colors = array();
        
        // دریافت ویژگی رنگ از متغیرهای موجود
        foreach ($product->get_available_variations() as $variation) {
            // بررسی موجود بودن متغیر
            if ($variation['is_in_stock'] && isset($variation['attributes']['attribute_pa_switch-color'])) {
                $color = $variation['attributes']['attribute_pa_switch-color'];
                $term = get_term_by('slug', $color, 'pa_switch-color');
                if ($term) {
                    $color_hex = get_term_meta($term->term_id, 'color', true);
                    if ($color_hex) {
                        $colors[$color] = $color_hex;
                    }
                }
            }
        }

        // اگر رنگ‌های موجود وجود دارند، آنها را نمایش بده
        if (!empty($colors)) {
            ob_start();
            ?>
            <div class="color-selector-wrapper">
                <span class="color-label">رنگ: </span>
                <div class="color-selector">
                    <?php 
                    $first_color = true;
                    foreach ($colors as $color_slug => $color_hex): 
                    ?>
                        <button class="color-button <?php echo $first_color ? 'selected' : ''; ?>" 
                                data-color="<?php echo esc_attr($color_hex); ?>" 
                                data-color-name="<?php echo esc_attr($color_slug); ?>" 
                                style="background-color: <?php echo esc_attr($color_hex); ?>;" 
                                title="<?php echo esc_attr($color_slug); ?>">
                        </button>
                    <?php 
                        $first_color = false;
                    endforeach; 
                    ?>
                </div>
            </div>

            <script>
                jQuery(document).ready(function($) {
                    // انتخاب اولین رنگ و اعمال به دکمه سبد خرید
                    var firstColor = $('.color-button').first().data('color');
                    var firstColorName = $('.color-button').first().data('color-name');

                    $('select#pa_switch-color').val(firstColorName).change();

                    // تغییر رنگ دکمه سبد خرید بر اساس انتخاب رنگ و افزودن حاشیه به دکمه فعال
                    $('.color-button').on('click', function() {
                        var color = $(this).data('color');
                        var colorName = $(this).data('color-name');

                        // تغییر متغیر رنگ محصول در فرم انتخاب
                        $('select#pa_switch-color').val(colorName).change();

                        // افزودن حاشیه به دکمه فعال
                        $('.color-button').removeClass('selected');
                        $(this).addClass('selected');
                    });
                });
            </script>

            <style>
                .color-selector-wrapper {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    margin: 20px 0;
                }
                .color-label {
                    font-size: 16px;
                    font-weight: bold;
                    color: #333;
                }
                .color-selector {
                    display: flex;
                    gap: 15px;
                }
                .color-button {
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    border: 2px solid #fff;
                    cursor: pointer;
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                }
                .color-button.selected {
                    border: 2px solid #333;
                    box-shadow: 0 0 8px rgba(0, 0, 0, 0.3);
                }
                .color-button:hover {
                    transform: scale(1.2);
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
                }
                .color-button:focus {
                    outline: none;
                }
            </style>
            <?php
            return ob_get_clean();
        }
    }
}
add_shortcode('change_cart_button_color_from_variations', 'custom_change_cart_button_color_from_variations_shortcode');



// اضافه کردن اکشن های AJAX برای جستجوی زنده
add_action('wp_ajax_product_live_search', 'product_live_search_callback');
add_action('wp_ajax_nopriv_product_live_search', 'product_live_search_callback');

/**
 * ویژگی‌های نمایش‌داده‌شده در dropdown جستجوی زنده.
 *
 * @return string[]
 */
function hello_elementor_live_search_attribute_keys() {
	return array( 'device-storage', 'ram-storage', 'geraphic-detail', 'cpu-series' );
}

/**
 * آیا محصول برای نمایش در جستجوی زنده «موجود + دارای قیمت» است؟
 *
 * @param WC_Product $product محصول.
 * @return bool
 */
function hello_elementor_live_search_product_is_purchasable( $product ) {
	if ( ! is_object( $product ) || ! method_exists( $product, 'is_in_stock' ) ) {
		return false;
	}

	return $product->is_in_stock() && (float) $product->get_price() > 0;
}

/**
 * اولویت نمایش در dropdown (هم‌راستا با آرشیو فروشگاه).
 *
 * @param WC_Product $product محصول.
 * @return int 0=موجود+قیمت، 1=موجود بدون قیمت، 2=ناموجود.
 */
function hello_elementor_live_search_product_priority( $product ) {
	if ( hello_elementor_live_search_product_is_purchasable( $product ) ) {
		return 0;
	}

	if ( $product->is_in_stock() ) {
		return 1;
	}

	return 2;
}

/**
 * تبدیل محصول به آیتم JSON جستجوی زنده.
 *
 * @param WC_Product $product محصول.
 * @return array|null
 */
function hello_elementor_live_search_format_product( $product ) {
	if ( ! $product || ! $product->is_visible() ) {
		return null;
	}

	$desired_attributes = hello_elementor_live_search_attribute_keys();
	$attributes         = array();

	foreach ( $desired_attributes as $clean_name ) {
		$value = $product->get_attribute( $clean_name );
		if ( is_string( $value ) && '' !== trim( $value ) ) {
			$attributes[ $clean_name ] = trim( $value );
		}
	}

	$has_price = (float) $product->get_price() > 0;
	$image_id  = $product->get_image_id();
	$image_url = $image_id
		? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' )
		: wc_placeholder_img_src( 'woocommerce_thumbnail' );

	return array(
		'id'           => $product->get_id(),
		'title'        => $product->get_name(),
		'price'        => $product->get_price_html(),
		'url'          => $product->get_permalink(),
		'attributes'   => $attributes,
		'has_price'    => $has_price,
		'is_available' => hello_elementor_live_search_product_is_purchasable( $product ),
		'priority'     => hello_elementor_live_search_product_priority( $product ),
		'image_url'    => $image_url ? $image_url : wc_placeholder_img_src( 'woocommerce_thumbnail' ),
	);
}

/**
 * جستجوی سبک محصولات موجود+قیمت‌دار (جدول lookup ووکامرس).
 *
 * @param string $search_query عبارت جستجو.
 * @param int    $limit        حداکثر نتیجه.
 * @return int[]
 */
function hello_elementor_live_search_query_purchasable_ids( $search_query, $limit ) {
	global $wpdb;

	$search_query = trim( (string) $search_query );
	if ( strlen( $search_query ) < 2 || $limit < 1 ) {
		return array();
	}

	$like = '%' . $wpdb->esc_like( $search_query ) . '%';

	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
	$sql = $wpdb->prepare(
		"SELECT DISTINCT posts.ID
		FROM {$wpdb->posts} posts
		INNER JOIN {$wpdb->wc_product_meta_lookup} lookup ON posts.ID = lookup.product_id
		WHERE posts.post_type = 'product'
		AND posts.post_status = 'publish'
		AND lookup.stock_status = 'instock'
		AND lookup.min_price > 0
		AND (
			posts.post_title LIKE %s
			OR posts.post_excerpt LIKE %s
			OR posts.post_content LIKE %s
			OR lookup.sku LIKE %s
		)
		ORDER BY posts.post_title ASC
		LIMIT %d",
		$like,
		$like,
		$like,
		$like,
		$limit
	);

	// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$ids = $wpdb->get_col( $sql );

	return array_values( array_filter( array_map( 'absint', (array) $ids ) ) );
}

/**
 * ID محصولات dropdown — عنوان (AND) + اولویت موجودی در SQL + LIMIT.
 *
 * @param string $search_term عبارت جستجو.
 * @param int    $limit       حداکثر نتیجه.
 * @return int[]
 */
function hello_elementor_live_search_query_product_ids( $search_term, $limit = 12 ) {
	global $wpdb;

	$search_term = trim( (string) $search_term );
	if ( '' === $search_term || $limit < 1 ) {
		return array();
	}

	$words = preg_split( '/\s+/u', $search_term, -1, PREG_SPLIT_NO_EMPTY );
	if ( empty( $words ) ) {
		return array();
	}

	$like_parts = array();
	$prepare    = array();

	foreach ( $words as $word ) {
		$like_parts[] = 'posts.post_title LIKE %s';
		$prepare[]    = '%' . $wpdb->esc_like( $word ) . '%';
	}

	$prepare[] = (int) $limit;

	$sql = "SELECT posts.ID
		FROM {$wpdb->posts} posts
		INNER JOIN {$wpdb->wc_product_meta_lookup} lookup ON posts.ID = lookup.product_id
		WHERE posts.post_type = 'product'
		AND posts.post_status = 'publish'
		AND " . implode( ' AND ', $like_parts ) . "
		ORDER BY
			CASE
				WHEN lookup.stock_status = 'instock' AND lookup.min_price > 0 THEN 0
				WHEN lookup.stock_status = 'instock' THEN 1
				ELSE 2
			END ASC,
			posts.post_title ASC
		LIMIT %d";

	// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$ids = $wpdb->get_col( $wpdb->prepare( $sql, $prepare ) );

	return array_values( array_filter( array_map( 'absint', (array) $ids ) ) );
}

/**
 * تابع کالبک برای جستجوی زنده (سبک — مناسب کاتالوگ بزرگ).
 */
function product_live_search_callback() {
	$search_query = isset( $_POST['search_query'] )
		? sanitize_text_field( wp_unslash( $_POST['search_query'] ) )
		: '';

	if ( strlen( $search_query ) < 2 || ! function_exists( 'WC' ) ) {
		wp_send_json( array( 'products' => array() ) );
	}

	$result_limit = (int) apply_filters( 'hello_elementor_live_search_limit', 12 );
	$result_limit = max( 4, min( 20, $result_limit ) );

	$cache_key = 'hello_ls_' . md5( mb_strtolower( $search_query ) );
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		wp_send_json( $cached );
	}

	$product_ids = hello_elementor_live_search_query_product_ids( $search_query, $result_limit );

	if ( empty( $product_ids ) ) {
		wp_send_json( array( 'products' => array() ) );
	}

	update_meta_cache( 'post', $product_ids );
	update_object_term_cache( $product_ids, 'product' );

	$products = array();

	foreach ( $product_ids as $product_id ) {
		$product   = wc_get_product( $product_id );
		$formatted = hello_elementor_live_search_format_product( $product );

		if ( null !== $formatted ) {
			unset( $formatted['priority'] );
			$products[] = $formatted;
		}
	}

	$response = array( 'products' => $products );

	set_transient(
		$cache_key,
		$response,
		(int) apply_filters( 'hello_elementor_live_search_cache_ttl', 5 * MINUTE_IN_SECONDS )
	);

	wp_send_json( $response );
}

/**
 * آدرس پایهٔ جستجوی محصول (صفحه فروشگاه ووکامرس).
 *
 * @return string
 */
function hello_elementor_get_product_search_base_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			return $shop_url;
		}
	}

	return home_url( '/' );
}

/**
 * @param string $search_query عبارت جستجو.
 * @return string
 */
function hello_elementor_get_product_search_url( $search_query = '' ) {
	$args = array(
		'post_type' => 'product',
	);

	if ( '' !== $search_query ) {
		$args['s'] = $search_query;
	}

	return add_query_arg( $args, hello_elementor_get_product_search_base_url() );
}

/**
 * لود CSS/JS جستجوی زنده (همیشه در فرانت؛ نه فقط هنگام رندر شورت‌کد بعد از wp_head).
 */
function hello_elementor_enqueue_live_search_assets() {
	if ( is_admin() ) {
		return;
	}

	wp_enqueue_style( 'live-search-style' );
	wp_enqueue_script( 'live-search-script' );
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_enqueue_live_search_assets', 30 );

// افزودن شورت کد برای جستجوی زنده
function live_search_shortcode() {
    ob_start();
    $search_action = hello_elementor_get_product_search_base_url();
    ?>
    <form class="live-search-container" role="search" method="get" action="<?php echo esc_url( $search_action ); ?>">
        <div class="search-input-wrapper">
            <input type="search" id="live-search-input" name="s" placeholder="جستجو بین 30 هزار محصول..." autocomplete="off">
            <input type="hidden" name="post_type" value="product">
            <button type="submit" class="search-submit" aria-label="<?php echo esc_attr__( 'جستجو', 'hello-elementor' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </button>
        </div>
        <div id="live-search-results"></div>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('live_product_search', 'live_search_shortcode');

// ثبت استایل ها و اسکریپت ها
function register_live_search_assets() {
	$ajax_url = wp_json_encode( admin_url( 'admin-ajax.php' ) );

    wp_register_style('live-search-style', false);
    wp_add_inline_style('live-search-style', '
        .live-search-container {
            position: relative;
            max-width: 100%;
            margin: 0 auto;
        }
        .search-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        #live-search-input {
            width: 100%;
			
            padding: 12px 65px 12px 65px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            direction: rtl;
            background: #fff;
            transition: all 0.3s ease;
            color: #000 !important;
        }
        #live-search-input:focus {
            outline: none;
            border-color: none;
          
        }
        .search-submit {
            position: absolute;
            right: 25px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 5px;
            cursor: pointer;
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .search-submit:hover {
            color: #4a90e2;
        }
        #live-search-results {
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            display: none;
            z-index: 1001;
            max-height: 400px;
            overflow: hidden;
        }
        #live-search-results.is-open {
            display: block;
        }
        #live-search-results.is-loading .search-results-inner {
            min-height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 14px;
        }
        .search-results-inner {
            max-height: 400px;
            overflow-y: auto;
            padding-bottom: 10px;
            position: relative;
        }
        .search-result-item:nth-child(8) {
            
            position: relative;
            z-index: 1;
        }
        .search-results-inner::-webkit-scrollbar {
            width: 8px;
        }
        .search-results-inner::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        .search-results-inner::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        .search-results-inner::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        .search-result-item {
            display: flex;
            flex-direction: row-reverse;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            text-decoration: none;
            color: inherit;
            transition: background-color 0.2s ease;
            gap: 12px;
        }
        .search-result-item:hover {
            background: #f8f9fa;
        }
        .search-result-item.unavailable {
            opacity: 0.6;
            background: #f5f5f5;
        }
        .search-result-item.unavailable:hover {
            background: #eeeeee;
        }
        .search-result-item.unavailable .search-result-title {
            color: #888;
        }
        .search-result-item.unavailable .search-result-price {
            color: #999;
        }
        .search-result-item.unavailable .search-result-attribute {
            color: #aaa;
        }
        .search-result-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .search-result-image {
            width: 90px;
            height: 90px;
            border-radius: 6px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .search-result-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .search-result-title {
            font-weight: 600;
            color: #000;
            font-size: 15px;
            line-height: 1.4;
            margin-bottom: 6px;
			margin-top:5px;
        }
        .search-result-price {
            color: #4a90e2;
            font-size: 13px;
            font-weight: 500;
        }
        .search-result-attributes {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
			    justify-content: space-between;
        }
        .search-result-attribute {
            font-size: 12px;
            color: #666;
            display: inline-flex;
            align-items: center;
            margin-left: 15px;
            white-space: nowrap;
        }
        .attr-label {
            color: #666;
            margin-left: 3px;
        }
        .attr-value {
            color: #333;
        }
        .no-results {
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        @media (max-width: 768px) {
            .search-result-item {
                gap: 10px;
                padding: 10px 12px;
            }
            .search-result-image {
                width: 50px;
                height: 50px;
            }
            .search-result-header {
                flex-direction: row;
                align-items: flex-start;
                gap: 4px;
            }
            .search-result-attributes {
                margin-top: 8px;
            }
        }
    ');

    wp_register_script('live-search-script', false, array('jquery'));
    wp_add_inline_script('live-search-script', '
    jQuery(document).ready(function($) {
        var ajaxUrl = ' . $ajax_url . ';
        var searchTimeout;
        var liveSearchRequest;
        var searchForm = $(".live-search-container");
        var searchInput = $("#live-search-input");
        var searchResults = $("#live-search-results");
        var currentlyShownProducts = 0;
        var allProducts = [];

        if (!searchInput.length || !searchResults.length) {
            return;
        }

        // ارسال فرم با GET — بدون window.location دستی (جلوگیری از خراب شدن & در URL).
        searchForm.on("submit", function(e) {
            var query = $.trim(searchInput.val());
            if (query.length < 2) {
                e.preventDefault();
                return false;
            }
            return true;
        });

        function openSearchResults() {
            searchResults.addClass("is-open").show();
        }

        function closeSearchResults() {
            searchResults.removeClass("is-open is-loading").hide().empty();
        }

        function showSearchMessage(message) {
            searchResults
                .removeClass("is-loading")
                .empty()
                .append(`<div class="search-results-inner"><div class="no-results">${message}</div></div>`);
            openSearchResults();
        }
        
        // تعریف عناوین فارسی برای هر ویژگی
        var attributeLabels = {
            "device-storage": "حافظه داخلی",
            "ram-storage": "رم",
            "geraphic-detail": "حجم گرافیک",
            "cpu-series": "سری پردازنده"
        };
        
        function showMoreProducts() {
            var resultsInner = searchResults.find(".search-results-inner");
            if (!resultsInner.length) {
                return;
            }

            var productsToAdd = allProducts.slice(currentlyShownProducts, currentlyShownProducts + 8);
            productsToAdd.forEach(function(product) {
                var attributesHtml = "";
                if (product.attributes) {
                    attributesHtml = `<div class="search-result-attributes">`;
                    var attributeOrder = ["device-storage", "ram-storage", "geraphic-detail", "cpu-series"];
                    attributeOrder.forEach(function(attrName) {
                        if (product.attributes[attrName]) {
                            attributesHtml += `
                                <div class="search-result-attribute" data-attr="${attrName}">
                                    <span class="attr-label">${attributeLabels[attrName]} : </span>
                                    <span class="attr-value">${product.attributes[attrName]}</span>
                                </div>`;
                        }
                    });
                    attributesHtml += `</div>`;
                }
                
                var itemClass = product.is_available ? "search-result-item" : "search-result-item unavailable";
                resultsInner.append(`
                    <a href="${product.url}" class="${itemClass}">
                        <div class="search-result-content">
                            <div class="search-result-header">
                                <div class="search-result-title">${product.title}</div>
                                <div class="search-result-price">${product.price}</div>
                            </div>
                            ${attributesHtml}
                        </div>
                        <img src="${product.image_url}" alt="${product.title}" class="search-result-image" />
                    </a>
                `);
            });
            
            currentlyShownProducts += productsToAdd.length;

            if (currentlyShownProducts < allProducts.length) {
                resultsInner.addClass("has-more");
            } else {
                resultsInner.removeClass("has-more");
            }
        }
        
        searchResults.on("scroll", ".search-results-inner", function() {
            if ($(this).scrollTop() + $(this).innerHeight() >= this.scrollHeight - 100) {
                showMoreProducts();
            }
        });

        searchInput.on("input", function() {
            clearTimeout(searchTimeout);
            var query = $.trim($(this).val());

            if (liveSearchRequest && liveSearchRequest.readyState !== 4) {
                liveSearchRequest.abort();
            }

            if (query.length < 2) {
                closeSearchResults();
                return;
            }

            searchResults
                .removeClass("is-open")
                .addClass("is-loading")
                .empty()
                .append(`<div class="search-results-inner">در حال جستجو...</div>`);
            openSearchResults();

            searchTimeout = setTimeout(function() {
                liveSearchRequest = $.ajax({
                    url: ajaxUrl,
                    type: "POST",
                    dataType: "json",
                    data: {
                        action: "product_live_search",
                        search_query: query
                    },
                    success: function(response) {
                        if (!response || !response.products) {
                            showSearchMessage("خطا در دریافت نتایج");
                            return;
                        }

                        searchResults.removeClass("is-loading").empty().append(`<div class="search-results-inner"></div>`);
                        currentlyShownProducts = 0;
                        allProducts = response.products;

                        if (allProducts.length > 0) {
                            showMoreProducts();
                        } else {
                            showSearchMessage("محصولی یافت نشد");
                            return;
                        }

                        openSearchResults();
                    },
                    error: function(xhr, status) {
                        if (status === "abort") {
                            return;
                        }

                        showSearchMessage("خطا در جستجو — دوباره تلاش کنید");
                    }
                });
            }, 200);
        });

        $(document).on("click", function(e) {
            if (!$(e.target).closest(".live-search-container").length) {
                closeSearchResults();
            }
        });
    });
    ');
}
add_action('init', 'register_live_search_assets');












// 1. Register Custom Menu Location
function register_mega_menu() {
    register_nav_menus(array(
        'mega_menu' => 'Mega Menu'
    ));
}
add_action('init', 'register_mega_menu');

// 1. Add custom fields to menu item
function add_menu_image_field($item_id, $item) {
    $menu_image = get_post_meta($item_id, '_menu_item_image', true);
    ?>
    <div class="field-menu-image description-wide" style="margin: 5px 0;">
        <label for="edit-menu-item-image-<?php echo $item_id; ?>">
            <?php _e('Menu Item Image'); ?><br />
            <input type="hidden" class="menu-item-image" 
                name="menu-item-image[<?php echo $item_id; ?>]" 
                id="edit-menu-item-image-<?php echo $item_id; ?>" 
                value="<?php echo esc_attr($menu_image); ?>" />
            <img src="<?php echo esc_attr($menu_image); ?>" class="menu-item-image-preview" style="max-width: 100px; max-height: 100px; margin: 5px 0; display: <?php echo $menu_image ? 'block' : 'none'; ?>;" />
            <button type="button" class="upload-menu-item-image button"><?php _e('Upload Image'); ?></button>
            <button type="button" class="remove-menu-item-image button" style="display: <?php echo $menu_image ? 'inline-block' : 'none'; ?>;"><?php _e('Remove Image'); ?></button>
        </label>
    </div>
    <?php
}
add_action('wp_nav_menu_item_custom_fields', 'add_menu_image_field', 10, 2);

// 2. Save the image URL
function save_menu_image($menu_id, $menu_item_db_id) {
    if (isset($_POST['menu-item-image'][$menu_item_db_id])) {
        update_post_meta($menu_item_db_id, '_menu_item_image', $_POST['menu-item-image'][$menu_item_db_id]);
    }
}
add_action('wp_update_nav_menu_item', 'save_menu_image', 10, 2);

// 3. Add Media Uploader Script
function add_menu_image_script() {
    if (get_current_screen()->base !== 'nav-menus') return;
    
    wp_enqueue_media();
    add_action('admin_print_footer_scripts', 'wp_print_media_templates');
    ?>
    <script type="text/javascript">
    jQuery(document).ready(function($) {
        $(document).on('click', '.upload-menu-item-image', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var button = $(this);
            var imageInput = button.siblings('.menu-item-image');
            var imagePreview = button.siblings('.menu-item-image-preview');
            var removeButton = button.siblings('.remove-menu-item-image');
            
            var mediaUploader;
            
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            
            mediaUploader = wp.media({
                title: 'انتخاب یا آپلود تصویر',
                button: {
                    text: 'استفاده از این تصویر'
                },
                library: {
                    type: 'image'
                },
                multiple: false
            });

            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                imageInput.val(attachment.url);
                imagePreview.attr('src', attachment.url).show();
                removeButton.show();
            });

            mediaUploader.open();
        });

        $(document).on('click', '.remove-menu-item-image', function(e) {
            e.preventDefault();
            var button = $(this);
            var imageInput = button.siblings('.menu-item-image');
            var imagePreview = button.siblings('.menu-item-image-preview');
            
            imageInput.val('');
            imagePreview.attr('src', '').hide();
            button.hide();
        });
    });
    </script>
    <?php
}
add_action('admin_footer', 'add_menu_image_script');

// 4. Modify the menu item output to include the image
function modify_menu_item_output($item_output, $item) {
    $menu_image = get_post_meta($item->ID, '_menu_item_image', true);
    if ($menu_image) {
        $svg  = '<svg class="menu-item-image" role="img" aria-label="menu item icon" viewBox="0 0 24 24">';
        $svg .= '<image href="' . esc_url($menu_image) . '" width="100%" height="100%" preserveAspectRatio="xMidYMid meet" />';
        $svg .= '</svg>';
        $item_output = '<div class="menu-item-content">' . $svg . $item_output . '</div>';
    } else {
        $item_output = '<div class="menu-item-content">' . $item_output . '</div>';
    }
    return $item_output;
}
add_filter('walker_nav_menu_start_el', 'modify_menu_item_output', 10, 2);

// 2. Create Shortcode
function custom_mega_menu_shortcode() {
    $mobile_user_label = function_exists( 'pardis_get_user_display_text' ) ? pardis_get_user_display_text() : 'ورود / ثبت نام';
    $mobile_user_url   = function_exists( 'pardis_get_user_account_url' ) ? pardis_get_user_account_url() : site_url( '/login/' );
    ob_start();
    ?>
    <style>
        .mega-menu-container {
            position: relative;
            font-family: "YekanBakhFaNum", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            direction: rtl;
        }
        /* Hover bridge: prevents flicker when moving from button to panel */
        .mega-menu-container::after {
            content: "";
            position: absolute;
            top: 100%;
            right: 0;
            width: 280px;
            height: 18px;
            pointer-events: auto;
            z-index: 1002;
            background: transparent;
        }
        
        .mega-menu-button {
            color: #000;
            padding: 0px 0px;
            border: none;
            cursor: pointer;
            font-family: "YekanBakhFaNum", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .mega-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            z-index: 1000;
            width: 250px;
            margin-top: 0;
            border-radius: 8px;
            font-family: "YekanBakhFaNum", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        
        .mega-menu.active {
            display: block;
        }

        /* هدر/فوتر آف‌کنواس فقط برای موبایل است؛ در دسکتاپ نباید دیده شوند */
        @media screen and (min-width: 769px) {
            .mega-menu .mega-menu-mobile-header,
            .mega-menu .mega-menu-mobile-footer {
                display: none !important;
            }
        }
        
        .menu-columns {
            display: flex;
            position: relative;
            height: 100%;
        }
        
        .menu-column {
            width: 250px;
            background: white;
            border-left: 1px solid #eee;
            height: 100%;
            position: relative;
            z-index: 1000;
            box-shadow: -4px 0 8px 0 rgba(0, 0, 0, .08);
            margin-right: 0;
        }

        /* Dedicated fourth column container (independent of third) */
        .menu-column.column-4 {
            position: absolute;
            top: 0 !important;
            right: 748px; /* 3 * 250px */
            display: none;
            background: transparent;
            box-shadow: none;
            border-left: none;
        }
        .menu-column.column-4 .level-4 {
            display: block;
            position: static;
            width: 250px;
            height: 100%;
            background: #f1f8ff;
            box-shadow: -4px 0 8px 0 rgba(0, 0, 0, .06);
            border-radius: 8px 0 0 8px;
            overflow-y: auto;
        }

        /* Webkit browsers (Chrome, Safari) scrollbar styling */
        .menu-column::-webkit-scrollbar {
            width: 6px;
        }

        .menu-column::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .menu-column::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .menu-column::-webkit-scrollbar-thumb:hover {
            background: #666;
        }
        
        .menu-item {
            padding: 0;
            cursor: pointer;
            position: relative;
            color: #333;
            transition: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f0f0f0;
            background: white;
        }
        
        .menu-item:hover {
            background: #f0f4ff;
            color: #4169E1;
            z-index: 1001;
        }
        
        .menu-item.has-children > .menu-item-content:after {
            content: '';
            margin-right: 10px;
            margin-left: 15px;
            width: 16px;
            height: 16px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='24' height='24'%3E%3Cpath fill='%234169E1' d='M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            display: inline-block;
            transform: rotate(180deg);
        }
        
        .menu-item.has-children > .menu-item-content:hover:after {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='24' height='24'%3E%3Cpath fill='%234169E1' d='M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z'/%3E%3C/svg%3E");
            transform: rotate(180deg);
        }
        
        /* Remove default arrow */
        .menu-item.has-children:after {
            content: none;
        }
        
        /* Mobile menu styles */
        @media (max-width: 768px) {
            .menu-item.has-children > .menu-item-content:after {
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='24' height='24'%3E%3Cpath fill='%234169E1' d='M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6z'/%3E%3C/svg%3E");
                margin-right: 5px;
                margin-left: 10px;
                transform: none;
                width: 18px;
                height: 18px;
            }
            
            .menu-item.has-children > .menu-item-content:hover:after {
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='24' height='24'%3E%3Cpath fill='%234169E1' d='M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6z'/%3E%3C/svg%3E");
                transform: none;
            }
        }
        
        /* First level submenu */
        .submenu {
            display: none;
            position: absolute;
            right: auto;
            left: -250px;
            top: 0;
            background: white;
            width: 250px;
            box-shadow: -4px 0 8px 0 rgba(0, 0, 0, .06);
            border-radius: 8px 0 0 8px;
            z-index: 999;
        }
        
        .menu-item:hover > .submenu {
            display: block;
        }

        /* Header style for active item in submenu */
        .submenu-header {
            padding: 12px 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
            color: #4169E1;
            font-weight: bold;
        }

        .submenu-header .header-link {
            color: #4169E1;
            text-decoration: none;
            display: block;
            width: 100%;
        }

        .submenu-header .header-link:hover {
      
        }

        /* Second level submenu */
        .submenu .submenu {
            right: 100%;
            left: auto;
            top: -48px !important;
            background: #f1f8ff;
            z-index: 998;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #888 #f1f1f1;
        }

        /* Third level submenu container (for fourth column) */
        .submenu .submenu .submenu {
            right: 100%;
            left: auto;
            top: -48px !important;
            background: #f1f8ff;
            z-index: 1001; /* ensure above previous columns */
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #888 #f1f1f1;
        }

        /* Scrollbar styling for third column */
        .submenu .submenu::-webkit-scrollbar {
            width: 6px;
        }

        .submenu .submenu::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .submenu .submenu::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .submenu .submenu::-webkit-scrollbar-thumb:hover {
            background: #666;
        }

        /* Scrollbar styling for fourth column */
        .submenu .submenu .submenu::-webkit-scrollbar {
            width: 6px;
        }

        .submenu .submenu .submenu::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .submenu .submenu .submenu::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .submenu .submenu .submenu::-webkit-scrollbar-thumb:hover {
            background: #666;
        }

        /* Style for items in the third column */
        .submenu .submenu .menu-item {
            background: #f1f8ff;
            border-bottom: 1px solid rgba(0, 0, 0, .06);
        }

        .submenu .submenu .menu-item:hover {
            background: #e5f1ff;
        }

        /* Style for items in the fourth column */
        .submenu .submenu .submenu .menu-item {
            background: #f1f8ff;
            border-bottom: 1px solid rgba(0, 0, 0, .06);
        }

        .submenu .submenu .submenu .menu-item:hover {
            background: #e5f1ff;
        }

        /* Layered shadow effect */
        .menu-column {
            box-shadow: -4px 0 8px 0 rgba(0, 0, 0, .08);
        }

        .submenu {
            box-shadow: -4px 0 8px 0 rgba(0, 0, 0, .06);
        }

        .menu-link {
            color: #333;
            text-decoration: none;
            display: block;
            width: 100%;
            padding: 12px 0px;
            flex-grow: 1;
        }

        .menu-item.has-children > a {
            padding-left: 40px;
        }

        .submenu .menu-item {
            border-bottom: 1px solid #f5f5f5;
        }

        /* Remove all transitions and animations */
        .menu-item,
        .submenu,
        .menu-item.has-children:after {
            transition: none;
        }

        .submenu {
            transform: none;
            opacity: 1;
        }

        /* Special styling for second column */
        .active-item-container {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
            z-index: 2;
        }

        .submenu-items {
            padding-top: 48px;
            height: calc(100% - 48px);
            overflow-y: auto;
        }

        .menu-item-content {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding-right: 6px;
        }
        
        .menu-item-image {
            width: 24px;
            height: 24px;
            object-fit: contain;
            margin-right: 5px;
        }
		
		
		.menu-column > div > .menu-item-content > .menu-link {
			padding-right:0px !important;
		}

        /* Mobile Styles */
        @media screen and (max-width: 768px) {
            /* موقتاً آف‌کنواس منوی موبایل غیرفعال است */
            .mega-menu,
            .mega-menu.active {
                display: none !important;
                visibility: hidden !important;
                opacity: 0 !important;
                pointer-events: none !important;
            }

            .mega-menu-container {
                position: relative;
                background: none;
            }

            .mega-menu {
                display: block;
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 100vh;
                margin: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 9999999999;
                visibility: hidden;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.28s ease, visibility 0s linear 0.28s;
            }

            .mega-menu.active {
                visibility: visible;
                opacity: 1;
                pointer-events: auto;
                transition: opacity 0.28s ease, visibility 0s linear 0s;
            }

            .menu-columns {
                height: 100dvh;
                max-height: 100dvh;
                position: fixed;
                width: 82%;
                max-width: 380px;
                right: 0;
                top: 0;
                background: #ffffff;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                border-left: 1px solid #eef2f7;
                box-shadow: -8px 0 24px rgba(15, 23, 42, 0.12);
                transform: translateX(105%);
                transition: transform 0.32s cubic-bezier(0.22, 0.61, 0.36, 1);
                will-change: transform;
            }

            .mega-menu.active .menu-columns {
                transform: translateX(0);
            }

            /* Mobile off-canvas header */
            .mega-menu-mobile-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                padding: 12px 12px;
                border-bottom: 1px solid #eef2f7;
                background: #ffffff;
                position: sticky;
                top: 0;
                z-index: 5;
                flex-shrink: 0;
            }

            .mmh-title {
                font-size: 14px;
                font-weight: 700;
                color: #13369d;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .mmh-logo {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 2px 6px;
                text-decoration: none;
            }

            .mmh-logo img {
                height: 26px;
                width: auto;
                display: block;
                object-fit: contain;
            }

            /* Push action buttons (back/close) to the far end (left side in RTL) */
            .mmh-back {
                margin-inline-start: auto;
            }

            .mmh-back,
            .mmh-close {
                width: 36px;
                height: 36px;
                border: 1px solid #e3e8f2;
                border-radius: 10px;
                background: #f7faff;
                color: #334155;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                padding: 0;
                flex-shrink: 0;
            }

            .mmh-back:hover,
            .mmh-close:hover {
                background: #eef3fb;
                color: #13369d;
            }

            .mmh-back svg,
            .mmh-close svg {
                display: block;
            }

            /* Hide back button by default; reveal when a submenu is open */
            .mmh-back {
                visibility: hidden;
                pointer-events: none;
            }

            .mega-menu.has-open-submenu .mmh-back {
                visibility: visible;
                pointer-events: auto;
            }

            .menu-column {
                position: relative;
                width: 100%;
                height: auto;
                background: white;
                overflow-y: auto;
                transform: none;
                box-shadow: none;
                flex: 1 1 auto;
                min-height: 0;
            }

            .menu-column.column-4 {
                display: none !important;
            }

            /* Mobile off-canvas footer */
            .mega-menu-mobile-footer {
                position: sticky;
                bottom: 0;
                background: #ffffff;
                border-top: 1px solid #eef2f7;
                padding: 10px 12px calc(10px + env(safe-area-inset-bottom));
                z-index: 5;
                flex-shrink: 0;
            }

            .mmf-account-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                width: 100%;
                border: 1px solid #dbe4f3;
                border-radius: 12px;
                background: #f7faff;
                color: #13369d;
                text-decoration: none;
                padding: 11px 12px;
                font-size: 0.9rem;
                font-weight: 700;
            }

            .mmf-account-btn:hover {
                background: #eef3fb;
            }

            /* حذف تمام transform ها و transition ها */
            .menu-column, .submenu {
                transform: none !important;
                transition: none !important;
            }

            /* تغییر استایل زیرمنوها در موبایل */
            .submenu {
                position: relative;
                left: auto;
                right: auto;
                top: auto !important;
                width: 100%;
                height: auto !important;
                display: none;
                box-shadow: none;
                background: #f8f9fa;
                max-height: none;
                overflow-y: visible;
                margin-top: 0;
                margin-right: 0;
                padding-right: 0px;
                border-radius: 0;
            }

            /* حذف هدر زیرمنو در موبایل */
            .submenu-header {
                display: none;
            }
            
            /* تغییر استایل زیرمنوهای سطح دوم و سوم */
            .submenu .menu-item {
                padding-right: 15px;
                background: #f1f8ff;
            }

            .submenu .submenu .menu-item {
                padding-right: 4px;
                background: #e5f1ff;
            }

            /* تایپوگرافی ستون‌ها در موبایل */
            .submenu-header {
                font-size: 14px;
            }
            .mega-menu .menu-item {
                font-size: 14px;
            }
            .desktop-menu .main-menu li a {
                font-size: 14px;
            }
            
            /* اطمینان از اینکه زیرمنوها زیر آیتم اصلی باز شوند */
            .menu-item.has-children {
                position: relative;
                flex-direction: column;
            }
            
            .menu-item.has-children .submenu {
                position: static;
                width: 100%;
                left: 0;
                right: 0;
            }
            

            
            .menu-item.has-children.submenu-open:after {
                content: '↑';
            }

            /* استایل آیتم‌های منو در موبایل */
            .menu-item {
                border-bottom: 1px solid #f0f0f0;
                padding: 0;
            }

            .menu-link {
                padding: 12px 0px; /* کمی فشرده تر */
                font-size: 13px;   /* فونت کوچکتر برای موبایل */
                line-height: 1.8;
            }

            .menu-item-content {
                gap: 8px; /* کمی جمع و جورتر */
            }

            .menu-item-image {
                width: 20px;
                height: 20px;
            }

            /* استایل آیکن همبرگر در موبایل */
            .menu-text {
                display: none;
            }

            .hamburger {
                width: 24px;
                height: 2px;
                background: white;
                position: relative;
            }

            .hamburger:before,
            .hamburger:after {
                content: '';
                position: absolute;
                width: 100%;
                height: 2px;
                background: white;
                left: 0;
            }

            .hamburger:before {
                top: -6px;
            }

            .hamburger:after {
                bottom: -6px;
            }
        }

        .mega-menu-button {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-direction: row;
        }

    </style>

<div class="header-navigation">
    <!-- منوی مگا -->
    <nav class="mega-menu-container" role="navigation" aria-label="دسته‌بندی محصولات">
        <button class="mega-menu-button" aria-expanded="false" aria-controls="mega-menu">
<svg class="menu-icon" 
     xmlns="http://www.w3.org/2000/svg" 
     role="img" 
     aria-label="menu icon" 
     viewBox="0 0 24 24" 
     width="50" 
     height="50">
  <!-- بک‌گراند -->
  <rect x="0" y="0" width="24" height="24" rx="6" ry="6" fill="rgba(0, 91, 198, 0.1)"></rect>
  
  <!-- خطوط منو (آبی) -->
  <rect x="4" y="6" width="16" height="2" rx="1" fill="#005BC6"></rect>
  <rect x="4" y="11" width="16" height="2" rx="1" fill="#005BC6"></rect>
  <rect x="4" y="16" width="16" height="2" rx="1" fill="#005BC6"></rect>
</svg>

            <span class="menu-text">دسته‌بندی محصولات</span>
        </button>
        
        <div id="mega-menu" class="mega-menu" aria-hidden="true">
            <div class="menu-columns">
                <div class="mega-menu-mobile-header" aria-hidden="true">
                    <a class="mmh-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Pardis Store' ); ?>">
                        <img
                            src="<?php echo esc_url( get_template_directory_uri() . '/ui header/logo.webp' ); ?>"
                            alt="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Pardis Store' ); ?>"
                            loading="lazy"
                            decoding="async"
                        />
                    </a>
                    <button class="mmh-back" type="button" aria-label="بازگشت">
                        <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                            <path fill="currentColor" d="M9.29 6.71L10.71 5.3 17.41 12l-6.7 6.7-1.42-1.41L14.59 12z"/>
                        </svg>
                    </button>
                    <button class="mmh-close" type="button" aria-label="بستن منو">
                        <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                            <path fill="currentColor" d="M18.3 5.71L16.89 4.3 12 9.17 7.11 4.3 5.7 5.71 10.59 10.6 5.7 15.49l1.41 1.42L12 12.01l4.89 4.9 1.41-1.42L13.41 10.6z"/>
                        </svg>
                    </button>
                </div>
                <div class="menu-column">
                    <?php
                    $locations = get_nav_menu_locations();
                    if (isset($locations['mega_menu'])) {
                        wp_nav_menu(array(
                            'menu'            => $locations['mega_menu'],
                            'container'       => false,
                            'items_wrap'      => '<ul class="mega-menu-list">%3$s</ul>',
                            'walker'          => new Custom_Mega_Menu_Walker()
                        ));
                    }
                    ?>
                </div>
                <div class="menu-column column-4">
                    <div class="level-4"></div>
                </div>
                <div class="mega-menu-mobile-footer" aria-hidden="true">
                    <a class="mmf-account-btn" href="<?php echo esc_url( $mobile_user_url ); ?>">
                        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                            <path fill="currentColor" d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5Z"/>
                        </svg>
                        <span><?php echo esc_html( $mobile_user_label ); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- منوی دسکتاپ -->
    <nav class="desktop-menu" role="navigation" aria-label="منوی اصلی">
        <ul class="main-menu">
            <li class="hide-mobile">
                <a href="/category/blog">
                    <span>مقالات</span>
                </a>
            </li>
            <li class="hide-mobile">
                <a href="/about-us">
                    <span>درباره ما</span>
                </a>
            </li>
            <li class="hide-mobile">
                <a href="/contact-us">
                    <span>تماس با ما</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

<style>
/* استایل‌های پایه */
.header-navigation {
    display: flex;
    align-items: center;
    gap: 30px;
}

.main-menu {
    display: flex;
    gap: 20px;
    list-style: none;
    padding: 0;
    margin: 0;
    font-family: "YekanBakhFaNum", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
}

.main-menu li a {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: #000000;
font-size:16px;
font-weight:400;
}

.main-menu li a:hover,
.main-menu li.current-menu-item a {
    color: #13369D !important;
}

.menu-icon {
    width: 25px !important;
    height: 25px !important;
}

.mega-menu-button {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-direction: row;
}

.mega-menu-button .menu-icon {
    margin-right: 0px;
}

/* استایل‌های موبایل */
@media (max-width: 768px) {
.menu-icon {
    width: 34px !important;
    height:34px !important;
}
    .hide-mobile {
        display: none !important;
    }
    
            .main-menu {
                gap: 10px;
            }
	
	.header-navigation{
		gap:0px;
	}

    /* استایل خاص برای دکمه مقایسه در موبایل */
    .show-always a {
        padding: 8px;
    }
}

/* استایل‌های هاور */
.main-menu li a:hover {
    color: #007bff;
}
	
	.mega-menu ul{
		padding:0;
		padding-top:12px !important;
	}
	/* ستون اول دسکتاپ: حذف فاصلهٔ بالایی لیست */
	.menu-column:first-child > ul.mega-menu-list{
		padding-top:0 !important;
	}
	

.menu-icon:hover {
    fill: #007bff;
}
</style>

    <script>
    jQuery(document).ready(function($) {
        /**
         * هم‌تراز با CSS مگا منو در mega.text / همین شورت‌کد:
         * آف‌کنواس فقط داخل @media screen and (max-width: 768px)
         */
        function isMobileViewport() {
            return window.matchMedia('(max-width: 768px)').matches;
        }

        var timeoutId;

        function setSubmenuHeights() {
            if (isMobileViewport()) {
                return;
            }
            var firstColumnHeight = $('.menu-column').first().outerHeight();
            $('.submenu').css('height', firstColumnHeight);
            $('.submenu .submenu').css('height', firstColumnHeight);
            $('.submenu .submenu .submenu').css('height', firstColumnHeight);
        }

        // دسکتاپ: هاور — در هر رویداد چک می‌شود تا با resize به موبایل قاطی نشود
        $('.mega-menu-container').on('mouseenter.megaDesk', function() {
            if (isMobileViewport()) {
                return;
            }
            clearTimeout(timeoutId);
            $('.mega-menu').addClass('active');
            setTimeout(setSubmenuHeights, 0);
        }).on('mouseleave.megaDesk', function() {
            if (isMobileViewport()) {
                return;
            }
            var $container = $(this);
            var $menu = $('.mega-menu');
            timeoutId = setTimeout(function() {
                if (!$container.is(':hover') && !$menu.is(':hover')) {
                    $menu.removeClass('active');
                }
            }, 220);
        });

        $('.mega-menu').on('mouseenter.megaDesk', function() {
            if (isMobileViewport()) {
                return;
            }
            clearTimeout(timeoutId);
        }).on('mouseleave.megaDesk', function() {
            if (isMobileViewport()) {
                return;
            }
            timeoutId = setTimeout(function() {
                if (!$('.mega-menu-container').is(':hover') && !$('.mega-menu').is(':hover')) {
                    $('.mega-menu').removeClass('active');
                }
            }, 220);
        });

        // موبایل: کلیک روی دکمه (همان breakpoint 768px)
        $('.mega-menu-button').on('click.megaMob', function(e) {
            if (!isMobileViewport()) {
                return;
            }
            e.stopPropagation();
            $('.mega-menu').toggleClass('active');
        });

        var megaMenuWasMobile = isMobileViewport();
        $(window).on('resize.megaMenu', function() {
            var mobNow = isMobileViewport();
            if (mobNow !== megaMenuWasMobile) {
                megaMenuWasMobile = mobNow;
                $('.mega-menu').removeClass('active has-open-submenu');
                $('.mega-menu .submenu').stop(true, true).slideUp(0);
                $('.menu-item.has-children.submenu-open').removeClass('submenu-open');
                $('body').removeClass('ps-mobile-menu-open');
            }
            if (!mobNow && $('.mega-menu').hasClass('active')) {
                setSubmenuHeights();
            }
        });

        // دسکتاپ: ستون‌ها و ستون چهارم
        $('.menu-item').on('mouseenter.megaDesk', function() {
            if (isMobileViewport()) {
                return;
            }
            var $submenu = $(this).find('> .submenu').first();
            if ($submenu.length) {
                var rootTop = $('.menu-column').first().offset().top;
                var itemTop = $(this).offset().top;
                var topOffset = -(itemTop - rootTop);

                var depth = $(this).parents('.submenu').length;
                var $col4 = $('.menu-column.column-4');
                var $slot = $col4.find('.level-4');

                if (depth >= 2) {
                    $submenu.hide();
                    $slot.html($submenu.html());
                    /* Keep the 4th column always aligned to top edge of mega panel */
                    $col4.css({ 'top': '0px' }).show();
                    $slot.scrollTop(0);
                } else {
                    $submenu.css({ 'display': 'block', 'top': topOffset + 'px' });
                    $col4.hide();
                    $slot.empty();
                }
                setTimeout(setSubmenuHeights, 0);
            }
        }).on('mouseleave.megaDesk', function(e) {
            if (isMobileViewport()) {
                return;
            }
            var $submenu = $(this).find('> .submenu').first();
            if (!$submenu.length) {
                return;
            }
            var related = e.relatedTarget;
            var intoCol4 = $(related).closest('.menu-column.column-4').length > 0;
            if (related && ($submenu[0] === related || $.contains($submenu[0], related)) || intoCol4) {
                return;
            }
            $submenu.css('display', 'none');
            if (!intoCol4) {
                $('.menu-column.column-4').hide();
            }
        });

        // موبایل: آکوردین زیرمنو
        $(document).on('click.megaMob', '.mega-menu .menu-item.has-children', function(e) {
            if (!isMobileViewport()) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();

            var $submenu = $(this).find('> .submenu').first();

            if ($submenu.is(':visible')) {
                $submenu.slideUp(200);
                $(this).removeClass('submenu-open');
            } else {
                $(this).siblings('.menu-item.has-children.submenu-open').each(function() {
                    $(this).find('> .submenu').first().slideUp(200);
                    $(this).removeClass('submenu-open');
                });

                $submenu.slideDown(200);
                $(this).addClass('submenu-open');
            }
        });

        $(document).on('click.megaMob', '.mega-menu .menu-item > a', function(e) {
            if (!isMobileViewport()) {
                return;
            }
            if (!$(this).parent().hasClass('has-children')) {
                e.preventDefault();
                e.stopPropagation();
                var href = $(this).attr('href');
                if (href && href !== '#' && href !== 'about:blank') {
                    window.open(href, '_blank');
                    return false;
                }
            }
        });

        $(document).on('click.megaMob', '.mega-menu .menu-item-content', function(e) {
            if (!isMobileViewport()) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();
            var $link = $(this).find('a.menu-link');
            var href = $link.attr('href');
            if (href && href !== '#' && href !== 'about:blank') {
                window.open(href, '_blank');
                return false;
            }
        });

        // بستن منو با کلیک بیرون از آن
        $(document).click(function(e) {
            if (
                !$(e.target).closest('.mega-menu-container').length &&
                !$(e.target).closest('.ps-mobile-menu-trigger').length
            ) {
                $('.mega-menu').removeClass('active');
            }
        });
        
        // بستن منو با کلیک روی پس‌زمینه در موبایل
        $(document).on('click', '.mega-menu', function(e) {
            if (!isMobileViewport()) {
                return;
            }
            if ($(e.target).hasClass('mega-menu')) {
                $('.mega-menu').removeClass('active has-open-submenu');
                $('.mega-menu .submenu').slideUp(0);
                $('.menu-item.has-children.submenu-open').removeClass('submenu-open');
            }
        });

        // دکمه بستن آف‌کنواس موبایل
        $(document).on('click', '.mmh-close', function(e) {
            if (!isMobileViewport()) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();
            $('.mega-menu').removeClass('active has-open-submenu');
            $('.mega-menu .submenu').slideUp(0);
            $('.menu-item.has-children.submenu-open').removeClass('submenu-open');
        });

        // دکمه بازگشت آف‌کنواس موبایل: زیرمنوی فعال را می‌بندد
        $(document).on('click', '.mmh-back', function(e) {
            if (!isMobileViewport()) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();
            var $openItems = $('.menu-item.has-children.submenu-open');
            if ($openItems.length) {
                $openItems.last().each(function() {
                    var $self = $(this);
                    $self.find('> .submenu').first().slideUp(180);
                    $self.removeClass('submenu-open');
                });
                if (!$('.menu-item.has-children.submenu-open').length) {
                    $('.mega-menu').removeClass('has-open-submenu');
                }
            } else {
                $('.mega-menu').removeClass('active has-open-submenu');
            }
        });

        // ردیابی باز/بسته شدن زیرمنو در موبایل برای نمایش دکمه بازگشت
        $(document).on('click.megaMob', '.mega-menu .menu-item.has-children > .menu-item-content, .mega-menu .menu-item.has-children', function() {
            if (!isMobileViewport()) {
                return;
            }
            setTimeout(function() {
                if ($('.menu-item.has-children.submenu-open').length) {
                    $('.mega-menu').addClass('has-open-submenu');
                } else {
                    $('.mega-menu').removeClass('has-open-submenu');
                }
            }, 50);
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('mega_menu', 'custom_mega_menu_shortcode');

// اضافه کردن کلاس Walker جدید
class Custom_Mega_Menu_Walker extends Walker_Nav_Menu {
    private $current_item = null;

    public function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $has_children = in_array('menu-item-has-children', $item->classes);
        $class = $has_children ? 'menu-item has-children' : 'menu-item';
        
        if ($has_children) {
            $this->current_item = $item;
        }
        
        $output .= "<div class='$class' data-id='{$item->ID}'>";
        
        $item_output = $args->before;
        $item_output .= '<a href="' . $item->url . '" class="menu-link">';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;
        
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item);
    }

    public function end_el(&$output, $item, $depth = 0, $args = array()) {
        $output .= "</div>\n";
    }

    public function start_lvl(&$output, $depth = 0, $args = array()) {
        $output .= "<div class='submenu'>";
        if ($this->current_item) {
            $output .= "<div class='submenu-header'>";
            $output .= "<a href='" . esc_url($this->current_item->url) . "' class='header-link'>";
            $output .= esc_html($this->current_item->title);
            $output .= "</a>";
            $output .= "</div>";
        }
    }

    public function end_lvl(&$output, $depth = 0, $args = array()) {
        $output .= "</div>";
    }
}










//اسم در هدر

/**
 * User Display Name Functions for Elementor
 * Add this code to your theme's functions.php file
 */

 if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Get user display text based on login status
 * @return string
 */
function pardis_get_user_display_text() {
    if (is_user_logged_in()) {
        $current_user = wp_get_current_user();
        $first_name = get_user_meta($current_user->ID, 'first_name', true);
        $last_name = get_user_meta($current_user->ID, 'last_name', true);
        
        // اگر نام و نام خانوادگی تنظیم شده باشد
        if (!empty($first_name) && !empty($last_name)) {
            return $first_name . ' ' . $last_name;
        }
        // اگر فقط نام تنظیم شده باشد
        elseif (!empty($first_name)) {
            return $first_name;
        }
        // اگر فقط نام خانوادگی تنظیم شده باشد
        elseif (!empty($last_name)) {
            return $last_name;
        }
        // اگر هیچکدام تنظیم نشده باشد
        else {
            return 'کاربر ' . $current_user->user_login;
        }
    } else {
        return 'ورود / ثبت نام';
    }
}

/**
 * Get user account URL based on login status
 * @return string
 */
function pardis_get_user_account_url() {
    if (is_user_logged_in()) {
        return esc_url(wc_get_account_endpoint_url('dashboard'));
    } else {
        return esc_url(site_url('/login/'));
    }
}

/**
 * Shortcode for displaying only user name (for Elementor button text)
 * @return string
 */
function pardis_user_name_shortcode() {
    return pardis_get_user_display_text();
}
add_shortcode('pardis_user_name', 'pardis_user_name_shortcode');

/**
 * Shortcode for user account URL (for Elementor button link)
 * @return string
 */
function pardis_user_url_shortcode() {
    return pardis_get_user_account_url();
}
add_shortcode('pardis_user_url', 'pardis_user_url_shortcode');

/**
 * Legacy shortcode for full button (kept for backward compatibility)
 * @return string
 */
function pardis_user_display_shortcode($atts) {
    $display_text = pardis_get_user_display_text();
    $account_url = pardis_get_user_account_url();
    
    return sprintf(
        '<a href="%s" class="pardis-user-button">%s</a>',
        $account_url,
        esc_html($display_text)
    );
}
add_shortcode('pardis_user_display', 'pardis_user_display_shortcode');

/**
 * Add custom CSS for the user button (Optional)
 */
function pardis_user_button_styles() {
    ?>
    <style>
        .pardis-user-button {
            display: inline-block;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .pardis-user-button:hover {
            opacity: 0.9;
        }
    </style>
    <?php
}
add_action('wp_head', 'pardis_user_button_styles'); 





//بج تخفیف

/**
 * Plugin Name: Pardiss Discount Badge
 * Description: نمایش بج تخفیف محصولات ووکامرس
 * Version: 1.0
 * Author: Your Name
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// تابع تبدیل اعداد انگلیسی به فارسی
function convert_to_persian_number($number) {
    $persian_numbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $english_numbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    return str_replace($english_numbers, $persian_numbers, $number);
}

// تابع محاسبه درصد تخفیف محصولات
function calculate_discount_percentage($product) {
    if (!$product) return 0;
    
    if ($product->is_type('variable')) {
        $regular_price = $product->get_variation_regular_price('min');
        $sale_price = $product->get_variation_sale_price('min');
    } else {
        $regular_price = $product->get_regular_price();
        $sale_price = $product->get_sale_price();
    }
    
    if (!$regular_price || !$sale_price) return 0;
    
    $discount = round(100 - ($sale_price / $regular_price * 100));
    return $discount > 0 ? $discount : 0;
}

// تابع شورت کد نمایش بج تخفیف
function pardiss_discount_badge_shortcode($atts) {
    // پارامترهای پیش فرض
    $atts = shortcode_atts(array(
        'product_id' => get_the_ID(),
        'background' => '#ff0000',
        'color' => '#ffffff',
        'size' => '14px'
    ), $atts);
    
    // دریافت محصول
    $product = wc_get_product($atts['product_id']);
    if (!$product) return '';
    
    // محاسبه تخفیف
    $discount = calculate_discount_percentage($product);
    if ($discount <= 0) return '';
    
    // تبدیل عدد به فارسی
    $persian_discount = convert_to_persian_number($discount);
    
    // ایجاد شناسه یکتا برای استایل
    $unique_id = 'discount-badge-' . $atts['product_id'];
    
    // ایجاد HTML
    $output = sprintf(
        '<style>
            .%1$s {
                display: inline-block;
                padding: 4px 8px;
                background-color: %2$s;
                color: %3$s;
                font-size: 12px;
                border-radius: 4px;
                font-weight: bold;
                position: relative;
                z-index: 1;
                direction: rtl;
            }
        </style>
        <div class="%1$s">
            %%%5$s
        </div>',
        esc_attr($unique_id),
        esc_attr($atts['background']),
        esc_attr($atts['color']),
        esc_attr($atts['size']),
        $persian_discount
    );
    
    return $output;
}

// ثبت شورت کد
add_shortcode('pardiss_discount', 'pardiss_discount_badge_shortcode');











// attributes
// نمایش ویژگی‌های اختصاصی برای دسته‌بندی‌ها
function display_custom_category_attributes_shortcode() {
    global $product;

    if ( !$product instanceof WC_Product ) {
        return '';
    }

    // تعریف آرایه‌هایی برای دسته‌بندی‌ها و ویژگی‌ها
    $category_attributes = [
        'category_1' => [
            'category_ids' => [58, 61, 62, 236, 227, 26696, 63, 22076, 60, 64], // آیدی دسته‌بندی‌ها
            'attributes' => [
                'pa_the-processor-model' => 'مدل پردازنده',
                'pa_%d8%b8%d8%b1%d9%81%db%8c%d8%aa-%d8%ad%d8%a7%d9%81%d8%b8%d9%87-ram' => 'ظرفیت حافظه رم',
                'pa_%d8%b8%d8%b1%d9%81%db%8c%d8%aa-%d8%ad%d8%a7%d9%81%d8%b8%d9%87' => 'حافظه داخلی',
                'pa_device-storage' => 'حافظه داخلی',
                'pa_ram-storage' => 'ظرفیت حافظه رم',
                'pa_geraphic-detail' => 'حافظه گرافیکی',
            ],
        ],
        'category_2' => [
            'category_ids' => [27188, 14485, 13933, 23603, 110, 11561, 16548, 108, 19350, 15633, 12526, 73],
            'attributes' => [
                'pa_screen-size' => 'اندازه صفحه نمایش',
                'pa_resolution' => 'رزولوشن',
                'pa_response-time' => 'زمان پاسخگویی',
                'pa_panel-type' => 'نوع پنل',
            ],
        ],
        'category_3' => [
            'category_ids' => [
                150, 13522, 152, 149, 24563, 153, 14578, 
                14577, 21561, 25716, 14486, 112, 151
            ],
            'attributes' => [
                'pa_gpu-model' => 'پردازنده گرافیکی',
                'pa_mainlist-internal-memory' => 'حافظه داخلی',
                'pa_type-of-internal-memory' => 'نوع حافظه داخلی',
                'pa_cpu-series' => 'سری پردازنده',
            ],
        ],
        'category_4' => [
            'category_ids' => [53, 9475, 1595, 54, 55, 56, 57],
            'attributes' => [
                'pa_screen-size' => 'اندازه صفحه نمایش',
                'pa_mainlist-internal-memory' => 'حافظه داخلی',
                'pa_device-os' => 'سیستم عامل',
                'pa_dimensions' => 'ابعاد',
            ],
        ],
        'category_5' => [
            'category_ids' => [156, 14576, 157, 5479, 158, 21309, 159, 25706],
            'attributes' => [
                'pa_the-processor-model' => 'مدل پردازنده',
                'pa_%d8%b8%d8%b1%d9%81%db%8c%d8%aa-%d8%ad%d8%a7%d9%81%d8%b8%d9%87-ram' => 'ظرفیت حافظه رم',
                'pa_%d8%b8%d8%b1%d9%81%db%8c%d8%aa-%d8%ad%d8%a7%d9%81%d8%b8%d9%87' => 'حافظه داخلی',
                'pa_device-storage' => 'حافظه داخلی',
                'pa_ram-storage' => 'ظرفیت حافظه رم',
                'pa_geraphic-detail' => 'حافظه گرافیکی',
            ],
        ],
        'category_6' => [
            'category_ids' => [28674, 21789, 30504, 22991, 1053, 14830, 30550],
            'attributes' => [
                'pa_connect-type' => 'نوع اتصال',
                'pa_power-output' => 'توان خروجی',
                'pa_modem-connectors' => 'رابط ها',
                'pa_dimensions' => 'ابعاد',
            ],
        ],
        'category_7' => [
            'category_ids' => [22734, 1019, 1018],
            'attributes' => [
                'pa_body-material	' => 'جنس بدنه',
                'pa_mainlist-processor-cpu' => 'پردازنده',
                'pa_page-form' => 'فرم صفحه',
                'pa_user-type' => 'نوع کاربری',
            ],
        ],
        
    ];

    // دریافت دسته‌بندی‌های محصول
    $categories = wp_get_post_terms( $product->get_id(), 'product_cat', ['fields' => 'ids'] );
    
    // خروجی اولیه
    $output = '';

    // بررسی هر یک از آرایه‌های دسته‌بندی‌ها
    foreach ( $category_attributes as $category => $data ) {
        if ( array_intersect( $data['category_ids'], $categories ) ) {
            $output .= '<div class="product-attributes">';

            // نمایش ویژگی‌ها برای این دسته‌بندی
            foreach ( $data['attributes'] as $attribute_name => $label ) {
                $attribute_value = $product->get_attribute( $attribute_name );
                if ( $attribute_value ) {
                    $output .= '<div class="attribute-row">';
                    $output .= '<span class="attribute-label">' . esc_html( $label ) . '</span>';
                    $output .= '<span class="attribute-value">' . esc_html( $attribute_value ) . '</span>';
                    $output .= '</div>';
                }
            }

            $output .= '</div>'; // پایان تگ ویژگی‌ها
        }
    }

    return $output;
}

// ثبت شورت‌کد برای نمایش ویژگی‌ها
function register_custom_category_attributes_shortcode() {
    add_shortcode('custom_category_attributes', 'display_custom_category_attributes_shortcode');
}
add_action('init', 'register_custom_category_attributes_shortcode');

// نمایش ویژگی‌ها در کارت محصولات
function add_custom_attributes_to_product_card() {
    echo do_shortcode('[custom_category_attributes]');
}
add_action('woocommerce_after_shop_loop_item', 'add_custom_attributes_to_product_card', 20);








function wm_show_subcategories_only_shortcode() {
    if (!is_product_category()) return '';

    $parent_term = get_queried_object();

    if (!$parent_term || !isset($parent_term->term_id)) return '';

    // گرفتن زیردسته‌ها
    $subcategories = get_terms([
        'taxonomy'   => 'product_cat',
        'parent'     => $parent_term->term_id,
        'hide_empty' => false,
    ]);

    if (is_wp_error($subcategories) || empty($subcategories)) {
        return '';  // اینجا هیچ خروجی نداشته باشه
    }

    $output = '<div class="wm-subcat-list">';

    foreach ($subcategories as $subcategory) {
        $link = get_term_link($subcategory);
        if (is_wp_error($link)) continue;

        $output .= '<div class="wm-subcat-item">';
        $output .= '<a href="' . esc_url($link) . '" class="wm-subcat-link">' . esc_html($subcategory->name) . '</a>';
        $output .= '</div>';
    }

    $output .= '</div>';

    $output .= '
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const slider = document.querySelector(".wm-subcat-list");
        let isDown = false;
        let startX;
        let scrollLeft;

        if (!slider) return;

        slider.addEventListener("mousedown", (e) => {
            isDown = true;
            slider.classList.add("active");
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener("mouseleave", () => {
            isDown = false;
            slider.classList.remove("active");
        });

        slider.addEventListener("mouseup", () => {
            isDown = false;
            slider.classList.remove("active");
        });

        slider.addEventListener("mousemove", (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });
    });
    </script>
    ';

    return $output;
}
add_shortcode('show_subcategories', 'wm_show_subcategories_only_shortcode');







// شورتکد برای نمایش برچسب‌ها در دسته
function wm_category_tags_shortcode() {
    if (!is_product_category()) return '';

    $term = get_queried_object();
    $tag_slugs = get_term_meta($term->term_id, 'custom_tag_slugs', true);

    if (!$tag_slugs || !is_array($tag_slugs)) return '';

    $output = '<div class="wm-tag-scroll-container">';
    foreach ($tag_slugs as $slug) {
        $tag = get_term_by('slug', $slug, 'product_tag');
        if ($tag && !is_wp_error($tag)) {
            $link = get_term_link($tag);
            $output .= '<a class="wm-tag-item" href="' . esc_url($link) . '">' . esc_html($tag->name) . '</a>';
        }
    }
    $output .= '</div>';

    return $output;
}
add_shortcode('category_tags', 'wm_category_tags_shortcode');

/**
 * Set products per page to 16 for WooCommerce shop/archive pages
 */
add_filter( 'loop_shop_per_page', 'hello_elementor_products_per_page', 20 );
function hello_elementor_products_per_page( $products_per_page ) {
	return 16;
}







/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

/**
 * Add Floating Call Button
 */
function add_floating_call_button() {
    ?>
    <style>
    .floating-call-button {
        position: fixed;
        left: 0;
        top: 40%;
        transform: translateY(-50%);
        background-color: #13369D; /* رنگ اصلی سازمانی (مثل دکمه‌های خرید) */
        color: white;
        border-top-right-radius: 50px;
        border-bottom-right-radius: 50px;
        padding: 15px;
        font-size: 15px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        z-index: 9999;
        width: 60px;
        text-decoration: none;
    }

    /* بدون افکت هاور برای دکمه تماس معلق */
    .floating-call-button:hover {
        background-color: #13369D;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transform: translateY(-50%);
    }

    .floating-call-button svg {
        width: 20px;
        height: 20px;
        fill: white;
        flex-shrink: 0;
        transform: scaleX(-1); /* جهت معکوس */
    }

    .floating-call-button .call-text {
        font-size: 15px;
        white-space: nowrap;
    }

    /* Modal Styles */
    .phone-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 99999;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .phone-modal {
        position: fixed;
        bottom: -100%;
        left: 50%;
        transform: translateX(-50%);
        width: 90%;
        max-width: 500px;
        background: white;
        border-radius: 20px 20px 0 0;
        padding: 25px;
        z-index: 100000;
        transition: bottom 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
    }

    .phone-modal.active {
        bottom: 0;
    }

    .phone-modal-overlay.active {
        display: block;
        opacity: 1;
    }

    .phone-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .phone-modal-title {
        font-size: 20px;
        font-weight: 600;
        color: #333;
    }

    .phone-modal-close {
        cursor: pointer;
        padding: 5px;
    }

    .phone-modal-close svg {
        width: 24px;
        height: 24px;
        fill: #666;
        transition: fill 0.3s ease;
    }

    .phone-modal-close:hover svg {
        fill: #333;
    }

    .phone-numbers-list {
        display: grid;
        gap: 15px;
    }

    .phone-number-item {
        display: flex;
        align-items: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 12px;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
    }

    .phone-number-item:hover {
        background: #edf2f7;
        transform: translateY(-2px);
    }

    .phone-number-icon {
        margin-right: 15px;
    }

    .phone-number-icon svg {
        width: 24px;
        height: 24px;
        fill: #13369D;
    }

    .phone-number-details {
        flex: 1;
    }

    .phone-number {
		padding-right:12px;
        font-size: 17px;
        font-weight: 600;
        color: #2d3748;
        direction: ltr;
        display: inline-block;
    }

    .phone-label {
        font-size: 14px;
        color: #718096;
        margin-top: 2px;
    }

    .phone-modal-title{
        font-weight: 900 !important; 
    }
    .phone-number-details{
        display: flex;
        justify-content: space-between;
    }
    .phone-number{
        align-items: center !important;
    }
    .phone-label{
        font-weight: 700 !important; 
    }
    </style>

    <a href="#" id="floatingCallButton" class="floating-call-button">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.54.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.25a1 1 0 011 1 11.36 11.36 0 00.57 3.54 1 1 0 01-.21 1.11l-2.2 2.2z"/>
        </svg>
    </a>

    <!-- Modal Structure -->
    <div class="phone-modal-overlay">
        <div class="phone-modal">
            <div class="phone-modal-header">
                <div class="phone-modal-title">شماره‌های تماس</div>
                <div class="phone-modal-close">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </div>
            </div>
            <div class="phone-numbers-list">
                <!-- تلفن ثابت -->
                <a href="tel:02188227800" class="phone-number-item">
                    <div class="phone-number-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.54.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.25a1 1 0 011 1 11.36 11.36 0 00.57 3.54 1 1 0 01-.21 1.11l-2.2 2.2z"/>
                        </svg>
                    </div>
                    <div class="phone-number-details">
                        <div class="phone-number">۰۲۱۸۸۲۲۷۸۰۰-۹</div>
                        <div class="phone-label">تلفن ثابت</div>
                    </div>
                </a>

                <!-- واتساپ -->
                <a href="https://wa.me/989907733347" target="_blank" class="phone-number-item">
                    <div class="phone-number-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M20.52 3.48A11.78 11.78 0 0012.04 0C5.56 0 .32 5.24.32 11.72a11.7 11.7 0 001.6 5.96L0 24l6.52-1.88a11.83 11.83 0 005.52 1.4h0c6.48 0 11.72-5.24 11.72-11.72a11.65 11.65 0 00-3.24-8.32zM12.04 21.4h-.01a9.7 9.7 0 01-4.96-1.36l-.36-.21-3.88 1.12 1.12-3.78-.24-.4a9.66 9.66 0 01-1.48-5.16c0-5.36 4.36-9.72 9.74-9.72a9.63 9.63 0 016.88 2.84 9.6 9.6 0 012.84 6.88c0 5.36-4.36 9.72-9.64 9.72zm5.32-7.24c-.28-.14-1.64-.8-1.9-.88-.26-.1-.44-.14-.62.14-.18.26-.72.88-.88 1.06-.16.18-.32.2-.6.06-.28-.14-1.2-.44-2.28-1.4-.84-.76-1.4-1.7-1.56-1.98-.16-.28-.02-.44.12-.58.12-.12.28-.32.42-.48.14-.16.18-.26.28-.44.08-.18.04-.34-.02-.48-.06-.14-.62-1.5-.84-2.06-.22-.52-.44-.46-.62-.46h-.52c-.18 0-.48.06-.74.34-.26.26-1 1-1 2.42 0 1.42 1.02 2.8 1.16 2.98.14.18 2 3.06 4.84 4.28.68.3 1.2.48 1.62.62.68.22 1.3.18 1.78.1.54-.08 1.64-.66 1.88-1.3.24-.64.24-1.18.16-1.3-.08-.12-.26-.18-.54-.32z"/>
                        </svg>
                    </div>
                    <div class="phone-number-details">
                        <div class="phone-number">۰۹۹۰۷۷۳۳۳۴۷</div>
                        <div class="phone-label">واتساپ</div>
                    </div>
                </a>

                <!-- بله -->
                <a href="https://ble.ir/09907733347" target="_blank" class="phone-number-item">
                    <div class="phone-number-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.54.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.25a1 1 0 011 1 11.36 11.36 0 00.57 3.54 1 1 0 01-.21 1.11l-2.2 2.2z"/>
                        </svg>
                    </div>
                    <div class="phone-number-details">
                        <div class="phone-number">۰۹۹۰۷۷۳۳۳۴۷</div>
                        <div class="phone-label">بله</div>
                    </div>
                </a>

                <!-- تلگرام -->
                <a href="https://t.me/PardisStore_official" target="_blank" class="phone-number-item">
                    <div class="phone-number-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M3 3l18 9-18 9 4-9-4-9zm4.5 5.25L6 12l1.5 3.75L15 12 7.5 8.25z"/>
                        </svg>
                    </div>
                    <div class="phone-number-details">
                        <div class="phone-number">@PardisStore_official</div>
                        <div class="phone-label">تلگرام</div>
                    </div>
                </a>

                <!-- اینستاگرام -->
                <a href="https://instagram.com/pardisstore_official" target="_blank" class="phone-number-item">
                    <div class="phone-number-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm10 2a3 3 0 013 3v10a3 3 0 01-3 3H7a3 3 0 01-3-3V7a3 3 0 013-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-3a1.5 1.5 0 100 3 1.5 1.5 0 000-3z"/>
                        </svg>
                    </div>
                    <div class="phone-number-details">
                        <div class="phone-number">@pardisstore_official</div>
                        <div class="phone-label">اینستاگرام</div>
                    </div>
                </a>
                <a href="https://maps.app.goo.gl/XED8XH1f139ZJETWA" target="_blank" class="phone-number-item">
                    <div class="phone-number-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 2C8.69 2 6 4.69 6 8c0 4.2 6 12 6 12s6-7.8 6-12c0-3.31-2.69-6-6-6zm0 8.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 5.5 12 5.5s2.5 1.12 2.5 2.5S13.38 10.5 12 10.5z"/>
                        </svg>
                    </div>
                    <div class="phone-number-details">
                        <div class="phone-number">مپ</div>
                        <div class="phone-label">مسیریابی</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('floatingCallButton');
        const modal = document.querySelector('.phone-modal');
        const overlay = document.querySelector('.phone-modal-overlay');
        const closeBtn = document.querySelector('.phone-modal-close');
        const tamasElements = document.querySelectorAll('.tamas');

        // Function to open modal
        function openModal(e) {
            e.preventDefault();
            overlay.classList.add('active');
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        }

        // Modal functionality
        btn.addEventListener('click', openModal);
        
        // Add click event to all elements with 'tamas' class
        tamasElements.forEach(element => {
            element.addEventListener('click', openModal);
        });

        function closeModal() {
            modal.classList.remove('active');
            setTimeout(() => {
                overlay.classList.remove('active');
            }, 300);
        }

        closeBtn.addEventListener('click', closeModal);
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closeModal();
            }
        });
    });
    </script>
    <?php
}
add_action('wp_footer', 'add_floating_call_button');


/**
 * Product image URL at original upload size (same as single product gallery).
 *
 * @param WC_Product $product Product or variation.
 * @return string
 */
function hello_elementor_get_product_image_url( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return wc_placeholder_img_src( 'full' );
	}

	$image_id = (int) $product->get_image_id();
	if ( $image_id <= 0 ) {
		return wc_placeholder_img_src( 'full' );
	}

	$url = wp_get_attachment_url( $image_id );
	if ( ! $url ) {
		$url = wp_get_attachment_image_url( $image_id, 'full' );
	}

	if ( ! $url ) {
		$url = wc_placeholder_img_src( 'full' );
	}

	return apply_filters( 'hello_elementor_product_image_url', $url, $product, $image_id );
}

/**
 * Default warranty label when product has no custom warranty meta.
 *
 * @return string
 */
function hello_elementor_get_cart_default_warranty_text() {
	return apply_filters(
		'hello_elementor_cart_default_warranty_text',
		__( 'اصالت و سلامت فیزیکی کالا', 'hello-elementor' )
	);
}

/**
 * Warranty text from product meta (same source as single product features).
 *
 * @param int $product_id Product ID.
 * @return string
 */
function hello_elementor_get_product_warranty_text( $product_id ) {
	$product_id = absint( $product_id );
	if ( $product_id <= 0 ) {
		return '';
	}

	$warranty = get_post_meta( $product_id, '_warranty', true );
	if ( is_string( $warranty ) && '' !== trim( $warranty ) ) {
		return trim( $warranty );
	}

	$warranty_title = get_post_meta( $product_id, '_hello_warranty_title', true );
	if ( is_string( $warranty_title ) && '' !== trim( wp_strip_all_tags( $warranty_title ) ) ) {
		return trim( wp_strip_all_tags( $warranty_title ) );
	}

	return '';
}

/**
 * Stock label for cart item meta row.
 *
 * @param WC_Product $product Product object.
 * @return string
 */
function hello_elementor_get_cart_item_stock_label( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return '';
	}

	if ( ! $product->is_in_stock() ) {
		return __( 'ناموجود', 'hello-elementor' );
	}

	$stock_qty = $product->get_stock_quantity();
	if ( null !== $stock_qty && $stock_qty > 0 ) {
		return sprintf(
			/* translators: %s: stock quantity */
			__( 'موجود در انبار (%s عدد)', 'hello-elementor' ),
			number_format_i18n( $stock_qty )
		);
	}

	return __( 'موجود در انبار', 'hello-elementor' );
}

/**
 * Variation color/label for cart item pill.
 *
 * @param array<string,mixed> $cart_item Cart line item.
 * @return array{label:string,color:string}|null
 */
function hello_elementor_get_cart_item_variation_display( $cart_item ) {
	if ( empty( $cart_item['variation'] ) || ! is_array( $cart_item['variation'] ) ) {
		return null;
	}

	$color_map = array(
		'مشکی'       => '#1a1a1a',
		'black'      => '#1a1a1a',
		'سفید'       => '#f5f5f5',
		'white'      => '#f5f5f5',
		'آبی'        => '#2563eb',
		'blue'       => '#2563eb',
		'قرمز'       => '#dc2626',
		'red'        => '#dc2626',
		'سبز'        => '#16a34a',
		'green'      => '#16a34a',
		'طلایی'      => '#d4af37',
		'gold'       => '#d4af37',
		'نقره‌ای'    => '#c0c0c0',
		'silver'     => '#c0c0c0',
		'خاکستری'    => '#6b7280',
		'gray'       => '#6b7280',
		'grey'       => '#6b7280',
	);

	foreach ( $cart_item['variation'] as $attr_value ) {
		$label = wc_clean( wp_strip_all_tags( (string) $attr_value ) );
		if ( '' === $label ) {
			continue;
		}

		$key = strtolower( trim( $label ) );
		$color = isset( $color_map[ $label ] ) ? $color_map[ $label ] : ( isset( $color_map[ $key ] ) ? $color_map[ $key ] : '#d1d5db' );

		return array(
			'label' => $label,
			'color' => $color,
		);
	}

	return null;
}

/**
 * Currency label for cart prices (text, not SVG — survives wp_kses_post).
 *
 * @return string
 */
function hello_elementor_get_cart_currency_label() {
	return apply_filters( 'hello_elementor_cart_currency_label', __( 'تومان', 'hello-elementor' ) );
}

/**
 * Format cart price amount with thousand separators (every 3 digits).
 *
 * @param float|int|string $amount Price amount.
 * @return string
 */
function hello_elementor_format_cart_price_amount( $amount ) {
	$amount = max( 0, (float) $amount );

	$decimals      = function_exists( 'wc_get_price_decimals' ) ? (int) wc_get_price_decimals() : 0;
	$decimal_sep   = function_exists( 'wc_get_price_decimal_separator' ) ? wc_get_price_decimal_separator() : '.';
	$thousand_sep  = function_exists( 'wc_get_price_thousand_separator' ) ? wc_get_price_thousand_separator() : ',';
	if ( '' === $thousand_sep ) {
		$thousand_sep = ',';
	}

	$formatted = number_format( $amount, $decimals, $decimal_sep, $thousand_sep );

	if ( function_exists( 'convert_to_persian_number' ) ) {
		$formatted = convert_to_persian_number( $formatted );
	}

	return $formatted;
}

/**
 * Format cart price with Persian digits and visible currency unit.
 *
 * @param float|int|string $amount Price amount.
 * @param array<string,string> $args Optional prefix (e.g. "- ").
 * @return string Safe HTML.
 */
function hello_elementor_format_cart_price_html( $amount, $args = array() ) {
	$prefix    = isset( $args['prefix'] ) ? (string) $args['prefix'] : '';
	$formatted = hello_elementor_format_cart_price_amount( $amount );

	return sprintf(
		'%s<span class="cart-price-amount">%s</span> <span class="cart-price-currency">%s</span>',
		esc_html( $prefix ),
		esc_html( $formatted ),
		esc_html( hello_elementor_get_cart_currency_label() )
	);
}

/**
 * Cart page fragments for AJAX updates (no full page reload).
 *
 * @return array<string,mixed>
 */
function hello_elementor_get_pardis_cart_page_payload() {
	$empty_payload = array(
		'is_empty'              => true,
		'count'                 => 0,
		'total_items_badge'     => '۰ ' . __( 'کالا', 'hello-elementor' ),
		'summary_items_count'   => __( 'قیمت کالاها (۰)', 'hello-elementor' ),
		'summary_original_html' => hello_elementor_format_cart_price_html( 0 ),
		'summary_discount_html' => '',
		'summary_total_html'    => hello_elementor_format_cart_price_html( 0 ),
		'summary_profit_html'   => '',
		'show_profit'           => false,
		'items'                 => array(),
	);

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $empty_payload;
	}

	$cart = WC()->cart;
	$cart->calculate_totals();

	if ( $cart->is_empty() ) {
		return $empty_payload;
	}

	$items_count = (int) $cart->get_cart_contents_count();
	$subtotal    = (float) $cart->get_subtotal();
	$total       = (float) $cart->get_total( 'edit' );
	$regular_subtotal = 0.0;
	$items_data  = array();

	foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
		$product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
		if ( ! $product || ! $product->exists() ) {
			continue;
		}

		$quantity      = max( 1, (int) $cart_item['quantity'] );
		$regular_price = (float) $product->get_regular_price();
		$sale_price    = (float) $product->get_price();
		$line_regular  = $regular_price > 0 ? (int) round( $regular_price * $quantity ) : 0;
		$line_price    = (int) round( (float) $cart_item['line_total'] );
		if ( $line_price <= 0 ) {
			$line_price = (int) round( $sale_price * $quantity );
		}
		$regular_subtotal += $line_regular > 0 ? $line_regular : ( $sale_price * $quantity );

		$items_data[ $cart_item_key ] = array(
			'quantity'            => $quantity,
			'quantity_display'    => number_format_i18n( $quantity ),
			'line_price'          => $line_price,
			'line_regular'        => $line_regular > 0 ? $line_regular : $line_price,
			'line_price_html'     => hello_elementor_format_cart_price_html( $line_price ),
			'line_regular_html'   => ( $line_regular > $line_price ) ? hello_elementor_format_cart_price_html( $line_regular ) : '',
			'has_line_discount'   => $line_regular > $line_price,
		);
	}
	$discount = max( 0, $regular_subtotal - $subtotal );

	return array(
		'is_empty'              => false,
		'count'                 => $items_count,
		'total_items_badge'     => number_format_i18n( $items_count ) . ' ' . __( 'کالا', 'hello-elementor' ),
		'summary_items_count'   => sprintf(
			/* translators: %s: items count */
			__( 'قیمت کالاها (%s)', 'hello-elementor' ),
			number_format_i18n( $items_count )
		),
		'summary_original_html' => hello_elementor_format_cart_price_html( $subtotal ),
		'summary_discount_html' => $discount > 0 ? hello_elementor_format_cart_price_html( $discount, array( 'prefix' => '- ' ) ) : hello_elementor_format_cart_price_html( 0 ),
		'summary_total_html'    => hello_elementor_format_cart_price_html( $total ),
		'summary_profit_html'   => $discount > 0 ? hello_elementor_format_cart_price_html( $discount ) : '',
		'show_profit'           => $discount > 0,
		'items'                 => $items_data,
	);
}

/**
 * Build header cart drawer payload.
 *
 * @return array<string,mixed>
 */
function hello_elementor_get_header_cart_payload() {
	$payload = [
		'count'         => 0,
		'subtotal_html' => '۰ تومان',
		'total_html'    => '۰ تومان',
		'items_html'    => '<div class="cart-empty-state">سبد خرید شما خالی است.</div>',
	];

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $payload;
	}

	$cart = WC()->cart;
	$payload['count'] = (int) $cart->get_cart_contents_count();
	$payload['subtotal_html'] = wc_price( $cart->get_subtotal() );
	$payload['total_html']    = $cart->get_cart_total();

	$items = $cart->get_cart();
	if ( empty( $items ) ) {
		return $payload;
	}

	ob_start();
	foreach ( $items as $cart_item_key => $cart_item ) {
		$product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
		if ( ! $product || ! $product->exists() ) {
			continue;
		}

		$product_name  = $product->get_name();
		$product_image = hello_elementor_get_product_image_url( $product );
		$quantity     = max( 1, (int) $cart_item['quantity'] );
		$line_subtotal = WC()->cart->get_product_subtotal( $product, $quantity );
		?>
		<article class="cart-item" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>">
			<div class="cart-item-image-wrap">
				<img alt="<?php echo esc_attr( $product_name ); ?>" class="cart-item-image" src="<?php echo esc_url( $product_image ); ?>" />
			</div>
			<div class="cart-item-details">
				<div class="cart-item-head">
					<div>
						<h3 class="cart-item-title"><?php echo esc_html( $product_name ); ?></h3>
						<?php
						$drawer_services = function_exists( 'hello_elementor_get_cart_item_services' )
							? hello_elementor_get_cart_item_services( $cart_item )
							: array();
						if ( ! empty( $drawer_services ) ) :
							?>
							<ul class="cart-item-services cart-item-services--compact">
								<?php foreach ( $drawer_services as $drawer_service ) : ?>
									<li class="cart-item-services__item">
										<span class="cart-item-services__name"><?php echo esc_html( $drawer_service['name'] ); ?></span>
										<?php if ( $drawer_service['price'] > 0 ) : ?>
											<span class="cart-item-services__price">+ <?php echo esc_html( number_format_i18n( $drawer_service['price'] ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
					<button class="cart-item-delete" type="button" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>" aria-label="<?php echo esc_attr__( 'حذف محصول', 'hello-elementor' ); ?>">
						<span class="material-symbols-outlined" aria-hidden="true">delete</span>
					</button>
				</div>
				<div class="cart-item-foot">
					<div class="cart-item-price"><?php echo wp_kses_post( $line_subtotal ); ?></div>
					<div class="cart-qty-control">
						<button class="qty-button" type="button" data-op="inc" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>" aria-label="<?php echo esc_attr__( 'افزایش تعداد', 'hello-elementor' ); ?>">
							<span class="material-symbols-outlined" aria-hidden="true">add</span>
						</button>
						<span class="qty-value"><?php echo esc_html( $quantity ); ?></span>
						<button class="qty-button" type="button" data-op="dec" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>" aria-label="<?php echo esc_attr__( 'کاهش تعداد', 'hello-elementor' ); ?>">
							<span class="material-symbols-outlined" aria-hidden="true">remove</span>
						</button>
					</div>
				</div>
			</div>
		</article>
		<?php
	}
	$items_html = trim( ob_get_clean() );
	if ( '' !== $items_html ) {
		$payload['items_html'] = $items_html;
	}

	return $payload;
}

/**
 * AJAX: return header cart drawer data.
 */
function hello_elementor_ajax_header_cart_data() {
	check_ajax_referer( 'hello_header_cart_nonce', 'nonce' );
	wp_send_json_success( hello_elementor_get_header_cart_payload() );
}
add_action( 'wp_ajax_hello_header_cart_data', 'hello_elementor_ajax_header_cart_data' );
add_action( 'wp_ajax_nopriv_hello_header_cart_data', 'hello_elementor_ajax_header_cart_data' );

/**
 * AJAX: update cart item quantity/remove from header drawer.
 */
function hello_elementor_ajax_header_cart_update() {
	check_ajax_referer( 'hello_header_cart_nonce', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( [ 'message' => 'Cart unavailable.' ], 400 );
	}

	$cart_item_key = isset( $_POST['cart_item_key'] ) ? wc_clean( wp_unslash( $_POST['cart_item_key'] ) ) : '';
	$op            = isset( $_POST['op'] ) ? wc_clean( wp_unslash( $_POST['op'] ) ) : '';

	if ( '' === $cart_item_key ) {
		wp_send_json_error( [ 'message' => 'Missing cart item key.' ], 400 );
	}

	$cart = WC()->cart;
	$item = $cart->get_cart_item( $cart_item_key );
	if ( ! $item ) {
		wp_send_json_error( [ 'message' => 'Cart item not found.' ], 404 );
	}

	$current_qty = max( 1, (int) $item['quantity'] );

	if ( 'remove' === $op ) {
		$cart->remove_cart_item( $cart_item_key );
	} elseif ( 'inc' === $op ) {
		$cart->set_quantity( $cart_item_key, $current_qty + 1, true );
	} elseif ( 'dec' === $op ) {
		if ( $current_qty <= 1 ) {
			$cart->remove_cart_item( $cart_item_key );
		} else {
			$cart->set_quantity( $cart_item_key, $current_qty - 1, true );
		}
	}

	$cart->calculate_totals();

	$payload = hello_elementor_get_header_cart_payload();

	if ( ! empty( $_POST['pardis_cart'] ) ) {
		$payload['page'] = hello_elementor_get_pardis_cart_page_payload();
	}

	wp_send_json_success( $payload );
}
add_action( 'wp_ajax_hello_header_cart_update', 'hello_elementor_ajax_header_cart_update' );
add_action( 'wp_ajax_nopriv_hello_header_cart_update', 'hello_elementor_ajax_header_cart_update' );






function remove_external_vazirmatn() {
    wp_dequeue_style('iranYekan');
    wp_deregister_style('iranYekan');
}
add_action('wp_enqueue_scripts', 'remove_external_vazirmatn', 100);














/**
 * Add Product ID column to WooCommerce products list and enable click-to-copy (single-file, place in theme's functions.php).
 * Usage: paste this entire block into your theme's functions.php (or a site-specific plugin).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add a new "Product ID" column after the checkbox column.
 */
add_filter( 'manage_edit-product_columns', function ( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'cb' === $key ) {
			$new['apidc_product_id'] = __( 'Product ID', 'admin-product-id-copy' );
		}
	}
	return $new;
}, 15 );

/**
 * Render the Product ID column content.
 */
add_action( 'manage_product_posts_custom_column', function ( $column, $post_id ) {
	if ( 'apidc_product_id' !== $column ) {
		return;
	}

	$label = esc_html( $post_id );
	$title = esc_attr__( 'Click to copy ID', 'admin-product-id-copy' );

	// Accessible clickable element: role=button, tabindex, aria-label
	printf(
		'<span class="apidc-copy-product-id" data-id="%1$s" title="%2$s" tabindex="0" role="button" aria-label="%3$s">%4$s</span>',
		esc_attr( $post_id ),
		$title,
		esc_attr__( 'Copy product ID', 'admin-product-id-copy' ),
		$label
	);
}, 10, 2 );

/**
 * Enqueue inline JS & CSS only on the Products list admin screen.
 */
add_action( 'admin_enqueue_scripts', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-product' !== $screen->id ) {
		return;
	}

	/* Register a dummy script handle so we can add inline JS without external file. */
	$handle = 'apidc-admin-inline-js';
	wp_register_script( $handle, '' ); // no src, we'll provide inline script
	wp_enqueue_script( $handle );

	$js = <<<'JS'
(function () {
	'use strict';

	function fallbackCopyTextToClipboard(text) {
		var textArea = document.createElement("textarea");
		textArea.value = text;
		textArea.style.position = "fixed";
		textArea.style.top = 0;
		textArea.style.left = 0;
		textArea.style.width = '2em';
		textArea.style.height = '2em';
		textArea.style.padding = 0;
		textArea.style.border = 'none';
		textArea.style.outline = 'none';
		textArea.style.boxShadow = 'none';
		textArea.style.background = 'transparent';
		document.body.appendChild(textArea);
		textArea.focus();
		textArea.select();

		try {
			var successful = document.execCommand('copy');
			document.body.removeChild(textArea);
			return successful;
		} catch (err) {
			document.body.removeChild(textArea);
			return false;
		}
	}

	function copyText(text, el) {
		if (!text) return;
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text).then(function () {
				flash(el);
			}).catch(function () {
				if (fallbackCopyTextToClipboard(text)) flash(el);
			});
		} else {
			if (fallbackCopyTextToClipboard(text)) flash(el);
		}
	}

	function flash(el) {
		if (!el) return;
		el.classList.add('apidc-copied');
		var oldTitle = el.getAttribute('title') || '';
		el.setAttribute('title', 'Copied!');
		setTimeout(function () {
			el.classList.remove('apidc-copied');
			el.setAttribute('title', oldTitle);
		}, 900);
	}

	function onClickHandler(e) {
		var t = e.target;
		// closest support fallback
		var el = (t.closest) ? t.closest('.apidc-copy-product-id') : (t.classList && t.classList.contains('apidc-copy-product-id') ? t : null);
		if (!el) return;
		var id = el.getAttribute('data-id');
		copyText(id, el);
	}

	function onKeydownHandler(e) {
		// support Enter and Space for accessibility
		if (e.key === 'Enter' || e.key === ' ') {
			var el = e.target;
			if (el && el.classList && el.classList.contains('apidc-copy-product-id')) {
				e.preventDefault();
				var id = el.getAttribute('data-id');
				copyText(id, el);
			}
		}
	}

	document.addEventListener('click', onClickHandler, false);
	document.addEventListener('keydown', onKeydownHandler, false);
})();
JS;

	wp_add_inline_script( $handle, $js );

	/* Register a dummy style handle so we can output inline CSS */
	$style_handle = 'apidc-admin-inline-css';
	wp_register_style( $style_handle, '' );
	wp_enqueue_style( $style_handle );

	$css = '
	.apidc-copy-product-id { cursor: pointer; text-decoration: underline; }
	.apidc-copied { outline: 2px solid #46b450; padding: 0 3px; border-radius: 3px; }
	';
	wp_add_inline_style( $style_handle, $css );
} );

/**
 * Optional: make the column sortable by ID (so clicking header sorts by ID).
 * If you do not want sortable behavior, comment out or remove this block.
 */
add_filter( 'manage_edit-product_sortable_columns', function ( $columns ) {
	$columns['apidc_product_id'] = 'ID';
	return $columns;
} );

add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() ) {
		return;
	}
	$orderby = isset( $_GET['orderby'] ) ? sanitize_text_field( wp_unslash( $_GET['orderby'] ) ) : '';
	$post_type = isset( $_GET['post_type'] ) ? sanitize_text_field( wp_unslash( $_GET['post_type'] ) ) : '';
	if ( 'product' === $post_type && 'ID' === $orderby ) {
		// orderby ID is supported by WP_Query via 'ID' key
		$query->set( 'orderby', 'ID' );
		// preserve order param if provided
	}
}, 10, 1 );

