/**
 * WooCommerce Single Product JavaScript
 * 
 * @package HelloElementor
 */

(function ($) {
	'use strict';

	$(document).ready(function () {

		/**
		 * Product Gallery - Image Switching
		 */
		function initProductGallery() {
			var $mainImage = $('.product-main-image');
			var $thumbnails = $('.product-thumbnail-item');
			var $videoThumbnail = $('.product-video-thumbnail');

			// Check if gallery exists
			if (!$mainImage.length) {
				console.log('Product gallery not found');
				return;
			}

			// Get images data
			var imagesData = [];
			var $dataScript = $('#product-images-data');
			if ($dataScript.length) {
				try {
					var dataText = $dataScript.html().trim();
					if (dataText) {
						imagesData = JSON.parse(dataText);
					}
				} catch (e) {
					console.error('Error parsing product images data:', e);
					// Fallback: get data from thumbnail attributes
					$thumbnails.each(function () {
						var $thumb = $(this);
						var url = $thumb.data('image-url');
						var alt = $thumb.data('image-alt');
						if (url) {
							imagesData.push({
								url: url,
								alt: alt || ''
							});
						}
					});
					// Add main image as first if not already in array
					if ($mainImage.length && imagesData.length > 0) {
						var mainBg = $mainImage.css('background-image');
						if (mainBg) {
							var mainUrl = mainBg.replace(/url\(['"]?([^'"]+)['"]?\)/i, '$1');
							imagesData.unshift({
								url: mainUrl,
								alt: $mainImage.attr('aria-label') || ''
							});
						}
					}
				}
			} else {
				// Fallback: get data from thumbnail attributes
				$thumbnails.each(function () {
					var $thumb = $(this);
					var url = $thumb.data('image-url');
					var alt = $thumb.data('image-alt');
					if (url) {
						imagesData.push({
							url: url,
							alt: alt || ''
						});
					}
				});
				// Add main image as first
				if ($mainImage.length) {
					var mainBg = $mainImage.css('background-image');
					if (mainBg) {
						var mainUrl = mainBg.replace(/url\(['"]?([^'"]+)['"]?\)/i, '$1');
						imagesData.unshift({
							url: mainUrl,
							alt: $mainImage.attr('aria-label') || ''
						});
					}
				}
			}

			// Thumbnail click handler
			$thumbnails.on('click', function (e) {
				e.preventDefault();

				var $thumbnail = $(this);
				var imageIndex = parseInt($thumbnail.data('image-index'));
				var imageUrl = $thumbnail.data('image-url');
				var imageAlt = $thumbnail.data('image-alt');

				if (imageUrl && $mainImage.length) {
					// Update main image
					$mainImage.css('background-image', 'url("' + imageUrl + '")');
					$mainImage.attr('data-image-index', imageIndex);
					$mainImage.attr('aria-label', imageAlt);

					// Update active thumbnail
					$thumbnails.removeClass('active border-primary').addClass('border-gray-200');
					$thumbnail.removeClass('border-gray-200').addClass('active border-primary');
					$thumbnails.css('opacity', '0.7');
					$thumbnail.css('opacity', '1');
				}
			});

			// Main image click - open lightbox
			$mainImage.on('click', function (e) {
				e.preventDefault();
				var imageIndex = parseInt($(this).attr('data-image-index')) || 0;
				openGalleryLightbox(imageIndex, imagesData);
			});

			// Thumbnail with remaining count click - open lightbox
			$(document).on('click', '[data-remaining-count]', function (e) {
				e.preventDefault();
				// Open lightbox starting from the 5th image (first hidden image)
				openGalleryLightbox(4, imagesData);
			});

			// Video thumbnail click
			$videoThumbnail.on('click', function (e) {
				e.preventDefault();
				var videoUrl = $(this).data('video-url');
				if (videoUrl) {
					window.open(videoUrl, '_blank');
				}
			});

			// Keyboard navigation
			$mainImage.on('keydown', function (e) {
				if (e.keyCode === 13 || e.keyCode === 32) { // Enter or Space
					e.preventDefault();
					$(this).trigger('click');
				}
			});

			$thumbnails.on('keydown', function (e) {
				if (e.keyCode === 13 || e.keyCode === 32) { // Enter or Space
					e.preventDefault();
					$(this).trigger('click');
				}
			});
		}

		/**
		 * Collapse/expand specs & description tabs ("مشاهده بیشتر")
		 */
		function initTabsContentToggle() {
			var MAX_HEIGHT_SPECS = 520; // px
			var MAX_HEIGHT_DESC = 520; // px

			function setupPanel($panel, type) {
				if (!$panel.length) return;

				// Skip if already processed
				if ($panel.data('hello-collapsible-initialized')) {
					return;
				}

				var fullHeight = $panel.outerHeight();
				var maxH = type === 'specs' ? MAX_HEIGHT_SPECS : MAX_HEIGHT_DESC;
				if (fullHeight <= maxH + 40) {
					return;
				}

				$panel.data('hello-collapsible-initialized', true);

				var $inner = $('<div class="tab-collapsible-inner"></div>');
				$inner.append($panel.contents());
				$panel.append($inner);

				$inner.css({
					'max-height': maxH + 'px',
					'overflow': 'hidden'
				});

				$panel.addClass('is-collapsed');

				var $btn = $(
					'<button type="button" class="tab-toggle-more" aria-expanded="false">' +
					'<span class="tab-toggle-text">مشاهده بیشتر</span>' +
					'<span class="material-symbols-outlined tab-toggle-icon" aria-hidden="true">expand_more</span>' +
					'</button>'
				);

				$panel.append($btn);

				$btn.on('click', function () {
					var expanded = $panel.hasClass('is-expanded');

					if (expanded) {
						$panel.removeClass('is-expanded').addClass('is-collapsed');
						$inner.css('max-height', maxH + 'px');
						$btn.attr('aria-expanded', 'false');
						$btn.find('.tab-toggle-text').text('مشاهده بیشتر');
						$btn.find('.tab-toggle-icon').text('expand_more');
					} else {
						$panel.removeClass('is-collapsed').addClass('is-expanded');
						$inner.css('max-height', 'none');
						$btn.attr('aria-expanded', 'true');
						$btn.find('.tab-toggle-text').text('نمایش کمتر');
						$btn.find('.tab-toggle-icon').text('expand_less');
					}
				});
			}

			$(function () {
				setupPanel($('.woocommerce-Tabs-panel--additional_information'), 'specs');
				setupPanel($('.woocommerce-Tabs-panel--description'), 'desc');
			});
		}

		/**
		 * Lazy load related products section (by price & same deepest category)
		 */
		function initRelatedProductsLazyLoad() {
			var $section = $('.related-products-section');
			if (!$section.length || typeof helloSingle === 'undefined') {
				return;
			}

			var $inner = $section.find('.related-products-inner');
			if (!$inner.length) {
				return;
			}

			var loaded = false;

			function loadRelated() {
				if (loaded) {
					return;
				}
				loaded = true;

				$.ajax({
					url: helloSingle.ajax_url,
					method: 'POST',
					dataType: 'json',
					data: {
						action: 'hello_load_related_by_price',
						nonce: helloSingle.nonce,
						product_id: helloSingle.product_id
					}
				})
					.done(function (response) {
						if (response && response.success && response.data && response.data.html) {
							$inner.html(response.data.html);
							// Convert English numbers to Persian
							convertNumbersToPersian($inner);
							// Trigger event after products are loaded
							$(document).trigger('relatedProductsLoaded');
						} else {
							$inner.html('<p class="text-sm text-gray-500">محصول مرتبطی یافت نشد.</p>');
						}
					})
					.fail(function () {
						$inner.html('<p class="text-sm text-red-500">خطا در بارگذاری محصولات مرتبط.</p>');
					});
			}

			// If IntersectionObserver is available, use it; otherwise load immediately
			if ('IntersectionObserver' in window) {
				var observer = new IntersectionObserver(function (entries, obs) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							loadRelated();
							obs.unobserve(entry.target);
						}
					});
				}, {
					root: null,
					threshold: 0.2
				});

				observer.observe($section[0]);
			} else {
				loadRelated();
			}
		}

		/**
		 * Open Gallery Lightbox with Navigation
		 */
		var currentLightboxIndex = 0;
		var lightboxImages = [];

		function openGalleryLightbox(startIndex, images) {
			currentLightboxIndex = startIndex || 0;
			lightboxImages = images || [];

			if (lightboxImages.length === 0) {
				console.warn('No images available for lightbox');
				return;
			}

			// Ensure index is within bounds
			if (currentLightboxIndex < 0) {
				currentLightboxIndex = 0;
			}
			if (currentLightboxIndex >= lightboxImages.length) {
				currentLightboxIndex = lightboxImages.length - 1;
			}

			// Create lightbox HTML with simple text symbols
			var $overlay = $('<div class="product-gallery-lightbox"></div>');
			var $container = $('<div class="lightbox-container"></div>');
			var $imageWrapper = $('<div class="lightbox-image-wrapper"></div>');
			var $img = $('<img class="lightbox-image" src="" alt="">');
			var $closeBtn = $('<button class="lightbox-close" aria-label="بستن">×</button>');
			var $prevBtn = $('<button class="lightbox-nav lightbox-prev" aria-label="تصویر قبلی"></button>');
			var $nextBtn = $('<button class="lightbox-nav lightbox-next" aria-label="تصویر بعدی"></button>');
			var $counter = $('<div class="lightbox-counter"></div>');

			// Assemble lightbox
			$imageWrapper.append($img);
			$container.append($closeBtn).append($prevBtn).append($imageWrapper).append($nextBtn).append($counter);
			$overlay.append($container);
			$('body').append($overlay);
			$('body').css('overflow', 'hidden');

			// Show current image
			updateLightboxImage();

			// Event handlers
			$closeBtn.on('click', function (e) {
				e.stopPropagation();
				closeLightbox($overlay);
			});

			$prevBtn.on('click', function (e) {
				e.stopPropagation();
				navigateLightbox('prev');
			});

			$nextBtn.on('click', function (e) {
				e.stopPropagation();
				navigateLightbox('next');
			});

			// Close on overlay click
			$overlay.on('click', function (e) {
				if ($(e.target).is($overlay)) {
					closeLightbox($overlay);
				}
			});

			// Keyboard navigation
			$(document).on('keydown.lightbox', function (e) {
				if (e.keyCode === 27) { // ESC
					closeLightbox($overlay);
				} else if (e.keyCode === 37) { // Left arrow (next in RTL)
					navigateLightbox('next');
				} else if (e.keyCode === 39) { // Right arrow (prev in RTL)
					navigateLightbox('prev');
				}
			});

			// Fade in
			setTimeout(function () {
				$overlay.addClass('active');
			}, 10);
		}

		/**
		 * Update Lightbox Image
		 */
		function updateLightboxImage() {
			var currentImage = lightboxImages[currentLightboxIndex];
			if (!currentImage) return;

			var $img = $('.lightbox-image');
			var $counter = $('.lightbox-counter');

			// Fade out
			$img.css('opacity', '0');

			setTimeout(function () {
				$img.attr('src', currentImage.url);
				$img.attr('alt', currentImage.alt || '');
				$counter.text((currentLightboxIndex + 1) + ' / ' + lightboxImages.length);

				// Fade in
				setTimeout(function () {
					$img.css('opacity', '1');
				}, 50);
			}, 150);

			// Update navigation buttons visibility
			$('.lightbox-prev').toggle(currentLightboxIndex > 0);
			$('.lightbox-next').toggle(currentLightboxIndex < lightboxImages.length - 1);
		}

		/**
		 * Navigate Lightbox
		 */
		function navigateLightbox(direction) {
			if (direction === 'next' && currentLightboxIndex < lightboxImages.length - 1) {
				currentLightboxIndex++;
				updateLightboxImage();
			} else if (direction === 'prev' && currentLightboxIndex > 0) {
				currentLightboxIndex--;
				updateLightboxImage();
			}
		}

		/**
		 * Close Lightbox
		 */
		function closeLightbox($overlay) {
			$overlay.removeClass('active');
			setTimeout(function () {
				$overlay.remove();
				$('body').css('overflow', '');
				$(document).off('keydown.lightbox');
			}, 300);
		}

		/**
		 * Quantity Input Enhancement
		 */
		function initQuantityControls() {
			var $quantityInput = $('.quantity .qty');

			// Add increment/decrement buttons if they don't exist
			$quantityInput.each(function () {
				var $input = $(this);

				if ($input.siblings('.quantity-button').length === 0) {
					var $wrapper = $input.parent();
					var $decrement = $('<button type="button" class="quantity-button quantity-minus">-</button>');
					var $increment = $('<button type="button" class="quantity-button quantity-plus">+</button>');

					$wrapper.addClass('quantity-with-buttons');
					$input.before($decrement);
					$input.after($increment);

					// Decrement button
					$decrement.on('click', function (e) {
						e.preventDefault();
						var currentVal = parseInt($input.val()) || 0;
						var min = parseInt($input.attr('min')) || 1;

						if (currentVal > min) {
							$input.val(currentVal - 1).trigger('change');
						}
					});

					// Increment button
					$increment.on('click', function (e) {
						e.preventDefault();
						var currentVal = parseInt($input.val()) || 0;
						var max = parseInt($input.attr('max')) || 999;

						if (currentVal < max) {
							$input.val(currentVal + 1).trigger('change');
						}
					});
				}
			});
		}

		/**
		 * Variation Form Enhancement
		 */
		function initVariationForm() {
			var $variationForm = $('.variations_form');
			var $colorSection = $('.sidebar-color-section');
			var isVariableProduct = $variationForm.length > 0;

			/**
			 * Helper: تبدیل اعداد در یک المان jQuery به فارسی (استفاده از همان منطق footer.php)
			 */
			function convertElementNumbersToPersian($el) {
				if (!$el || !$el.length) return;
				
				var persianMap = {0:'۰',1:'۱',2:'۲',3:'۳',4:'۴',5:'۵',6:'۶',7:'۷',8:'۸',9:'۹'};
				
				function traverse(node) {
					if (node.nodeType === 3) {
						// فقط متن خالص
						var text = node.nodeValue;
						if (/[0-9]/.test(text)) {
							node.nodeValue = text.replace(/[0-9]/g, function(d) {
								return persianMap[d] || d;
							});
						}
					} else {
						// از بین فرزندان عبور کن اما به script و style و textarea کاری نداشته باش
						var tag = node.tagName ? node.tagName.toLowerCase() : '';
						if (['script','style','textarea','code','pre'].includes(tag)) return;
						for (var i = 0; i < node.childNodes.length; i++) {
							traverse(node.childNodes[i]);
						}
					}
				}
				
				for (var i = 0; i < $el.length; i++) {
					traverse($el[i]);
				}
			}

			/**
			 * Helper: به‌روزرسانی قیمت سایدبار هنگام تغییر وارییشن
			 */
			function updateSidebarPriceFromVariation(variation) {
				var $priceDisplay = $('.sidebar-price-section .price-display');
				if (!$priceDisplay.length) {
					return;
				}

				var $priceCurrent = $priceDisplay.find('.price-current');
				var $priceRegularWrap = $priceDisplay.find('.price-regular-wrapper');
				var $discountBadge = $priceDisplay.find('.price-discount-badge');
				var defaultPrice = parseFloat($priceDisplay.data('default-price')) || 0;
				var defaultRegularPrice = parseFloat($priceDisplay.data('default-regular-price')) || 0;

				// اگر وارییشن معتبر نبود، به قیمت پیش‌فرض برگردیم
				if (!variation || !variation.price_html) {
					if (defaultPrice) {
						$priceCurrent.html($priceCurrent.data('default-html') || $priceCurrent.html());
					}
					$priceRegularWrap.hide();
					$discountBadge.hide();
					return;
				}

				// استخراج قیمت فعلی و قبلی از HTML ووکامرس
				var temp = $('<div/>').html(variation.price_html);
				var $ins = temp.find('ins .amount, ins .woocommerce-Price-amount');
				var $del = temp.find('del .amount, del .woocommerce-Price-amount');
				var $plain = temp.find('.amount, .woocommerce-Price-amount').first();

				var currentHtml = '';
				var regularHtml = '';

				if ($ins.length) {
					// اگر تخفیف داریم، قیمت فعلی از ins می‌آید
					currentHtml = $ins.parent().html() || $ins.html();
					if ($del.length) {
						regularHtml = $del.parent().html() || $del.html();
					}
				} else if ($plain.length) {
					currentHtml = $plain.parent().html() || $plain.html();
				}

				if (currentHtml) {
					$priceCurrent.html(currentHtml);
					// تبدیل اعداد به فارسی (استفاده از همان منطق footer.php)
					// استفاده از setTimeout برای اطمینان از به‌روزرسانی DOM
					setTimeout(function() {
						convertElementNumbersToPersian($priceCurrent);
					}, 0);
				}

				// محاسبه و نمایش درصد تخفیف اگر قیمت قبلی داشتیم
				var reg = parseFloat(variation.display_regular_price || 0);
				var sale = parseFloat(variation.display_price || 0);

				if (regularHtml && reg > 0 && sale < reg) {
					$priceRegularWrap
						.show()
						.html(regularHtml);
					// تبدیل اعداد به فارسی (استفاده از همان منطق footer.php)
					// استفاده از setTimeout برای اطمینان از به‌روزرسانی DOM
					setTimeout(function() {
						convertElementNumbersToPersian($priceRegularWrap);
					}, 0);

					var ratio = Math.round(((reg - sale) / reg) * 100);
					var persianMap = {0:'۰',1:'۱',2:'۲',3:'۳',4:'۴',5:'۵',6:'۶',7:'۷',8:'۸',9:'۹'};
					var persianRatio = String(ratio).replace(/[0-9]/g, function(d) {
						return persianMap[d] || d;
					});
					$discountBadge
						.show()
						.text(persianRatio + '%');
				} else {
					$priceRegularWrap.hide();
					$discountBadge.hide();
				}
			}

			if ($variationForm.length) {
				// در ابتدا، قیمت HTML فعلی را به عنوان پیش‌فرض ذخیره کنیم
				var $priceCurrentInit = $('.sidebar-price-section .price-current');
				if ($priceCurrentInit.length && !$priceCurrentInit.data('default-html')) {
					$priceCurrentInit.data('default-html', $priceCurrentInit.html());
				}

				// اگر محصول متغیر است و هیچ وارییشنی انتخاب نشده، دکمه را غیرفعال نگه داریم تا انتخاب انجام شود
				if (isVariableProduct) {
					var $addToCartInit = $('.sidebar-ajax-add-to-cart');
					if ($addToCartInit.length) {
						$addToCartInit.prop('disabled', true).addClass('disabled');
					}
				}

				// Helper: سینک سواچ‌ها با مقدار select (برای حالت‌هایی که مقدار توسط ووکامرس تغییر می‌کند)
				function syncSwatchToSelect() {
					if (!$colorSection.length) return;

					var attributeName = $colorSection.data('attribute-name');
					if (!attributeName) return;

					var $colorSelect = $colorSection.closest('.sidebar-wrapper').find('select[name="' + attributeName + '"]');
					if (!$colorSelect.length) {
						$colorSelect = $variationForm.find('select[name="' + attributeName + '"]');
					}
					if (!$colorSelect.length) return;

					var currentVal = $colorSelect.val();
					var matched = null;

					if (currentVal) {
						matched = $colorSection.find('.color-swatch[data-variation-value="' + currentVal + '"]').first();
						if (!matched.length) {
							// تلاش با decode
							var decoded = decodeURIComponent(currentVal);
							if (decoded !== currentVal) {
								matched = $colorSection.find('.color-swatch[data-variation-value="' + decoded + '"]').first();
							}
						}
					}

					if (!matched || !matched.length) {
						// تلاش براساس نام رنگ
						var colorName = $colorSelect.find('option:selected').text().trim();
						if (colorName) {
							$colorSection.find('.color-swatch').each(function () {
								var name = ($(this).data('color-name') || $(this).data('color') || '').toString().trim();
								if (name === colorName) {
									matched = $(this);
									return false;
								}
							});
						}
					}

					$colorSection.find('.color-swatch').removeClass('is-selected');
					if (matched && matched.length) {
						matched.addClass('is-selected');
						var name = matched.data('color-name') || matched.data('color');
						if (name) {
							$colorSection.find('.color-selected-name').text(name);
						}
					}
				}

				// هنگام یافتن وارییشن، قیمت سایدبار را آپدیت کن
				$variationForm.on('found_variation', function (event, variation) {
					// باکس وارییشن (که دکمه افزودن به سبد خرید داخل آن است) را نشان بده
					$(this).find('.single_variation_wrap').slideDown(200);
					updateSidebarPriceFromVariation(variation);
					syncSwatchToSelect();

					// اطمینان از ست شدن variation_id در فرم
					if (variation && variation.variation_id) {
						$(this).find('input[name="variation_id"]').val(variation.variation_id);
					}

					// غیرفعال کردن دکمه افزودن به سبد خرید اگر وارییشن ناموجود باشد
					var $addToCartBtn = $('.sidebar-ajax-add-to-cart');
					var $serviceSelection = $('#service-selection-trigger');
					var $serviceContainer = $('.service-selection-container');
					
					if (variation && variation.is_in_stock === false) {
						$addToCartBtn.prop('disabled', true).addClass('disabled');
						// غیرفعال کردن بخش ویندوز و نرم افزارها
						if ($serviceSelection.length) {
							$serviceSelection.addClass('disabled').css({'pointer-events': 'none', 'opacity': '0.6'});
							$serviceContainer.addClass('is-disabled');
							$serviceSelection.find('.service-add-btn').prop('disabled', true);
						}
					} else if (variation && variation.is_in_stock === true) {
						$addToCartBtn.prop('disabled', false).removeClass('disabled');
						// فعال کردن بخش ویندوز و نرم افزارها
						if ($serviceSelection.length) {
							$serviceSelection.removeClass('disabled').css({'pointer-events': '', 'opacity': ''});
							$serviceContainer.removeClass('is-disabled');
							$serviceSelection.find('.service-add-btn').prop('disabled', false);
						}
					}
				});

				// ریست شدن فرم → برگشت به قیمت‌های اولیه سایدبار
				$variationForm.on('reset_data', function () {
					$(this).find('.single_variation_wrap').slideUp(200);
					updateSidebarPriceFromVariation(null);
					$(this).find('input[name="variation_id"]').val('');
					// اگر محصول متغیر است، بدون انتخاب وارییشن دکمه غیرفعال بماند
					var $addToCartBtn = $('.sidebar-ajax-add-to-cart');
					var $serviceSelection = $('#service-selection-trigger');
					var $serviceContainer = $('.service-selection-container');
					
					if ($variationForm.length) {
						$addToCartBtn.prop('disabled', true).addClass('disabled');
					} else {
						$addToCartBtn.prop('disabled', false).removeClass('disabled');
					}
					// بازگرداندن انتخاب رنگ به حالت اولیه (اولین سواچ)
					if ($colorSection.length) {
						var $first = $colorSection.find('.color-swatch').first();
						$colorSection.find('.color-swatch').removeClass('is-selected');
						if ($first.length) {
							$first.addClass('is-selected');
							var firstName = $first.data('color-name') || $first.data('color');
							if (firstName) {
								$colorSection.find('.color-selected-name').text(firstName);
							}
							// همچنین مقدار select را هم‌راستا کنیم تا WooCommerce روی اولین مقدار باشد
							var attributeName = $colorSection.data('attribute-name');
							if (attributeName) {
								var $colorSelectReset = $colorSection.closest('.sidebar-wrapper').find('select[name="' + attributeName + '"]');
								if (!$colorSelectReset.length) {
									$colorSelectReset = $variationForm.find('select[name="' + attributeName + '"]');
								}
								if ($colorSelectReset.length) {
									$colorSelectReset
										.val($first.data('variation-value'))
										.trigger('change')
										.trigger('focusout');
									$variationForm.trigger('woocommerce_variation_select_change');
									$variationForm.trigger('check_variations');
								}
							}
						}
					}
					// فعال کردن بخش ویندوز و نرم افزارها (بر اساس وضعیت اولیه محصول)
					if ($serviceSelection.length && !$serviceContainer.hasClass('is-disabled')) {
						$serviceSelection.removeClass('disabled').css({'pointer-events': '', 'opacity': ''});
						$serviceSelection.find('.service-add-btn').prop('disabled', false);
					}
				});

				// اگر ترکیب انتخابی موجود نبود، دکمه را غیرفعال کنیم
				$variationForm.on('woocommerce_no_matching_variations', function () {
					var $addToCartBtn = $('.sidebar-ajax-add-to-cart');
					$addToCartBtn.prop('disabled', true).addClass('disabled');
					if ($colorSection.length) {
						$colorSection.find('.color-swatch').removeClass('is-selected');
					}
				});

				// در رویداد hide_variation نیز دکمه را غیرفعال کنیم
				$variationForm.on('hide_variation', function () {
					var $addToCartBtn = $('.sidebar-ajax-add-to-cart');
					$addToCartBtn.prop('disabled', true).addClass('disabled');
					if ($colorSection.length) {
						$colorSection.find('.color-swatch').removeClass('is-selected');
					}
				});

				// هر بار که select تغییر کند (مثلاً از بیرون)، سواچ را سینک کن و وضعیت دکمه را بررسی کن
				$variationForm.on('change', 'select[name^="attribute_"]', function () {
					syncSwatchToSelect();
					var variationIdNow = parseInt($variationForm.find('input[name="variation_id"]').val(), 10) || 0;
					var $addToCartBtn = $('.sidebar-ajax-add-to-cart');
					if (variationIdNow) {
						$addToCartBtn.prop('disabled', false).removeClass('disabled');
					}
				});

				// Highlight selected variation
				$('.variations select').on('change', function () {
					$(this).addClass('variation-selected');
				});

		/**
				 * Color swatches → control WooCommerce variation select
				 * این قسمت اجازه می‌دهد کاربر فقط با دایره‌های رنگی، رنگ محصول را انتخاب کند
				 * و فیلد <select> مربوط به رنگ پنهان می‌شود.
				 */
				if ($colorSection.length) {
					var attributeName = $colorSection.data('attribute-name'); // e.g. attribute_pa_switch-color

					if (attributeName) {
						// ابتدا تلاش می‌کنیم select را در همان سایدبار پیدا کنیم؛ در صورت نبود، کل فرم وارییشن را بررسی می‌کنیم
						var $colorSelect = $colorSection.closest('.sidebar-wrapper').find('select[name="' + attributeName + '"]');
						if (!$colorSelect.length) {
							$colorSelect = $variationForm.find('select[name="' + attributeName + '"]');
						}

						// مخفی کردن سطر انتخاب رنگ پیش‌فرض ووکامرس
						if ($colorSelect.length) {
							$colorSelect.closest('tr').hide();
						}

						/**
						 * Helper: گرفتن مقدار صحیح option برای select براساس value یا متن رنگ
		 */
						function getSelectValueForColor(variationVal, colorName) {
							var selectedValue = null;
							var decodedVal = variationVal ? decodeURIComponent(variationVal) : '';

							if (!$colorSelect.length) {
								return null;
							}

							// ابتدا سعی می‌کنیم با همان value (اسلاگ) ست کنیم
							if (variationVal) {
								var selector = 'option[value="' + variationVal + '"]';
								if (decodedVal && decodedVal !== variationVal) {
									selector += ', option[value="' + decodedVal + '"]';
								}
								var $optByVal = $colorSelect.find(selector);
								if ($optByVal.length) {
									selectedValue = $optByVal.first().val();
								}
							}

							// اگر پیدا نشد، براساس متن (نام رنگ فارسی) جستجو می‌کنیم
							if (!selectedValue && colorName) {
								var targetName = $.trim(colorName).toString();
								$colorSelect.find('option').each(function () {
									var text = $.trim($(this).text());
									if (text === targetName) {
										selectedValue = $(this).val();
										return false; // break
									}
								});
							}

							return selectedValue;
						}

						// کلیک روی سواچ رنگ → ست کردن مقدار روی select و تریگر change
						$colorSection.on('click', '.color-swatch', function (e) {
							e.preventDefault();

							var $swatch = $(this);
							var variationVal = $swatch.data('variation-value');
							var colorName = $swatch.data('color-name') || $swatch.data('color');

							if (!$colorSelect.length) {
								return;
							}

							var selectValue = getSelectValueForColor(variationVal, colorName);
							if (!selectValue) {
								return;
							}

							// ست‌کردن مقدار روی select و تریگر رویدادهای ووکامرس
							$colorSelect
								.val(selectValue)
								.trigger('change')
								.trigger('focusout');

							// اطلاع‌رسانی به فرم وارییشن که مقدار عوض شده است
							$variationForm.trigger('woocommerce_variation_select_change');
							$variationForm.trigger('check_variations');

							// آپدیت استایل انتخاب شده روی سواچ‌ها
							$colorSection.find('.color-swatch').removeClass('is-selected');
							$swatch.addClass('is-selected');

							// آپدیت نام رنگ انتخاب‌شده
							if (colorName) {
								$colorSection.find('.color-selected-name').text(colorName);
							}
						});

						// در لود اولیه، اگر select خالی بود با اولین سواچ سینک شود
						var $initialSwatch = $colorSection.find('.color-swatch.is-selected').first();
						if ($initialSwatch.length && $colorSelect.length) {
							var initialVal = $initialSwatch.data('variation-value');
							var initialName = $initialSwatch.data('color-name') || $initialSwatch.data('color');
							var initialValue = getSelectValueForColor(initialVal, initialName);

							if (initialValue) {
								$colorSelect
									.val(initialValue)
									.trigger('change')
									.trigger('focusout');

								$variationForm.trigger('woocommerce_variation_select_change');
								$variationForm.trigger('check_variations');
							}
		}
					}
				}
			}
		}


		/**
		 * Smooth Scroll to Tabs
		 */
		function initTabScroll() {
			$('.woocommerce-tabs ul.tabs a').on('click', function (e) {
				var target = $(this).attr('href');

				if (target && target.startsWith('#')) {
					e.preventDefault();

					var $target = $(target);
					if ($target.length) {
						$('html, body').animate({
							scrollTop: $target.offset().top - 100
						}, 500);
					}
				}
			});
		}

		/**
		 * Product Tags Reveal
		 */
		function initProductTagsToggle() {
			function toggleTags($button) {
				var $container = $button.closest('.product-tags');
				if (!$container.length) {
					return;
				}

				var visibleCount = parseInt($container.data('visible-count'), 10);
				if (isNaN(visibleCount) || visibleCount < 0) {
					visibleCount = 2;
				}

				var isExpanded = $container.hasClass('is-expanded');
				var $tags = $container.find('a');

				if (isExpanded) {
					// Collapse view
					$container.removeClass('is-expanded');
					$tags.each(function (index) {
						if (index >= visibleCount) {
							$(this).addClass('is-hidden');
						}
					});

					var showTooltip = $button.data('show-tooltip') || $button.data('tooltip') || 'برای دیدن برچسب‌ها کلیک کنید';
					$button
						.attr('aria-expanded', 'false')
						.attr('data-tooltip', showTooltip)
						.attr('title', '')
						.attr('data-state', 'collapsed')
						.text('…');
				} else {
					// Expand view
					$container.addClass('is-expanded');
					$tags.removeClass('is-hidden');

					var hideTooltip = $button.data('hide-tooltip') || 'برای بستن برچسب‌ها کلیک کنید';
					$button
						.attr('aria-expanded', 'true')
						.attr('data-tooltip', hideTooltip)
						.attr('title', '')
						.attr('data-state', 'expanded')
						.text('×');
				}
			}

			$(document).on('click', '.product-tags-more', function (e) {
				e.preventDefault();
				toggleTags($(this));
			});

			$(document).on('keydown', '.product-tags-more', function (e) {
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					toggleTags($(this));
				}
			});
		}

		/**
		 * Move sidebar into place on mobile (above tabs) and restore on desktop.
		 */
		function initResponsiveSidebarPlacement() {
			var $grid = $('.single-product-main-grid');
			var $sidebar = $grid.find('.single-product-sidebar');
			var $content = $grid.find('.single-product-content');
			var $tabsSection = $content.find('.product-tabs-section');

			if (!$grid.length || !$sidebar.length || !$tabsSection.length) {
				return;
			}

			function moveSidebar() {
				var isMobile = window.matchMedia('(max-width: 1023px)').matches;

				if (isMobile) {
					if (!$sidebar.hasClass('sidebar-mobile-active')) {
						$sidebar.insertBefore($tabsSection);
						$sidebar.addClass('sidebar-mobile-active');
					}
				} else if ($sidebar.hasClass('sidebar-mobile-active')) {
					$sidebar.removeClass('sidebar-mobile-active');
					$sidebar.insertAfter($content);
				}
			}

			var resizeTimer;
			$(window).on('resize.sidebarPlacement orientationchange.sidebarPlacement', function () {
				clearTimeout(resizeTimer);
				resizeTimer = setTimeout(moveSidebar, 150);
			});

			moveSidebar();
		}

		/**
		 * Add to Cart Button (NEW simple AJAX)
		 * از همان فرم ووکامرس استفاده می‌کند، فقط به جای سابمیت معمولی، AJAX می‌زند.
		 */
		function initAddToCartButton() {
			var $ajaxBtn = $('.sidebar-ajax-add-to-cart');

			if (!$ajaxBtn.length) {
				return;
			}

			$ajaxBtn.on('click', function (e) {
				e.preventDefault();

				var $btn = $(this);
				var $form = $btn.closest('.sidebar-wrapper').find('form.cart').first();

				var originalText = $btn.text();
				$btn.prop('disabled', true).text('در حال افزودن...');

				// ظرف پیام وضعیت زیر دکمه
				var $status = $('.sidebar-add-to-cart-status');
				if (!$status.length) {
					$status = $(
						'<p class="sidebar-add-to-cart-status" aria-live="polite">' +
						'<span class="material-symbols-outlined sidebar-add-to-cart-status-icon" aria-hidden="true"></span>' +
						'<span class="sidebar-add-to-cart-status-text"></span>' +
						'</p>'
					).hide();
					$btn.closest('.sidebar-add-to-cart-custom').after($status);
				}
				$status
					.stop(true, true)
					.removeClass('is-success is-error');
				$status.find('.sidebar-add-to-cart-status-icon').text('');
				$status.find('.sidebar-add-to-cart-status-text').text('');

				var formData;
				var ajaxUrlBase = (window.wc_add_to_cart_params && wc_add_to_cart_params.wc_ajax_url)
					? wc_add_to_cart_params.wc_ajax_url
					: (window.helloSingle && helloSingle.ajax_add_to_cart_url)
						? helloSingle.ajax_add_to_cart_url
						: '/?wc-ajax=add_to_cart';

				// اگر wc_ajax_url به اشتباه admin-ajax باشد، به مسیر درست ووکامرس هدایت کن
				if (typeof ajaxUrlBase === 'string' && ajaxUrlBase.indexOf('admin-ajax') !== -1) {
					ajaxUrlBase = '/?wc-ajax=add_to_cart';
				}

				var ajaxUrl = (typeof ajaxUrlBase === 'string' && ajaxUrlBase.indexOf('%%endpoint%%') !== -1)
					? ajaxUrlBase.replace('%%endpoint%%', 'add_to_cart')
					: ajaxUrlBase;

				// Check if form exists (variable product)
				if ($form.length && $form.hasClass('variations_form')) {
					// Variable product - check if variation is selected
					var variationId = parseInt($form.find('input[name="variation_id"]').val(), 10) || 0;
					if (!variationId) {
						$btn.prop('disabled', false).text(originalText);
						$status
							.hide()
							.addClass('is-error')
							.slideDown(200);
						$status.find('.sidebar-add-to-cart-status-icon').text('error');
						$status
							.find('.sidebar-add-to-cart-status-text')
							.text('برای افزودن به سبد خرید، ابتدا رنگ یا گزینه‌های لازم را کامل انتخاب کنید.');
						return;
					}
					formData = $form.serialize();

					// اطمینان از ارسال پارامتر add-to-cart (آیدی والد) برای WC AJAX
					var parentId =
						parseInt($form.find('button[name="add-to-cart"]').val(), 10) ||
						parseInt($form.find('input[name="add-to-cart"]').val(), 10) ||
						parseInt($form.find('input[name="product_id"]').val(), 10) ||
						0;
					if (parentId) {
						if (formData.indexOf('add-to-cart=') === -1) {
							formData += '&add-to-cart=' + parentId;
						}
						if (formData.indexOf('product_id=') === -1) {
							formData += '&product_id=' + parentId;
						}
					}

					// Add selected services for variable products
					var selectedServices = localStorage.getItem('selectedServices');
					if (selectedServices) {
						try {
							var services = JSON.parse(selectedServices);
							if (services && services.length > 0) {
								formData += '&selected_services=' + encodeURIComponent(JSON.stringify(services));
							}
						} catch (e) {
							console.error('Error parsing selected services:', e);
						}
					}
				} else {
					// Simple product - get product ID from page
					var productId = 0;

					// Try to get from form if exists
					if ($form.length) {
						productId = parseInt($form.find('input[name="product_id"]').val(), 10) ||
							parseInt($form.find('button[name="add-to-cart"]').val(), 10) || 0;
					}

					// Fallback: get from body class
					if (!productId) {
						var bodyClasses = $('body').attr('class') || '';
						var match = bodyClasses.match(/postid-(\d+)/);
						if (match) {
							productId = parseInt(match[1], 10);
						}
					}

					if (!productId) {
						console.error('Could not determine product ID for simple product');
						$btn.prop('disabled', false).text(originalText);
						$status
							.hide()
							.addClass('is-error')
							.slideDown(200);
						$status.find('.sidebar-add-to-cart-status-icon').text('error');
						$status
							.find('.sidebar-add-to-cart-status-text')
							.text('خطا در افزودن به سبد خرید. لطفاً دوباره تلاش کنید.');
						return;
					}

					// Build form data for simple product
					formData = {
						product_id: productId,
						'add-to-cart': productId,
						quantity: 1
					};
				}

				// Add selected services from localStorage
				var selectedServices = localStorage.getItem('selectedServices');
				if (selectedServices) {
					try {
						var services = JSON.parse(selectedServices);
						if (services && services.length > 0) {
							formData.selected_services = JSON.stringify(services);
						}
					} catch (e) {
						console.error('Error parsing selected services:', e);
					}
				}

				$.post(ajaxUrl, formData, function (response) {
					// هر پاسخی از سرور بگیریم، در این مرحله محصول اضافه شده است
					$(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $btn]);

					// Clear selected services from localStorage after successful add to cart
					localStorage.removeItem('selectedServices');

					// Update main box to show no services selected
					var mainBox = document.querySelector('.service-selection-container');
					if (mainBox) {
						var statusTitle = mainBox.querySelector('.service-status-title');
						var statusDesc = mainBox.querySelector('.service-status-desc');
						if (statusTitle && statusDesc) {
							statusTitle.textContent = 'بدون گزینه انتخاب شده';
							statusDesc.textContent = 'تاکنون هیچ سرویسی از جمله ویندوز، نرم‌افزار و... به سبد خرید خود اضافه نکرده اید.';
						}
					}

					$status
						.hide()
						.addClass('is-success')
						.slideDown(200);
					$status.find('.sidebar-add-to-cart-status-icon').text('check_circle');
					$status
						.find('.sidebar-add-to-cart-status-text')
						.text('محصول با موفقیت به سبد خرید شما اضافه شد.');

					// پاک شدن خودکار پیام بعد از ۱۰ ثانیه
					setTimeout(function () {
						$status.slideUp(300, function () {
							$status
								.removeClass('is-success is-error')
								.find('.sidebar-add-to-cart-status-icon, .sidebar-add-to-cart-status-text')
								.text('');
						});
					}, 10000);
				}).fail(function () {
					$status
						.hide()
						.addClass('is-error')
						.slideDown(200);
					$status.find('.sidebar-add-to-cart-status-icon').text('error');
					$status
						.find('.sidebar-add-to-cart-status-text')
						.text('خطا در افزودن به سبد خرید. لطفاً دوباره تلاش کنید.');
				}).always(function () {
					$btn.prop('disabled', false).text(originalText);
				});
			});
		}

		/**
		 * AJAX add to cart for related product cards (simple products)
		 */
		function refreshCartFragmentsFallback() {
			var fragmentsUrl = null;

			if (window.wc_cart_fragments_params && window.wc_cart_fragments_params.wc_ajax_url) {
				fragmentsUrl = wc_cart_fragments_params.wc_ajax_url.replace('%%endpoint%%', 'get_refreshed_fragments');
			} else if (window.wc_add_to_cart_params && window.wc_add_to_cart_params.wc_ajax_url) {
				fragmentsUrl = wc_add_to_cart_params.wc_ajax_url.replace('%%endpoint%%', 'get_refreshed_fragments');
			} else if (window.helloSingle && helloSingle.ajax_url) {
				// Admin-ajax fallback (should rarely be needed)
				fragmentsUrl = helloSingle.ajax_url + '?action=wc_ajax_get_refreshed_fragments';
			} else {
				fragmentsUrl = '/?wc-ajax=get_refreshed_fragments';
			}

			$.get(fragmentsUrl, function (data) {
				if (data && data.fragments) {
					$.each(data.fragments, function (key, value) {
						$(key).replaceWith(value);
					});
					$(document.body).trigger('wc_fragments_refreshed', [data.fragments]);
				}
			});
		}

		function initRelatedProductsAddToCart() {
			$(document).on('click', '.related-by-price-add-to-cart', function (e) {
				e.preventDefault();

				var $btn = $(this);
				var productId = parseInt($btn.data('product-id'), 10) || 0;
				if (!productId) {
					return;
				}

				var ajaxUrlBase = (window.wc_add_to_cart_params && wc_add_to_cart_params.wc_ajax_url)
					? wc_add_to_cart_params.wc_ajax_url
					: (window.helloSingle && helloSingle.ajax_add_to_cart_url)
						? helloSingle.ajax_add_to_cart_url
						: '/?wc-ajax=add_to_cart';

				if (typeof ajaxUrlBase === 'string' && ajaxUrlBase.indexOf('admin-ajax') !== -1) {
					ajaxUrlBase = '/?wc-ajax=add_to_cart';
				}

				var ajaxUrl = (typeof ajaxUrlBase === 'string' && ajaxUrlBase.indexOf('%%endpoint%%') !== -1)
					? ajaxUrlBase.replace('%%endpoint%%', 'add_to_cart')
					: ajaxUrlBase;
				var originalHtml = $btn.html();

				$btn.prop('disabled', true).html('<span class="material-symbols-outlined">hourglass_top</span><span>در حال افزودن...</span>');

				$.post(
					ajaxUrl,
					{
						product_id: productId,
						'add-to-cart': productId,
						quantity: 1
					},
					function (response) {
						if (response && response.fragments) {
							$(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $btn]);
							// به‌صورت اطمینان اضافه: رفرش فرگمنت‌های ووکامرس برای مینی‌کارت
							$(document.body).trigger('wc_fragment_refresh');
						} else {
							// اگر فرگمنت برنگشت، دستی مینی‌کارت را رفرش کن
							refreshCartFragmentsFallback();
						}

						$btn.html('<span class="material-symbols-outlined">check_circle</span><span>افزوده شد</span>');

						setTimeout(function () {
							$btn.prop('disabled', false).html(originalHtml);
						}, 2000);
					}
				).fail(function () {
					$btn.prop('disabled', false).html(originalHtml);
				});
			});
		}

		/**
		 * Convert English numbers to Persian/Farsi digits in related products cards
		 * Uses the same logic as footer.php script
		 */
		function convertNumbersToPersian($container) {
			if (!$container || !$container.length) {
				return;
			}

			var persianMap = {
				'0': '۰',
				'1': '۱',
				'2': '۲',
				'3': '۳',
				'4': '۴',
				'5': '۵',
				'6': '۶',
				'7': '۷',
				'8': '۸',
				'9': '۹'
			};

			// Use the same traverse function as footer.php
			function traverse(node) {
				if (node.nodeType === 3) {
					// Text node
					var text = node.nodeValue;
					if (/[0-9]/.test(text)) {
						node.nodeValue = text.replace(/[0-9]/g, function (d) {
							return persianMap[d] || d;
						});
					}
				} else {
					// Element node - skip script, style, textarea, code, pre
					var tag = node.tagName ? node.tagName.toLowerCase() : '';
					if (['script', 'style', 'textarea', 'code', 'pre'].includes(tag)) {
						return;
					}
					for (var i = 0; i < node.childNodes.length; i++) {
						traverse(node.childNodes[i]);
					}
				}
			}

			// Traverse the container
			for (var i = 0; i < $container.length; i++) {
				traverse($container[i]);
			}
		}

		/**
		 * Scroll to current product in mobile carousel
		 */
		function scrollToCurrentProduct() {
			if (window.innerWidth > 768) {
				return; // Only on mobile
			}

			var $currentCard = $('.related-by-price-card.is-current');
			var $grid = $('.related-by-price-grid');

			if ($currentCard.length && $grid.length) {
				// Wait a bit for layout to settle
				setTimeout(function () {
					var cardOffset = $currentCard.offset().left;
					var gridOffset = $grid.offset().left;
					var gridScrollLeft = $grid.scrollLeft();
					var relativeOffset = cardOffset - gridOffset;
					var targetScroll = gridScrollLeft + relativeOffset - 16; // 16px = 1rem offset

					$grid.animate(
						{
							scrollLeft: targetScroll
						},
						500,
						'swing'
					);
				}, 400);
			}
		}

		/**
		 * Mobile Sticky Bottom Bar Add to Cart
		 */
		function initMobileStickyAddToCart() {
			var $mobileBtn = $('.mobile-sticky-add-to-cart:not(:disabled)');

			if (!$mobileBtn.length) {
				return;
			}

			$mobileBtn.on('click', function (e) {
				e.preventDefault();

				var $btn = $(this);
				var productId = parseInt($btn.data('product-id'), 10) || 0;
				var isVariable = $btn.data('is-variable') === true;

				if (!productId) {
					// Fallback: get from body class
					var bodyClasses = $('body').attr('class') || '';
					var match = bodyClasses.match(/postid-(\d+)/);
					if (match) {
						productId = parseInt(match[1], 10);
					}
				}

				if (!productId) {
					console.error('Could not determine product ID for mobile sticky button');
					return;
				}

				// Disable button and show loading
				var $icon = $btn.find('.product-cart-icon');
				var originalHTML = $icon.html();

				$btn.prop('disabled', true);
				$icon.html('<svg class="product-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>');

				var formData;
				var ajaxUrlBase = (window.wc_add_to_cart_params && wc_add_to_cart_params.wc_ajax_url)
					? wc_add_to_cart_params.wc_ajax_url
					: (window.helloSingle && helloSingle.ajax_add_to_cart_url)
						? helloSingle.ajax_add_to_cart_url
						: '/?wc-ajax=add_to_cart';

				if (typeof ajaxUrlBase === 'string' && ajaxUrlBase.indexOf('admin-ajax') !== -1) {
					ajaxUrlBase = '/?wc-ajax=add_to_cart';
				}

				var ajaxUrl = (typeof ajaxUrlBase === 'string' && ajaxUrlBase.indexOf('%%endpoint%%') !== -1)
					? ajaxUrlBase.replace('%%endpoint%%', 'add_to_cart')
					: ajaxUrlBase;

				// Check if variable product and variation is selected
				if (isVariable) {
					var $form = $('form.variations_form');
					if ($form.length) {
						var variationId = parseInt($form.find('input[name="variation_id"]').val(), 10) || 0;
						if (!variationId) {
							// No variation selected - show error and restore button
							$btn.prop('disabled', false);
							$icon.html(originalHTML);
							alert('برای افزودن به سبد خرید، ابتدا رنگ یا گزینه‌های لازم را کامل انتخاب کنید.');
							return;
						}
						formData = $form.serialize();

						// Ensure add-to-cart parameter is included
						var parentId = parseInt($form.find('button[name="add-to-cart"]').val(), 10) ||
							parseInt($form.find('input[name="add-to-cart"]').val(), 10) ||
							parseInt($form.find('input[name="product_id"]').val(), 10) ||
							productId;
						if (parentId) {
							if (formData.indexOf('add-to-cart=') === -1) {
								formData += '&add-to-cart=' + parentId;
							}
							if (formData.indexOf('product_id=') === -1) {
								formData += '&product_id=' + parentId;
							}
						}

						// Add selected services
						var selectedServices = localStorage.getItem('selectedServices');
						if (selectedServices) {
							try {
								var services = JSON.parse(selectedServices);
								if (services && services.length > 0) {
									formData += '&selected_services=' + encodeURIComponent(JSON.stringify(services));
								}
							} catch (e) {
								console.error('Error parsing selected services:', e);
							}
						}
					} else {
						// Variable product but no form found - fallback to simple product logic
						formData = {
							product_id: productId,
							'add-to-cart': productId,
							quantity: 1
						};
					}
				} else {
					// Simple product
					formData = {
						product_id: productId,
						'add-to-cart': productId,
						quantity: 1
					};

					// Add selected services
					var selectedServices = localStorage.getItem('selectedServices');
					if (selectedServices) {
						try {
							var services = JSON.parse(selectedServices);
							if (services && services.length > 0) {
								formData.selected_services = JSON.stringify(services);
							}
						} catch (e) {
							console.error('Error parsing selected services:', e);
						}
					}
				}

				// AJAX request
				$.post(ajaxUrl, formData, function (response) {
					// Trigger WooCommerce events
					$(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $btn]);

					// Clear selected services
					localStorage.removeItem('selectedServices');

					// Update service selection container if exists
					var mainBox = document.querySelector('.service-selection-container');
					if (mainBox) {
						var statusTitle = mainBox.querySelector('.service-status-title');
						var statusDesc = mainBox.querySelector('.service-status-desc');
						if (statusTitle && statusDesc) {
							statusTitle.textContent = 'بدون گزینه انتخاب شده';
							statusDesc.textContent = 'تاکنون هیچ سرویسی از جمله ویندوز، نرم‌افزار و... به سبد خرید خود اضافه نکرده اید.';
						}
					}

					// Update button to success state
					$btn.addClass('added-success');
					$icon.html('<svg class="product-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>');

					// Restore button after 3 seconds
					setTimeout(function () {
						$btn.prop('disabled', false).removeClass('added-success');
						$icon.html(originalHTML);
					}, 3000);

					// Refresh cart fragments
					var fragmentUrl = '/?wc-ajax=get_refreshed_fragments';
					if (typeof wc_add_to_cart_params !== 'undefined' && wc_add_to_cart_params.wc_ajax_url) {
						fragmentUrl = wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'get_refreshed_fragments');
					}
					$.post(fragmentUrl, {}, function (fragmentResponse) {
						if (fragmentResponse && fragmentResponse.fragments) {
							$.each(fragmentResponse.fragments, function (key, value) {
								var $target = $(key);
								if ($target.length) {
									$target.replaceWith(value);
								}
							});
						}
						$('body').trigger('wc_fragment_refresh');
					});
				}).fail(function () {
					// Restore button on error
					$btn.prop('disabled', false);
					$icon.html(originalHTML);
					alert('خطا در افزودن به سبد خرید. لطفاً دوباره تلاش کنید.');
				});
			});
		}

		/**
		 * Update Mobile Sticky Price and Button State on Variation Change
		 */
		function initMobileStickyPriceUpdate() {
			var $variationForm = $('.variations_form');
			var $mobilePrice = $('.mobile-sticky-price-current');
			var $mobileBtn = $('.mobile-sticky-add-to-cart');

			if (!$variationForm.length || !$mobilePrice.length) {
				return;
			}

			$variationForm.on('found_variation', function (event, variation) {
				// Update price
				if (variation && variation.price_html) {
					// Extract price from variation HTML
					var temp = $('<div/>').html(variation.price_html);
					var $ins = temp.find('ins .amount, ins .woocommerce-Price-amount');
					var $del = temp.find('del .amount, del .woocommerce-Price-amount');
					var $plain = temp.find('.amount, .woocommerce-Price-amount').first();

					var currentHtml = '';
					var regularHtml = '';

					if ($ins.length) {
						currentHtml = $ins.parent().html() || $ins.html();
						if ($del.length) {
							regularHtml = $del.parent().html() || $del.html();
						}
					} else if ($plain.length) {
						currentHtml = $plain.parent().html() || $plain.html();
					}

					if (currentHtml) {
						$mobilePrice.html(currentHtml);
						
						// Update old price
						var $oldPrice = $mobilePrice.siblings('.mobile-sticky-price-old');
						if (regularHtml) {
							if (!$oldPrice.length) {
								$oldPrice = $('<p class="mobile-sticky-price-old"></p>');
								$mobilePrice.parent().prepend($oldPrice);
							}
							$oldPrice.html(regularHtml).show();
						} else {
							if ($oldPrice.length) {
								$oldPrice.hide();
							}
						}
					}
				}

				// Update button state
				if ($mobileBtn.length) {
					if (variation && variation.is_in_stock !== false) {
						$mobileBtn.prop('disabled', false);
					} else {
						$mobileBtn.prop('disabled', true);
					}
				}
			});

			$variationForm.on('reset_data', function () {
				// Reset to default price - get from sidebar price display if available
				var $sidebarPrice = $('.sidebar-price-section .price-current');
				if ($sidebarPrice.length) {
					var defaultPriceHtml = $sidebarPrice.data('default-html') || $sidebarPrice.html();
					$mobilePrice.html(defaultPriceHtml);
					
					var $sidebarRegular = $('.sidebar-price-section .price-regular-wrapper');
					var $oldPrice = $mobilePrice.siblings('.mobile-sticky-price-old');
					if ($sidebarRegular.length && $sidebarRegular.is(':visible')) {
						if (!$oldPrice.length) {
							$oldPrice = $('<p class="mobile-sticky-price-old"></p>');
							$mobilePrice.parent().prepend($oldPrice);
						}
						$oldPrice.html($sidebarRegular.html()).show();
					} else {
						if ($oldPrice.length) {
							$oldPrice.hide();
						}
					}
				} else {
					// Fallback: use data attributes
					var defaultPrice = $mobilePrice.data('default-price');
					var defaultRegularPrice = $mobilePrice.data('default-regular-price');
					
					if (defaultPrice) {
						// Format price manually (simple fallback)
						var currencySymbol = $mobilePrice.data('currency') || 'تومان';
						$mobilePrice.html(defaultPrice.toLocaleString('fa-IR') + ' ' + currencySymbol);
					}
					
					var $oldPrice = $mobilePrice.siblings('.mobile-sticky-price-old');
					if (defaultRegularPrice && defaultRegularPrice > defaultPrice) {
						if (!$oldPrice.length) {
							$oldPrice = $('<p class="mobile-sticky-price-old"></p>');
							$mobilePrice.parent().prepend($oldPrice);
						}
						var currencySymbol = $mobilePrice.data('currency') || 'تومان';
						$oldPrice.html(defaultRegularPrice.toLocaleString('fa-IR') + ' ' + currencySymbol).show();
					} else {
						if ($oldPrice.length) {
							$oldPrice.hide();
						}
					}
				}

				// Disable button if variable product
				if ($mobileBtn.length && $variationForm.length) {
					$mobileBtn.prop('disabled', true);
				}
			});

			$variationForm.on('woocommerce_no_matching_variations', function () {
				// Disable button when no matching variation
				if ($mobileBtn.length) {
					$mobileBtn.prop('disabled', true);
				}
			});

			$variationForm.on('hide_variation', function () {
				// Disable button when variation is hidden
				if ($mobileBtn.length) {
					$mobileBtn.prop('disabled', true);
				}
			});
		}

		/**
		 * Initialize all functions
		 */
		// Initialize gallery first
		initProductGallery();

		// Initialize other functions
		initQuantityControls();
		initVariationForm();
		initAddToCartButton();
		initMobileStickyAddToCart();
		initMobileStickyPriceUpdate();
		initRelatedProductsAddToCart();
		initProductTagsToggle();
		initTabsContentToggle();
		initRelatedProductsLazyLoad();
		initResponsiveSidebarPlacement();

		// Scroll to current product on mobile after related products load
		$(document).on('relatedProductsLoaded', function () {
			scrollToCurrentProduct();
		});

		// Also try on window resize
		$(window).on('resize', function () {
			scrollToCurrentProduct();
		});

		// Debug: Log if gallery is initialized
		if ($('.product-gallery-wrapper').length) {
			console.log('Product gallery initialized successfully');
		} else {
			console.warn('Product gallery wrapper not found');
		}

		/**
		 * Copy Product Link
		 */
		$(document).on('click', '.copy-product-link', function (e) {
			e.preventDefault();
			var $btn = $(this);
			var url = $btn.data('url') || window.location.href;

			// Copy to clipboard
			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(url).then(function () {
					// Show success feedback
					var originalHtml = $btn.html();
					$btn.html('<span class="material-symbols-outlined text-xl">check</span>');
					$btn.addClass('bg-green-500 hover:bg-green-600');

					setTimeout(function () {
						$btn.html(originalHtml);
						$btn.removeClass('bg-green-500 hover:bg-green-600');
					}, 2000);
				}).catch(function (err) {
					console.error('Failed to copy:', err);
				});
			} else {
				// Fallback for older browsers
				var textArea = document.createElement('textarea');
				textArea.value = url;
				document.body.appendChild(textArea);
				textArea.select();
				try {
					document.execCommand('copy');
					var originalHtml = $btn.html();
					$btn.html('<span class="material-symbols-outlined text-xl">check</span>');
					$btn.addClass('bg-green-500 hover:bg-green-600');

					setTimeout(function () {
						$btn.html(originalHtml);
						$btn.removeClass('bg-green-500 hover:bg-green-600');
					}, 2000);
				} catch (err) {
					console.error('Fallback copy failed:', err);
				}
				document.body.removeChild(textArea);
			}
		});

		/**
		 * Handle WooCommerce events
		 */
		$(document.body).on('updated_wc_div', function () {
			// Re-initialize quantity controls after AJAX updates
			initQuantityControls();
		});

	});

})(jQuery);

// Rotating Stock Messages
jQuery(document).ready(function ($) {
	const wrappers = $('.rotating-messages-wrapper');

	wrappers.each(function () {
		const wrapper = $(this);
		const items = wrapper.find('.rotating-message');
		const totalItems = items.length;
		let currentIndex = 0;

		setInterval(function () {
			currentIndex++;

			// Animate to next item
			wrapper.css({
				'transition': 'transform 0.3s cubic-bezier(0.4, 0, 0.2, 1)',
				'transform': 'translateY(-' + (currentIndex * 1.5) + 'rem)'
			});

			// If we reached the clone (last item), reset to first
			if (currentIndex === totalItems - 1) {
				setTimeout(function () {
					// Reset to first item instantly without transition
					wrapper.css({
						'transition': 'none',
						'transform': 'translateY(0)'
					});
					currentIndex = 0;
				}, 300); // Wait for transition to finish
			}
		}, 3000); // Rotate every 3 seconds
	});
});

/**
 * Sticky Sidebar for Desktop
 */
function initStickySidebar() {
	if (window.innerWidth < 1024) {
		return; // Only for desktop
	}

	const sidebar = document.querySelector('.sidebar-wrapper');
	if (!sidebar) return;

	const sidebarParent = sidebar.parentElement;
	const initialOffset = sidebar.offsetTop;
	const topGap = 20;

	// Store original width to maintain it when position changes
	const sidebarWidth = sidebar.offsetWidth;

	function handleScroll() {
		// Skip on mobile
		if (window.innerWidth < 1024) {
			sidebar.style.position = 'relative';
			sidebar.style.width = '';
			sidebar.style.top = '0';
			return;
		}

		const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
		const sidebarHeight = sidebar.offsetHeight;
		const parentHeight = sidebarParent.offsetHeight;
		const parentTop = sidebarParent.offsetTop;
		const windowHeight = window.innerHeight;

		// Calculate if sidebar should stick
		if (scrollTop + topGap > initialOffset) {
			// Check if sidebar is taller than viewport
			if (sidebarHeight + topGap > windowHeight) {
				// Sidebar is taller - scroll with content
				const maxScroll = parentTop + parentHeight - sidebarHeight - topGap;
				const stickyTop = Math.min(scrollTop + topGap, maxScroll);
				const calculatedTop = Math.max(0, stickyTop - parentTop); // Prevent negative values
				sidebar.style.position = 'absolute';
				sidebar.style.width = sidebarWidth + 'px';
				sidebar.style.top = calculatedTop + 'px';
			} else {
				// Sidebar fits in viewport - stick to top
				const maxTop = parentHeight - sidebarHeight;
				const currentTop = Math.max(0, scrollTop - parentTop + topGap); // Prevent negative values

				if (currentTop < maxTop) {
					sidebar.style.position = 'absolute';
					sidebar.style.width = sidebarWidth + 'px';
					sidebar.style.top = currentTop + 'px';
				} else {
					sidebar.style.position = 'absolute';
					sidebar.style.width = sidebarWidth + 'px';
					sidebar.style.top = maxTop + 'px';
				}
			}
		} else {
			// Reset to normal position
			sidebar.style.position = 'relative';
			sidebar.style.width = '';
			sidebar.style.top = '0';
		}
	}

	// Set parent to relative for absolute positioning
	sidebarParent.style.position = 'relative';

	window.addEventListener('scroll', handleScroll);
	window.addEventListener('resize', function () {
		if (window.innerWidth < 1024) {
			sidebar.style.position = 'relative';
			sidebar.style.top = '0';
		} else {
			handleScroll();
		}
	});

	// Initial call
	handleScroll();
}

// Initialize sticky sidebar
initStickySidebar();

