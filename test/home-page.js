/**
 * Front page (test/home) carousels behavior.
 */
document.addEventListener('DOMContentLoaded', function () {
    var isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
    // کاروسل دسته‌بندی: فلش‌ها و کشیدن با موس
    var categoriesScroll = document.querySelector('.categories-scroll');
    var categoryPrev = document.getElementById('categoryPrev');
    var categoryNext = document.getElementById('categoryNext');

    if (categoriesScroll && categoryPrev && categoryNext) {
        var itemWidth = document.querySelector('.category-item');
        var scrollAmount = itemWidth ? itemWidth.offsetWidth + 16 : 200;

        function smoothScrollTo(from, to) {
            var duration = 350;
            var startTime = null;
            function easeOutCubic(t) { return 1 - Math.pow(1 - t, 3); }
            function animate(time) {
                if (!startTime) startTime = time;
                var progress = Math.min((time - startTime) / duration, 1);
                categoriesScroll.scrollLeft = from + (to - from) * easeOutCubic(progress);
                if (progress < 1) requestAnimationFrame(animate);
            }
            requestAnimationFrame(animate);
        }

        function doPrev() {
            var start = categoriesScroll.scrollLeft;
            var target = Math.min(start + scrollAmount, categoriesScroll.scrollWidth - categoriesScroll.clientWidth);
            smoothScrollTo(start, target);
        }
        function doNext() {
            var start = categoriesScroll.scrollLeft;
            var target = Math.max(start - scrollAmount, 0);
            smoothScrollTo(start, target);
        }
        categoryPrev.addEventListener('click', doPrev);
        categoryNext.addEventListener('click', doNext);
        // روی موبایل هم با لمس فلش‌ها کار کند
        categoryPrev.addEventListener('touchend', function (e) {
            e.preventDefault();
            doPrev();
        }, { passive: false });
        categoryNext.addEventListener('touchend', function (e) {
            e.preventDefault();
            doNext();
        }, { passive: false });
    }

    // کشیدن با موس/لمس و اسنپ دونه‌دونه
    if (categoriesScroll && !isTouchDevice) {
        var isDown = false;
        var startX;
        var scrollStart;
        var categoryItems = document.querySelectorAll('.category-item');

        function snapToNearest() {
            var start = categoriesScroll.scrollLeft;
            var nearest = 0;
            var minDist = Infinity;
            for (var i = 0; i < categoryItems.length; i++) {
                var itemLeft = categoryItems[i].offsetLeft;
                var d = Math.abs(start - itemLeft);
                if (d < minDist) {
                    minDist = d;
                    nearest = i;
                }
            }
            var target = categoryItems[nearest].offsetLeft;
            if (Math.abs(target - start) < 2) return;
            var duration = 350;
            var startTime = null;
            function easeOutCubic(t) {
                return 1 - Math.pow(1 - t, 3);
            }
            function animate(time) {
                if (!startTime) startTime = time;
                var elapsed = time - startTime;
                var progress = Math.min(elapsed / duration, 1);
                categoriesScroll.scrollLeft = start + (target - start) * easeOutCubic(progress);
                if (progress < 1) requestAnimationFrame(animate);
            }
            requestAnimationFrame(animate);
        }

        categoriesScroll.addEventListener('mousedown', function (e) {
            isDown = true;
            startX = e.pageX;
            scrollStart = categoriesScroll.scrollLeft;
        });

        categoriesScroll.addEventListener('mouseleave', function () {
            if (isDown) {
                isDown = false;
                snapToNearest();
            }
        });

        categoriesScroll.addEventListener('mouseup', function () {
            if (isDown) {
                isDown = false;
                snapToNearest();
            }
        });

        categoriesScroll.addEventListener('mousemove', function (e) {
            if (!isDown) return;
            e.preventDefault();
            var x = e.pageX - startX;
            categoriesScroll.scrollLeft = scrollStart - x;
        });
    }

    // همان منطق اسلاید (کشیدن + اسنپ) برای کاروسل محصولات - دونه‌دونه کارت کامل با انیمیشن
    document.querySelectorAll('.carousel-track-wrap').forEach(function (wrap) {
        var items = wrap.firstElementChild ? Array.from(wrap.firstElementChild.children) : [];
        if (items.length === 0) return;
        var isBrandsMarquee = !!wrap.querySelector('.brands-slider');

        var isDown = false;
        var isTouch = false;
        var startX;
        var scrollStart;

        function snapToNearest() {
            var start = wrap.scrollLeft;
            var wrapRect = wrap.getBoundingClientRect();
            var isRtl = getComputedStyle(wrap).direction === 'rtl';
            var nearest = 0;
            var minDist = Infinity;
            for (var i = 0; i < items.length; i++) {
                var itemRect = items[i].getBoundingClientRect();
                var offset = isRtl ? (itemRect.right - wrapRect.right) : (itemRect.left - wrapRect.left);
                var d = Math.abs(offset);
                if (d < minDist) {
                    minDist = d;
                    nearest = i;
                }
            }
            var itemRect = items[nearest].getBoundingClientRect();
            var wr = wrap.getBoundingClientRect();
            var target = isRtl ? start + (itemRect.right - wr.right) : start + (itemRect.left - wr.left);
            if (Math.abs(target - start) < 2) return;
            var duration = 450;
            var startTime = null;
            function easeOutQuart(t) { return 1 - Math.pow(1 - t, 4); }
            function animate(time) {
                if (!startTime) startTime = time;
                var progress = Math.min((time - startTime) / duration, 1);
                wrap.scrollLeft = start + (target - start) * easeOutQuart(progress);
                if (progress < 1) requestAnimationFrame(animate);
            }
            requestAnimationFrame(animate);
        }

        if (!isTouchDevice) {
            wrap.addEventListener('mousedown', function (e) {
                isDown = true;
                isTouch = false;
                startX = e.pageX;
                scrollStart = wrap.scrollLeft;
            });
            wrap.addEventListener('mouseleave', function () {
                if (isDown) { isDown = false; if (!isBrandsMarquee) snapToNearest(); }
            });
            wrap.addEventListener('mouseup', function () {
                if (isDown) { isDown = false; if (!isBrandsMarquee) snapToNearest(); }
            });
            wrap.addEventListener('mousemove', function (e) {
                if (!isDown) return;
                e.preventDefault();
                wrap.scrollLeft = scrollStart - (e.pageX - startX);
            });
        }

        // حرکت پیوسته (مثل زیرنویس) برای اسلایدر برندها – بدون مکث و بی‌نهایت
        var brandsTrack = wrap.querySelector('.brands-slider');
        if (brandsTrack && items.length > 1 && !wrap.dataset.brandsMarqueeInit) {
            wrap.dataset.brandsMarqueeInit = '1';

            // جلوگیری از اسنپ/اسکرول نرمِ عمومی برای این سکشن (حرکت پیوسته)
            wrap.style.scrollSnapType = 'none';
            wrap.style.scrollBehavior = 'auto';

            // دو برابر کردن آیتم‌ها برای لوپ بی‌نهایت
            var originalItems = Array.from(brandsTrack.children);
            var originalWidth = brandsTrack.scrollWidth; // عرض محتوای اولیه
            originalItems.forEach(function (node) {
                brandsTrack.appendChild(node.cloneNode(true));
            });

            // حرکت پیوسته با transform تا مستقل از رفتار scrollLeft در RTL باشد
            var speed = 0.6; // هرچه بزرگ‌تر، سریع‌تر
            var offset = 0;
            var isRtl = getComputedStyle(wrap).direction === 'rtl';

            function step() {
                // اگر کاربر در حال کشیدن است، مزاحم نشو
                if (!isDown && !isTouch) {
                    offset += speed;
                    if (offset >= originalWidth) {
                        offset -= originalWidth;
                    }
                    var x = isRtl ? offset : -offset;
                    brandsTrack.style.transform = 'translateX(' + x + 'px)';
                }
                requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }
    });

    // افزودن به سبد خرید با AJAX برای دکمه‌های کارت محصول در صفحهٔ اصلی
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.product-cart-button[data-product-id]');
        if (!btn) return;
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

        // بروزرسانی خوش‌بینانهٔ شمارندهٔ سبد خرید (بدون صبر برای سرور)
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
});
