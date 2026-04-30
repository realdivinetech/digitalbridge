/* global jQuery, dbcore_import */
(function($) {
    'use strict';

    $(document).ready(function() {
        if (typeof dbcore_import === 'undefined') {
            console.error('DigitalBridge Import: dbcore_import not defined. Check wp_localize_script.');
            return;
        }

        var currentStep = 0;
        var hasError = false;
        var mediaBatchSize = 5;

        var $body = $(document.body);
        var $btn = $('#dbcore-import-btn');
        var $log = $('#dbcore-import-log');
        var $progress = $('#dbcore-import-progress .dbcore-progress-bar__inner');
        var $summary = $('#dbcore-import-summary');
        var $steps = $('.dbcore-step');
        var totalSteps = $steps.length;

        if (!$btn.length) {
            console.warn('DigitalBridge Import: Import button not found on DOM ready. Panel may be loaded via AJAX.');
        }

        function refreshSelectors() {
            $btn = $('#dbcore-import-btn');
            $log = $('#dbcore-import-log');
            $progress = $('#dbcore-import-progress .dbcore-progress-bar__inner');
            $summary = $('#dbcore-import-summary');
            $steps = $('.dbcore-step');
            if (!$btn || !$btn.length) return;
            totalSteps = $steps.length;
        }

        function addLog(type, message, time) {
            if (!$log || !$log.length) return;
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
            if (!$summary || !$summary.length) return;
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
            if (!$steps || !$steps.length) return;
            var $step = $steps.filter('[data-step="' + stepName + '"]');
            $step.removeClass('pending running success error').addClass(status);
            var label = status.charAt(0).toUpperCase() + status.slice(1);
            $step.find('.dbcore-step-status').removeClass('pending running success error').addClass(status).text(label);
        }

        function updateProgress() {
            if (!$progress || !$progress.length) return;
            var pct = Math.round((currentStep / totalSteps) * 100);
            $progress.css('width', pct + '%');
        }

        function runImportSteps(steps, index, offset) {
            if (index >= steps.length) {
                if ($btn && $btn.length) {
                    if (hasError) {
                        $btn.prop('disabled', false).html('<span class="dashicons dashicons-warning"></span> Complete with Errors');
                    } else {
                        $btn.prop('disabled', false).html('<span class="dashicons dashicons-yes-alt"></span> Import Complete');
                    }
                }
                if ($progress && $progress.length) $progress.css('width', '100%');
                addLog('info', '=== Import finished ===');
                return;
            }

            var step = steps[index];
            offset = offset || 0;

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

                        if (step === 'media' && response.data?.steps?.media?.has_more === true) {
                            var nextOffset = offset + mediaBatchSize;
                            runImportSteps(steps, index, nextOffset);
                            return;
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

        $body.on('click', '#dbcore-import-btn', function() {
            if (!confirm(dbcore_import.strings.confirm)) {
                return;
            }

            refreshSelectors();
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
