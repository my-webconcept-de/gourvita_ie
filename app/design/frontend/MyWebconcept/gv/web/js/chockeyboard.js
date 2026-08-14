/**
 * Created by l.naurath on 23.02.2017.
 */

var staticChocKeyboard = (function(){
    function staticChocKeyboard(cols, rows, text, letters){
        previewContainer = jQuery("<div>", {
            class: ""
        });
        previewContainerTable = jQuery("<table>", {
            class: "chockeyboard-preview-table chockeyboard-table"
        });
        previewContainer.html(previewContainerTable);

        for (var j = 0; j < this.slots.length; j++) {
            if (j.mod(this.getCurrentSize().cols) === 0) {
                tr = jQuery("<tr>");
                previewContainerTable.append(tr);
            }
            tr.append(this.buildLetterElement(this.slots[j].letter, "preview"));
        }

        return previewContainer;
    }
});

var chocKeyboard = {
    whitespaceCharacterId: "01W",
    sizes: [],
    letters: [],
    currentSizeIndex: 0,
    slots: [],
    currentSlotIndex: 0,
    container: null,
    extras: [],
    previewContainers: [],
    selectElement: null,
    priceElement: null,

    init: function (sizes, letters) {
        this.sizes = sizes;
        this.letters = letters;

        if (!isTouchDevice()) {
            this.extras = this.letters.filter(function (letter) {
                return letter.is_extra;
            });
        }
        else {
            this.extras = this.letters;
        }

        this.buildStructure();
    },

    buildStructure: function () {
        this.container = jQuery(".chockeyboard-container");
        this.container.html("");
        this.buildSizeSelect();
        this.setSize(0);
        this.buildExtras();
    },

    setSize: function (index) {
        this.currentSizeIndex = index;
        this.initSlots();
        this.setCurrentSlot(0);
        this.buildSize();

        if(this.priceElement !== null){
            this.priceElement.get(0).firstChild.nodeValue = this.getCurrentPrice().format(2, 3, ".", ",") + " ";
        }
    },

    getCurrentPrice: function(){
        return this.getCurrentSize().price;
    },

    setSelectElement: function(ele){
        this.selectElement = ele;
    },

    setPriceElement: function(ele){
        this.priceElement = ele;
    },

    getCurrentSize: function () {
        return this.sizes[this.currentSizeIndex]
    },

    getCurrentSlot: function () {
        return this.slots[this.currentSlotIndex]
    },

    getLetterById: function (id) {
        return this.letters.find(function (letter) {
            return letter.id == id;
        })
    },

    getLetterByChocText: function (id) {
        return this.letters.find(function (letter) {
            return letter.choctext == id;
        })
    },

    addPreviewContainer: function (element) {
        this.previewContainers.push(element);
        this.drawPreviews();
    },

    getLetterByKeyboard: function (key) {
        return this.letters.find(function (letter) {
            return letter.keyboard == key;
        })
    },

    getExtraLetterByPosition: function (index) {
        return this.extras[index];
    },

    getSlotIdByElement: function (element) {
        return this.slots.findIndex(function (slot) {
            return slot.element[0] === element[0];
        })
    },

    changeSlot: function (id, newLetterId, dir) {
        dir = dir || 1;

        if (typeof newLetterId === "object") {
            newLetter = newLetterId;
        }
        else if (typeof newLetterId === "number") {
            newLetter = this.getLetterById(newLetterId);
        }
        else {
            return;
        }

        slot = this.slots[id];
        slot.element.removeClass("letter-" + slot.letter.id);

        this.setCurrentSlot(id + dir);

        slot.letter = newLetter;
        slot.element.addClass("letter-" + slot.letter.id);
        this.drawPreviews();
    },

    moveCurrentSlot: function (dir) {
        if (dir === "right") {
            this.setCurrentSlot(this.currentSlotIndex + 1);
        }
        else if (dir === "left") {
            this.setCurrentSlot(this.currentSlotIndex - 1);
        }
        else if (dir === "up" || dir === "down") {
            var x = this.currentSlotIndex.mod(this.getCurrentSize().cols);
            var y = Math.floor(this.currentSlotIndex / this.getCurrentSize().cols);

            if (dir === "up") {
                y = y - 1;
            }
            else if (dir === "down") {
                y = y + 1;
            }
            y = y.mod(this.getCurrentSize().rows);

            var k = (y * (this.getCurrentSize().cols)) + x;
            this.setCurrentSlot(k);
        }
    },

    changeCurrentSlot: function (newLetterId, dir) {
        this.changeSlot(this.currentSlotIndex, newLetterId, dir);
    },

    deleteCurrentSlot: function () {
        this.changeCurrentSlot(this.getLetterById(this.whitespaceCharacterId), -1);
    },

    setCurrentSlot: function (i) {
        if(this.getCurrentSlot() !== undefined)
            this.getCurrentSlot().element.removeClass("active-letter");

        this.currentSlotIndex = i.mod(this.getCurrentSize().size);
        this.getCurrentSlot().element.addClass("active-letter");
    },

    initSlots: function () {
        this.slots = [];

        for (var i = 0; i < this.getCurrentSize().rows; i++) {
            for (var j = 0; j < this.getCurrentSize().cols; j++) {
                var k = (i * (this.getCurrentSize().cols)) + j;

                letter = this.getLetterById(this.whitespaceCharacterId);
                ele = this.buildLetterElement(letter);

                this.slots[k] = {
                    "element": ele,
                    "letter": letter
                }
            }
        }
    },

    buildSize: function () {
        var table = null;
        tables = this.container.find("table.chockeyboard-table");

        if (tables.length == 0) {
            tableContainer = jQuery('<div>', {class: "chockeyboard-table-container"});
            table = jQuery('<table>', {class: "chockeyboard-table chockeyboard-table-full"});
            this.container.append(tableContainer.append(table));
        }
        else {
            table = tables.eq(0);
            table.html("");
        }

        for (var i = 0; i < this.slots.length; i++) {
            if (i.mod(this.getCurrentSize().cols) === 0) {
                activeTrEle = jQuery("<tr>");
                table.append(activeTrEle);
            }
            activeTrEle.append(this.slots[i].element)
        }
        this.drawPreviews();
    },

    buildLetterElement: function (letter, classPrefix) {
        classPrefix = classPrefix || "letter";
        letterClass = classPrefix + " letter-" + letter.id;

        var element = jQuery("<td>", {
            class: letterClass
        })

        return element;
    },

    buildSizeSelect: function () {
        selectSize = this.selectElement;
        selectSize.html("");

        for (var i = 0; i < this.sizes.length; i++) {
            selectSize.append(jQuery("<option>", {
                value: i,
                text: this.sizes[i].name + " - " + this.sizes[i].price.format(2, 3, ".", ",") + " €"
            }));
        }
    },

    buildExtras: function () {
        var extraContainer = jQuery('<div>', {
            class: "chockeyboard-extras"
        });
        this.container.append(extraContainer);

        for (var i = 0; i < this.extras.length; i++) {
            extraClass = "extra-letter letter letter-" + this.extras[i].id;

            extraContainer.append(jQuery("<div>", {
                class: extraClass
            }));
        }

    },

    drawPreviews: function () {
        if (this.previewContainers.length === 0)
            return

        for (var i = 0; i < this.previewContainers.length; i++) {
            previewContainer = this.previewContainers[i];
            previewContainerTable = jQuery("<table>", {
                class: "chockeyboard-preview-table chockeyboard-table"
            });

            previewContainer.html(previewContainerTable);

            for (var j = 0; j < this.slots.length; j++) {
                if (j.mod(this.getCurrentSize().cols) === 0) {
                    tr = jQuery("<tr>");
                    previewContainerTable.append(tr);
                }
                tr.append(this.buildLetterElement(this.slots[j].letter, "preview"));
            }
        }
    },

    isEmpty: function(){
        var whitespaceCharacterId = this.whitespaceCharacterId;
        return this.slots.filter(function(slot){
            return slot.letter.id != whitespaceCharacterId;
        }).length == 0;
    },

    export: function(){
        return {
            size: this.getCurrentSize().id,
            text: this.exportText()
        }
    },

    exportText: function () {
        return this.slots.map(function (slot) {
            return slot.letter.choctext;
        }).join(";");
    },

    getSizeIndexBySize: function (size) {
        return this.sizes.findIndex(function(sizeItem) {
            return sizeItem.size === size;
        });
    },

    import: function (string) {
        this.currentSlotIndex = 0;
        slots = string.split(";");

        var index = this.getSizeIndexBySize(slots.length);
        if (index && this.getCurrentSize().size !== slots.length) {
            this.setSize(index);
        }
        this.slots = [];

        for (var i = 0; i < slots.length; i++) {
            if (i > this.getCurrentSize().size)
                break;

            letter = this.getLetterByChocText(slots[i]);
            ele = this.buildLetterElement(letter);

            this.slots.push({
                "element": ele,
                "letter": letter
            });
        }
        this.buildSize();
    }
}


function isTouchDevice() {
    return 'ontouchstart' in document.documentElement;
}

//Polyfills
if (!Array.prototype.find) {
    Array.prototype.find = function (predicate) {
        'use strict';
        if (this == null) {
            throw new TypeError('Array.prototype.find called on null or undefined');
        }
        if (typeof predicate !== 'function') {
            throw new TypeError('predicate must be a function');
        }
        var list = Object(this);
        var length = list.length >>> 0;
        var thisArg = arguments[1];
        var value;

        for (var i = 0; i < length; i++) {
            value = list[i];
            if (predicate.call(thisArg, value, i, list)) {
                return value;
            }
        }
        return undefined;
    };
}

Number.prototype.mod = function (n) {
    return ((this % n) + n) % n;
};

if (!Array.prototype.findIndex) {
    Object.defineProperty(Array.prototype, 'findIndex', {
        value: function (predicate) {
            'use strict';
            if (this == null) {
                throw new TypeError('Array.prototype.findIndex called on null or undefined');
            }
            if (typeof predicate !== 'function') {
                throw new TypeError('predicate must be a function');
            }
            var list = Object(this);
            var length = list.length >>> 0;
            var thisArg = arguments[1];
            var value;

            for (var i = 0; i < length; i++) {
                value = list[i];
                if (predicate.call(thisArg, value, i, list)) {
                    return i;
                }
            }
            return -1;
        },
        enumerable: false,
        configurable: false,
        writable: false
    });
}

if (!Array.prototype.filter) {
    Array.prototype.filter = function (fun/*, thisArg*/) {
        'use strict';

        if (this === void 0 || this === null) {
            throw new TypeError();
        }

        var t = Object(this);
        var len = t.length >>> 0;
        if (typeof fun !== 'function') {
            throw new TypeError();
        }

        var res = [];
        var thisArg = arguments.length >= 2 ? arguments[1] : void 0;
        for (var i = 0; i < len; i++) {
            if (i in t) {
                var val = t[i];

                // NOTE: Technically this should Object.defineProperty at
                //       the next index, as push can be affected by
                //       properties on Object.prototype and Array.prototype.
                //       But that method's new, and collisions should be
                //       rare, so use the more-compatible alternative.
                if (fun.call(thisArg, val, i, t)) {
                    res.push(val);
                }
            }
        }

        return res;
    };
}

// Production steps of ECMA-262, Edition 5, 15.4.4.21
// Reference: http://es5.github.io/#x15.4.4.21
// https://tc39.github.io/ecma262/#sec-array.prototype.reduce
if (!Array.prototype.reduce) {
    Object.defineProperty(Array.prototype, 'reduce', {
        value: function (callback /*, initialValue*/) {
            if (this === null) {
                throw new TypeError('Array.prototype.reduce called on null or undefined');
            }
            if (typeof callback !== 'function') {
                throw new TypeError(callback + ' is not a function');
            }

            // 1. Let O be ? ToObject(this value).
            var o = Object(this);

            // 2. Let len be ? ToLength(? Get(O, "length")).
            var len = o.length >>> 0;

            // Steps 3, 4, 5, 6, 7
            var k = 0;
            var value;

            if (arguments.length == 2) {
                value = arguments[1];
            } else {
                while (k < len && !(k in o)) {
                    k++;
                }

                // 3. If len is 0 and initialValue is not present, throw a TypeError exception.
                if (k >= len) {
                    throw new TypeError('Reduce of empty array with no initial value');
                }
                value = o[k++];
            }

            // 8. Repeat, while k < len
            while (k < len) {
                // a. Let Pk be ! ToString(k).
                // b. Let kPresent be ? HasProperty(O, Pk).
                // c. If kPresent is true, then
                //    i. Let kValue be ? Get(O, Pk).
                //    ii. Let accumulator be ? Call(callbackfn, undefined, « accumulator, kValue, k, O »).
                if (k in o) {
                    value = callback(value, o[k], k, o);
                }

                // d. Increase k by 1.
                k++;
            }

            // 9. Return accumulator.
            return value;
        }
    });
}


// Production steps of ECMA-262, Edition 5, 15.4.4.19
// Reference: http://es5.github.io/#x15.4.4.19
if (!Array.prototype.map) {

    Array.prototype.map = function (callback, thisArg) {

        var T, A, k;

        if (this == null) {
            throw new TypeError(' this is null or not defined');
        }

        // 1. Let O be the result of calling ToObject passing the |this|
        //    value as the argument.
        var O = Object(this);

        // 2. Let lenValue be the result of calling the Get internal
        //    method of O with the argument "length".
        // 3. Let len be ToUint32(lenValue).
        var len = O.length >>> 0;

        // 4. If IsCallable(callback) is false, throw a TypeError exception.
        // See: http://es5.github.com/#x9.11
        if (typeof callback !== 'function') {
            throw new TypeError(callback + ' is not a function');
        }

        // 5. If thisArg was supplied, let T be thisArg; else let T be undefined.
        if (arguments.length > 1) {
            T = thisArg;
        }

        // 6. Let A be a new array created as if by the expression new Array(len)
        //    where Array is the standard built-in constructor with that name and
        //    len is the value of len.
        A = new Array(len);

        // 7. Let k be 0
        k = 0;

        // 8. Repeat, while k < len
        while (k < len) {

            var kValue, mappedValue;

            // a. Let Pk be ToString(k).
            //   This is implicit for LHS operands of the in operator
            // b. Let kPresent be the result of calling the HasProperty internal
            //    method of O with argument Pk.
            //   This step can be combined with c
            // c. If kPresent is true, then
            if (k in O) {

                // i. Let kValue be the result of calling the Get internal
                //    method of O with argument Pk.
                kValue = O[k];

                // ii. Let mappedValue be the result of calling the Call internal
                //     method of callback with T as the this value and argument
                //     list containing kValue, k, and O.
                mappedValue = callback.call(T, kValue, k, O);

                // iii. Call the DefineOwnProperty internal method of A with arguments
                // Pk, Property Descriptor
                // { Value: mappedValue,
                //   Writable: true,
                //   Enumerable: true,
                //   Configurable: true },
                // and false.

                // In browsers that support Object.defineProperty, use the following:
                // Object.defineProperty(A, k, {
                //   value: mappedValue,
                //   writable: true,
                //   enumerable: true,
                //   configurable: true
                // });

                // For best browser support, use the following:
                A[k] = mappedValue;
            }
            // d. Increase k by 1.
            k++;
        }

        // 9. return A
        return A;
    };
}
// names of known key codes (0-255)

/**
 * Number.prototype.format(n, x, s, c)
 *
 * @param integer n: length of decimal
 * @param integer x: length of whole part
 * @param mixed   s: sections delimiter
 * @param mixed   c: decimal delimiter
 */
Number.prototype.format = function(n, x, s, c) {
    var re = '\\d(?=(\\d{' + (x || 3) + '})+' + (n > 0 ? '\\D' : '$') + ')',
        num = this.toFixed(Math.max(0, ~~n));

    return (c ? num.replace('.', c) : num).replace(new RegExp(re, 'g'), '$&' + (s || ','));
};

var keyboardMap = [
    "", // [0]
    "", // [1]
    "", // [2]
    "CANCEL", // [3]
    "", // [4]
    "", // [5]
    "HELP", // [6]
    "", // [7]
    "BACK_SPACE", // [8]
    "TAB", // [9]
    "", // [10]
    "", // [11]
    "CLEAR", // [12]
    "ENTER", // [13]
    "ENTER_SPECIAL", // [14]
    "", // [15]
    "SHIFT", // [16]
    "CONTROL", // [17]
    "ALT", // [18]
    "PAUSE", // [19]
    "CAPS_LOCK", // [20]
    "KANA", // [21]
    "EISU", // [22]
    "JUNJA", // [23]
    "FINAL", // [24]
    "HANJA", // [25]
    "", // [26]
    "ESCAPE", // [27]
    "CONVERT", // [28]
    "NONCONVERT", // [29]
    "ACCEPT", // [30]
    "MODECHANGE", // [31]
    "SPACE", // [32]
    "PAGE_UP", // [33]
    "PAGE_DOWN", // [34]
    "END", // [35]
    "HOME", // [36]
    "LEFT", // [37]
    "UP", // [38]
    "RIGHT", // [39]
    "DOWN", // [40]
    "SELECT", // [41]
    "PRINT", // [42]
    "EXECUTE", // [43]
    "PRINTSCREEN", // [44]
    "INSERT", // [45]
    "DELETE", // [46]
    "", // [47]
    "0", // [48]
    "1", // [49]
    "2", // [50]
    "3", // [51]
    "4", // [52]
    "5", // [53]
    "6", // [54]
    "7", // [55]
    "8", // [56]
    "9", // [57]
    "COLON", // [58]
    "SEMICOLON", // [59]
    "LESS_THAN", // [60]
    "EQUALS", // [61]
    "GREATER_THAN", // [62]
    "QUESTION_MARK", // [63]
    "AT", // [64]
    "A", // [65]
    "B", // [66]
    "C", // [67]
    "D", // [68]
    "E", // [69]
    "F", // [70]
    "G", // [71]
    "H", // [72]
    "I", // [73]
    "J", // [74]
    "K", // [75]
    "L", // [76]
    "M", // [77]
    "N", // [78]
    "O", // [79]
    "P", // [80]
    "Q", // [81]
    "R", // [82]
    "S", // [83]
    "T", // [84]
    "U", // [85]
    "V", // [86]
    "W", // [87]
    "X", // [88]
    "Y", // [89]
    "Z", // [90]
    "OS_KEY", // [91] Windows Key (Windows) or Command Key (Mac)
    "", // [92]
    "CONTEXT_MENU", // [93]
    "", // [94]
    "SLEEP", // [95]
    "NUMPAD0", // [96]
    "NUMPAD1", // [97]
    "NUMPAD2", // [98]
    "NUMPAD3", // [99]
    "NUMPAD4", // [100]
    "NUMPAD5", // [101]
    "NUMPAD6", // [102]
    "NUMPAD7", // [103]
    "NUMPAD8", // [104]
    "NUMPAD9", // [105]
    "MULTIPLY", // [106]
    "ADD", // [107]
    "SEPARATOR", // [108]
    "SUBTRACT", // [109]
    "DECIMAL", // [110]
    "DIVIDE", // [111]
    "F1", // [112]
    "F2", // [113]
    "F3", // [114]
    "F4", // [115]
    "F5", // [116]
    "F6", // [117]
    "F7", // [118]
    "F8", // [119]
    "F9", // [120]
    "F10", // [121]
    "F11", // [122]
    "F12", // [123]
    "F13", // [124]
    "F14", // [125]
    "F15", // [126]
    "F16", // [127]
    "F17", // [128]
    "F18", // [129]
    "F19", // [130]
    "F20", // [131]
    "F21", // [132]
    "F22", // [133]
    "F23", // [134]
    "F24", // [135]
    "", // [136]
    "", // [137]
    "", // [138]
    "", // [139]
    "", // [140]
    "", // [141]
    "", // [142]
    "", // [143]
    "NUM_LOCK", // [144]
    "SCROLL_LOCK", // [145]
    "WIN_OEM_FJ_JISHO", // [146]
    "WIN_OEM_FJ_MASSHOU", // [147]
    "WIN_OEM_FJ_TOUROKU", // [148]
    "WIN_OEM_FJ_LOYA", // [149]
    "WIN_OEM_FJ_ROYA", // [150]
    "", // [151]
    "", // [152]
    "", // [153]
    "", // [154]
    "", // [155]
    "", // [156]
    "", // [157]
    "", // [158]
    "", // [159]
    "CIRCUMFLEX", // [160]
    "EXCLAMATION", // [161]
    "DOUBLE_QUOTE", // [162]
    "HASH", // [163]
    "DOLLAR", // [164]
    "PERCENT", // [165]
    "AMPERSAND", // [166]
    "UNDERSCORE", // [167]
    "OPEN_PAREN", // [168]
    "CLOSE_PAREN", // [169]
    "ASTERISK", // [170]
    "PLUS", // [171]
    "PIPE", // [172]
    "HYPHEN_MINUS", // [173]
    "OPEN_CURLY_BRACKET", // [174]
    "CLOSE_CURLY_BRACKET", // [175]
    "TILDE", // [176]
    "", // [177]
    "", // [178]
    "", // [179]
    "", // [180]
    "VOLUME_MUTE", // [181]
    "VOLUME_DOWN", // [182]
    "VOLUME_UP", // [183]
    "", // [184]
    "", // [185]
    "SEMICOLON", // [186]
    "EQUALS", // [187]
    "COMMA", // [188]
    "MINUS", // [189]
    "PERIOD", // [190]
    "SLASH", // [191]
    "BACK_QUOTE", // [192]
    "", // [193]
    "", // [194]
    "", // [195]
    "", // [196]
    "", // [197]
    "", // [198]
    "", // [199]
    "", // [200]
    "", // [201]
    "", // [202]
    "", // [203]
    "", // [204]
    "", // [205]
    "", // [206]
    "", // [207]
    "", // [208]
    "", // [209]
    "", // [210]
    "", // [211]
    "", // [212]
    "", // [213]
    "", // [214]
    "", // [215]
    "", // [216]
    "", // [217]
    "", // [218]
    "OPEN_BRACKET", // [219]
    "BACK_SLASH", // [220]
    "CLOSE_BRACKET", // [221]
    "QUOTE", // [222]
    "", // [223]
    "META", // [224]
    "ALTGR", // [225]
    "", // [226]
    "WIN_ICO_HELP", // [227]
    "WIN_ICO_00", // [228]
    "", // [229]
    "WIN_ICO_CLEAR", // [230]
    "", // [231]
    "", // [232]
    "WIN_OEM_RESET", // [233]
    "WIN_OEM_JUMP", // [234]
    "WIN_OEM_PA1", // [235]
    "WIN_OEM_PA2", // [236]
    "WIN_OEM_PA3", // [237]
    "WIN_OEM_WSCTRL", // [238]
    "WIN_OEM_CUSEL", // [239]
    "WIN_OEM_ATTN", // [240]
    "WIN_OEM_FINISH", // [241]
    "WIN_OEM_COPY", // [242]
    "WIN_OEM_AUTO", // [243]
    "WIN_OEM_ENLW", // [244]
    "WIN_OEM_BACKTAB", // [245]
    "ATTN", // [246]
    "CRSEL", // [247]
    "EXSEL", // [248]
    "EREOF", // [249]
    "PLAY", // [250]
    "ZOOM", // [251]
    "", // [252]
    "PA1", // [253]
    "WIN_OEM_CLEAR", // [254]
    "" // [255]
];

