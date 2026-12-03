/*
 * contact.js
 * Contact page: send the message with AJAX.
 */

$(function () {

    $('#contactForm').on('submit', function (event) {
        event.preventDefault();

        var form = $(this);
        var button = form.find('button[type="submit"]');

        if (!checkRequiredFields(form)) {
            showFormMessage(form, 'Please fill in all fields.', 'error');
            return;
        }

        setButtonLoading(button, true);

        $.post('ajax/send-message.php', form.serialize(), function (response) {
            setButtonLoading(button, false);

            if (response.success) {
                form[0].reset();
                showFormMessage(form, response.message, 'success');
            } else {
                showFormMessage(form, response.message, 'error');
            }
        }, 'json');
    });

});
