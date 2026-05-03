<?php
/**
 * Pagination Template
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

global $wp_query;

if ( $wp_query->max_num_pages <= 1 ) {
	return;
}

$current_page = max( 1, $wp_query->get( 'paged' ) );
$total_pages = $wp_query->max_num_pages;

// Calculate page range to show
$show_pages = 5;
$start_page = max( 1, $current_page - floor( $show_pages / 2 ) );
$end_page = min( $total_pages, $start_page + $show_pages - 1 );

// Adjust start if we're near the end
if ( $end_page - $start_page < $show_pages - 1 ) {
	$start_page = max( 1, $end_page - $show_pages + 1 );
}

// Get base URL - preserve all query parameters except paged
// Use get_pagenum_link which preserves all query parameters
$base_url = get_pagenum_link( 1, false );
// Remove paged parameter if it exists
$base_url = remove_query_arg( 'paged', $base_url );
?>

<div class="pagination">
	
	<?php
	// Previous button
	if ( $current_page > 1 ) :
		$prev_page = $current_page - 1;
		if ( $prev_page === 1 ) {
			$prev_url = $base_url;
		} else {
			$prev_url = add_query_arg( 'paged', $prev_page, $base_url );
		}
		?>
		<a href="<?php echo esc_url( $prev_url ); ?>" class="pagination-button">
			&lt;
		</a>
	<?php else : ?>
		<span class="pagination-button" style="opacity: 0.5; cursor: not-allowed;">&lt;</span>
	<?php endif; ?>

	<?php
	// First page
	if ( $start_page > 1 ) :
		?>
		<a href="<?php echo esc_url( $base_url ); ?>" class="pagination-button <?php echo $current_page === 1 ? 'active' : ''; ?>">
			1
		</a>
		<?php if ( $start_page > 2 ) : ?>
			<span class="pagination-ellipsis">...</span>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	// Page numbers
	for ( $i = $start_page; $i <= $end_page; $i++ ) :
		if ( $i === 1 ) {
			$page_url = $base_url;
		} else {
			$page_url = add_query_arg( 'paged', $i, $base_url );
		}
		?>
		<a 
			href="<?php echo esc_url( $page_url ); ?>" 
			class="pagination-button <?php echo $current_page === $i ? 'active' : ''; ?>"
		>
			<?php echo esc_html( $i ); ?>
		</a>
	<?php endfor; ?>

	<?php
	// Last page
	if ( $end_page < $total_pages ) :
		$last_url = add_query_arg( 'paged', $total_pages, $base_url );
		?>
		<?php if ( $end_page < $total_pages - 1 ) : ?>
			<span class="pagination-ellipsis">...</span>
		<?php endif; ?>
		<a href="<?php echo esc_url( $last_url ); ?>" class="pagination-button <?php echo $current_page === $total_pages ? 'active' : ''; ?>">
			<?php echo esc_html( $total_pages ); ?>
		</a>
	<?php endif; ?>

	<?php
	// Next button
	if ( $current_page < $total_pages ) :
		$next_url = add_query_arg( 'paged', $current_page + 1, $base_url );
		?>
		<a href="<?php echo esc_url( $next_url ); ?>" class="pagination-button">
			&gt;
		</a>
	<?php else : ?>
		<span class="pagination-button" style="opacity: 0.5; cursor: not-allowed;">&gt;</span>
	<?php endif; ?>

</div>

