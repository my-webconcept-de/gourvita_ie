require(['jquery'],
    function($){
        "use strict";

        var fullSize = function() {
            this._initstate = false;
            this._fs_elements = null;

            this._init = function() {
                var _that = this;

                if(false !== _that._initstate) {
                    return false;
                }

                _that._fs_elements = $('.pushtofullsize');

                if(_that._fs_elements.length < 1) {
                    return false;
                }

                $('html, body').on('resize', function() {
                    _that._fs_elements.each(function(i, el) {
                        var fe = $(el);

                        if(fe.hasClass('notfullsize-lg') && $('body').hasClass('device-lg')) {
                            fe.attr('style', null);
                            return false;
                        } else if(fe.hasClass('notfullsize-md') && $('body').hasClass('device-md')) {
                            fe.attr('style', null);
                            return false;
                        } else if(fe.hasClass('notfullsize-sm') && $('body').hasClass('device-sm')) {
                            fe.attr('style', null);
                            return false;
                        } else if(fe.hasClass('notfullsize-xs') && $('body').hasClass('device-xs')) {
                            fe.attr('style', null);
                            return false;
                        }

                        //outer
                        if(fe.hasClass('fullsize-outer3')) {
                            if(!fe.hasClass('fullsize-width-only')) {
                                fe.parent().parent().parent().outerHeight(fe.parent().parent().parent().parent().innerHeight());
                            }
                            if(!fe.hasClass('fullsize-height-only')) {
                                fe.parent().parent().parent().outerWidth(fe.parent().parent().parent().parent().innerWidth());
                            }
                        }

                        if(fe.hasClass('fullsize-outer2') || fe.hasClass('fullsize-outer3')) {
                            if(!fe.hasClass('fullsize-width-only')) {
                                fe.parent().parent().outerHeight(fe.parent().parent().parent().innerHeight());
                            }
                            if(!fe.hasClass('fullsize-height-only')) {
                                fe.parent().parent().outerWidth(fe.parent().parent().parent().innerWidth());
                            }
                        }

                        if(fe.hasClass('fullsize-outer') || fe.hasClass('fullsize-outer2') || fe.hasClass('fullsize-outer3')) {
                            if(!fe.hasClass('fullsize-width-only')) {
                                fe.parent().outerHeight(fe.parent().parent().innerHeight());
                            }
                            if(!fe.hasClass('fullsize-height-only')) {
                                fe.parent().outerWidth(fe.parent().parent().innerWidth());
                            }
                        }

                        //self
                        if(!fe.hasClass('fullsize-width-only')) {
                            fe.outerHeight(fe.parent().innerHeight());
                        }
                        if(!fe.hasClass('fullsize-height-only')) {
                            fe.outerWidth(fe.parent().innerWidth());
                        }

                        //inner
                        if(fe.hasClass('fullsize-inner') || fe.hasClass('fullsize-inner2') || fe.hasClass('fullsize-inner3')) {
                            if(!fe.hasClass('fullsize-width-only')) {
                                fe.children().outerHeight(fe.innerHeight());
                            }
                            if(!fe.hasClass('fullsize-height-only')) {
                                fe.children().outerWidth(fe.innerWidth());
                            }
                        }
                        if(fe.hasClass('fullsize-inner2') || fe.hasClass('fullsize-inner3')) {
                            fe.children().each(function(i,cld) {
                                var cld = $(cld);
                                if(!fe.hasClass('fullsize-width-only')) {
                                    cld.children().outerHeight(fe.innerHeight());
                                }
                                if(!fe.hasClass('fullsize-height-only')) {
                                    cld.children().outerWidth(fe.innerWidth());
                                }

                                if(fe.hasClass('fullsize-inner3')) {
                                    cld.children().each(function(i,scld) {
                                        var scld = $(scld);
                                        if(!fe.hasClass('fullsize-width-only')) {
                                            scld.children().outerHeight(fe.innerHeight());
                                        }
                                        if(!fe.hasClass('fullsize-height-only')) {
                                            scld.children().outerWidth(fe.innerWidth());
                                        }
                                    })
                                }
                            })
                        }
                    });
                }).resize();

                _that._initstate = true;
            };

            this._init();
        };

        new fullSize();
    }
);