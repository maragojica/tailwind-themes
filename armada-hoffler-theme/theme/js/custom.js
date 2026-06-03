// Table of Contents:
// 1. AOS
// 2. Hero slider Properties
// 3. Gallery slider
// 4. Fancybox
// 5. Custom Dropdowns Properties


(function($, window, document) { "use strict";

  /*--------------------------------------------------------------
  # AOS
  --------------------------------------------------------------*/
 
// Ensure AOS.js is loaded before initializing
if (typeof AOS !== 'undefined') {
  // Debounce function to prevent excessive AOS.refresh calls
  let refreshTimeout;
  function debouncedAOSRefresh() {
    clearTimeout(refreshTimeout);
    refreshTimeout = setTimeout(() => {
      requestAnimationFrame(() => {
        AOS.refresh();
      });
    }, 150);
  }

  // Initialize AOS on DOM ready
  document.addEventListener('DOMContentLoaded', function() {
    AOS.init({     
      duration: 400,
      easing: 'ease-out-cubic',
      once: true,
      offset: 20, 
      delay: 5,
      disableMutationObserver: true, 
      anchorPlacement: 'top-bottom',
    });

    // Refresh AOS when lazyloaded images finish loading
    const lazyImages = document.querySelectorAll('img.lazyloaded');
    let loadedCount = 0;
    const totalImages = lazyImages.length;

    if (totalImages > 0) {
      lazyImages.forEach(function(img) {
        if (img.complete) {
          loadedCount++;
          // Only refresh after all complete images are counted
          if (loadedCount === totalImages) {
            debouncedAOSRefresh();
          }
        } else {
          img.addEventListener('load', function() {
            loadedCount++;
            // Refresh only after last image loads
            if (loadedCount === totalImages) {
              debouncedAOSRefresh();
            }
          }, { once: true });
        }
      });
    }
  });

  // Refresh after all resources loaded
  window.addEventListener('load', function() {
    debouncedAOSRefresh();
  });

  // If using lazysizes library, listen for its event
  document.addEventListener('lazyloaded', debouncedAOSRefresh);
}

/*--------------------------------------------------------------
# Hero slider Properties
--------------------------------------------------------------*/
jQuery(document).ready(function($) {
  var $slider = $('.hero-properties-slider');

  function hidePrevArrow(event) {
    var currentIndex = event.item.index;
    var $prev = $('.owl-prev');
    if (currentIndex === 0) {
      $prev.addClass('opacity-0 pointer-events-none');
    } else {
      $prev.removeClass('opacity-0 pointer-events-none');
    }
  }

  function updateDotsAccessibility(target) {
    // Use requestAnimationFrame to batch DOM reads/writes
    requestAnimationFrame(function() {
      const $dots = $(target).find('.owl-dot');
      const dotsArray = $dots.toArray();
      
      dotsArray.forEach(function(dot, index) {
        $(dot)
          .attr('aria-label', 'Go to slide ' + (index + 1))
          .attr('role', 'button');
      });
    });
  }

  if ($slider.length > 0) {
    $slider.owlCarousel({
      items: 1,
      loop: true,
      nav: true,
      dots: true,
      autoplay: true,
      autoplayTimeout: 8000,
      smartSpeed: 800,
      touchDrag: true,
      mouseDrag: true,
      autoplayHoverPause: true,
      navText: [
        '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 53 53" fill="none"><g filter="url(#filter0_d_2341_12590)"><circle cx="22.5" cy="22.5" r="22.5" transform="matrix(-1 0 0 1 52 1)" fill="white"/><path d="M35.2856 24.2124H22.4285M22.4285 24.2124L28.4285 19M22.4285 24.2124L28.4285 29.2857" stroke="#78BDDD" stroke-width="2" stroke-linecap="round"/></g><defs><filter id="filter0_d_2341_12590" x="0" y="0" width="53" height="53" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/><feOffset dx="-3" dy="3"/><feGaussianBlur stdDeviation="2"/><feComposite in2="hardAlpha" operator="out"/><feColorMatrix type="matrix" values="0 0 0 0 0.254902 0 0 0 0 0.278431 0 0 0 0 0.294118 0 0 0 0.45 0"/><feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2341_12590"/><feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2341_12590" result="shape"/></filter></defs></svg>',
        '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 53 53" fill="none"><g filter="url(#filter0_d_2341_9859)"><circle cx="29.5" cy="23.5" r="22.5" fill="white"/><path d="M23.7142 24.2124H36.5714M36.5714 24.2124L30.5714 19M36.5714 24.2124L30.5714 29.2857" stroke="#78BDDD" stroke-width="2" stroke-linecap="round"/></g><defs><filter id="filter0_d_2341_9859" x="0" y="0" width="53" height="53" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/><feOffset dx="-3" dy="3"/><feGaussianBlur stdDeviation="2"/><feComposite in2="hardAlpha" operator="out"/><feColorMatrix type="matrix" values="0 0 0 0 0.254902 0 0 0 0 0.278431 0 0 0 0 0.294118 0 0 0 0.45 0"/><feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2341_9859"/><feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2341_9859" result="shape"/></filter></defs></svg>'
      ],
      responsive: {
        0: { items: 1 },
        768: { items: 1, smartSpeed: 2000, autoplay: true },
        992: { items: 1 }
      },
      onInitialized: function(event) {
        hidePrevArrow(event);
        updateDotsAccessibility(event.target);
        
        // Add titles to navigation buttons after initialization
        requestAnimationFrame(function() {
          $(".owl-next").attr("title", "Next Slider");
          $(".owl-prev").attr("title", "Previous Slider");
        });
      },
      onTranslated: function(event) {
        hidePrevArrow(event);
        updateDotsAccessibility(event.target);
      },
    });
  }
});


/*--------------------------------------------------------------
# Gallery slider
--------------------------------------------------------------*/
jQuery(document).ready(function($) {
  var $slider = $('.slider-gallery');

  function hidePrevArrow(event) {
    var currentIndex = event.item.index;
    var $prev = $('.owl-prev');
    if (currentIndex === 0) {
      $prev.addClass('opacity-0 pointer-events-none');
    } else {
      $prev.removeClass('opacity-0 pointer-events-none');
    }
  }

  function setActiveSlide() {
    requestAnimationFrame(function() {
      $(".item").removeClass("active");
      $(".owl-item.active").eq(0).find(".item").addClass("active");
    });
  }

  function updateDotsAccessibility(target) {
    requestAnimationFrame(function() {
      const $dots = $(target).find('.owl-dot');
      const dotsArray = $dots.toArray();
      
      dotsArray.forEach(function(dot, index) {
        $(dot)
          .attr('aria-label', 'Go to slide ' + (index + 1))
          .attr('role', 'button');
      });
    });
  }

  if ($slider.length > 0) {
    $slider.owlCarousel({
      loop: true,
      nav: true,
      dots: false,
      autoplay: true,
      margin: 21,
      autoplayTimeout: 8000,
      smartSpeed: 800,
      touchDrag: true,
      mouseDrag: true,
      autoplayHoverPause: true,
      navText: [
        '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 53 53" fill="none"><g filter="url(#filter0_d_2341_12590)"><circle cx="22.5" cy="22.5" r="22.5" transform="matrix(-1 0 0 1 52 1)" fill="white"/><path d="M35.2856 24.2124H22.4285M22.4285 24.2124L28.4285 19M22.4285 24.2124L28.4285 29.2857" stroke="#78BDDD" stroke-width="2" stroke-linecap="round"/></g><defs><filter id="filter0_d_2341_12590" x="0" y="0" width="53" height="53" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/><feOffset dx="-3" dy="3"/><feGaussianBlur stdDeviation="2"/><feComposite in2="hardAlpha" operator="out"/><feColorMatrix type="matrix" values="0 0 0 0 0.254902 0 0 0 0 0.278431 0 0 0 0 0.294118 0 0 0 0.45 0"/><feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2341_12590"/><feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2341_12590" result="shape"/></filter></defs></svg>',
        '<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 53 53" fill="none"><g filter="url(#filter0_d_2341_9859)"><circle cx="29.5" cy="23.5" r="22.5" fill="white"/><path d="M23.7142 24.2124H36.5714M36.5714 24.2124L30.5714 19M36.5714 24.2124L30.5714 29.2857" stroke="#78BDDD" stroke-width="2" stroke-linecap="round"/></g><defs><filter id="filter0_d_2341_9859" x="0" y="0" width="53" height="53" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/><feOffset dx="-3" dy="3"/><feGaussianBlur stdDeviation="2"/><feComposite in2="hardAlpha" operator="out"/><feColorMatrix type="matrix" values="0 0 0 0 0.254902 0 0 0 0 0.278431 0 0 0 0 0.294118 0 0 0 0.45 0"/><feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2341_9859"/><feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2341_9859" result="shape"/></filter></defs></svg>'
      ],
      responsive: {
        0: { items: 1.3, center: true },
        768: { items: 1.3, center: true },
        992: { items: 2.3, center: true },
        1200: { items: 3 },
        1400: { items: 4 }
      },
      onInitialized: function(event) {
        hidePrevArrow(event);
        setActiveSlide();
        updateDotsAccessibility(event.target);

        // Add titles to navigation buttons after initialization
        requestAnimationFrame(function() {
          $(".owl-next").attr("title", "Next Slider");
          $(".owl-prev").attr("title", "Previous Slider");
        });
      },
      onTranslated: function(event) {
        hidePrevArrow(event);
        setActiveSlide();
        updateDotsAccessibility(event.target);
      }
    });
  }
});

/*--------------------------------------------------------------
# Fancybox
--------------------------------------------------------------*/
document.addEventListener("DOMContentLoaded", function () {
    
    // Wait for Fancybox to load (since it's deferred)
    setTimeout(function() {
        
        if (typeof Fancybox !== 'undefined') {
            Fancybox.bind('[data-fancybox="gallery"]', {
                Toolbar: {
                    display: [
                        "slideshow",
                        "fullscreen",
                        "close"
                    ]
                },
                Thumbs: {
                    autoStart: false
                }
            });
        }
        
    }, 100);
    
});

 /*--------------------------------------------------------------
  # Custom Dropdowns Properties
  --------------------------------------------------------------*/
$(document).ready(function () {
  // COMMUNITY DROPDOWN
  $('.dropdown__button__community').on('click', function(e){
    e.preventDefault();
    e.stopPropagation();
    $('.select-category-community').not($(this).siblings('.select-category-community')).removeClass('active');
    $('.dropdown__button__community').not(this).find('.chevron-down').removeClass('open');
    $(this).siblings('.select-category-community').toggleClass('active');
    $(this).find('.chevron-down').toggleClass('open');
  });

  $('.select-category-community .community-link').on('click', function(e){
    e.preventDefault();
    var $dropdown = $(this).closest('.select-category-community');
    var $button = $dropdown.siblings('.dropdown__button__community');
    var itemValue = $(this).data('category-id');
    var itemText = $(this).text().trim();
    $button.find('span').text('STATE: ' + itemText).parent().attr('data-value', itemValue);
    $dropdown.removeClass('active');
    $button.find('.chevron-down').removeClass('open');
    $dropdown.find('.filter-category').removeClass('active');
    $(this).closest('.filter-category').addClass('active');
  });

  // ASSETS DROPDOWN
  $('.dropdown__button__assets').on('click', function(e){
    e.preventDefault();
    e.stopPropagation();
    $('.select-category-assets').not($(this).siblings('.select-category-assets')).removeClass('active');
    $('.dropdown__button__assets').not(this).find('.chevron-down').removeClass('open');
    $(this).siblings('.select-category-assets').toggleClass('active');
    $(this).find('.chevron-down').toggleClass('open');
  });

  // Changed from .assets-link to .asset-link (singular)
  $('.select-category-assets .asset-link').on('click', function(e){
    e.preventDefault();
    var $dropdown = $(this).closest('.select-category-assets');
    var $button = $dropdown.siblings('.dropdown__button__assets');
    var itemValue = $(this).data('category-id');
    var itemText = $(this).text().trim();
    $button.find('span').text('STATE: ' + itemText).parent().attr('data-value', itemValue);
    $dropdown.removeClass('active');
    $button.find('.chevron-down').removeClass('open');
    $dropdown.find('.filter-category').removeClass('active');
    $(this).closest('.filter-category').addClass('active');
  });

  $(document).on('click', function(e){
    $('.select-category-community, .select-category-assets').removeClass('active');
    $('.dropdown__button__community .chevron-down, .dropdown__button__assets .chevron-down').removeClass('open');
  });
});

// eslint-disable-next-line no-undef
})(jQuery, window, document); 
  

      
   