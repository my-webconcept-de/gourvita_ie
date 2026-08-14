var config = {
    deps: [
        "js/squarepusher",
        "js/fullsize",
        "js/amasty"
    ],
    config: {
        mixins: {
            "mage/collapsible": {
                "js/mage/collapsible-mixin": true
            },
            "Magento_Checkout/js/action/set-payment-information": {
                "js/mixin-set-payment-information": true
            },
            "Magento_Checkout/js/action/place-order": {
                "js/mixin-place-order": true
            }
        }
    },
    map: {
        "*": {
            "menu": "js/mage/menu-custom"
        }
    }
};
