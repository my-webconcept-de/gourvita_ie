require([
    'jquery',
    'Amasty_GdprFrontendUi/js/model/cookie'
], function ($, cookieModel) {
    'use strict';

    $('body').on('amcookie_save amcookie_allow', function (event) {
        if (cookieModel.isCookieAllowed('dwin')) {
            if (window.location.href.search(/success/) == -1) {
                $('<script>').attr('type', 'text/javascript')
                .attr('id', 'dwin')
                .attr('async', true)
                .attr('defer', true)
                .attr('src', 'https://www.dwin1.com/14403.js')
                .appendTo('head');
            }
        }
    });
});