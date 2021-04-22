module.exports = {
  carousel: ($) => {
    const state = {
      cursos: $('.courses__completed__list__wrapper'),
      cursosItens: $('.courses__completed__list__wrapper ul')
    };

    if (state.cursos.length) {
      state.cursos.addClass('owl-carousel')
      state.cursos.owlCarousel({
        dots: false,
        items: 1,
        nav: true,
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
        animateIn: 'fadeIn',
        animateOut: 'fadeOut',
      });
    }
    if (state.cursosItens.length) {
      state.cursosItens.addClass('owl-carousel')
      state.cursosItens.owlCarousel({
        dots: false,
        nav: true,
        navContainerClass: 'owl-nav owl-nav--small',
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
        responsive: {
          0: {
            margin: 8,
            items: 2,
          },
          769: {
            margin: 24,
            items: 3,
          }
        }
      });
    }
  }
}