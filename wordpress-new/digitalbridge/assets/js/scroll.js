var DBScroll = (function() {
	'use strict';

	function init() {
		/* Fix Header on Scroll */
		var navbar = document.querySelector('.db-navbar');
		if (navbar) {
			var handleScroll = function() {
				if (window.scrollY > 50) {
					navbar.classList.add('scrolled');
				} else {
					navbar.classList.remove('scrolled');
				}
			};
			window.addEventListener('scroll', handleScroll, { passive: true });
			handleScroll(); /* Initial check */
		}

		/* Smooth Scroll for Anchor Links */
		document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
			anchor.addEventListener('click', function(e) {
				var href = this.getAttribute('href');
				if (href === '#') return;
				
				var target = document.querySelector(href);
				if (target) {
					e.preventDefault();
					target.scrollIntoView({
						behavior: 'smooth',
						block: 'start'
					});
				}
			});
		});
	}

	return { init: init };
})();
