## 2025-12-01 12:47:47
- tightened spacing across title, rating, meta, and description blocks to better match the provided single-product design
- added list spacing rules and font-feature fallback for material icons to keep typography compact and compatible
- forced Material Symbols font-family/weight to resolve icons showing as text when other global font rules override it
- hooked brand attribute output (supports `pa_brand` or `brand` taxonomies) into the single-product meta stack right under categories
- محدود کردن نمایش اولیه برچسب‌ها به دو مورد، پیاده‌سازی مربع سه نقطه با تولتیپ سفارشی و امکان نمایش همه برچسب‌ها با کلیک
- بازطراحی منطق/استایل برچسب‌ها تا پس از کلیک بدون به‌هم‌ریختن چینش، همه‌ی برچسب‌ها نمایش داده شوند و مربع سه‌نقطه‌ای حالا نقش باز/بستن را برعهده بگیرد
- یکنواخت‌سازی فاصله‌ی بین لیبل و مقدار و کاهش سایز نوشته‌ی مقدار (برند/برچسب‌ها) برای خوانایی بیشتر
- افزایش line-height لیست توضیح کوتاه محصول برای هم‌خوانی با طرح

**Components:** `assets/css/woocommerce-single-product.css`, `assets/js/woocommerce-single-product.js`, `functions.php`

