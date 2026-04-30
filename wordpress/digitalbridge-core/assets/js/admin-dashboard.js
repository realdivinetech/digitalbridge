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
	   Import Functionality
	   ============================================================ */
	function initImport(){
		var $btn = $('#dbcore-import-btn');
		if(!$btn.length) return;

		var steps = ['media', 'styles', 'pages', 'cpt', 'sample_content', 'menus'];
		var currentStep = 0;
		var $progress = $('#dbcore-import-progress .dbcore-progress-bar__inner');
		var $log = $('#dbcore-import-log');

		function addLog(type, message){
			var time = '[' + (Date.now() / 1000).toFixed(3) + 's] ';
			var cls = type === 'error' ? 'color:#EF4444' : (type === 'success' ? 'color:#10B981' : 'color:#94A3B8');
			$log.append('<div style="' + cls + '">' + time + message + '</div>');
			$log[0].scrollTop = $log[0].scrollHeight;
		}

		function runStep(index){
			if(index >= steps.length){
				$btn.prop('disabled', false).text('Import Complete');
				addLog('success', 'Import complete!');
				return;
			}

			var step = steps[index];
			var pct = ((index + 1) / steps.length) * 100;
			$progress.css('width', pct + '%');

			addLog('info', 'Starting: ' + step.replace('_', ' '));

			$.ajax({
				url: dbcoreAdmin.ajax_url,
				type: 'POST',
				data: {
					action: 'dbcore_run_import',
					nonce: dbcoreAdmin.nonce,
					steps: [step]
				},
				timeout: 120000,
				success: function(response){
					if(response.success){
						addLog('success', 'Completed: ' + step);
					} else {
						addLog('error', 'Failed: ' + step + (response.data ? ' - ' + response.data.message : ''));
					}
					runStep(index + 1);
				},
				error: function(){
					addLog('error', 'AJAX error on step: ' + step);
					runStep(index + 1);
				}
			});
		}

		$btn.on('click', function(){
			if(!confirm(dbcoreAdmin.strings.confirm || 'This will import content from the React manifest. Continue?')) return;

			$btn.prop('disabled', true).text(dbcoreAdmin.strings.running || 'Running...');
			$log.empty();
			$progress.css('width', '0%');
			runStep(0);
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
		initImport();
		initForms();
		initQuickActions();
	}

	$doc.ready(init);

})(jQuery);