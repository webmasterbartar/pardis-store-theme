/**
 * Admin Category Display Attributes JavaScript
 */

jQuery(document).ready(function($) {
	'use strict';

	/**
	 * Toggle category content
	 */
	$(document).on('click', '.toggle-category', function(e) {
		e.preventDefault();
		e.stopPropagation();
		
		var $button = $(this);
		var categoryId = $button.data('category-id');
		var $item = $button.closest('.display-attributes-category-item');
		var $content = $('#category-' + categoryId);
		var $text = $button.find('.toggle-text');

		if ($item.hasClass('expanded')) {
			$item.removeClass('expanded');
			$content.hide();
			$text.text('نمایش');
		} else {
			$item.addClass('expanded');
			$content.show();
			$text.text('مخفی کردن');
		}
	});

	/**
	 * Expand all categories
	 */
	$(document).on('click', '.expand-all-btn', function(e) {
		e.preventDefault();
		$('.display-attributes-category-item').addClass('expanded');
		$('.display-attributes-category-content').show();
		$('.toggle-text').text('مخفی کردن');
	});

	/**
	 * Collapse all categories
	 */
	$(document).on('click', '.collapse-all-btn', function(e) {
		e.preventDefault();
		$('.display-attributes-category-item').removeClass('expanded');
		$('.display-attributes-category-content').hide();
		$('.toggle-text').text('نمایش');
	});

	/**
	 * Clear all selected attributes for categories
	 */
	$(document).on('click', '.clear-all-btn', function(e) {
		e.preventDefault();
		
		if (!confirm('آیا مطمئن هستید که می‌خواهید انتخاب‌های همه دسته‌بندی‌ها را پاک کنید؟')) {
			return;
		}
		
		// Clear all checkbox buttons (uncheck selected attributes)
		$('.attribute-checkbox-input').prop('checked', false);

		// Clear custom (manual) attribute inputs
		$('.attribute-custom-input').val('');

		// Clear all icon inputs and previews
		$('.attribute-icon-id').val('');
		$('.attribute-icon-preview').html('').hide();
		$('.icon-remove-btn').hide();
		
		
		alert('انتخاب‌های همه دسته‌بندی‌ها پاک شدند. برای ذخیره تغییرات روی "ذخیره تغییرات" کلیک کنید.');
	});

	/**
	 * No limit on checkboxes per slot – product card shows first matching attribute.
	 */

	/**
	 * Upload icon button
	 */
	$(document).on('click', '.icon-upload-btn', function(e) {
		e.preventDefault();
		
		var $button = $(this);
		var slotIndex = $button.data('slot-index');
		var categoryId = $button.data('category-id');
		var $input = $button.closest('.icon-upload-wrapper').find('.attribute-icon-id');
		var $preview = $button.closest('.display-attributes-slot').find('.attribute-icon-preview');
		var $removeBtn = $button.siblings('.icon-remove-btn');
		
		// Create media uploader
		var file_frame = wp.media({
			title: 'انتخاب فایل SVG',
			button: {
				text: 'استفاده از این فایل'
			},
			multiple: false,
			library: {
				type: 'image'
			}
		});
		
		// When a file is selected
		file_frame.on('select', function() {
			var attachment = file_frame.state().get('selection').first().toJSON();
			$input.val(attachment.url);
			$preview.html('<img src="' + attachment.url + '" alt="Icon" style="max-width: 24px; max-height: 24px;" />').show();
			$removeBtn.show();
		});
		
		// Open the uploader
		file_frame.open();
	});

	/**
	 * Remove icon button
	 */
	$(document).on('click', '.icon-remove-btn', function(e) {
		e.preventDefault();
		
		var $button = $(this);
		var $input = $button.closest('.icon-upload-wrapper').find('.attribute-icon-id');
		var $preview = $button.closest('.display-attributes-slot').find('.attribute-icon-preview');
		
		$input.val('');
		$preview.html('').hide();
		$button.hide();
		
	});



	
	/**
	 * Form submit: only send inputs from expanded categories to avoid max_input_vars truncation.
	 * Before that, mark any category that has a value (custom input, checkbox, or icon) as expanded
	 * so editing and saving that category always submits its data.
	 */
	$('form[method="post"]').on('submit', function(e) {
		var $form = $(this);
		// Ensure any category with filled data is treated as expanded so it gets submitted
		$form.find('.display-attributes-category-item').each(function() {
			var $item = $(this);
			var hasCustom = $item.find('.attribute-custom-input').filter(function() {
				return $(this).val().trim() !== '';
			}).length > 0;
			var hasCheckbox = $item.find('.attribute-checkbox-input:checked').length > 0;
			var hasIcon = $item.find('.attribute-icon-id').filter(function() {
				return $(this).val().trim() !== '';
			}).length > 0;
			if (hasCustom || hasCheckbox || hasIcon) {
				$item.addClass('expanded');
			}
		});
		// Remove name from inputs inside still-collapsed categories so they are not submitted
		$form.find('.display-attributes-category-item:not(.expanded) .display-attributes-category-content input, .display-attributes-category-item:not(.expanded) .display-attributes-category-content select').each(function() {
			$(this).data('original-name', $(this).attr('name'));
			$(this).removeAttr('name');
		});
		return true;
	});

});

