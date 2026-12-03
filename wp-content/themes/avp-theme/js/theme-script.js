$(document).ready(function () {
  "use strict";

  // Page Loader
  $("#page_loader").delay().fadeOut("slow");

  /*--------------------------
      Header Fixed on Scroll
  ---------------------------*/
  $(window).on("scroll", function () {
    if ($(this).scrollTop() >= 100) {
      $("header").addClass("fixed");
    } else {
      $("header").removeClass("fixed");
    }
  });

  /*--------------------------
      Menu functions
  ---------------------------*/
 // Menu functions
  $(document).ready(function () {
    $(".menu-toggle").on("click", function (e) {
      e.preventDefault(); // prevent default anchor behavior
      $(this).next(".dropdown-menu").slideToggle(200); // toggle dropdown
      $(this).parent().toggleClass("open"); // optional: toggle open class on parent
    });

    // Optional: close other dropdowns when one is opened
    $(".menu-toggle").on("click", function (e) {
      var $dropdown = $(this).next(".dropdown-menu");
      $(".dropdown-menu").not($dropdown).slideUp(200); // hide others
    });
  });

  $(document).ready(function () {
    $(".navbar-nav li a").each(function () {
      var pageUrl = window.location.href.split(/[?#]/)[0];
      if (this.href == pageUrl) {
        $(this).addClass("active");
        $(this).parent().addClass("active"); // add active to li of the current link
        $(this).parent().parent().prev().addClass("active"); // add active class to an anchor
        $(this).parent().parent().prev().click(); // click the item to make it drop
      }
    });
  });

  AOS.init({
    disable: window.innerWidth < 992,
    startEvent: 'DOMContentLoaded',
    easing: "ease-out-back",
    duration: 1000,
    once: true,
    mirror: true,
  });

  $(function () {
  $(document).popupBox();
});

  // $('.popup-gallery').magnificPopup({
  //   delegate: 'a',
  //   type: 'image',
  //   tLoading: 'Loading image #%curr%...',
  //   mainClass: 'mfp-img-mobile',
  //   gallery: {
  //     enabled: true,
  //     navigateByImgClick: true,
  //     preload: [0, 1] // Will preload 0 - before current, and 1 after the current image
  //   },
  // });

  // Window Resize Actions
  $(window).on("load resize", function () {
    if ($(window).width() > 767) {
      // Responsive actions if needed
    }
  });

  // SVG inline replacement disabled to reduce request count and prevent dynamic network fetches
  /*
  $("img.svg").each(function () {
    const $this = $(this);
    if (!$this.data("svg-loaded")) {
      $.get($this.attr("src"), function (data) {
        const $svg = $(data).find("svg");
        $svg.attr("class", $this.attr("class") + " replaced-svg");
        $this.replaceWith($svg);
        $svg.data("svg-loaded", true);
      }, "xml");
    }
  });
  */

  // Background Images & Colors
  $("[data-bg-image]").each(function () {
    var $this = $(this);
    $this.css("background-image", "url(" + $this.data("bg-image") + ")");
  });

  $("[data-bg-color]").each(function () {
    $(this).css("background-color", $(this).data("bg-color"));
  });

  // Convert .bg-img <img> to CSS background — apply only the VISIBLE image
  // Group by parent so desktop/mobile variants are handled per-slide
  var bgImgParents = [];
  $(".bg-img").each(function () {
    var parent = $(this).parent()[0];
    if (bgImgParents.indexOf(parent) === -1) {
      bgImgParents.push(parent);
    }
  });

  $.each(bgImgParents, function (i, parent) {
    var $parent = $(parent);
    // Find only the .bg-img child that is currently VISIBLE
    var $visibleBg = $parent.children(".bg-img").filter(function () {
      return $(this).css("display") !== "none";
    });
    if (!$visibleBg.length) {
      // Fallback: use first bg-img if none is visible yet
      $visibleBg = $parent.children(".bg-img").first();
    }
    var imgSrc = $visibleBg.children("img").attr("src");
    if (imgSrc) {
      $parent.css({
        "background-image": "url(" + imgSrc + ")",
        "background-size": "cover",
        "background-position": "center",
      }).addClass("bg-img");
      if ($visibleBg.hasClass("background-size-auto")) {
        $parent.addClass("background-size-auto");
      }
    }
    // Remove all .bg-img helper divs
    $parent.children(".bg-img").remove();
  });

  // ── Mega menu hover instead of click ──
$('.nav-item.mega-menu').on('mouseenter', function() {
    $(this).find('.mega-menu-wrapper').addClass('show');
    $(this).find('.dropdown-toggle').attr('aria-expanded', 'true');
}).on('mouseleave', function() {
    $(this).find('.mega-menu-wrapper').removeClass('show');
    $(this).find('.dropdown-toggle').attr('aria-expanded', 'false');
});

// Prevent click from toggling
$('.nav-item.mega-menu .dropdown-toggle').on('click', function(e) {
    e.stopPropagation();
    window.location.href = $(this).attr('href');
});

var currentPath = window.location.pathname;
  $('.mega-menu-wrapper .dropdown-item').each(function() {
      if ($(this).attr('href') && $(this).attr('href').indexOf(currentPath) !== -1) {
          $(this).addClass('current-treatment');
      }
  });
});