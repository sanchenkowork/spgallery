class SPGCatalog {
  constructor() {
    this.init();
  }

  init() {
    this.initTabs();
    this.initSliders();
    this.initLightbox();
  }

  // === Tabs ===
  initTabs() {
    document.querySelectorAll('.spg-catalog-wrapper').forEach(container => {
      new SPGTabs(container);
    });
  }

  // === Sliders ===
  initSliders() {
    if (typeof jQuery === 'undefined' || typeof Swiper === 'undefined') {
      console.warn('SPG Catalog: jQuery или Swiper не загружены');
      return;
    }

    jQuery($ => {
      $('.spg-gallery-slider').each((_, el) => {
        this.processSlider($(el));
      });
    });
  }

  processSlider($slider) {
    const count = $slider.find('.swiper-slide').length;
    count <= 1 ? this.initSingleSlideSlider($slider) : this.initMultiSlideSlider($slider);
  }

  initSingleSlideSlider($slider) {
    $slider.find('.swiper-pagination, .swiper-button-prev-custom, .swiper-button-next-custom').hide();

    $slider.on('click', '.spg-slide-image', e => {
      e.preventDefault();
      const $img = jQuery(e.currentTarget);
      this.openLightbox([{
        src: $img.attr('href'),
        title: $img.find('img').attr('alt') || ''
      }], 0);
    });
  }

  initMultiSlideSlider($slider) {
    new Swiper($slider[0], {
      loop: true,
      pagination: { el: '.swiper-pagination', clickable: true },
      navigation: {
        nextEl: '.swiper-button-next-custom',
        prevEl: '.swiper-button-prev-custom'
      },
      speed: 500
    });

    $slider.on('click', '.spg-slide-image', e => {
      e.preventDefault();
      const $clicked = jQuery(e.currentTarget).closest('.swiper-slide');
      const index = $clicked.index();

      const images = $slider.find('.spg-slide-image').map((_, el) => ({
        src: jQuery(el).attr('href'),
        title: jQuery(el).find('img').attr('alt') || ''
      })).get();

      this.openLightbox(images, index);
    });
  }

  // === Lightbox ===
  initLightbox() {
    if (typeof lightbox === 'undefined') {
      console.warn('SPG Catalog: Lightbox не загружен');
      return;
    }

    lightbox.option({
      resizeDuration: 200,
      wrapAround: true,
      imageFadeDuration: 300,
      positionFromTop: 0,
      fitImagesInViewport: true,
      maxWidth: 1200,
      maxHeight: 800,
      albumLabel: 'Изображение %1 из %2',
      alwaysShowNavOnTouchDevices: true
    });

    this.setupLightboxEvents();
  }

setupLightboxEvents() {
  document.addEventListener('load', e => {
    if (e.target.classList.contains('lb-image')) {
      setTimeout(() => {
        const lightboxEl = document.querySelector('.lightbox');
        if (lightboxEl) {
          lightboxEl.style.position = 'fixed';
          lightboxEl.style.top = '50%';
          lightboxEl.style.left = '50%';
          lightboxEl.style.transform = 'translate(-50%, -50%)';
          lightboxEl.style.zIndex = '9999';
        }
      }, 100);
    }
  }, true);
}

  openLightbox(images, startIndex) {
    if (typeof lightbox === 'undefined') {
      window.open(images[startIndex].src, '_blank');
      return;
    }

    const $container = jQuery('<div>').hide().appendTo('body');

    images.forEach(img => {
      $container.append(`<a href="${img.src}" data-lightbox="spg-gallery" data-title="${this.escapeHtml(img.title)}"></a>`);
    });

    $container.find('a').eq(startIndex).trigger('click');

    setTimeout(() => $container.remove(), 1000);
  }

  escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }
}

// === Tabs Class ===
class SPGTabs {
  constructor(container) {
    this.container = container;
    this.tabs = container.querySelectorAll('.spg-tab');
    this.contents = container.querySelectorAll('.spg-tab-content');
    this.activeTab = container.querySelector('.spg-tab.active');
    this.init();
  }

  init() {
    this.tabs.forEach(tab => {
      tab.addEventListener('click', () => this.switchTab(tab));
      tab.addEventListener('keydown', e => this.handleKeydown(e));
    });
    this.updateAriaAttributes();
  }

  switchTab(tab) {
    this.tabs.forEach(t => {
      t.classList.remove('active');
      t.setAttribute('aria-selected', 'false');
      t.setAttribute('tabindex', '-1');
    });

    this.contents.forEach(c => {
      c.classList.remove('active');
      c.setAttribute('hidden', '');
    });

    tab.classList.add('active');
    tab.setAttribute('aria-selected', 'true');
    tab.removeAttribute('tabindex');

    const targetId = tab.getAttribute('aria-controls');
    const target = document.getElementById(targetId);
    if (target) {
      target.classList.add('active');
      target.removeAttribute('hidden');
      target.focus();
    }

    this.activeTab = tab;
    this.updateAriaAttributes();
  }

  handleKeydown(e) {
    const keys = ['ArrowRight', 'ArrowDown', 'ArrowLeft', 'ArrowUp', 'Home', 'End'];
    if (!keys.includes(e.key)) return;

    e.preventDefault();
    const index = Array.from(this.tabs).indexOf(this.activeTab);
    const last = this.tabs.length - 1;

    const nextIndex = {
      ArrowRight: (index + 1) % this.tabs.length,
      ArrowDown: (index + 1) % this.tabs.length,
      ArrowLeft: (index - 1 + this.tabs.length) % this.tabs.length,
      ArrowUp: (index - 1 + this.tabs.length) % this.tabs.length,
      Home: 0,
      End: last
    }[e.key];

    this.switchTab(this.tabs[nextIndex]);
  }

  updateAriaAttributes() {
    this.contents.forEach(content => {
      content.setAttribute('aria-hidden', !content.classList.contains('active'));
    });
  }
}

// === Init ===
document.addEventListener('DOMContentLoaded', () => {
  new SPGCatalog();
  console.log('SPG Catalog initialized');
});
