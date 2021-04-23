module.exports = {
  carousel: ($) => {
    const state = {
      page: $('.page-template-about-cde '),
      parceiros: $('.about-cde__partners__grid__content__list__item ul')
    };

    state.parceiros.map((index, parceiro) => {
      if ($(parceiro).length) {
        const scope = {
          redeEnsino: $(parceiro).find('li')
        }
        if (scope.redeEnsino.length > 1) {
          $(parceiro).addClass('owl-carousel')
          $(parceiro).owlCarousel({
            dots: false,
            margin: 24,
            nav: true,
            loop: true,
            autoWidth: true,
            items: 1,
            navElement: 'button',
            navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
            // responsive: {
            //   0: {
            //     items: 1
            //   },
            //   769: {
            //     items: 3,
            //     animateIn: 'fadeIn',
            //     animateOut: 'fadeOut',
            //   }
            // }
          });
        }
      }

    })

  }
}