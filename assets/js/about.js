/*
 * about.js
 * About page: open and close the FAQ answers.
 */

$(function () {

    $('.faq-question').on('click', function () {
        var item = $(this).closest('.faq-item');

        item.toggleClass('open');
        item.find('.faq-answer').slideToggle(200);
    });

});
