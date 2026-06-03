/**
 * Header Search - ADA Compliant
 * File: /js/headers/search.js
 * Only loads if search is enabled
 */

(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        const searchBtn   = document.getElementById('header-search-btn');
        const searchPopup = document.getElementById('searchPopup');
        const searchField = document.getElementById('search-field');
        const header      = document.getElementById('masthead');

        if (!searchBtn || !searchPopup || !searchField || !header) return;

        // Detect sticky — fixed class is added by PHP when sticky is on
        const isFixed = header.classList.contains('fixed') ||
                        header.classList.contains('always-visible') ||
                        header.classList.contains('hide-on-scroll-down');

        // Set popup position mode once — JS owns this, not CSS
        searchPopup.style.position = isFixed ? 'fixed' : 'absolute';

        function updateSearchPopupPosition() {
            const adminBar       = document.getElementById('wpadminbar');
            const adminBarHeight = adminBar ? adminBar.offsetHeight : 0;
            const headerRect     = header.getBoundingClientRect();

            if (isFixed) {
                // Fixed header — headerRect.bottom is viewport-relative, no scrollY needed
                searchPopup.style.top = headerRect.bottom + 'px';
            } else {
                // Non-sticky — convert viewport coords to document coords
                searchPopup.style.top = (headerRect.bottom + window.scrollY) + 'px';
            }
        }

        // ── Open
        function openSearch() {
            updateSearchPopupPosition();
            searchPopup.classList.add('active');
            searchBtn.setAttribute('aria-expanded', 'true');
            searchPopup.setAttribute('aria-hidden', 'false');
            document.body.classList.add('search-popup-open');
            // Double rAF — ensures position recalculates after browser paints active class
            requestAnimationFrame(function() {
                requestAnimationFrame(function() {
                    updateSearchPopupPosition();
                });
            });
            setTimeout(function() {
                searchField.focus();
            }, 100);
        }

        // ── Close
        function closeSearch() {
            searchPopup.classList.remove('active');
            searchBtn.setAttribute('aria-expanded', 'false');
            searchPopup.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('search-popup-open');
            searchBtn.focus();
        }

        // ── Toggle
        function toggleSearch() {
            searchPopup.classList.contains('active') ? closeSearch() : openSearch();
        }

        // ── Init ARIA
        searchBtn.setAttribute('aria-expanded', 'false');
        searchBtn.setAttribute('aria-controls', 'searchPopup');
        searchBtn.setAttribute('aria-label', 'Open search');
        searchPopup.setAttribute('aria-hidden', 'true');

        // ── Position on init
        requestAnimationFrame(function() {
            updateSearchPopupPosition();
        });

        // ── Reposition on resize
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(updateSearchPopupPosition, 100);
        }, { passive: true });

        // ── Reposition on scroll
        // Fixed: only when popup is open (header doesn't move)
        // Non-fixed: always so popup tracks header as page scrolls
        window.addEventListener('scroll', function() {
            if (!isFixed || searchPopup.classList.contains('active')) {
                requestAnimationFrame(updateSearchPopupPosition);
            }
        }, { passive: true });

        // ── Search button click
        searchBtn.addEventListener('click', function(event) {
            event.preventDefault();
            toggleSearch();
        });

        // ── Touch
        searchBtn.addEventListener('touchstart', function(event) {
            event.preventDefault();
            toggleSearch();
        }, { passive: false });

        // ── Click outside to close
        document.addEventListener('mousedown', function(event) {
            if (
                searchPopup.classList.contains('active') &&
                !searchPopup.contains(event.target) &&
                !searchBtn.contains(event.target)
            ) {
                closeSearch();
            }
        });

        // ── Escape key — ADA
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && searchPopup.classList.contains('active')) {
                closeSearch();
            }
        });

        // ── Focus trap — ADA
        searchPopup.addEventListener('keydown', function(event) {
            if (event.key !== 'Tab') return;
            const focusableElements = searchPopup.querySelectorAll(
                'input, button, [href], [tabindex]:not([tabindex="-1"])'
            );
            const first = focusableElements[0];
            const last  = focusableElements[focusableElements.length - 1];
            if (event.shiftKey) {
                if (document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                }
            } else {
                if (document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        // ── Sticky hide-on-scroll-down behaviour
        if (header.classList.contains('hide-on-scroll-down')) {
            let lastScrollTop = 0;
            let scrolling     = false;

            window.addEventListener('scroll', function() {
                if (!scrolling) {
                    scrolling = true;
                    requestAnimationFrame(function() {
                        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                        if (scrollTop > lastScrollTop && scrollTop > 100) {
                            header.classList.add('header-hidden');
                            header.classList.remove('header-scrolled-top');
                            header.classList.add('header-scrolled');
                            if (searchPopup.classList.contains('active')) closeSearch();
                        } else if (scrollTop < lastScrollTop) {
                            header.classList.remove('header-hidden');
                            header.classList.remove('header-scrolled');
                        }

                        if (scrollTop <= 50) {
                            header.classList.remove('header-hidden');
                            header.classList.remove('header-scrolled');
                            header.classList.add('header-scrolled-top');
                        }

                        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
                        scrolling     = false;
                    });
                }
            }, { passive: true });
        }

    });

})();