<?php
/**
 * Service Selection Modal
 * Modal for selecting Windows and Software services
 */

function hello_elementor_service_modal() {
	?>
	<!-- Service Selection Modal -->
	<div id="service-modal" class="service-modal" style="display: none;">
		<div class="service-modal-overlay"></div>
		<div class="service-modal-container">
			<!-- Header -->
			<div class="service-modal-header">
				<h2 class="service-modal-title">انتخاب افزودنی‌ها</h2>
				<button type="button" class="service-modal-close" aria-label="بستن">
					<span class="material-symbols-outlined">close</span>
				</button>
			</div>

			<!-- Body -->
			<div class="service-modal-body">
				<!-- Category: Windows -->
				<div class="service-category">
					<button type="button" class="service-category-header">
						<span class="service-category-icon">
							<span class="material-symbols-outlined">settings</span>
						</span>
						<span class="service-category-title">ویندوز</span>
						<span class="service-category-arrow">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-crack-pro" data-price="598000" data-category="windows">
							<span class="service-item-name">ویندوز کرکی پرو</span>
							<span class="service-item-price">۵۹۸,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-home" data-price="1980000" data-category="windows">
							<span class="service-item-name">ویندوز اورجینال هوم</span>
							<span class="service-item-price">۱,۹۸۰,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-pro" data-price="2980000" data-category="windows">
							<span class="service-item-name">ویندوز اورجینال پرو</span>
							<span class="service-item-price">۲,۹۸۰,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-enterprise" data-price="3980000" data-category="windows">
							<span class="service-item-name">ویندوز اورجینال اینترپرایز</span>
							<span class="service-item-price">۳,۹۸۰,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-home-flash" data-price="2980000" data-category="windows">
							<span class="service-item-name">ویندوز اورجینال هوم + فلش</span>
							<span class="service-item-price">۲,۹۸۰,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-pro-flash" data-price="3980000" data-category="windows">
							<span class="service-item-name">ویندوز اورجینال پرو + فلش</span>
							<span class="service-item-price">۳,۹۸۰,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-enterprise-flash" data-price="4980000" data-category="windows">
							<span class="service-item-name">ویندوز اورجینال اینترپرایز + فلش</span>
							<span class="service-item-price">۴,۹۸۰,۰۰۰ تومان</span>
						</label>
					</div>
				</div>

				<!-- Category: Antivirus -->
				<div class="service-category">
					<button type="button" class="service-category-header">
						<span class="service-category-icon">
							<span class="material-symbols-outlined">shield</span>
						</span>
						<span class="service-category-title">انتی ویروس</span>
						<span class="service-category-arrow">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="antivirus-kaspersky" data-price="2459000" data-category="antivirus">
							<span class="service-item-name">آنتی ویروس کسپر اسکای</span>
							<span class="service-item-price">۲,۴۵۹,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="antivirus-original-2user" data-price="349000" data-category="antivirus">
							<span class="service-item-name">آنتی ویروس اورجینال ۲ کاربره</span>
							<span class="service-item-price">۳۴۹,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="antivirus-mcafee" data-price="1980000" data-category="antivirus">
							<span class="service-item-name">آنتی ویروس مکافی</span>
							<span class="service-item-price">۱,۹۸۰,۰۰۰ تومان</span>
						</label>
					</div>
				</div>

				<!-- Category: Protection Products -->
				<div class="service-category">
					<button type="button" class="service-category-header">
						<span class="service-category-icon">
							<span class="material-symbols-outlined">security</span>
						</span>
						<span class="service-category-title">محصولات محافظتی</span>
						<span class="service-category-arrow">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="screen-protector-15-6" data-price="499000" data-category="protection">
							<span class="service-item-name">محافظ صفحه نمایش ۱۵.۶ اینچی</span>
							<span class="service-item-price">۴۹۹,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="label-farsi-leather-black" data-price="30000" data-category="protection">
							<span class="service-item-name">لیبل فارسی چرمی رنگ مشکی</span>
							<span class="service-item-price">۳۰,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="label-farsi-glass" data-price="40000" data-category="protection">
							<span class="service-item-name">لیبل فارسی شیشه‌ای</span>
							<span class="service-item-price">۴۰,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="screen-cleaner-spray" data-price="185000" data-category="protection">
							<span class="service-item-name">اسپری پاک کننده صفحه نمایش</span>
							<span class="service-item-price">۱۸۵,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="adapter-3to2-original" data-price="189000" data-category="protection">
							<span class="service-item-name">تبدیل ۳ به ۲ اورجینال</span>
							<span class="service-item-price">۱۸۹,۰۰۰ تومان</span>
						</label>
					</div>
				</div>

				<!-- Category: Games (disabled - coming soon) -->
				<div class="service-category is-disabled">
					<button type="button" class="service-category-header" disabled aria-disabled="true">
						<span class="service-category-icon">
							<span class="material-symbols-outlined">sports_esports</span>
						</span>
						<span class="service-category-title">گیم (Game) - به زودی</span>
						<span class="service-category-arrow">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
					</button>
					<div class="service-category-content">
						<div class="service-warning">
							<span class="material-symbols-outlined">info</span>
							<p>این بخش به‌زودی فعال می‌شود.</p>
						</div>
						<!-- Items disabled -->
						<label class="service-item is-disabled">
							<input type="checkbox" disabled aria-disabled="true" name="service[]" value="game-disabled" data-price="0" data-category="games">
							<span class="service-item-name">بازی‌ها به زودی اضافه می‌شوند</span>
							<span class="service-item-price">—</span>
						</label>
					</div>
				</div>

				<!-- Category: Windows Side Software -->
				<div class="service-category">
					<button type="button" class="service-category-header">
						<span class="service-category-icon">
							<span class="material-symbols-outlined">extension</span>
						</span>
						<span class="service-category-title">نرم‌افزارهای جانبی ویندوز</span>
						<span class="service-category-arrow">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
					</button>
					<div class="service-category-content">
						<div class="service-warning">
							<span class="material-symbols-outlined">info</span>
							<p>برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.</p>
						</div>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="software-office-suite" data-price="298000" data-category="windows-software">
							<span class="service-item-name">نصب مجموعه آفیس (ورد، اکسل، پاورپوینت، ...)</span>
							<span class="service-item-price">۲۹۸,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="software-essential-pack" data-price="269000" data-category="windows-software">
							<span class="service-item-name">نصب تلگرام، موزیلا (فایرفاکس)، Any Desk، دانلود منیجر، KM Player، Winrar، گوگل کروم</span>
							<span class="service-item-price">۲۶۹,۰۰۰ تومان</span>
						</label>
					</div>
				</div>

				<!-- Category: Editing Software -->
				<div class="service-category">
					<button type="button" class="service-category-header">
						<span class="service-category-icon">
							<span class="material-symbols-outlined">video_library</span>
						</span>
						<span class="service-category-title">نرم‌افزارهای تدوین</span>
						<span class="service-category-arrow">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="editing-pack-1" data-price="599000" data-category="editing">
							<span class="service-item-name">پک تدوین ۱: نصب نرم افزارهای پریمیر - بلندر - افتر افکت</span>
							<span class="service-item-price">۵۹۹,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="editing-pack-2" data-price="599000" data-category="editing">
							<span class="service-item-name">پک تدوین ۲: نصب نرم افزارهای داوینچی - ایلاستریتور - فتوشاپ</span>
							<span class="service-item-price">۵۹۹,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="editing-pack-3" data-price="599000" data-category="editing">
							<span class="service-item-name">پک تدوین ۳: نصب نرم افزارهای ایندیزاین - ایکس دی - ایلاستریتور</span>
							<span class="service-item-price">۵۹۹,۰۰۰ تومان</span>
						</label>
					</div>
				</div>

				<!-- Category: Music Production Software -->
				<div class="service-category">
					<button type="button" class="service-category-header">
						<span class="service-category-icon">
							<span class="material-symbols-outlined">music_note</span>
						</span>
						<span class="service-category-title">نرم‌افزارهای آهنگسازی</span>
						<span class="service-category-arrow">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
					</button>
					<div class="service-category-content">
						<div class="service-warning">
							<span class="material-symbols-outlined">info</span>
							<p>برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.</p>
						</div>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="music-production-pack" data-price="980000" data-category="music">
							<span class="service-item-name">پک نرم افزار آهنگسازی: FL studio + cubase + adobe audition + sudio one +magix music makare</span>
							<span class="service-item-price">۹۸۰,۰۰۰ تومان</span>
						</label>
					</div>
				</div>

				<!-- Category: Engineering Software -->
				<div class="service-category">
					<button type="button" class="service-category-header">
						<span class="service-category-icon">
							<span class="material-symbols-outlined">engineering</span>
						</span>
						<span class="service-category-title">نرم‌افزارهای مهندسی</span>
						<span class="service-category-arrow">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
					</button>
					<div class="service-category-content">
						<div class="service-warning">
							<span class="material-symbols-outlined">info</span>
							<p>برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.</p>
						</div>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="engineering-bundle-1" data-price="1549000" data-category="engineering">
							<span class="service-item-name">باندل ۱: لومیون + انسیس + آباکوس + سالید ورکس</span>
							<span class="service-item-price">۱,۵۴۹,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="engineering-bundle-2" data-price="1549000" data-category="engineering">
							<span class="service-item-name">باندل ۲: کتیا + متلب + وی ری + اتوکد</span>
							<span class="service-item-price">۱,۵۴۹,۰۰۰ تومان</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="engineering-bundle-3" data-price="1549000" data-category="engineering">
							<span class="service-item-name">باندل ۳: اسکچاپ + رویت + اتوکد + رویت</span>
							<span class="service-item-price">۱,۵۴۹,۰۰۰ تومان</span>
						</label>
					</div>
				</div>
			</div>

			<!-- Footer -->
			<div class="service-modal-footer">
				<p class="service-modal-help">
					تاکنون هیچ سرویسی از جمله ویندوز، نرم‌افزار و... به سبد خرید خود اضافه نکرده اید.
				</p>
				<button type="button" class="service-modal-save">
					ذخیره و بستن
				</button>
			</div>
		</div>
	</div>

	<style>
		/* Modal Overlay */
		.service-modal {
			position: fixed;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			z-index: 99999;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 20px;
		}

		.service-modal-overlay {
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background-color: rgba(0, 0, 0, 0.7);
			backdrop-filter: blur(4px);
		}

		/* Modal Container */
		.service-modal-container {
			position: relative;
			background: #fff;
			border-radius: 16px;
			max-width: 600px;
			width: 100%;
			max-height: 90vh;
			display: flex;
			flex-direction: column;
			box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
			animation: modalSlideIn 0.3s ease-out;
		}

		@keyframes modalSlideIn {
			from {
				opacity: 0;
				transform: translateY(-20px) scale(0.95);
			}
			to {
				opacity: 1;
				transform: translateY(0) scale(1);
			}
		}

		/* Header */
		.service-modal-header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding: 20px 24px;
			border-bottom: 1px solid #e5e7eb;
		}

		.service-modal-title {
			font-size: 18px;
			font-weight: 700;
			color: var(--text-primary, #1A1A1A);
			margin: 0;
		}

		.service-modal-close {
			background: none;
			border: none;
			cursor: pointer;
			padding: 4px;
			color: var(--text-secondary, #666);
			transition: color 0.2s;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		.service-modal-close:hover {
			color: var(--text-primary, #1A1A1A);
		}

		.service-modal-close .material-symbols-outlined {
			font-size: 24px;
		}

		/* Body */
		.service-modal-body {
			flex: 1;
			overflow-y: auto;
			padding: 16px 24px;
		}

		/* Category */
		.service-category {
			border: 1px solid #e5e7eb;
			border-radius: 12px;
			margin-bottom: 12px;
			overflow: hidden;
		}

		.service-category.is-disabled {
			opacity: 0.55;
			pointer-events: none;
			position: relative;
		}
		.service-category.is-disabled .service-category-header {
			cursor: not-allowed;
			background-color: #f9fafb;
		}
		.service-category.is-disabled .service-category-title {
			color: #9ca3af;
		}

		.service-category-header {
			width: 100%;
			display: flex;
			align-items: center;
			gap: 12px;
			padding: 16px;
			background: #fff;
			border: none;
			cursor: pointer;
			transition: background-color 0.2s;
			text-align: right;
		}

		.service-category-header:hover {
			background-color: #f9fafb;
		}

		.service-category.active .service-category-header {
			background-color: rgba(19, 54, 157, 0.03);
		}

		.service-category-icon {
			display: flex;
			align-items: center;
			justify-content: center;
			color: var(--primary-color, #13369D);
		}

		.service-category-icon .material-symbols-outlined {
			font-size: 24px;
		}

		.service-category-title {
			flex: 1;
			font-size: 15px;
			font-weight: 500;
			color: var(--text-primary, #1A1A1A);
			text-align: right;
		}

		.service-category-arrow {
			display: flex;
			align-items: center;
			justify-content: center;
			color: var(--text-secondary, #666);
			transition: transform 0.3s;
		}

		.service-category.active .service-category-arrow {
			transform: rotate(180deg);
		}

		.service-category-content {
			display: none;
			padding: 0 16px 16px 16px;
		}

		.service-category.active .service-category-content {
			display: block;
		}

		/* Service Warning */
		.service-warning {
			display: flex;
			align-items: flex-start;
			gap: 12px;
			    margin-top: 12px;
			padding: 12px 16px;
			margin-bottom: 16px;
			background-color: rgba(255, 193, 7, 0.1);
			border: 1px solid rgba(255, 193, 7, 0.4);
			border-radius: 8px;
		}

		.service-warning .material-symbols-outlined {
			font-size: 20px;
			color: #f59e0b;
			flex-shrink: 0;
		}

		.service-warning p {
			margin: 0;
			font-size: 13px;
			color: #92400e;
			line-height: 1.5;
			text-align: right;
		}

		/* Service Item */
		.service-item {
			display: flex;
			align-items: center;
			gap: 12px;
			padding: 12px;
			border-radius: 8px;
			cursor: pointer;
			transition: background-color 0.2s;
			margin-bottom: 8px;
		}

		.service-item:hover {
			background-color: #f9fafb;
		}

		.service-item input[type="checkbox"] {
			width: 18px;
			height: 18px;
			cursor: pointer;
			accent-color: var(--primary-color, #13369D);
		}

		.service-item-name {
			flex: 1;
			    line-height: 1.5em;
			font-size: 14px;
			color: var(--text-primary, #1A1A1A);
			text-align: right;
		}

		.service-item-price {
			font-size: 13px;
			font-weight: 600;
			color: var(--primary-color, #13369D);
			white-space: nowrap;
		}

		/* Footer */
		.service-modal-footer {
			padding: 16px 24px;
			border-top: 1px solid #e5e7eb;
			display: flex;
			flex-direction: column;
			gap: 12px;
		}

		.service-modal-help {
			font-size: 12px;
			color: var(--text-secondary, #666);
			margin: 0;
			text-align: center;
			line-height: 1.5;
		}

		.service-modal-save {
			width: 100%;
			padding: 12px 24px;
			background-color: var(--primary-color, #13369D);
			color: #fff;
			border: none;
			border-radius: 8px;
			font-size: 15px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.2s;
		}

		.service-modal-save:hover {
			background-color: #0f2a7a;
			transform: translateY(-1px);
			box-shadow: 0 4px 12px rgba(19, 54, 157, 0.3);
		}

		/* Responsive */
		@media (max-width: 640px) {
			.service-modal-container {
				max-width: 100%;
				max-height: 100vh;
				border-radius: 0;
			}
		}
	</style>

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			const modal = document.getElementById('service-modal');
			const overlay = modal.querySelector('.service-modal-overlay');
			const closeBtn = modal.querySelector('.service-modal-close');
			const saveBtn = modal.querySelector('.service-modal-save');
			const trigger = document.getElementById('service-selection-trigger');
			const categoryHeaders = modal.querySelectorAll('.service-category-header');
			const checkboxes = modal.querySelectorAll('input[type="checkbox"]');

			// Category name mapping
			const categoryNames = {
				'windows': 'ویندوز',
				'antivirus': 'انتی ویروس',
				'protection': 'محصولات محافظتی',
				'games': 'گیم',
				'windows-software': 'نرم‌افزارهای جانبی ویندوز',
				'editing': 'نرم‌افزارهای تدوین',
				'music': 'نرم‌افزارهای آهنگسازی',
				'engineering': 'نرم‌افزارهای مهندسی'
			};

			// Open modal
			if (trigger) {
				trigger.addEventListener('click', function() {
					modal.style.display = 'flex';
					document.body.style.overflow = 'hidden';
				});
			}

			// Close modal
			function closeModal() {
				modal.style.display = 'none';
				document.body.style.overflow = '';
			}

			closeBtn.addEventListener('click', closeModal);
			overlay.addEventListener('click', closeModal);

			// Calculate total price
			function calculateTotal() {
				let total = 0;
				checkboxes.forEach(checkbox => {
					if (checkbox.checked) {
						total += parseInt(checkbox.dataset.price);
					}
				});
				return total;
			}

			// Group services by category
			function groupByCategory(services) {
				const grouped = {};
				services.forEach(service => {
					const category = service.category;
					if (!grouped[category]) {
						grouped[category] = [];
					}
					grouped[category].push(service);
				});
				return grouped;
			}

			// Update help text with category breakdown
			function updateHelpText() {
				const selected = [];
				checkboxes.forEach(checkbox => {
					if (checkbox.checked) {
						selected.push({
							category: checkbox.dataset.category,
							name: checkbox.parentElement.querySelector('.service-item-name').textContent,
							price: parseInt(checkbox.dataset.price)
						});
					}
				});

				const helpText = modal.querySelector('.service-modal-help');
				
				if (selected.length > 0) {
					const grouped = groupByCategory(selected);
					const total = calculateTotal();
					const formattedTotal = total.toLocaleString('fa-IR');
					
					let text = '';
					Object.keys(grouped).forEach(category => {
						const categoryName = categoryNames[category] || category;
						const count = grouped[category].length;
						text += `${categoryName} - ${count} مورد انتخاب شده\n`;
					});
					text += `\nمجموع: ${formattedTotal} تومان`;
					
					helpText.style.whiteSpace = 'pre-line';
					helpText.textContent = text;
				} else {
					helpText.style.whiteSpace = 'normal';
					helpText.textContent = 'تاکنون هیچ سرویسی از جمله ویندوز، نرم‌افزار و... به سبد خرید خود اضافه نکرده اید.';
				}
			}

			// Listen to checkbox changes
			checkboxes.forEach(checkbox => {
				checkbox.addEventListener('change', updateHelpText);
			});

			// Save and close
			saveBtn.addEventListener('click', function() {
				const selected = [];
				checkboxes.forEach(checkbox => {
					if (checkbox.checked) {
						selected.push({
							value: checkbox.value,
							name: checkbox.parentElement.querySelector('.service-item-name').textContent,
							price: parseInt(checkbox.dataset.price),
							category: checkbox.dataset.category
						});
					}
				});

				// Store in localStorage
				localStorage.setItem('selectedServices', JSON.stringify(selected));
				
				// Update main box
				updateMainBox(selected);
				
				closeModal();
			});

			// Update main service selection box
			function updateMainBox(services) {
				const mainBox = document.querySelector('.service-selection-container');
				if (!mainBox) return;

				const statusTitle = mainBox.querySelector('.service-status-title');
				const statusDesc = mainBox.querySelector('.service-status-desc');

				if (services.length > 0) {
					const grouped = groupByCategory(services);
					const total = services.reduce((sum, s) => sum + s.price, 0);
					const formattedTotal = total.toLocaleString('fa-IR');
					
					let desc = '';
					Object.keys(grouped).forEach((category, index) => {
						const categoryName = categoryNames[category] || category;
						const count = grouped[category].length;
						if (index > 0) desc += ' • ';
						desc += `${categoryName}: ${count} مورد`;
					});
					
					statusTitle.textContent = `${services.length} سرویس انتخاب شده`;
					statusDesc.textContent = `${desc} - مجموع: ${formattedTotal} تومان`;
				} else {
					statusTitle.textContent = 'بدون گزینه انتخاب شده';
					statusDesc.textContent = 'تاکنون هیچ سرویسی از جمله ویندوز، نرم‌افزار و... به سبد خرید خود اضافه نکرده اید.';
				}
			}

			// Load saved selections on page load
			const savedServices = localStorage.getItem('selectedServices');
			if (savedServices) {
				const services = JSON.parse(savedServices);
				services.forEach(service => {
					const checkbox = modal.querySelector(`input[value="${service.value}"]`);
					if (checkbox) {
						checkbox.checked = true;
					}
				});
				updateHelpText();
				updateMainBox(services);
			}

			// Accordion functionality
			categoryHeaders.forEach(header => {
				header.addEventListener('click', function() {
					const category = this.parentElement;
					const isActive = category.classList.contains('active');
					
					// Close all categories
					modal.querySelectorAll('.service-category').forEach(cat => {
						cat.classList.remove('active');
					});

					// Open clicked category if it wasn't active
					if (!isActive) {
						category.classList.add('active');
					}
				});
			});

			// ESC key to close
			document.addEventListener('keydown', function(e) {
				if (e.key === 'Escape' && modal.style.display === 'flex') {
					closeModal();
				}
			});

			// Listen for product added to cart event to clear selections
			$(document.body).on('added_to_cart', function() {
				// Uncheck all checkboxes
				checkboxes.forEach(checkbox => {
					checkbox.checked = false;
				});
				updateHelpText();
			});
		});
	</script>
	<?php
}

// Add modal to footer
add_action( 'wp_footer', 'hello_elementor_service_modal' );
