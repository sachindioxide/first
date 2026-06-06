/* Contact Form Manager – admin JS */
(function ($) {
    'use strict';

    $(function () {

        /* ── Expand / collapse long messages ── */
        $(document).on('click', '.cfm-toggle-msg', function (e) {
            e.preventDefault();
            var $this  = $(this);
            var $short = $this.siblings('.cfm-msg-short');
            var $full  = $this.siblings('.cfm-msg-full');

            if ($full.is(':visible')) {
                $full.hide();
                $short.show();
                $this.text('more');
            } else {
                $short.hide();
                $full.show();
                $this.text('less');
            }
        });

        /* ── Send Test Email ── */
        $('#cfm-test-email-btn').on('click', function () {
            var $btn    = $(this);
            var $result = $('#cfm-test-result');
            var to      = $.trim($('#cfm-test-email-to').val());

            if (!to) { $result.css('color', 'red').text('Enter a recipient email first.'); return; }

            $btn.prop('disabled', true).text('Sending…');
            $result.css('color', '').text('');

            $.post(cfmAdmin.ajax_url, {
                action: 'cfm_send_test_email',
                nonce:  cfmAdmin.nonce_test_mail,
                to:     to,
            }, function (res) {
                if (res.success) {
                    $result.css('color', 'green').text('✓ ' + res.data.message);
                } else {
                    $result.css('color', 'red').text('✗ ' + (res.data ? res.data.message : 'Unknown error.'));
                }
            }).fail(function () {
                $result.css('color', 'red').text('✗ Network error.');
            }).always(function () {
                $btn.prop('disabled', false).text('Send Test Email');
            });
        });

        /* ── CSV Export ── */
        $('#cfm-export-btn').on('click', function () {
            var rawData = $('#cfm-csv-data').text();
            if (!rawData) return;

            var rows;
            try { rows = JSON.parse(rawData); } catch (err) { alert('Could not read submission data.'); return; }

            var headers = ['ID', 'Name', 'Email', 'Phone', 'Message', 'Date', 'IP Address'];
            var csvRows = [headers.map(csvEscape).join(',')];

            $.each(rows, function (i, row) {
                csvRows.push([
                    row.id,
                    row.name,
                    row.email,
                    row.phone,
                    row.message,
                    row.submitted_at,
                    row.ip_address,
                ].map(csvEscape).join(','));
            });

            var blob = new Blob([csvRows.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            var url  = URL.createObjectURL(blob);
            var link = document.createElement('a');
            link.href     = url;
            link.download = 'cfm-submissions-' + today() + '.csv';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        });

        function csvEscape(val) {
            val = (val === null || val === undefined) ? '' : String(val);
            if (/[",\r\n]/.test(val)) {
                val = '"' + val.replace(/"/g, '""') + '"';
            }
            return val;
        }

        function today() {
            var d = new Date();
            return d.getFullYear() + '-'
                + String(d.getMonth() + 1).padStart(2, '0') + '-'
                + String(d.getDate()).padStart(2, '0');
        }
    });
}(jQuery));
