/* global jQuery, dbcore_import */
(function($) {
    'use strict';

    $(document).ready(function() {
        var $btn = $('#dbcore-import-btn');
        if (!$btn.length) {
            return;
        }
        if (typeof dbcore_import === 'undefined') {
            console.error('DigitalBridge Import: dbcore_import not defined. Check wp_localize_script.');
            return;
        }

        var $log = $('#dbcore-import-log');
        var $progress = $('#dbcore-import-progress .dbcore-progress-bar__inner');
        var $summary = $('#dbcore-import-summary');
        var $steps = $('.dbcore-step');
        var totalSteps = $steps.length;
        var currentStep = 0;
        var hasError = false;
        var mediaBatchSize = 5; // Process 5 images at a time

        function addLog(type, message, time) {
            $log.find('.dbcore-log-placeholder').remove();
            var timeStr = time ? '[' + time.toFixed(2) + 's] ' : '';
            var icon = type === 'success' ? 'yes-alt' : type === 'error' ? 'dismiss' : 'info-outline';
            var html = '<div class="dbcore-log-entry type-' + type + '">';
            html += '<span class="dashicons dashicons-' + icon + '"></span> ';
            html += '<span class="dbcore-log-time">' + timeStr + '</span> ';
            html += message;
            html += '</div>';
            $log.append(html);
            $log.scrollTop($log[0].scrollHeight);
        }

        function addSummary(summary) {
            var hasErrors = hasError || summary.error > 0;
            var cls = 'dbcore-import-summary' + (hasErrors ? ' has-errors' : ' is-success');
            var title = hasErrors ? 'Import Complete (with errors)' : 'Import Complete';
            var html = '<div class="' + cls + '">';
            html += '<strong>' + title + '</strong> ';
            html += '<span class="dashicons dashicons-yes-alt"></span> ';
            html += summary.success + ' success, ';
            html += summary.info + ' info, ';
            html += summary.warning + ' warnings, ';
            html += summary.error + ' errors ';
            html += '| Total time: ' + summary.total_time.toFixed(2) + 's';
            html += '</div>';
            $summary.html(html).show();
        }

        function updateStepStatus(stepName, status) {
            var $step = $steps.filter('[data-step="' + stepName + '"]');
            $step.removeClass('pending running success error').addClass(status);
            var label = status.charAt(0).toUpperCase() + status.slice(1);
            $step.find('.dbcore-step-status').removeClass('pending running success error').addClass(status).text(label);
        }

        function updateProgress() {
            var pct = Math.round((currentStep / totalSteps) * 100);
            $progress.css('width', pct + '%');
        }

        function runImportSteps(steps, index, offset) {
            if (index >= steps.length) {
                if (hasError) {
                    $btn.prop('disabled', false).html('<span class="dashicons dashicons-warning"></span> Complete with Errors');
                } else {
                    $btn.prop('disabled', false).html('<span class="dashicons dashicons-yes-alt"></span> Import Complete');
                }
                $progress.css('width', '100%');
                addLog('info', '=== Import finished ===');
                return;
            }

            var step = steps[index];
            offset = offset || 0;

            // Update UI only on first chunk of a step
            if (offset === 0) {
                currentStep = index + 1;
                updateProgress();
                updateStepStatus(step, 'running');
                addLog('info', 'Starting: ' + step.replace('_', ' '));
            }

            var ajaxData = {
                action: 'dbcore_run_import',
                nonce: dbcore_import.nonce,
                steps: [step]
            };

            // Add chunking params for media step
            if (step === 'media') {
                ajaxData.offset = offset;
                ajaxData.limit = mediaBatchSize;
            }

            $.ajax({
                url: dbcore_import.ajax_url,
                type: 'POST',
                data: ajaxData,
                timeout: 120000,
                success: function(response) {
                    if (response.success) {
                        if (response.data.logs) {
                            $.each(response.data.logs, function(i, log) {
                                addLog(log.type, log.message, log.time);
                            });
                        }
                        if (response.data.summary) {
                            addSummary(response.data.summary);
                        }

                        // Check if we need more chunks for media
                        if (step === 'media' && response.data.steps && response.data.steps.media) {
                            var mediaResult = response.data.steps.media;
                            // If we imported anything in this chunk, try the next chunk
                            // The PHP side will return success:true even if chunk is smaller than limit
                            // We use a simple heuristic: if logs contain "Processing media chunk", keep going
                            // Better: PHP could return 'has_more'
                            var logText = JSON.stringify(response.data.logs);
                            if (logText.indexOf('Processing media chunk') !== -1 && logText.indexOf('total') !== -1) {
                                var nextOffset = offset + mediaBatchSize;
                                // Extract total from log if possible to be precise
                                var totalMatch = logText.match(/of (\d+) total/);
                                if (totalMatch && nextOffset < parseInt(totalMatch[1])) {
                                    runImportSteps(steps, index, nextOffset);
                                    return;
                                }
                            }
                        }

                        updateStepStatus(step, 'success');
                    } else {
                        hasError = true;
                        updateStepStatus(step, 'error');
                        var msg = response.data && response.data.message ? response.data.message : 'Unknown error';
                        addLog('error', 'Failed: ' + step + ' - ' + msg);
                    }
                    runImportSteps(steps, index + 1, 0);
                },
                error: function(xhr) {
                    hasError = true;
                    updateStepStatus(step, 'error');
                    var errorMsg = 'AJAX error on step: ' + step;
                    if (xhr.status === 0) {
                        errorMsg += ' (Connection lost or server timeout)';
                    } else if (xhr.status === 500) {
                        errorMsg += ' (Server error)';
                    }
                    addLog('error', errorMsg);
                    runImportSteps(steps, index + 1, 0);
                }
            });
        }

        $btn.on('click', function() {
            if (!confirm(dbcore_import.strings.confirm)) {
                return;
            }
            hasError = false;
            $btn.prop('disabled', true).html('<span class="dashicons dashicons-update spin"></span> ' + dbcore_import.strings.running);
            $log.empty();
            $summary.hide();
            $progress.css('width', '0%');
            currentStep = 0;

            $steps.each(function() {
                $(this).removeClass('running success error').addClass('pending');
                $(this).find('.dbcore-step-status').removeClass('running success error').addClass('pending').text('Pending');
            });

            var steps = ['media', 'styles', 'pages', 'cpt', 'sample_content', 'menus'];
            addLog('info', '=== Import started ===');
            runImportSteps(steps, 0, 0);
        });

        console.log('DigitalBridge Import: Ready.');
    });

})(jQuery);
