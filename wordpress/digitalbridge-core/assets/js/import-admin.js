/* global jQuery, dbcore_import */
(function( $ ) {
	'use strict';

	var $btn    = $( '#dbcore-import-btn' );
	var $log    = $( '#dbcore-import-log' );
	var $progress = $( '#dbcore-import-progress .dbcore-progress-bar__inner' );
	var $steps  = $( '.dbcore-step' );
	var $status = $( '#dbcore-import-status' );

	var totalSteps = $steps.length;
	var currentStep = 0;
	var startTime = 0;

	function addLog( type, message, time ) {
		$log.find( '.dbcore-log-placeholder' ).remove();
		var timeStr = time ? '[' + time.toFixed( 2 ) + 's] ' : '';
		var html = '<div class="dbcore-log-entry type-' + type + '">';
		html += '<span class="dbcore-log-time">' + timeStr + '</span>';
		html += message;
		html += '</div>';
		$log.append( html );
		$log.scrollTop( $log[0].scrollHeight );
	}

	function addSummary( summary ) {
		var hasErrors = summary.error > 0;
		var cls = 'dbcore-import-summary' + ( hasErrors ? ' has-errors' : '' );
		var html = '<div class="' + cls + '">';
		html += '<strong>Summary:</strong> ';
		html += summary.success + ' success, ';
		html += summary.info + ' info, ';
		html += summary.warning + ' warnings, ';
		html += summary.error + ' errors';
		html += ' | Total time: ' + summary.total_time + 's';
		html += '</div>';
		$log.append( html );
	}

	function updateStepStatus( stepName, status ) {
		var $step = $steps.filter( '[data-step="' + stepName + '"]' );
		$step.removeClass( 'pending running success error' ).addClass( status );
		$step.find( '.dbcore-step-status' )
			.removeClass( 'pending running success error' )
			.addClass( status )
			.text( status.charAt(0).toUpperCase() + status.slice(1) );
	}

	function updateProgress() {
		var pct = ( currentStep / totalSteps ) * 100;
		$progress.css( 'width', pct + '%' );
	}

	function runImportSteps( steps, index ) {
		if ( index >= steps.length ) {
			$btn.prop( 'disabled', false ).text( 'Import Complete' );
			$progress.css( 'width', '100%' );
			addLog( 'success', dbcore_import.strings.complete );
			return;
		}

		var step = steps[ index ];
		currentStep = index + 1;
		updateProgress();
		updateStepStatus( step, 'running' );
		addLog( 'info', 'Starting: ' + step.replace( '_', ' ' ) );

		$.ajax( {
			url: dbcore_import.ajax_url,
			type: 'POST',
			data: {
				action: 'dbcore_run_import',
				nonce: dbcore_import.nonce,
				steps: [ step ]
			},
			timeout: 120000,
			success: function( response ) {
				if ( response.success ) {
					updateStepStatus( step, 'success' );
					if ( response.data.logs ) {
						$.each( response.data.logs, function( i, log ) {
							addLog( log.type, log.message, log.time );
						} );
					}
					if ( response.data.summary ) {
						addSummary( response.data.summary );
					}
				} else {
					updateStepStatus( step, 'error' );
					addLog( 'error', 'Failed: ' + step + ( response.data ? ' - ' + response.data.message : '' ) );
					$btn.prop( 'disabled', false ).text( 'Import Failed - Retry' );
					addLog( 'error', '=== Import halted due to errors ===' );
					return;
				}

				runImportSteps( steps, index + 1 );
			},
			error: function( xhr ) {
				updateStepStatus( step, 'error' );
				var errorMsg = 'AJAX error on step: ' + step;
				if ( xhr.status === 0 ) {
					errorMsg += ' (Connection lost or server timeout)';
				} else if ( xhr.status === 500 ) {
					errorMsg += ' (Server error)';
				}
				addLog( 'error', errorMsg );
				$btn.prop( 'disabled', false ).text( 'Import Failed - Retry' );
				addLog( 'error', '=== Import halted due to errors ===' );
			}
		} );
	}

	$btn.on( 'click', function() {
		if ( ! confirm( dbcore_import.strings.confirm ) ) {
			return;
		}

		$btn.prop( 'disabled', true ).text( dbcore_import.strings.running );
		$log.empty();
		$progress.css( 'width', '0%' );
		currentStep = 0;
		startTime = Date.now();

		var steps = [ 'media', 'styles', 'pages', 'cpt', 'sample_content', 'menus' ];

		addLog( 'info', '=== Import started ===' );
		runImportSteps( steps, 0 );
	} );

})( jQuery );
