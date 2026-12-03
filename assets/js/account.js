/*
 * account.js
 * Account page: switch between Log in / Create account, and send the forms with AJAX.
 */

$(function () {

    // ----- Tabs -----
    $('.auth-tab').on('click', function () {
        $('.auth-tab').removeClass('active');
        $(this).addClass('active');

        $('.auth-form').addClass('hidden');
        $($(this).data('target')).removeClass('hidden');
    });

    // ----- Send a form to the server -----
    function submitAuthForm(form, url) {
        var button = form.find('button[type="submit"]');

        if (!checkRequiredFields(form)) {
            showFormMessage(form, 'Please fill in all fields.', 'error');
            return;
        }

        setButtonLoading(button, true);

        $.post(url, form.serialize(), function (response) {
            if (response.success) {
                showFormMessage(form, response.message, 'success');
                window.location.href = response.redirect;
            } else {
                setButtonLoading(button, false);
                showFormMessage(form, response.message, 'error');
            }
        }, 'json');
    }

    $('#loginForm').on('submit', function (event) {
        event.preventDefault();
        submitAuthForm($(this), 'ajax/login.php');
    });

    $('#registerForm').on('submit', function (event) {
        event.preventDefault();
        submitAuthForm($(this), 'ajax/register.php');
    });

});
