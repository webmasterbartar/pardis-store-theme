<?php
/**
 * پیش‌نمایش صفحه سبد خرید با هدر و فوتر واقعی سایت (وردپرس).
 *
 * آدرس: /wp-content/themes/hello-elementor/sabadkharid/sabad.php
 *
 * @package HelloElementor
 */

$wp_load = dirname( __DIR__, 4 ) . '/wp-load.php';

if ( ! is_readable( $wp_load ) ) {
	die( 'wp-load.php not found.' );
}

require $wp_load;

get_header();

include get_theme_file_path( 'sabadkharid/cart-content.php' );

get_footer();
