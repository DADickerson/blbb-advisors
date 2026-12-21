/* BLBB theme scripts. Each block works inside its own section, so a page can hold several. */
(function () {
	'use strict';

	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }
	function each(list, fn) { Array.prototype.forEach.call(list, fn); }

	ready(function () {
		// Focus the search box when the search overlay opens
		var input = document.getElementById('site-search-input');
		if (input && window.UIkit) UIkit.util.on('#site-search', 'shown', function () { input.focus(); });

		/* Tabbed panels: list on the left, panel on the right (arrow keys move between tabs) */
		each(document.querySelectorAll('[data-tab-panels]'), function (root) {
			var tabs = root.querySelectorAll('[role="tab"]');
			function select(tab, focus) {
				each(tabs, function (t) {
					var on = t === tab;
					t.classList.toggle('active-item', on);
					t.setAttribute('aria-selected', on ? 'true' : 'false');
					t.tabIndex = on ? 0 : -1;
					var panel = document.getElementById(t.getAttribute('aria-controls'));
					if (panel) panel.hidden = !on;
				});
				if (focus) tab.focus();
			}
			each(tabs, function (tab, i) {
				tab.addEventListener('click', function () { select(tab); });
				tab.addEventListener('keydown', function (e) {
					var next = { ArrowDown: i + 1, ArrowRight: i + 1, ArrowUp: i - 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
					if (next === undefined) return;
					e.preventDefault();
					select(tabs[(next + tabs.length) % tabs.length], true);
				});
			});
		});

		/* Team and partner tabs (buttons above the photo grids) */
		var hashTabs = {};
		each(document.querySelectorAll('[data-team-tabs]'), function (root) {
			var buttons = root.querySelectorAll('.title-button');
			function select(btn) {
				each(buttons, function (b) {
					var on = b === btn;
					b.classList.toggle('active', on);
					b.setAttribute('aria-selected', on ? 'true' : 'false');
					var panel = document.getElementById(b.getAttribute('aria-controls'));
					if (panel) panel.hidden = !on;
				});
			}
			each(buttons, function (btn) {
				btn.addEventListener('click', function () { select(btn); });
				if (btn.dataset.hash) hashTabs[btn.dataset.hash] = { root: root, select: function () { select(btn); } };
			});
		});
		// /about/#team-advisors opens that tab and scrolls to the team
		function openHashTab() {
			var hit = hashTabs[location.hash.replace('#', '')];
			if (!hit) return;
			hit.select();
			hit.root.scrollIntoView();
		}
		openHashTab();
		window.addEventListener('hashchange', openHashTab);

		/* Article lists: category filter + photo that follows the hovered article */
		each(document.querySelectorAll('.news-list-section'), function (sec) {
			var rows = sec.querySelectorAll('.news-row');
			var photo = sec.querySelector('.news-photo');
			var empty = sec.querySelector('.news-empty');
			function show(row) {
				each(rows, function (r) { r.classList.toggle('is-active', r === row); });
				if (photo && row && row.dataset.image) photo.style.backgroundImage = "url('" + row.dataset.image + "')";
			}
			each(rows, function (r) {
				r.addEventListener('mouseenter', function () { show(r); });
				r.addEventListener('focusin', function () { show(r); });
			});
			each(sec.querySelectorAll('.news-filters a'), function (btn) {
				btn.addEventListener('click', function (e) {
					e.preventDefault(); // without JavaScript the link opens the category page
					var cat = btn.dataset.filter, first = null, count = 0;
					each(sec.querySelectorAll('.news-filters li'), function (li) {
						var on = li.contains(btn);
						li.classList.toggle('uk-active', on);
						li.firstElementChild.setAttribute('aria-pressed', on ? 'true' : 'false');
					});
					each(rows, function (r) {
						var on = cat === 'all' || (' ' + r.dataset.category + ' ').indexOf(' ' + cat + ' ') > -1;
						r.hidden = !on;
						if (on) { count++; if (!first) first = r; }
					});
					if (empty) empty.hidden = count > 0;
					show(first);
				});
			});
			if (rows.length) show(rows[0]);
		});

		/* Photo carousel with a preview strip ("Caring for the Community") */
		each(document.querySelectorAll('[data-community]'), function (root) {
			var slides = root.querySelectorAll('.community-slide');
			var peek = root.querySelector('.community-peek-img');
			var dotsBox = root.querySelector('.community-dots');
			if (slides.length < 2 || !dotsBox) return;
			var i = 0, timer = null, paused = false;
			var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			each(slides, function (s, n) {
				var d = document.createElement('button');
				d.type = 'button';
				d.setAttribute('aria-label', 'Photo ' + (n + 1));
				d.addEventListener('click', function () { show(n); restart(); });
				dotsBox.appendChild(d);
			});
			var dots = dotsBox.querySelectorAll('button');
			function show(n) {
				i = (n + slides.length) % slides.length;
				each(slides, function (s, k) { s.classList.toggle('is-active', k === i); });
				each(dots, function (d, k) { d.classList.toggle('is-active', k === i); d.setAttribute('aria-current', k === i ? 'true' : 'false'); });
				var nxt = slides[(i + 1) % slides.length];
				if (peek) peek.src = nxt.currentSrc || nxt.getAttribute('src');
			}
			function restart() {
				clearInterval(timer);
				if (still) return;
				timer = setInterval(function () { if (!paused && !document.hidden) show(i + 1); }, 5000);
			}
			var peekBtn = root.querySelector('.community-peek');
			if (peekBtn) peekBtn.addEventListener('click', function () { show(i + 1); restart(); });
			root.querySelector('.community-next-mobile').addEventListener('click', function () { show(i + 1); restart(); });
			root.querySelector('.community-prev').addEventListener('click', function () { show(i - 1); restart(); });
			root.addEventListener('mouseenter', function () { paused = true; });
			root.addEventListener('mouseleave', function () { paused = false; });
			root.addEventListener('focusin', function () { paused = true; });
			root.addEventListener('focusout', function () { paused = false; });
			show(0);
			restart();
		});
	});
})();
