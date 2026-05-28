/**
 * WP Inquiry Form — front-end AJAX handler.
 * Depends on jQuery (loaded by WordPress core).
 */
(function ($) {
    'use strict';

    var $form, $notice, $submit;

    function init() {
        $form   = $('#wp-inquiry-form');
        $notice = $form.siblings('.wp-inquiry-notice');
        $submit = $form.find('.wp-inquiry-submit');

        $form.on('submit', handleSubmit);
    }

    function handleSubmit(e) {
        e.preventDefault();
        clearErrors();

        var data = {
            action:  'inquiry_submit',
            nonce:   wpInquiry.nonce,
            name:    $form.find('[name="name"]').val().trim(),
            email:   $form.find('[name="email"]').val().trim(),
            subject: $form.find('[name="subject"]').val().trim(),
            message: $form.find('[name="message"]').val().trim(),
        };

        $submit.prop('disabled', true).text('Sending…');

        $.ajax({
            url:    wpInquiry.ajaxUrl,
            method: 'POST',
            data:   data,
        })
        .done(function (res) {
            if (res.success) {
                showNotice(res.data.message, 'success');
                $form[0].reset();
            } else {
                if (res.data && res.data.errors) {
                    showFieldErrors(res.data.errors);
                } else {
                    showNotice(res.data.message || 'Something went wrong.', 'error');
                }
            }
        })
        .fail(function () {
            showNotice('Network error. Please try again.', 'error');
        })
        .always(function () {
            $submit.prop('disabled', false).text('Send Message');
        });
    }

    function showNotice(message, type) {
        $notice
            .removeClass('success error')
            .addClass(type)
            .text(message)
            .fadeIn(200);
    }

    function showFieldErrors(errors) {
        $.each(errors, function (field, message) {
            $form.find('[data-field="' + field + '"]').text(message).show();
        });
    }

    function clearErrors() {
        $notice.hide().removeClass('success error');
        $form.find('.wp-inquiry-error').text('').hide();
    }

    $(document).ready(init);

}(jQuery));
