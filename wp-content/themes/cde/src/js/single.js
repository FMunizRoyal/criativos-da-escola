module.exports = {
  carousel: ($) => {
    const state = {
      page: $('.single'),
      gallerySingle: $('.gallery--single'),
      asideItens: $('.aside__item .wrapper')
    };

    if (state.gallerySingle.length) {
      state.gallerySingle.addClass('owl-carousel')
      state.gallerySingle.owlCarousel({
        dots: true,
        items: 1,
        nav: false,
        autoHeight: true,
        animateIn: 'fadeIn',
        animateOut: 'fadeOut',
      });
    }

    if (state.asideItens.length && $(window).width() <= 768) {
      state.asideItens.each((i, el) => {
        const scope = {
          wrapper: $(el)
        }

        scope.wrapper.addClass('owl-carousel')
        scope.wrapper.owlCarousel({
          dots: true,
          items: 1,
          nav: false,
        });
      })
    }
  }
}