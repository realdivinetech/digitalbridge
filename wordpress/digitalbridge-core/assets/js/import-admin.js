/* global jQuery, dbcore_import */
(function($) {
    'use strict';

    window.dbcoreImportStart = function(btn) {
        var $button = $(btn);
        var confirmMsg = dbcore_import && dbcore_import.strings && dbcore_import.strings.confirm ? dbcore_import.strings.confirm : 'This will import content from the React manifest. Continue?';
        
        if (!confirm(confirmMsg)) {
            console.log('Import cancelled by user.');
            return false;
        }
        
        console.log('Import confirmed, starting...');
        
        $button.prop('disabled', true).html('<span class="dashicons dashicons-update spin"></span> Importing...');
        
        var $log = $('#dbcore-import-log');
        var $progress = $('#dbcore-import-progress .dbcore-progress-bar__inner');
        var $summary = $('#dbcore-import-summary');
        var $steps = $('.dbcore-step');
        
        $log.empty();
        $log.append('<div class="dbcore-log-placeholder"></div>');
        $summary.hide();
        $progress.css('width', '0%');
        
        $steps.each(function() {
            $(this).removeClass('running success error').addClass('pending');
            $(this).find('.dbcore-step-status').removeClass('running success error').addClass('pending').text('Pending');
        });
        
        if (typeof dbcore_import === 'undefined') {
            console.error('dbcore_import not defined!');
            var errorMsg = dbcore_import && dbcore_import.strings && dbcore_import.strings.error ? dbcore_import.strings.error : 'Error: Import configuration missing. Please reload the page.';
            alert(errorMsg);
            $button.prop('disabled', false).html('<span class="dashicons dashicons-upload"></span> Start Import');
            return false;
        }
        
        var steps = ['media', 'styles', 'pages', 'cpt', 'sample_content', 'menus'];
        var currentStep = 0;
        var hasError = false;
        var mediaBatchSize = 5;
        
        function addLog(type, message) {
            if (!$log || !$log.length) return;
            $log.find('.dbcore-log-placeholder').remove();
            var html = '<div class="dbcore-log-entry type-' + type + '">';
            html += '<span class="dashicons dashicons-' + (type === 'success' ? 'yes-alt' : type === 'error' ? 'dismiss' : 'info-outline') + '"></span> ';
            html += message;
            html += '</div>';
            $log.append(html);
            $log.scrollTop($log[0].scrollHeight);
        }
        
        function runImportSteps(stepsArr, index, offset) {
            if (index >= stepsArr.length) {
                $button.prop('disabled', false).html('<span class="dashicons dashicons-yes-alt"></span> Complete');
                $progress.css('width', '100%');
                addLog('info', '=== Import Complete ===');
                console.log('Import finished. Errors: ' + hasError);
                return;
            }

            var step = stepsArr[index];
            offset = offset || 0;
            currentStep = index + 1;
            
            // Update UI
            var pct = Math.round((currentStep / stepsArr.length) * 100);
            $progress.css('width', pct + '%');
            
            var $stepEl = $steps.filter('[data-step="' + step + '"]');
            $stepEl.removeClass('pending running success error').addClass('running');
            $stepEl.find('.dbcore-step-status').removeClass('pending running success error').addClass('running').text('Running');
            
            if (offset === 0) {
                addLog('info', 'Starting: ' + step);
            }

            // Build AJAX data
            var ajaxData = {
                action: 'dbcore_run_import',
                nonce: dbcore_import.nonce,
                steps: [step]
            };

            // Add chunking for media
            if (step === 'media') {
                ajaxData.offset = offset;
                ajaxData.limit = mediaBatchSize;
            }

            console.log('Step: ' + step + ' offset: ' + offset);

            $.ajax({
                url: dbcore_import.ajax_url,
                type: 'POST',
                data: ajaxData,
                timeout: 120000,
                success: function(response) {
                    console.log('Response for ' + step + ':', response);
                    
                    if (response.success) {
                        // Show logs from server
                        if (response.data && response.data.logs) {
                            $.each(response.data.logs, function(i, log) {
                                addLog(log.type, log.message);
                            });
                        }
                        
                        // Check for more media chunks
                        if (step === 'media' && response.data && response.data.steps && response.data.steps.media && response.data.steps.media.has_more === true) {
                            var nextOffset = offset + mediaBatchSize;
                            console.log('More media to process, offset: ' + nextOffset);
                            runImportSteps(stepsArr, index, nextOffset);
                            return;
                        }
                        
                        $stepEl.removeClass('pending running success error').addClass('success');
                        $stepEl.find('.dbcore-step-status').removeClass('pending running success error').addClass('success').text('Success');
                    } else {
                        hasError = true;
                        $stepEl.removeClass('pending running success error').addClass('error');
                        $stepEl.find('.dbcore-step-status').removeClass('pending running success error').addClass('error').text('Error');
                        var msg = response.data && response.data.message ? response.data.message : 'Unknown error';
                        addLog('error', 'Failed: ' + step + ' - ' + msg);
                        console.error('Import step failed:', msg);
                    }
                    
                    // Next step
                    runImportSteps(stepsArr, index + 1, 0);
                },
                error: function(xhr, status, error) {
                    hasError = true;
                    $stepEl.removeClass('pending running success error').addClass('error');
                    $stepEl.find('.dbcore-step-status').removeClass('pending running success error').addClass('error').text('Error');
                    addLog('error', 'AJAX error: ' + step + ' - ' + status + ' ' + error);
                    console.error('AJAX error:', status, error);
                    runImportSteps(stepsArr, index + 1, 0);
                }
            });
        }
        
        addLog('info', '=== Starting Import ===');
        console.log('Starting import with nonce: ' + dbcore_import.nonce);
        runImportSteps(steps, 0, 0);
        
        return false;
    };

    // Log when ready
    $(document).ready(function() {
        if (typeof dbcore_import !== 'undefined') {
            console.log('DigitalBridge Import ready. Nonce:', dbcore_import.nonce);
            
            // Attach click handler to the import button
            $('#dbcore-import-btn').on('click', function(e) {
                e.preventDefault();
                var $button = $(this);
                var confirmMsg = dbcore_import && dbcore_import.strings && dbcore_import.strings.confirm ? dbcore_import.strings.confirm : 'This will import content from the React manifest. Continue?';
                
                if (!confirm(confirmMsg)) {
                    console.log('Import cancelled by user.');
                    return false;
                }
                
                console.log('Import confirmed, starting...');
                
                $button.prop('disabled', true).html('<span class="dashicons dashicons-update spin"></span> Importing...');
                
                var $log = $('#dbcore-import-log');
                var $progress = $('#dbcore-import-progress .dbcore-progress-bar__inner');
                var $summary = $('#dbcore-import-summary');
                var $steps = $('.dbcore-step');
                
                $log.empty();
                $log.append('<div class="dbcore-log-placeholder"></div>');
                $summary.hide();
                $progress.css('width', '0%');
                
                $steps.each(function() {
                    $(this).removeClass('running success error').addClass('pending');
                    $(this).find('.dbcore-step-status').removeClass('running success error').addClass('pending').text('Pending');
                });
                
                var steps = ['media', 'styles', 'pages', 'cpt', 'sample_content', 'menus'];
                var currentStep = 0;
                var hasError = false;
                var mediaBatchSize = 5;
                
                function addLog(type, message) {
                    if (!$log || !$log.length) return;
                    $log.find('.dbcore-log-placeholder').remove();
                    var html = '<div class="dbcore-log-entry type-' + type + '">';
                    html += '<span class="dashicons dashicons-' + (type === 'success' ? 'yes-alt' : type === 'error' ? 'dismiss' : 'info-outline') + '"></span> ';
                    html += message;
                    html += '</div>';
                    $log.append(html);
                    $log.scrollTop($log[0].scrollHeight);
                }
                
                function runImportSteps(stepsArr, index, offset) {
                    if (index >= stepsArr.length) {
                        $button.prop('disabled', false).html('<span class="dashicons dashicons-yes-alt"></span> Complete');
                        $progress.css('width', '100%');
                        addLog('info', '=== Import Complete ===');
                        console.log('Import finished. Errors: ' + hasError);
                        return;
                    }

                    var step = stepsArr[index];
                    offset = offset || 0;
                    currentStep = index + 1;
                    
                    // Update UI
                    var pct = Math.round((currentStep / stepsArr.length) * 100);
                    $progress.css('width', pct + '%');
                    
                    var $stepEl = $steps.filter('[data-step="' + step + '"]');
                    $stepEl.removeClass('pending running success error').addClass('running');
                    $stepEl.find('.dbcore-step-status').removeClass('pending running success error').addClass('running').text('Running');
                    
                    if (offset === 0) {
                        addLog('info', 'Starting: ' + step);
                    }

                    // Build AJAX data
                    var ajaxData = {
                        action: 'dbcore_run_import',
                        nonce: dbcore_import.nonce,
                        steps: [step]
                    };

                    // Add chunking for media
                    if (step === 'media') {
                        ajaxData.offset = offset;
                        ajaxData.limit = mediaBatchSize;
                    }

                    console.log('Step: ' + step + ' offset: ' + offset);

                    $.ajax({
                        url: dbcore_import.ajax_url,
                        type: 'POST',
                        data: ajaxData,
                        timeout: 120000,
                        success: function(response) {
                            console.log('Response for ' + step + ':', response);
                            
                            if (response.success) {
                                // Show logs from server
                                if (response.data && response.data.logs) {
                                    $.each(response.data.logs, function(i, log) {
                                        addLog(log.type, log.message);
                                    });
                                }
                                
                                // Check for more media chunks
                                if (step === 'media' && response.data && response.data.steps && response.data.steps.media && response.data.steps.media.has_more === true) {
                                    var nextOffset = offset + mediaBatchSize;
                                    console.log('More media to process, offset: ' + nextOffset);
                                    runImportSteps(stepsArr, index, nextOffset);
                                    return;
                                }
                                
                                $stepEl.removeClass('pending running success error').addClass('success');
                                $stepEl.find('.dbcore-step-status').removeClass('pending running success error').addClass('success').text('Success');
                            } else {
                                hasError = true;
                                $stepEl.removeClass('pending running success error').addClass('error');
                                $stepEl.find('.dbcore-step-status').removeClass('pending running success error').addClass('error').text('Error');
                                var msg = response.data && response.data.message ? response.data.message : 'Unknown error';
                                addLog('error', 'Failed: ' + step + ' - ' + msg);
                                console.error('Import step failed:', msg);
                            }
                            
                            // Next step
                            runImportSteps(stepsArr, index + 1, 0);
                        },
                        error: function(xhr, status, error) {
                            hasError = true;
                            $stepEl.removeClass('pending running success error').addClass('error');
                            $stepEl.find('.dbcore-step-status').removeClass('pending running success error').addClass('error').text('Error');
                            addLog('error', 'AJAX error: ' + step + ' - ' + status + ' ' + error);
                            console.error('AJAX error:', status, error);
                            runImportSteps(stepsArr, index + 1, 0);
                        }
                    });
                }
                
                addLog('info', '=== Starting Import ===');
                console.log('Starting import with nonce: ' + dbcore_import.nonce);
                runImportSteps(steps, 0, 0);
            });
        } else {
            console.error('DigitalBridge Import: dbcore_import NOT defined!');
        }
    });

})(jQuery);