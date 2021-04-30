module.exports = {
  carousel: ($) => {
    const state = {
      page: $('.single'),
      gallerySingle: $('.single-project__gallery__list'),
      gallerySingleItens: $('.single-project__gallery__list img'),
      videoSingle: $('.single-project__video__list')
    };

    if (state.gallerySingle.length && state.gallerySingleItens.length > 1) {
      state.gallerySingle.removeClass('single-project__gallery__list--single')
      state.gallerySingle.addClass('owl-carousel')
      $(window).load(() => {
        state.gallerySingle.owlCarousel({
          dots: true,
          loop: true,
          nav: false,
          center: true,
          autoWidth: true,
          lazyLoad: true,
          navElement: 'button',
          navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
          // dotsSpeed: 2000,
          responsive: {
            769: {
              // stagePadding: 210,
              margin: 48,
            },
            1500: {
              // stagePadding: ($(window).width() - 1020) / 2,
              margin: 48,
            }
          }
        });
      })
    } else {
      state.gallerySingle.addClass('single-project__gallery__list--single')
    }
    if (state.videoSingle.length) {
      state.videoSingle.addClass('owl-carousel')
      state.videoSingle.addClass('owl-theme')
      state.videoSingle.owlCarousel({
        items: 1,
        merge: true,
        video: true,
        lazyLoad: true,
        dots: true,
        nav: false,
        responsive: {
          0: {
            videoWidth: $(window).width() - 40,
            videoHeight: 240
          },
          1024: {
            videoWidth: 714,
            videoHeight: 406
          }
        }
      });
    }
  }

}