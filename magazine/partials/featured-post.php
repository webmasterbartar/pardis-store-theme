<?php
/**
 * Featured post hero for blog archive (first post on page 1).
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id      = get_the_ID();
$post_link    = get_permalink();
$categories   = get_the_category( $post_id );
$primary_cat  = ! empty( $categories ) ? $categories[0] : null;
$reading_mins = function_exists( 'hello_elementor_magazine_reading_time' )
	? hello_elementor_magazine_reading_time( $post_id )
	: 1;
?>

<article <?php post_class( 'mag-featured-post' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="mag-featured-post__media" href="<?php echo esc_url( $post_link ); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'large', array( 'class' => 'mag-featured-post__img', 'loading' => 'eager' ) ); ?>
		</a>
	<?php else : ?>
		<a class="mag-featured-post__media mag-featured-post__media--placeholder" href="<?php echo esc_url( $post_link ); ?>" tabindex="-1" aria-hidden="true">
			<span class="mag-icon mag-featured-post__placeholder-icon" aria-hidden="true">auto_stories</span>
		</a>
	<?php endif; ?>

	<div class="mag-featured-post__body">
		<span class="mag-featured-post__badge">
			<span class="mag-icon mag-icon--sm" aria-hidden="true">star</span>
			<?php esc_html_e( 'مقاله ویژه', 'hello-elementor' ); ?>
		</span>

		<?php if ( $primary_cat ) : ?>
			<a class="mag-featured-post__category" href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>">
				<?php echo esc_html( $primary_cat->name ); ?>
			</a>
		<?php endif; ?>

		<h2 class="mag-featured-post__title">
			<a class="mag-featured-post__title-link" href="<?php echo esc_url( $post_link ); ?>">
				<?php the_title(); ?>
			</a>
		</h2>

		<p class="mag-featured-post__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32, '…' ) ); ?></p>

		<ul class="mag-featured-post__meta">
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
			<?php if ( get_the_author() ) : ?>
				<li>
					<span class="mag-icon mag-icon--sm" aria-hidden="true">person</span>
					<span><?php echo esc_html( get_the_author() ); ?></span>
				</li>
			<?php endif; ?>
		</ul>

		<a class="mag-btn mag-btn--primary mag-featured-post__cta" href="<?php echo esc_url( $post_link ); ?>">
			<?php esc_html_e( 'مطالعه مقاله', 'hello-elementor' ); ?>
			<span class="mag-icon mag-icon--sm" aria-hidden="true">arrow_back</span>
		</a>
	</div>
</article>
