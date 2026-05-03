<?php
/**
 * Add "All Features" button after short description
 */
add_action( 'woocommerce_single_product_summary', 'hello_elementor_add_features_scroll_button', 11 );
function hello_elementor_add_features_scroll_button() {
	?>
	<div class="features-scroll-separator">
		<button id="scroll-to-features-btn" class="features-scroll-btn">
			<?php esc_html_e( 'همه ویژگی ها', 'hello-elementor' ); ?>
			<span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle; margin-right: 4px;">arrow_downward</span>
		</button>
	</div>

	<style>
		.features-scroll-separator {
			display: flex;
			align-items: center;
			justify-content: center;
			margin: 0px 0px 0px 0px;
			position: relative;
		}
		.features-scroll-separator::before,
		.features-scroll-separator::after {
			content: '';
			flex: 1;
			height: 1px;
			background-color: #e5e7eb; /* gray-200 */
		}
		.features-scroll-btn {
			background: none;
			border: 1px solid #e5e7eb;
			border-radius: 20px;
			padding: 6px 16px;
			font-size: 13px;
			color: var(--text-secondary, #6b7280);
			cursor: pointer;
			margin: 0 12px;
			display: inline-flex;
			align-items: center;
			transition: all 0.3s ease;
			white-space: nowrap;
		}
		.features-scroll-btn:hover {
			border-color: var(--primary-color, #007bff);
			color: var(--primary-color, #007bff);
			background-color: rgba(0, 123, 255, 0.05);
		}
	</style>

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			const scrollBtn = document.getElementById('scroll-to-features-btn');
			if (scrollBtn) {
				scrollBtn.addEventListener('click', function() {
					// Target the product tabs section or features section
					const targetSection = document.querySelector('.product-tabs-section') || document.querySelector('#tab-description') || document.querySelector('.woocommerce-tabs');
					
					if (targetSection) {
						// Add a small offset for sticky header if exists
						const offset = 100; 
						const elementPosition = targetSection.getBoundingClientRect().top;
						const offsetPosition = elementPosition + window.pageYOffset - offset;
				
						window.scrollTo({
							top: offsetPosition,
							behavior: "smooth"
						});

						// Optionally trigger the "Additional Information" tab click if it exists
						const additionalInfoTab = document.querySelector('li.additional_information_tab a');
						if (additionalInfoTab) {
							additionalInfoTab.click();
						}
					}
				});
			}
		});
	</script>
	<?php
}
