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
