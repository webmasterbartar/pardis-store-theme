<?php
/**
 * Blog posts index (when a static page is set as front page).
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

include get_theme_file_path( 'magazine/archive-content.php' );

get_footer();
