/**
 * WooCommerce Archive Page JavaScript
 */
(function ($) {
	'use strict';

	/**
	 * Handle skeleton loading for product images
	 */
	function initSkeletonLoading() {
		// Handle images that already loaded (cached)
		$('.product-image').each(function() {
			var $img = $(this);
			var $container = $img.closest('.product-image-container');
			var $skeleton = $container.find('.skeleton-image');
			
			// Check if image is already loaded
			if (this.complete && this.naturalHeight !== 0) {
				$img.addClass('loaded');
				$skeleton.addClass('hidden');
			} else {
				// If not loaded, wait for load event
				$img.on('load', function() {
					$(this).addClass('loaded');
					$skeleton.addClass('hidden');
				});
				
				// Fallback: hide skeleton after timeout if image fails to load
				setTimeout(function() {
					if (!$img.hasClass('loaded')) {
						$img.addClass('loaded');
						$skeleton.addClass('hidden');
					}
				}, 5000);
			}
		});
	}

	// Initialize on document ready
	$(document).ready(function() {
		initSkeletonLoading();
	});

	/**
	 * AJAX add-to-cart for archive product cards
	 * (همسان با رفتار دکمه‌های صفحه اصلی)
	 */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.product-cart-button[data-product-id]');
		if (!btn) return;

		// فقط روی صفحات آرشیو ووکامرس فعال باشد
		if (!document.body.classList.contains('woocommerce') && !document.body.classList.contains('woocommerce-page')) {
			return;
		}

		e.preventDefault();
		if (btn.classList.contains('is-loading')) return;

		var productId = btn.getAttribute('data-product-id');
		if (!productId) return;

		var qty = btn.getAttribute('data-quantity') || 1;
		var body = new URLSearchParams();
		body.append('product_id', productId);
		body.append('quantity', qty);

		var ajaxUrl = null;
		if (window.wc_add_to_cart_params && window.wc_add_to_cart_params.wc_ajax_url) {
			ajaxUrl = window.wc_add_to_cart_params.wc_ajax_url.replace('%%endpoint%%', 'add_to_cart');
		} else if (window.wc_ajax_url) {
			ajaxUrl = window.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart');
		} else {
			ajaxUrl = window.location.origin + '/?wc-ajax=add_to_cart';
		}

		// بروزرسانی خوش‌بینانهٔ شمارندهٔ سبد خرید
		var badge = document.querySelector('.floating-cart-button .floating-cart-badge');
		var qInt = parseInt(qty, 10);
		if (isNaN(qInt) || qInt < 1) qInt = 1;
		if (badge) {
			var dataCountAttr = badge.getAttribute('data-count');
			var currentCount = parseInt(dataCountAttr, 10);
			if (isNaN(currentCount) || currentCount < 0) currentCount = 0;
			var optimisticNext = currentCount + qInt;
			badge.setAttribute('data-count', optimisticNext);
			badge.textContent = optimisticNext;
			if (optimisticNext > 0) {
				badge.classList.add('is-visible');
			}
		}

		btn.classList.add('is-loading');

		fetch(ajaxUrl, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
			},
			credentials: 'same-origin',
			body: body.toString()
		})
		.then(function (res) {
			if (!res.ok) throw new Error('Request failed');
			return res.json();
		})
		.then(function (data) {
			btn.classList.remove('is-loading');
			if (!data || data.error) {
				// اگر سرور خطا داد، شمارنده را به وضعیت قبلی برگردان
				var badge = document.querySelector('.floating-cart-button .floating-cart-badge');
				if (badge) {
					var dataCountAttr = badge.getAttribute('data-count');
					var current = parseInt(dataCountAttr, 10);
					if (!isNaN(current)) {
						var rollback = current - qInt;
						if (rollback < 0) rollback = 0;
						badge.setAttribute('data-count', rollback);
						badge.textContent = rollback;
						if (!rollback) {
							badge.classList.remove('is-visible');
						}
					}
				}
				btn.classList.add('is-error');
				setTimeout(function () {
					btn.classList.remove('is-error');
				}, 2000);
				return;
			}
			btn.classList.add('added-success');
			setTimeout(function () {
				btn.classList.remove('added-success');
			}, 5000);
		})
		.catch(function () {
			btn.classList.remove('is-loading');
			// خطا: شمارنده را به وضعیت قبلی برگردان
			var badge = document.querySelector('.floating-cart-button .floating-cart-badge');
			if (badge) {
				var dataCountAttr = badge.getAttribute('data-count');
				var current = parseInt(dataCountAttr, 10);
				if (!isNaN(current)) {
					var rollback = current - qInt;
					if (rollback < 0) rollback = 0;
					badge.setAttribute('data-count', rollback);
					badge.textContent = rollback;
					if (!rollback) {
						badge.classList.remove('is-visible');
					}
				}
			}
			btn.classList.add('is-error');
			setTimeout(function () {
				btn.classList.remove('is-error');
			}, 2000);
		});
	});

	/**
	 * Toggle filter section (open/close)
	 */
	function toggleFilter(filterName) {
		var $icon = $('#' + filterName + '-icon');
		var $content = $('#' + filterName + '-content');

		if ($content.length) {
			if ($content.hasClass('hidden')) {
				$content.removeClass('hidden');
				$icon.addClass('rotate-180');
			} else {
				$content.addClass('hidden');
				$icon.removeClass('rotate-180');
			}
		}
	}

	/**
	 * Toggle filters sidebar (mobile)
	 */
	function toggleFilters() {
		var $sidebar = $('#filtersSidebar');
		var $overlay = $('#filtersOverlay');
		
		if ($sidebar.length) {
			if ($sidebar.hasClass('hidden')) {
				$sidebar.removeClass('hidden');
				if ($overlay.length) {
					$overlay.addClass('active');
					// Prevent body scroll when sidebar is open
					$('body').css('overflow', 'hidden');
				}
			} else {
				$sidebar.addClass('hidden');
				if ($overlay.length) {
					$overlay.removeClass('active');
					// Restore body scroll
					$('body').css('overflow', '');
				}
			}
		}
	}

	/**
	 * Toggle sort dropdown (mobile)
	 */
	function toggleSort() {
		var $dropdown = $('#sortDropdown');
		if ($dropdown.length) {
			if ($dropdown.hasClass('hidden')) {
				$dropdown.removeClass('hidden');
			} else {
				$dropdown.addClass('hidden');
			}
		}
	}

	/**
	 * Apply price filter
	 */
	function applyPriceFilter() {
		var minPrice = $('#min_price').val();
		var maxPrice = $('#max_price').val();
		var currentUrl = window.location.href;
		var url = new URL(currentUrl);
		
		// Remove /page/X/ from pathname
		url.pathname = url.pathname.replace(/\/page\/\d+\//, '/');
		
		// Remove existing price parameters
		url.searchParams.delete('min_price');
		url.searchParams.delete('max_price');
		url.searchParams.delete('paged'); // Reset pagination
		
		// Add new price parameters if they have values
		if (minPrice && parseFloat(minPrice) > 0) {
			url.searchParams.set('min_price', minPrice);
		}
		if (maxPrice && parseFloat(maxPrice) > 0) {
			url.searchParams.set('max_price', maxPrice);
		}
		
		// Redirect to filtered URL
		window.location.href = url.toString();
	}

	// Make functions globally available
	window.toggleFilter = toggleFilter;
	window.toggleFilters = toggleFilters;
	window.toggleSort = toggleSort;
	window.applyPriceFilter = applyPriceFilter;

	/**
	 * Initialize Price Range Slider
	 */
	function initPriceRangeSlider() {
		var $rangeTrack = $('.range-track');
		if (!$rangeTrack.length) {
			return;
		}

		var minPrice = parseFloat($rangeTrack.data('min')) || 0;
		var maxPrice = parseFloat($rangeTrack.data('max')) || 100000000;
		var $minThumb = $rangeTrack.find('.range-thumb-min');
		var $maxThumb = $rangeTrack.find('.range-thumb-max');
		var $minInput = $('#min_price');
		var $maxInput = $('#max_price');
		var isDragging = false;
		var currentThumb = null;

		// Update input values from thumbs
		function updateInputs() {
			var trackWidth = $rangeTrack.width();
			var minLeft = parseFloat($minThumb.css('left')) || 0;
			var maxLeft = parseFloat($maxThumb.css('left')) || 100;
			
			var minPercent = (minLeft / trackWidth) * 100;
			var maxPercent = (maxLeft / trackWidth) * 100;
			
			var minValue = Math.round(minPrice + (maxPrice - minPrice) * (minPercent / 100));
			var maxValue = Math.round(minPrice + (maxPrice - minPrice) * (maxPercent / 100));
			
			// Ensure min doesn't exceed max and vice versa
			if (minValue > maxValue) {
				minValue = maxValue;
			}
			if (maxValue < minValue) {
				maxValue = minValue;
			}
			
			$minInput.val(minValue);
			$maxInput.val(maxValue);
		}

		// Update thumbs from input values
		function updateThumbs() {
			var minValue = parseFloat($minInput.val()) || minPrice;
			var maxValue = parseFloat($maxInput.val()) || maxPrice;
			
			// Ensure values are within range
			minValue = Math.max(minPrice, Math.min(maxPrice, minValue));
			maxValue = Math.max(minPrice, Math.min(maxPrice, maxValue));
			
			if (minValue > maxValue) {
				minValue = maxValue;
			}
			if (maxValue < minValue) {
				maxValue = minValue;
			}
			
			var trackWidth = $rangeTrack.width();
			var thumbWidth = 16;
			var minPercent = ((minValue - minPrice) / (maxPrice - minPrice)) * 100;
			var maxPercent = ((maxValue - minPrice) / (maxPrice - minPrice)) * 100;
			
			// Calculate positions accounting for thumb width
			var minLeft = Math.max(thumbWidth / 2, Math.min(trackWidth - thumbWidth / 2, (minPercent / 100) * trackWidth));
			var maxLeft = Math.max(thumbWidth / 2, Math.min(trackWidth - thumbWidth / 2, (maxPercent / 100) * trackWidth));
			
			// Ensure thumbs don't cross
			if (minLeft >= maxLeft) {
				minLeft = maxLeft - thumbWidth;
			}
			
			$minThumb.css('left', minLeft + 'px');
			$maxThumb.css('left', maxLeft + 'px');
		}

		// Handle thumb dragging
		$minThumb.add($maxThumb).on('mousedown touchstart', function(e) {
			e.preventDefault();
			isDragging = true;
			currentThumb = $(this);
			$(document).on('mousemove touchmove', handleDrag);
			$(document).on('mouseup touchend', stopDrag);
		});

		function handleDrag(e) {
			if (!isDragging || !currentThumb) return;
			
			var trackOffset = $rangeTrack.offset().left;
			var trackWidth = $rangeTrack.width();
			var thumbWidth = 16; // Width of thumb
			var clientX = e.type === 'touchmove' ? e.originalEvent.touches[0].clientX : e.clientX;
			var newLeft = clientX - trackOffset;
			
			// Constrain to track bounds (accounting for thumb width)
			newLeft = Math.max(thumbWidth / 2, Math.min(trackWidth - thumbWidth / 2, newLeft));
			
			// Prevent thumbs from crossing
			if (currentThumb.hasClass('range-thumb-min')) {
				var maxLeft = parseFloat($maxThumb.css('left')) || trackWidth;
				if (maxLeft > 0) {
					newLeft = Math.min(newLeft, maxLeft - thumbWidth);
				}
			} else {
				var minLeft = parseFloat($minThumb.css('left')) || 0;
				newLeft = Math.max(newLeft, minLeft + thumbWidth);
			}
			
			currentThumb.css('left', newLeft + 'px');
			updateInputs();
		}

		function stopDrag() {
			isDragging = false;
			currentThumb = null;
			$(document).off('mousemove touchmove', handleDrag);
			$(document).off('mouseup touchend', stopDrag);
		}

		// Remove old event listeners to prevent duplicates
		$minInput.off('.price-slider .price-filter');
		$maxInput.off('.price-slider .price-filter');
		$minThumb.off('.price-filter');
		$maxThumb.off('.price-filter');

		// Update thumbs when inputs change
		$minInput.on('input.price-slider', function() {
			updateThumbs();
		});

		$maxInput.on('input.price-slider', function() {
			updateThumbs();
		});

		// Auto-apply filter when inputs change (with debounce)
		var priceFilterTimeout;
		$minInput.on('input.price-filter change.price-filter', function() {
			clearTimeout(priceFilterTimeout);
			priceFilterTimeout = setTimeout(function() {
				applyPriceFilter();
			}, 1000); // Wait 1 second after user stops typing
		});

		$maxInput.on('input.price-filter change.price-filter', function() {
			clearTimeout(priceFilterTimeout);
			priceFilterTimeout = setTimeout(function() {
				applyPriceFilter();
			}, 1000); // Wait 1 second after user stops typing
		});

		// Auto-apply filter when slider is released
		var sliderReleaseTimeout;
		$minThumb.on('mouseup.price-filter touchend.price-filter', function() {
			clearTimeout(sliderReleaseTimeout);
			sliderReleaseTimeout = setTimeout(function() {
				applyPriceFilter();
			}, 300); // Wait 300ms after slider release
		});

		$maxThumb.on('mouseup.price-filter touchend.price-filter', function() {
			clearTimeout(sliderReleaseTimeout);
			sliderReleaseTimeout = setTimeout(function() {
				applyPriceFilter();
			}, 300); // Wait 300ms after slider release
		});

		// Initialize thumbs position from current input values
		updateThumbs();
	}

	/**
	 * Add to Cart AJAX Handler
	 */
	function initAddToCartButton() {
		$(document).on('click', '.product-cart-button:not(:disabled)', function(e) {
			e.preventDefault();
			
			var $button = $(this);
			var productId = $button.data('product-id');
			
			if (!productId) {
				return;
			}
			
			// Disable button and show loading state
			$button.prop('disabled', true);
			var $icon = $button.find('.product-cart-icon');
			var originalHTML = $icon.html();
			$icon.html('<svg class="product-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>');
			
			// WooCommerce AJAX endpoint
			var ajaxUrl = '/?wc-ajax=add_to_cart';
			// Try to use WooCommerce's AJAX URL if available
			if (typeof wc_add_to_cart_params !== 'undefined' && wc_add_to_cart_params.wc_ajax_url) {
				ajaxUrl = wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart');
			}
			
			// AJAX request
			$.ajax({
				type: 'POST',
				url: ajaxUrl,
				data: {
					product_id: productId,
					quantity: 1
				},
				dataType: 'json',
				success: function(response) {
					if (response.error && response.product_url) {
						// If product requires options, redirect to product page
						window.location = response.product_url;
					} else {
						// Trigger WooCommerce's standard added_to_cart event first
						$('body').trigger('added_to_cart', [response.fragments || {}, response.cart_hash || '', $button]);
						
						// Always request fresh fragments to ensure mini cart is updated
						var fragmentUrl = '/?wc-ajax=get_refreshed_fragments';
						if (typeof wc_add_to_cart_params !== 'undefined' && wc_add_to_cart_params.wc_ajax_url) {
							fragmentUrl = wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'get_refreshed_fragments');
						} else if (typeof WC !== 'undefined' && WC.ajax && WC.ajax.get_refreshed_fragments) {
							// Use WooCommerce's built-in method if available
							WC.ajax.get_refreshed_fragments();
						}
						
						// Request fresh fragments
						$.post(fragmentUrl, {}, function(fragmentResponse) {
							if (fragmentResponse && fragmentResponse.fragments) {
								// Update all fragments
								$.each(fragmentResponse.fragments, function(key, value) {
									var $target = $(key);
									if ($target.length) {
										$target.replaceWith(value);
									} else {
										// Try to find by various selectors for mini cart
										var selectors = [
											'.widget_shopping_cart',
											'.woocommerce.widget_shopping_cart',
											'.elementor-menu-cart',
											'.elementor-widget-woocommerce-menu-cart',
											'[data-widget_type="woocommerce-menu-cart.default"]',
											'.wc-block-mini-cart',
											'.mini-cart'
										];
										
										var found = false;
										for (var i = 0; i < selectors.length; i++) {
											var $cartWidget = $(selectors[i]);
											if ($cartWidget.length) {
												$cartWidget.replaceWith(value);
												found = true;
												break;
											}
										}
										
										if (!found && (key.indexOf('.widget_shopping_cart') !== -1 || key.indexOf('.cart') !== -1)) {
											$(document.body).append(value);
										}
									}
								});
							}
							
							// Trigger WooCommerce events for mini cart update
							$('body').trigger('wc_fragment_refresh');
							$('body').trigger('added_to_cart', [fragmentResponse.fragments || response.fragments || {}, fragmentResponse.cart_hash || response.cart_hash || '', $button]);
							
							// Also trigger update_checkout event if checkout page exists
							if ($('body').hasClass('woocommerce-checkout') || $('body').hasClass('woocommerce-cart')) {
								$('body').trigger('update_checkout');
							}
							
							// Force refresh mini cart if Elementor is used
							if (typeof elementorFrontend !== 'undefined' && elementorFrontend.hooks) {
								elementorFrontend.hooks.doAction('woocommerce/cart/updated');
							}
							
							// Change icon to checkmark and add success class
							$icon.html('<svg class="product-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>');
							$button.addClass('added-success');
							
							// Restore button after 5 seconds
							setTimeout(function() {
								$button.prop('disabled', false);
								$button.removeClass('added-success');
								$icon.html(originalHTML);
							}, 5000);
						}, 'json').fail(function() {
							// Fallback: Use response fragments if available
							if (response.fragments) {
								$.each(response.fragments, function(key, value) {
									var $target = $(key);
									if ($target.length) {
										$target.replaceWith(value);
									}
								});
							}
							$('body').trigger('added_to_cart', [response.fragments || {}, response.cart_hash || '', $button]);
							$('body').trigger('wc_fragment_refresh');
							
							// Force refresh mini cart if Elementor is used
							if (typeof elementorFrontend !== 'undefined' && elementorFrontend.hooks) {
								elementorFrontend.hooks.doAction('woocommerce/cart/updated');
							}
							
							// Change icon to checkmark and add success class
							$icon.html('<svg class="product-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>');
							$button.addClass('added-success');
							
							// Restore button after 5 seconds
							setTimeout(function() {
								$button.prop('disabled', false);
								$button.removeClass('added-success');
								$icon.html(originalHTML);
							}, 5000);
						});
						
						// Change icon to checkmark and add success class
						$icon.html('<svg class="product-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>');
						$button.addClass('added-success');
						
						// Restore button after 5 seconds
						setTimeout(function() {
							$button.prop('disabled', false);
							$button.removeClass('added-success');
							$icon.html(originalHTML);
						}, 5000);
					}
				},
				error: function() {
					// Restore button on error
					$button.prop('disabled', false);
					$icon.html(originalHTML);
				}
			});
		});
	}

	/**
	 * Initialize on document ready
	 */
	$(document).ready(function () {
		var $sidebar = $('#filtersSidebar');
		var $overlay = $('#filtersOverlay');
		
		// Handle sidebar state based on screen size
		function handleSidebarState() {
			if ($(window).width() < 1024) {
				// Mobile: Ensure sidebar is closed on page load
				if ($sidebar.length) {
					$sidebar.addClass('hidden');
					if ($overlay.length) {
						$overlay.removeClass('active');
						$('body').css('overflow', '');
					}
				}
			} else {
				// Desktop: Ensure sidebar is visible (remove hidden class)
				if ($sidebar.length) {
					$sidebar.removeClass('hidden');
					if ($overlay.length) {
						$overlay.removeClass('active');
					}
				}
			}
		}
		
		// Execute immediately (before DOM is fully ready if needed)
		handleSidebarState();
		
		// Also execute on window load to ensure it runs
		$(window).on('load', function() {
			handleSidebarState();
		});
		
		// Initialize add to cart button
		initAddToCartButton();
		
		// Initialize price range slider
		initPriceRangeSlider();

		// Re-initialize slider when price filter is toggled open (to fix event listeners)
		$(document).on('click', '[data-purpose="price-filter"] .filter-section', function() {
			var $content = $('#price-content');
			if ($content.length && !$content.hasClass('hidden')) {
				setTimeout(function() {
					initPriceRangeSlider();
				}, 100);
			}
		});

		// Close filters sidebar when clicking outside (mobile)
		$(document).on('click', function (e) {
			if ($(window).width() < 1024) {
				var $sidebar = $('#filtersSidebar');
				var $target = $(e.target);

				// If click is outside sidebar and not on filter button
				if (!$target.closest('#filtersSidebar').length && 
					!$target.closest('.mobile-filter-button').length &&
					!$sidebar.hasClass('hidden')) {
					$sidebar.addClass('hidden');
				}
			}
		});

		// Close sort dropdown when clicking outside (mobile)
		$(document).on('click', function (e) {
			if ($(window).width() < 1024) {
				var $dropdown = $('#sortDropdown');
				var $target = $(e.target);

				// If click is outside dropdown and not on sort button
				if (!$target.closest('#sortDropdown').length && 
					!$target.closest('.mobile-filter-button').length &&
					!$dropdown.hasClass('hidden')) {
					$dropdown.addClass('hidden');
				}
			}
		});
	});

	/**
	 * Toggle archive description (expand/collapse)
	 */
	window.toggleArchiveDescription = function(button) {
		var $button = $(button);
		var $text = $button.siblings('.info-text');
		var $textMore = $button.find('.toggle-text-more');
		var $textLess = $button.find('.toggle-text-less');

		if ($text.hasClass('collapsed')) {
			// Expand
			$text.removeClass('collapsed').addClass('expanded');
			$textMore.hide();
			$textLess.show();
			$button.addClass('expanded');
		} else {
			// Collapse
			$text.removeClass('expanded').addClass('collapsed');
			$textMore.show();
			$textLess.hide();
			$button.removeClass('expanded');
		}
	};

})(jQuery);

