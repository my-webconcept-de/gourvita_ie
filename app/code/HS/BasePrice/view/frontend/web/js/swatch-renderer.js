 define(['jquery', 'underscore', 'jquery-ui-modules/widget'], function ($, _) {
    'use strict';
    var basePriceTextSelector = '.base-price-text';
    return function(swatchRenderer) {
        $.widget('hs_baseprice.swatchRenderer', swatchRenderer, {
            options: {
                basePriceTextSelector: basePriceTextSelector
            },
            _initializeOptions: function() {
                this._super();
                var $widget = this;
                var $product = $widget.element.parents($widget.options.selectorProduct);

                this.options.parentProductBasePrice = $product.find(basePriceTextSelector).html();
            },
            _UpdatePrice: function() {
                this._super();

                this._reloadBasePriceText();
            },
            _reloadBasePriceText: function() {
                var $widget = this;
                var $product = $widget.element.parents($widget.options.selectorProduct);
                var $productPrice = $product.find(this.options.selectorProductPrice);
                var options = _.object(_.keys($widget.optionsMap), {});
                
                if ($widget.options.jsonConfig.isEnabledBasePrice == false) {
                    return;
                }
                
                $widget.element.find('.' + $widget.options.classes.attributeClass + '[data-option-selected]').each(function() {
                    var attributeId = $(this).attr('data-attribute-id');
                    options[attributeId] = $(this).attr('data-option-selected');
                });
                
                var basePriceText;
                var basePriceElement = $product.find(basePriceTextSelector);
                basePriceText = $widget.options.jsonConfig.basePriceTexts[_.findKey($widget.options.jsonConfig.index,
                    options)];
                if (basePriceText && basePriceText != undefined) {
                    $(basePriceElement).html(basePriceText);
                } else {
                    $(basePriceElement).html(this.options.parentProductBasePrice);
                }
            }
        });
        return $.hs_baseprice.swatchRenderer;
    };
});
