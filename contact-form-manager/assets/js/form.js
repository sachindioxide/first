/* Contact Form Manager – front-end form handler */
(function ($) {
    'use strict';

    $(function () {
        var $form    = $('#cfm-contact-form');
        var $msg     = $form.closest('.cfm-wrapper').find('.cfm-message');
        var $btn     = $form.find('.cfm-btn');

        $form.on('submit', function (e) {
            e.preventDefault();

            var name    = $.trim($('#cfm_name').val());
            var email   = $.trim($('#cfm_email').val());
            var phone   = $.trim($('#cfm_phone').val());
            var message = $.trim($('#cfm_message').val());

            /* Client-side validation */
            var errors = [];
            if (!name)                   errors.push('Please enter your name.');
            if (!isValidEmail(email))    errors.push('Please enter a valid email address.');
            if (!message)                errors.push('Please enter a message.');

            if (errors.length) {
                showMessage('error', errors);
                return;
            }

            $btn.prop('disabled', true).text('Sending…');
            $msg.hide();

            $.ajax({
                url:    cfmAjax.url,
                method: 'POST',
                data: {
                    action:      'cfm_submit',
                    nonce:       cfmAjax.nonce,
                    cfm_name:    name,
                    cfm_email:   email,
                    cfm_phone:   phone,
                    cfm_message: message,
                },
                success: function (res) {
                    if (res.success) {
                        showMessage('success', res.data.message);
                        $form[0].reset();
                    } else {
                        showMessage('error', res.data.errors || ['An unexpected error occurred.']);
                    }
                },
                error: function () {
                    showMessage('error', ['A network error occurred. Please try again.']);
                },
                complete: function () {
                    $btn.prop('disabled', false).text('Send Message');
                }
            });
        });

        function showMessage(type, content) {
            $msg.removeClass('cfm-success cfm-error').addClass('cfm-' + type);

            if (Array.isArray(content)) {
                var html = '<ul>';
                $.each(content, function (i, err) { html += '<li>' + $('<div>').text(err).html() + '</li>'; });
                html += '</ul>';
                $msg.html(html);
            } else {
                $msg.text(content);
            }

            $msg.show();
            $('html, body').animate({ scrollTop: $msg.offset().top - 20 }, 400);
        }

        function isValidEmail(val) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
        }
    });
}(jQuery));
