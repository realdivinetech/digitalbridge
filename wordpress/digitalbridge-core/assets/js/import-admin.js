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

        function runImportSteps(steps, index) {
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
            currentStep = index + 1;
            updateProgress();
            updateStepStatus(step, 'running');
            addLog('info', 'Starting: ' + step.replace('_', ' '));

            $.ajax({
                url: dbcore_import.ajax_url,
                type: 'POST',
                data: {
                    action: 'dbcore_run_import',
                    nonce: dbcore_import.nonce,
                    steps: [step]
                },
                timeout: 120000,
                success: function(response) {
                    if (response.success) {
                        updateStepStatus(step, 'success');
                        if (response.data.logs) {
                            $.each(response.data.logs, function(i, log) {
                                addLog(log.type, log.message, log.time);
                            });
                        }
                        if (response.data.summary) {
                            addSummary(response.data.summary);
                        }
                    } else {
                        hasError = true;
                        updateStepStatus(step, 'error');
                        var msg = response.data && response.data.message ? response.data.message : 'Unknown error';
                        addLog('error', 'Failed: ' + step + ' - ' + msg);
                    }
                    runImportSteps(steps, index + 1);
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
                    runImportSteps(steps, index + 1);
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
            runImportSteps(steps, 0);
        });

        console.log('DigitalBridge Import: Ready.');
    });

})(jQuery);
