(function ($) {
  $.fn.popupBox = function (options) {

    const settings = $.extend({
      selector: '[data-popupbox]'
    }, options);

    let currentIndex = 0;
    let items = [];
    let scale = 1;
    let startX = 0;

    function buildGallery(group) {
      items = $(settings.selector + '[data-popupbox="' + group + '"]');
    }

    function getItem(index) {
      const el = $(items[index]);
      return {
        src: el.attr('href'),
        caption: el.data('caption') || ''
      };
    }

    function createPopup() {
      if ($('.popupbox-overlay').length) return;

      const popup = `
        <div class="popupbox-overlay">
          <div class="popupbox-backdrop"></div>

          <div class="popupbox-content">
            <img class="popupbox-image" src="">
          </div>

          <div class="popupbox-chrome">
            <span class="popupbox-counter"></span>
            <span class="popupbox-caption">Abhyanga Therapy</span>
            <button class="popupbox-close"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="4" y1="4" x2="12" y2="12"></line><line x1="12" y1="4" x2="4" y2="12"></line></svg></button>
          </div>


          <button class="popupbox-arrow popupbox-arrow-prev"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="12,4 6,10 12,16"></polyline></svg></button>
          <button class="popupbox-arrow popupbox-arrow-next"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="8,4 14,10 8,16"></polyline></svg></button>
        </div>
      `;

      $('body').append(popup);
    }

    function open(index) {
      currentIndex = index;
      createPopup();
      update(true);
    }

    function close() {
      $('.popupbox-overlay').fadeOut(200, function () {
        $(this).remove();
      });
      scale = 1;
    }

    function update(animate = false) {
      const item = getItem(currentIndex);

      const img = $('.popupbox-image');

      // Lazy loading
      const tempImg = new Image();
      tempImg.src = item.src;

      tempImg.onload = function () {
        if (animate) {
          img.css({
            opacity: 0,
            transform: 'scale(0.9)'
          });
        }

        img.attr('src', item.src);

        setTimeout(() => {
          img.css({
            opacity: 1,
            transform: 'scale(1)'
          });
        }, 50);
      };

      $('.popupbox-caption').text(item.caption);
      $('.popupbox-counter').text((currentIndex + 1) + ' / ' + items.length);
    }

    function next() {
      currentIndex = (currentIndex + 1) % items.length;
      update(true);
    }

    function prev() {
      currentIndex = (currentIndex - 1 + items.length) % items.length;
      update(true);
    }

    // CLICK OPEN
    $(document).on('click', settings.selector, function (e) {
      e.preventDefault();
      const group = $(this).data('popupbox');
      buildGallery(group);
      open(items.index(this));
    });

    // CLOSE
    $(document).on('click', '.popupbox-close, .popupbox-backdrop', close);

    // NAVIGATION
    $(document).on('click', '.popupbox-arrow-next', next);
    $(document).on('click', '.popupbox-arrow-prev', prev);

    // KEYBOARD
    $(document).on('keyup', function (e) {
      if (!$('.popupbox-overlay').length) return;
      if (e.key === "Escape") close();
      if (e.key === "ArrowRight") next();
      if (e.key === "ArrowLeft") prev();
    });

    // ZOOM ON CLICK
    $(document).on('click', '.popupbox-image', function (e) {
      scale = scale === 1 ? 2 : 1;

      $(this).css({
        transform: `scale(${scale})`,
        transformOrigin: 'center center', // 🔥 important
        cursor: scale === 1 ? 'zoom-in' : 'zoom-out'
      });
    });

    // SWIPE (MOBILE)
    $(document).on('touchstart', '.popupbox-image', function (e) {
      startX = e.originalEvent.touches[0].clientX;
    });

    $(document).on('touchend', '.popupbox-image', function (e) {
      let endX = e.originalEvent.changedTouches[0].clientX;
      let diff = startX - endX;

      if (Math.abs(diff) > 50) {
        if (diff > 0) next();
        else prev();
      }
    });

    return this;
  };
})(jQuery);