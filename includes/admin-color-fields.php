<?php
/**
 * Add Color Picker to pa_switch-color taxonomy
 */

// Add field to "Add New" screen
add_action( 'pa_switch-color_add_form_fields', 'hello_elementor_add_color_picker_field' );
function hello_elementor_add_color_picker_field() {
    ?>
    <div class="form-field term-color-wrap">
        <label for="product_attribute_color"><?php _e( 'رنگ', 'hello-elementor' ); ?></label>
        <input type="text" name="product_attribute_color" id="product_attribute_color" value="" class="hello-color-picker" data-default-color="#ffffff" />
        <p><?php _e( 'یک رنگ برای این ویژگی انتخاب کنید.', 'hello-elementor' ); ?></p>
    </div>
    <?php
}

// Add field to "Edit" screen
add_action( 'pa_switch-color_edit_form_fields', 'hello_elementor_edit_color_picker_field' );
function hello_elementor_edit_color_picker_field( $term ) {
    $color = get_term_meta( $term->term_id, 'product_attribute_color', true );
    $color = ( ! empty( $color ) ) ? $color : '#ffffff';
    ?>
    <tr class="form-field term-color-wrap">
        <th scope="row"><label for="product_attribute_color"><?php _e( 'رنگ', 'hello-elementor' ); ?></label></th>
        <td>
            <input type="text" name="product_attribute_color" id="product_attribute_color" value="<?php echo esc_attr( $color ); ?>" class="hello-color-picker" data-default-color="#ffffff" />
            <p class="description"><?php _e( 'یک رنگ برای این ویژگی انتخاب کنید.', 'hello-elementor' ); ?></p>
        </td>
    </tr>
    <?php
}

// Save the field
add_action( 'created_pa_switch-color', 'hello_elementor_save_color_meta' );
add_action( 'edited_pa_switch-color', 'hello_elementor_save_color_meta' );
function hello_elementor_save_color_meta( $term_id ) {
    if ( isset( $_POST['product_attribute_color'] ) ) {
        update_term_meta( $term_id, 'product_attribute_color', sanitize_hex_color( $_POST['product_attribute_color'] ) );
    }
}

// Enqueue Color Picker Scripts
add_action( 'admin_enqueue_scripts', 'hello_elementor_enqueue_admin_color_picker' );
function hello_elementor_enqueue_admin_color_picker( $hook_suffix ) {
    if ( 'edit-tags.php' === $hook_suffix || 'term.php' === $hook_suffix ) {
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
        add_action( 'admin_footer', 'hello_elementor_color_picker_js' );
    }
}

// JS initialization
function hello_elementor_color_picker_js() {
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('.hello-color-picker').wpColorPicker();
        });
    </script>
    <?php
}
