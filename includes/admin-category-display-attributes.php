<?php
/**
 * Admin Category Display Attributes Management
 * 
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class for managing category display attributes in admin
 */
class Hello_Category_Display_Attributes_Admin {

	const OPTION_NAME = 'hello_category_display_attributes';
	const PAGE_SLUG = 'hello-category-display-attributes';

	/**
	 * Initialize
	 */
	public function __construct() {
		// Only add admin hooks if we're in admin
		if ( is_admin() ) {
			add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
			add_action( 'admin_init', array( $this, 'save_settings' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
			add_filter( 'upload_mimes', array( $this, 'allow_svg_upload' ) );
		}
	}

	/**
	 * Allow SVG file uploads
	 */
	public function allow_svg_upload( $mimes ) {
		$mimes['svg'] = 'image/svg+xml';
		$mimes['svgz'] = 'image/svg+xml';
		return $mimes;
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'ویژگی‌های نمایشی دسته‌بندی', 'hello-elementor' ),
			__( 'ویژگی‌های نمایشی', 'hello-elementor' ),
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
			'hello-category-display-attributes-admin',
			HELLO_THEME_STYLE_URL . 'admin-category-display-attributes.css',
			array(),
			HELLO_ELEMENTOR_VERSION
		);

		wp_enqueue_script(
			'hello-category-display-attributes-admin',
			HELLO_THEME_SCRIPTS_URL . 'admin-category-display-attributes.js',
			array( 'jquery' ),
			HELLO_ELEMENTOR_VERSION,
			true
		);

		// Enqueue WordPress media uploader
		wp_enqueue_media();

		// Localize script for AJAX
		wp_localize_script(
			'hello-category-display-attributes-admin',
			'helloCategoryDisplayAttributes',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
			)
		);
	}


	/**
	 * Save settings
	 */
	public function save_settings() {
		// Check if clear all button was clicked
		if ( isset( $_POST['hello_category_display_attributes_clear_all'] ) ) {
			if ( ! check_admin_referer( 'hello_category_display_attributes_save', 'hello_category_display_attributes_nonce' ) ) {
				return;
			}
			
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}
			
			// Delete all attributes
			delete_option( self::OPTION_NAME );
			
			add_settings_error(
				'hello_category_display_attributes',
				'settings_cleared',
				__( 'همه انتخاب‌های دسته‌بندی‌ها با موفقیت پاک شدند.', 'hello-elementor' ),
				'success'
			);
			
			set_transient( 'settings_errors', get_settings_errors(), 30 );
			
			if ( ! headers_sent() ) {
				wp_safe_redirect( admin_url( 'admin.php?page=' . self::PAGE_SLUG . '&settings-cleared=true' ) );
				exit;
			}
			return;
		}
		
		if ( ! isset( $_POST['hello_category_display_attributes_save'] ) ) {
			return;
		}

		if ( ! check_admin_referer( 'hello_category_display_attributes_save', 'hello_category_display_attributes_nonce' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Get existing data first to preserve other categories
		$display_attributes_data = get_option( self::OPTION_NAME, array() );
		if ( ! is_array( $display_attributes_data ) ) {
			$display_attributes_data = array();
		}
		
		// Get list of all categories that were in the form (submitted)
		$submitted_categories = isset( $_POST['submitted_categories'] ) ? array_map( 'absint', explode( ',', $_POST['submitted_categories'] ) ) : array();
		
		// Remove empty values
		$submitted_categories = array_filter( $submitted_categories );
		
		// Track which categories were updated/cleared to ensure children are updated
		$processed_categories = array();
		
		if ( isset( $_POST['category_display_attributes'] ) && is_array( $_POST['category_display_attributes'] ) ) {
			foreach ( $_POST['category_display_attributes'] as $category_id => $attributes ) {
				$category_id = absint( $category_id );
				if ( ! is_array( $attributes ) ) {
					continue;
				}
				$category_attributes = array();

				// Process up to 4 slots – each slot has two parts: A (before |) and B (after |)
				for ( $i = 0; $i < 4; $i++ ) {
					$slot = isset( $attributes[ $i ] ) && is_array( $attributes[ $i ] ) ? $attributes[ $i ] : array();
					$attributes_a = array();
					$attributes_b = array();
					$attribute_icon = '';

					foreach ( array( 'a', 'b' ) as $part ) {
						$target = &${ 'attributes_' . $part };
						$key_list = 'attributes_' . $part;
						$key_custom = 'custom_%d_' . $part;
						if ( isset( $slot[ $key_list ] ) && is_array( $slot[ $key_list ] ) ) {
							foreach ( $slot[ $key_list ] as $attr ) {
								$attr_clean = sanitize_text_field( wp_unslash( $attr ) );
								if ( $attr_clean !== '' && ! in_array( $attr_clean, $target, true ) ) {
									$target[] = $attr_clean;
								}
							}
						}
						for ( $c = 1; $c <= 5; $c++ ) {
							$key = sprintf( $key_custom, $c );
							if ( isset( $slot[ $key ] ) && trim( (string) $slot[ $key ] ) !== '' ) {
								$cv = self::normalize_custom_attribute_slug( wp_unslash( $slot[ $key ] ) );
								if ( $cv !== '' && ! in_array( $cv, $target, true ) ) {
									$target[] = $cv;
								}
							}
						}
						unset( $target );
					}

					// Backward compat: old format single "attributes" → attributes_a only
					if ( empty( $attributes_a ) && empty( $attributes_b ) ) {
						if ( isset( $slot['attribute'] ) && trim( (string) $slot['attribute'] ) !== '' ) {
							$attributes_a[] = sanitize_text_field( wp_unslash( $slot['attribute'] ) );
						}
						if ( isset( $slot['attributes'] ) && is_array( $slot['attributes'] ) ) {
							foreach ( $slot['attributes'] as $attr ) {
								$attr_clean = sanitize_text_field( wp_unslash( $attr ) );
								if ( $attr_clean !== '' ) {
									$attributes_a[] = $attr_clean;
								}
							}
						}
						for ( $c = 1; $c <= 5; $c++ ) {
							$key = 'custom_' . $c;
							if ( isset( $slot[ $key ] ) && trim( (string) $slot[ $key ] ) !== '' ) {
								$cv = self::normalize_custom_attribute_slug( wp_unslash( $slot[ $key ] ) );
								if ( $cv !== '' ) {
									$attributes_a[] = $cv;
								}
							}
						}
					}

					if ( isset( $slot['icon'] ) ) {
						$icon_value = wp_unslash( $slot['icon'] );
						if ( filter_var( $icon_value, FILTER_VALIDATE_URL ) ) {
							$attribute_icon = esc_url_raw( $icon_value );
						} elseif ( is_numeric( $icon_value ) ) {
							$icon_url = wp_get_attachment_url( absint( $icon_value ) );
							$attribute_icon = $icon_url ? esc_url_raw( $icon_url ) : '';
						} else {
							$attribute_icon = wp_kses_post( $icon_value );
						}
					}

					if ( ! empty( $attributes_a ) || ! empty( $attributes_b ) ) {
						$category_attributes[] = array(
							'attributes_a' => array_values( $attributes_a ),
							'attributes_b' => array_values( $attributes_b ),
							'icon'         => $attribute_icon,
						);
					}
				}

				// Save category attributes (or remove if empty)
				if ( ! empty( $category_attributes ) ) {
					$display_attributes_data[ $category_id ] = $category_attributes;
				} else {
					// If category has no attributes, remove it from saved data
					if ( isset( $display_attributes_data[ $category_id ] ) ) {
						unset( $display_attributes_data[ $category_id ] );
					}
				}
				
				$processed_categories[ $category_id ] = $category_attributes;
			}
		}
		
		// Only clear categories that were actually in POST (expanded) and have no attributes.
		// Do not touch categories that were not submitted (collapsed) to avoid wiping their data.
		foreach ( array_keys( $_POST['category_display_attributes'] ) as $post_cat_id ) {
			$post_cat_id = absint( $post_cat_id );
			if ( isset( $processed_categories[ $post_cat_id ] ) && empty( $processed_categories[ $post_cat_id ] ) ) {
				if ( isset( $display_attributes_data[ $post_cat_id ] ) ) {
					unset( $display_attributes_data[ $post_cat_id ] );
				}
			}
		}
		
		// After processing all POST data, update all children of processed categories
		foreach ( $processed_categories as $category_id => $category_attributes ) {
			// Get all child categories and apply same attributes (or clear them)
			$children_ids = $this->get_category_children_ids( $category_id );
			foreach ( $children_ids as $child_id ) {
				if ( empty( $category_attributes ) ) {
					// Parent has no attributes, remove from children too
					if ( isset( $display_attributes_data[ $child_id ] ) ) {
						unset( $display_attributes_data[ $child_id ] );
					}
				} else {
					// Parent has attributes, apply to children
					$display_attributes_data[ $child_id ] = $category_attributes;
				}
			}
		}

		// Debug: log what we're saving
		error_log( 'Saving display attributes for categories: ' . print_r( array_keys( $display_attributes_data ), true ) );
		
		// Save the option
		$update_result = update_option( self::OPTION_NAME, $display_attributes_data, false );
		
		// Force update if option doesn't exist
		if ( false === $update_result ) {
			add_option( self::OPTION_NAME, $display_attributes_data, '', 'no' );
		}

		// Add success message
		add_settings_error(
			'hello_category_display_attributes',
			'settings_updated',
			__( 'تنظیمات با موفقیت ذخیره شد.', 'hello-elementor' ),
			'success'
		);

		// Set settings errors transient
		set_transient( 'settings_errors', get_settings_errors(), 30 );
		
		// Redirect to prevent form resubmission
		if ( ! headers_sent() ) {
			wp_safe_redirect( admin_url( 'admin.php?page=' . self::PAGE_SLUG . '&settings-updated=true' ) );
			exit;
		}
	}

	/**
	 * Normalize custom (manual) attribute slug for storage and comparison.
	 * Keeps UTF-8 (Persian/Arabic); handles URL-encoded input and spaces.
	 *
	 * @param string $slug Raw slug (e.g. "رابط حافظه" or "%d8%b1%d8%a7%d8%a8%d8%b7-%d8%ad%d8%a7%d9%81%d8%b8%d9%87").
	 * @return string Normalized slug (spaces → dash, trimmed).
	 */
	public static function normalize_custom_attribute_slug( $slug ) {
		if ( ! is_string( $slug ) ) {
			return '';
		}
		$slug = trim( $slug );
		if ( $slug === '' ) {
			return '';
		}
		// If looks URL-encoded, decode once
		if ( preg_match( '/%[0-9a-fA-F]{2}/', $slug ) ) {
			$slug = urldecode( $slug );
		}
		$slug = trim( $slug );
		// Normalize spaces to single dash (keep UTF-8)
		$slug = preg_replace( '/\s+/u', '-', $slug );
		return $slug;
	}

	/**
	 * Get first matching attribute value (and label) for a product from a list of slugs (taxonomy or custom).
	 * Used for product card: part A and part B per slot.
	 *
	 * @param WC_Product $product Product.
	 * @param array      $attribute_slugs List of attribute slugs (pa_* or custom).
	 * @return array { 'value' => string, 'label' => string } or empty strings if none found.
	 */
	public static function get_first_attribute_value_for_product( $product, $attribute_slugs ) {
		$value = '';
		$label = '';
		if ( ! is_array( $attribute_slugs ) || empty( $attribute_slugs ) ) {
			return array( 'value' => $value, 'label' => $label );
		}
		foreach ( $attribute_slugs as $attribute_taxonomy ) {
			$attribute_taxonomy = is_string( $attribute_taxonomy ) ? trim( $attribute_taxonomy ) : '';
			if ( $attribute_taxonomy === '' ) {
				continue;
			}
			$is_taxonomy = ( strpos( $attribute_taxonomy, 'pa_' ) === 0 );
			if ( $is_taxonomy ) {
				$terms = wc_get_product_terms( $product->get_id(), $attribute_taxonomy, array( 'fields' => 'names' ) );
				if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
					$value = $terms[0];
					$label = function_exists( 'wc_attribute_label' ) ? wc_attribute_label( $attribute_taxonomy ) : $attribute_taxonomy;
					return array( 'value' => $value, 'label' => $label );
				}
				continue;
			}
			$config_slug_n = self::normalize_custom_attribute_slug( $attribute_taxonomy );
			$config_label_n = self::normalize_custom_attribute_slug( $attribute_taxonomy );
			$product_attrs = $product->get_attributes();
			if ( is_array( $product_attrs ) ) {
				foreach ( $product_attrs as $attr_key => $attr ) {
					if ( ! is_object( $attr ) || ! method_exists( $attr, 'get_is_taxonomy' ) || $attr->get_is_taxonomy() ) {
						continue;
					}
					$name = $attr->get_name();
					if ( ! is_string( $name ) || $name === '' ) {
						$name = is_string( $attr_key ) ? $attr_key : '';
					}
					if ( $name === '' ) {
						continue;
					}
					$key_n = self::normalize_custom_attribute_slug( $attr_key );
					$name_n = self::normalize_custom_attribute_slug( $name );
					$match = ( $name === $attribute_taxonomy || $name_n === $config_slug_n || $name_n === $attribute_taxonomy || $name === $config_slug_n || $attr_key === $attribute_taxonomy || $key_n === $config_slug_n || $attr_key === $config_slug_n );
					if ( $match ) {
						$opts = $attr->get_options();
						if ( ! empty( $opts ) ) {
							$value = is_array( $opts ) ? $opts[0] : $opts;
							$label = function_exists( 'wc_attribute_label' ) ? wc_attribute_label( $name ) : ucwords( str_replace( array( '-', '_' ), ' ', $name ) );
							return array( 'value' => $value, 'label' => $label );
						}
						break;
					}
				}
			}
			$raw_attrs = get_post_meta( $product->get_id(), '_product_attributes', true );
			if ( is_array( $raw_attrs ) ) {
				foreach ( $raw_attrs as $key => $data ) {
					if ( empty( $data['is_taxonomy'] ) && isset( $data['value'] ) && (string) $data['value'] !== '' ) {
						$lbl = isset( $data['name'] ) ? trim( (string) $data['name'] ) : '';
						$key_n = self::normalize_custom_attribute_slug( $key );
						$label_n = $lbl !== '' ? self::normalize_custom_attribute_slug( $lbl ) : '';
						$match = ( $lbl === $attribute_taxonomy || $label_n === $config_label_n || $label_n === $config_slug_n || $key === $attribute_taxonomy || $key_n === $config_slug_n );
						if ( $match ) {
							$value = trim( (string) $data['value'] );
							$label = $lbl !== '' ? $lbl : $key;
							return array( 'value' => $value, 'label' => $label );
						}
					}
				}
			}
		}
		return array( 'value' => $value, 'label' => $label );
	}

	/**
	 * Get category display attributes
	 */
	public static function get_category_display_attributes( $category_id ) {
		$all_attributes = get_option( self::OPTION_NAME, array() );
		return isset( $all_attributes[ $category_id ] ) ? $all_attributes[ $category_id ] : array();
	}

	/**
	 * Get category display attributes with parent inheritance
	 */
	public static function get_category_display_attributes_with_parents( $category_id ) {
		$attributes = array();
		$current_id = absint( $category_id );

		if ( $current_id <= 0 ) {
			return $attributes;
		}

		// Get attributes from current category and all parent categories
		while ( $current_id > 0 ) {
			$category_attributes = self::get_category_display_attributes( $current_id );
			
			// Debug log
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( 'get_category_display_attributes_with_parents - Category ID: ' . $current_id . ', Attributes Count: ' . count( $category_attributes ) );
			}
			
			if ( ! empty( $category_attributes ) && is_array( $category_attributes ) ) {
				// Convert to format with attributes_a and attributes_b (two parts per slot, shown as value_a | value_b)
				$converted_attributes = array();
				foreach ( $category_attributes as $index => $attr ) {
					$icon = isset( $attr['icon'] ) ? $attr['icon'] : '';
					if ( isset( $attr['attributes_a'] ) || isset( $attr['attributes_b'] ) ) {
						$converted_attributes[] = array(
							'attributes_a' => isset( $attr['attributes_a'] ) && is_array( $attr['attributes_a'] ) ? $attr['attributes_a'] : array(),
							'attributes_b' => isset( $attr['attributes_b'] ) && is_array( $attr['attributes_b'] ) ? $attr['attributes_b'] : array(),
							'icon'          => $icon,
						);
					} elseif ( is_string( $attr ) ) {
						$converted_attributes[] = array(
							'attributes_a' => array( $attr ),
							'attributes_b' => array(),
							'icon'         => '',
						);
					} elseif ( is_array( $attr ) ) {
						if ( isset( $attr['attribute'] ) ) {
							$converted_attributes[] = array(
								'attributes_a' => array( $attr['attribute'] ),
								'attributes_b' => array(),
								'icon'         => $icon,
							);
						} elseif ( isset( $attr['attributes'] ) && is_array( $attr['attributes'] ) ) {
							$converted_attributes[] = array(
								'attributes_a' => $attr['attributes'],
								'attributes_b' => array(),
								'icon'         => $icon,
							);
						}
					}
				}
				$attributes = $converted_attributes;
				
				// Debug log
				if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
					error_log( 'get_category_display_attributes_with_parents - Found attributes for category: ' . $current_id . ', Converted Count: ' . count( $attributes ) );
				}
				
				break; // Use first found (most specific)
			}

			// Get parent category
			$term = get_term( $current_id, 'product_cat' );
			if ( $term && ! is_wp_error( $term ) && $term->parent > 0 ) {
				$current_id = $term->parent;
			} else {
				break;
			}
		}

		return $attributes;
	}

	/**
	 * Get all WooCommerce attributes
	 */
	private function get_woocommerce_attributes() {
		if ( ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
			return array();
		}

		$attributes = wc_get_attribute_taxonomies();
		
		if ( empty( $attributes ) || ! is_array( $attributes ) ) {
			return array();
		}

		$result = array();

		foreach ( $attributes as $attribute ) {
			if ( ! is_object( $attribute ) || ! isset( $attribute->attribute_name ) ) {
				continue;
			}

			$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
			
			// Use attribute_label directly
			$label = isset( $attribute->attribute_label ) ? $attribute->attribute_label : '';
			
			// Fallback to taxonomy name if label is empty
			if ( empty( $label ) ) {
				$label = str_replace( 'pa_', '', $taxonomy );
				$label = ucwords( str_replace( array( '-', '_' ), ' ', $label ) );
			}
			
			$result[ $taxonomy ] = array(
				'name'     => $label,
				'slug'     => $taxonomy,
				'id'       => isset( $attribute->attribute_id ) ? $attribute->attribute_id : 0,
			);
		}

		// Sort by name for better UX
		if ( ! empty( $result ) ) {
			uasort( $result, function( $a, $b ) {
				return strcmp( $a['name'], $b['name'] );
			} );
		}

		return $result;
	}

	/**
	 * Get all categories (hierarchical)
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

		// Organize categories hierarchically - all levels
		$organized = array();
		$children = array();
		
		// Group all categories by their parent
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
		
		// Recursively add children to parents (all levels)
		$this->attach_children_to_categories( $organized, $children );

		return $organized;
	}
	
	/**
	 * Recursively attach children to category objects (all levels)
	 */
	private function attach_children_to_categories( &$categories, $children_map ) {
		foreach ( $categories as $category ) {
			if ( isset( $children_map[ $category->term_id ] ) ) {
				$category->children = $children_map[ $category->term_id ];
				// Recursively attach children to these children
				$this->attach_children_to_categories( $category->children, $children_map );
			} else {
				$category->children = array();
			}
		}
	}

	/**
	 * Get all child category IDs recursively
	 */
	private function get_category_children_ids( $category_id ) {
		$children_ids = array();
		$children = get_terms( array(
			'taxonomy'   => 'product_cat',
			'parent'     => $category_id,
			'hide_empty' => false,
			'fields'     => 'ids',
		) );

		if ( ! is_wp_error( $children ) && ! empty( $children ) ) {
			foreach ( $children as $child_id ) {
				$children_ids[] = $child_id;
				// Get grandchildren recursively
				$grandchildren = $this->get_category_children_ids( $child_id );
				$children_ids = array_merge( $children_ids, $grandchildren );
			}
		}

		return $children_ids;
	}

	/**
	 * Render category item recursively
	 */
	private function render_category_item( $category, $attributes, $saved_attributes, $level = 0 ) {
		$category_attributes = isset( $saved_attributes[ $category->term_id ] ) ? $saved_attributes[ $category->term_id ] : array();
		$has_children = ! empty( $category->children );
		$has_attributes = ! empty( $category_attributes );
		$has_products = $category->count > 0;
		$indent_class = $level > 0 ? 'category-child level-' . $level : '';
		
		// Debug: log what we found for this category
		error_log( sprintf( 
			'Rendering category %d (%s): has %d attributes saved', 
			$category->term_id, 
			$category->name,
			count( $category_attributes )
		) );
		
		// Check if attributes are inherited from parent
		$is_inherited = false;
		if ( $category->parent > 0 ) {
			$parent_attributes = isset( $saved_attributes[ $category->parent ] ) ? $saved_attributes[ $category->parent ] : array();
			if ( ! empty( $parent_attributes ) && empty( $category_attributes ) ) {
				$is_inherited = true;
				$category_attributes = $parent_attributes;
			}
		}
		?>
		<div class="display-attributes-category-item <?php echo esc_attr( $indent_class ); ?>" 
			 data-category-id="<?php echo esc_attr( $category->term_id ); ?>"
			 data-category-name="<?php echo esc_attr( strtolower( $category->name ) ); ?>"
			 data-has-products="<?php echo $has_products ? '1' : '0'; ?>"
			 data-has-attributes="<?php echo $has_attributes ? '1' : '0'; ?>">
			<div class="display-attributes-category-header">
				<h3>
					<?php if ( $level > 0 ) : ?>
						<span class="category-indent" style="display: inline-block; width: <?php echo $level * 20; ?>px;"></span>
						<span class="category-arrow">└</span>
					<?php endif; ?>
					<?php echo esc_html( $category->name ); ?>
					<span class="category-count">(<?php echo esc_html( $category->count ); ?> <?php esc_html_e( 'محصول', 'hello-elementor' ); ?>)</span>
					<?php if ( $has_attributes ) : ?>
						<span class="has-attributes-badge <?php echo $is_inherited ? 'inherited' : ''; ?>">
							✓ <?php echo count( $category_attributes ); ?> ویژگی
							<?php if ( $is_inherited ) : ?>
								<span class="inherited-label">(از دسته مادر)</span>
							<?php endif; ?>
						</span>
					<?php endif; ?>
				</h3>
				<button type="button" class="toggle-category button-link" data-category-id="<?php echo esc_attr( $category->term_id ); ?>">
					<span class="toggle-text"><?php esc_html_e( 'نمایش', 'hello-elementor' ); ?></span>
				</button>
			</div>
			<div class="display-attributes-category-content" id="category-<?php echo esc_attr( $category->term_id ); ?>" style="display: none;">
				<?php if ( $is_inherited ) : ?>
					<div class="inherited-notice">
						<p><?php esc_html_e( 'این دسته‌بندی از دسته مادر ارث‌بری می‌کند. برای تغییر، ویژگی‌های جدید را انتخاب کنید.', 'hello-elementor' ); ?></p>
					</div>
				<?php endif; ?>
				<div class="display-attributes-slots">
					<?php for ( $i = 0; $i < 4; $i++ ) : ?>
						<?php
						$slot_data = isset( $saved_attributes[ $category->term_id ][ $i ] ) ? $saved_attributes[ $category->term_id ][ $i ] : array();
						// Two parts per slot: A (before |) and B (after |)
						$selected_a = array();
						$selected_b = array();
						if ( isset( $slot_data['attributes_a'] ) && is_array( $slot_data['attributes_a'] ) ) {
							$selected_a = $slot_data['attributes_a'];
						}
						if ( isset( $slot_data['attributes_b'] ) && is_array( $slot_data['attributes_b'] ) ) {
							$selected_b = $slot_data['attributes_b'];
						}
						// Old format: single "attributes" → part A only
						if ( empty( $selected_a ) && empty( $selected_b ) && isset( $slot_data['attributes'] ) && is_array( $slot_data['attributes'] ) ) {
							$selected_a = $slot_data['attributes'];
						}
						if ( empty( $selected_a ) && empty( $selected_b ) && isset( $slot_data['attribute'] ) ) {
							$selected_a = array( $slot_data['attribute'] );
						}
						$selected_icon = isset( $slot_data['icon'] ) ? $slot_data['icon'] : '';
						$custom_a = array_values( array_filter( $selected_a, function( $x ) { return strpos( (string) $x, 'pa_' ) !== 0; } ) );
						$custom_b = array_values( array_filter( $selected_b, function( $x ) { return strpos( (string) $x, 'pa_' ) !== 0; } ) );
						?>
						<div class="display-attributes-slot">
							<label class="slot-label">
								<?php printf( esc_html__( 'ویژگی %d', 'hello-elementor' ), $i + 1 ); ?>
								<span class="max-selection-hint" style="font-size: 11px; color: #999;">(اولین مورد هر بخش که محصول داشته باشد → نمایش: بخش۱ | بخش۲)</span>
							</label>
							<div class="slot-two-parts" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 8px;">
								<?php foreach ( array( 'a' => __( 'بخش اول (قبل از خط |)', 'hello-elementor' ), 'b' => __( 'بخش دوم (بعد از خط |)', 'hello-elementor' ) ) as $part => $part_label ) : ?>
									<?php
									$sel = $part === 'a' ? $selected_a : $selected_b;
									$cust = $part === 'a' ? $custom_a : $custom_b;
									?>
									<div class="slot-part slot-part-<?php echo esc_attr( $part ); ?>">
										<label class="custom-attr-label" style="font-size: 12px; color: #666;"><?php echo esc_html( $part_label ); ?></label>
										<div class="attributes-checkbox-list" style="margin-top: 4px;">
											<?php if ( ! empty( $attributes ) ) : ?>
												<?php foreach ( $attributes as $taxonomy => $attribute_data ) : ?>
													<label class="attribute-checkbox"><input type="checkbox" name="category_display_attributes[<?php echo esc_attr( $category->term_id ); ?>][<?php echo esc_attr( $i ); ?>][attributes_<?php echo esc_attr( $part ); ?>][]" value="<?php echo esc_attr( $taxonomy ); ?>" <?php checked( in_array( $taxonomy, $sel, true ), true ); ?> class="attribute-checkbox-input" data-slot-index="<?php echo esc_attr( $i ); ?>" data-category-id="<?php echo esc_attr( $category->term_id ); ?>"><span><?php echo esc_html( $attribute_data['name'] ); ?></span></label>
												<?php endforeach; ?>
											<?php endif; ?>
										</div>
										<div class="attribute-custom-fields" style="margin-top: 6px;">
											<div style="display: flex; gap: 6px; flex-wrap: wrap;">
												<?php for ( $c = 1; $c <= 5; $c++ ) : ?>
													<input type="text" name="category_display_attributes[<?php echo esc_attr( $category->term_id ); ?>][<?php echo esc_attr( $i ); ?>][custom_<?php echo esc_attr( $c ); ?>_<?php echo esc_attr( $part ); ?>]" class="attribute-custom-input regular-text" placeholder="<?php echo $c === 1 ? esc_attr__( 'دستی', 'hello-elementor' ) : ''; ?>" value="<?php echo esc_attr( isset( $cust[ $c - 1 ] ) ? $cust[ $c - 1 ] : '' ); ?>" style="max-width: 120px;" />
												<?php endfor; ?>
											</div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
							<div class="attribute-icon-field" style="margin-top: 10px;">
								<label class="icon-label"><?php esc_html_e( 'آیکون SVG', 'hello-elementor' ); ?></label>
								<div class="icon-upload-wrapper">
									<input 
										type="hidden" 
										name="category_display_attributes[<?php echo esc_attr( $category->term_id ); ?>][<?php echo esc_attr( $i ); ?>][icon]" 
										class="attribute-icon-id" 
										data-slot-index="<?php echo esc_attr( $i ); ?>"
										value="<?php echo esc_attr( $selected_icon ); ?>"
									/>
									<div class="icon-upload-controls">
										<button type="button" class="button icon-upload-btn" data-slot-index="<?php echo esc_attr( $i ); ?>" data-category-id="<?php echo esc_attr( $category->term_id ); ?>">
											<?php esc_html_e( 'آپلود فایل SVG', 'hello-elementor' ); ?>
										</button>
										<button type="button" class="button icon-remove-btn" style="display: <?php echo ! empty( $selected_icon ) ? 'inline-block' : 'none'; ?>;">
											<?php esc_html_e( 'حذف', 'hello-elementor' ); ?>
										</button>
									</div>
									<div class="attribute-icon-preview" id="preview-icon-<?php echo esc_attr( $category->term_id ); ?>-<?php echo esc_attr( $i ); ?>" style="display: <?php echo ! empty( $selected_icon ) ? 'flex' : 'none'; ?>;">
										<?php 
										if ( ! empty( $selected_icon ) ) {
											// Check if it's a URL
											if ( filter_var( $selected_icon, FILTER_VALIDATE_URL ) ) {
												echo '<img src="' . esc_url( $selected_icon ) . '" alt="Icon" style="max-width: 24px; max-height: 24px;" />';
											} elseif ( is_numeric( $selected_icon ) ) {
												// If it's an attachment ID, get the URL
												$icon_url = wp_get_attachment_url( absint( $selected_icon ) );
												if ( $icon_url ) {
													echo '<img src="' . esc_url( $icon_url ) . '" alt="Icon" style="max-width: 24px; max-height: 24px;" />';
												}
											} else {
												// Old format: SVG code
												echo wp_kses_post( $selected_icon );
											}
										}
										?>
									</div>
								</div>
							</div>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>
		<?php
		// Render children recursively (only direct children - 1 level deep)
		if ( $has_children && $level < 1 ) {
			foreach ( $category->children as $child ) {
				$this->render_category_item( $child, $attributes, $saved_attributes, $level + 1 );
			}
		}
	}

	/**
	 * Collect all category IDs (parent and direct children only)
	 */
	private function collect_all_category_ids( $categories, $level = 0 ) {
		$ids = array();
		foreach ( $categories as $category ) {
			$ids[] = $category->term_id;
			// Only go 1 level deep (parent and direct children only)
			if ( ! empty( $category->children ) && $level < 1 ) {
				$child_ids = $this->collect_all_category_ids( $category->children, $level + 1 );
				$ids = array_merge( $ids, $child_ids );
			}
		}
		return $ids;
	}
	
	/**
	 * Render admin page
	 */
	public function render_page() {
		$categories = $this->get_all_categories();
		$attributes = $this->get_woocommerce_attributes();
		$saved_attributes = get_option( self::OPTION_NAME, array() );
		
		// Debug: log what we're loading
		error_log( 'Loading display attributes for categories: ' . print_r( array_keys( $saved_attributes ), true ) );

		// Show success message if settings were updated
		if ( isset( $_GET['settings-updated'] ) && $_GET['settings-updated'] === 'true' ) {
			add_settings_error(
				'hello_category_display_attributes',
				'settings_updated',
				__( 'تنظیمات با موفقیت ذخیره شد.', 'hello-elementor' ),
				'success'
			);
		}

		// Show success message if settings were cleared
		if ( isset( $_GET['settings-cleared'] ) && $_GET['settings-cleared'] === 'true' ) {
			add_settings_error(
				'hello_category_display_attributes',
				'settings_cleared',
				__( 'همه انتخاب‌های دسته‌بندی‌ها با موفقیت پاک شدند.', 'hello-elementor' ),
				'success'
			);
		}

		settings_errors( 'hello_category_display_attributes' );
		
		// Debug: Check attributes count
		$attributes_count = is_array( $attributes ) ? count( $attributes ) : 0;
		?>
		<div class="wrap hello-category-display-attributes-wrap">
			<h1><?php esc_html_e( 'ویژگی‌های نمایشی دسته‌بندی', 'hello-elementor' ); ?></h1>
			<p class="description">
				<?php esc_html_e( 'برای هر دسته‌بندی (مادر یا فرزند)، حداکثر 4 ویژگی انتخاب کنید که در کارت محصولات نمایش داده شوند. این تنظیمات به طور خودکار برای تمام زیرمجموعه‌های دسته‌بندی انتخاب شده اعمال می‌شود.', 'hello-elementor' ); ?>
			</p>
			
			<?php if ( $attributes_count > 0 ) : ?>
				<div class="notice notice-info inline">
					<p><strong><?php esc_html_e( 'تعداد ویژگی‌های موجود:', 'hello-elementor' ); ?></strong> <?php echo esc_html( $attributes_count ); ?></p>
				</div>
			<?php else : ?>
				<div class="notice notice-warning inline">
					<p><?php esc_html_e( 'هیچ ویژگی محصولی در سایت یافت نشد. لطفاً ابتدا ویژگی‌های محصول را در WooCommerce > Attributes ایجاد کنید.', 'hello-elementor' ); ?></p>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $categories ) ) : ?>
				<div class="admin-actions-row" style="margin: 20px 0;">
					<button type="button" class="button expand-all-btn">
						<?php esc_html_e( 'باز کردن همه', 'hello-elementor' ); ?>
					</button>
					<button type="button" class="button collapse-all-btn">
						<?php esc_html_e( 'بستن همه', 'hello-elementor' ); ?>
					</button>
					<button type="button" class="button button-secondary clear-all-btn" style="margin-right: 10px;">
						<?php esc_html_e( 'پاک کردن انتخاب‌ها', 'hello-elementor' ); ?>
					</button>
				</div>
			<?php endif; ?>

			<form method="post" action="" accept-charset="UTF-8">
				<?php wp_nonce_field( 'hello_category_display_attributes_save', 'hello_category_display_attributes_nonce' ); ?>
				
				<?php
				// Collect all category IDs that will be rendered in the form
				$all_category_ids = $this->collect_all_category_ids( $categories );
				?>
				<input type="hidden" name="submitted_categories" value="<?php echo esc_attr( implode( ',', $all_category_ids ) ); ?>" />

				<div class="display-attributes-categories-list">
					<?php
					if ( ! empty( $categories ) ) {
						foreach ( $categories as $category ) {
							$this->render_category_item( $category, $attributes, $saved_attributes, 0 );
						}
					} else {
						echo '<p>' . esc_html__( 'هیچ دسته‌بندی‌ای یافت نشد.', 'hello-elementor' ) . '</p>';
					}
					?>
				</div>

				<div class="form-actions" style="margin-top: 20px;">
					<?php submit_button( __( 'ذخیره تغییرات', 'hello-elementor' ), 'primary', 'hello_category_display_attributes_save', false ); ?>
					<button type="submit" name="hello_category_display_attributes_clear_all" class="button button-secondary" style="margin-right: 10px;" onclick="return confirm('<?php echo esc_js( __( 'آیا مطمئن هستید که می‌خواهید همه انتخاب‌های دسته‌بندی‌ها را پاک کنید؟', 'hello-elementor' ) ); ?>');">
						<?php esc_html_e( 'پاک کردن انتخاب‌ها', 'hello-elementor' ); ?>
					</button>
				</div>
			</form>
		</div>
		<?php
	}
}

// Initialize
new Hello_Category_Display_Attributes_Admin();

