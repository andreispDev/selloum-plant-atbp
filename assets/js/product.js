/*
 * product.js
 * Product details page: "Add to cart" button.
 */

$(function () {

    $('#addToCartForm').on('submit', function (event) {
        event.preventDefault();

        var form = $(this);
        var button = form.find('button[type="submit"]');

        if (!checkRequiredFields(form)) {
            showToast('Please choose a size first.', 'error');
            return;
        }

        setButtonLoading(button, true);

        $.post('ajax/add-to-cart.php', form.serialize(), function (response) {
            setButtonLoading(button, false);

            if (response.success) {
                updateCartCount(response.cart_count);
                showToast(response.message, 'success');
            } else {
                showToast(response.message, 'error');
            }
        }, 'json');
    });

});
