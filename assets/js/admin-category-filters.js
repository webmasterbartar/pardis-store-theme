/**
 * Admin Category Filters JavaScript
 */
(function($) {
	'use strict';

	$(document).ready(function() {
		// Toggle category attributes
		$('.toggle-category, .category-header').on('click', function(e) {
			// Prevent double trigger if clicking on header when button is inside
			if ($(e.target).closest('.toggle-category').length && !$(this).hasClass('toggle-category')) {
				return;
			}
			
			var $button = $(this).hasClass('toggle-category') ? $(this) : $(this).find('.toggle-category');
			var categoryId = $button.data('category-id');
			var $content = $('#category-' + categoryId);
			var $toggleText = $button.find('.toggle-text');

			if ($content.is(':visible')) {
				$content.slideUp(200);
				$toggleText.text('نمایش');
			} else {
				$content.slideDown(200);
				$toggleText.text('مخفی کردن');
			}
		});

		// Keep all categories collapsed by default
		$('.category-attributes').hide();

		// Update visible count
		function updateVisibleCount() {
			var visible = $('.category-filter-item:not(.hidden)').length;
			$('#visible-count').text(visible);
		}

		// Search categories
		$('#category-search').on('keyup', function() {
			var searchTerm = $(this).val().toLowerCase().trim();
			var visible = 0;
			
			$('.category-filter-item').each(function() {
				var $item = $(this);
				var categoryName = $item.data('category-name') || '';
				
				if (searchTerm === '' || categoryName.indexOf(searchTerm) !== -1) {
					$item.removeClass('hidden');
					visible++;
				} else {
					$item.addClass('hidden');
				}
			});
			
			updateVisibleCount();
		});

		// Filter buttons
		$('.filter-btn').on('click', function() {
			var filter = $(this).data('filter');
			
			// Update active state
			$('.filter-btn').removeClass('active');
			$(this).addClass('active');
			
			// Clear search
			$('#category-search').val('');
			
			// Apply filter
			$('.category-filter-item').each(function() {
				var $item = $(this);
				var hasProducts = $item.data('has-products') === '1';
				var hasFilters = $item.data('has-filters') === '1';
				
				var show = false;
				switch(filter) {
					case 'all':
						show = true;
						break;
					case 'with-products':
						show = hasProducts;
						break;
					case 'with-filters':
						show = hasFilters;
						break;
					case 'no-filters':
						show = !hasFilters;
						break;
				}
				
				if (show) {
					$item.removeClass('hidden');
				} else {
					$item.addClass('hidden');
				}
			});
			
			updateVisibleCount();
		});

		// Expand all
		$('.expand-all-btn').on('click', function() {
			$('.category-attributes').each(function() {
				if ($(this).is(':hidden')) {
					$(this).slideDown(200);
					var categoryId = $(this).attr('id').replace('category-', '');
					$('#category-' + categoryId).siblings('.category-header').find('.toggle-text').text('مخفی کردن');
				}
			});
		});

		// Collapse all
		$('.collapse-all-btn').on('click', function() {
			$('.category-attributes').each(function() {
				if ($(this).is(':visible')) {
					$(this).slideUp(200);
					var categoryId = $(this).attr('id').replace('category-', '');
					$('#category-' + categoryId).siblings('.category-header').find('.toggle-text').text('نمایش');
				}
			});
		});

		// Initial count
		updateVisibleCount();
		
		// ========================================
		// Sortable Filters (Drag & Drop)
		// ========================================
		if (typeof $.fn.sortable !== 'undefined') {
			$('.sortable-filters').sortable({
				handle: '.drag-handle',
				placeholder: 'filter-item-placeholder',
				opacity: 0.8,
				cursor: 'move',
				tolerance: 'pointer',
				update: function(event, ui) {
					// Update hidden input with new order
					var $container = $(this);
					updateOrderedInput($container);
				}
			});
		}
		
		// Update ordered input field
		function updateOrderedInput($container) {
			var categoryId = $container.data('category-id');
			var orderedFilters = [];
			
			$container.find('.filter-item').each(function() {
				orderedFilters.push($(this).data('taxonomy'));
			});
			
			$('input[name="category_filters[' + categoryId + '][ordered]"]').val(orderedFilters.join(','));
			
			// Update available filters list
			updateAvailableFilters($container);
		}
		
		// Update available filters (hide/show based on selected)
		function updateAvailableFilters($container) {
			var $categoryItem = $container.closest('.category-attributes');
			var selectedTaxonomies = [];
			
			$container.find('.filter-item').each(function() {
				selectedTaxonomies.push($(this).data('taxonomy'));
			});
			
			// Show/hide available filters
			$categoryItem.find('.add-filter-btn').each(function() {
				var taxonomy = $(this).data('taxonomy');
				if (selectedTaxonomies.indexOf(taxonomy) !== -1) {
					$(this).hide();
				} else {
					$(this).show();
				}
			});
		}
		
		// Add filter
		$(document).on('click', '.add-filter-btn', function() {
			var $btn = $(this);
			var taxonomy = $btn.data('taxonomy');
			var name = $btn.data('name');
			var $categoryItem = $btn.closest('.category-attributes');
			var $container = $categoryItem.find('.sortable-filters');
			
			// Create new filter item
			var $filterItem = $('<div class="filter-item" data-taxonomy="' + taxonomy + '"></div>');
			$filterItem.append('<span class="dashicons dashicons-menu drag-handle"></span>');
			$filterItem.append('<span class="filter-name">' + name + '</span>');
			$filterItem.append('<button type="button" class="button-link remove-filter" title="حذف"><span class="dashicons dashicons-no-alt"></span></button>');
			
			// Add to container
			$container.append($filterItem);
			
			// Update hidden input
			updateOrderedInput($container);
			
			// Hide this button
			$btn.hide();
		});
		
		// Remove filter
		$(document).on('click', '.remove-filter', function() {
			var $btn = $(this);
			var $filterItem = $btn.closest('.filter-item');
			var taxonomy = $filterItem.data('taxonomy');
			var $container = $filterItem.closest('.sortable-filters');
			var $categoryItem = $filterItem.closest('.category-attributes');
			
			// Remove item
			$filterItem.remove();
			
			// Update hidden input
			updateOrderedInput($container);
			
			// Show corresponding add button
			$categoryItem.find('.add-filter-btn[data-taxonomy="' + taxonomy + '"]').show();
		});
		
		// Initial update for all containers
		$('.sortable-filters').each(function() {
			updateAvailableFilters($(this));
		});
	});

})(jQuery);

