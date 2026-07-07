<?php
/**
 * Template for the front page (home).
 * Outputs the test/home design from test/asli.html.
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * آرگومان‌های wc_get_products برای محصولات تخفیف‌دار (on_sale در WC_Product_Query پشتیبانی نمی‌شود).
 *
 * @param array $args آرگومان‌های پایه.
 * @return array
 */
function hello_elementor_front_page_on_sale_query_args( array $args ) {
	unset( $args['on_sale'] );

	if ( ! function_exists( 'wc_get_product_ids_on_sale' ) ) {
		$args['include'] = array( 0 );
		return $args;
	}

	$sale_ids = array_values( array_filter( array_map( 'absint', (array) wc_get_product_ids_on_sale() ) ) );
	$args['include'] = ! empty( $sale_ids ) ? $sale_ids : array( 0 );

	return $args;
}

/**
 * آیا محصول واقعاً تخفیف دارد؟
 *
 * @param WC_Product $product محصول.
 * @return bool
 */
function hello_elementor_front_page_product_is_discounted( $product ) {
	if ( ! is_object( $product ) || ! method_exists( $product, 'is_on_sale' ) || ! $product->is_on_sale() ) {
		return false;
	}

	if ( $product->is_type( 'variable' ) || $product->is_type( 'grouped' ) ) {
		return true;
	}

	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();

	return $regular > 0 && $sale > 0 && $sale < $regular;
}

get_header();

$test_file = get_template_directory() . '/test/asli.html';
if ( ! file_exists( $test_file ) ) {
	echo '<p>' . esc_html__( 'محتوای صفحه اصلی یافت نشد.', 'hello-elementor' ) . '</p>';
	get_footer();
	return;
}

$html = file_get_contents( $test_file );
$base = get_template_directory_uri() . '/test/';

// Extract only <main>...</main>.
if ( preg_match( '/<main[^>]*>[\s\S]*?<\/main>/', $html, $m ) ) {
	$content = $m[0];

	// Fix relative asset paths (images, etc.) so they load from theme/test/.
	$content = str_replace( 'src="./', 'src="' . esc_url( $base ), $content );
	$content = str_replace( 'href="./', 'href="' . esc_url( $base ), $content );

	// اگر ووکامرس فعال است، همهٔ کاروسل‌های محصول را با محصولات واقعی جایگزین کن.
	if ( function_exists( 'wc_get_products' ) ) {

		/**
		 * پیکربندی کاروسل‌های محصول – برای تغییر دسته‌بندی یا کوئری، slug دسته را در category تنظیم کن.
		 *
		 * @param array $carousel_configs آرایهٔ تنظیمات هر کاروسل.
		 */
		$carousel_configs = apply_filters(
			'hello_elementor_front_page_carousel_configs',
			array(
			'featured'       => array(
				'title' => __( 'محصولات ویژه', 'hello-elementor' ),
				'args'  => array(
					'status'  => 'publish',
					'limit'   => 12,
					'on_sale' => true,
					'orderby' => 'date',
					'order'   => 'DESC',
				),
			),
			// لپ‌تاپ‌های ایسوس
			'smart-living-2' => array(
				'title' => __( 'لپ‌تاپ‌های ایسوس', 'hello-elementor' ),
				'args'  => array(
					'status'   => 'publish',
					'limit'    => 12,
					'category' => array( 'asus' ),
					'orderby'  => 'date',
					'order'    => 'DESC',
				),
			),
			// لپ‌تاپ‌های لنوو
			'top-rated'      => array(
				'title' => __( 'لپ‌تاپ‌های لنوو', 'hello-elementor' ),
				'args'  => array(
					'status'   => 'publish',
					'limit'    => 12,
					'category' => array( 'lenovo' ),
					'orderby'  => 'date',
					'order'    => 'DESC',
				),
			),
			// لپ‌تاپ‌های اچ‌پی
			'trending'       => array(
				'title' => __( 'لپ‌تاپ‌های اچ‌پی', 'hello-elementor' ),
				'args'  => array(
					'status'   => 'publish',
					'limit'    => 12,
					'category' => array( 'hp' ),
					'orderby'  => 'date',
					'order'    => 'DESC',
				),
			),
			// مک‌بوک‌های اپل
			'hot-deals'      => array(
				'title' => __( 'مک‌بوک‌های اپل', 'hello-elementor' ),
				'args'  => array(
					'status'   => 'publish',
					'limit'    => 12,
					'category' => array( 'apple' ),
					'orderby'  => 'date',
					'order'    => 'DESC',
				),
			),
			// لپ‌تاپ‌های ایسر
			'exclusive'      => array(
				'title' => __( 'لپ‌تاپ‌های ایسر', 'hello-elementor' ),
				'args'  => array(
					'status'    => 'publish',
					'limit'     => 12,
					'orderby'   => 'date',
					'order'     => 'DESC',
					'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
						array(
							'taxonomy' => 'product_cat',
							'field'    => 'term_id',
							'terms'    => array( 236 ),
						),
					),
				),
			),
			)
		);

		// لینک "مشاهده همه" برای هر کاروسل
		$shop_url = '';
		if ( function_exists( 'wc_get_page_id' ) ) {
			$shop_page_id = wc_get_page_id( 'shop' );
			if ( $shop_page_id && $shop_page_id > 0 ) {
				$shop_url = get_permalink( $shop_page_id );
			}
		}

		// آرشیو فروشگاه فقط محصولات تخفیف‌خورده (هوک در functions.php با hello_on_sale=1)
		$shop_on_sale_url = $shop_url ? add_query_arg( 'hello_on_sale', '1', $shop_url ) : '';

		$carousel_view_all_urls = array(
			// محصولات ویژه → صفحهٔ فروشگاه، فقط حراج
			'featured'       => $shop_on_sale_url ? $shop_on_sale_url : $shop_url,
			// لپ‌تاپ‌های ایسوس
			'smart-living-2' => 'https://www.pardisstore.com/products/laptops/asus/',
			// لپ‌تاپ‌های لنوو
			'top-rated'      => 'https://www.pardisstore.com/products/laptops/lenovo/',
			// لپ‌تاپ‌های اچ‌پی
			'trending'       => 'https://www.pardisstore.com/products/laptops/hp/',
			// مک‌بوک‌های اپل
			'hot-deals'      => 'https://www.pardisstore.com/products/laptops/apple/',
			// لپ‌تاپ‌های ایسر
			'exclusive'      => 'https://www.pardisstore.com/products/laptops/acer/',
		);

		$carousel_view_all_urls = apply_filters( 'hello_elementor_front_page_carousel_view_all_urls', $carousel_view_all_urls, $shop_url, $shop_on_sale_url );

		// فقط محصولات موجود + دارای قیمت (محصولات بدون قیمت/ناموجود نمایش داده نشوند)
		$required_product_filters = array(
			'stock_status' => 'instock',
			'meta_query'   => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_price',
					'value'   => 0,
					'compare' => '>',
					'type'    => 'NUMERIC',
				),
			),
		);

		foreach ( $carousel_configs as $carousel_id => $config ) {
			$base_args   = $config['args'];
			$sale_only   = ( 'featured' === $carousel_id ) || ! empty( $base_args['on_sale'] );
			if ( $sale_only ) {
				$base_args = hello_elementor_front_page_on_sale_query_args( $base_args );
			}
			if ( ! isset( $base_args['status'] ) ) {
				$base_args['status'] = 'publish';
			}
			if ( ! isset( $base_args['orderby'] ) ) {
				$base_args['orderby'] = 'date';
			}
			if ( ! isset( $base_args['order'] ) ) {
				$base_args['order'] = 'DESC';
			}

			$target_limit = isset( $base_args['limit'] ) ? (int) $base_args['limit'] : 12;
			if ( $target_limit < 1 ) {
				$target_limit = 12;
			}

			// 1) ابتدا: فقط محصولات موجود + قیمت‌دار از همان کوئری/دسته
			$strict_args           = array_merge( $base_args, $required_product_filters );
			$strict_args['limit']  = $target_limit;
			$products              = wc_get_products( $strict_args );
			$strict_count          = is_array( $products ) ? count( $products ) : 0;

			// 2) اگر کمتر از تعداد هدف بود: باقی‌مانده را از همان کوئری/دسته (بدون شرط موجود+قیمت) پر کن
			// کاروسل تخفیف‌دار: فقط همان محصولات حراج — بدون پر کردن با غیرتخفیف
			if ( $strict_count < $target_limit && ! $sale_only ) {
				$exclude_ids = array();
				if ( ! empty( $products ) ) {
					foreach ( $products as $p ) {
						if ( is_object( $p ) && method_exists( $p, 'get_id' ) ) {
							$exclude_ids[] = (int) $p->get_id();
						}
					}
				}

				$fill_args          = $base_args;
				$fill_args['limit'] = $target_limit - $strict_count;
				if ( ! empty( $exclude_ids ) ) {
					$fill_args['exclude'] = $exclude_ids;
				}

				$fill_products = wc_get_products( $fill_args );
				if ( ! empty( $fill_products ) ) {
					$products = array_merge( $products, $fill_products );
				}
			}

			if ( $sale_only && ! empty( $products ) ) {
				$products = array_values(
					array_filter(
						$products,
						'hello_elementor_front_page_product_is_discounted'
					)
				);
				if ( count( $products ) > $target_limit ) {
					$products = array_slice( $products, 0, $target_limit );
				}
			}

			if ( ! empty( $products ) ) {
				$view_all_url = isset( $carousel_view_all_urls[ $carousel_id ] ) ? $carousel_view_all_urls[ $carousel_id ] : $shop_url;
				ob_start();
				?>
				<section class="container" data-carousel="<?php echo esc_attr( $carousel_id ); ?>">
				<div class="section-head section-head--end">
				<h2 class="section-title"><?php echo esc_html( $config['title'] ); ?></h2>
				<?php if ( $view_all_url ) : ?>
					<a class="section-link" href="<?php echo esc_url( $view_all_url ); ?>">
						<?php esc_html_e( 'مشاهده همه', 'hello-elementor' ); ?>
						<span class="material-symbols-outlined icon-sm">chevron_right</span>
					</a>
				<?php endif; ?>
				</div>
				<div class="carousel-track-wrap">
				<div class="featured-carousel">
				<?php
				foreach ( $products as $product ) {
					global $product;
					get_template_part( 'woocommerce/archive/product', 'card' );
				}
				?>
				</div>
				</div>
				</section>
				<?php
				$section_html = ob_get_clean();

				$content = preg_replace(
					'/<section class="container" data-carousel="' . preg_quote( $carousel_id, '/' ) . '">[\s\S]*?<\/section>\s*/',
					$section_html,
					$content,
					1
				);
			}
		}
	}

	// جایگزینی کاروسل مقالات با پست‌های واقعی وردپرس.
	$blog_query = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 10,
		)
	);

	if ( $blog_query->have_posts() ) {
		ob_start();
		?>
		<section class="container">
		<div class="blog-header">
		<span class="blog-label"><?php esc_html_e( 'آخرین مطالب بلاگ', 'hello-elementor' ); ?></span>
		<div class="section-head">
		<h2 class="section-title"><?php esc_html_e( 'نکات و اخبار فناوری', 'hello-elementor' ); ?></h2>
		<?php
		$blog_page_id = get_option( 'page_for_posts' );
		if ( $blog_page_id ) :
			?>
			<a class="section-link" href="<?php echo esc_url( get_permalink( $blog_page_id ) ); ?>">
				<?php esc_html_e( 'مشاهده همه مقالات', 'hello-elementor' ); ?>
				<span class="material-symbols-outlined icon-sm">arrow_forward</span>
			</a>
			<?php
		endif;
		?>
		</div>
		</div>
		<div class="blog-scroll carousel-track-wrap">
		<div class="blog-grid featured-carousel">
		<?php
		while ( $blog_query->have_posts() ) :
			$blog_query->the_post();
			$post_link = get_permalink();
			?>
			<article class="blog-card">
				<div class="blog-card-image">
					<a class="blog-card-image-link" href="<?php echo esc_url( $post_link ); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
					<?php
					if ( has_post_thumbnail() ) {
						$img_url = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
					} else {
						$img_url = $base . 'placeholder-blog.jpg';
					}
					?>
					<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
					</a>
					<?php
					$cats = get_the_category();
					if ( ! empty( $cats ) ) :
						?>
						<span class="blog-card-tag"><?php echo esc_html( $cats[0]->name ); ?></span>
					<?php endif; ?>
				</div>
				<div class="blog-card-body">
					<h3 class="blog-card-title">
						<a class="blog-card-title-link" href="<?php echo esc_url( $post_link ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
					</h3>
					<a class="blog-card-link" href="<?php echo esc_url( $post_link ); ?>">
						<?php esc_html_e( 'ادامه مطلب', 'hello-elementor' ); ?>
						<span class="material-symbols-outlined icon-sm">chevron_left</span>
					</a>
				</div>
			</article>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
		</div>
		</div>
		</section>
		<?php
		$blog_section = ob_get_clean();

		// جایگزینی سکشن بلاگ (از <section class="container"><div class="blog-header"> تا </section>).
		$content = preg_replace(
			'/<section class="container">\s*<div class="blog-header">[\s\S]*?<\/section>/',
			$blog_section,
			$content,
			1
		);
	}

	echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML از فایل تم

	// دکمهٔ معلق سبد خرید در گوشهٔ پایین صفحه (فقط اگر ووکامرس فعال باشد).
	if ( function_exists( 'wc_get_cart_url' ) ) {
		$cart_count = 0;
		if ( function_exists( 'WC' ) && WC()->cart ) {
			$cart_count = WC()->cart->get_cart_contents_count();
		}
		?>
		<a
			href="<?php echo esc_url( wc_get_cart_url() ); ?>"
			class="floating-cart-button"
			aria-label="<?php esc_attr_e( 'مشاهده سبد خرید', 'hello-elementor' ); ?>"
		>
			<span class="material-symbols-outlined">shopping_cart</span>
			<span 
				class="floating-cart-badge<?php echo $cart_count ? ' is-visible' : ''; ?>"
				data-count="<?php echo (int) $cart_count; ?>"
			>
				<?php echo esc_html( $cart_count ); ?>
			</span>
		</a>
		<?php
	}
} else {
	echo '<p>' . esc_html__( 'قالب محتوای اصلی یافت نشد.', 'hello-elementor' ) . '</p>';
}

get_footer();
