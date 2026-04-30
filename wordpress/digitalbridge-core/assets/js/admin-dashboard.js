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
				loadPanel(panel);
			}
		});
	}

	/* ============================================================
	   AJAX Panel Loading
	   ============================================================ */
	function loadPanel(panel){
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
	   Initialize
	   ============================================================ */
	function init(){
		initNav();
		initForms();
		initQuickActions();
	}

	$doc.ready(init);

})(jQuery);