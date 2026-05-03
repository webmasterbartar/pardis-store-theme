<?php
/**
 * Admin Category Filters Management
 * 
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class for managing category filters in admin
 */
class Hello_Category_Filters_Admin {

	const OPTION_NAME = 'hello_category_filters';
	const PAGE_SLUG = 'hello-category-filters';

	/**
	 * Initialize
	 */
	public function __construct() {
		// Only add admin hooks if we're in admin
		if ( is_admin() ) {
			add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
			add_action( 'admin_init', array( $this, 'save_settings' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		}
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'فیلترهای دسته‌بندی', 'hello-elementor' ),
			__( 'فیلترهای دسته‌بندی', 'hello-elementor' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Enqueue admin scripts
	 */
	public function enqueue_scripts( $hook ) {
		if ( 'woocommerce_page_' . self::PAGE_SLUG !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'hello-category-filters-admin',
			HELLO_THEME_ASSETS_URL . 'css/admin-category-filters.css',
			array(),
			HELLO_ELEMENTOR_VERSION
		);

		// Enqueue jQuery UI Sortable for drag & drop
		wp_enqueue_script( 'jquery-ui-sortable' );

		wp_enqueue_script(
			'hello-category-filters-admin',
			HELLO_THEME_ASSETS_URL . 'js/admin-category-filters.js',
			array( 'jquery', 'jquery-ui-sortable' ),
			HELLO_ELEMENTOR_VERSION,
			true
		);
	}

	/**
	 * Save settings
	 */
	public function save_settings() {
		if ( ! isset( $_POST['hello_category_filters_nonce'] ) || ! wp_verify_nonce( $_POST['hello_category_filters_nonce'], 'hello_category_filters_save' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$category_filters = array();

		if ( isset( $_POST['category_filters'] ) && is_array( $_POST['category_filters'] ) ) {
			foreach ( $_POST['category_filters'] as $category_id => $filters_data ) {
				$category_id = absint( $category_id );
				if ( $category_id > 0 ) {
					// Check if we have ordered filters (from hidden input)
					if ( isset( $filters_data['ordered'] ) && ! empty( $filters_data['ordered'] ) ) {
						$ordered_filters = explode( ',', $filters_data['ordered'] );
						$ordered_filters = array_map( 'sanitize_text_field', $ordered_filters );
						$ordered_filters = array_filter( $ordered_filters ); // Remove empty values
						
						if ( ! empty( $ordered_filters ) ) {
							$category_filters[ $category_id ] = $ordered_filters;
						}
					}
					// Fallback to old format (checkboxes without order)
					elseif ( isset( $filters_data['attributes'] ) && is_array( $filters_data['attributes'] ) ) {
						$category_filters[ $category_id ] = array_map( 'sanitize_text_field', $filters_data['attributes'] );
					}
				}
			}
		}

		update_option( self::OPTION_NAME, $category_filters );

		add_settings_error(
			'hello_category_filters',
			'settings_updated',
			__( 'تنظیمات با موفقیت ذخیره شد.', 'hello-elementor' ),
			'success'
		);
	}

	/**
	 * Get saved filters for a category
	 */
	public static function get_category_filters( $category_id ) {
		$all_filters = get_option( self::OPTION_NAME, array() );
		return isset( $all_filters[ $category_id ] ) ? $all_filters[ $category_id ] : array();
	}

	/**
	 * Get all WooCommerce attributes
	 */
	private function get_woocommerce_attributes() {
		if ( ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
			return array();
		}

		$attributes = wc_get_attribute_taxonomies();
		$result = array();

		foreach ( $attributes as $attribute ) {
			$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
			$result[ $taxonomy ] = array(
				'name'     => $attribute->attribute_label,
				'slug'     => $taxonomy,
				'id'       => $attribute->attribute_id,
			);
		}

		return $result;
	}

	/**
	 * Get all product categories (hierarchical)
	 */
	private function get_all_categories() {
		$categories = get_terms( array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'number'     => 0,
			'orderby'    => 'name',
			'order'      => 'ASC',
		) );

		if ( is_wp_error( $categories ) ) {
			return array();
		}

		// Organize categories hierarchically
		$organized = array();
		$children = array();
		
		foreach ( $categories as $category ) {
			if ( $category->parent == 0 ) {
				$organized[] = $category;
			} else {
				if ( ! isset( $children[ $category->parent ] ) ) {
					$children[ $category->parent ] = array();
				}
				$children[ $category->parent ][] = $category;
			}
		}
		
		// Add children to parents
		foreach ( $organized as $parent ) {
			if ( isset( $children[ $parent->term_id ] ) ) {
				$parent->children = $children[ $parent->term_id ];
			} else {
				$parent->children = array();
			}
		}

		return $organized;
	}

	/**
	 * Render category item recursively
	 */
	private function render_category_item( $category, $attributes, $saved_filters, $level = 0 ) {
		$category_filters = isset( $saved_filters[ $category->term_id ] ) ? $saved_filters[ $category->term_id ] : array();
		$has_children = ! empty( $category->children );
		$has_filters = ! empty( $category_filters );
		$has_products = $category->count > 0;
		$indent_class = $level > 0 ? 'category-child level-' . $level : '';
		?>
		<div class="category-filter-item <?php echo esc_attr( $indent_class ); ?>" 
			 data-category-name="<?php echo esc_attr( strtolower( $category->name ) ); ?>"
			 data-has-products="<?php echo $has_products ? '1' : '0'; ?>"
			 data-has-filters="<?php echo $has_filters ? '1' : '0'; ?>">
			<div class="category-header">
				<h3>
					<?php if ( $level > 0 ) : ?>
						<span class="category-indent" style="display: inline-block; width: <?php echo $level * 20; ?>px;"></span>
						<span class="category-arrow">└</span>
					<?php endif; ?>
					<?php echo esc_html( $category->name ); ?>
					<span class="category-count">(<?php echo esc_html( $category->count ); ?> <?php esc_html_e( 'محصول', 'hello-elementor' ); ?>)</span>
					<?php if ( $has_filters ) : ?>
						<span class="has-filters-badge">✓</span>
					<?php endif; ?>
				</h3>
				<button type="button" class="toggle-category button-link" data-category-id="<?php echo esc_attr( $category->term_id ); ?>">
					<span class="toggle-text"><?php esc_html_e( 'نمایش', 'hello-elementor' ); ?></span>
				</button>
			</div>
			<div class="category-attributes" id="category-<?php echo esc_attr( $category->term_id ); ?>" style="display: none;">
				<div class="filters-order-notice">
					<p><?php esc_html_e( 'برای تغییر ترتیب، فیلترها را با کشیدن و رها کردن مرتب کنید:', 'hello-elementor' ); ?></p>
				</div>
				
				<!-- Selected filters (sortable) -->
				<div class="selected-filters-list sortable-filters" data-category-id="<?php echo esc_attr( $category->term_id ); ?>">
					<?php
					// Display filters in saved order
					$ordered_positions = array();
					if ( ! empty( $category_filters ) ) {
						foreach ( $category_filters as $index => $taxonomy ) {
							if ( isset( $attributes[ $taxonomy ] ) ) {
								$ordered_positions[ $taxonomy ] = $index;
								?>
								<div class="filter-item" data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>">
									<span class="dashicons dashicons-menu drag-handle"></span>
									<span class="filter-name"><?php echo esc_html( $attributes[ $taxonomy ]['name'] ); ?></span>
									<button type="button" class="button-link remove-filter" title="<?php esc_attr_e( 'حذف', 'hello-elementor' ); ?>">
										<span class="dashicons dashicons-no-alt"></span>
									</button>
								</div>
								<?php
							}
						}
					}
					?>
				</div>
				
				<!-- Hidden input to store ordered filters -->
				<input type="hidden" name="category_filters[<?php echo esc_attr( $category->term_id ); ?>][ordered]" class="ordered-filters-input" value="<?php echo esc_attr( implode( ',', $category_filters ) ); ?>" />
				
				<!-- Available filters (to add) -->
				<div class="available-filters">
					<p class="available-filters-label"><?php esc_html_e( 'فیلترهای موجود:', 'hello-elementor' ); ?></p>
					<div class="available-filters-list">
						<?php foreach ( $attributes as $taxonomy => $attribute_data ) : ?>
							<?php if ( ! in_array( $taxonomy, $category_filters, true ) ) : ?>
								<button type="button" class="button button-secondary add-filter-btn" data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>" data-name="<?php echo esc_attr( $attribute_data['name'] ); ?>">
									<span class="dashicons dashicons-plus-alt"></span>
									<?php echo esc_html( $attribute_data['name'] ); ?>
								</button>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
		<?php
		// Render children recursively
		if ( $has_children ) {
			foreach ( $category->children as $child ) {
				$this->render_category_item( $child, $attributes, $saved_filters, $level + 1 );
			}
		}
	}

	/**
	 * Render admin page
	 */
	public function render_page() {
		$attributes = $this->get_woocommerce_attributes();
		$categories = $this->get_all_categories();
		$saved_filters = get_option( self::OPTION_NAME, array() );

		settings_errors( 'hello_category_filters' );
		?>
		<div class="wrap hello-category-filters-wrap">
			<h1><?php esc_html_e( 'مدیریت فیلترهای دسته‌بندی', 'hello-elementor' ); ?></h1>
			<p class="description">
				<?php esc_html_e( 'برای هر دسته‌بندی، ویژگی‌های (Attributes) مورد نظر را انتخاب کنید. این ویژگی‌ها به عنوان فیلتر در صفحه آرشیو محصولات نمایش داده می‌شوند.', 'hello-elementor' ); ?>
			</p>
			<p class="description">
				<strong><?php esc_html_e( 'نکته:', 'hello-elementor' ); ?></strong>
				<?php esc_html_e( 'فیلترهای دسته‌بندی، قیمت و برند به صورت ثابت نمایش داده می‌شوند و نیازی به تنظیم ندارند.', 'hello-elementor' ); ?>
			</p>

			<?php if ( empty( $attributes ) ) : ?>
				<div class="notice notice-warning">
					<p><?php esc_html_e( 'هیچ ویژگی (Attribute) در ووکامرس تعریف نشده است. لطفاً ابتدا از بخش محصولات > ویژگی‌ها، ویژگی‌های مورد نظر را ایجاد کنید.', 'hello-elementor' ); ?></p>
				</div>
			<?php else : ?>
				<form method="post" action="">
					<?php wp_nonce_field( 'hello_category_filters_save', 'hello_category_filters_nonce' ); ?>
					
					<!-- Search and Filter Controls -->
					<div class="admin-filters-controls">
						<div class="admin-filters-row">
							<div class="admin-search-box">
								<input 
									type="text" 
									id="category-search" 
									class="category-search-input" 
									placeholder="<?php esc_attr_e( 'جستجوی دسته‌بندی...', 'hello-elementor' ); ?>"
								/>
								<span class="search-icon">🔍</span>
							</div>
							<div class="admin-filter-buttons">
								<button type="button" class="button filter-btn" data-filter="all">
									<?php esc_html_e( 'همه', 'hello-elementor' ); ?>
								</button>
								<button type="button" class="button filter-btn" data-filter="with-products">
									<?php esc_html_e( 'دارای محصول', 'hello-elementor' ); ?>
								</button>
								<button type="button" class="button filter-btn" data-filter="with-filters">
									<?php esc_html_e( 'دارای فیلتر', 'hello-elementor' ); ?>
								</button>
								<button type="button" class="button filter-btn" data-filter="no-filters">
									<?php esc_html_e( 'بدون فیلتر', 'hello-elementor' ); ?>
								</button>
							</div>
						</div>
						<div class="admin-actions-row">
							<button type="button" class="button expand-all-btn">
								<?php esc_html_e( 'باز کردن همه', 'hello-elementor' ); ?>
							</button>
							<button type="button" class="button collapse-all-btn">
								<?php esc_html_e( 'بستن همه', 'hello-elementor' ); ?>
							</button>
							<span class="categories-count">
								<span id="visible-count">0</span> / <?php echo count( $categories ); ?> <?php esc_html_e( 'دسته‌بندی', 'hello-elementor' ); ?>
							</span>
						</div>
					</div>
					
					<div class="category-filters-container">
						<?php 
						// Render category recursively
						foreach ( $categories as $category ) {
							$this->render_category_item( $category, $attributes, $saved_filters, 0 );
						}
						?>
					</div>

					<p class="submit">
						<button type="submit" class="button button-primary">
							<?php esc_html_e( 'ذخیره تغییرات', 'hello-elementor' ); ?>
						</button>
					</p>
				</form>
			<?php endif; ?>
		</div>
		<?php
	}
}

// Initialize
if ( class_exists( 'WooCommerce' ) ) {
	new Hello_Category_Filters_Admin();
}

