define([
  "jquery",
  "Magento_Checkout/js/model/quote",
  "mage/storage",
  "Magento_Customer/js/customer-data"
], function ($, quote, storage, customerData) {
  "use strict";

  function ensureGuestCartId() {
    return $.Deferred(function (dfd) {
      if (quote.getQuoteId()) { dfd.resolve(quote.getQuoteId()); return; }

      storage.post("rest/V1/guest-carts")
        .done(function () {
          customerData.invalidate(["cart"]);
          customerData.reload(["cart"], true).done(function () {
            var id = quote.getQuoteId();
            id ? dfd.resolve(id) : dfd.reject(new Error("quoteId still null after create"));
          }).fail(function () { dfd.reject(new Error("customer-data reload failed")); });
        })
        .fail(function (xhr) { dfd.reject(new Error("guest-carts create failed: " + xhr.status)); });
    }).promise();
  }

  return function (originalAction) {
    return function () {
      var args = arguments;
      if (!quote.getQuoteId()) {
        return ensureGuestCartId().then(function () {
          return originalAction.apply(null, args);
        });
      }
      return originalAction.apply(null, args);
    };
  };
});
