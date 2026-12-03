/*
 * checkout.js
 * Checkout page: send the order with AJAX.
 */

$(function () {

    $('#checkoutForm').on('submit', function (event) {
        event.preventDefault();

        var form = $(this);
        var button = form.find('button[type="submit"]');

        if (!checkRequiredFields(form)) {
            showFormMessage(form, 'Please fill in all required fields.', 'error');
            return;
        }

        setButtonLoading(button, true);

        $.post('ajax/place-order.php', form.serialize(), function (response) {
            if (response.success) {
                window.location.href = response.redirect;
            } else {
                setButtonLoading(button, false);
                showFormMessage(form, response.message, 'error');
            }
        }, 'json');
    });

});
