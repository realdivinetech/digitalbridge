'use strict';
document.addEventListener('DOMContentLoaded', function() {
    try { if (typeof DBAnimations !== 'undefined') DBAnimations.init(); } catch(e) { console && console.warn('DBAnimations init failed:', e); }
    try { if (typeof DBNavbar !== 'undefined') DBNavbar.init(); } catch(e) { console && console.warn('DBNavbar init failed:', e); }
    try { if (typeof DBThemeToggle !== 'undefined') DBThemeToggle.init(); } catch(e) { console && console.warn('DBThemeToggle init failed:', e); }
    try { if (typeof DBStatsCounter !== 'undefined') DBStatsCounter.init(); } catch(e) { console && console.warn('DBStatsCounter init failed:', e); }
    try { if (typeof DBTestimonials !== 'undefined') DBTestimonials.init(); } catch(e) { console && console.warn('DBTestimonials init failed:', e); }
    try { if (typeof DBContactForm !== 'undefined') DBContactForm.init(); } catch(e) { console && console.warn('DBContactForm init failed:', e); }
    try { if (typeof DBResourceSearch !== 'undefined') DBResourceSearch.init(); } catch(e) { console && console.warn('DBResourceSearch init failed:', e); }
    try { if (typeof DBFAQ !== 'undefined') DBFAQ.init(); } catch(e) { console && console.warn('DBFAQ init failed:', e); }
    try { if (typeof DBNewsletter !== 'undefined') DBNewsletter.init(); } catch(e) { console && console.warn('DBNewsletter init failed:', e); }
    try { if (typeof DBScroll !== 'undefined') DBScroll.init(); } catch(e) { console && console.warn('DBScroll init failed:', e); }

    // Audit Fix: Dynamic Navbar Active State
    initActiveNavLinks();
});

/**
 * Audit Fix: Intersection Observer for Navbar Highlighting
 */
function initActiveNavLinks() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.db-navbar__link');
    
    if (!sections.length || !navLinks.length) return;

    const observerOptions = {
        root: null,
        rootMargin: '-20% 0px -70% 0px',
        threshold: 0
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${id}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }, observerOptions);

    sections.forEach(section => observer.observe(section));
}
