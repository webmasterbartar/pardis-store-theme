<?php
/**
 * The template for displaying the footer.
 *
 * Contains the body & html closing tags.
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) {
	if ( hello_elementor_display_header_footer() ) {
		if ( did_action( 'elementor/loaded' ) && hello_header_footer_experiment_active() ) {
			get_template_part( 'template-parts/dynamic-footer' );
		} else {
			get_template_part( 'template-parts/footer' );
		}
	}
}
?>

<?php wp_footer(); ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const persianMap = {0:'۰',1:'۱',2:'۲',3:'۳',4:'۴',5:'۵',6:'۶',7:'۷',8:'۸',9:'۹'};

  function traverse(node) {
    if (node.nodeType === 3) {
      // فقط متن خالص
      const text = node.nodeValue;
      if (/[0-9]/.test(text)) {
        node.nodeValue = text.replace(/[0-9]/g, d => persianMap[d]);
      }
    } else {
      // از بین فرزندان عبور کن اما به script و style و textarea کاری نداشته باش
      const tag = node.tagName ? node.tagName.toLowerCase() : '';
      if (['script','style','textarea','code','pre'].includes(tag)) return;
      for (let i = 0; i < node.childNodes.length; i++) {
        traverse(node.childNodes[i]);
      }
    }
  }

  traverse(document.body);
});
</script>


</body>
</html>
