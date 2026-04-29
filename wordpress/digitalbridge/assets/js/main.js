'use strict';
document.addEventListener('DOMContentLoaded',function(){
	try{DBAnimations&&DBAnimations.init();}catch(e){console&&console.warn('DBAnimations init failed:',e);}
	try{DBNavbar&&DBNavbar.init();}catch(e){console&&console.warn('DBNavbar init failed:',e);}
	try{DBThemeToggle&&DBThemeToggle.init();}catch(e){console&&console.warn('DBThemeToggle init failed:',e);}
	try{DBStatsCounter&&DBStatsCounter.init();}catch(e){console&&console.warn('DBStatsCounter init failed:',e);}
	try{DBTestimonials&&DBTestimonials.init();}catch(e){console&&console.warn('DBTestimonials init failed:',e);}
	try{DBContactForm&&DBContactForm.init();}catch(e){console&&console.warn('DBContactForm init failed:',e);}
	try{DBResourceSearch&&DBResourceSearch.init();}catch(e){console&&console.warn('DBResourceSearch init failed:',e);}
	try{DBFAQ&&DBFAQ.init();}catch(e){console&&console.warn('DBFAQ init failed:',e);}
	try{DBNewsletter&&DBNewsletter.init();}catch(e){console&&console.warn('DBNewsletter init failed:',e);}
	try{DBScroll&&DBScroll.init();}catch(e){console&&console.warn('DBScroll init failed:',e);}
});
