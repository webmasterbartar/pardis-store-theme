<?php
/**
 * Filters Sidebar Template
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Get current filter values from URL
 */
$current_category = isset( $_GET['filter_category'] ) ? absint( $_GET['filter_category'] ) : 0;
$current_brand = isset( $_GET['filter_brand'] ) ? sanitize_text_field( wp_unslash( $_GET['filter_brand'] ) ) : '';
$current_min_price = isset( $_GET['min_price'] ) ? floatval( $_GET['min_price'] ) : '';
$current_max_price = isset( $_GET['max_price'] ) ? floatval( $_GET['max_price'] ) : '';

/**
 * Helper function to get all subcategories recursively
 */
if ( ! function_exists( 'hello_get_all_subcategories' ) ) {
	function hello_get_all_subcategories( $parent_id, $all_categories = array() ) {
		$subcategories = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'parent'     => $parent_id,
				'number'     => 0,
				'update_term_meta_cache' => false,
			)
		);
		
		if ( ! empty( $subcategories ) && ! is_wp_error( $subcategories ) ) {
			foreach ( $subcategories as $subcategory ) {
				$all_categories[] = $subcategory;
				// Recursively get children of this subcategory
				$all_categories = hello_get_all_subcategories( $subcategory->term_id, $all_categories );
			}
		}
		
		return $all_categories;
	}
}

/**
 * Get product categories
 */
$current_term = get_queried_object();
$categories = array();

if ( is_product_category() && $current_term instanceof WP_Term ) {
	// We're in a category page - show all subcategories recursively
	$categories = hello_get_all_subcategories( $current_term->term_id );
	
	// If no subcategories, show siblings (categories with same parent)
	if ( empty( $categories ) ) {
		$parent_id = $current_term->parent;
		$categories = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'parent'     => $parent_id,
				'number'     => 0,
				'update_term_meta_cache' => false,
			)
		);
	}
} else {
	// We're in shop page or other - show parent categories
	$categories = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'number'     => 0,
			'update_term_meta_cache' => false,
		)
	);
	
	// If no parent categories, get all categories
	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		$categories = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'number'     => 0,
				'update_term_meta_cache' => false,
			)
		);
	}
}

/**
 * Get brands
 */
$brand_taxonomy = taxonomy_exists( 'pa_brand' ) ? 'pa_brand' : ( taxonomy_exists( 'brand' ) ? 'brand' : '' );
$brands = array();
if ( $brand_taxonomy ) {
	$brands = get_terms(
		array(
			'taxonomy'   => $brand_taxonomy,
			'hide_empty' => true,
			'update_term_meta_cache' => false,
		)
	);
}

/**
 * Get price range from products (optimized SQL)
 */
global $wpdb;
$price_range = $wpdb->get_row(
	$wpdb->prepare(
		"
		SELECT 
			MIN(CAST(pm.meta_value AS UNSIGNED)) as min_price,
			MAX(CAST(pm.meta_value AS UNSIGNED)) as max_price
		FROM {$wpdb->postmeta} pm
		INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
		WHERE pm.meta_key = %s
		AND p.post_type = %s
		AND p.post_status = %s
		AND pm.meta_value > 0
		",
		'_price',
		'product',
		'publish'
	)
);

$min_price_value = $price_range && $price_range->min_price ? floatval( $price_range->min_price ) : 0;
$max_price_value = $price_range && $price_range->max_price ? floatval( $price_range->max_price ) : 100000000;

// Use current values or defaults
$min_price_display = $current_min_price ? $current_min_price : $min_price_value;
$max_price_display = $current_max_price ? $current_max_price : $max_price_value;

/**
 * Get dynamic filters for current category
 * Priority: URL filter > Current category page > Shop page (parent categories)
 */
$current_category_id = 0;

// Priority 1: Category from URL filter
if ( $current_category > 0 ) {
	$current_category_id = $current_category;
}
// Priority 2: Current category page
elseif ( is_product_category() && $current_term instanceof WP_Term ) {
	$current_category_id = $current_term->term_id;
}

/**
 * Helper function to get filters for category and its parents
 */
if ( ! function_exists( 'hello_get_category_filters_with_parents' ) ) {
	function hello_get_category_filters_with_parents( $category_id ) {
		if ( ! class_exists( 'Hello_Category_Filters_Admin' ) || $category_id <= 0 ) {
			return array();
		}
		
		$all_filters = array();
		$current_id = $category_id;
		
		// Get filters for current category and all parent categories
		while ( $current_id > 0 ) {
			$filters = Hello_Category_Filters_Admin::get_category_filters( $current_id );
			if ( ! empty( $filters ) && is_array( $filters ) ) {
				// Merge filters (avoid duplicates)
				$all_filters = array_unique( array_merge( $all_filters, $filters ) );
			}
			
			// Get parent category
			$term = get_term( $current_id, 'product_cat' );
			if ( $term && ! is_wp_error( $term ) && $term->parent > 0 ) {
				$current_id = $term->parent;
			} else {
				break;
			}
		}
		
		return $all_filters;
	}
}

$category_filters = array();
if ( $current_category_id > 0 ) {
	if ( class_exists( 'Hello_Category_Filters_Admin' ) ) {
		$category_filters = hello_get_category_filters_with_parents( $current_category_id );
	}
} elseif ( is_shop() ) {
	// On shop page, get filters from all parent categories
	if ( class_exists( 'Hello_Category_Filters_Admin' ) ) {
		$parent_categories = get_terms( array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'parent'      => 0,
			'number'      => 0,
			'update_term_meta_cache' => false,
		) );
		
		$category_filters = array();
		if ( ! is_wp_error( $parent_categories ) && ! empty( $parent_categories ) ) {
			foreach ( $parent_categories as $parent_cat ) {
				$parent_filters = Hello_Category_Filters_Admin::get_category_filters( $parent_cat->term_id );
				if ( ! empty( $parent_filters ) && is_array( $parent_filters ) ) {
					$category_filters = array_unique( array_merge( $category_filters, $parent_filters ) );
				}
			}
		}
	}
}

// Get attribute data for filters (optimized - batch processing)
$dynamic_filters_data = array();
if ( ! empty( $category_filters ) && is_array( $category_filters ) && function_exists( 'wc_get_attribute_taxonomies' ) ) {
	// Cache attribute names in memory for this request
	static $attribute_names_cache = array();
	
	// Get all attribute taxonomies once
	$all_attributes = wc_get_attribute_taxonomies();
	$attribute_map = array();
	foreach ( $all_attributes as $attr ) {
		$taxonomy = wc_attribute_taxonomy_name( $attr->attribute_name );
		$attribute_map[ $taxonomy ] = $attr->attribute_label;
	}
	
	foreach ( $category_filters as $taxonomy ) {
		// Sanitize taxonomy name
		$taxonomy = sanitize_text_field( $taxonomy );
		
		// Skip if empty or doesn't exist
		if ( empty( $taxonomy ) || ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		
		$attribute_name = '';
		
		// Get attribute name from map or cache
		if ( isset( $attribute_map[ $taxonomy ] ) ) {
			$attribute_name = $attribute_map[ $taxonomy ];
		} elseif ( ! isset( $attribute_names_cache[ $taxonomy ] ) ) {
			// Fallback: get from taxonomy object
			$taxonomy_obj = get_taxonomy( $taxonomy );
			$attribute_name = $taxonomy_obj ? $taxonomy_obj->label : str_replace( 'pa_', '', $taxonomy );
			$attribute_names_cache[ $taxonomy ] = $attribute_name;
		} else {
			$attribute_name = $attribute_names_cache[ $taxonomy ];
		}
		
		// Get terms (only if we have a name)
		if ( ! empty( $attribute_name ) ) {
			$terms = get_terms( array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
				'update_term_meta_cache' => false,
			) );
			
			if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
				$dynamic_filters_data[ $taxonomy ] = array(
					'name'  => $attribute_name,
					'terms' => $terms,
				);
			}
		}
	}
}
?>

<aside id="filtersSidebar" class="filters-sidebar hidden">
	
	<div class="flex items-center justify-between">
		<h2 class="text-lg font-bold flex items-center gap-2">
			<svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
				<path d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" stroke-linecap="round" stroke-linejoin="round"></path>
			</svg>
			<?php esc_html_e( 'فیلترها', 'hello-elementor' ); ?>
		</h2>
		<button onclick="toggleFilters()" class="close-filters-btn" aria-label="<?php esc_attr_e( 'بستن فیلترها', 'hello-elementor' ); ?>">
			<svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
			</svg>
		</button>
		<?php
		// Check for dynamic filters
		$dynamic_filter_keys = array();
		if ( ! empty( $dynamic_filters_data ) ) {
			foreach ( array_keys( $dynamic_filters_data ) as $taxonomy ) {
				$filter_key = 'filter_' . str_replace( 'pa_', '', $taxonomy );
				if ( isset( $_GET[ $filter_key ] ) && ! empty( $_GET[ $filter_key ] ) ) {
					$dynamic_filter_keys[] = $filter_key;
				}
			}
		}
		
		$has_active_filters = $current_category || $current_brand || $current_min_price || $current_max_price || ! empty( $dynamic_filter_keys );
		if ( $has_active_filters ) :
			$clear_args = array( 'filter_category', 'filter_brand', 'min_price', 'max_price', 'paged' );
			$clear_args = array_merge( $clear_args, $dynamic_filter_keys );
			$current_url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
			// Remove /page/X/ from URL path
			$current_url = preg_replace( '/\/page\/\d+\//', '/', $current_url );
			$clear_url = remove_query_arg( $clear_args, $current_url );
			?>
			<a href="<?php echo esc_url( $clear_url ); ?>" class="text-xs font-medium text-gray-500 hover:text-primary cursor-pointer">
				<?php esc_html_e( 'پاک کردن همه', 'hello-elementor' ); ?>
			</a>
		<?php endif; ?>
	</div>

	<?php
	/**
	 * Price Range Filter (FIRST)
	 */
	?>
	<div data-purpose="price-filter">
		<div class="filter-section" onclick="toggleFilter('price')">
			<h3 class="filter-title"><?php esc_html_e( 'محدوده قیمت', 'hello-elementor' ); ?></h3>
			<div class="flex items-center gap-2">
				<span class="text-xs text-gray-400"><?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
				<svg id="price-icon" class="filter-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path d="M5 15l7-7 7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
				</svg>
			</div>
		</div>
		<div id="price-content" class="filter-content">
			<div style="margin-bottom: 1rem; padding-top: 0.5rem; padding-bottom: 0.5rem;">
				<div class="range-track" data-min="<?php echo esc_attr( $min_price_value ); ?>" data-max="<?php echo esc_attr( $max_price_value ); ?>">
					<div class="range-thumb range-thumb-min" style="left: 0%"></div>
					<div class="range-thumb range-thumb-max" style="left: 100%"></div>
				</div>
			</div>
			<div class="price-inputs">
				<div class="price-input-wrapper">
					<label class="price-label"><?php echo esc_html__( 'حداقل', 'hello-elementor' ) . ' (' . esc_html__( 'تومان', 'hello-elementor' ) . ')'; ?></label>
					<div style="position: relative;">
						<input 
							class="price-input" 
							type="number" 
							name="min_price" 
							id="min_price"
							value="<?php echo esc_attr( $min_price_display ); ?>"
							min="<?php echo esc_attr( $min_price_value ); ?>"
							max="<?php echo esc_attr( $max_price_value ); ?>"
						/>
					</div>
				</div>
				<div class="price-input-wrapper">
					<label class="price-label"><?php echo esc_html__( 'حداکثر', 'hello-elementor' ) . ' (' . esc_html__( 'تومان', 'hello-elementor' ) . ')'; ?></label>
					<div style="position: relative;">
						<input 
							class="price-input" 
							type="number" 
							name="max_price" 
							id="max_price"
							value="<?php echo esc_attr( $max_price_display ); ?>"
							min="<?php echo esc_attr( $min_price_value ); ?>"
							max="<?php echo esc_attr( $max_price_value ); ?>"
						/>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php
	/**
	 * Categories Filter (SECOND)
	 */
	if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
		?>
		<div data-purpose="categories-filter">
			<div class="filter-section" onclick="toggleFilter('categories')">
				<h3 class="filter-title"><?php esc_html_e( 'دسته‌بندی‌ها', 'hello-elementor' ); ?></h3>
				<svg id="categories-icon" class="filter-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path d="M5 15l7-7 7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
				</svg>
			</div>
			<ul id="categories-content" class="categories-list filter-content hidden">
				<?php
				foreach ( $categories as $category ) :
					// Remove paged and add category filter
					$current_url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
					// Remove /page/X/ from URL path
					$current_url = preg_replace( '/\/page\/\d+\//', '/', $current_url );
					$base_url = remove_query_arg( array( 'paged', 'filter_category' ), $current_url );
					$is_active = ( $current_category === $category->term_id );
					
					// If active, remove filter (toggle off), otherwise add it
					if ( $is_active ) {
						$category_url = $base_url;
					} else {
						$category_url = add_query_arg( 'filter_category', $category->term_id, $base_url );
					}
					$count = $category->count;
					?>
					<li class="categories-item <?php echo $is_active ? 'active' : ''; ?>">
						<a href="<?php echo esc_url( $category_url ); ?>" class="flex items-center gap-2">
							<svg class="w-4 h-4 <?php echo $is_active ? 'text-primary' : 'text-gray-300'; ?>" fill="currentColor" viewBox="0 0 24 24">
								<path d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"></path>
							</svg>
							<?php echo esc_html( $category->name ); ?>
						</a>
						<span><?php echo esc_html( $count ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php
	/**
	 * Brand Filter (THIRD)
	 */
	if ( ! empty( $brands ) && ! is_wp_error( $brands ) ) :
		?>
		<div data-purpose="brand-filter">
			<div class="filter-section" onclick="toggleFilter('brand')">
				<h3 class="filter-title"><?php esc_html_e( 'برند', 'hello-elementor' ); ?></h3>
				<svg id="brand-icon" class="filter-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path d="M5 15l7-7 7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
				</svg>
			</div>
			<div id="brand-content" class="brand-grid filter-content hidden">
				<?php
				foreach ( $brands as $brand ) :
					// Remove paged and add brand filter
					$current_url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
					// Remove /page/X/ from URL path
					$current_url = preg_replace( '/\/page\/\d+\//', '/', $current_url );
					$base_url = remove_query_arg( array( 'paged', 'filter_brand' ), $current_url );
					$is_active = ( $current_brand === $brand->slug );
					
					// If active, remove filter (toggle off), otherwise add it
					if ( $is_active ) {
						$brand_url = $base_url;
					} else {
						$brand_url = add_query_arg( 'filter_brand', $brand->slug, $base_url );
					}
					?>
					<a href="<?php echo esc_url( $brand_url ); ?>" class="brand-button <?php echo $is_active ? 'active' : ''; ?>">
						<span class="brand-indicator"></span>
						<?php echo esc_html( $brand->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php
	/**
	 * Dynamic Attribute Filters (based on category settings) (FOURTH)
	 */
	if ( ! empty( $dynamic_filters_data ) ) :
		foreach ( $dynamic_filters_data as $taxonomy => $filter_data ) :
			$filter_id = str_replace( 'pa_', '', $taxonomy );
			$filter_key = 'filter_' . $filter_id;
			
			// Get current filter value from URL
			$current_filter_value = '';
			if ( isset( $_GET[ $filter_key ] ) && ! empty( $_GET[ $filter_key ] ) ) {
				$current_filter_value = sanitize_text_field( wp_unslash( $_GET[ $filter_key ] ) );
			}
			?>
			<div data-purpose="<?php echo esc_attr( $filter_id ); ?>-filter">
				<div class="filter-section" onclick="toggleFilter('<?php echo esc_js( $filter_id ); ?>')">
					<h3 class="filter-title"><?php echo esc_html( $filter_data['name'] ); ?></h3>
					<svg id="<?php echo esc_attr( $filter_id ); ?>-icon" class="filter-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path d="M5 15l7-7 7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
					</svg>
				</div>
				<div id="<?php echo esc_attr( $filter_id ); ?>-content" class="brand-grid filter-content hidden">
					<?php foreach ( $filter_data['terms'] as $term ) : ?>
						<?php
						// Build base URL without this filter and pagination
						$current_url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
						// Remove /page/X/ from URL path
						$current_url = preg_replace( '/\/page\/\d+\//', '/', $current_url );
						$base_url = remove_query_arg( array( 'paged', $filter_key ), $current_url );
						
						// Check if this term is active
						$is_active = false;
						if ( ! empty( $current_filter_value ) ) {
							// Normalize comparison - handle URL encoding
							$current_slug = urldecode( $current_filter_value );
							$term_slug = urldecode( $term->slug );
							$is_active = ( $current_slug === $term_slug || $current_filter_value === $term->slug );
						}
						
						// If active, remove filter (toggle off), otherwise add it
						if ( $is_active ) {
							$term_url = $base_url;
						} else {
							$term_url = add_query_arg( $filter_key, $term->slug, $base_url );
						}
						?>
						<a href="<?php echo esc_url( $term_url ); ?>" class="brand-button <?php echo $is_active ? 'active' : ''; ?>">
							<span class="brand-indicator"></span>
							<?php echo esc_html( $term->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
	<?php endif; ?>

</aside>
