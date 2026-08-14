({
    "optimize": "uglify2",
    "generateSourceMaps": true,
    "wrapShim": true,
    "inlineText": true,
    "paths": {
        "jquery/validate": "jquery/jquery.validate",
        "jquery/file-uploader": "Mageplaza_Core/lib/fileUploader/jquery.fileuploader",
        "prototype": "legacy-build.min",
        "jquery/jquery.cookie": "js-cookie/cookie-wrapper",
        "jquery/jquery-storageapi": "js-storage/storage-wrapper",
        "text": "requirejs/text",
        "domReady": "requirejs/domReady",
        "spectrum": "jquery/spectrum/spectrum",
        "tinycolor": "jquery/spectrum/tinycolor",
        "jquery-ui-modules": "jquery/ui-modules",
        "ui/template": "Magento_Ui/templates",
        "cardinaljsSandbox": "empty:",
        "cardinaljs": "empty:",
        "mageplaza/core/jquery/popup": "Mageplaza_Core/js/jquery.magnific-popup.min",
        "mageplaza/core/owl.carousel": "Mageplaza_Core/js/owl.carousel.min",
        "mageplaza/core/bootstrap": "Mageplaza_Core/js/bootstrap.min",
        "mpIonRangeSlider": "Mageplaza_Core/js/ion.rangeSlider.min",
        "touchPunch": "Mageplaza_Core/js/jquery.ui.touch-punch.min",
        "mpDevbridgeAutocomplete": "Mageplaza_Core/js/jquery.autocomplete.min",
        "mgzNumberCounter": "Magezon_PageBuilder/js/number-counter",
        "mgzFotorama": "Magezon_PageBuilder/vendor/fotorama/fotorama",
        "mgzSlider": "Magezon_PageBuilder/js/slider",
        "mgzOwlSlider": "Magezon_Builder/js/carousel",
        "braintreePayPalCheckout": "empty:",
        "braintreeHostedFields": "empty:",
        "braintreeDataCollector": "empty:",
        "braintreeThreeDSecure": "empty:",
        "braintreeApplePay": "empty:",
        "braintreeGooglePay": "empty:",
        "braintreeVenmo": "empty:",
        "braintreeAch": "empty:",
        "braintreeLpm": "empty:",
        "googlePayLibrary": "empty:",
        "braintreePayPalInContextCheckout": "empty:",
        "googleMaps": "empty:"
    },
    "shim": {
        "jquery/jquery-migrate": {
            "deps": [
                "jquery",
                "mute_migrate"
            ]
        },
        "mage/adminhtml/backup": {
            "deps": [
                "prototype"
            ]
        },
        "mage/captcha": {
            "deps": [
                "prototype"
            ]
        },
        "mage/new-gallery": {
            "deps": [
                "jquery"
            ]
        },
        "jquery/ui": {
            "deps": [
                "jquery"
            ]
        },
        "matchMedia": {
            "exports": "mediaCheck"
        },
        "magnifier/magnifier": {
            "deps": [
                "jquery"
            ]
        },
        "vimeo/player": {
            "exports": "Player"
        },
        "Magento_Checkout/js/model/totals": {
            "deps": [
                "Magento_Customer/js/customer-data"
            ]
        },
        "chartjs/chartjs-adapter-moment": {
            "deps": [
                "moment"
            ]
        },
        "chartjs/es6-shim.min": [],
        "tiny_mce_6/tinymce.min": {
            "exports": "tinyMCE"
        },
        "Magento_PageBuilder/js/resource/slick/slick": {
            "deps": [
                "jquery"
            ]
        },
        "Magento_PageBuilder/js/resource/jarallax/jarallax-video": {
            "deps": [
                "jarallax-wrapper",
                "vimeoWrapper"
            ]
        },
        "cardinaljs": {
            "exports": "Cardinal"
        },
        "cardinaljsSandbox": {
            "exports": "Cardinal"
        },
        "vimeoAPI": [],
        "Magento_ProductVideo/js/load-player": {
            "deps": [
                "vimeoWrapper"
            ]
        },
        "mageplaza/core/jquery/popup": {
            "deps": [
                "jquery"
            ]
        },
        "mageplaza/core/owl.carousel": {
            "deps": [
                "jquery"
            ]
        },
        "mageplaza/core/bootstrap": {
            "deps": [
                "jquery"
            ]
        },
        "mpIonRangeSlider": {
            "deps": [
                "jquery"
            ]
        },
        "mpDevbridgeAutocomplete": {
            "deps": [
                "jquery"
            ]
        },
        "touchPunch": {
            "deps": [
                "jquery",
                "jquery-ui-modules/core",
                "jquery-ui-modules/mouse",
                "jquery-ui-modules/widget"
            ]
        },
        "mgz.owlcarousel": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_Core/js/owl.carousel.min": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_Core/js/jquery-scrolltofixed-min": {
            "deps": [
                "jquery"
            ]
        },
        "jarallax": {
            "exports": "jarallax",
            "deps": [
                "jquery"
            ]
        },
        "jarallaxVideo": {
            "deps": [
                "jarallax"
            ]
        },
        "waypoints": {
            "deps": [
                "jarallax",
                "jquery"
            ]
        },
        "magezonBuilder": {
            "deps": [
                "waypoints",
                "mage/bootstrap"
            ]
        },
        "Magezon_Builder/js/magezon-builder": {
            "deps": [
                "jquery",
                "waypoints",
                "mage/bootstrap"
            ]
        },
        "Magezon_Builder/js/carousel": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_Builder/js/countdown": {
            "deps": [
                "jquery"
            ]
        },
        "dialogsManager": {
            "exports": "DialogsManager"
        },
        "Magezon_PageBuilder/vendor/fotorama/fotorama": {
            "deps": [
                "jquery"
            ]
        },
        "mgzOwlSlider": {
            "deps": [
                "jquery"
            ]
        },
        "mgzSlider": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_PageBuilder/js/common": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_PageBuilder/js/flickr": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_PageBuilder/js/gallery": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_PageBuilder/js/instagram": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_PageBuilder/js/number-counter": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_PageBuilder/js/photoswipe": {
            "deps": [
                "jquery"
            ]
        },
        "Magezon_PageBuilder/js/slider": {
            "deps": [
                "jquery"
            ]
        },
        "magnificPopup": {
            "deps": [
                "jquery"
            ]
        },
        "jquery.simplexml": {
            "deps": [
                "jquery"
            ]
        },
        "ias": {
            "deps": [
                "jquery"
            ]
        },
        "mage/tabs": {
            "deps": [
                "toggles_accordions_tabs"
            ]
        },
        "Morphext": {
            "deps": [
                "jquery"
            ]
        },
        "toggles_accordions_tabs": {
            "deps": [
                "jquery"
            ]
        },
        "Alert": {
            "deps": [
                "jquery"
            ]
        },
        "Button": {
            "deps": [
                "jquery"
            ]
        },
        "Dropdown": {
            "deps": [
                "jquery"
            ]
        },
        "flexslider": {
            "deps": [
                "jquery"
            ]
        },
        "stellar": {
            "deps": [
                "jquery"
            ]
        },
        "jquery_important": {
            "deps": [
                "jquery"
            ]
        },
        "jquery_transition": {
            "deps": [
                "jquery"
            ]
        },
        "fullpagescroll": {
            "deps": [
                "jquery",
                "full_page"
            ]
        },
        "Instafeed": {
            "deps": [
                "jquery"
            ]
        },
        "shufflejs": {
            "deps": [
                "polyfill"
            ]
        },
        "instagramFeed": {
            "deps": [
                "jquery"
            ]
        },
        "instagramFeedBasic": {
            "deps": [
                "jquery"
            ]
        },
        "jqueryTouch": {
            "deps": [
                "jquery",
                "jquery-ui-modules/mouse",
                "jquery-ui-modules/widget",
                "jquery/validate"
            ]
        },
        "owl_carousel": {
            "deps": [
                "jquery"
            ]
        },
        "owl_config": {
            "deps": [
                "jquery",
                "owl_carousel"
            ]
        },
        "owlAjax": {
            "deps": [
                "jquery",
                "owl_carousel",
                "owl_config"
            ]
        },
        "productPage": {
            "deps": [
                "jquery"
            ]
        },
        "Magento_PageBuilder/js/utils/map": {
            "deps": [
                "googleMaps"
            ]
        }
    },
    "map": {
        "*": {
            "directoryRegionUpdater": "Magento_Directory/js/region-updater",
            "ko": "knockoutjs/knockout",
            "knockout": "knockoutjs/knockout",
            "mageUtils": "mage/utils/main",
            "rjsResolver": "mage/requirejs/resolver",
            "jquery-ui-modules/core": "jquery/ui-modules/core",
            "jquery-ui-modules/accordion": "jquery/ui-modules/widgets/accordion",
            "jquery-ui-modules/autocomplete": "jquery/ui-modules/widgets/autocomplete",
            "jquery-ui-modules/button": "jquery/ui-modules/widgets/button",
            "jquery-ui-modules/datepicker": "jquery/ui-modules/widgets/datepicker",
            "jquery-ui-modules/dialog": "jquery/ui-modules/widgets/dialog",
            "jquery-ui-modules/draggable": "jquery/ui-modules/widgets/draggable",
            "jquery-ui-modules/droppable": "jquery/ui-modules/widgets/droppable",
            "jquery-ui-modules/effect-blind": "jquery/ui-modules/effects/effect-blind",
            "jquery-ui-modules/effect-bounce": "jquery/ui-modules/effects/effect-bounce",
            "jquery-ui-modules/effect-clip": "jquery/ui-modules/effects/effect-clip",
            "jquery-ui-modules/effect-drop": "jquery/ui-modules/effects/effect-drop",
            "jquery-ui-modules/effect-explode": "jquery/ui-modules/effects/effect-explode",
            "jquery-ui-modules/effect-fade": "jquery/ui-modules/effects/effect-fade",
            "jquery-ui-modules/effect-fold": "jquery/ui-modules/effects/effect-fold",
            "jquery-ui-modules/effect-highlight": "jquery/ui-modules/effects/effect-highlight",
            "jquery-ui-modules/effect-scale": "jquery/ui-modules/effects/effect-scale",
            "jquery-ui-modules/effect-pulsate": "jquery/ui-modules/effects/effect-pulsate",
            "jquery-ui-modules/effect-shake": "jquery/ui-modules/effects/effect-shake",
            "jquery-ui-modules/effect-slide": "jquery/ui-modules/effects/effect-slide",
            "jquery-ui-modules/effect-transfer": "jquery/ui-modules/effects/effect-transfer",
            "jquery-ui-modules/effect": "jquery/ui-modules/effect",
            "jquery-ui-modules/menu": "jquery/ui-modules/widgets/menu",
            "jquery-ui-modules/mouse": "jquery/ui-modules/widgets/mouse",
            "jquery-ui-modules/position": "jquery/ui-modules/position",
            "jquery-ui-modules/progressbar": "jquery/ui-modules/widgets/progressbar",
            "jquery-ui-modules/resizable": "jquery/ui-modules/widgets/resizable",
            "jquery-ui-modules/selectable": "jquery/ui-modules/widgets/selectable",
            "jquery-ui-modules/slider": "jquery/ui-modules/widgets/selectmenu",
            "jquery-ui-modules/sortable": "jquery/ui-modules/widgets/sortable",
            "jquery-ui-modules/spinner": "jquery/ui-modules/widgets/spinner",
            "jquery-ui-modules/tabs": "jquery/ui-modules/widgets/tabs",
            "jquery-ui-modules/tooltip": "jquery/ui-modules/widgets/tooltip",
            "jquery-ui-modules/widget": "jquery/ui-modules/widget",
            "jquery-ui-modules/timepicker": "jquery/timepicker",
            "vimeo": "vimeo/player",
            "vimeoWrapper": "vimeo/vimeo-wrapper",
            "rowBuilder": "Magento_Theme/js/row-builder",
            "toggleAdvanced": "mage/toggle",
            "translateInline": "mage/translate-inline",
            "sticky": "mage/sticky",
            "tabs": "mage/tabs",
            "collapsible": "mage/collapsible",
            "dropdownDialog": "mage/dropdown",
            "dropdown": "mage/dropdowns",
            "accordion": "mage/accordion",
            "loader": "mage/loader",
            "tooltip": "mage/tooltip",
            "deletableItem": "mage/deletable-item",
            "itemTable": "mage/item-table",
            "fieldsetControls": "mage/fieldset-controls",
            "fieldsetResetControl": "mage/fieldset-controls",
            "redirectUrl": "mage/redirect-url",
            "loaderAjax": "mage/loader",
            "menu": "js/mage/menu-custom",
            "popupWindow": "mage/popup-window",
            "validation": "mage/validation/validation",
            "breadcrumbs": "Magento_Theme/js/view/breadcrumbs",
            "jquery/ui": "jquery/compat",
            "cookieStatus": "Magento_Theme/js/cookie-status",
            "checkoutBalance": "Magento_Customer/js/checkout-balance",
            "address": "Magento_Customer/js/address",
            "changeEmailPassword": "Magento_Customer/js/change-email-password",
            "passwordStrengthIndicator": "Magento_Customer/js/password-strength-indicator",
            "zxcvbn": "Magento_Customer/js/zxcvbn",
            "addressValidation": "Magento_Customer/js/addressValidation",
            "showPassword": "Magento_Customer/js/show-password",
            "Magento_Customer/address": "Magento_Customer/js/address",
            "Magento_Customer/change-email-password": "Magento_Customer/js/change-email-password",
            "globalSessionLoader": "Magento_Customer/js/customer-global-session-loader.js",
            "escaper": "Magento_Security/js/escaper",
            "quickSearch": "Magento_Search/js/form-mini",
            "Magento_Search/form-mini": "Magento_Search/js/form-mini",
            "priceBox": "Magento_Catalog/js/price-box",
            "priceOptionDate": "Magento_Catalog/js/price-option-date",
            "priceOptionFile": "Magento_Catalog/js/price-option-file",
            "priceOptions": "Magento_Catalog/js/price-options",
            "priceUtils": "Magento_Catalog/js/price-utils",
            "compareList": "Magento_Catalog/js/list",
            "relatedProducts": "Magento_Catalog/js/related-products",
            "upsellProducts": "Magento_Catalog/js/upsell-products",
            "productListToolbarForm": "Magento_Catalog/js/product/list/toolbar",
            "catalogGallery": "Magento_Catalog/js/gallery",
            "catalogAddToCart": "Magento_Catalog/js/catalog-add-to-cart",
            "addToCart": "Magento_Msrp/js/msrp",
            "catalogSearch": "Magento_CatalogSearch/form-mini",
            "creditCardType": "Magento_Payment/js/cc-type",
            "Magento_Payment/cc-type": "Magento_Payment/js/cc-type",
            "giftMessage": "Magento_Sales/js/gift-message",
            "ordersReturns": "Magento_Sales/js/orders-returns",
            "Magento_Sales/gift-message": "Magento_Sales/js/gift-message",
            "Magento_Sales/orders-returns": "Magento_Sales/js/orders-returns",
            "discountCode": "Magento_Checkout/js/discount-codes",
            "shoppingCart": "Magento_Checkout/js/shopping-cart",
            "regionUpdater": "Magento_Checkout/js/region-updater",
            "sidebar": "Magento_Checkout/js/sidebar",
            "checkoutLoader": "Magento_Checkout/js/checkout-loader",
            "checkoutData": "Magento_Checkout/js/checkout-data",
            "proceedToCheckout": "Magento_Checkout/js/proceed-to-checkout",
            "requireCookie": "Magento_Cookie/js/require-cookie",
            "cookieNotices": "Magento_Cookie/js/notices",
            "downloadable": "Magento_Downloadable/js/downloadable",
            "Magento_Downloadable/downloadable": "Magento_Downloadable/js/downloadable",
            "bundleOption": "Magento_Bundle/bundle",
            "priceBundle": "Magento_Bundle/js/price-bundle",
            "slide": "Magento_Bundle/js/slide",
            "productSummary": "Magento_Bundle/js/product-summary",
            "giftOptions": "Magento_GiftMessage/js/gift-options",
            "Magento_GiftMessage/gift-options": "Magento_GiftMessage/js/gift-options",
            "uiElement": "Magento_Ui/js/lib/core/element/element",
            "uiCollection": "Magento_Ui/js/lib/core/collection",
            "uiComponent": "Magento_Ui/js/lib/core/collection",
            "uiClass": "Magento_Ui/js/lib/core/class",
            "uiEvents": "Magento_Ui/js/lib/core/events",
            "uiRegistry": "Magento_Ui/js/lib/registry/registry",
            "consoleLogger": "Magento_Ui/js/lib/logger/console-logger",
            "uiLayout": "Magento_Ui/js/core/renderer/layout",
            "buttonAdapter": "Magento_Ui/js/form/button-adapter",
            "chartJs": "chartjs/Chart.min",
            "chart.js": "chartjs/Chart.min",
            "tinymce": "tiny_mce_6/tinymce.min",
            "wysiwygAdapter": "mage/adminhtml/wysiwyg/tiny_mce/tinymceAdapter",
            "pageCache": "Magento_PageCache/js/page-cache",
            "captcha": "Magento_Captcha/js/captcha",
            "Magento_Captcha/captcha": "Magento_Captcha/js/captcha",
            "configurable": "Magento_ConfigurableProduct/js/configurable",
            "multiShipping": "Magento_Multishipping/js/multi-shipping",
            "orderOverview": "Magento_Multishipping/js/overview",
            "payment": "Magento_Multishipping/js/payment",
            "billingLoader": "Magento_Checkout/js/checkout-loader",
            "cartUpdate": "Magento_Checkout/js/action/update-shopping-cart",
            "multiShippingBalance": "Magento_Multishipping/js/multi-shipping-balance",
            "recentlyViewedProducts": "Magento_Reports/js/recently-viewed",
            "subscriptionStatusResolver": "Magento_Newsletter/js/subscription-status-resolver",
            "newsletterSignUp": "Magento_Newsletter/js/newsletter-sign-up",
            "slick": "Magento_PageBuilder/js/resource/slick/slick",
            "jarallax": "Magezon_Builder/js/jarallax/jarallax.min",
            "jarallaxVideo": "Magezon_Builder/js/jarallax/jarallax-video",
            "Magento_PageBuilder/js/resource/vimeo/player": "vimeo/player",
            "Magento_PageBuilder/js/resource/vimeo/vimeo-wrapper": "vimeo/vimeo-wrapper",
            "jarallax-wrapper": "Magento_PageBuilder/js/resource/jarallax/jarallax-wrapper",
            "transparent": "Magento_Payment/js/transparent",
            "Magento_Payment/transparent": "Magento_Payment/js/transparent",
            "orderReview": "Magento_Paypal/js/order-review",
            "Magento_Paypal/order-review": "Magento_Paypal/js/order-review",
            "paypalCheckout": "Magento_Paypal/js/paypal-checkout",
            "loadPlayer": "Magento_ProductVideo/js/load-player",
            "fotoramaVideoEvents": "Magento_ProductVideo/js/fotorama-add-video-events",
            "mageTranslationDictionary": "Magento_Translation/js/mage-translation-dictionary",
            "editTrigger": "mage/edit-trigger",
            "addClass": "Magento_Translation/js/add-class",
            "Magento_Translation/add-class": "Magento_Translation/js/add-class",
            "configurableVariationQty": "Magento_InventoryConfigurableProductFrontendUi/js/configurable-variation-qty",
            "taxToggle": "Magento_Weee/js/tax-toggle",
            "Magento_Weee/tax-toggle": "Magento_Weee/js/tax-toggle",
            "wishlist": "Magento_Wishlist/js/wishlist",
            "addToWishlist": "Magento_Wishlist/js/add-to-wishlist",
            "wishlistSearch": "Magento_Wishlist/js/search",
            "Magento_Checkout/template/form/element/email": "Checkout_Placeholder/template/form/element/email",
            "Amasty_Checkout/template/form/element/email": "Checkout_Placeholder/template/form/element/email-amasty-checkout",
            "Amasty_CheckoutCore/template/form/element/email": "Checkout_Placeholder/template/form/element/email-amasty-checkout",
            "Amazon_Pay/template/form/element/email": "Checkout_Placeholder/template/form/element/email-amazon-pay",
            "Amazon_Payment/template/form/element/email": "Checkout_Placeholder/template/form/element/email-amazon-payment",
            "Magento_Checkout/template/billing-address.html": "FME_CheckoutOrderAttributesFields/template/billing-address.html",
            "Magento_Checkout/template/billing-address/details.html": "FME_CheckoutOrderAttributesFields/template/billing-address/details.html",
            "Magento_Checkout/template/shipping-information/address-renderer/default.html": "FME_CheckoutOrderAttributesFields/template/shipping-information/address-renderer/default.html",
            "postComment": "Magezon_Blog/js/post/comment",
            "mgz.owlcarousel": "Magezon_Core/js/owl.carousel.min",
            "magezonBuilder": "Magezon_Builder/js/magezon-builder",
            "waypoints": "Magezon_Builder/js/waypoints/jquery.waypoints",
            "mgzTabs": "Magezon_Builder/js/tabs",
            "dialogsManager": "Magezon_PopupBuilder/js/dialogs-manager",
            "mute_migrate": "WeltPixel_FrontendOptions/js/mute_migrate",
            "magnificPopup": "WeltPixel_Quickview/js/jquery.magnific-popup.min",
            "weltpixel_quickview": "WeltPixel_Quickview/js/weltpixel_quickview",
            "jquery.simplexml": "Nathanjosiah_LayoutDebugger/js/jquery.simplexml",
            "braintree": "empty:",
            "braintreeCheckoutPayPalAdapter": "PayPal_Braintree/js/view/payment/adapter",
            "orderAttachment": "Swissup_Orderattachment/js/order-attachment",
            "tippy": "Swissup_Tippyjs/js/tippy-wrapper",
            "@popperjs/core": "Swissup_Tippyjs/js/popper",
            "twostepauthjs": "Webkul_WebApplicationFirewall/js/twostepauthjs",
            "ajaxinfinitescroll": "WeltPixel_AjaxInfiniteScroll/js/ajaxinfinitescroll",
            "ias": "WeltPixel_AjaxInfiniteScroll/js/jquery-ias.min",
            "designelements_base": "WeltPixel_DesignElements/js/designelements_base",
            "designelements_default": "WeltPixel_DesignElements/js/designelements_default",
            "toggles_accordions_tabs": "WeltPixel_DesignElements/js/toggles_accordions_tabs",
            "jRespond": "WeltPixel_DesignElements/js/canvas/jRespond",
            "Morphext": "WeltPixel_DesignElements/js/canvas/Morphext",
            "headings_blockquotes": "WeltPixel_DesignElements/js/headings_blockquotes",
            "smooth_scrolling": "WeltPixel_DesignElements/js/smooth_scrolling",
            "Alert": "WeltPixel_DesignElements/js/bootstrap/alert",
            "Button": "WeltPixel_DesignElements/js/bootstrap/button",
            "Dropdown": "WeltPixel_DesignElements/js/bootstrap/dropdown",
            "testimonialsGrid": "WeltPixel_DesignElements/js/testimonialsGrid",
            "flexslider": "WeltPixel_DesignElements/js/canvas/jquery.flexslider",
            "load_flex_slider": "WeltPixel_DesignElements/js/load_flex_slider",
            "stellar": "WeltPixel_DesignElements/js/canvas/jquery.parallax",
            "load_parallax": "WeltPixel_DesignElements/js/load_parallax",
            "jquery_important": "WeltPixel_DesignElements/js/canvas/jquery.important",
            "animations": "WeltPixel_DesignElements/js/animations",
            "aos_animation": "WeltPixel_DesignElements/js/aos",
            "jquery_transition": "WeltPixel_DesignElements/js/canvas/jquery.transition",
            "btt_button": "WeltPixel_DesignElements/js/btt_button",
            "full_page": "WeltPixel_FullPageScroll/js/jquery.fullPage",
            "scrolloverflow": "WeltPixel_FullPageScroll/js/scrolloverflow",
            "fullpagescroll": "WeltPixel_FullPageScroll/js/fullPageScroll",
            "weltpixel_gtm": "WeltPixel_GoogleTagManager/js/weltpixel_gtm",
            "weltpixel_persistentLayer": "WeltPixel_GoogleTagManager/js/weltpixel_persistentlayer",
            "Instafeed": "WeltPixel_InstagramWidget/js/Instafeed",
            "shufflejs": "WeltPixel_InstagramWidget/js/Shuffle",
            "polyfill": "WeltPixel_InstagramWidget/js/Polyfill",
            "instagramFeed": "WeltPixel_InstagramWidget/js/instagramFeed",
            "instagramFeedBasic": "WeltPixel_InstagramWidget/js/instagramFeedBasic",
            "wpFilterSelect": "WeltPixel_LayeredNavigation/js/wpFilterSelect",
            "wpShowMoreLess": "WeltPixel_LayeredNavigation/js/wpShowMoreLess",
            "wpInstantSearch": "WeltPixel_LayeredNavigation/js/wpInstantSearch",
            "jqueryTouch": "WeltPixel_LayeredNavigation/js/jqueryUiTouch",
            "owl_carousel": "WeltPixel_OwlCarouselSlider/js/owl.carousel",
            "owl_config": "WeltPixel_OwlCarouselSlider/js/owl.config",
            "owlAjax": "WeltPixel_OwlCarouselSlider/js/owlAjax",
            "navigationJs": "WeltPixel_NavigationLinks/js/navigation_js",
            "wpProductLabels": "WeltPixel_ProductLabels/js/weltpixel_productlabels",
            "productPage": "WeltPixel_ProductPage/js/productPage",
            "weltpixel_quickcart": "WeltPixel_QuickCart/js/quickcart",
            "discountCodeAjax": "WeltPixel_QuickCart/js/discount-codes-ajax",
            "arv": "WeltPixel_RecentlyViewedBar/js/arv",
            "arvAjax": "WeltPixel_RecentlyViewedBar/js/arvAjax",
            "weltpixel_searchautocomplete": "WeltPixel_SearchAutoComplete/js/searchautocomplete",
            "sociallogin": "WeltPixel_SocialLogin/js/sociallogin",
            "slReferer": "WeltPixel_SocialLogin/js/slreferer"
        }
    },
    "modules": [
        {
            "name": "bundles/shared",
            "create": true,
            "exclude": [],
            "include": [
                "jquery",
                "Magento_PageCache/js/form-key-provider",
                "js/squarepusher",
                "js/fullsize",
                "js/amasty",
                "underscore",
                "WeltPixel_DesignElements/js/aos",
                "domReady",
                "mage/template",
                "domReady!",
                "text",
                "js-cookie/js.cookie",
                "mage/ie-class-fixer",
                "WeltPixel_DesignElements/js/canvas/jRespond",
                "Magezon_Builder/js/vimeo",
                "text!js-translation.json",
                "Magento_Translation/js/mage-translation-dictionary",
                "knockoutjs/knockout",
                "knockoutjs/knockout-es5",
                "Magento_Ui/js/lib/knockout/extender/observable_array",
                "mage/utils/wrapper",
                "Magento_ReCaptchaWebapiUi/js/jquery-mixin",
                "mage/common",
                "js-cookie/cookie-wrapper",
                "WeltPixel_DesignElements/js/designelements_base",
                "WeltPixel_NavigationLinks/js/navigation_js",
                "WeltPixel_ProductLabels/js/weltpixel_productlabels",
                "WeltPixel_QuickCart/js/quickcart",
                "WeltPixel_DesignElements/js/designelements_default",
                "WeltPixel_DesignElements/js/smooth_scrolling",
                "WeltPixel_DesignElements/js/bootstrap/alert",
                "WeltPixel_DesignElements/js/testimonialsGrid",
                "WeltPixel_DesignElements/js/bootstrap/dropdown",
                "WeltPixel_DesignElements/js/bootstrap/button",
                "WeltPixel_DesignElements/js/btt_button",
                "WeltPixel_FrontendOptions/js/mute_migrate",
                "Magezon_Builder/js/waypoints/jquery.waypoints",
                "Magezon_PageBuilder/js/common",
                "mage/smart-keyboard-handler",
                "WeltPixel_DesignElements/js/canvas/Morphext",
                "WeltPixel_DesignElements/js/headings_blockquotes",
                "WeltPixel_DesignElements/js/canvas/jquery.flexslider",
                "WeltPixel_DesignElements/js/load_flex_slider",
                "WeltPixel_DesignElements/js/canvas/jquery.parallax",
                "WeltPixel_DesignElements/js/canvas/jquery.important",
                "WeltPixel_DesignElements/js/animations",
                "WeltPixel_DesignElements/js/canvas/jquery.transition",
                "WeltPixel_DesignElements/js/load_parallax",
                "mage/apply/scripts",
                "mage/apply/main",
                "mage/mage",
                "Magento_Theme/js/theme",
                "mage/cookies",
                "mage/translate",
                "Magento_Ui/js/lib/registry/registry",
                "text!ui/template/modal/modal-popup.html",
                "text!ui/template/modal/modal-slide.html",
                "text!ui/template/modal/modal-custom.html",
                "jquery/ui-modules/version",
                "jquery/ui-modules/widget",
                "jquery/ui-modules/keycode",
                "jquery/ui-modules/safe-active-element",
                "jquery/ui-modules/unique-id",
                "jquery/ui-modules/widgets/tabs",
                "WeltPixel_DesignElements/js/toggles_accordions_tabs",
                "Magento_Ui/js/lib/key-codes",
                "jquery/z-index",
                "knockoutjs/knockout-fast-foreach",
                "knockoutjs/knockout-repeat",
                "jquery/jquery-migrate",
                "Magento_Ui/js/lib/core/events",
                "Magento_Ui/js/lib/knockout/extender/bound-nodes",
                "Magento_Ui/js/lib/knockout/bindings/mage-init",
                "Magento_Ui/js/lib/knockout/bindings/datepicker",
                "Magento_Ui/js/lib/knockout/bindings/fadeVisible",
                "Swissup_DeliveryDate/js/mixin/utils/misc-mixin",
                "text!ui/template/tooltip/tooltip.html",
                "mage/utils/strings",
                "mage/utils/arrays",
                "mage/utils/objects",
                "mage/utils/compare",
                "mage/utils/misc",
                "mage/utils/template",
                "mage/utils/main",
                "Magento_Ui/js/core/renderer/types",
                "Magento_Ui/js/lib/knockout/bindings/optgroup",
                "Magento_Ui/js/lib/core/storage/local",
                "Magento_Ui/js/lib/logger/message-pool",
                "Magento_Ui/js/lib/logger/logger-utils",
                "Magento_Ui/js/lib/logger/levels-pool",
                "Magento_Ui/js/lib/logger/logger",
                "Magento_Ui/js/lib/logger/console-output-handler",
                "Magento_Ui/js/lib/core/class",
                "Magento_Ui/js/lib/knockout/template/observable_source",
                "jquery/ui-modules/data",
                "jquery/ui-modules/disable-selection",
                "jquery/ui-modules/focusable",
                "jquery/ui-modules/form",
                "spectrum",
                "tinycolor",
                "jquery/ui-modules/ie",
                "jquery/ui-modules/labels",
                "jquery/ui-modules/jquery-patch",
                "jquery/ui-modules/plugin",
                "jquery/ui-modules/scroll-parent",
                "jquery/ui-modules/safe-blur",
                "jquery/ui-modules/tabbable",
                "jquery/ui-modules/core",
                "Magento_Ui/js/modal/modal",
                "Magento_Ui/js/modal/confirm",
                "mage/dataPost",
                "Magento_Ui/js/lib/knockout/template/loader",
                "Magento_Ui/js/lib/knockout/template/renderer",
                "Magento_Ui/js/lib/knockout/bindings/i18n",
                "Magento_Ui/js/lib/knockout/bindings/range",
                "Magento_Ui/js/lib/knockout/bindings/keyboard",
                "Magento_Ui/js/lib/knockout/bindings/after-render",
                "Magento_Ui/js/lib/knockout/bindings/autoselect",
                "Magento_Ui/js/lib/knockout/bindings/outer_click",
                "Magento_Ui/js/lib/knockout/bindings/collapsible",
                "Magento_Ui/js/lib/knockout/bindings/staticChecked",
                "Magento_Ui/js/lib/knockout/bindings/simple-checked",
                "Magento_Ui/js/lib/knockout/bindings/bind-html",
                "Magento_Ui/js/lib/knockout/bindings/tooltip",
                "Magento_Ui/js/lib/knockout/bindings/color-picker",
                "moment",
                "Magento_Ui/js/lib/logger/formatter",
                "Magento_Ui/js/lib/logger/entry",
                "Magento_Ui/js/lib/logger/entry-factory",
                "Magento_Ui/js/lib/logger/console-logger",
                "Magento_Ui/js/core/renderer/layout",
                "Magento_Ui/js/lib/knockout/template/engine",
                "Magento_Ui/js/lib/knockout/bindings/scope",
                "Magento_Ui/js/lib/view/utils/dom-observer",
                "Magento_Ui/js/lib/view/utils/bindings",
                "Magento_Ui/js/lib/view/utils/async",
                "Magento_Ui/js/lib/knockout/bindings/resizable",
                "Magento_Ui/js/lib/knockout/bindings/bootstrap",
                "Magento_Ui/js/lib/knockout/bootstrap",
                "mage/bootstrap",
                "Magento_Ui/js/core/app",
                "mage/loader",
                "Magento_PageCache/js/page-cache",
                "Magezon_Builder/js/responsive-typography",
                "Magezon_Core/js/jquery.magnific-popup.min",
                "Magento_Theme/js/cookie-status",
                "Magento_PageBuilder/js/widget-initializer",
                "Magento_Ui/js/block-loader",
                "Magento_Customer/js/section-config",
                "WeltPixel_NavigationLinks/js/tabs-mixin",
                "WeltPixel_CategoryPage/js/tabs-mixin",
                "Magento_Persistent/js/view/customer-data-mixin",
                "Swissup_Firecheckout/js/mixin/model/customer-data-mixin",
                "Nathanjosiah_LayoutDebugger/js/jquery.simplexml",
                "Nathanjosiah_LayoutDebugger/js/dump",
                "Magezon_Builder/js/jarallax/jarallax.min",
                "Magezon_Builder/js/jarallax/jarallax-video",
                "Magezon_Builder/js/parallax",
                "Magezon_Builder/js/magezon-builder",
                "text!ui/template/block-loader.html",
                "Swissup_Firecheckout/js/mixin/view/messages-mixin",
                "WeltPixel_NavigationLinks/js/menu-mixin",
                "mage/url",
                "mage/decorate",
                "Magento_Captcha/js/model/captchaList",
                "Magento_Security/js/escaper",
                "mage/storage",
                "Swissup_DeliveryDate/js/mixin/storage-mixin",
                "jquery/ui-modules/widgets/accordion",
                "jquery/ui-modules/widgets/datepicker",
                "jquery/ui-modules/widgets/mouse",
                "jquery/ui-modules/widgets/draggable",
                "jquery/ui-modules/widgets/droppable",
                "jquery/ui-modules/position",
                "jquery/ui-modules/widgets/menu",
                "jquery/ui-modules/widgets/progressbar",
                "jquery/ui-modules/widgets/autocomplete",
                "jquery/ui-modules/widgets/resizable",
                "jquery/ui-modules/widgets/selectable",
                "jquery/ui-modules/widgets/sortable",
                "jquery/ui-modules/widgets/tooltip",
                "WeltPixel_DesignElements/js/collapsible-mixin",
                "WeltPixel_CategoryPage/js/collapsible-mixin",
                "js/mage/collapsible-mixin",
                "Magento_ReCaptchaFrontendUi/js/registry",
                "Magento_ReCaptchaFrontendUi/js/ui-messages-mixin",
                "js-storage/js.storage",
                "jquery/jquery-storageapi",
                "mage/collapsible",
                "mage/tabs",
                "mage/requirejs/resolver",
                "Magento_Ui/js/lib/spinner",
                "Magento_Catalog/js/product/storage/ids-storage",
                "Swissup_Firecheckout/js/model/storage-sequence",
                "Swissup_Firecheckout/js/mixin/model/storage-mixin",
                "Magento_Customer/js/customer-data",
                "Magento_Catalog/js/product/storage/ids-storage-compare",
                "Magento_Ui/js/lib/core/element/links",
                "Magento_Ui/js/lib/core/element/element",
                "Magento_Customer/js/invalidation-processor",
                "Magento_Ui/js/lib/core/collection",
                "Magento_Catalog/js/view/compare-products",
                "Magento_Theme/js/view/messages",
                "matchMedia",
                "mage/menu",
                "jquery/ui-modules/widgets/controlgroup",
                "Magento_PaypalCaptcha/js/model/skipRefreshCaptcha",
                "Magento_PaypalCaptcha/js/view/checkout/defaultCaptcha-mixin",
                "Magento_Catalog/js/product/query-builder",
                "Magento_Catalog/js/product/storage/data-storage",
                "Magento_Catalog/js/product/storage/storage-service",
                "Magento_Catalog/js/storage-manager",
                "jquery/jquery.metadata",
                "jquery/validate",
                "mage/validation",
                "Magento_Ui/js/form/adapter/buttons",
                "Magento_Ui/js/form/adapter",
                "Magento_Ui/js/form/form",
                "jquery/ui-modules/jquery-var-for-color",
                "jquery/ui-modules/vendor/jquery-color/jquery.color",
                "jquery/ui-modules/effect",
                "jquery/ui-modules/effects/effect-blind",
                "jquery/ui-modules/effects/effect-bounce",
                "jquery/ui-modules/effects/effect-clip",
                "jquery/ui-modules/effects/effect-drop",
                "jquery/ui-modules/effects/effect-explode",
                "jquery/ui-modules/effects/effect-fade",
                "jquery/ui-modules/effects/effect-fold",
                "jquery/ui-modules/effects/effect-highlight",
                "jquery/ui-modules/effects/effect-pulsate",
                "jquery/ui-modules/effects/effect-shake",
                "jquery/ui-modules/effects/effect-slide",
                "jquery/ui-modules/effects/effect-transfer",
                "jquery/ui-modules/effects/effect-size",
                "jquery/ui-modules/effects/effect-scale",
                "jquery/ui-modules/form-reset-mixin",
                "jquery/ui-modules/widgets/selectmenu",
                "jquery/timepicker",
                "jquery/ui-modules/widgets/checkboxradio",
                "jquery/ui-modules/widgets/button",
                "jquery/ui-modules/widgets/dialog",
                "jquery/ui-modules/widgets/spinner",
                "jquery/compat",
                "js/mage/menu-custom",
                "Magento_Ui/js/model/messages",
                "Magento_Ui/js/model/messageList",
                "Magento_Customer/js/action/login",
                "Magento_Ui/js/view/messages",
                "Magento_Captcha/js/action/refresh",
                "Magento_Captcha/js/model/captcha",
                "Magento_Captcha/js/view/checkout/defaultCaptcha",
                "Magento_Captcha/js/view/checkout/loginCaptcha",
                "Magento_Customer/js/invalidation-rules/website-rule",
                "text!Magento_Ui/template/messages.html",
                "text!Magento_Captcha/template/checkout/captcha.html"
            ]
        },
        {
            "name": "bundles/cms-index-index",
            "create": true,
            "exclude": [
                "bundles/shared"
            ],
            "include": [
                "WeltPixel_SearchAutoComplete/js/searchautocomplete",
                "Magezon_Core/js/owl.carousel.min",
                "Magezon_Builder/js/carousel",
                "Magezon_PageBuilder/js/slider",
                "Magento_Customer/js/model/authentication-popup",
                "Magento_Ui/js/modal/alert",
                "Magento_Tax/js/view/checkout/minicart/subtotal/totals",
                "Magento_Msrp/js/view/checkout/minicart/subtotal/totals",
                "Magento_Catalog/js/view/image",
                "Magento_Checkout/js/sidebar",
                "mage/dropdown",
                "Magento_Checkout/js/view/minicart",
                "WeltPixel_SocialLogin/js/action/login",
                "WeltPixel_SocialLogin/js/view/authentication-popup",
                "text!WeltPixel_QuickCart/template/minicart/content.html",
                "text!WeltPixel_SocialLogin/template/authentication-popup.html"
            ]
        },
        {
            "name": "bundles/catalog-category-view",
            "create": true,
            "exclude": [
                "bundles/shared"
            ],
            "include": [
                "WeltPixel_SearchAutoComplete/js/searchautocomplete",
                "WeltPixel_CategoryPage/js/productItemActions",
                "WeltPixel_AjaxInfiniteScroll/js/jquery-ias.min",
                "Magento_Ui/js/modal/alert",
                "Magento_Customer/js/model/authentication-popup",
                "Magento_Wishlist/js/add-to-wishlist",
                "mage/accordion",
                "Magento_Cookie/js/require-cookie",
                "Magento_Catalog/js/product/list/toolbar",
                "Magento_Tax/js/view/checkout/minicart/subtotal/totals",
                "Magento_Msrp/js/view/checkout/minicart/subtotal/totals",
                "Magento_Catalog/js/view/image",
                "Magento_Checkout/js/sidebar",
                "mage/dropdown",
                "Magento_Checkout/js/view/minicart",
                "WeltPixel_SocialLogin/js/action/login",
                "WeltPixel_SocialLogin/js/view/authentication-popup",
                "text!WeltPixel_QuickCart/template/minicart/content.html",
                "text!WeltPixel_SocialLogin/template/authentication-popup.html",
                "vimeo",
                "vimeoWrapper",
                "Magento_PageBuilder/js/widget/video-background",
                "Magento_PageBuilder/js/content-type/row/appearance/default/widget",
                "WeltPixel_AjaxInfiniteScroll/js/ajaxinfinitescroll"
            ]
        },
        {
            "name": "bundles/catalog-product-view",
            "create": true,
            "exclude": [
                "bundles/shared"
            ],
            "include": [
                "WeltPixel_SearchAutoComplete/js/searchautocomplete",
                "Magezon_Core/js/owl.carousel.min",
                "Magezon_Builder/js/carousel",
                "Magento_Ui/js/modal/alert",
                "Magento_Cookie/js/require-cookie",
                "text!mage/gallery/gallery.html",
                "fotorama/fotorama",
                "mage/gallery/gallery",
                "WeltPixel_ProductPage/js/productPage",
                "Magento_Catalog/js/view/image",
                "mage/dropdown",
                "Magento_Customer/js/model/authentication-popup",
                "Magento_Tax/js/view/checkout/minicart/subtotal/totals",
                "Magento_Msrp/js/view/checkout/minicart/subtotal/totals",
                "Magento_Checkout/js/sidebar",
                "Magento_Checkout/js/view/minicart",
                "Magento_Review/js/process-reviews",
                "Magento_Review/js/error-placement",
                "Magento_Review/js/submit-review",
                "WeltPixel_NavigationLinks/js/breadcrumbs-mixin",
                "WeltPixel_SocialLogin/js/action/login",
                "mage/validation/validation",
                "Magento_Catalog/product/view/validation",
                "Magento_Review/js/validate-review",
                "Magento_Catalog/js/product/view/provider",
                "WeltPixel_SocialLogin/js/view/authentication-popup",
                "text!WeltPixel_QuickCart/template/minicart/content.html",
                "vimeo",
                "vimeoWrapper",
                "Mollie_Payment/js/view/instant-purchase/instant-purchase",
                "Magento_Catalog/js/product/view/product-ids",
                "Magento_Catalog/js/product/view/product-ids-resolver",
                "Magento_Catalog/js/product/view/product-info",
                "Magento_Catalog/js/product/view/product-info-resolver",
                "Magento_Catalog/js/catalog-add-to-cart",
                "Magento_Catalog/js/price-utils",
                "Magento_Catalog/js/price-box",
                "Magento_Catalog/js/gallery",
                "Magento_Theme/js/model/breadcrumb-list",
                "Magento_Theme/js/view/add-home-breadcrumb",
                "Magento_Catalog/js/product/breadcrumbs",
                "magnifier/magnifier",
                "magnifier/magnify",
                "text!Magento_Theme/templates/breadcrumbs.html",
                "Magento_Theme/js/view/breadcrumbs",
                "text!Magento_InstantPurchase/template/confirmation.html",
                "Magento_InstantPurchase/js/view/instant-purchase",
                "Magento_ProductVideo/js/load-player",
                "Magento_ProductVideo/js/fotorama-add-video-events",
                "Magento_Customer/js/view/customer",
                "Magento_Review/js/view/review",
                "text!WeltPixel_SocialLogin/template/authentication-popup.html",
                "text!Magento_InstantPurchase/template/instant-purchase.html",
                "text!ui/template/collection.html",
                "text!WeltPixel_QuickCart/template/minicart/item/default.html",
                "text!Magento_Catalog/template/product/image_with_borders.html",
                "text!Magento_Checkout/template/minicart/subtotal.html",
                "text!Magento_Checkout/template/minicart/item/price.html",
                "text!Magento_Tax/template/checkout/minicart/subtotal/totals.html"
            ]
        },
        {
            "name": "bundles/checkout-cart-index",
            "create": true,
            "exclude": [
                "bundles/shared"
            ],
            "include": [
                "WeltPixel_SearchAutoComplete/js/searchautocomplete",
                "Magezon_Core/js/owl.carousel.min",
                "Magezon_Builder/js/carousel",
                "mage/validation/validation",
                "Magento_Catalog/js/view/image",
                "mage/dropdown",
                "Magento_Customer/js/model/authentication-popup",
                "Magento_Ui/js/modal/alert",
                "Magento_Tax/js/view/checkout/minicart/subtotal/totals",
                "Magento_Msrp/js/view/checkout/minicart/subtotal/totals",
                "Magento_Checkout/js/sidebar",
                "Magento_Checkout/js/view/minicart",
                "WeltPixel_SocialLogin/js/action/login",
                "WeltPixel_SocialLogin/js/view/authentication-popup",
                "text!WeltPixel_QuickCart/template/minicart/content.html",
                "text!WeltPixel_QuickCart/template/minicart/item/default.html",
                "text!ui/template/collection.html",
                "text!Magento_Checkout/template/minicart/item/price.html",
                "text!Magento_Catalog/template/product/image_with_borders.html",
                "text!Magento_Checkout/template/minicart/subtotal.html",
                "text!Magento_Tax/template/checkout/minicart/subtotal/totals.html",
                "WeltPixel_OwlCarouselSlider/js/owl.carousel",
                "WeltPixel_OwlCarouselSlider/js/owl.config",
                "WeltPixel_CustomHeader/js/sticky-mixin",
                "Magento_Catalog/js/price-utils",
                "mage/sticky",
                "Magento_Checkout/js/proceed-to-checkout",
                "Magento_Checkout/js/discount-codes",
                "Magento_Checkout/js/shopping-cart",
                "Magento_Checkout/js/action/update-shopping-cart",
                "text!WeltPixel_SocialLogin/template/authentication-popup.html",
                "Magento_Checkout/js/model/shipping-rates-validation-rules",
                "Magento_Fedex/js/model/shipping-rates-validation-rules",
                "Magento_Fedex/js/model/shipping-rates-validator",
                "Magento_Dhl/js/model/shipping-rates-validation-rules",
                "Magento_Dhl/js/model/shipping-rates-validator",
                "Magento_OfflineShipping/js/model/shipping-rates-validation-rules/tablerate",
                "Magento_OfflineShipping/js/model/shipping-rates-validation-rules/freeshipping",
                "Magento_OfflineShipping/js/model/shipping-rates-validator/freeshipping",
                "Magento_OfflineShipping/js/model/shipping-rates-validator/tablerate",
                "Magento_OfflineShipping/js/model/shipping-rates-validation-rules/flatrate",
                "Magento_OfflineShipping/js/model/shipping-rates-validator/flatrate",
                "Magento_Usps/js/model/shipping-rates-validation-rules",
                "Magento_Usps/js/model/shipping-rates-validator",
                "Magento_Ups/js/model/shipping-rates-validation-rules",
                "Magento_Ups/js/model/shipping-rates-validator",
                "Magento_Checkout/js/checkout-data",
                "Magento_Checkout/js/model/quote",
                "Magento_InventoryInStorePickupFrontend/js/checkout-data-ext",
                "Swissup_Firecheckout/js/mixin/view/summary/abstract-total-mixin",
                "Magento_GiftMessage/js/model/gift-message",
                "Magento_GiftMessage/js/model/gift-options",
                "Swissup_Checkout/js/model/storage",
                "Swissup_CheckoutFields/js/mixin/form/element/abstract-mixin",
                "Swissup_Checkout/js/is-in-viewport",
                "Magento_Checkout/js/model/default-post-code-resolver",
                "Swissup_Firecheckout/js/mixin/model/address-converter-mixin",
                "Magento_Checkout/js/model/shipping-address/form-popup-state",
                "Magento_Checkout/js/model/postcode-validator",
                "Swissup_Firecheckout/js/mixin/model/abstract-validator-mixin",
                "Magento_InventoryInStorePickupFrontend/js/model/pickup-address-converter",
                "Magento_InventoryInStorePickupFrontend/js/model/quote-ext",
                "Swissup_Firecheckout/js/model/layout",
                "Swissup_Firecheckout/js/mixin/model/quote-mixin",
                "Magento_Tax/js/view/checkout/shipping_method/price",
                "Magento_Checkout/js/action/select-shipping-method",
                "Magento_Checkout/js/model/totals",
                "Payone_Core/js/view/checkout/summary/grand-total-mixin",
                "Magento_Checkout/js/action/select-shipping-address",
                "PayPal_Braintree/js/model/step-navigator-mixin",
                "Magento_Checkout/js/model/step-navigator",
                "Magento_Checkout/js/model/error-processor",
                "Magento_Checkout/js/model/cart/cache",
                "Payone_Core/js/model/error-processor-mixin",
                "Swissup_AddressFieldManager/js/mixin/error-processor-mixin",
                "Magento_Checkout/js/model/new-customer-address",
                "Swissup_Geoip/js/new-customer-address-mixin",
                "Magento_Checkout/js/model/address-converter",
                "Magento_Checkout/js/action/create-billing-address",
                "Magento_Checkout/js/action/select-billing-address",
                "FME_CheckoutOrderAttributesFields/js/action/create-shipping-address-mixin",
                "FME_CheckoutOrderAttributesFields/js/action/create-billing-address-mixin",
                "Magento_Checkout/js/action/select-payment-method",
                "Swissup_Firecheckout/js/mixin/action/select-billing-address-mixin",
                "Magento_Checkout/js/model/default-validation-rules",
                "Magento_Checkout/js/model/default-validator",
                "Swissup_Firecheckout/js/utils/harlem",
                "Magento_Ui/js/lib/validation/utils",
                "Magento_Ui/js/lib/validation/rules",
                "Swissup_DeliveryDate/js/validation/delivery-date-validate-date",
                "Magento_Ui/js/lib/validation/validator",
                "Magento_Ui/js/form/element/abstract",
                "Magento_Ui/js/form/element/select",
                "Magento_Ui/js/form/element/region",
                "Magento_Checkout/js/model/shipping-rate-registry",
                "Magento_Checkout/js/model/payment/method-converter",
                "Magento_Checkout/js/model/url-builder",
                "Magento_GiftMessage/js/model/url-builder",
                "Swissup_CheckoutCart/js/model/resource-url-manager-mixin",
                "Swissup_Firecheckout/js/mixin/model/resource-url-manager-mixin",
                "Swissup_Checkout/js/scroll-to-error",
                "Swissup_Firecheckout/js/mixin/model/error-processor-mixin",
                "Swissup_Taxvat/js/model/error-processor-mixin",
                "Magento_Checkout/js/model/payment/method-list",
                "Swissup_AddressValidation/js/validation-result",
                "Swissup_AddressValidation/js/error-processor-mixin",
                "Magento_GiftMessage/js/action/gift-options",
                "Magento_GiftMessage/js/view/gift-message",
                "Swissup_Firecheckout/js/model/region-serializer",
                "Swissup_Firecheckout/js/mixin/model/payment-service-mixin",
                "Magento_SalesRule/js/model/payment/discount-messages",
                "Magento_SalesRule/js/model/coupon",
                "Swissup_Firecheckout/js/utils/loader",
                "Magento_Customer/js/model/customer/address",
                "FME_CheckoutOrderAttributesFields/js/model/customer/address-mixin",
                "Magento_Customer/js/model/customer-addresses",
                "Magento_Customer/js/model/address-list",
                "Magento_Checkout/js/action/create-shipping-address",
                "Magento_Customer/js/model/customer",
                "Swissup_Firecheckout/js/mixin/model/step-navigator-mixin",
                "Magento_Checkout/js/view/summary/abstract-total",
                "Magento_Tax/js/view/checkout/summary/subtotal",
                "Magento_Weee/js/view/checkout/summary/weee",
                "Magento_Weee/js/view/cart/totals/weee",
                "Magento_Tax/js/view/checkout/summary/grand-total",
                "Magento_Tax/js/view/checkout/cart/totals/grand-total",
                "Payone_Core/js/action/select-payment-method-mixin",
                "Magento_Tax/js/view/checkout/summary/tax",
                "Magento_Tax/js/view/checkout/cart/totals/tax",
                "Magento_SalesRule/js/view/summary/discount",
                "Magento_SalesRule/js/view/cart/totals/discount",
                "Magento_Checkout/js/view/summary/shipping",
                "Magento_Tax/js/view/checkout/summary/shipping",
                "Magento_Tax/js/view/checkout/cart/totals/shipping",
                "Magento_Checkout/js/model/resource-url-manager",
                "Magento_Checkout/js/model/cart/totals-processor/default",
                "Magento_Checkout/js/action/get-totals",
                "Swissup_Firecheckout/js/mixin/action/set-payment-information-extended-mixin",
                "Swissup_CheckoutFields/js/model/checkout-fields-assigner",
                "Swissup_CheckoutFields/js/model/set-payment-information-extended-mixin",
                "Magento_Checkout/js/model/payment/place-order-hooks",
                "Swissup_Firecheckout/js/mixin/model/full-screen-loader-mixin",
                "Magento_Checkout/js/model/full-screen-loader",
                "Magento_Checkout/js/action/set-payment-information-extended",
                "Swissup_CheckoutRegistration/js/model/data-assigner",
                "Swissup_CheckoutRegistration/js/mixin/set-payment-information-extended-mixin",
                "Magento_SalesRule/js/action/select-payment-method-mixin",
                "Magento_Checkout/js/model/payment-service",
                "Swissup_Firecheckout/js/mixin/model/checkout-data-resolver-mixin",
                "Swissup_Firecheckout/js/model/shipping-method/save-processor",
                "Swissup_Firecheckout/js/action/set-shipping-method",
                "Swissup_FirecheckoutIntegrations/js/mixin/view/magento-gift-message-mixin",
                "Swissup_Firecheckout/js/model/shipping-address/save-processor",
                "Swissup_Firecheckout/js/action/set-shipping-address",
                "Swissup_Firecheckout/js/mixin/action/select-shipping-address-mixin",
                "Magento_Checkout/js/model/shipping-rates-validator",
                "Magento_Fedex/js/view/shipping-rates-validation",
                "Magento_Dhl/js/view/shipping-rates-validation",
                "Magento_OfflineShipping/js/view/shipping-rates-validation/freeshipping",
                "Magento_OfflineShipping/js/view/shipping-rates-validation/tablerate",
                "Magento_OfflineShipping/js/view/shipping-rates-validation/flatrate",
                "Magento_Usps/js/view/shipping-rates-validation",
                "Magento_Ups/js/view/shipping-rates-validation",
                "Magento_InventoryInStorePickupFrontend/js/model/checkout-data-resolver-ext",
                "Magento_Checkout/js/model/checkout-data-resolver",
                "Magento_Checkout/js/model/shipping-service",
                "Magento_Checkout/js/view/cart/shipping-rates",
                "Magento_Checkout/js/view/cart/totals",
                "Magento_Checkout/js/model/shipping-rate-processor/new-address",
                "Magento_Checkout/js/model/cart/estimate-service",
                "Magento_Checkout/js/view/cart/shipping-estimation",
                "text!Magento_Checkout/template/cart/shipping-rates.html",
                "text!Magento_Checkout/template/cart/totals.html",
                "text!Magento_GiftMessage/template/gift-message.html",
                "text!Magento_GiftMessage/template/gift-message-item-level.html",
                "text!Magento_Checkout/template/cart/shipping-estimation.html",
                "text!Magento_Tax/template/checkout/summary/subtotal.html",
                "text!Magento_SalesRule/template/cart/totals/discount.html",
                "text!Magento_Tax/template/checkout/cart/totals/shipping.html",
                "text!Magento_Tax/template/checkout/cart/totals/grand-total.html",
                "text!Magento_Weee/template/checkout/summary/weee.html",
                "text!Magento_Tax/template/checkout/cart/totals/tax.html",
                "text!ui/template/form/field.html",
                "text!ui/template/form/element/input.html",
                "text!ui/template/form/element/select.html",
                "mage/toggle",
                "text!Magento_Tax/template/checkout/shipping_method/price.html"
            ]
        },
        {
            "name": "bundles/firecheckout-index-index",
            "create": true,
            "exclude": [
                "bundles/shared"
            ],
            "include": [
                "Magento_Checkout/js/model/shipping-rates-validation-rules",
                "Magento_Catalog/js/price-utils",
                "Magento_GiftMessage/js/model/gift-message",
                "Magento_GiftMessage/js/model/gift-options",
                "Swissup_Checkout/js/is-in-viewport",
                "Swissup_Checkout/js/model/storage",
                "Swissup_CheckoutFields/js/mixin/form/element/abstract-mixin",
                "Magento_OfflineShipping/js/model/shipping-rates-validation-rules/tablerate",
                "Magento_OfflineShipping/js/model/shipping-rates-validator/tablerate",
                "Magento_Checkout/js/model/quote",
                "Swissup_Firecheckout/js/mixin/view/summary/abstract-total-mixin",
                "Swissup_AddressFieldManager/js/mixin/error-processor-mixin",
                "Magento_Checkout/js/model/shipping-address/form-popup-state",
                "Magento_Checkout/js/model/postcode-validator",
                "Swissup_Firecheckout/js/mixin/model/abstract-validator-mixin",
                "Magento_InventoryInStorePickupFrontend/js/model/pickup-address-converter",
                "Magento_InventoryInStorePickupFrontend/js/model/quote-ext",
                "Swissup_Firecheckout/js/model/layout",
                "Swissup_Firecheckout/js/mixin/model/quote-mixin",
                "Magento_Tax/js/view/checkout/shipping_method/price",
                "Payone_Core/js/view/checkout/summary/grand-total-mixin",
                "Magento_Checkout/js/model/totals",
                "Magento_Checkout/js/model/url-builder",
                "Magento_GiftMessage/js/model/url-builder",
                "Magento_Checkout/js/model/payment/method-converter",
                "Magento_Checkout/js/model/error-processor",
                "Payone_Core/js/model/error-processor-mixin",
                "Magento_Checkout/js/action/select-shipping-address",
                "Swissup_Firecheckout/js/mixin/model/address-converter-mixin",
                "Magento_Checkout/js/model/step-navigator",
                "PayPal_Braintree/js/model/step-navigator-mixin",
                "Swissup_AddressValidation/js/validation-result",
                "Swissup_AddressValidation/js/error-processor-mixin",
                "Swissup_Checkout/js/scroll-to-error",
                "Swissup_Firecheckout/js/mixin/model/error-processor-mixin",
                "Swissup_Taxvat/js/model/error-processor-mixin",
                "Magento_GiftMessage/js/action/gift-options",
                "Magento_GiftMessage/js/view/gift-message",
                "Swissup_CheckoutCart/js/model/resource-url-manager-mixin",
                "Swissup_Firecheckout/js/mixin/model/resource-url-manager-mixin",
                "Magento_Checkout/js/action/select-billing-address",
                "Magento_Ui/js/lib/validation/utils",
                "Swissup_DeliveryDate/js/validation/delivery-date-validate-date",
                "Swissup_Firecheckout/js/utils/harlem",
                "Magento_Checkout/js/model/payment/method-list",
                "Swissup_Firecheckout/js/model/region-serializer",
                "Swissup_Firecheckout/js/mixin/model/payment-service-mixin",
                "Swissup_Geoip/js/new-customer-address-mixin",
                "Magento_Checkout/js/model/default-validation-rules",
                "Magento_Checkout/js/model/default-validator",
                "Magento_Checkout/js/model/default-post-code-resolver",
                "Magento_Checkout/js/model/new-customer-address",
                "Magento_Checkout/js/model/address-converter",
                "Magento_Checkout/js/action/select-payment-method",
                "Magento_Ui/js/lib/validation/rules",
                "Magento_Ui/js/lib/validation/validator",
                "Magento_Ui/js/form/element/abstract",
                "Magento_Ui/js/form/element/select",
                "Magento_Ui/js/form/element/region",
                "Magento_Checkout/js/checkout-data",
                "Magento_InventoryInStorePickupFrontend/js/checkout-data-ext",
                "Magento_Checkout/js/action/create-billing-address",
                "FME_CheckoutOrderAttributesFields/js/action/create-billing-address-mixin",
                "Swissup_Firecheckout/js/mixin/action/select-billing-address-mixin",
                "Magento_SalesRule/js/model/payment/discount-messages",
                "Magento_SalesRule/js/model/coupon",
                "Swissup_Firecheckout/js/utils/loader",
                "Magento_Checkout/js/model/payment/place-order-hooks",
                "Swissup_CheckoutFields/js/model/checkout-fields-assigner",
                "Swissup_CheckoutFields/js/model/set-payment-information-extended-mixin",
                "Swissup_CheckoutRegistration/js/model/data-assigner",
                "Swissup_CheckoutRegistration/js/mixin/set-payment-information-extended-mixin",
                "Swissup_Firecheckout/js/mixin/model/full-screen-loader-mixin",
                "Magento_Checkout/js/model/full-screen-loader",
                "Magento_Customer/js/model/customer/address",
                "FME_CheckoutOrderAttributesFields/js/model/customer/address-mixin",
                "Magento_Customer/js/model/customer-addresses",
                "Magento_Customer/js/model/address-list",
                "Magento_Customer/js/model/customer",
                "Magento_Checkout/js/model/resource-url-manager",
                "Magento_Checkout/js/action/get-totals",
                "Swissup_Firecheckout/js/mixin/model/step-navigator-mixin",
                "Magento_Checkout/js/view/summary/abstract-total",
                "Magento_Tax/js/view/checkout/summary/subtotal",
                "Magento_SalesRule/js/view/summary/discount",
                "Magento_Tax/js/view/checkout/summary/tax",
                "Magento_Weee/js/view/checkout/summary/weee",
                "Magento_Checkout/js/view/summary/shipping",
                "Magento_Tax/js/view/checkout/summary/shipping",
                "Magento_Tax/js/view/checkout/summary/grand-total",
                "Payone_Core/js/action/select-payment-method-mixin",
                "Magento_Checkout/js/action/set-payment-information-extended",
                "Swissup_Firecheckout/js/mixin/action/set-payment-information-extended-mixin",
                "Magento_SalesRule/js/action/select-payment-method-mixin",
                "Magento_Checkout/js/model/payment-service",
                "Swissup_Firecheckout/js/model/shipping-method/save-processor",
                "Swissup_Firecheckout/js/action/set-shipping-method",
                "Swissup_FirecheckoutIntegrations/js/mixin/view/magento-gift-message-mixin",
                "Swissup_Firecheckout/js/model/shipping-address/save-processor",
                "Swissup_Firecheckout/js/action/set-shipping-address",
                "Swissup_Firecheckout/js/mixin/action/select-shipping-address-mixin",
                "Magento_Checkout/js/model/shipping-rates-validator",
                "Magento_OfflineShipping/js/view/shipping-rates-validation/tablerate",
                "text!Magento_GiftMessage/template/gift-message.html",
                "text!Magento_GiftMessage/template/gift-message-item-level.html",
                "Magento_Checkout/js/checkout-loader",
                "Mollie_Payment/js/model/checkout-config",
                "Swissup_AddressFieldManager/js/address-renderer",
                "Magento_Ui/js/form/element/post-code",
                "Magento_PaypalCaptcha/js/view/checkout/paymentCaptcha",
                "Magento_Checkout/js/view/checkout/placeOrderCaptcha",
                "Mollie_Payment/js/view/checkout/save-payment-method",
                "Magento_Checkout/js/view/billing-address/list",
                "Magento_Ui/js/form/components/group",
                "Swissup_Firecheckout/js/view/shipping-address/compact-list-button",
                "Magento_SalesRule/js/view/payment/discount-messages",
                "Magento_Checkout/js/view/shipping-address/list",
                "Magento_Checkout/js/view/summary/item/details/thumbnail",
                "Magento_Checkout/js/view/summary",
                "Swissup_Firecheckout/js/view/additional-content",
                "Magento_Checkout/js/view/summary/totals",
                "Mollie_Payment/js/view/checkout/summary/payment-fee",
                "Magento_InventoryInStorePickupFrontend/js/model/checkout-data-resolver-ext",
                "Magento_Checkout/js/action/select-shipping-method",
                "Swissup_Firecheckout/js/mixin/model/checkout-data-resolver-mixin",
                "Magento_Checkout/js/view/summary/item/details/message",
                "FME_CheckoutOrderAttributesFields/js/action/create-shipping-address-mixin",
                "Magento_Checkout/js/action/create-shipping-address",
                "Magento_Checkout/js/model/checkout-data-resolver",
                "Magento_Checkout/js/model/shipping-service",
                "Magento_Checkout/js/view/summary/cart-items",
                "Swissup_Firecheckout/js/mixin/view/summary/cart-items-mixin",
                "FME_CheckoutOrderAttributesFields/js/view/payment-mixin",
                "Magento_Checkout/js/view/summary/item/details",
                "text!Magento_Checkout/template/onepage.html",
                "text!ui/template/collection.html",
                "Magento_PaypalCaptcha/js/view/payment/list-mixin",
                "FME_CheckoutOrderAttributesFields/js/view/billing-address-mixin",
                "Magento_Checkout/js/model/shipping-rate-registry",
                "Swissup_Firecheckout/js/mixin/view/shipping-mixin",
                "Swissup_CheckoutRegistration/js/mixin/shipping-mixin",
                "Swissup_DeliveryDate/js/mixin/shipping-mixin",
                "Magento_Checkout/js/model/payment/renderer-list",
                "Mollie_Payment/js/view/payment/method-renderer",
                "Magento_Payment/js/view/payment/payments",
                "Payone_Core/js/view/payment/payone-payments",
                "Magento_Checkout/js/view/payment/list",
                "Magento_CheckoutAgreements/js/model/agreement-validator",
                "Swissup_Firecheckout/js/mixin/model/customer-email-validator-mixin",
                "Magento_Checkout/js/model/payment/additional-validators",
                "Magento_CheckoutAgreements/js/view/agreement-validation",
                "Swissup_CheckoutRegistration/js/view/registration-form",
                "Magento_Checkout/js/model/customer-email-validator",
                "Magento_Checkout/js/view/payment/email-validator",
                "Swissup_CheckoutFields/js/model/fields-validator",
                "Swissup_CheckoutFields/js/view/fields-validation",
                "Magento_Checkout/js/model/authentication-messages",
                "WeltPixel_SocialLogin/js/checkout/authentication",
                "Magento_Checkout/js/view/authentication-messages",
                "Magento_Shipping/js/model/config",
                "Magento_Shipping/js/view/checkout/shipping/shipping-policy",
                "Magento_Ui/js/form/element/boolean",
                "Swissup_SubscribeAtCheckout/js/view/subscription",
                "Magento_Checkout/js/view/summary/item/details/subtotal",
                "Magento_Tax/js/view/checkout/summary/item/details/subtotal",
                "Magento_Weee/js/view/checkout/summary/item/price/weee",
                "Magento_Weee/js/view/checkout/summary/item/price/row_incl_tax",
                "Magento_Weee/js/view/checkout/summary/item/price/row_excl_tax",
                "Swissup_Firecheckout/js/plugin/fade-visible",
                "Swissup_Firecheckout/js/model/validator",
                "Swissup_Firecheckout/js/custom",
                "Swissup_Firecheckout/js/action/sync-billing-address",
                "Swissup_Firecheckout/js/firecheckout",
                "Magento_CheckoutAgreements/js/model/agreements-modal",
                "Swissup_Firecheckout/js/mixin/model/agreements-modal-mixin",
                "Magento_CheckoutAgreements/js/view/checkout-agreements",
                "Swissup_Firecheckout/js/mixin/view/checkout-agreements-mixin",
                "Magento_Customer/js/action/check-email-availability",
                "Magento_Checkout/js/view/form/element/email",
                "Swissup_Firecheckout/js/utils/form-field/spinner",
                "Swissup_Firecheckout/js/mixin/view/email-mixin",
                "Magento_Checkout/js/action/get-payment-information",
                "Magento_Checkout/js/view/payment",
                "Magento_Checkout/js/model/sidebar",
                "Magento_Checkout/js/view/sidebar",
                "Magento_Checkout/js/action/set-billing-address",
                "Magento_Checkout/js/model/billing-address-postcode-validator",
                "Magento_Checkout/js/view/billing-address",
                "Payone_Core/js/action/addresscheck",
                "Payone_Core/js/view/billing-address-mixin",
                "Magento_Checkout/js/model/shipping-rate-processor/new-address",
                "FME_CheckoutOrderAttributesFields/js/action/set-shipping-information-mixin",
                "Payone_Core/js/action/edit-address",
                "Payone_Core/js/view/shipping-mixin",
                "Magento_Checkout/js/model/payment/method-group",
                "Magento_Checkout/js/action/recollect-shipping-rates",
                "Magento_SalesRule/js/action/cancel-coupon",
                "Magento_SalesRule/js/action/set-coupon-code",
                "Magento_SalesRule/js/view/payment/discount",
                "Magento_SalesRule/js/view/payment/captcha",
                "text!WeltPixel_SocialLogin/template/checkout/authentication.html",
                "Swissup_Firecheckout/js/plugin/form/field-watcher",
                "Swissup_Firecheckout/js/plugin/cleanup-title",
                "Swissup_Firecheckout/js/plugin/form/field-choice",
                "Swissup_Firecheckout/js/plugin/auth-button",
                "Swissup_Firecheckout/js/plugin/form/field-cc-type",
                "Swissup_Firecheckout/js/plugin/payment/popup-unblocker",
                "Swissup_CheckoutCart/js/action/update-summary-heading",
                "text!FME_CheckoutOrderAttributesFields/template/payment.html",
                "text!Magento_Checkout/template/sidebar.html",
                "Magento_SalesRule/js/model/shipping-save-processor-mixin",
                "Magento_Checkout/js/model/shipping-rate-processor/customer-address",
                "Swissup_Checkout/js/mixin/model/shipping-rate-service-mixin",
                "Magento_Checkout/js/model/shipping-rate-service",
                "Swissup_Checkout/js/action/update-shipping-rates",
                "Swissup_CheckoutCart/js/action/remove-item",
                "Swissup_CheckoutCart/js/action/update-cart",
                "Swissup_CheckoutCart/js/view/details-mixin",
                "Swissup_Firecheckout/js/plugin/ajax-triggers",
                "Swissup_Firecheckout/js/lib/ResizeSensor",
                "Swissup_Firecheckout/js/plugin/container-size",
                "Swissup_Firecheckout/js/utils/form-field/placeholder",
                "Swissup_Firecheckout/js/plugin/form/field-placeholder",
                "Swissup_Firecheckout/js/utils/form-field/label",
                "Swissup_Firecheckout/js/plugin/form/fieldset-label",
                "Swissup_Firecheckout/js/utils/collapsible",
                "Swissup_Firecheckout/js/plugin/collapsible",
                "Swissup_Firecheckout/js/utils/move",
                "Swissup_Firecheckout/js/plugin/payment/address-instant-save",
                "Swissup_Firecheckout/js/plugin/payment/address",
                "Swissup_Firecheckout/js/utils/form-field/watcher",
                "Swissup_Firecheckout/js/plugin/agreements-mover",
                "text!Magento_Checkout/template/payment-methods/list.html",
                "text!Magento_SalesRule/template/payment/discount.html",
                "text!Magento_Checkout/template/summary.html",
                "text!Magento_ReCaptchaCheckout/template/payment-recaptcha-container.html",
                "Payone_Core/js/view/payment/default-mixin",
                "Magento_Vault/js/view/payment/vault-enabler",
                "text!Swissup_Firecheckout/template/additional-content.html",
                "text!Magento_Checkout/template/summary/cart-items.html",
                "text!Magento_Checkout/template/summary/totals.html",
                "Magento_Checkout/js/model/shipping-save-processor/payload-extender",
                "Swissup_AddressValidation/js/shipping-payload-extender-mixin",
                "text!Magento_Tax/template/checkout/summary/subtotal.html",
                "text!Magento_Weee/template/checkout/summary/weee.html",
                "Swissup_CheckoutRegistration/js/mixin/shipping-payload-extender-mixin",
                "Magento_Checkout/js/action/redirect-on-success",
                "Swissup_DeliveryDate/js/mixin/payload-extender-mixin",
                "Magento_Checkout/js/model/shipping-save-processor/default",
                "Magento_Checkout/js/model/shipping-save-processor",
                "Magento_Checkout/js/action/set-shipping-information",
                "Magento_Checkout/js/view/shipping",
                "FME_CheckoutOrderAttributesFields/js/view/shipping-mixin",
                "Swissup_Firecheckout/js/mixin/view/billing-address-mixin",
                "Swissup_Firecheckout/js/model/place-order",
                "Swissup_Firecheckout/js/view/place-order",
                "FME_CheckoutOrderAttributesFields/js/action/place-order-mixin",
                "Swissup_CheckoutRegistration/js/mixin/place-order-mixin",
                "Magento_SalesRule/js/model/place-order-mixin",
                "Swissup_CheckoutFields/js/model/place-order-mixin",
                "Swissup_CheckoutRegistration/js/mixin/set-payment-information-mixin",
                "Magento_Checkout/js/action/set-payment-information",
                "Swissup_CheckoutFields/js/model/set-payment-information-mixin",
                "Swissup_Tippyjs/js/popper",
                "Swissup_Tippyjs/js/tippy",
                "Swissup_Tippyjs/js/tippy-wrapper",
                "Swissup_Firecheckout/js/plugin/form/field-tooltip",
                "text!Magento_SalesRule/template/summary/discount.html",
                "text!Swissup_CheckoutCart/template/details.html",
                "text!Magento_Tax/template/checkout/summary/tax.html",
                "mage/toggle",
                "text!Magento_Tax/template/checkout/summary/shipping.html",
                "text!Mollie_Payment/template/checkout/summary/payment-fee.html",
                "text!Magento_Tax/template/checkout/summary/grand-total.html",
                "text!FME_CheckoutOrderAttributesFields/template/billing-address.html",
                "text!Magento_Checkout/template/shipping.html",
                "text!Swissup_Firecheckout/template/place-order.html",
                "Swissup_SubscribeAtCheckout/js/model/data-assigner",
                "Swissup_SubscribeAtCheckout/js/model/place-order-mixin",
                "Swissup_SubscribeAtCheckout/js/model/set-payment-information-mixin",
                "Magento_Checkout/js/model/place-order",
                "Magento_CheckoutAgreements/js/model/agreements-assigner",
                "Magento_CheckoutAgreements/js/model/place-order-mixin",
                "Magento_CheckoutAgreements/js/model/set-payment-information-mixin",
                "text!Magento_Tax/template/checkout/summary/item/details/subtotal.html",
                "text!Magento_Checkout/template/summary/item/details/thumbnail.html",
                "text!Magento_Checkout/template/summary/item/details/message.html",
                "text!Magento_Checkout/template/billing-address/list.html",
                "text!FME_CheckoutOrderAttributesFields/template/billing-address/details.html",
                "text!Magento_Checkout/template/billing-address/form.html",
                "text!ui/template/form/field.html",
                "text!ui/template/form/element/select.html",
                "text!Swissup_CheckoutRegistration/template/registration-form.html",
                "text!ui/template/form/element/input.html",
                "text!Swissup_SubscribeAtCheckout/template/form/element/subscription.html",
                "text!Magento_Checkout/template/form/element/email.html",
                "text!Magento_Checkout/template/shipping-address/form.html",
                "text!Magento_Checkout/template/shipping-address/list.html",
                "text!Swissup_Firecheckout/template/shipping-address/compact-list-button.html",
                "text!Magento_Shipping/template/checkout/shipping/shipping-policy.html",
                "text!Magento_Weee/template/checkout/summary/item/price/row_incl_tax.html",
                "Magento_ReCaptchaWebapiUi/js/webapiReCaptchaRegistry",
                "Magento_ReCaptchaCheckout/js/model/place-order-mixin",
                "Magento_Checkout/js/action/place-order",
                "Magento_Checkout/js/view/payment/default",
                "Mollie_Payment/js/view/payment/method-renderer/default",
                "Mollie_Payment/js/view/payment/method-renderer/creditcard",
                "Payone_Core/js/view/payment/method-renderer/base",
                "Payone_Core/js/view/payment/method-renderer/invoice-method",
                "Payone_Core/js/view/payment/method-renderer/advance_payment-method",
                "text!ui/template/group/group.html",
                "text!ui/template/form/element/helper/tooltip.html",
                "text!ui/template/form/element/checkbox.html",
                "mage/trim-input",
                "mage/dropdowns",
                "text!Mollie_Payment/template/payment/creditcard.html",
                "text!Mollie_Payment/template/payment/default.html",
                "text!Payone_Core/template/payment/invoice.html",
                "text!Payone_Core/template/payment/advance_payment.html",
                "text!Magento_Checkout/template/shipping-address/shipping-method-list.html",
                "text!Magento_Checkout/template/shipping-address/shipping-method-item.html",
                "text!Magento_Checkout/template/payment/before-place-order.html",
                "text!Magento_Tax/template/checkout/shipping_method/price.html",
                "text!Magento_CheckoutAgreements/template/checkout/checkout-agreements.html"
            ]
        },
        {
            "name": "bundles/cms-page-view",
            "create": true,
            "exclude": [
                "bundles/shared"
            ],
            "include": [
                "WeltPixel_SearchAutoComplete/js/searchautocomplete",
                "Magento_Customer/js/model/authentication-popup",
                "Magento_Ui/js/modal/alert",
                "Magento_Catalog/js/view/image",
                "Magento_Tax/js/view/checkout/minicart/subtotal/totals",
                "Magento_Msrp/js/view/checkout/minicart/subtotal/totals",
                "Magento_Checkout/js/sidebar",
                "mage/dropdown",
                "Magento_Checkout/js/view/minicart",
                "WeltPixel_SocialLogin/js/action/login",
                "WeltPixel_SocialLogin/js/view/authentication-popup",
                "text!WeltPixel_QuickCart/template/minicart/content.html",
                "text!WeltPixel_QuickCart/template/minicart/item/default.html",
                "text!ui/template/collection.html",
                "text!Magento_Catalog/template/product/image_with_borders.html",
                "text!Magento_Checkout/template/minicart/item/price.html",
                "text!Magento_Checkout/template/minicart/subtotal.html",
                "text!Magento_Tax/template/checkout/minicart/subtotal/totals.html",
                "text!WeltPixel_SocialLogin/template/authentication-popup.html"
            ]
        }
    ],
    onBuildRead: function (moduleName, path, contents) {
        if (moduleName == 'jquery/ui-modules/core') {
            if (
                contents.includes('"./disable-selection",') &&
                contents.includes('"./focusable",') &&
                contents.includes('"./keycode"') &&
                contents.includes('"./safe-active-element"')
            ) {
                contents = contents.replace("define( [", "define([");
                contents = contents.replace("define([", "define('jquery/ui-modules/core', [");
            }
        }
        return contents;
    }
});