define([
    'jquery',
    'magnificPopup',
    'js/chockeyboard'
], function ($, magnificPopup) {
    'use strict';

    return function (config) {
        if (config.text == undefined)
        {
            config.text = $('.input-text.product-custom-option').val();
        }

        var choc_settings = {
            "text": config.text,
            "sizes": [
                {
                    "id": "HUSOB7",
                    "name": "7 Zeichen (1x7)",
                    "size": 7,
                    "cols": 7,
                    "rows": 1,
                    "price": 7.9,
                    "sku": 10022204

                },
                {
                    "id": "HUSOB14",
                    "name": "14 Zeichen (2x7)",
                    "size": 14,
                    "cols": 7,
                    "rows": 2,
                    "price": 10.9,
                    "sku": 10022205
                },
                {
                    "id": "HUSOB21",
                    "name": "21 Zeichen (3x7)",
                    "size": 21,
                    "cols": 7,
                    "rows": 3,
                    "price": 14.0,
                    "sku": 10022206
                },
                {
                    "id": "HUSOB28",
                    "name": "28 Zeichen (4x7)",
                    "size": 28,
                    "cols": 7,
                    "rows": 4,
                    "price": 16.9,
                    "sku": 10022207
                },
                {
                    "id": "HUSOB30",
                    "name": "30 Zeichen (3x10)",
                    "size": 30,
                    "cols": 10,
                    "rows": 3,
                    "price": 16.9,
                    "sku": 10026434
                },
                {
                    "id": "HUSOB36",
                    "name": "36 Zeichen (3x12)",
                    "size": 36,
                    "cols": 12,
                    "rows": 3,
                    "price": 24.9,
                    "sku": 10022208
                },
                {
                    "id": "HUSOB48",
                    "name": "48 Zeichen (4x12)",
                    "size": 48,
                    "cols": 12,
                    "rows": 4,
                    "price": 27.9,
                    "sku": 10022209
                },
                {
                    "id": "HUSOB60",
                    "name": "60 Zeichen (5x12)",
                    "size": 60,
                    "cols": 12,
                    "rows": 5,
                    "price": 29.9,
                    "sku": 10022210
                }
            ],
            "letters": [
                {
                    "id": "A",
                    "keyboard": "A",
                    "choctext": "A",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "B",
                    "keyboard": "B",
                    "choctext": "B",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "C",
                    "keyboard": "C",
                    "choctext": "C",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "D",
                    "keyboard": "D",
                    "choctext": "D",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "E",
                    "keyboard": "E",
                    "choctext": "E",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "F",
                    "keyboard": "F",
                    "choctext": "F",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "G",
                    "keyboard": "G",
                    "choctext": "G",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "H",
                    "keyboard": "H",
                    "choctext": "H",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "I",
                    "keyboard": "I",
                    "choctext": "I",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "J",
                    "keyboard": "J",
                    "choctext": "J",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "K",
                    "keyboard": "K",
                    "choctext": "K",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "L",
                    "keyboard": "L",
                    "choctext": "L",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "M",
                    "keyboard": "M",
                    "choctext": "M",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "N",
                    "keyboard": "N",
                    "choctext": "N",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "O",
                    "keyboard": "O",
                    "choctext": "O",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "P",
                    "keyboard": "P",
                    "choctext": "P",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "Q",
                    "keyboard": "Q",
                    "choctext": "Q",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "R",
                    "keyboard": "R",
                    "choctext": "R",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "S",
                    "keyboard": "S",
                    "choctext": "S",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "T",
                    "keyboard": "T",
                    "choctext": "T",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "U",
                    "keyboard": "U",
                    "choctext": "U",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "V",
                    "keyboard": "V",
                    "choctext": "V",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "W",
                    "keyboard": "W",
                    "choctext": "W",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "X",
                    "keyboard": "X",
                    "choctext": "X",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "Y",
                    "keyboard": "Y",
                    "choctext": "Y",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "Z",
                    "keyboard": "Z",
                    "choctext": "Z",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "021M",
                    "keyboard": "Ä",
                    "choctext": "Ä",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "022M",
                    "keyboard": "Ö",
                    "choctext": "Ö",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "023M",
                    "keyboard": "Ü",
                    "choctext": "Ü",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "0",
                    "keyboard": "0",
                    "choctext": "0",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "1",
                    "keyboard": "1",
                    "choctext": "1",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "2",
                    "keyboard": "2",
                    "choctext": "2",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "3",
                    "keyboard": "3",
                    "choctext": "3",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "4",
                    "keyboard": "4",
                    "choctext": "4",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "5",
                    "keyboard": "5",
                    "choctext": "5",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "6",
                    "keyboard": "6",
                    "choctext": "6",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "7",
                    "keyboard": "7",
                    "choctext": "7",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "8",
                    "keyboard": "8",
                    "choctext": "8",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "9",
                    "keyboard": "9",
                    "choctext": "9",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "01W",
                    "keyboard": " ",
                    "choctext": "*",
                    "price": 0,
                    "is_extra": false
                },
                {
                    "id": "01M",
                    "keyboard": ".",
                    "choctext": ".",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "02M",
                    "keyboard": ",",
                    "choctext": ",",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "03M",
                    "keyboard": "'",
                    "choctext": "'",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "04M",
                    "keyboard": "?",
                    "choctext": "?",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "05M",
                    "keyboard": "!",
                    "choctext": "!",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "06M",
                    "keyboard": "+",
                    "choctext": "+",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "07M",
                    "keyboard": "-",
                    "choctext": "-",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "08M",
                    "keyboard": "=",
                    "choctext": "=",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "09M",
                    "keyboard": "&",
                    "choctext": "&",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "010M",
                    "keyboard": "%",
                    "choctext": "%",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "011M",
                    "keyboard": "@",
                    "choctext": "@",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "012M",
                    "keyboard": "€",
                    "choctext": "€",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "013M",
                    "keyboard": "/",
                    "choctext": "/",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "014M",
                    "keyboard": "",
                    "choctext": "~",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "015M",
                    "keyboard": "",
                    "choctext": "^",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "016M",
                    "keyboard": "",
                    "choctext": "#",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "017M",
                    "keyboard": "",
                    "choctext": "<",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "018M",
                    "keyboard": "",
                    "choctext": "}",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "019M",
                    "keyboard": "",
                    "choctext": "$",
                    "price": 0,
                    "is_extra": true
                },
                {
                    "id": "020M",
                    "keyboard": "",
                    "choctext": "]",
                    "price": 0,
                    "is_extra": true
                }
            ],
            "maxchars": config.maxchars
        };

        // $('#chockeyboard-configure').prop('disabled', !($('#product-options-wrapper :selected').val() > 0));

        $('#chockeyboard-configure').magnificPopup({
            type: 'inline',
            closeBtnInside: true
        });

        // $('#product-options-wrapper').on('change', 'select', function (event) {
        //     let text = $(this).find('option:selected').html();
        //     let index = parseInt(text);
        //     if (index >= 36) {
        //         index = (index / 12) + 1;
        //         $('#chockeyboard-configure').prop('disabled', false);
        //     } else if (index > 0) {
        //         index = (index / 7) - 1;
        //         $('#chockeyboard-configure').prop('disabled', false);
        //     } else {
        //         index = 0;
        //         $('#chockeyboard-configure').prop('disabled', true);
        //     }
        // });

        $('#chockeyboard-update').on('click', function (event) {
            let text = chocKeyboard.exportText();
            let qty = $('#choc_qty').val();
            $('.input-text.product-custom-option').val(text);
            $('#qty').val(qty);
            $.magnificPopup.close();
            $('#product-addtocart-button').trigger('click');
        });

        $('#choc_qtycontrols_increase').on('click', function (event) {
            $('#choc_qty').get(0).stepUp(1);
        });
        $('#choc_qtycontrols_decrease').on('click', function (event) {
            $('#choc_qty').get(0).stepDown(1);
        });

        function initializeChockeyboard(data) {
            let char;

            chocKeyboard.addPreviewContainer($(".chockeyboard-preview"));
            chocKeyboard.setSelectElement($("#chockeyboard-size-select"));
            // chocKeyboard.setPriceElement($(".price-container .price"));
            chocKeyboard.init(data.sizes, data.letters);

            if (data.text != '')
            {
                chocKeyboard.import(data.text);
            }

            let size = 0;
            for (let i = 0; i < choc_settings.sizes.length; i++)
            {
                if (choc_settings.sizes[i].size == data.maxchars)
                {
                    size = i;
                    break;
                }
            }
            chocKeyboard.setSize(size);

            $(document).keydown(function (event) {
                let eatkey = false;
                if (event.key === "Backspace" || (event.key === undefined && event.keyCode === 8)) {
                    event.preventDefault();
                    chocKeyboard.deleteCurrentSlot();
                } else if (event.keyCode === 39) {
                    chocKeyboard.moveCurrentSlot("right");
                } else if (event.keyCode === 37) {
                    chocKeyboard.moveCurrentSlot("left");
                } else if (event.keyCode === 38) {
                    chocKeyboard.moveCurrentSlot("up");
                } else if (event.keyCode === 13) {
                    chocKeyboard.moveCurrentSlot("newline");
                } else if (event.keyCode === 40) {
                    chocKeyboard.moveCurrentSlot("down");
                } else {
                    if (event.key == undefined)
                        char = undefined
                    else
                        char = event.key.toUpperCase();

                    if (char == undefined || char == "UNIDENTIFIED")
                        char = keyboardMap[event.keyCode];

                    if (char == "SPACEBAR" || char == "SPACE" || char == " ") {
                        char = " ";
                        eatkey = true;
                    }

                    let letter = chocKeyboard.getLetterByKeyboard(char);
                    if (letter !== undefined) {
                        chocKeyboard.changeCurrentSlot(letter);
                    }
                }

                return !eatkey;
            });

            $(".chockeyboard-table").on("click", 'td.letter', function () {
                let slotId = chocKeyboard.getSlotIdByElement($(this));
                chocKeyboard.setCurrentSlot(slotId);
            });

            $(".chockeyboard-extras div.extra-letter").click(function () {
                let index = $(".chockeyboard-extras div.extra-letter").index($(this));
                chocKeyboard.changeCurrentSlot(chocKeyboard.getExtraLetterByPosition(index))
            });
        }

        initializeChockeyboard(choc_settings);
    }
});