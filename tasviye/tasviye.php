<?php
/**
 * پیش‌نمایش صفحه تسویه حساب با هدر و فوتر واقعی سایت (وردپرس).
 *
 * آدرس: /wp-content/themes/hello-elementor/tasviye/tasviye.php
 *
 * @package HelloElementor
 */

$wp_load = dirname( __DIR__, 4 ) . '/wp-load.php';

if ( ! is_readable( $wp_load ) ) {
	die( 'wp-load.php not found.' );
}

require $wp_load;

get_header();

include get_theme_file_path( 'tasviye/checkout-content.php' );

get_footer();
