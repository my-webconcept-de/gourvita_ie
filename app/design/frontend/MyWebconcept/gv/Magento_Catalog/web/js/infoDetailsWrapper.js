define(['jquery'], function($) {
    var infoDetailsWrapper = {
        imageContainer: null,
        groupsContainer: null,

        thresholdCL: null,
        thresholdRS: null,

        init: function (imageContainer, groupsContainer) {
            if(imageContainer.length == 0 || groupsContainer.length == 0) {
                return;
            }

            this.imageContainer = imageContainer;
            this.groupsContainer = groupsContainer;

            var that = this;

            $('.data.item.title > a.data.switch', that.groupsContainer).on('click', function() {
                if(null !== that.thresholdCL) {
                    clearTimeout(that.thresholdCL);
                    that.thresholdCL = null;
                }
                that.thresholdCL = setTimeout(function () {
                    that.proportionalHandler();
                }, 100);
            });

            $('body', 'html').on('resize', function() {
                if(null !== that.thresholdRS) {
                    clearTimeout(that.thresholdRS);
                    that.thresholdRS = null;
                }
                that.thresholdRS = setTimeout(function () {
                    that.proportionalHandler();
                }, 100);
            }).resize();
        },

        proportionalHandler: function() {
            this.groupsContainer.attr('style', null);
            var useImgHeight = this.imageContainer.width();

            if(this.groupsContainer.height() >= useImgHeight) {
                useImgHeight = this.groupsContainer.height();
            } else {
                this.groupsContainer.height(useImgHeight);
            }

            this.imageContainer.height(useImgHeight);
        }
    };

    return infoDetailsWrapper;
});