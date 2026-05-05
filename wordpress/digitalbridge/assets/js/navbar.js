var DBNavbar = (function () {
    'use strict';

    function init() {
        var navbar = document.querySelector('.db-navbar');
        var hamburger = document.querySelector('.db-navbar__hamburger');
        var mobileMenu = document.getElementById('mobile-menu');
        
        if (!navbar) return;

        // Scroll listener
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }, { passive: true });

        // Toggle mobile menu
        if (hamburger && mobileMenu) {
            hamburger.addEventListener('click', function () {
                var isOpen = mobileMenu.classList.toggle('open');
                hamburger.setAttribute('aria-expanded', isOpen.toString());
                
                var iconOpen = hamburger.querySelector('.menu-icon-open');
                var iconClose = hamburger.querySelector('.menu-icon-close');
                
                if (iconOpen && iconClose) {
                    if (isOpen) {
                        iconOpen.style.display = 'none';
                        iconClose.style.display = 'block';
                        document.body.style.overflow = 'hidden'; // Prevent scroll when menu is open
                    } else {
                        iconOpen.style.display = 'block';
                        iconClose.style.display = 'none';
                        document.body.style.overflow = '';
                    }
                }
            });

            // Close menu on link click (including external links or anchor links)
            var mobileLinks = mobileMenu.querySelectorAll('a');
            mobileLinks.forEach(function (link) {
                link.addEventListener('click', function () {
                    mobileMenu.classList.remove('open');
                    hamburger.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                    
                    var iconOpen = hamburger.querySelector('.menu-icon-open');
                    var iconClose = hamburger.querySelector('.menu-icon-close');
                    if (iconOpen && iconClose) {
                        iconOpen.style.display = 'block';
                        iconClose.style.display = 'none';
                    }
                });
            });
        }
    }

    return {
        init: init
    };
})();

if (typeof window !== 'undefined') {
    window.DBNavbar = DBNavbar;
}
