/**
 * DigitalBridge Animation System
 * Scroll-triggered animations with Customizer-controlled settings
 */
var DBAnimations = (function() {
	'use strict';

	var defaults = {
		selector: '.animate-on-scroll, .reveal-image',
		visibleClass: 'is-visible',
		threshold: 0.1,
		rootMargin: '0px 0px -50px 0px',
		animationSpeed: 0.6,
		defaultType: 'fade-in-up',
		enabled: true,
	};

	var observer = null;
	var initialized = false;

	function getSettings() {
		if (typeof dbAnimationSettings !== 'undefined') {
			return {
				enabled: dbAnimationSettings.enabled !== undefined ? dbAnimationSettings.enabled : defaults.enabled,
				threshold: parseFloat(dbAnimationSettings.threshold) || defaults.threshold,
				animationSpeed: parseFloat(dbAnimationSettings.speed) || defaults.animationSpeed,
				defaultType: dbAnimationSettings.type || defaults.defaultType,
			};
		}
		return defaults;
	}

	function getAnimationClass(el) {
		var types = [
			'animate-fade-in-up',
			'animate-fade-in-down',
			'animate-fade-in-left',
			'animate-fade-in-right',
			'animate-fade-in-scale',
			'animate-fade-in',
		];
		for (var i = 0; i < types.length; i++) {
			if (el.classList.contains(types[i])) {
				return types[i];
			}
		}
		return 'animate-' + getSettings().defaultType;
	}

	function applyAnimationDelay(el) {
		var delayClasses = [
			'animate-delay-100',
			'animate-delay-200',
			'animate-delay-300',
			'animate-delay-400',
			'animate-delay-500',
			'animate-delay-600',
		];
		for (var i = 0; i < delayClasses.length; i++) {
			if (el.classList.contains(delayClasses[i])) {
				el.style.transitionDelay = (i + 1) * 100 + 'ms';
				return;
			}
		}
	}

	function initMagnetic() {
		var magneticEls = document.querySelectorAll('.magnetic-btn');
		magneticEls.forEach(function(el) {
			el.addEventListener('mousemove', function(e) {
				var rect = el.getBoundingClientRect();
				var x = e.clientX - rect.left - rect.width / 2;
				var y = e.clientY - rect.top - rect.height / 2;
				el.style.transform = 'translate(' + x * 0.3 + 'px, ' + y * 0.3 + 'px)';
			});
			el.addEventListener('mouseleave', function() {
				el.style.transform = 'translate(0px, 0px)';
			});
		});
	}

	function init() {
		if (initialized) return;

		// Skip animations inside the Elementor Editor to prevent conflicts
		if (document.body.classList.contains('elementor-editor-active')) {
			var els = document.querySelectorAll(defaults.selector);
			els.forEach(function(el) {
				el.classList.add(defaults.visibleClass);
				el.style.opacity = '1';
			});
			initialized = true;
			return;
		}

		// PERFORMANCE FIX: Disable animations on mobile devices (≤ 768px)
		var isMobile = window.innerWidth <= 768;
		if (isMobile) {
			// On mobile, show all elements immediately without animation
			var els = document.querySelectorAll(defaults.selector);
			els.forEach(function(el) {
				el.classList.add(defaults.visibleClass);
				el.style.opacity = '1';
				el.style.transform = 'none';
			});
			initialized = true;
			return;
		}

		var settings = getSettings();
		initMagnetic();
		if (!settings.enabled) {
			var els = document.querySelectorAll(defaults.selector);
			for (var i = 0; i < els.length; i++) {
				els[i].classList.add(defaults.visibleClass);
				els[i].style.opacity = '1';
			}
			initialized = true;
			return;
		}

		var elements = document.querySelectorAll(defaults.selector);
		if (!elements.length) {
			initialized = true;
			return;
		}

		var observerOptions = {
			threshold: settings.threshold,
			rootMargin: defaults.rootMargin,
		};

		observer = new IntersectionObserver(function(entries) {
			entries.forEach(function(entry) {
				if (entry.isIntersecting) {
					var el = entry.target;
					var animType = getAnimationClass(el);
					el.classList.add(animType);
					applyAnimationDelay(el);
					el.style.transitionDuration = settings.animationSpeed + 's';
					setTimeout(function() {
						el.classList.add(defaults.visibleClass);
					}, 50);
					observer.unobserve(el);
				}
			});
		}, observerOptions);

		elements.forEach(function(el) {
			observer.observe(el);
		});

		initialized = true;
	}

	function destroy() {
		if (observer) {
			observer.disconnect();
			observer = null;
		}
		initialized = false;
	}

	function refresh() {
		destroy();
		init();
	}

	return {
		init: init,
		destroy: destroy,
		refresh: refresh,
	};
})();
