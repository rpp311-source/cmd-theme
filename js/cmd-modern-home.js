(function () {
	'use strict';

	function normalize(text) {
		return (text || '').replace(/\s+/g, ' ').trim().toUpperCase();
	}

	function rowFor(element) {
		if (!element) return null;
		return element.closest('.vc_row, .section');
	}

	function markByHeading(root, pattern, className) {
		var headings = root.querySelectorAll('h1, h2, h3, h4');
		for (var i = 0; i < headings.length; i++) {
			if (pattern.test(normalize(headings[i].textContent))) {
				var row = rowFor(headings[i]);
				if (row) row.classList.add(className);
			}
		}
	}

	function init() {
		var root = document.querySelector('.cmd-regional-home');
		if (!root) return;

		var rows = root.querySelectorAll('.entry-content > .section, .entry-content > .vc_row');
		if (rows.length) rows[0].classList.add('cmd-home-intro');

		markByHeading(root, /СПЕЦПРЕДЛОЖЕНИЯ|АКЦИИ/, 'cmd-home-promos');
		markByHeading(root, /ПОЧЕМУ\s+ЦМД/, 'cmd-home-benefits');
		markByHeading(root, /ЦМД\s+НА\s+КАРТЕ/, 'cmd-home-map');

		var cards = root.querySelectorAll('.trailer_box, .icon_box');
		for (var i = 0; i < cards.length; i++) {
			cards[i].classList.add('cmd-home-card');
		}

		var iframes = root.querySelectorAll('iframe');
		for (var j = 0; j < iframes.length; j++) {
			iframes[j].setAttribute('loading', 'lazy');
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();