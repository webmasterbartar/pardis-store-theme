<?php
/**
 * موبایل: پنل دو ستونه از همان منوی mega_menu (بدون وابستگی به شورت‌کد مگامنو).
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array{tree: array<int, array{item: WP_Post, children: WP_Post[]}>, by_parent: array<int, WP_Post[]>}
 */
function hello_elementor_get_mega_menu_data_for_mobile() {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['mega_menu'] ) ) {
		return array(
			'tree'      => array(),
			'by_parent' => array(),
		);
	}
	$menu_id = (int) $locations['mega_menu'];
	$items   = wp_get_nav_menu_items( $menu_id, array( 'orderby' => 'menu_order' ) );
	if ( empty( $items ) || ! is_array( $items ) ) {
		return array(
			'tree'      => array(),
			'by_parent' => array(),
		);
	}

	$by_parent = array();
	foreach ( $items as $item ) {
		$pid = (int) $item->menu_item_parent;
		if ( ! isset( $by_parent[ $pid ] ) ) {
			$by_parent[ $pid ] = array();
		}
		$by_parent[ $pid ][] = $item;
	}

	$roots = isset( $by_parent[0] ) ? $by_parent[0] : array();
	$tree  = array();
	foreach ( $roots as $root ) {
		$rid = (int) $root->ID;
		$tree[] = array(
			'item'     => $root,
			'children' => isset( $by_parent[ $rid ] ) ? $by_parent[ $rid ] : array(),
		);
	}

	return array(
		'tree'       => $tree,
		'by_parent'  => $by_parent,
	);
}

/**
 * همان منبع تصویر مگامنو دسکتاپ (_menu_item_image) — URL یا شناسهٔ رسانه.
 *
 * @param WP_Post $item آیتم منو.
 * @return string
 */
function hello_elementor_mobile_nav_resolve_item_image_url( $item ) {
	$raw = get_post_meta( $item->ID, '_menu_item_image', true );
	if ( '' === $raw || null === $raw ) {
		return '';
	}
	if ( is_numeric( $raw ) ) {
		$att = wp_get_attachment_url( (int) $raw );
		return is_string( $att ) ? $att : '';
	}
	return is_string( $raw ) ? $raw : '';
}

/**
 * همان مارک‌آپ SVG مگامنو (walker_nav_menu_start_el).
 *
 * @param WP_Post $item آیتم منو.
 * @return string
 */
function hello_elementor_mobile_nav_item_icon_markup( $item ) {
	$url = hello_elementor_mobile_nav_resolve_item_image_url( $item );
	if ( '' === $url ) {
		return '<span class="ps-mobile-nav__root-fallback" aria-hidden="true"></span>';
	}
	$url = esc_url( $url );
	$svg  = '<svg class="menu-item-image" role="img" aria-hidden="true" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">';
	$svg .= '<image href="' . $url . '" width="100%" height="100%" preserveAspectRatio="xMidYMid meet" />';
	$svg .= '</svg>';
	return $svg;
}

/**
 * @param WP_Post[]              $items آیتم‌های این سطح.
 * @param array<int, WP_Post[]>  $by_parent نگاشت parent_id => children.
 * @param int                    $nest_level عمق تودرتایی برای استایل.
 */
function hello_elementor_mobile_nav_render_level( $items, $by_parent, $nest_level = 0 ) {
	if ( empty( $items ) ) {
		return;
	}

	$ul_class = 'ps-mobile-nav__sublist';
	if ( $nest_level > 0 ) {
		$ul_class .= ' ps-mobile-nav__sublist--nested';
	}

	echo '<ul class="' . esc_attr( $ul_class ) . '">';

	foreach ( $items as $child ) {
		$cid     = (int) $child->ID;
		$grand   = isset( $by_parent[ $cid ] ) ? $by_parent[ $cid ] : array();
		$c_title = apply_filters( 'the_title', $child->title, $child->ID );
		$c_url   = $child->url;

		if ( ! empty( $grand ) ) {
			$nest_id = 'ps-mobile-nav-nest-' . $cid;
			echo '<li class="ps-mobile-nav__sub-item ps-mobile-nav__sub-item--branch">';
			echo '<button type="button" class="ps-mobile-nav__sub-toggle" aria-expanded="false" aria-controls="' . esc_attr( $nest_id ) . '">';
			echo '<span class="ps-mobile-nav__sub-text">' . esc_html( $c_title ) . '</span>';
			echo '<span class="material-symbols-outlined ps-mobile-nav__sub-chevron ps-mobile-nav__sub-chevron--expand" aria-hidden="true">expand_more</span>';
			echo '</button>';
			echo '<div id="' . esc_attr( $nest_id ) . '" class="ps-mobile-nav__nest" hidden>';
			if ( ! empty( $c_url ) && '#' !== $c_url ) {
				echo '<a class="ps-mobile-nav__nest-archive" href="' . esc_url( $c_url ) . '">';
				printf(
					/* translators: %s: menu item title (category name) */
					esc_html__( 'همه محصولات %s', 'hello-elementor' ),
					esc_html( $c_title )
				);
				echo '<span class="material-symbols-outlined ps-mobile-nav__nest-archive-icon" aria-hidden="true">chevron_left</span>';
				echo '</a>';
			}
			hello_elementor_mobile_nav_render_level( $grand, $by_parent, $nest_level + 1 );
			echo '</div>';
			echo '</li>';
		} else {
			echo '<li class="ps-mobile-nav__sub-item ps-mobile-nav__sub-item--leaf">';
			echo '<a class="ps-mobile-nav__sub-link" href="' . esc_url( $c_url ) . '">';
			echo '<span class="ps-mobile-nav__sub-text">' . esc_html( $c_title ) . '</span>';
			echo '<span class="material-symbols-outlined ps-mobile-nav__sub-chevron" aria-hidden="true">chevron_left</span>';
			echo '</a>';
			echo '</li>';
		}
	}

	echo '</ul>';
}

/**
 * خروجی مارک‌آپ پنل موبایل.
 */
function hello_elementor_render_ps_mobile_nav() {
	$data = hello_elementor_get_mega_menu_data_for_mobile();
	if ( empty( $data['tree'] ) ) {
		return;
	}
	$tree       = $data['tree'];
	$by_parent = $data['by_parent'];

	$logo = esc_url( get_template_directory_uri() . '/ui header/logo.webp' );
	$home = esc_url( home_url( '/' ) );
	$name_raw = get_bloginfo( 'name' ) ?: 'Pardis Store';
	?>
	<div
		id="ps-mobile-nav"
		class="ps-mobile-nav"
		aria-hidden="true"
		data-ps-mobile-root="0"
		inert
	>
		<div class="ps-mobile-nav__sheet" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr__( 'منو', 'hello-elementor' ); ?>">
			<div class="ps-mobile-nav__header">
				<button type="button" class="ps-mobile-nav__close" aria-label="<?php echo esc_attr__( 'بستن منو', 'hello-elementor' ); ?>">
					<span class="material-symbols-outlined" aria-hidden="true">close</span>
				</button>
				<a class="ps-mobile-nav__brand" href="<?php echo esc_url( $home ); ?>" aria-label="<?php echo esc_attr( $name_raw ); ?>">
					<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $name_raw ); ?>" width="200" height="36" loading="lazy" decoding="async" />
				</a>
				<span class="ps-mobile-nav__header-spacer" aria-hidden="true"></span>
			</div>
			<div class="ps-mobile-nav__body">
				<div class="ps-mobile-nav__roots" role="tablist" aria-orientation="vertical">
					<?php foreach ( $tree as $ri => $node ) : ?>
						<?php
						$item   = $node['item'];
						$label  = apply_filters( 'the_title', $item->title, $item->ID );
						$active = 0 === (int) $ri ? ' is-active' : '';
						?>
						<button
							type="button"
							class="ps-mobile-nav__root<?php echo esc_attr( $active ); ?>"
							data-root-index="<?php echo (int) $ri; ?>"
							role="tab"
							aria-selected="<?php echo 0 === (int) $ri ? 'true' : 'false'; ?>"
							aria-controls="ps-mobile-nav-pane-<?php echo (int) $ri; ?>"
							id="ps-mobile-nav-tab-<?php echo (int) $ri; ?>"
						>
							<span class="ps-mobile-nav__root-icon">
								<?php
								// همان خروجی فیلتر walker_nav_menu_start_el برای آیکون مگامنو.
								echo hello_elementor_mobile_nav_item_icon_markup( $item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								?>
							</span>
							<span class="ps-mobile-nav__root-label"><?php echo esc_html( $label ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
				<div class="ps-mobile-nav__panes">
					<?php foreach ( $tree as $pi => $node ) : ?>
						<?php
						$item     = $node['item'];
						$children = $node['children'];
						$title    = apply_filters( 'the_title', $item->title, $item->ID );
						$url      = $item->url;
						$is_first = ( 0 === (int) $pi );
						?>
						<div
							id="ps-mobile-nav-pane-<?php echo (int) $pi; ?>"
							class="ps-mobile-nav__pane<?php echo $is_first ? ' is-active' : ''; ?>"
							data-pane-index="<?php echo (int) $pi; ?>"
							role="tabpanel"
							aria-labelledby="ps-mobile-nav-tab-<?php echo (int) $pi; ?>"
							<?php echo $is_first ? '' : 'hidden'; ?>
						>
							<h2 class="ps-mobile-nav__pane-title"><?php printf( esc_html__( 'دسته‌بندی‌های %s', 'hello-elementor' ), esc_html( $title ) ); ?></h2>
							<a class="ps-mobile-nav__view-all" href="<?php echo esc_url( $url ); ?>">
								<?php
								printf(
									/* translators: %s category title */
									esc_html__( 'همه محصولات %s', 'hello-elementor' ),
									esc_html( $title )
								);
								?>
								<span class="material-symbols-outlined ps-mobile-nav__chevron" aria-hidden="true">chevron_left</span>
							</a>
							<?php if ( empty( $children ) ) : ?>
								<p class="ps-mobile-nav__sublist-empty"><?php esc_html_e( 'زیرمجموعه‌ای ثبت نشده است.', 'hello-elementor' ); ?></p>
							<?php else : ?>
								<?php hello_elementor_mobile_nav_render_level( $children, $by_parent, 0 ); ?>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
	<?php
}
