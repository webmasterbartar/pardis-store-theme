<?php
/**
 * Service Selection Modal – Windows & Software add-ons.
 *
 * @package HelloElementor
 */

function hello_elementor_service_modal() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	?>
	<div id="service-modal" class="service-modal" style="display: none;" aria-hidden="true">
		<div class="service-modal-overlay"></div>
		<div class="service-modal-container" role="dialog" aria-modal="true" aria-labelledby="service-modal-title">
			<div class="service-modal-header">
				<h2 id="service-modal-title" class="service-modal-title"><?php esc_html_e( 'انتخاب افزونه‌ها', 'hello-elementor' ); ?></h2>
				<button type="button" class="service-modal-close" aria-label="<?php esc_attr_e( 'بستن', 'hello-elementor' ); ?>">
					<span class="material-symbols-outlined" aria-hidden="true">close</span>
				</button>
			</div>

			<div class="service-modal-body">
				<!-- Windows -->
				<div class="service-category" data-category="windows">
					<button type="button" class="service-category-header">
						<span class="service-category-arrow" aria-hidden="true">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
						<span class="service-category-title"><?php esc_html_e( 'ویندوز', 'hello-elementor' ); ?></span>
						<span class="service-category-icon-wrap">
							<span class="material-symbols-outlined">apps</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-crack-pro" data-price="598000" data-category="windows">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'ویندوز کرکی پرو', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 598000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-home" data-price="1980000" data-category="windows">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'ویندوز اورجینال هوم', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 1980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-pro" data-price="2980000" data-category="windows">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'ویندوز اورجینال پرو', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 2980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-enterprise" data-price="3980000" data-category="windows">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'ویندوز اورجینال اینترپرایز', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 3980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-home-flash" data-price="2980000" data-category="windows">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'ویندوز اورجینال هوم + فلش', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 2980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-pro-flash" data-price="3980000" data-category="windows">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'ویندوز اورجینال پرو + فلش', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 3980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="windows-original-enterprise-flash" data-price="4980000" data-category="windows">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'ویندوز اورجینال اینترپرایز + فلش', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 4980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
					</div>
				</div>

				<!-- Antivirus -->
				<div class="service-category" data-category="antivirus">
					<button type="button" class="service-category-header">
						<span class="service-category-arrow" aria-hidden="true">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
						<span class="service-category-title"><?php esc_html_e( 'آنتی ویروس', 'hello-elementor' ); ?></span>
						<span class="service-category-icon-wrap">
							<span class="material-symbols-outlined">shield</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="antivirus-original-2user" data-price="498000" data-category="antivirus">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'آنتی ویروس اورجینال ۲ کاربره', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 498000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
								<span class="service-item-note"><?php esc_html_e( 'برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="antivirus-mcafee" data-price="2980000" data-category="antivirus">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'آنتی ویروس مکافی', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 2980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
								<span class="service-item-note"><?php esc_html_e( 'برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.', 'hello-elementor' ); ?></span>
							</span>
						</label>
					</div>
				</div>

				<!-- Protection -->
				<div class="service-category" data-category="protection">
					<button type="button" class="service-category-header">
						<span class="service-category-arrow" aria-hidden="true">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
						<span class="service-category-title"><?php esc_html_e( 'محصولات محافظتی', 'hello-elementor' ); ?></span>
						<span class="service-category-icon-wrap">
							<span class="material-symbols-outlined">health_and_safety</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="screen-protector-15-6" data-price="698000" data-category="protection">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'محافظ صفحه نمایش ۱۵.۶ اینچی', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 698000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="label-farsi-leather-black" data-price="30000" data-category="protection">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'لیبل فارسی چرمی رنگ مشکی', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 30000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="label-farsi-glass" data-price="40000" data-category="protection">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'لیبل فارسی شیشه‌ای', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 40000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="screen-cleaner-spray" data-price="185000" data-category="protection">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'اسپری پاک کننده صفحه نمایش', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 185000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="adapter-3to2-original" data-price="189000" data-category="protection">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'تبدیل ۳ به ۲ اورجینال', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 189000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
					</div>
				</div>

				<!-- Windows side software -->
				<div class="service-category" data-category="windows-software">
					<button type="button" class="service-category-header">
						<span class="service-category-arrow" aria-hidden="true">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
						<span class="service-category-title"><?php esc_html_e( 'نرم‌افزارهای جانبی ویندوز', 'hello-elementor' ); ?></span>
						<span class="service-category-icon-wrap">
							<span class="material-symbols-outlined">download</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="software-office-suite" data-price="398000" data-category="windows-software">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'نصب مجموعه آفیس (ورد، اکسل، پاورپوینت، ...)', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 398000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
								<span class="service-item-note"><?php esc_html_e( 'برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="software-essential-pack" data-price="269000" data-category="windows-software">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'نصب تلگرام، موزیلا (فایرفاکس)، Any Desk، دانلود منیجر، KM Player، Winrar، گوگل کروم', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 269000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
								<span class="service-item-note"><?php esc_html_e( 'برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.', 'hello-elementor' ); ?></span>
							</span>
						</label>
					</div>
				</div>

				<!-- Games -->
				<div class="service-category is-disabled" data-category="games">
					<button type="button" class="service-category-header" disabled aria-disabled="true">
						<span class="service-category-arrow" aria-hidden="true">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
						<span class="service-category-title"><?php esc_html_e( 'گیم', 'hello-elementor' ); ?></span>
						<span class="service-category-icon-wrap">
							<span class="material-symbols-outlined">sports_esports</span>
						</span>
					</button>
					<div class="service-category-content">
						<div class="service-warning">
							<span class="material-symbols-outlined" aria-hidden="true">info</span>
							<p><?php esc_html_e( 'این بخش به‌زودی فعال می‌شود.', 'hello-elementor' ); ?></p>
						</div>
					</div>
				</div>

				<!-- Editing -->
				<div class="service-category" data-category="editing">
					<button type="button" class="service-category-header">
						<span class="service-category-arrow" aria-hidden="true">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
						<span class="service-category-title"><?php esc_html_e( 'نرم‌افزارهای تدوین', 'hello-elementor' ); ?></span>
						<span class="service-category-icon-wrap">
							<span class="material-symbols-outlined">videocam</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="editing-pack-1" data-price="699000" data-category="editing">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'پک تدوین ۱: نصب نرم افزارهای پریمیر - بلندر - افتر افکت', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 699000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="editing-pack-2" data-price="699000" data-category="editing">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'پک تدوین ۲: نصب نرم افزارهای داوینچی - ایلاستریتور - فتوشاپ', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 699000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="editing-pack-3" data-price="699000" data-category="editing">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'پک تدوین ۳: نصب نرم افزارهای ایندیزاین - ایکس دی - ایلاستریتور', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 699000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
							</span>
						</label>
					</div>
				</div>

				<!-- Music -->
				<div class="service-category" data-category="music">
					<button type="button" class="service-category-header">
						<span class="service-category-arrow" aria-hidden="true">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
						<span class="service-category-title"><?php esc_html_e( 'نرم‌افزارهای آهنگسازی', 'hello-elementor' ); ?></span>
						<span class="service-category-icon-wrap">
							<span class="material-symbols-outlined">music_note</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="music-production-pack" data-price="1498000" data-category="music">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'پک نرم افزار آهنگسازی: FL studio + cubase + adobe audition + studio one + magix music maker', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 1498000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
								<span class="service-item-note"><?php esc_html_e( 'برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.', 'hello-elementor' ); ?></span>
							</span>
						</label>
					</div>
				</div>

				<!-- Engineering -->
				<div class="service-category" data-category="engineering">
					<button type="button" class="service-category-header">
						<span class="service-category-arrow" aria-hidden="true">
							<span class="material-symbols-outlined">expand_more</span>
						</span>
						<span class="service-category-title"><?php esc_html_e( 'نرم‌افزارهای مهندسی', 'hello-elementor' ); ?></span>
						<span class="service-category-icon-wrap">
							<span class="material-symbols-outlined">design_services</span>
						</span>
					</button>
					<div class="service-category-content">
						<label class="service-item">
							<input type="checkbox" name="service[]" value="engineering-bundle-1" data-price="1980000" data-category="engineering">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'باندل ۱: لومیون + انسیس + آباکوس + سالید ورکس', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 1980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
								<span class="service-item-note"><?php esc_html_e( 'برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="engineering-bundle-2" data-price="1980000" data-category="engineering">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'باندل ۲: کتیا + متلب + وی ری + اتوکد', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 1980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
								<span class="service-item-note"><?php esc_html_e( 'برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.', 'hello-elementor' ); ?></span>
							</span>
						</label>
						<label class="service-item">
							<input type="checkbox" name="service[]" value="engineering-bundle-3" data-price="1980000" data-category="engineering">
							<span class="service-item-body">
								<span class="service-item-name"><?php esc_html_e( 'باندل ۳: اسکچاپ + رویت + اتوکد', 'hello-elementor' ); ?></span>
								<span class="service-item-price"><?php echo esc_html( number_format_i18n( 1980000 ) ); ?> <?php esc_html_e( 'تومان', 'hello-elementor' ); ?></span>
								<span class="service-item-note"><?php esc_html_e( 'برای نصب این گزینه، خرید ویندوز الزامی می‌باشد.', 'hello-elementor' ); ?></span>
							</span>
						</label>
					</div>
				</div>
			</div>

			<div class="service-modal-footer">
				<div class="service-modal-status">
					<div class="service-modal-status-title"><?php esc_html_e( 'بدون گزینه انتخاب شده', 'hello-elementor' ); ?></div>
					<p class="service-modal-status-desc"><?php esc_html_e( 'تاکنون هیچ سرویسی از جمله ویندوز، نرم‌افزار و... به سبد خرید خود اضافه نکرده اید.', 'hello-elementor' ); ?></p>
				</div>
				<button type="button" class="service-modal-save">
					<?php esc_html_e( 'ذخیره و بستن', 'hello-elementor' ); ?>
				</button>
			</div>
		</div>
	</div>

	<style>
		.service-modal {
			--svc-primary: #13369d;
			--svc-primary-soft: #eff6ff;
			--svc-primary-border: #bfdbfe;
			--svc-surface: #ffffff;
			--svc-panel: #eef2fb;
			--svc-text: #1a1a1a;
			--svc-muted: #64748b;
			--svc-line: #e8edf5;
			position: fixed;
			inset: 0;
			z-index: 99999;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 16px;
		}

		.service-modal-overlay {
			position: absolute;
			inset: 0;
			background: rgb(15 23 42 / 0.55);
			backdrop-filter: blur(4px);
		}

		.service-modal-container {
			position: relative;
			display: flex;
			flex-direction: column;
			width: 100%;
			max-width: 448px;
			max-height: min(94vh, 820px);
			background: var(--svc-surface);
			border-radius: 10px;
			overflow: hidden;
			box-shadow: 0 24px 60px rgb(15 23 42 / 0.22);
			animation: serviceModalIn 0.28s ease-out;
		}

		@keyframes serviceModalIn {
			from { opacity: 0; transform: translateY(12px) scale(0.98); }
			to { opacity: 1; transform: translateY(0) scale(1); }
		}

		.service-modal-header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 18px 20px;
			background: #f8fafc;
			border-bottom: 1px solid var(--svc-line);
		}

		.service-modal-title {
			margin: 0;
			font-size: 1.05rem;
			font-weight: 700;
			color: var(--svc-text);
		}

		.service-modal-close {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			padding: 4px;
			border: none;
			background: none;
			color: #94a3b8;
			cursor: pointer;
		}

		.service-modal-close:hover { color: var(--svc-text); }
		.service-modal-close .material-symbols-outlined { font-size: 22px; }

		.service-modal-body {
			flex: 1;
			overflow-y: auto;
			padding: 12px;
			background: var(--svc-panel);
			-ms-overflow-style: none;
			scrollbar-width: none;
		}

		.service-modal-body::-webkit-scrollbar { display: none; }

		.service-category {
			margin-bottom: 8px;
			background: var(--svc-surface);
			border: 1px solid var(--svc-primary-border);
			border-radius: 8px;
			overflow: hidden;
		}

		.service-category:last-child { margin-bottom: 0; }

		.service-category.is-disabled {
			opacity: 0.72;
			pointer-events: none;
		}

		.service-category-header {
			display: flex;
			align-items: center;
			gap: 8px;
			width: 100%;
			padding: 10px 12px;
			border: none;
			background: var(--svc-surface);
			cursor: pointer;
			direction: ltr;
			text-align: right;
			transition: background-color 0.2s ease, color 0.2s ease;
		}

		.service-category-header:hover {
			background: #f1f5fd;
		}

		.service-category-icon-wrap {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			width: 34px;
			height: 34px;
			border-radius: 6px;
			background: var(--svc-primary-soft);
			color: var(--svc-primary);
		}

		.service-category-icon-wrap .material-symbols-outlined { font-size: 20px; }

		.service-category-title {
			flex: 1;
			min-width: 0;
			font-size: 0.86rem;
			font-weight: 600;
			color: var(--svc-text);
			direction: rtl;
			text-align: right;
		}

		.service-category-arrow {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			color: #94a3b8;
			transition: transform 0.25s ease, color 0.2s ease;
		}

		.service-category-arrow .material-symbols-outlined { font-size: 20px; }

		.service-category.active {
			border-color: #93c5fd;
			box-shadow: 0 0 0 1px rgb(19 54 157 / 0.06);
		}

		.service-category.active .service-category-header {
			background: var(--svc-primary-soft);
		}

		.service-category.active .service-category-title { color: var(--svc-primary); }
		.service-category.active .service-category-arrow { color: var(--svc-primary); transform: rotate(180deg); }

		.service-category-content { display: none; background: var(--svc-surface); }
		.service-category.active .service-category-content { display: block; }

		.service-warning {
			display: flex;
			align-items: flex-start;
			gap: 10px;
			margin: 12px 14px 0;
			padding: 10px 12px;
			background: #fffbeb;
			border: 1px solid #fde68a;
			border-radius: 6px;
		}

		.service-warning .material-symbols-outlined {
			font-size: 18px;
			color: #d97706;
			flex-shrink: 0;
		}

		.service-warning p {
			margin: 0;
			font-size: 0.78rem;
			line-height: 1.6;
			color: #92400e;
		}

		.service-item {
			display: grid;
			grid-template-columns: auto minmax(0, 1fr) auto;
			grid-template-areas:
				"checkbox name price"
				"note note note";
			align-items: center;
			gap: 6px 10px;
			padding: 10px 12px;
			border-top: 1px solid var(--svc-line);
			cursor: pointer;
			transition: background-color 0.2s ease;
		}

		.service-item:first-of-type { border-top: none; }

		.service-item:hover {
			background: #f1f5fd;
		}

		.service-modal label.service-item:hover,
		.service-modal label.service-item:hover .service-item-name {
			color: var(--svc-text);
		}

		.service-item:hover .service-item-price {
			color: var(--svc-primary);
		}

		.service-item input[type="checkbox"] {
			grid-area: checkbox;
			appearance: none;
			-webkit-appearance: none;
			flex-shrink: 0;
			width: 20px;
			height: 20px;
			margin: 0;
			border: 2px solid #cbd5e1;
			border-radius: 4px;
			background: #fff;
			cursor: pointer;
			transition: background-color 0.2s ease, border-color 0.2s ease;
		}

		.service-item input[type="checkbox"]:checked {
			border-color: var(--svc-primary);
			background: var(--svc-primary);
			background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3E%3Cpath d='M6.2 11.2 3.4 8.4l1-1 1.8 1.8 4-4 1 1z'/%3E%3C/svg%3E");
			background-repeat: no-repeat;
			background-position: center;
			background-size: 14px;
		}

		.service-item-body {
			display: contents;
		}

		.service-item-name {
			grid-area: name;
			font-size: 0.82rem;
			line-height: 1.45;
			color: var(--svc-text);
			text-align: right;
		}

		.service-item-price {
			grid-area: price;
			margin: 0;
			font-size: 0.78rem;
			font-weight: 600;
			color: var(--svc-primary);
			white-space: nowrap;
			text-align: left;
		}

		.service-item-note {
			grid-area: note;
			display: inline-block;
			justify-self: start;
			margin-top: 2px;
			padding: 0.3rem 0.5rem;
			font-size: 0.68rem;
			line-height: 1.5;
			color: #92400e;
			background: #fff7ed;
			border: 1px solid #fed7aa;
			border-radius: 6px;
		}

		.service-modal-footer {
			display: flex;
			flex-direction: column;
			gap: 12px;
			padding: 14px 16px 16px;
			background: var(--svc-surface);
			border-top: 1px solid var(--svc-line);
		}

		.service-modal-status {
			padding: 12px 14px;
			background: var(--svc-surface);
			border: 1px solid var(--svc-line);
			border-radius: 8px;
			text-align: center;
		}

		.service-modal-status-title {
			font-size: 0.88rem;
			font-weight: 600;
			color: var(--svc-text);
		}

		.service-modal-status-desc {
			margin: 6px 0 0;
			font-size: 0.76rem;
			line-height: 1.65;
			color: var(--svc-muted);
		}

		.service-modal-save {
			width: 100%;
			min-height: 48px;
			padding: 12px 16px;
			border: none;
			border-radius: 8px;
			background: var(--svc-primary);
			color: #fff;
			font-size: 0.95rem;
			font-weight: 700;
			cursor: pointer;
			transition: background-color 0.2s ease;
		}

		.service-modal-save:hover { background: #0f2a7a; }

		@media (max-width: 480px) {
			.service-modal { padding: 0; }
			.service-modal-container {
				max-width: 100%;
				max-height: 100vh;
				height: 100vh;
				border-radius: 0;
			}
		}
	</style>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const modal = document.getElementById('service-modal');
			if (!modal) return;

			const overlay = modal.querySelector('.service-modal-overlay');
			const closeBtn = modal.querySelector('.service-modal-close');
			const saveBtn = modal.querySelector('.service-modal-save');
			const trigger = document.getElementById('service-selection-trigger');
			const categoryHeaders = modal.querySelectorAll('.service-category-header:not([disabled])');
			const checkboxes = modal.querySelectorAll('input[type="checkbox"]');
			const statusTitle = modal.querySelector('.service-modal-status-title');
			const statusDesc = modal.querySelector('.service-modal-status-desc');

			const categoryNames = {
				windows: 'ویندوز',
				antivirus: 'آنتی ویروس',
				protection: 'محصولات محافظتی',
				games: 'گیم',
				'windows-software': 'نرم‌افزارهای جانبی ویندوز',
				editing: 'نرم‌افزارهای تدوین',
				music: 'نرم‌افزارهای آهنگسازی',
				engineering: 'نرم‌افزارهای مهندسی'
			};

			const emptyTitle = <?php echo wp_json_encode( __( 'بدون گزینه انتخاب شده', 'hello-elementor' ) ); ?>;
			const emptyDesc = <?php echo wp_json_encode( __( 'تاکنون هیچ سرویسی از جمله ویندوز، نرم‌افزار و... به سبد خرید خود اضافه نکرده اید.', 'hello-elementor' ) ); ?>;

			function openModal() {
				modal.style.display = 'flex';
				modal.setAttribute('aria-hidden', 'false');
				document.body.style.overflow = 'hidden';
			}

			function closeModal() {
				modal.style.display = 'none';
				modal.setAttribute('aria-hidden', 'true');
				document.body.style.overflow = '';
			}

			if (trigger) {
				trigger.addEventListener('click', openModal);
			}

			closeBtn.addEventListener('click', closeModal);
			overlay.addEventListener('click', closeModal);

			function getSelectedServices() {
				const selected = [];
				checkboxes.forEach(function (checkbox) {
					if (!checkbox.checked) return;
					selected.push({
						value: checkbox.value,
						name: checkbox.parentElement.querySelector('.service-item-name').textContent.trim(),
						price: parseInt(checkbox.dataset.price, 10) || 0,
						category: checkbox.dataset.category
					});
				});
				return selected;
			}

			function groupByCategory(services) {
				const grouped = {};
				services.forEach(function (service) {
					if (!grouped[service.category]) grouped[service.category] = [];
					grouped[service.category].push(service);
				});
				return grouped;
			}

			function updateStatusBox(services) {
				if (!statusTitle || !statusDesc) return;

				if (!services.length) {
					statusTitle.textContent = emptyTitle;
					statusDesc.textContent = emptyDesc;
					return;
				}

				const grouped = groupByCategory(services);
				const total = services.reduce(function (sum, item) { return sum + item.price; }, 0);
				let desc = '';

				Object.keys(grouped).forEach(function (category, index) {
					const categoryName = categoryNames[category] || category;
					if (index > 0) desc += ' • ';
					desc += categoryName + ': ' + grouped[category].length + ' مورد';
				});

				statusTitle.textContent = services.length + ' سرویس انتخاب شده';
				statusDesc.textContent = desc + ' — مجموع: ' + total.toLocaleString('fa-IR') + ' تومان';
			}

			function updateMainBox(services) {
				const mainBox = document.querySelector('.service-selection-container');
				if (!mainBox) return;

				const mainTitle = mainBox.querySelector('.service-status-title');
				const mainDesc = mainBox.querySelector('.service-status-desc');
				if (!mainTitle || !mainDesc) return;

				if (!services.length) {
					mainTitle.textContent = emptyTitle;
					mainDesc.textContent = emptyDesc;
					return;
				}

				const grouped = groupByCategory(services);
				const total = services.reduce(function (sum, item) { return sum + item.price; }, 0);
				let desc = '';

				Object.keys(grouped).forEach(function (category, index) {
					const categoryName = categoryNames[category] || category;
					if (index > 0) desc += ' • ';
					desc += categoryName + ': ' + grouped[category].length + ' مورد';
				});

				mainTitle.textContent = services.length + ' سرویس انتخاب شده';
				mainDesc.textContent = desc + ' — مجموع: ' + total.toLocaleString('fa-IR') + ' تومان';
			}

			function refreshUI() {
				const services = getSelectedServices();
				updateStatusBox(services);
				updateMainBox(services);
			}

			checkboxes.forEach(function (checkbox) {
				checkbox.addEventListener('change', refreshUI);
			});

			saveBtn.addEventListener('click', function () {
				const selected = getSelectedServices();
				localStorage.setItem('selectedServices', JSON.stringify(selected));
				updateMainBox(selected);
				closeModal();
			});

			const savedServices = localStorage.getItem('selectedServices');
			if (savedServices) {
				try {
					const services = JSON.parse(savedServices);
					services.forEach(function (service) {
						const checkbox = modal.querySelector('input[value="' + service.value + '"]');
						if (checkbox) checkbox.checked = true;
					});
					refreshUI();
				} catch (e) {}
			}

			categoryHeaders.forEach(function (header) {
				header.addEventListener('click', function () {
					const category = this.parentElement;
					const isActive = category.classList.contains('active');
					modal.querySelectorAll('.service-category').forEach(function (cat) {
						cat.classList.remove('active');
					});
					if (!isActive) category.classList.add('active');
				});
			});

			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && modal.style.display === 'flex') closeModal();
			});

			if (typeof jQuery !== 'undefined') {
				jQuery(document.body).on('added_to_cart', function () {
					checkboxes.forEach(function (checkbox) { checkbox.checked = false; });
					localStorage.removeItem('selectedServices');
					refreshUI();
				});
			}
		});
	</script>
	<?php
}

add_action( 'wp_footer', 'hello_elementor_service_modal' );
