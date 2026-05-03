# راهنمای صفحه تک محصول WooCommerce

این پوشه شامل تمپلیت‌های سفارشی برای صفحه تک محصول WooCommerce است.

## ساختار فایل‌ها

### `single-product.php`
این فایل تمپلیت اصلی صفحه تک محصول است که شامل:
- ساختار کلی صفحه
- نمایش تصاویر محصول (با استفاده از hook های WooCommerce)
- نمایش اطلاعات محصول (عنوان، قیمت، رتبه‌بندی، توضیحات)
- فرم افزودن به سبد خرید
- تب‌های محصول (توضیحات، ویژگی‌ها، نظرات)
- محصولات مرتبط

## استایل‌های CSS

فایل CSS در مسیر زیر قرار دارد:
```
assets/css/woocommerce-single-product.css
```

این فایل شامل استایل‌های سفارشی برای:
- چیدمان صفحه محصول (Grid Layout)
- استایل گالری تصاویر
- استایل اطلاعات محصول
- استایل فرم افزودن به سبد خرید
- استایل تب‌های محصول
- طراحی واکنش‌گرا (Responsive)

## فایل JavaScript

فایل JavaScript در مسیر زیر قرار دارد:
```
assets/js/woocommerce-single-product.js
```

قابلیت‌های اضافه شده:
- Lightbox برای نمایش تصاویر محصول
- دکمه‌های افزایش/کاهش تعداد
- بهبود نمایش Variation ها
- انیمیشن‌های تعاملی

## نحوه استفاده

تمپلیت‌ها به صورت خودکار توسط WooCommerce استفاده می‌شوند. فقط کافی است فایل‌ها را در پوشه قالب قرار دهید.

## سفارشی‌سازی بیشتر

برای سفارشی‌سازی بیشتر می‌توانید:
1. فایل `single-product.php` را ویرایش کنید
2. استایل‌های CSS را در `woocommerce-single-product.css` تغییر دهید
3. قابلیت‌های JavaScript را در `woocommerce-single-product.js` اضافه کنید

## Hook های WooCommerce استفاده شده

- `woocommerce_before_main_content` - قبل از محتوای اصلی
- `woocommerce_before_single_product_summary` - قبل از خلاصه محصول (تصاویر)
- `woocommerce_single_product_summary` - خلاصه محصول (اطلاعات، قیمت، دکمه افزودن)
- `woocommerce_after_single_product_summary` - بعد از خلاصه محصول (تب‌ها، محصولات مرتبط)
- `woocommerce_after_main_content` - بعد از محتوای اصلی

