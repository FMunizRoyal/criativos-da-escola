module.exports = {
  carousel: ($) => {
    const state = {
      page: $('.page-template-dfc'),
      projetos: $('.dfc__world__grid')
    };

    if (state.projetos.length) {
      state.projetos.addClass('owl-carousel')
      state.projetos.owlCarousel({
        dots: true,
        margin: 18,
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
        responsive: {
          0: {
            autoWidth: true,
            items: 1,
            nav: false,
          },
          769: {
            items: 3,
            slideBy: 3,
            nav: true,
            animateIn: 'fadeIn',
            animateOut: 'fadeOut',
          }
        }
      });
    }
  }
}