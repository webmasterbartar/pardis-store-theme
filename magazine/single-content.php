<?php
/**
 * محتوای صفحه تک‌مقاله (بدون هدر/فوتر).
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id       = get_the_ID();
$categories    = get_the_category( $post_id );
$primary_cat   = ! empty( $categories ) ? $categories[0] : null;
$reading_mins  = function_exists( 'hello_elementor_magazine_reading_time' )
	? hello_elementor_magazine_reading_time( $post_id )
	: 1;
$author_id     = (int) get_the_author_meta( 'ID' );
$author_name   = get_the_author();
$author_avatar = get_avatar_url( $author_id, array( 'size' => 96 ) );
$share_url     = rawurlencode( get_permalink() );
$share_title   = rawurlencode( wp_strip_all_tags( get_the_title() ) );

$related_query = function_exists( 'hello_elementor_magazine_get_related_posts' )
	? hello_elementor_magazine_get_related_posts( $post_id, 4 )
	: null;
$toc_items     = function_exists( 'hello_elementor_magazine_get_toc_items' )
	? hello_elementor_magazine_get_toc_items( $post_id )
	: array();
?>

<main class="mag-main" id="content">
	<div class="mag-container">
		<nav class="mag-breadcrumb" aria-label="<?php esc_attr_e( 'مسیر صفحه', 'hello-elementor' ); ?>">
			<a class="mag-breadcrumb__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'خانه', 'hello-elementor' ); ?>
			</a>
			<span class="mag-breadcrumb__sep mag-icon" aria-hidden="true">chevron_left</span>
			<?php if ( $primary_cat ) : ?>
				<a class="mag-breadcrumb__link" href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>">
					<?php echo esc_html( $primary_cat->name ); ?>
				</a>
				<span class="mag-breadcrumb__sep mag-icon" aria-hidden="true">chevron_left</span>
			<?php endif; ?>
			<span class="mag-breadcrumb__current" aria-current="page"><?php the_title(); ?></span>
		</nav>

		<div class="mag-layout">
			<article <?php post_class( 'mag-layout__main mag-article' ); ?>>
				<header class="mag-article__header">
					<?php if ( $primary_cat ) : ?>
						<a class="mag-article__category" href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>">
							<?php echo esc_html( $primary_cat->name ); ?>
						</a>
					<?php endif; ?>

					<h1 class="mag-article__title"><?php the_title(); ?></h1>

					<ul class="mag-article__meta">
						<li>
							<span class="mag-icon mag-icon--sm" aria-hidden="true">calendar_today</span>
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</li>
						<li>
							<span class="mag-icon mag-icon--sm" aria-hidden="true">schedule</span>
							<?php
							printf(
								/* translators: %d: minutes */
								esc_html__( '%d دقیقه مطالعه', 'hello-elementor' ),
								(int) $reading_mins
							);
							?>
						</li>
						<?php if ( $author_name ) : ?>
							<li>
								<span class="mag-icon mag-icon--sm" aria-hidden="true">person</span>
								<span><?php echo esc_html( $author_name ); ?></span>
							</li>
						<?php endif; ?>
					</ul>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="mag-article__hero">
						<?php
						echo wp_get_attachment_image(
							get_post_thumbnail_id(),
							'full',
							false,
							array(
								'class'   => 'mag-article__hero-img',
								'loading' => 'eager',
								'decoding' => 'async',
							)
						);
						?>
					</figure>
				<?php endif; ?>

				<?php if ( ! empty( $toc_items ) ) : ?>
					<nav class="mag-toc" aria-label="<?php esc_attr_e( 'فهرست مطالب', 'hello-elementor' ); ?>">
						<div class="mag-toc__head">
							<span class="mag-icon mag-icon--primary mag-icon--filled" aria-hidden="true">list</span>
							<h2 class="mag-toc__title"><?php esc_html_e( 'فهرست مطالب', 'hello-elementor' ); ?></h2>
						</div>
						<ol class="mag-toc__list">
							<?php foreach ( $toc_items as $toc_item ) : ?>
								<li class="mag-toc__item">
									<a class="mag-toc__link" href="#<?php echo esc_attr( $toc_item['id'] ); ?>">
										<?php echo esc_html( $toc_item['text'] ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>

				<div class="mag-article__content mag-prose entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="mag-page-links" aria-label="' . esc_attr__( 'صفحات مطلب', 'hello-elementor' ) . '"><span class="mag-page-links__label">' . esc_html__( 'صفحات:', 'hello-elementor' ) . '</span>',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php if ( has_tag() ) : ?>
					<footer class="mag-article__tags">
						<span class="mag-article__tags-label">
							<span class="mag-icon mag-icon--sm" aria-hidden="true">sell</span>
							<?php esc_html_e( 'برچسب‌ها', 'hello-elementor' ); ?>
						</span>
						<div class="mag-tag-list">
							<?php
							$tags = get_the_tags();
							if ( $tags ) {
								foreach ( $tags as $tag ) {
									printf(
										'<a class="mag-tag" href="%1$s">%2$s</a>',
										esc_url( get_tag_link( $tag ) ),
										esc_html( $tag->name )
									);
								}
							}
							?>
						</div>
					</footer>
				<?php endif; ?>

				<div class="mag-article__share">
					<span class="mag-article__share-label"><?php esc_html_e( 'اشتراک‌گذاری', 'hello-elementor' ); ?></span>
					<div class="mag-share">
						<a class="mag-share__btn" href="https://t.me/share/url?url=<?php echo esc_attr( $share_url ); ?>&text=<?php echo esc_attr( $share_title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'اشتراک در تلگرام', 'hello-elementor' ); ?>">
							<span class="mag-icon mag-icon--sm" aria-hidden="true">send</span>
						</a>
						<a class="mag-share__btn" href="https://wa.me/?text=<?php echo esc_attr( $share_title . '%20' . $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'اشتراک در واتساپ', 'hello-elementor' ); ?>">
							<span class="mag-icon mag-icon--sm" aria-hidden="true">chat</span>
						</a>
						<button type="button" class="mag-share__btn mag-share__btn--copy" data-copy-url="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'کپی لینک', 'hello-elementor' ); ?>">
							<span class="mag-icon mag-icon--sm" aria-hidden="true">link</span>
						</button>
					</div>
				</div>

				<nav class="mag-post-nav" aria-label="<?php esc_attr_e( 'مقالات قبلی و بعدی', 'hello-elementor' ); ?>">
					<?php
					$prev = get_previous_post();
					$next = get_next_post();
					?>
					<?php if ( $prev ) : ?>
						<a class="mag-post-nav__link mag-post-nav__link--prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>">
							<span class="mag-post-nav__kicker"><?php esc_html_e( 'مقاله قبلی', 'hello-elementor' ); ?></span>
							<span class="mag-post-nav__title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
						</a>
					<?php else : ?>
						<span class="mag-post-nav__placeholder"></span>
					<?php endif; ?>

					<?php if ( $next ) : ?>
						<a class="mag-post-nav__link mag-post-nav__link--next" href="<?php echo esc_url( get_permalink( $next ) ); ?>">
							<span class="mag-post-nav__kicker"><?php esc_html_e( 'مقاله بعدی', 'hello-elementor' ); ?></span>
							<span class="mag-post-nav__title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
						</a>
					<?php endif; ?>
				</nav>

				<?php if ( comments_open() || get_comments_number() ) : ?>
					<section class="mag-comments">
						<h2 class="mag-comments__title">
							<span class="mag-icon mag-icon--primary mag-icon--filled" aria-hidden="true">forum</span>
							<?php esc_html_e( 'دیدگاه‌ها', 'hello-elementor' ); ?>
						</h2>
						<?php comments_template(); ?>
					</section>
				<?php endif; ?>
			</article>

			<aside class="mag-layout__aside" aria-label="<?php esc_attr_e( 'نوار کناری مقاله', 'hello-elementor' ); ?>">
				<section class="mag-card mag-author-card">
					<h2 class="mag-card__title mag-card__title--sm">
						<span class="mag-icon mag-icon--primary mag-icon--filled" aria-hidden="true">badge</span>
						<?php esc_html_e( 'نویسنده', 'hello-elementor' ); ?>
					</h2>
					<div class="mag-author">
						<img class="mag-author__avatar" src="<?php echo esc_url( $author_avatar ); ?>" alt="" width="56" height="56" loading="lazy" decoding="async" />
						<div class="mag-author__body">
							<p class="mag-author__name"><?php echo esc_html( $author_name ); ?></p>
							<?php if ( get_the_author_meta( 'description', $author_id ) ) : ?>
								<p class="mag-author__bio"><?php echo esc_html( get_the_author_meta( 'description', $author_id ) ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				</section>

				<?php if ( $related_query instanceof WP_Query && $related_query->have_posts() ) : ?>
					<section class="mag-card mag-related">
						<h2 class="mag-card__title mag-card__title--sm">
							<span class="mag-icon mag-icon--primary mag-icon--filled" aria-hidden="true">auto_stories</span>
							<?php esc_html_e( 'مقالات مرتبط', 'hello-elementor' ); ?>
						</h2>
						<ul class="mag-related-list">
							<?php
							while ( $related_query->have_posts() ) {
								$related_query->the_post();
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

				<?php if ( $primary_cat ) : ?>
					<section class="mag-card mag-sidebar-cta">
						<p class="mag-sidebar-cta__text"><?php esc_html_e( 'مقالات بیشتر در این دسته را ببینید.', 'hello-elementor' ); ?></p>
						<a class="mag-btn mag-btn--outline" href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>">
							<?php echo esc_html( $primary_cat->name ); ?>
							<span class="mag-icon mag-icon--sm" aria-hidden="true">arrow_back</span>
						</a>
					</section>
				<?php endif; ?>
			</aside>
		</div>
	</div>

	<button type="button" class="mag-back-top" id="mag-back-top" aria-label="<?php esc_attr_e( 'بازگشت به بالا', 'hello-elementor' ); ?>" hidden>
		<span class="mag-icon" aria-hidden="true">keyboard_arrow_up</span>
	</button>
</main>
