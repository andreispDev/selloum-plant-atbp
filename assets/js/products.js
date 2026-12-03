/*
 * products.js
 * Shop page: filter by category, sort and change page without reloading.
 */

$(function () {

    // Remember what the customer picked
    var filters = {
        category: $('#categoryFilter .pill.active').data('category') || '',
        sort: $('#sortSelect').val(),
        page: 1
    };

    // Load the product list from the server
    function loadProducts() {
        var list = $('#productList');
        list.addClass('is-loading');

        $.get('ajax/get-products.php', filters, function (html) {
            list.html(html).removeClass('is-loading');

            // Update the address bar so the page can be bookmarked / shared
            var url = 'products.php?' + $.param(filters);
            window.history.replaceState(null, '', url);
        });
    }

    // Category buttons
    $('#categoryFilter').on('click', '.pill', function () {
        $('#categoryFilter .pill').removeClass('active');
        $(this).addClass('active');

        filters.category = $(this).data('category');
        filters.page = 1;
        loadProducts();
    });

    // Sort dropdown
    $('#sortSelect').on('change', function () {
        filters.sort = $(this).val();
        filters.page = 1;
        loadProducts();
    });

    // Page numbers (they are re-created after every load, so we listen on the parent)
    $('#productList').on('click', '.page-number', function (event) {
        event.preventDefault();

        filters.page = $(this).data('page');
        loadProducts();

        $('html, body').animate({ scrollTop: $('.shop-toolbar').offset().top - 100 }, 300);
    });

});
