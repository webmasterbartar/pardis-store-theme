(function () {
	'use strict';

	document.querySelectorAll('.mag-share__btn--copy').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var url = btn.getAttribute('data-copy-url');
			if (!url || !navigator.clipboard) {
				return;
			}

			navigator.clipboard.writeText(url).then(function () {
				btn.classList.add('is-copied');
				window.setTimeout(function () {
					btn.classList.remove('is-copied');
				}, 1800);
			});
		});
	});

	document.querySelectorAll('.mag-toc__link').forEach(function (link) {
		link.addEventListener('click', function (event) {
			var href = link.getAttribute('href');

			if (!href || href.charAt(0) !== '#') {
				return;
			}

			var target = document.querySelector(href);

			if (!target) {
				return;
			}

			event.preventDefault();

			var headerOffset = 96;
			var top = target.getBoundingClientRect().top + window.scrollY - headerOffset;

			window.scrollTo({ top: top, behavior: 'smooth' });

			if (window.history && window.history.replaceState) {
				window.history.replaceState(null, '', href);
			}
		});
	});

	var backTop = document.getElementById('mag-back-top');
	if (!backTop) {
		return;
	}

	var showAfter = 320;

	function toggleBackTop() {
		if (window.scrollY > showAfter) {
			backTop.hidden = false;
			backTop.classList.add('is-visible');
		} else {
			backTop.classList.remove('is-visible');
			backTop.hidden = true;
		}
	}

	backTop.addEventListener('click', function () {
		window.scrollTo({ top: 0, behavior: 'smooth' });
	});

	window.addEventListener('scroll', toggleBackTop, { passive: true });
	toggleBackTop();
})();
