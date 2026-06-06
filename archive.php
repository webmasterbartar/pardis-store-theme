<?php
/**
 * Blog archive – category, tag, author, date.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

include get_theme_file_path( 'magazine/archive-content.php' );

get_footer();
