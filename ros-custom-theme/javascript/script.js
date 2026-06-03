/**
 * Front-end JavaScript
 *
 * The JavaScript code you place here will be processed by esbuild. The output
 * file will be created at `../theme/js/script.min.js` and enqueued in
 * `../theme/functions.php`.
 *
 * For esbuild documentation, please see:
 * https://esbuild.github.io/
 */

/*--------------------------------------------------------------
# Lazy Load Fade-in 
--------------------------------------------------------------*/
(function () {
   
    document.addEventListener('load', function (e) {
        const img = e.target;
        if (
            img.tagName !== 'IMG' ||
            img.getAttribute('loading') !== 'lazy' ||
            img.classList.contains('skip-lazy')
        ) return;
        img.classList.add('loaded');
    }, true);

   
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('img[loading="lazy"]:not(.skip-lazy)').forEach(function (img) {
            if (img.complete && img.naturalWidth > 0) {
                img.classList.add('loaded');
            }
        });
    });
}());

/*--------------------------------------------------------------
# Custom Videos
--------------------------------------------------------------*/

document.addEventListener('DOMContentLoaded', () => {

    const players = document.querySelectorAll('.player');
    if ( !players.length ) return;

    const io = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if ( !entry.isIntersecting ) return;

            const p = entry.target;
            io.unobserve(p);

            const player = new Plyr(p, {
                fullscreen: { enabled: true, fallback: true, iosNative: true }
            });
           
            player.on('ready', () => {
                player.elements.container
                    .querySelectorAll('input[type="range"]')
                    .forEach(el => el.setAttribute('aria-required', 'false'));
            });

            p.addEventListener('dblclick', () => player.fullscreen.enter());
        });
    }, {
        rootMargin: '200px'
    });

    players.forEach(p => {
        if ( p && document.body.contains(p) ) {
            io.observe(p);
        }
    });
});

/*--------------------------------------------------------------
# Accordions
--------------------------------------------------------------*/

document.addEventListener('DOMContentLoaded', function () {

    const wrappers = document.querySelectorAll('[data-faq-icon-style]');

    wrappers.forEach(function (wrapper) {
        const iconStyle = wrapper.dataset.faqIconStyle || 'swap';
        const headers   = Array.from(wrapper.querySelectorAll('.accordion-header'));

        // ── Set up initial state ─────────────────────────────────────────────
        headers.forEach(function (header) {
            const panel       = document.getElementById(header.getAttribute('aria-controls'));
            const isFirstOpen = header.getAttribute('aria-expanded') === 'true';
            if (!panel) return;

            panel.setAttribute('aria-hidden', isFirstOpen ? 'false' : 'true');
            _syncIconState(header, iconStyle, isFirstOpen);
        });

        // ── Click handler ────────────────────────────────────────────────────
        headers.forEach(function (header) {
            header.addEventListener('click', function () {
                const panel  = document.getElementById(header.getAttribute('aria-controls'));
                const isOpen = header.getAttribute('aria-expanded') === 'true';
                if (!panel) return;

                if (isOpen) {
                    _closeItem(header, panel, iconStyle);
                } else {
                    _closeAll(headers, iconStyle);
                    _openItem(header, panel, iconStyle);
                }
            });
        });
        headers.forEach(function (header, index) {
            header.addEventListener('keydown', function (e) {
                let targetIndex = null;
                switch (e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        targetIndex = (index + 1) % headers.length;
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        targetIndex = (index - 1 + headers.length) % headers.length;
                        break;
                    case 'Home':
                        e.preventDefault();
                        targetIndex = 0;
                        break;
                    case 'End':
                        e.preventDefault();
                        targetIndex = headers.length - 1;
                        break;
                }
                if (targetIndex !== null) headers[targetIndex].focus();
            });
        });
    });
    function _openItem(header, panel, iconStyle) {
        header.setAttribute('aria-expanded', 'true');
        panel.setAttribute('aria-hidden', 'false');     
        _syncIconState(header, iconStyle, true);
    }

    function _closeItem(header, panel, iconStyle) {
        header.setAttribute('aria-expanded', 'false');
        panel.setAttribute('aria-hidden', 'true');      
        _syncIconState(header, iconStyle, false);
    }

    function _closeAll(headers, iconStyle) {
        headers.forEach(function (h) {
            const p = document.getElementById(h.getAttribute('aria-controls'));
            if (p && h.getAttribute('aria-expanded') === 'true') {
                _closeItem(h, p, iconStyle);
            }
        });
    }
    function _syncIconState(header, iconStyle, isOpen) {
        if (iconStyle !== 'swap') return;

        const closedIcon = header.querySelector('.indicator-closed');
        const openIcon   = header.querySelector('.indicator-open');
        if (!closedIcon || !openIcon) return;

        if (isOpen) {
            closedIcon.classList.add('hidden');
            openIcon.classList.remove('hidden');
        } else {
            closedIcon.classList.remove('hidden');
            openIcon.classList.add('hidden');
        }
    }
});


/*--------------------------------------------------------------
# Load More Posts
--------------------------------------------------------------*/
document.addEventListener('DOMContentLoaded', function () {
	const postCards = document.querySelectorAll('.post-item');
	const loadMoreBtn = document.querySelector('.load-more-post');
	
	let currentIndex = 0;
	const increment = 6;

	function showPosts() {
		let lastShownIndex = -1;
		for (let i = currentIndex; i < currentIndex + increment && i < postCards.length; i++) {
			postCards[i].style.display = '';
			lastShownIndex = i;
		}
		currentIndex += increment;
		if (currentIndex >= postCards.length) {
			if (loadMoreBtn) loadMoreBtn.style.visibility = 'hidden';
		}
		return lastShownIndex;
	}

	// Initially hide all, then show first 6
	postCards.forEach(card => card.style.display = 'none');
	showPosts();

	if (loadMoreBtn) {
		function handleLoadMore(e) {
			e.preventDefault();
			const lastShownIndex = showPosts();
			if (lastShownIndex !== -1) {
				const lastCard = postCards[lastShownIndex];
				lastCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		}
		loadMoreBtn.addEventListener('click', handleLoadMore);
		loadMoreBtn.addEventListener('touchstart', handleLoadMore);
	}
});

/*--------------------------------------------------------------
# Counters
--------------------------------------------------------------*/
document.addEventListener('DOMContentLoaded', function () {

  function easeOutQuad(t) {
    return t * (2 - t);
  }

  function animateCounter(el) {
    const countTo = parseFloat(el.getAttribute('data-count'));
    const isFloat = el.getAttribute('data-count').includes('.');
    const decimals = isFloat ? (el.getAttribute('data-count').split('.')[1]?.length || 1) : 0;
    const duration = 2000;
    const start = performance.now();

    el.classList.add('animated');

    function update(now) {
      const elapsed = now - start;
      const progress = Math.min(elapsed / duration, 1);
      const eased = easeOutQuad(progress);
      const current = eased * countTo;

      el.textContent = isFloat
        ? current.toFixed(decimals)
        : Math.ceil(current).toLocaleString();

      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        el.textContent = isFloat
          ? countTo.toFixed(decimals)
          : countTo.toLocaleString();
      }
    }

    requestAnimationFrame(update);
  }
 
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        el.closest('.box-counters')?.classList.add('in-view');
        animateCounter(el);
        observer.unobserve(el);
      }
    });
  }, { threshold: 0.2 });

  document.querySelectorAll('.counter-number:not(.animated)').forEach(el => {
    observer.observe(el);
  });

});


/*--------------------------------------------------------------
# Logos Slider
--------------------------------------------------------------*/
(function () {
    'use strict';

    function waitForOwl(callback) {
        if (typeof jQuery !== 'undefined' && typeof jQuery.fn.owlCarousel !== 'undefined') {
            callback();
        } else {
            setTimeout(function () { waitForOwl(callback); }, 50);
        }
    }

    function initLogosSlider() {
        const logosSliders = document.querySelectorAll('.logos-slider');
        if (logosSliders.length === 0) return;

        logosSliders.forEach(function (sliderElement) {
            const $slider = jQuery(sliderElement);
            if ($slider.hasClass('owl-loaded')) return;

            $slider.owlCarousel({
                loop: false,
                dots: false,
                mouseDrag: true,
                touchDrag: true,
                autoplay: false,
                nav: true,
                navText: [
                    '<span aria-hidden="true">‹</span>',
                    '<span aria-hidden="true">›</span>'
                ],
                responsive: {
                    0:    { items: 2, margin: 20 },
                    480:  { items: 3, margin: 20 },
                    768:  { items: 4, margin: 30 },
                    1024: { items: 5, margin: 40 }
                },
                onInitialized: function () { onSliderReady(sliderElement); },
                onRefreshed:   function () { onSliderReady(sliderElement); },
                onTranslated:  function () { fixARIA(sliderElement); }
            });

            let isDragging = false;
            $slider.on('drag.owl.carousel',    function () { isDragging = true; });
            $slider.on('dragged.owl.carousel', function () {
                setTimeout(function () { isDragging = false; }, 100);
            });
            $slider.on('click', '.logo-link', function (e) {
                if (isDragging) { e.preventDefault(); return false; }
            });
        });
    }

    function onSliderReady(sliderElement) {
        fixARIA(sliderElement);
        toggleNav(sliderElement);
    }

    function toggleNav(sliderElement) {
        const $slider = jQuery(sliderElement);
        const data    = $slider.data('owl.carousel');
        if (!data) return;

        const total   = $slider.find('.owl-item:not(.cloned)').length;
        const visible = data.settings.items;

        $slider.find('.owl-nav').toggle(total > visible);
    }

    function fixARIA(sliderElement) {
        const $slider = jQuery(sliderElement);

        $slider.removeAttr('role aria-live aria-atomic');
        $slider.attr({ role: 'region', 'aria-label': 'Partner logos' });

        sliderElement.querySelectorAll('.owl-nav button').forEach(function (btn) {
            btn.removeAttribute('role');
            btn.setAttribute('aria-label', btn.classList.contains('owl-prev') ? 'Previous logos' : 'Next logos');
        });

        sliderElement.querySelectorAll('.owl-item.cloned').forEach(function (item) {
            item.setAttribute('aria-hidden', 'true');
        });
    }

    waitForOwl(function () {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLogosSlider);
        } else {
            initLogosSlider();
        }
    });

    let resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            document.querySelectorAll('.logos-slider.owl-loaded').forEach(function (slider) {
                jQuery(slider).trigger('destroy.owl.carousel');
                jQuery(slider).removeClass('owl-loaded owl-drag');
            });
            initLogosSlider();
        }, 250);
    });

})();