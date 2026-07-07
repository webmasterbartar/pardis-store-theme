<?php
/**
 * The template for displaying product archives
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 */
do_action( 'woocommerce_before_main_content' );
?>

<div class="container">
	<div class="main-wrapper">
		
		<?php
		/**
		 * Filters Overlay (Mobile)
		 */
		?>
		<div id="filtersOverlay" class="filters-overlay" onclick="toggleFilters()"></div>
		
		<?php
		/**
		 * Filters Sidebar
		 */
		get_template_part( 'woocommerce/archive/filters', 'sidebar' );
		?>

		<main class="main-content">
			
			<?php
			/**
			 * Page Header
			 */
			$current_term = get_queried_object();
			$page_title = '';
			
			if ( is_product_category() && $current_term instanceof WP_Term ) {
				$page_title = $current_term->name;
			} elseif ( function_exists( 'hello_elementor_is_product_search_request' ) && hello_elementor_is_product_search_request() ) {
				$search_label = function_exists( 'hello_elementor_get_product_search_term' )
					? hello_elementor_get_product_search_term()
					: get_search_query();
				/* translators: %s: search query. */
				$page_title = sprintf( __( 'نتایج جستجو: %s', 'hello-elementor' ), $search_label );
			} elseif ( is_shop() ) {
				$page_title = woocommerce_page_title( false );
			} else {
				$page_title = woocommerce_page_title( false );
			}
			
			global $wp_query;
			$total = $wp_query->found_posts;
			$per_page = $wp_query->get( 'posts_per_page' );
			$current_page = max( 1, $wp_query->get( 'paged' ) );
			$from = ( $current_page - 1 ) * $per_page + 1;
			$to = min( $current_page * $per_page, $total );
			?>

			<div class="page-header">
				<div>
					<h1 class="page-title"><?php echo esc_html( $page_title ); ?></h1>
				</div>
				<?php if ( $total > 0 ) : ?>
					<div class="results-count">
						<span class="results-text">
							<?php
							printf(
								/* translators: 1: from, 2: to, 3: total */
								esc_html__( 'نمایش %1$d تا %2$d از %3$d نتیجه', 'hello-elementor' ),
								$from,
								$to,
								$total
							);
							?>
						</span>
					</div>
				<?php endif; ?>
			</div>

			<?php
			/**
			 * Sort Section (Desktop)
			 */
			?>
			<div class="sort-section">
				<div class="sort-buttons">
					<span class="text-gray-500 font-medium"><?php esc_html_e( 'مرتب‌سازی بر اساس:', 'hello-elementor' ); ?></span>
					<?php
					$orderby_options = array(
						'menu_order' => __( 'پیشنهادی', 'hello-elementor' ),
						'price'      => __( 'قیمت: کم به زیاد', 'hello-elementor' ),
						'price-desc' => __( 'قیمت: زیاد به کم', 'hello-elementor' ),
						'date'       => __( 'جدیدترین', 'hello-elementor' ),
					);
					
					$current_orderby = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : 'menu_order';
					
					foreach ( $orderby_options as $value => $label ) :
						$is_active = ( $current_orderby === $value );
						
						// Build base URL - remove /page/X/ and paged parameter
						$current_url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
						$current_url = preg_replace( '/\/page\/\d+\//', '/', $current_url );
						$base_url = remove_query_arg( array( 'paged', 'orderby' ), $current_url );
						
						// If button is active, remove orderby (toggle off), otherwise add it
						if ( $is_active ) {
							$url = $base_url;
						} else {
							$url = add_query_arg( 'orderby', $value, $base_url );
						}
						?>
						<a href="<?php echo esc_url( $url ); ?>" class="sort-button <?php echo $is_active ? 'active' : ''; ?>">
							<?php echo esc_html( $label ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<?php
			/**
			 * Mobile Filters & Sort
			 */
			?>
			<div class="mobile-filters">
				<button onclick="toggleFilters()" class="mobile-filter-button">
					<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path d="M4 5h16M6 12h12M10 19h4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
					</svg>
					<span><?php esc_html_e( 'فیلترها', 'hello-elementor' ); ?></span>
				</button>
				<button onclick="toggleSort()" class="mobile-filter-button">
					<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
					</svg>
					<span><?php esc_html_e( 'مرتب‌سازی', 'hello-elementor' ); ?></span>
				</button>
			</div>

			<?php
			/**
			 * Sort Dropdown (Mobile)
			 */
			?>
			<div id="sortDropdown" class="sort-dropdown hidden">
				<div class="sort-dropdown-items">
					<?php foreach ( $orderby_options as $value => $label ) : ?>
						<?php
						$is_active = ( $current_orderby === $value );
						
						// Build base URL - remove /page/X/ and paged parameter
						$current_url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
						$current_url = preg_replace( '/\/page\/\d+\//', '/', $current_url );
						$base_url = remove_query_arg( array( 'paged', 'orderby' ), $current_url );
						
						// If button is active, remove orderby (toggle off), otherwise add it
						if ( $is_active ) {
							$url = $base_url;
						} else {
							$url = add_query_arg( 'orderby', $value, $base_url );
						}
						?>
						<a href="<?php echo esc_url( $url ); ?>" class="sort-dropdown-button <?php echo $is_active ? 'active' : ''; ?>">
							<?php echo esc_html( $label ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<?php
			/**
			 * Products Grid
			 */
			if ( woocommerce_product_loop() ) :
				?>
				<div class="products-grid">
					<?php
					if ( wc_get_loop_prop( 'is_shortcode' ) ) {
						$columns = absint( wc_get_loop_prop( 'columns' ) );
						wc_set_loop_prop( 'columns', $columns );
					}

					while ( have_posts() ) {
						the_post();
						/**
						 * Hook: woocommerce_shop_loop
						 */
						do_action( 'woocommerce_shop_loop' );
						
						/**
						 * Product Card Template
						 */
						get_template_part( 'woocommerce/archive/product', 'card' );
					}
					?>
				</div>

				<?php
				/**
				 * Pagination (after products, before category description)
				 */
				get_template_part( 'woocommerce/archive/pagination' );
				?>

				<?php
				/**
				 * Category Description (after pagination)
				 */
				if ( is_product_category() && $current_term instanceof WP_Term && ! empty( $current_term->description ) ) :
					?>
					<div class="info-section">
						<?php if ( $current_term->description ) : ?>
							<div class="info-text-wrapper">
								<div class="info-text collapsed">
									<?php echo wp_kses_post( wpautop( $current_term->description ) ); ?>
								</div>
								<button class="info-toggle-btn" onclick="toggleArchiveDescription(this)">
									<span class="toggle-text-more"><?php esc_html_e( 'نمایش بیشتر', 'hello-elementor' ); ?></span>
									<span class="toggle-text-less" style="display: none;"><?php esc_html_e( 'نمایش کمتر', 'hello-elementor' ); ?></span>
									<svg class="toggle-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px; margin-right: 4px;">
										<path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
									</svg>
								</button>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

			<?php else : ?>
				<?php
				/**
				 * No products found
				 */
				do_action( 'woocommerce_no_products_found' );
				?>
			<?php endif; ?>

		</main>

	</div>
</div>

<?php
/**
 * Hook: woocommerce_after_main_content
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
?>

