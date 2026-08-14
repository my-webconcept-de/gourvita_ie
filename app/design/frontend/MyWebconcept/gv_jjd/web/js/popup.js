/**
 * This file is part of something not seen so far
 * (c) Michael Grüner <info@gruener-entwickler.de>
 * All rights reserved
 *
 * Reuse or modification of this source code is allowed
 * without written permission from the author
 *
 * @category   GEnt
 * @package    GEnt_Mailbox
 * @copyright  Copyright (c) 2019 Michael Grüner (https://gruener-entwickler.de)
 * @author     Michael Grüner <info@gruener-entwickler.de>
 */
define(['jquery'], function ($) {
    $().ready(function () {

        var choc_settings = {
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
          ]
        };

        $('#product-options-wrapper').on('change', 'select', function (event) {
            let text = jQuery(this).find('option:selected').html();
            console.log(text);
            let index = parseInt(text);
            if (index > 28)
            {
                index = (index / 12) + 1;
                chocKeyboard.setSize(index);
            }
            else if (index > 0)
            {
              index = (index / 7) - 1;
              chocKeyboard.setSize(index);
            }
        });

        $('#fertig').on('click', function (event) {
            console.log('fertig');
            let text = chocKeyboard.exportText();
            $('.input-text.product-custom-option').val(text);
        });


        function initializeChockeyboard(data) {
            chocKeyboard.addPreviewContainer(jQuery(".chockeyboard-preview"));
            chocKeyboard.setSelectElement(jQuery("#chockeyboard-size-select"));
            chocKeyboard.setPriceElement(jQuery(".price-container .price"));
            chocKeyboard.init(data.sizes, data.letters);
            jQuery(document).keydown(function (event) {
                // if (inst.getState() === "closed")
                //     return;
                let eatkey = false;
                if (event.key === "Backspace" || (event.key === undefined && event.keyCode === 8)) {
                    event.preventDefault();
                    chocKeyboard.deleteCurrentSlot();
                }
                else if (event.keyCode === 39) {
                    chocKeyboard.moveCurrentSlot("right");
                }
                else if (event.keyCode === 37) {
                    chocKeyboard.moveCurrentSlot("left");
                }
                else if (event.keyCode === 38) {
                    chocKeyboard.moveCurrentSlot("up");
                }
                else if (event.keyCode === 13) {
                    chocKeyboard.moveCurrentSlot("newline");
                }
                else if (event.keyCode === 40) {
                    chocKeyboard.moveCurrentSlot("down");
                }
                else {
                    if(event.key == undefined)
                        char = undefined
                    else
                        char = event.key.toUpperCase();

                    if (char == undefined || char == "UNIDENTIFIED")
                        char = keyboardMap[event.keyCode];

                    if(char == "SPACEBAR" || char == "SPACE" || char == " ")
                    {
                      char = " ";
                      eatkey = true;
                    }

                    letter = chocKeyboard.getLetterByKeyboard(char);
                    if (letter !== undefined) {
                        chocKeyboard.changeCurrentSlot(letter);
                    }
                }

                return !eatkey;
            });

            jQuery(".chockeyboard-table td.letter").live("click", function () {
                slotId = chocKeyboard.getSlotIdByElement(jQuery(this));
                chocKeyboard.setCurrentSlot(slotId);
            });

            jQuery("#chockeyboard-size-select").change(function () {
                chocKeyboard.setSize(jQuery(this).val());
                inst.open();
            });

            jQuery(".chockeyboard-extras div.extra-letter").click(function () {
                index = jQuery(".chockeyboard-extras div.extra-letter").index(jQuery(this));
                chocKeyboard.changeCurrentSlot(chocKeyboard.getExtraLetterByPosition(index))
            });

            jQuery(".export").click(function () {
                console.log(chocKeyboard.export());
            });

            jQuery(".single_add_to_cart_button").click(function (e) {
                if (chocKeyboard.isEmpty()) {
                    e.preventDefault();
                    inst.open();
                }
                else {
                    jQuery("#chockeyboard_data").remove();
                    jQuery(".single_add_to_cart_button").prepend(jQuery("<input>", {
                        value: JSON.stringify(chocKeyboard.export()),
                        name: "chockeyboard_data",
                        id: "chockeyboard_data",
                        type: "hidden"
                    }));
                }
            });
        }

        initializeChockeyboard(choc_settings);
    });
});