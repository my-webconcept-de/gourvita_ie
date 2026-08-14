/**
 * This file is part of something not seen so far
 * (c) Michael Grüner <info@gruener-entwickler.de>
 * All rights reserved
 *
 * Reuse or modification of this source code is allowed
 * without written permission from the author
 *
 * @category   MyWebconcept
 * @package    Gourvita
 * @copyright  Copyright (c) 2022 Michael Grüner (https://gruener-entwickler.de)
 * @author     Michael Grüner <info@gruener-entwickler.de>
 */
define([
    'jquery',
], function ($) {

    return function (data) {
        refresh = function () {
            let currentQty = $('#qty').val();
            let basepriceContainer = $('.product-info-price .base-price-text');
            let oldBaseprice = basepriceContainer.html();
            let basepriceUnit = oldBaseprice.substr(oldBaseprice.search('/'));
            let price, baseprice, save;
            $.each(data.tierprices, function (index, values) {
                if (currentQty >= values['qty']) {
                    price = values['price'];
                    baseprice = values['baseprice'];
                    save = values['save'];

                    $('.price-box .special-price .price-wrapper .price').html(price);
                    $('.price-box .price-wrapper .price:first').html(price);
                    $('.product-info-price .save .percent').html(save);
                    basepriceContainer.html(baseprice + ' ' + basepriceUnit);
                    return false;
                }
            });
        }

        $('.prices-tier .item').on('click', function (event) {
            let qty = $(this).data('qty');
            $('.prices-tier .item.active').each(function (){
                $(this).removeClass('active');
                $(this).find('.icon-ok-sign').removeClass('icon-ok-sign').addClass('icon-circle-blank');
            });
            $(this).addClass('active');
            $(this).find('i').removeClass('icon-circle-blank').addClass('icon-ok-sign');
            $('#qty').val(qty);
            refresh();
        });

        $('#qty').on('change', refresh);
        $('#gv_qtycontrols_decrease').on('click', refresh);
        $('#gv_qtycontrols_increase').on('click', refresh);

    }
});