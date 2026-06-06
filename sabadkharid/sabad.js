(function () {
	'use strict';

	const formatNumber = (num) =>
		new Intl.NumberFormat('fa-IR', { maximumFractionDigits: 0 }).format(num);

	const currencyLabel =
		window.helloHeaderCart && helloHeaderCart.currency_label
			? helloHeaderCart.currency_label
			: 'تومان';

	function formatCartPriceHtml(amount, prefix = '') {
		return (
			(prefix ? prefix : '') +
			'<span class="cart-price-amount">' +
			formatNumber(amount) +
			'</span> <span class="cart-price-currency">' +
			currencyLabel +
			'</span>'
		);
	}

	const parsePersianNumber = (str) => {
		const persianNumbers = [/۰/g, /۱/g, /۲/g, /۳/g, /۴/g, /۵/g, /۶/g, /۷/g, /۸/g, /۹/g];
		const arabicNumbers = [/٠/g, /١/g, /٢/g, /٣/g, /٤/g, /٥/g, /٦/g, /٧/g, /٨/g, /٩/g];
		if (typeof str === 'string') {
			for (let i = 0; i < 10; i++) {
				str = str.replace(persianNumbers[i], i).replace(arabicNumbers[i], i);
			}
		}
		return parseInt(str, 10);
	};

	const cartContainer = document.getElementById('cart-items-container');
	const totalItemsBadge = document.getElementById('total-items-badge');
	const summaryItemsCount = document.getElementById('summary-items-count');
	const summaryOriginalPrice = document.getElementById('summary-original-price');
	const summaryDiscount = document.getElementById('summary-discount');
	const summaryTotalPrice = document.getElementById('summary-total-price');
	const summaryProfit = document.getElementById('summary-profit');
	const summaryProfitContainer = document.getElementById('summary-profit-container');

	function syncHeaderCartBadge(count) {
		const formatted = formatNumber(count);
		document.querySelectorAll('.ps-cart-badge').forEach((el) => {
			el.textContent = formatted;
			el.setAttribute('data-count', String(count));
		});
		document.querySelectorAll('.js-cart-count').forEach((el) => {
			el.textContent = formatted;
		});
	}

	function applyPageCartPayload(page) {
		if (!page) {
			return;
		}

		if (page.is_empty) {
			window.location.reload();
			return;
		}

		if (totalItemsBadge && page.total_items_badge) {
			totalItemsBadge.textContent = page.total_items_badge;
		}
		if (summaryItemsCount && page.summary_items_count) {
			summaryItemsCount.textContent = page.summary_items_count;
		}
		if (summaryOriginalPrice && page.summary_original_html) {
			summaryOriginalPrice.innerHTML = page.summary_original_html;
		}
		if (summaryDiscount && page.summary_discount_html) {
			summaryDiscount.innerHTML = page.summary_discount_html;
		}
		if (summaryTotalPrice && page.summary_total_html) {
			summaryTotalPrice.innerHTML = page.summary_total_html;
		}
		if (summaryProfit && page.summary_profit_html) {
			summaryProfit.innerHTML = page.summary_profit_html;
		}
		if (summaryProfitContainer) {
			summaryProfitContainer.style.display = page.show_profit ? 'flex' : 'none';
		}

		syncHeaderCartBadge(page.count || 0);

		const items = page.items || {};
		const activeKeys = new Set(Object.keys(items));

		document.querySelectorAll('.cart-item[data-cart-item-key]').forEach((card) => {
			const key = card.dataset.cartItemKey;
			if (!activeKeys.has(key)) {
				card.classList.add('is-removing');
				setTimeout(() => card.remove(), 200);
				return;
			}

			const item = items[key];
			const quantityEl = card.querySelector('.item-quantity');
			const priceEl = card.querySelector('.item-price-display');
			const oldPriceEl = card.querySelector('.item-original-price-display');

			if (quantityEl && item.quantity_display) {
				quantityEl.textContent = item.quantity_display;
			}
			if (priceEl && item.line_price_html) {
				priceEl.innerHTML = item.line_price_html;
			}
			if (item.line_regular) {
				card.dataset.originalPrice = String(item.line_regular);
			}
			if (item.line_price) {
				card.dataset.price = String(item.line_price);
			}

			if (oldPriceEl) {
				if (item.has_line_discount && item.line_regular_html) {
					oldPriceEl.innerHTML = item.line_regular_html;
					oldPriceEl.style.display = '';
				} else {
					oldPriceEl.style.display = 'none';
				}
			}

			const qtyWrap = card.querySelector('.cart-item__qty-wrap');
			if (qtyWrap) {
				qtyWrap.classList.remove('is-updating');
			}
		});
	}

	function cartAjaxUpdate(cartItemKey, op) {
		if (!window.helloHeaderCart || !cartItemKey) {
			return Promise.resolve(false);
		}

		const body = new FormData();
		body.append('action', 'hello_header_cart_update');
		body.append('nonce', helloHeaderCart.nonce);
		body.append('cart_item_key', cartItemKey);
		body.append('op', op);
		body.append('pardis_cart', '1');

		return fetch(helloHeaderCart.ajax_url, {
			method: 'POST',
			body: body,
			credentials: 'same-origin',
		})
			.then((response) => response.json())
			.then((data) => {
				if (data && data.success && data.data) {
					if (data.data.count !== undefined) {
						syncHeaderCartBadge(data.data.count);
					}
					applyPageCartPayload(data.data.page);
					return true;
				}
				window.location.reload();
				return false;
			})
			.catch(() => {
				window.location.reload();
				return false;
			});
	}

	function optimisticQtyChange(card, delta) {
		const quantityEl = card.querySelector('.item-quantity');
		if (!quantityEl) {
			return null;
		}

		let quantity = parsePersianNumber(quantityEl.textContent);
		if (Number.isNaN(quantity) || quantity < 1) {
			quantity = 1;
		}

		const linePrice = parseInt(card.dataset.price, 10);
		const lineRegular = parseInt(card.dataset.originalPrice, 10);
		const unitPrice = !Number.isNaN(linePrice) && linePrice > 0 ? linePrice / quantity : 0;
		const unitRegular = !Number.isNaN(lineRegular) && lineRegular > 0 ? lineRegular / quantity : 0;

		quantity = Math.max(1, quantity + delta);
		quantityEl.textContent = formatNumber(quantity);

		if (unitPrice > 0) {
			const newLinePrice = Math.round(unitPrice * quantity);
			card.dataset.price = String(newLinePrice);
			const priceEl = card.querySelector('.item-price-display');
			if (priceEl) {
				priceEl.innerHTML = formatCartPriceHtml(newLinePrice);
			}
		}

		if (unitRegular > 0) {
			const newLineRegular = Math.round(unitRegular * quantity);
			card.dataset.originalPrice = String(newLineRegular);
			const oldPriceEl = card.querySelector('.item-original-price-display');
			if (oldPriceEl && newLineRegular > parseInt(card.dataset.price, 10)) {
				oldPriceEl.innerHTML = formatCartPriceHtml(newLineRegular);
			}
		}

		return quantity;
	}

	if (cartContainer) {
		cartContainer.addEventListener('click', (e) => {
			const target = e.target.closest('button');
			if (!target || target.disabled) {
				return;
			}

			const card = target.closest('.cart-item');
			if (!card || !card.dataset.cartItemKey) {
				return;
			}

			const cartItemKey = card.dataset.cartItemKey;
			const qtyWrap = card.querySelector('.cart-item__qty-wrap');

			if (target.classList.contains('btn-increase')) {
				if (qtyWrap) {
					qtyWrap.classList.add('is-updating');
				}
				optimisticQtyChange(card, 1);
				cartAjaxUpdate(cartItemKey, 'inc');
				return;
			}

			if (target.classList.contains('btn-decrease')) {
				const quantityEl = card.querySelector('.item-quantity');
				const current = parsePersianNumber(quantityEl.textContent);
				if (current <= 1) {
					if (qtyWrap) {
						qtyWrap.classList.add('is-updating');
					}
					card.classList.add('is-removing');
					cartAjaxUpdate(cartItemKey, 'remove');
					return;
				}
				if (qtyWrap) {
					qtyWrap.classList.add('is-updating');
				}
				optimisticQtyChange(card, -1);
				cartAjaxUpdate(cartItemKey, 'dec');
				return;
			}

			if (target.classList.contains('btn-remove')) {
				if (qtyWrap) {
					qtyWrap.classList.add('is-updating');
				}
				card.classList.add('is-removing');
				cartAjaxUpdate(cartItemKey, 'remove');
			}
		});
	}
})();
