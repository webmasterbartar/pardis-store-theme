<?php
/**
 * The template for displaying single products - ProTech Design
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header( 'shop' );
?>

<main class="woocommerce-product-page-wrapper flex-1">
	
	<?php
	/**
	 * Hook: woocommerce_before_main_content
	 *
	 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
	 * @hooked woocommerce_breadcrumb - 20
	 */
	do_action( 'woocommerce_before_main_content' );
	?>

	<div class="layout-content-container">
		
		<?php
		/**
		 * Custom Breadcrumb
		 */
		?>
		<div class="flex flex-wrap gap-2">
			<a class="text-text-secondary hover:text-primary text-sm font-medium transition-colors" href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
			<span class="text-text-secondary text-sm font-medium">/</span>
			<?php
			$terms = wp_get_post_terms( get_the_ID(), 'product_cat' );
			if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
				$term = $terms[0];
				?>
				<a class="text-text-secondary hover:text-primary text-sm font-medium transition-colors" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
				<span class="text-text-secondary text-sm font-medium">/</span>
				<?php
			}
			?>
			<span class="text-text-primary text-sm font-medium"><?php the_title(); ?></span>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();
			global $product;
			?>

			<div class="single-product-main-grid">
				
				<!-- Main Content Area (7 columns on desktop) -->
				<div class="single-product-content">
					
					<?php
					/**
					 * Product Images and Info Section
					 */
					?>
					<section class="product-images-info-section">
						<div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
							
							<div class="product-gallery-column flex flex-col gap-4">
								<?php
								/**
								 * Hook: woocommerce_before_single_product_summary
								 *
								 * @hooked woocommerce_show_product_sale_flash - 10
								 * @hooked woocommerce_show_product_images - 20
								 */
								do_action( 'woocommerce_before_single_product_summary' );
								?>

								<?php
								// Desktop-only product meta under gallery.
								if ( wp_is_mobile() === false ) :
									hello_elementor_custom_single_product_meta( true );
								endif;
								?>
							</div>

							<div class="product-info-wrapper flex flex-col gap-6">
								
								<?php
								/**
								 * Hook: woocommerce_single_product_summary
								 *
								 * @hooked woocommerce_template_single_title - 5
								 * @hooked woocommerce_template_single_rating - 10
								 * @hooked woocommerce_template_single_price - 10
								 * @hooked woocommerce_template_single_excerpt - 20
								 * @hooked woocommerce_template_single_add_to_cart - 30
								 * @hooked woocommerce_template_single_meta - 40
								 * @hooked woocommerce_template_single_sharing - 50
								 */
								do_action( 'woocommerce_single_product_summary' );
								?>

							</div>

						</div>
					</section>

					<?php
					/**
					 * Features Section (Guarantee, Shipping, Payment)
					 */
					?>
					<section class="product-features-section border-y border-gray-200 py-4 sm:py-6 feature-desktop-only">
						<?php get_template_part( 'woocommerce/single-product/features' ); ?>
					</section>

					<!-- Mobile-only Features (positioned above tabs, outside gallery/info grid) -->
					<section class="product-features-section border-y border-gray-200 py-4 sm:py-6 feature-mobile-only">
						<?php get_template_part( 'woocommerce/single-product/features' ); ?>
					</section>

					<?php
					/**
					 * Product Tabs Section
					 */
					?>
					<section class="product-tabs-section">
						<?php
						/**
						 * Hook: woocommerce_after_single_product_summary
						 *
						 * @hooked woocommerce_output_product_data_tabs - 10
						 * @hooked woocommerce_upsell_display - 15
						 * @hooked woocommerce_output_related_products - 20
						 */
						do_action( 'woocommerce_after_single_product_summary' );
						?>
					</section>

				</div>

				<!-- Desktop Sidebar (3 columns, hidden on mobile) -->
				<aside class="single-product-sidebar">
					<?php get_template_part( 'woocommerce/single-product/sidebar', 'desktop' ); ?>
				</aside>

			</div>

			<?php
			/**
			 * Related Products Section (full width under main grid)
			 */
			?>
			<section class="related-products-section" id="related-products">
				<div class="related-products-inner">
					<div class="related-products-loading">
						<span class="material-symbols-outlined">hourglass_top</span>
						<span><?php esc_html_e( 'در حال بارگذاری محصولات مرتبط...', 'hello-elementor' ); ?></span>
					</div>
				</div>
			</section>

			<?php
		endwhile;
		?>

	</div>

	<?php
	/**
	 * Mobile Sticky Bottom Bar
	 */
	?>
	<div class="mobile-sticky-bottom lg:hidden sticky bottom-0 left-0 right-0 z-40 bg-background-light/90 backdrop-blur-sm border-t border-gray-200 p-4">
		<?php get_template_part( 'woocommerce/single-product/sticky', 'bottom' ); ?>
	</div>

	<?php
	/**
	 * Hook: woocommerce_after_main_content
	 *
	 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
	 */
	do_action( 'woocommerce_after_main_content' );
	?>

</main>

<?php
get_footer( 'shop' );

	/**
	 * Hook: woocommerce_after_main_content
	 *
	 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
	 */
	do_action( 'woocommerce_after_main_content' );
	?>

</main>

<?php
get_footer( 'shop' );
