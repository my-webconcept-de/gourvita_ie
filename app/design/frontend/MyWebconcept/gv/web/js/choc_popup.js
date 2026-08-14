define([
    'jquery',
    'magnificPopup'
], function ($, magnificPopup) {
    'use strict';

    return function(config)
    {
        $('#chockeyboard-configure'+config.id).magnificPopup({
            type: 'inline',
            closeBtnInside: true
        });
    }
});