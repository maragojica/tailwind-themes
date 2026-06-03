/**
 * Sticky Header on Scroll
 * File: assets/js/headers/sticky-header.js
 * Only loads if sticky header is enabled
 */

(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        const header = document.querySelector('.site-header');
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        
        if (!header) {
            return; // Exit if header doesn't exist
        }

        let lastScrollTop = 0;
        let ticking = false;

        /**
         * Handle scroll with requestAnimationFrame for better performance
         */
        function handleScroll() {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            
            // Don't change header state if mobile menu is open
            if (mobileMenuToggle) {
                const isMobileMenuOpen = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
                if (isMobileMenuOpen) {
                    return;
                }
            }

            // Scrolling down
            if (scrollTop > lastScrollTop) {
                if (scrollTop > 0) {
                    header.classList.add('header-scrolled');
                    header.classList.remove('header-scrolled-top');
                }
            } 
            // Scrolling up
            else {
                if (scrollTop > 0) {
                    header.classList.add('header-scrolled-top');
                    header.classList.remove('header-scrolled');
                } else {
                    // At top of page
                    header.classList.remove('header-scrolled', 'header-scrolled-top');
                }
            }

            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
            ticking = false;
        }

        /**
         * Throttle scroll events with requestAnimationFrame
         */
        function requestTick() {
            if (!ticking) {
                window.requestAnimationFrame(handleScroll);
                ticking = true;
            }
        }

        /**
         * Listen for scroll events
         */
        window.addEventListener('scroll', requestTick, { passive: true });

        /**
         * Handle scroll to top button
         */
        const scrollToTopBtn = document.querySelector('.scrollToTopBtn');
        
        if (scrollToTopBtn) {
            // Show/hide scroll to top button
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    scrollToTopBtn.classList.add('show');
                } else {
                    scrollToTopBtn.classList.remove('show');
                }
            }, { passive: true });

            // Scroll to top on click
            scrollToTopBtn.addEventListener('click', function(event) {
                event.preventDefault();
                
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

                // Return focus to skip link for ADA compliance
                const skipLink = document.querySelector('.skip-link');
                if (skipLink) {
                    skipLink.focus();
                }
            });

            // ADA: Keyboard support for scroll to top
            scrollToTopBtn.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    scrollToTopBtn.click();
                }
            });
        }
    });

})();
