module.exports = {
  carousel: ($) => {
    const state = {
      page: $('.about-desafio'),
      carrossel: $('.about-desafio__awards__carrossel')
    };

    if (state.carrossel.length) {
      state.carrossel.addClass('owl-carousel')
      state.carrossel.owlCarousel({
        dots: false,
        items: 1,
        nav: true,
        loop: true,
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
        animateIn: 'fadeIn',
        animateOut: 'fadeOut',
      });
    }
  }
}