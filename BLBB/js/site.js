/* BLBB - small site helpers (static HTML version) */
(function () {
	'use strict';

	// Pages the header search looks through. Add a line here when you add a page.
	var PAGES = [
		{ url: 'index.html', title: 'Home', words: 'home financial advisor philadelphia wealth management since 1964' },
		{ url: 'about.html', title: 'Who We Are', words: 'about history team advisors planners client services careers join our team community' },
		{ url: 'about.html#team', title: 'Our Team', words: 'team people advisors planners staff meet' },
		{ url: 'about.html#careers', title: 'Careers', words: 'careers jobs join our team openings positions' },
		{ url: 'our-approach.html', title: 'Our Approach', words: 'approach plan invest succeed investment process ideate gather data evaluate implement' },
		{ url: 'services.html', title: 'Services', words: 'services wealth management financial planning' },
		{ url: 'individuals-families.html', title: 'Individuals & Families', words: 'individuals families retirement estate aging spouse life organizer financial planning investment management' },
		{ url: 'businesses-corps.html', title: 'Businesses & Corporations', words: 'business corporations retirement plans 401k entrepreneur succession owner' },
		{ url: 'endowments-nonprofits.html', title: 'Endowments & Nonprofits', words: 'endowments nonprofits foundations investment policy board' },
		{ url: 'charitable.html', title: 'BLBB Charitable', words: 'charitable giving mission grants partnerships education community letter of inquiry' },
		{ url: 'charitable.html#grants', title: 'Charitable Grants', words: 'grants applying apply geographic priorities programs deadlines letter of inquiry loi' },
		{ url: 'charitable-about.html', title: 'About BLBB Charitable', words: 'charitable history board of directors team' },
		{ url: 'charitable-impact.html', title: 'Charitable Impact', words: 'impact annual reports' },
		{ url: 'charitable-news.html', title: 'Charitable News', words: 'charitable news stories' },
		{ url: 'news.html', title: 'News', words: 'news articles money notes economic review events' },
		{ url: 'money-notes.html', title: 'Money Notes', words: 'money notes newsletter' },
		{ url: 'contact.html', title: 'Contact', words: 'contact phone email address location schedule meeting talk' },
		{ url: 'log-in.html', title: 'Client Portal', words: 'client portal login log in account custodian pershing fidelity trade pmr app' }
	];

	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }

	ready(function () {
		// Footer year
		document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

		// Highlight the current page in the menus
		var here = location.pathname.split('/').pop() || 'index.html';
		document.querySelectorAll('.header .uk-navbar-nav a, #offcanvas-nav-primary a').forEach(function (a) {
			if ((a.getAttribute('href') || '').split('#')[0] === here) {
				a.classList.add('is-current');
				var drop = a.closest('.dropdown');
				if (drop) drop.querySelector('.dropbtn').classList.add('is-current');
			}
		});

		// Header search
		var input = document.getElementById('site-search-input');
		var list = document.querySelector('.site-search-results');
		if (input && list) {
			var render = function () {
				var q = input.value.trim().toLowerCase();
				list.innerHTML = '';
				if (!q) return;
				var terms = q.split(/\s+/);
				var hits = PAGES.filter(function (p) {
					var hay = (p.title + ' ' + p.words).toLowerCase();
					return terms.every(function (t) { return hay.indexOf(t) > -1; });
				});
				if (!hits.length) { list.innerHTML = '<li class="no-results">No pages match &ldquo;' + q.replace(/</g, '&lt;') + '&rdquo;. Try another word, or <a href="contact.html">contact us</a>.</li>'; return; }
				hits.forEach(function (p) {
					var li = document.createElement('li');
					var a = document.createElement('a');
					a.href = p.url; a.textContent = p.title;
					li.appendChild(a); list.appendChild(li);
				});
			};
			input.addEventListener('input', render);
			input.form.addEventListener('submit', function () { var first = list.querySelector('a'); if (first) location.href = first.href; });
			if (window.UIkit) UIkit.util.on('#site-search', 'shown', function () { input.focus(); });
		}

		// About page: #team-advisors / #team-planners / #team-client-services open that tab
		var tabs = { 'team-advisors': 0, 'team-planners': 1, 'team-client-services': 2 };
		function openTeamTab() {
			var key = location.hash.replace('#', '');
			if (!(key in tabs)) return;
			var btns = document.querySelectorAll('.title-button');
			if (btns[tabs[key]]) btns[tabs[key]].click();
			var team = document.getElementById('team');
			if (team) team.scrollIntoView();
		}
		window.addEventListener('load', openTeamTab);
		window.addEventListener('hashchange', openTeamTab);
	});
})();

/* News lists: category filter buttons + photo that follows the hovered article */
(function () {
	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }
	ready(function () {
		document.querySelectorAll('.news-list-section').forEach(function (sec) {
			var rows = sec.querySelectorAll('.news-row');
			var photo = sec.querySelector('.news-photo');
			var empty = sec.querySelector('.news-empty');
			function show(row) {
				rows.forEach(function (r) { r.classList.toggle('is-active', r === row); });
				if (photo && row && row.dataset.image) photo.style.backgroundImage = "url('" + row.dataset.image + "')";
			}
			rows.forEach(function (r) { r.addEventListener('mouseenter', function () { show(r); }); r.addEventListener('focusin', function () { show(r); }); });
			sec.querySelectorAll('.news-filters a').forEach(function (btn) {
				btn.addEventListener('click', function (e) {
					e.preventDefault();
					var cat = btn.dataset.filter, first = null, count = 0;
					sec.querySelectorAll('.news-filters li').forEach(function (li) { li.classList.toggle('uk-active', li.contains(btn)); });
					rows.forEach(function (r) {
						var on = cat === 'all' || r.dataset.category === cat;
						r.hidden = !on;
						if (on) { count++; if (!first) first = r; }
					});
					if (empty) empty.hidden = count > 0;
					show(first);
				});
			});
			if (rows.length) show(rows[0]);
		});

		/* Contact form: until a form service is connected (action=""), just show the thank-you note */
		var form = document.getElementById('contact-form');
		if (form) {
			var subject = new URLSearchParams(location.search).get('subject');
			if (subject && form.subject) form.subject.value = subject;
			form.addEventListener('submit', function (e) {
				if (form.getAttribute('action')) return;
				e.preventDefault();
				form.querySelector('.form-thanks').hidden = false;
				form.querySelector('.contact-submit').disabled = true;
			});
		}
	});
})();
