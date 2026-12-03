/*
 * main.js
 * Code used on every page: mobile menu, AJAX setup and small helpers.
 */

$(function () {

    // ----- Send our security token with every AJAX request -----
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // ----- If any AJAX request fails (server error, no internet...) -----
    $(document).ajaxError(function () {
        showToast('Something went wrong. Please try again.', 'error');
        $('button[disabled]').each(function () {
            if ($(this).data('original-text')) {
                setButtonLoading($(this), false);
            }
        });
    });

    // ----- Mobile menu: open / close -----
    $('#menuToggle').on('click', function () {
        $('#mainNav').toggleClass('open');
    });

});


/*
 * Show a small pop-up message at the bottom of the screen.
 * type can be 'success' or 'error'
 */
function showToast(message, type) {
    var toast = $('#toast');

    toast.text(message)
        .removeClass('toast-success toast-error')
        .addClass('toast-' + (type || 'success'))
        .addClass('show');

    clearTimeout(window.toastTimer);
    window.toastTimer = setTimeout(function () {
        toast.removeClass('show');
    }, 3000);
}

/*
 * Show a message inside a form (for example "Wrong password").
 */
function showFormMessage(form, message, type) {
    form.find('.form-message')
        .text(message)
        .removeClass('is-success is-error')
        .addClass(type === 'success' ? 'is-success' : 'is-error')
        .show();
}

/*
 * Check that all "required" fields in a form are filled in.
 * Adds a red border to empty fields. Returns true if everything is OK.
 */
function checkRequiredFields(form) {
    var allFilled = true;

    form.find('[required]').each(function () {
        var field = $(this);

        if ($.trim(field.val()) === '') {
            field.addClass('input-error');
            allFilled = false;
        } else {
            field.removeClass('input-error');
        }
    });

    return allFilled;
}

/*
 * Update the number on the cart icon in the menu.
 */
function updateCartCount(count) {
    $('#cartCount').text(count);
}

/*
 * Turn a button into a "loading" button while waiting for the server.
 */
function setButtonLoading(button, isLoading) {
    if (isLoading) {
        button.data('original-text', button.html());
        button.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Please wait...');
    } else {
        button.prop('disabled', false).html(button.data('original-text'));
    }
}
