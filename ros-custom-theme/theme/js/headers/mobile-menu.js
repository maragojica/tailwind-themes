/**
 * Mobile Menu - ADA Compliant
 * File: assets/js/headers/mobile-menu.js
 * Always loads for responsive behavior
 */

(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenuClose  = document.getElementById('mobile-menu-close');
        const mobileMenu       = document.getElementById('mobile-menu');
        const body             = document.body;

        if (!mobileMenuToggle || !mobileMenuClose || !mobileMenu) return;

        // FIX: Use matchMedia instead of window.innerWidth — no layout reflow
        const mobileBreakpoint = window.matchMedia('(max-width: 1023px)');
        let isMobile = mobileBreakpoint.matches;

        // Cache focusable elements — populated on open, cleared on close
        let focusableElements = null;

        /**
         * Open mobile menu
         */
        function openMobileMenu() {
            mobileMenuToggle.setAttribute('aria-expanded', 'true');
            mobileMenu.classList.remove('translate-x-full');
            mobileMenu.removeAttribute('aria-hidden');
            body.classList.add('mobile-menu-open');
            focusableElements = Array.from(mobileMenu.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])'
            ));

            setTimeout(function() {
                mobileMenuClose.focus();
            }, 300);
        }

        /**
         * Close mobile menu
         */
        function closeMobileMenu() {
            mobileMenu.classList.add('translate-x-full');
            mobileMenu.setAttribute('aria-hidden', 'true');
            mobileMenuToggle.setAttribute('aria-expanded', 'false');
            body.classList.remove('mobile-menu-open');
            // FIX: overflow reset handled by CSS — no inline style write
            focusableElements = null;
            mobileMenuToggle.focus();
        }

        /**
         * Initialize ARIA attributes
         */
        mobileMenuToggle.setAttribute('aria-expanded', 'false');
        mobileMenuToggle.setAttribute('aria-controls', 'mobile-menu');
        mobileMenuToggle.setAttribute('aria-label', 'Open mobile menu');
        mobileMenuClose.setAttribute('aria-label', 'Close mobile menu');

        /**
         * Toggle button click
         */
        mobileMenuToggle.addEventListener('click', function(event) {
            event.preventDefault();
            openMobileMenu();
        });

        /**
         * Close button click
         */
        mobileMenuClose.addEventListener('click', function(event) {
            event.preventDefault();
            closeMobileMenu();
        });

        /**
         * Close menu when clicking outside
         */
        document.addEventListener('click', function(event) {
            if (
                !mobileMenu.contains(event.target) &&
                !mobileMenuToggle.contains(event.target) &&
                !mobileMenu.classList.contains('translate-x-full')
            ) {
                closeMobileMenu();
            }
        });

        /**
         * Close menu on Escape key - ADA Compliance
         */
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && !mobileMenu.classList.contains('translate-x-full')) {
                closeMobileMenu();
            }
        });

        mobileMenu.addEventListener('keydown', function(event) {
            if (event.key !== 'Tab' || !focusableElements || !focusableElements.length) return;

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

        /**
         * Submenus
         */
        const submenuToggles = document.querySelectorAll('.menu-item-has-children > a');

        /**
         * Initialize submenus based on cached isMobile
         */
        function initSubmenus() {
            submenuToggles.forEach(function(toggle) {
                if (isMobile) {
                    toggle.setAttribute('aria-expanded', 'false');
                    toggle.parentElement.classList.remove('menu-open');
                } else {
                    toggle.setAttribute('aria-expanded', 'true');
                }
            });
        }

        initSubmenus();

        submenuToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function(event) {
                if (!isMobile) return;
                event.preventDefault();
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                this.parentElement.classList.toggle('menu-open', !isExpanded);
                this.setAttribute('aria-expanded', String(!isExpanded));
            });

            toggle.addEventListener('keydown', function(event) {
                if (isMobile && (event.key === 'Enter' || event.key === ' ')) {
                    event.preventDefault();
                    this.click();
                }
            });
        });
        mobileBreakpoint.addEventListener('change', function(e) {
            isMobile = e.matches;
            initSubmenus();

            if (!isMobile && !mobileMenu.classList.contains('translate-x-full')) {
                closeMobileMenu();
            }
        });
    });

})();