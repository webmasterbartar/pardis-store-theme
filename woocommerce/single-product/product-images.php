<?php
/**
 * Product Images Gallery Template
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

$attachment_ids = $product->get_gallery_image_ids();
$main_image_id = $product->get_image_id();

// Get main product image - استفاده از URL اصلی فایل آپلود شده
$main_image_url = $main_image_id ? wp_get_attachment_url( $main_image_id ) : wc_placeholder_img_src( 'full' );
$main_image_alt = $main_image_id ? get_post_meta( $main_image_id, '_wp_attachment_image_alt', true ) : $product->get_name();

// Get all images (main + gallery) - استفاده از URL اصلی فایل‌های آپلود شده
$all_images = array();
if ( $main_image_id && $main_image_url ) {
	$all_images[] = array(
		'id' => $main_image_id,
		'url' => $main_image_url,
		'alt' => $main_image_alt,
	);
}

foreach ( $attachment_ids as $attachment_id ) {
	// استفاده از wp_get_attachment_url برای دریافت URL اصلی فایل بدون resize
	$image_url = wp_get_attachment_url( $attachment_id );
	$image_alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	if ( $image_url ) {
		$all_images[] = array(
			'id' => $attachment_id,
			'url' => $image_url,
			'alt' => $image_alt ? $image_alt : $product->get_name(),
		);
	}
}

// If we have less than 5 images, add placeholders to match the design (for demo purposes)
// This ensures the gallery always shows 5 thumbnails like in the HTML template
$min_images = 5;
$current_count = count( $all_images );

if ( $current_count < $min_images && $current_count > 0 ) {
	// Use the first image as a placeholder for missing images
	$placeholder_image = $all_images[0];
	
	for ( $i = $current_count; $i < $min_images; $i++ ) {
		$all_images[] = array(
			'id' => $placeholder_image['id'],
			'url' => $placeholder_image['url'],
			'alt' => $placeholder_image['alt'] . ' - نمای ' . ( $i + 1 ),
		);
	}
}

// If no images at all, use WooCommerce placeholder
if ( empty( $all_images ) ) {
	$all_images[] = array(
		'id' => 0,
		'url' => wc_placeholder_img_src( 'full' ),
		'alt' => $product->get_name(),
	);
}
?>

<div class="product-gallery-wrapper flex flex-col gap-2">
	
	<!-- Main Image -->
	<div class="product-main-image-wrapper">
		<div 
			class="product-main-image w-full bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden rounded-xl aspect-square border border-gray-200 cursor-pointer transition-transform hover:scale-[1.02]"
			data-image-index="0"
			style="background-image: url('<?php echo esc_url( $all_images[0]['url'] ); ?>');"
			role="button"
			tabindex="0"
			aria-label="<?php echo esc_attr( $all_images[0]['alt'] ); ?>"
		>
			<!-- Sale Badge -->
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="onsale-badge absolute top-4 right-4 bg-red-600 text-white px-3 py-1 rounded text-xs font-bold uppercase z-10">
					<?php echo esc_html__( 'تخفیف', 'hello-elementor' ); ?>
				</span>
			<?php endif; ?>
		</div>
	</div>

	<!-- Thumbnail Images -->
	<?php if ( count( $all_images ) > 1 ) : ?>
		<?php
		// Calculate how many images to show in thumbnails
		$total_images = count( $all_images );
		$max_thumbnails = 5; // Show maximum 5 thumbnails
		$remaining_count = max( 0, $total_images - $max_thumbnails );
		$thumbnails_to_show = min( $total_images, $max_thumbnails );
		?>
		<div class="product-thumbnails grid grid-cols-[repeat(auto-fit,minmax(60px,1fr))] gap-3">
			<?php for ( $index = 0; $index < $thumbnails_to_show; $index++ ) : ?>
				<?php $image = $all_images[ $index ]; ?>
				<?php 
				// Check if this is the last thumbnail and there are more images
				$is_last_thumbnail = ( $index === $max_thumbnails - 1 ) && ( $remaining_count > 0 );
				?>
				
				<?php if ( $is_last_thumbnail ) : ?>
					<!-- Last thumbnail: blurred image with three dots (…)
					     background from current image, count stored in data-attribute -->
					<div 
						class="product-thumbnail-item product-thumbnail-remaining w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg border-2 border-gray-200 cursor-pointer transition-opacity opacity-70 hover:opacity-100 flex items-center justify-center"
						data-remaining-count="<?php echo esc_attr( $remaining_count ); ?>"
						data-image-index="<?php echo esc_attr( $index ); ?>"
						data-image-url="<?php echo esc_url( $image['url'] ); ?>"
						data-image-alt="<?php echo esc_attr( $image['alt'] ); ?>"
						style="background-image: url('<?php 
							// استفاده مستقیم از URL اصلی تصویر (که از قبل با سایز full گرفته شده)
							echo esc_url( $image['url'] ); 
						?>');"
						role="button"
						tabindex="0"
						aria-label="<?php echo esc_attr( sprintf( __( 'نمایش %d تصویر دیگر', 'hello-elementor' ), $remaining_count ) ); ?>"
					>
						<span class="product-thumbnail-remaining-dots">•••</span>
					</div>
				<?php else : ?>
					<!-- Regular thumbnail with image -->
					<div 
						class="product-thumbnail-item w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg border-2 cursor-pointer transition-opacity <?php echo $index === 0 ? 'border-primary opacity-100' : 'border-gray-200 opacity-70 hover:opacity-100'; ?>"
						data-image-index="<?php echo esc_attr( $index ); ?>"
						data-image-url="<?php echo esc_url( $image['url'] ); ?>"
						data-image-alt="<?php echo esc_attr( $image['alt'] ); ?>"
						style="background-image: url('<?php 
							// استفاده مستقیم از URL اصلی تصویر (که از قبل با سایز full گرفته شده)
							echo esc_url( $image['url'] ); 
						?>');"
						role="button"
						tabindex="0"
						aria-label="<?php echo esc_attr( $image['alt'] ); ?>"
					>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
			
			<!-- Video Thumbnail (Optional - can be added via custom field) -->
			<?php
			$video_url = get_post_meta( $product->get_id(), '_product_video_url', true );
			if ( $video_url && $thumbnails_to_show < $max_thumbnails ) :
				?>
				<div 
					class="product-video-thumbnail w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg opacity-70 hover:opacity-100 transition-opacity flex items-center justify-center bg-gray-100 cursor-pointer"
					data-video-url="<?php echo esc_url( $video_url ); ?>"
					role="button"
					tabindex="0"
					aria-label="<?php echo esc_attr__( 'نمایش ویدیو', 'hello-elementor' ); ?>"
				>
					<span class="material-symbols-outlined text-4xl text-text-secondary">play_circle</span>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

</div>

<!-- Hidden data for JavaScript -->
<script type="application/json" id="product-images-data">
<?php echo wp_json_encode( $all_images ); ?>
</script>
