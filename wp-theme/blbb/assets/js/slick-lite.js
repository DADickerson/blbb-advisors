/*
 * slick-lite.js — small local stand-in for the Slick carousel.
 * Supports the options this site uses: infinite, slidesToShow, slidesToScroll,
 * autoplay, autoplaySpeed, arrows, dots, prevArrow, nextArrow, responsive.
 * Usage stays the same as Slick:  $('.slider').slick({ slidesToShow: 4, ... });
 */
(function ($) {
	if (!$ || $.fn.slick) return;

	var defaults = {
		infinite: true, slidesToShow: 1, slidesToScroll: 1,
		autoplay: false, autoplaySpeed: 3000, speed: 500,
		arrows: true, dots: false,
		prevArrow: '<button type="button" class="slick-prev" aria-label="Previous"></button>',
		nextArrow: '<button type="button" class="slick-next" aria-label="Next"></button>',
		responsive: []
	};

	function Slider(el, opts) {
		this.$el = $(el);
		this.base = $.extend({}, defaults, opts || {});
		this.$slides = this.$el.children();
		this.count = this.$slides.length;
		this.build();
	}

	Slider.prototype.settings = function () {
		var s = $.extend({}, this.base), w = window.innerWidth;
		// like Slick: the smallest breakpoint that is >= the window width wins
		var bps = (this.base.responsive || []).slice().sort(function (a, b) { return b.breakpoint - a.breakpoint; });
		bps.forEach(function (bp) { if (w <= bp.breakpoint) $.extend(s, bp.settings); });
		s.slidesToShow = Math.max(1, Math.min(s.slidesToShow, this.count));
		s.slidesToScroll = Math.max(1, s.slidesToScroll);
		return s;
	};

	Slider.prototype.build = function () {
		var self = this;
		this.$el.addClass('slick-initialized slick-slider');
		this.$list = $('<div class="slick-list"></div>');
		this.$track = $('<div class="slick-track"></div>');
		this.$slides.addClass('slick-slide').appendTo(this.$track);
		this.$list.append(this.$track).appendTo(this.$el);
		this.$prev = $(this.base.prevArrow).addClass('slick-arrow');
		this.$next = $(this.base.nextArrow).addClass('slick-arrow');
		this.$el.prepend(this.$prev).append(this.$next);
		this.$prev.on('click', function (e) { e.preventDefault(); self.go(self.index - self.s.slidesToScroll); self.restart(); });
		this.$next.on('click', function (e) { e.preventDefault(); self.go(self.index + self.s.slidesToScroll); self.restart(); });
		this.$el.on('mouseenter', function () { self.paused = true; }).on('mouseleave', function () { self.paused = false; });

		// touch / drag swipe
		var startX = null;
		this.$list.on('touchstart mousedown', function (e) {
			var t = e.originalEvent.touches ? e.originalEvent.touches[0] : e;
			startX = t.clientX;
		}).on('touchend mouseup', function (e) {
			if (startX === null) return;
			var t = e.originalEvent.changedTouches ? e.originalEvent.changedTouches[0] : e;
			var dx = t.clientX - startX; startX = null;
			if (Math.abs(dx) > 40) { self.go(self.index + (dx < 0 ? 1 : -1) * self.s.slidesToScroll); self.restart(); }
		});
		this.$track.on('transitionend', function (e) { if (e.target === self.$track[0]) self.normalise(); });

		this.index = 0;
		this.layout();
		var t;
		$(window).on('resize', function () { clearTimeout(t); t = setTimeout(function () { self.layout(); }, 150); });
		this.restart();
	};

	// (Re)build clones, widths and dots for the current breakpoint
	Slider.prototype.layout = function () {
		this.s = this.settings();
		var s = this.s, n = this.count;
		this.$track.children('.slick-cloned').remove();
		this.loop = s.infinite && n > s.slidesToShow;
		this.clones = this.loop ? s.slidesToShow : 0;
		if (this.loop) {
			var head = this.$slides.slice(n - this.clones).clone(true).addClass('slick-cloned').attr('aria-hidden', 'true');
			var tail = this.$slides.slice(0, this.clones).clone(true).addClass('slick-cloned').attr('aria-hidden', 'true');
			this.$track.prepend(head).append(tail);
		}
		var total = n + this.clones * 2;
		this.total = total;
		// everything in percentages, so it works even while the slider is hidden
		this.$track.css({ display: 'flex', width: (total / s.slidesToShow * 100) + '%' });
		this.$track.children().css({ flex: '0 0 ' + (100 / total) + '%', width: (100 / total) + '%' });
		this.$prev.add(this.$next).toggle(!!s.arrows && n > s.slidesToShow);
		this.buildDots();
		if (!this.loop) this.index = Math.min(this.index, Math.max(0, n - s.slidesToShow));
		this.move(false);
	};

	Slider.prototype.buildDots = function () {
		var self = this, s = this.s;
		this.$el.children('.slick-dots').remove();
		if (!s.dots || this.count <= s.slidesToShow) { this.$dots = null; return; }
		var pages = this.loop ? Math.ceil(this.count / s.slidesToScroll) : Math.ceil((this.count - s.slidesToShow) / s.slidesToScroll) + 1;
		this.$dots = $('<ul class="slick-dots" role="tablist"></ul>');
		for (var i = 0; i < pages; i++) {
			$('<li><button type="button" aria-label="Go to slide ' + (i + 1) + '"></button></li>').appendTo(this.$dots)
				.on('click', (function (p) { return function () { self.go(p * s.slidesToScroll); self.restart(); }; })(i));
		}
		this.$el.append(this.$dots);
	};

	Slider.prototype.go = function (i) {
		if (!this.loop) i = Math.max(0, Math.min(i, this.count - this.s.slidesToShow));
		else if (this.index < 0 || this.index >= this.count) {
			// still sitting on a clone (fast clicks): snap back first, keep the same direction
			var shift = (((this.index % this.count) + this.count) % this.count) - this.index;
			this.index += shift; this.move(false); i += shift;
		}
		if (this.loop) i = Math.max(-this.clones, Math.min(i, this.count));
		this.index = i;
		this.move(true);
	};

	Slider.prototype.move = function (animate) {
		var pos = this.index + this.clones;
		this.$track.css('transition', animate ? 'transform ' + this.s.speed + 'ms ease' : 'none');
		this.$track.css('transform', 'translate3d(' + (-pos * 100 / this.total) + '%,0,0)');
		var real = ((this.index % this.count) + this.count) % this.count;
		this.$slides.removeClass('slick-active slick-current');
		for (var k = 0; k < this.s.slidesToShow; k++) this.$slides.eq((real + k) % this.count).addClass('slick-active');
		this.$slides.eq(real).addClass('slick-current');
		if (this.$dots) this.$dots.children().removeClass('slick-active').eq(Math.floor(real / this.s.slidesToScroll)).addClass('slick-active');
		if (!animate) this.$track[0].offsetWidth; // flush so the next move animates
	};

	// after sliding into a clone, jump back to the real slide without animation
	Slider.prototype.normalise = function () {
		if (!this.loop) return;
		if (this.index < 0 || this.index >= this.count) {
			this.index = ((this.index % this.count) + this.count) % this.count;
			this.move(false);
		}
	};

	Slider.prototype.restart = function () {
		var self = this;
		clearInterval(this.timer);
		if (!this.s.autoplay) return;
		this.timer = setInterval(function () {
			if (self.paused || document.hidden || !self.$el.is(':visible')) return;
			self.go(self.index + self.s.slidesToScroll);
		}, this.s.autoplaySpeed);
	};

	$.fn.slick = function (opts) {
		return this.each(function () {
			if (this.slickLite) return;
			this.slickLite = new Slider(this, opts);
		});
	};
})(window.jQuery);
