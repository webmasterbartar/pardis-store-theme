<?php
/**
 * Single blog post – Pardis magazine UI.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) {
	the_post();
	include get_theme_file_path( 'magazine/single-content.php' );
}

get_footer();
