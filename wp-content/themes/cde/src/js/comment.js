module.exports = {
  carousel: ($) => {
    const state = {
      page: $('.comment__carrossel'),
      carrossel: $('.comment__list')
    };

    if (state.page.length) {
      state.carrossel.addClass('owl-carousel')
      state.carrossel.owlCarousel({
        dots: false,
        items: 1,
        nav: true,
        autoHeight: true,
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
        animateIn: 'fadeIn',
        animateOut: 'fadeOut',
      });
    }
  }
}