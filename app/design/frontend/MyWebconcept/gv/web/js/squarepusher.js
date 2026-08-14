require(['jquery'],
    function($){
        "use strict";

        var squarePusher = function() {
            this._initstate = false;
            this._squares = null;

            this._init = function() {
                var _that = this;

                if(false !== _that._initstate) {
                    return false;
                }

                _that._squares = $('.pushtosquare');

                if(_that._squares.length < 1) {
                    return false;
                }

                $('html, body').on('resize', function() {
                    _that._squares.each(function(i, el) {
                        var sq = $(el);

                        if(sq.hasClass('notsquare-lg') && $('body').hasClass('device-lg')) {
                            sq.attr('style', null);
                            return false;
                        } else if(sq.hasClass('notsquare-md') && $('body').hasClass('device-md')) {
                            sq.attr('style', null);
                            return false;
                        } else if(sq.hasClass('notsquare-sm') && $('body').hasClass('device-sm')) {
                            sq.attr('style', null);
                            return false;
                        } else if(sq.hasClass('notsquare-xs') && $('body').hasClass('device-xs')) {
                            sq.attr('style', null);
                            return false;
                        }

                        var hvalue = sq.outerWidth();
                        if(sq.hasClass('pushbyparent')) {
                            hvalue = sq.parent().outerWidth();
                        }

                        sq.outerHeight(hvalue);
                    });
                }).resize();

                _that._initstate = true;
            };

            this._init();
        };

        new squarePusher();
    }
);