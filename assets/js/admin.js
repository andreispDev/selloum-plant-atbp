/*
 * admin.js
 * All JavaScript for the admin panel.
 */

$(function () {

    // ----- Send our security token with every AJAX request -----
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    });

    $(document).ajaxError(function () {
        showToast('Something went wrong. Please try again.', 'error');
    });

    // ----- Mobile: open / close the side menu -----
    $('#sidebarToggle').on('click', function (event) {
        event.stopPropagation();
        $('#sidebar').toggleClass('open');
    });

    // Close the side menu when tapping outside of it
    $('.admin-main').on('click', function () {
        $('#sidebar').removeClass('open');
    });

    // ----- Orders table: click anywhere on a row to open the order -----
    $('.clickable-row').on('click', function () {
        window.location.href = $(this).data('href');
    });


    /* =====================================================
       Products
       ===================================================== */

    // Delete a product
    $('.delete-product').on('click', function () {
        var button = $(this);
        var productName = button.data('name');

        if (!confirm('Delete "' + productName + '"? This cannot be undone.')) {
            return;
        }

        $.post('ajax/delete-product.php', { id: button.data('id') }, function (response) {
            if (response.success) {
                button.closest('tr').fadeOut(200, function () {
                    $(this).remove();
                });
                showToast(response.message, 'success');
            } else {
                showToast(response.message, 'error');
            }
        }, 'json');
    });

    // Show a preview of the chosen photo before saving
    $('#image').on('change', function () {
        var file = this.files[0];
        if (!file) {
            return;
        }

        var reader = new FileReader();
        reader.onload = function (event) {
            $('#imagePreview').attr('src', event.target.result).removeClass('hidden');
            $('#imagePlaceholder').addClass('hidden');
        };
        reader.readAsDataURL(file);
    });


    /* =====================================================
       Orders
       ===================================================== */

    // Change an order's status (saved right away)
    $('#orderStatus').on('change', function () {
        var select = $(this);

        if (select.val() === 'Cancelled' && !confirm('Cancel this order? The items will be put back in stock.')) {
            window.location.reload();
            return;
        }

        $.post('ajax/update-order-status.php', {
            id: select.data('order-id'),
            status: select.val()
        }, function (response) {
            showToast(response.message, response.success ? 'success' : 'error');
        }, 'json');
    });


    /* =====================================================
       Messages
       ===================================================== */

    $('.mark-read').on('click', function () {
        var button = $(this);

        $.post('ajax/message-action.php', { id: button.data('id'), action: 'read' }, function (response) {
            if (response.success) {
                button.closest('.message-card').removeClass('is-unread');
                button.remove();
            }
        }, 'json');
    });

    $('.delete-message').on('click', function () {
        var button = $(this);

        if (!confirm('Delete this message?')) {
            return;
        }

        $.post('ajax/message-action.php', { id: button.data('id'), action: 'delete' }, function (response) {
            if (response.success) {
                button.closest('.message-card').fadeOut(200, function () {
                    $(this).remove();
                });
                showToast(response.message, 'success');
            }
        }, 'json');
    });

});


/*
 * Show a small pop-up message at the bottom of the screen.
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
