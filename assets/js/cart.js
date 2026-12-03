/*
 * cart.js
 * Cart page: change quantity and remove items without reloading.
 */

$(function () {

    // Put the new totals on the page
    function updateTotals(response) {
        $('#cartSubtotal').text(response.subtotal);
        $('#cartShipping').text(response.shipping);
        $('#cartTotal').text(response.total);
        updateCartCount(response.cart_count);
    }

    // ----- Quantity changed -----
    $('.cart-quantity').on('change', function () {
        var input = $(this);
        var row = input.closest('.cart-item');

        $.post('ajax/update-cart.php', {
            key: row.data('key'),
            quantity: input.val()
        }, function (response) {
            if (!response.success) {
                showToast(response.message, 'error');
                return;
            }

            input.val(response.quantity);
            row.find('.cart-line-total').text(response.line_total);
            updateTotals(response);
        }, 'json');
    });

    // ----- Remove button clicked -----
    $('.remove-item').on('click', function () {
        var row = $(this).closest('.cart-item');

        $.post('ajax/remove-from-cart.php', { key: row.data('key') }, function (response) {
            if (response.is_empty) {
                // Nothing left: reload to show the "cart is empty" message
                window.location.reload();
                return;
            }

            row.fadeOut(200, function () {
                row.remove();
            });
            updateTotals(response);
            showToast(response.message, 'success');
        }, 'json');
    });

});
