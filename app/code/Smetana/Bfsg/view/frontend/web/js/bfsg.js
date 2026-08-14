define(['jquery'], function($) {
    'use strict';

    var DEBUG = true;
    function log() {
        if (DEBUG && window.console) {
            console.log.apply(console, arguments);
        }
    }

    log('Smetana_Bfsg bfsg.js geladen');

    $(document).ready(function() {
        log('Document ready - starte Accessibility Check');

        function setAriaAttributes($el, attrs) {
            if ($el.length) {
                $el.attr(attrs);
            }
        }

        function addOwlNavAccessibility() {
            setAriaAttributes($('.owl-prev'), {
                'role': 'button',
                'aria-label': 'Zurück',
                'title': 'Zurück'
            });
            $('.owl-prev i').attr('aria-hidden', 'true');

            setAriaAttributes($('.owl-next'), {
                'role': 'button',
                'aria-label': 'Weiter',
                'title': 'Weiter'
            });
            $('.owl-next i').attr('aria-hidden', 'true');
        }

        function ensureSearchInputLabel() {
            var $input = $('#search');
            if ($input.length) {
                if ($('label[for="search"]').length === 0) {
                    $('<label/>', {
                        'for': 'search',
                        'class': 'sr-only',
                        text: 'Suchbegriff eingeben'
                    }).insertBefore($input);
                }
                if (!$input.attr('aria-label')) {
                    $input.attr('aria-label', 'Suchbegriff eingeben');
                }
            }
        }

        function fixEmptyAdvancedSearchLinks() {
            $('a.advanced_search').each(function() {
                var $link = $(this);
                if ($link.text().trim() === '' && !$link.attr('aria-label')) {
                    $link.attr('aria-label', 'Suche starten');
                }
            });
        }

        function fixSpacerImages() {
            $('img').each(function() {
                var $img = $(this);
                var width = parseInt($img.attr('width'), 10);
                var height = parseInt($img.attr('height'), 10);
                if (
                    (!isNaN(width) && width <= 1) &&
                    (!isNaN(height) && height <= 1) &&
                    !$img.attr('alt')
                ) {
                    $img.attr('alt', '');
                    $img.attr('title', '');
                }
            });
        }

        function fixDuplicateIDs() {
            var seen = {};
            $('[id]').each(function() {
                var id = this.id;
                if (seen[id]) {
                    var newId, i = 1;
                    do {
                        newId = id + '-' + i;
                        i++;
                    } while (document.getElementById(newId));
                    this.id = newId;
                } else {
                    seen[id] = true;
                }
            });
        }

        function fixSpecificInvalidLinks() {
            // Link mit id="contentarea"
            var $contentarea = $("a#contentarea");
            if ($contentarea.length) {
                var href = $contentarea.attr('href');
                if (typeof href === 'undefined' || href === '' || href === false) {
                    $contentarea.attr('href', '#');
                    $contentarea.attr('aria-label', 'Zum Hauptinhalt springen');
                }
            }
            // Link mit class="action compare no-display"
            var $compare = $("a.action.compare.no-display");
            if ($compare.length) {
                $compare.each(function() {
                    var href = $(this).attr('href');
                    if (typeof href === 'undefined' || href === '' || href === false) {
                        $(this).attr('href', '#');
                    }
                });
            }
        }

        function fixIframeTitles() {
            $('iframe').each(function() {
                var $iframe = $(this);
                var title = $iframe.attr('title');
                if (typeof title === 'undefined' || title === '') {
                    $iframe.attr('title', 'Leerer Frame für Tracking');
                }
            });
        }

        function removeAriaLabelFromLimiter() {
            $('#limiter').removeAttr('aria-label');
        }

        function addAriaLabelToActionClose() {
            $('button.action-close').attr('aria-label', 'Cookie-Hinweis schließen');
        }

        function checkAccessibility() {
            addOwlNavAccessibility();
            ensureSearchInputLabel();
            fixEmptyAdvancedSearchLinks();
            fixSpacerImages();
            fixDuplicateIDs();
            fixSpecificInvalidLinks();
            fixIframeTitles();
            removeAriaLabelFromLimiter();
            addAriaLabelToActionClose();
        }

        checkAccessibility();

        var attempts = 0;
        var interval = setInterval(function() {
            if (attempts > 6) {
                clearInterval(interval);
                log('Accessibility Check beendet');
                return;
            }
            checkAccessibility();
            attempts++;
        }, 500);
    });
}); 