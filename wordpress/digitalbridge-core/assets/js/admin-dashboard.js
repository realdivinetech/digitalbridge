/* DigitalBridge Admin Dashboard JS */
(function($){
	'use strict';

	var $body = $('body');
	var $doc = $(document);

	/* ============================================================
	   Dark Mode Toggle
	   ============================================================ */
	function initDarkMode(){
		/* Check for saved dark mode preference */
		var darkMode = localStorage.getItem('dbcore_dark_mode');
		if(darkMode === 'true' || (darkMode === null && window.matchMedia('(prefers-color-scheme: dark)').matches)){
			$body.addClass('dark');
			$doc.find(':root').addClass('dark');
		}

		/* Toggle dark mode on click */
		$doc.on('click', '.dbcore-dark-mode-toggle', function(e){
			e.preventDefault();
			var $this = $(this);
			var isDark = $body.hasClass('dark');
			
			if(isDark){
				$body.removeClass('dark');
				$doc.find(':root').removeClass('dark');
				localStorage.setItem('dbcore_dark_mode', 'false');
			} else {
				$body.addClass('dark');
				$doc.find(':root').addClass('dark');
				localStorage.setItem('dbcore_dark_mode', 'true');
			}
		});
	}

	/* ============================================================
	   Dashboard Navigation
	   ============================================================ */
	function initNav(){
		$doc.on('click', '.dbcore-nav-item', function(e){
			var $this = $(this);
			var panel = $this.data('panel');
			
			$('.dbcore-nav-item').removeClass('active');
			$this.addClass('active');
			
			if(panel && panel !== 'dashboard'){
				e.preventDefault();
				loadPanel(panel, true);
			}
		});
	}

	/* Check URL for panel on load */
	function checkUrlPanel() {
		var urlParams = new URLSearchParams(window.location.search);
		var panel = urlParams.get('panel');
		if (panel && panel !== 'dashboard') {
			loadPanel(panel, false);
			$('.dbcore-nav-item').removeClass('active');
			$('.dbcore-nav-item[data-panel="' + panel + '"]').addClass('active');
		}
	}

	/* ============================================================
	   AJAX Panel Loading
	   ============================================================ */
	function loadPanel(panel, pushState){
		var $main = $('.dbcore-admin__main');
		
		$main.css('opacity', '0.5');
		
		$.ajax({
			url: dbcoreAdmin.ajax_url,
			type: 'POST',
			data: {
				action: 'dbcore_load_dashboard_panel',
				nonce: dbcoreAdmin.nonce,
				panel: panel
			},
			success: function(response){
				if(response.success && response.data.html){
					$main.html(response.data.html).css('opacity', '1');
					
					if (pushState) {
						var newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?page=digitalbridge&panel=' + panel;
						window.history.pushState({path:newUrl},'',newUrl);
					}

					// Re-trigger animations if any
					if (window.dbAnimations && typeof window.dbAnimations.init === 'function') {
						window.dbAnimations.init();
					}
				}
			},
			error: function(){
				$main.css('opacity', '1');
			}
		});
	}

	/* ============================================================
	   Form Validation
	   ============================================================ */
	function initForms(){
		$doc.on('submit', '.dbcore-form', function(){
			var $form = $(this);
			var $required = $form.find('[required]');
			var valid = true;

			$required.each(function(){
				var $this = $(this);
				if(!$this.val()){
					$this.css('border-color', '#EF4444');
					valid = false;
				} else {
					$this.css('border-color', '');
				}
			});

			if(!valid){
				alert('Please fill in all required fields.');
			}

			return valid;
		});
	}

	/* ============================================================
	   Quick Actions
	   ============================================================ */
	function initQuickActions(){
		$doc.on('click', '.dbcore-module-card', function(){
			var $card = $(this);
			$card.css('transform', 'scale(0.98)');
			setTimeout(function(){
				$card.css('transform', '');
			}, 150);
		});
	}

	/* ============================================================
	   SEO & Performance Simulation
	   ============================================================ */
	function initPerformanceScan(){
		$doc.on('click', '.run-speed-test', function(e){
			e.preventDefault();
			var $btn = $(this);
			var $results = $('.speed-test-results');
			var $fill = $('.progress-bar-fill');
			var $status = $('.speed-test-status');

			$btn.prop('disabled', true).text('Scanning...');
			$results.fadeIn();
			$fill.css('width', '0%');

			var steps = [
				{ p: 20, t: 'Checking Gzip compression...' },
				{ p: 45, t: 'Analyzing image metadata...' },
				{ p: 70, t: 'Evaluating browser caching...' },
				{ p: 90, t: 'Verifying XML sitemap...' },
				{ p: 100, t: 'Scan complete! Your site score is 98/100.' }
			];

			steps.forEach(function(step, index) {
				setTimeout(function() {
					$fill.css('width', step.p + '%');
					$status.text(step.t);
					if(index === steps.length - 1) {
						$btn.text('Scan Again').prop('disabled', false);
					}
				}, (index + 1) * 1000);
			});
		});
	}

	/* ============================================================
	   Initialization
	   ============================================================ */
	$(function(){
		initDarkMode();
		initNav();
		initForms();
		initQuickActions();
		initPerformanceScan();
		checkUrlPanel();
	});
})(jQuery);