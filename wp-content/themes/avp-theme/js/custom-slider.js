$(document).ready(function () {



  var baseUrl = (typeof avpTheme !== 'undefined') 

      ? avpTheme.uri + '/' 

      : '';



  $('.hero-slider').owlCarousel({

    loop: true,

    lazyLoad: true,

    items: 1,

    margin: 0,

    nav: true,

    navText: [

      '<span class="nav-btn prev"><img src="' + baseUrl + 'images/owl-nav-prev.svg" width="18" height="18"></span>',

      '<span class="nav-btn next"><img src="' + baseUrl + 'images/owl-nav-next.svg" width="18" height="18"></span>',

    ],

    dots: false,

    autoplay: true,

    autoplayTimeout: 3000,

    smartSpeed: 1000,

    autoplayHoverPause: true,

  });



  // Common config

  var sliderConfig = {

    loop: true,

    lazyLoad: true,

    margin: 24,

    nav: false,

    dots: false,

    autoplay: true,

    autoplayTimeout: 3000,

    autoplayHoverPause: true,

    mouseDrag: true,

    touchDrag: true,

    pullDrag: true,

    smartSpeed: 600

  };



  // Init sliders

  var treatment = $('.treatment-slider').owlCarousel({

    ...sliderConfig,

    responsive: {

      0: { items: 1 },

      600: { items: 2 },

      1000: { items: 3 },

      1500: { items: 4 }

    }

  });



  var therapies = $('.therapies-slider').owlCarousel({

    ...sliderConfig,

    responsive: {

      0: { items: 1 },

      600: { items: 2 },

      1300: { items: 3 }

    }

  });



  var specialities = $('.specialities-slider').owlCarousel({

    ...sliderConfig,

    responsive: {

      0: { items: 1 },

      600: { items: 2 },

      1000: { items: 3 },

      1300: { items: 4 }

    }

  });



  var testimonials = $('.testimonials-slider').owlCarousel({

    ...sliderConfig,

    responsive: {

      0: { items: 1 },

      600: { items: 2 },

      1000: { items: 3 }

    }

  });



  // Team slider — dynamically decide loop based on item count vs visible items

  var $teamSlider = $('.team-slider');

  if ($teamSlider.length) {

    var totalItems = $teamSlider.find('.slider-item').length;



    // Determine how many items are visible at current viewport

    var vw = $(window).width();

    var visibleItems = 1;

    if (vw >= 1300) visibleItems = 4;

    else if (vw >= 1000) visibleItems = 3;

    else if (vw >= 600) visibleItems = 2;



    // Only loop if there are MORE items than visible slots

    var shouldLoop = totalItems > visibleItems;



    $teamSlider.owlCarousel({

      loop: shouldLoop,

      rewind: !shouldLoop,   // rewind if not looping

      margin: 24,

      nav: false,

      dots: false,

      autoplay: shouldLoop,  // only autoplay if looping makes sense

      autoplayTimeout: 3000,

      autoplayHoverPause: true,

      mouseDrag: true,

      touchDrag: true,

      pullDrag: true,

      smartSpeed: 600,

      responsive: {

        0:    { items: 1 },

        600:  { items: 2 },

        1000: { items: 3 },

        1300: { items: 4 }

      }

    });

  }



  // Custom nav (works for all sliders)

  $('.slider-wrapper').each(function () {

    var $wrapper = $(this);

    var $carousel = $wrapper.find('.owl-carousel');



    $wrapper.find('.owl-prev').on('click', function () {

      $carousel.trigger('prev.owl.carousel');

    });



    $wrapper.find('.owl-next').on('click', function () {

      $carousel.trigger('next.owl.carousel');

    });

  });



  $('.partners-slider').owlCarousel({

    loop: true,

    margin: 24,

    nav: false,

    navText: [

      '<span class="nav-btn prev"><img src="' + baseUrl + 'images/owl-nav-prev.svg"></span>',

      '<span class="nav-btn next"><img src="' + baseUrl + 'images/owl-nav-next.svg"></span>',

    ],

    dots: false,

    autoplay: true,

    autoplayTimeout: 3000,

    autoplayHoverPause: true,

    mouseDrag: true,

    touchDrag: true,

    pullDrag: true,

    smartSpeed: 600,

    responsive: {

      0:    { items: 1 },

      600:  { items: 2 },

      1000: { items: 4 },

      1300: { items: 4 }

    }

  });



});