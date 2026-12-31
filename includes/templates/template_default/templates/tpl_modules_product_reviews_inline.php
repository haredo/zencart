<?php
/**
 * Module Template
 *
 * Loaded by the product-info display templates when a product has reviews.
 * Clicking the "Reviews" button (#productReviewLink) loads the product's reviews below that button,
 * instead of leaving the product page. The reviews are read from the product_reviews page (its
 * #productReviewsList element), so both pages show the same content. If JavaScript is not
 * available, or the reviews cannot be loaded, the button opens the product_reviews page.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: New in v3.0.0 $
 */
?>
<div id="productReviewsInline" class="clearBoth" role="region" aria-labelledby="productReviewsButton" hidden></div>
<script>
(function () {
    const button = document.querySelector('#productReviewLink a');
    const region = document.getElementById('productReviewsInline');
    if (!button || !region || !window.fetch || !window.DOMParser) {
        return;
    }

    let loaded = false;

    const toggle = function (show) {
        region.hidden = !show;
        button.setAttribute('aria-expanded', show ? 'true' : 'false');
    };

    const load = function (url) {
        region.setAttribute('aria-busy', 'true');
        return fetch(url, {credentials: 'same-origin'})
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.text();
            })
            .then(function (html) {
                const list = new DOMParser().parseFromString(html, 'text/html').getElementById('productReviewsList');
                if (!list) {
                    throw new Error('No reviews list');
                }
                region.replaceChildren(document.importNode(list, true));
                region.removeAttribute('aria-busy');
                loaded = true;
                toggle(true);
            })
            .catch(function () {
                window.location.href = url;
            });
    };

    button.id = 'productReviewsButton';
    button.setAttribute('role', 'button');
    button.setAttribute('aria-controls', region.id);
    button.setAttribute('aria-expanded', 'false');

    button.addEventListener('click', function (event) {
        // Leave "open in a new tab/window" clicks to the browser.
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }
        event.preventDefault();
        if (loaded) {
            toggle(region.hidden);
        } else if (!region.hasAttribute('aria-busy')) {
            load(button.href);
        }
    });

    // The link now acts as a button, so the space bar must work too.
    button.addEventListener('keydown', function (event) {
        if (event.key === ' ') {
            event.preventDefault();
            button.click();
        }
    });

    // Keep the reviews' page links on the product page as well.
    region.addEventListener('click', function (event) {
        const link = event.target.closest('[data-reviews-pages] a[href]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }
        event.preventDefault();
        load(link.href).then(function () {
            region.tabIndex = -1;
            region.focus();
        });
    });
})();
</script>
