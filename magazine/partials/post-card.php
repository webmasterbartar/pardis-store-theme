<?php
/**
 * Blog archive post card.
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

<article <?php post_class( 'mag-post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="mag-post-card__media" href="<?php echo esc_url( $post_link ); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'medium_large', array( 'class' => 'mag-post-card__img', 'loading' => 'lazy' ) ); ?>
		</a>
	<?php else : ?>
		<a class="mag-post-card__media mag-post-card__media--placeholder" href="<?php echo esc_url( $post_link ); ?>" tabindex="-1" aria-hidden="true">
			<span class="mag-icon mag-post-card__placeholder-icon" aria-hidden="true">article</span>
		</a>
	<?php endif; ?>

	<div class="mag-post-card__body">
		<?php if ( $primary_cat ) : ?>
			<a class="mag-post-card__category" href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>">
				<?php echo esc_html( $primary_cat->name ); ?>
			</a>
		<?php endif; ?>

		<h2 class="mag-post-card__title">
			<a class="mag-post-card__title-link" href="<?php echo esc_url( $post_link ); ?>">
				<?php the_title(); ?>
			</a>
		</h2>

		<?php if ( has_excerpt() || get_the_content() ) : ?>
			<p class="mag-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
		<?php endif; ?>

		<ul class="mag-post-card__meta">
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
					esc_html__( '%d دقیقه', 'hello-elementor' ),
					(int) $reading_mins
				);
				?>
			</li>
		</ul>

		<a class="mag-post-card__read" href="<?php echo esc_url( $post_link ); ?>">
			<?php esc_html_e( 'ادامه مطلب', 'hello-elementor' ); ?>
			<span class="mag-icon mag-icon--sm" aria-hidden="true">arrow_back</span>
		</a>
	</div>
</article>
