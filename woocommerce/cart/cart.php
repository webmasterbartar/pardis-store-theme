<?php
/**
 * Cart Page – Pardis custom UI
 *
 * @package HelloElementor
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );

include get_theme_file_path( 'sabadkharid/cart-content.php' );

do_action( 'woocommerce_after_cart' );
