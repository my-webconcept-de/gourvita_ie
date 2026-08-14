var config = {
    config: {
        mixins: {
            'Magento_ConfigurableProduct/js/configurable': {
                'HS_BasePrice/js/configurable': true
            },
            'Magento_Swatches/js/swatch-renderer': {
                'HS_BasePrice/js/swatch-renderer': true
            }
        }
    }
};