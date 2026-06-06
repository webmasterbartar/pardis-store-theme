<?php
/**
 * Blog archive main content.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

$blog_home_url  = function_exists( 'hello_elementor_magazine_get_blog_url' )
	? hello_elementor_magazine_get_blog_url()
	: home_url( '/' );
$archive_title  = function_exists( 'hello_elementor_magazine_get_archive_title' )
	? hello_elementor_magazine_get_archive_title()
	: __( 'مجله', 'hello-elementor' );
$archive_desc   = function_exists( 'hello_elementor_magazine_get_archive_description' )
	? hello_elementor_magazine_get_archive_description()
	: '';
$current_cat_id = is_category() ? (int) get_queried_object_id() : 0;
$current_tag_id = is_tag() ? (int) get_queried_object_id() : 0;
$categories     = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 12,
	)
);
$popular_tags = get_tags(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 15,
	)
);
$recent_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
$total_posts   = (int) $wp_query->found_posts;
$show_featured = ! is_paged() && ! is_search() && $total_posts > 0;
?>

<main class="mag-main mag-archive" id="content">
	<div class="mag-container">
		<nav class="mag-breadcrumb" aria-label="<?php esc_attr_e( 'مسیر صفحه', 'hello-elementor' ); ?>">
			<a class="mag-breadcrumb__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'خانه', 'hello-elementor' ); ?>
			</a>
			<span class="mag-breadcrumb__sep mag-icon" aria-hidden="true">chevron_left</span>
			<?php if ( is_category() || is_tag() || is_author() || is_date() || is_search() ) : ?>
				<a class="mag-breadcrumb__link" href="<?php echo esc_url( $blog_home_url ); ?>">
					<?php esc_html_e( 'مجله', 'hello-elementor' ); ?>
				</a>
				<span class="mag-breadcrumb__sep mag-icon" aria-hidden="true">chevron_left</span>
				<span class="mag-breadcrumb__current" aria-current="page"><?php echo esc_html( $archive_title ); ?></span>
			<?php else : ?>
				<span class="mag-breadcrumb__current" aria-current="page"><?php echo esc_html( $archive_title ); ?></span>
			<?php endif; ?>
		</nav>

		<header class="mag-archive-hero">
			<div class="mag-archive-hero__content">
				<span class="mag-archive-hero__label">
					<span class="mag-icon mag-icon--sm" aria-hidden="true">newspaper</span>
					<?php esc_html_e( 'مجله پردیس', 'hello-elementor' ); ?>
				</span>
				<h1 class="mag-archive-hero__title"><?php echo esc_html( $archive_title ); ?></h1>
				<?php if ( $archive_desc ) : ?>
					<p class="mag-archive-hero__desc"><?php echo esc_html( $archive_desc ); ?></p>
				<?php else : ?>
					<p class="mag-archive-hero__desc">
						<?php esc_html_e( 'آخرین مقالات، راهنماها و اخبار فناوری را اینجا بخوانید.', 'hello-elementor' ); ?>
					</p>
				<?php endif; ?>
			</div>
			<?php if ( $total_posts > 0 ) : ?>
				<div class="mag-archive-hero__stat">
					<span class="mag-archive-hero__stat-num"><?php echo esc_html( number_format_i18n( $total_posts ) ); ?></span>
					<span class="mag-archive-hero__stat-label"><?php esc_html_e( 'مقاله', 'hello-elementor' ); ?></span>
				</div>
			<?php endif; ?>
		</header>

		<?php if ( ! is_search() && ! empty( $categories ) ) : ?>
			<div class="mag-archive-filter" aria-label="<?php esc_attr_e( 'فیلتر دسته‌بندی', 'hello-elementor' ); ?>">
				<div class="mag-archive-filter__scroll">
					<a
						class="mag-archive-filter__pill<?php echo ! $current_cat_id && ! is_tag() && ! is_author() && ! is_date() ? ' is-active' : ''; ?>"
						href="<?php echo esc_url( $blog_home_url ); ?>"
					>
						<?php esc_html_e( 'همه', 'hello-elementor' ); ?>
					</a>
					<?php foreach ( $categories as $category ) : ?>
						<a
							class="mag-archive-filter__pill<?php echo $current_cat_id === (int) $category->term_id ? ' is-active' : ''; ?>"
							href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
						>
							<?php echo esc_html( $category->name ); ?>
							<span class="mag-archive-filter__count"><?php echo esc_html( (string) $category->count ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="mag-archive-layout">
			<div class="mag-archive-layout__main">
				<?php if ( have_posts() ) : ?>
					<?php if ( $show_featured ) : ?>
						<?php
						while ( have_posts() ) {
							the_post();
							include get_theme_file_path( 'magazine/partials/featured-post.php' );
							break;
						}
						?>
					<?php endif; ?>

					<div class="mag-post-grid">
						<?php
						while ( have_posts() ) {
							the_post();
							include get_theme_file_path( 'magazine/partials/post-card.php' );
						}
						?>
					</div>

					<?php include get_theme_file_path( 'magazine/archive-pagination.php' ); ?>
				<?php else : ?>
					<div class="mag-archive-empty">
						<span class="mag-icon mag-archive-empty__icon" aria-hidden="true">article</span>
						<h2 class="mag-archive-empty__title"><?php esc_html_e( 'مقاله‌ای یافت نشد', 'hello-elementor' ); ?></h2>
						<p class="mag-archive-empty__text">
							<?php
							if ( is_search() ) {
								esc_html_e( 'عبارت جستجو نتیجه‌ای نداشت. کلمه دیگری امتحان کنید.', 'hello-elementor' );
							} else {
								esc_html_e( 'در این بخش هنوز مقاله‌ای منتشر نشده است.', 'hello-elementor' );
							}
							?>
						</p>
						<a class="mag-btn mag-btn--outline mag-archive-empty__btn" href="<?php echo esc_url( $blog_home_url ); ?>">
							<?php esc_html_e( 'مشاهده همه مقالات', 'hello-elementor' ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>

			<aside class="mag-archive-layout__aside" aria-label="<?php esc_attr_e( 'نوار کناری مجله', 'hello-elementor' ); ?>">
				<section class="mag-card mag-archive-search">
					<h2 class="mag-card__title mag-card__title--sm">
						<span class="mag-icon mag-icon--primary mag-icon--filled" aria-hidden="true">search</span>
						<?php esc_html_e( 'جستجو در مقالات', 'hello-elementor' ); ?>
					</h2>
					<form class="mag-archive-search__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="screen-reader-text" for="mag-archive-search-input"><?php esc_html_e( 'جستجو', 'hello-elementor' ); ?></label>
						<input
							id="mag-archive-search-input"
							class="mag-archive-search__input"
							type="search"
							name="s"
							value="<?php echo esc_attr( get_search_query() ); ?>"
							placeholder="<?php esc_attr_e( 'عنوان یا موضوع…', 'hello-elementor' ); ?>"
						/>
						<input type="hidden" name="post_type" value="post" />
						<button class="mag-archive-search__submit" type="submit">
							<span class="mag-icon mag-icon--sm" aria-hidden="true">search</span>
							<?php esc_html_e( 'جستجو', 'hello-elementor' ); ?>
						</button>
					</form>
				</section>

				<?php if ( ! empty( $categories ) ) : ?>
					<section class="mag-card mag-archive-cats">
						<h2 class="mag-card__title mag-card__title--sm">
							<span class="mag-icon mag-icon--primary mag-icon--filled" aria-hidden="true">folder</span>
							<?php esc_html_e( 'دسته‌بندی‌ها', 'hello-elementor' ); ?>
						</h2>
						<ul class="mag-archive-cats__list">
							<?php foreach ( $categories as $category ) : ?>
								<li>
									<a
										class="mag-archive-cats__link<?php echo $current_cat_id === (int) $category->term_id ? ' is-active' : ''; ?>"
										href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
									>
										<span><?php echo esc_html( $category->name ); ?></span>
										<span class="mag-archive-cats__count"><?php echo esc_html( (string) $category->count ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>

				<?php if ( ! empty( $popular_tags ) ) : ?>
					<section class="mag-card mag-archive-tags">
						<h2 class="mag-card__title mag-card__title--sm">
							<span class="mag-icon mag-icon--primary mag-icon--filled" aria-hidden="true">sell</span>
							<?php esc_html_e( 'برچسب‌های پرطرفدار', 'hello-elementor' ); ?>
						</h2>
						<div class="mag-tag-list">
							<?php foreach ( $popular_tags as $tag ) : ?>
								<a
									class="mag-tag<?php echo $current_tag_id === (int) $tag->term_id ? ' is-active' : ''; ?>"
									href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"
								>
									<?php echo esc_html( $tag->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $recent_posts->have_posts() ) : ?>
					<section class="mag-card mag-related">
						<h2 class="mag-card__title mag-card__title--sm">
							<span class="mag-icon mag-icon--primary mag-icon--filled" aria-hidden="true">history</span>
							<?php esc_html_e( 'تازه‌ترین مطالب', 'hello-elementor' ); ?>
						</h2>
						<ul class="mag-related-list">
							<?php
							while ( $recent_posts->have_posts() ) {
								$recent_posts->the_post();
								?>
								<li class="mag-related-item">
									<a class="mag-related-item__link" href="<?php the_permalink(); ?>">
										<?php if ( has_post_thumbnail() ) : ?>
											<span class="mag-related-item__thumb">
												<?php the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy' ) ); ?>
											</span>
										<?php endif; ?>
										<span class="mag-related-item__body">
											<span class="mag-related-item__title"><?php the_title(); ?></span>
											<time class="mag-related-item__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
												<?php echo esc_html( get_the_date() ); ?>
											</time>
										</span>
									</a>
								</li>
								<?php
							}
							wp_reset_postdata();
							?>
						</ul>
					</section>
				<?php endif; ?>
			</aside>
		</div>
	</div>
</main>
