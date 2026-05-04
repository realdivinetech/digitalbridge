var DBScroll = (function() {
	'use strict';

	var NAVBAR_OFFSET = 120; // px offset for fixed navbar

	function init() {
		/* Fix Header on Scroll & Hide/Show Logic */
		var navbar = document.querySelector('.db-navbar');
		if (navbar) {
			var lastScrollTop = 0;
			var delta = 10;
			var navbarHeight = 100; // estimated

			var handleScroll = function() {
				var st = window.pageYOffset;

				// Scrolled class for glass effect
				if (st > 50) {
					navbar.classList.add('scrolled');
				} else {
					navbar.classList.remove('scrolled');
				}

				// Hide/Show on scroll
				if (Math.abs(lastScrollTop - st) <= delta) return;

				if (st > lastScrollTop && st > navbarHeight) {
					// Scrolling Down
					navbar.classList.add('nav-hidden');
				} else {
					// Scrolling Up
					navbar.classList.remove('nav-hidden');
				}
				lastScrollTop = st;
			};
			window.addEventListener('scroll', handleScroll, { passive: true });
			handleScroll(); /* Initial check */
		}

		/* Smooth Scroll for Anchor Links */
		document.addEventListener('click', function(e) {
			var anchor = e.target.closest('a[href*="#"]');
			if (!anchor) return;

			var href = anchor.getAttribute('href');
			if (!href || href === '#') return;

			// Extract the hash part
			var hashIndex = href.indexOf('#');
			if (hashIndex === -1) return;
			var hash = href.substring(hashIndex);

			// Check if this is a same-page anchor or a cross-page anchor
			var pathPart = href.substring(0, hashIndex);
			var isSamePage = false;
			try {
				var targetUrl = new URL(href, window.location.href);
				isSamePage = targetUrl.origin === window.location.origin && targetUrl.pathname === window.location.pathname;
			} catch (e) {
				isSamePage = !pathPart || pathPart === '/' || pathPart === window.location.pathname || pathPart === window.location.origin + '/';
			}

			if (isSamePage) {
				var target = document.querySelector(hash);
				if (target) {
					e.preventDefault();
					var targetPosition = target.getBoundingClientRect().top + window.pageYOffset - NAVBAR_OFFSET;
					window.scrollTo({
						top: targetPosition,
						behavior: 'smooth'
					});

					// Update URL hash without jumping
					if (history.pushState) {
						history.pushState(null, null, hash);
					}

					// Close mobile menu if open
					var mobileMenu = document.getElementById('mobile-menu');
					var hamburger = document.querySelector('.db-navbar__hamburger');
					if (mobileMenu && mobileMenu.classList.contains('active')) {
						mobileMenu.classList.remove('active');
						if (hamburger) hamburger.setAttribute('aria-expanded', 'false');
						// Toggle icons
						var openIcon = hamburger ? hamburger.querySelector('.menu-icon-open') : null;
						var closeIcon = hamburger ? hamburger.querySelector('.menu-icon-close') : null;
						if (openIcon) openIcon.style.display = '';
						if (closeIcon) closeIcon.style.display = 'none';
					}

					// Update active state
					updateActiveNav(hash);
				}
			}
		});

		/* Handle initial hash on page load */
		if (window.location.hash) {
			setTimeout(function() {
				var target = document.querySelector(window.location.hash);
				if (target) {
					var targetPosition = target.getBoundingClientRect().top + window.pageYOffset - NAVBAR_OFFSET;
					window.scrollTo({ top: targetPosition, behavior: 'smooth' });
				}
			}, 300);
		}

		/* Active nav state on scroll (IntersectionObserver) */
		var sections = document.querySelectorAll('section[id]');
		if (sections.length > 0 && 'IntersectionObserver' in window) {
			var observer = new IntersectionObserver(function(entries) {
				entries.forEach(function(entry) {
					if (entry.isIntersecting) {
						updateActiveNav('#' + entry.target.id);
					}
				});
			}, {
				rootMargin: '-20% 0px -60% 0px',
				threshold: 0
			});

			sections.forEach(function(section) {
				observer.observe(section);
			});
		}
	}

	function updateActiveNav(hash) {
		// Desktop links
		document.querySelectorAll('.db-navbar__link, .db-navbar__links a').forEach(function(link) {
			var linkHref = link.getAttribute('href');
			if (linkHref === hash || (linkHref && linkHref.endsWith(hash))) {
				link.classList.add('active');
			} else {
				link.classList.remove('active');
			}
		});
		// Mobile links
		document.querySelectorAll('.db-navbar__mobile-link, .db-navbar__mobile-menu a').forEach(function(link) {
			var linkHref = link.getAttribute('href');
			if (linkHref === hash || (linkHref && linkHref.endsWith(hash))) {
				link.classList.add('active');
			} else {
				link.classList.remove('active');
			}
		});
	}

	return { init: init };
})();
