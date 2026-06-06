<?php
/**
 * Blog archive pagination.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

if ( $wp_query->max_num_pages <= 1 ) {
	return;
}

$current_page = max( 1, (int) get_query_var( 'paged' ) );
$total_pages  = (int) $wp_query->max_num_pages;
$show_pages   = 5;
$start_page   = max( 1, $current_page - (int) floor( $show_pages / 2 ) );
$end_page     = min( $total_pages, $start_page + $show_pages - 1 );

if ( $end_page - $start_page < $show_pages - 1 ) {
	$start_page = max( 1, $end_page - $show_pages + 1 );
}

$base_url = get_pagenum_link( 1, false );
$base_url = remove_query_arg( 'paged', $base_url );
?>

<nav class="mag-pagination" aria-label="<?php esc_attr_e( 'صفحه‌بندی مقالات', 'hello-elementor' ); ?>">
	<?php if ( $current_page > 1 ) : ?>
		<?php
		$prev_page = $current_page - 1;
		$prev_url  = 1 === $prev_page ? $base_url : add_query_arg( 'paged', $prev_page, $base_url );
		?>
		<a class="mag-pagination__btn" href="<?php echo esc_url( $prev_url ); ?>" aria-label="<?php esc_attr_e( 'صفحه قبل', 'hello-elementor' ); ?>">
			<span class="mag-icon mag-icon--sm" aria-hidden="true">chevron_right</span>
		</a>
	<?php else : ?>
		<span class="mag-pagination__btn mag-pagination__btn--disabled" aria-hidden="true">
			<span class="mag-icon mag-icon--sm">chevron_right</span>
		</span>
	<?php endif; ?>

	<div class="mag-pagination__pages">
		<?php if ( $start_page > 1 ) : ?>
			<a class="mag-pagination__page<?php echo 1 === $current_page ? ' is-active' : ''; ?>" href="<?php echo esc_url( $base_url ); ?>">1</a>
			<?php if ( $start_page > 2 ) : ?>
				<span class="mag-pagination__ellipsis">…</span>
			<?php endif; ?>
		<?php endif; ?>

		<?php for ( $i = $start_page; $i <= $end_page; $i++ ) : ?>
			<?php
			$page_url = 1 === $i ? $base_url : add_query_arg( 'paged', $i, $base_url );
			?>
			<a class="mag-pagination__page<?php echo $current_page === $i ? ' is-active' : ''; ?>" href="<?php echo esc_url( $page_url ); ?>">
				<?php echo esc_html( (string) $i ); ?>
			</a>
		<?php endfor; ?>

		<?php if ( $end_page < $total_pages ) : ?>
			<?php if ( $end_page < $total_pages - 1 ) : ?>
				<span class="mag-pagination__ellipsis">…</span>
			<?php endif; ?>
			<?php $last_url = add_query_arg( 'paged', $total_pages, $base_url ); ?>
			<a class="mag-pagination__page<?php echo $current_page === $total_pages ? ' is-active' : ''; ?>" href="<?php echo esc_url( $last_url ); ?>">
				<?php echo esc_html( (string) $total_pages ); ?>
			</a>
		<?php endif; ?>
	</div>

	<?php if ( $current_page < $total_pages ) : ?>
		<?php $next_url = add_query_arg( 'paged', $current_page + 1, $base_url ); ?>
		<a class="mag-pagination__btn" href="<?php echo esc_url( $next_url ); ?>" aria-label="<?php esc_attr_e( 'صفحه بعد', 'hello-elementor' ); ?>">
			<span class="mag-icon mag-icon--sm" aria-hidden="true">chevron_left</span>
		</a>
	<?php else : ?>
		<span class="mag-pagination__btn mag-pagination__btn--disabled" aria-hidden="true">
			<span class="mag-icon mag-icon--sm">chevron_left</span>
		</span>
	<?php endif; ?>
</nav>
