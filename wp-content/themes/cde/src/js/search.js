module.exports = {
  carousel: ($) => {
    const state = {
      grids: $('.search__block__grid')
    };
    if (state.grids.length && $(window).width() <= 768) {

      state.grids.each((i, el) => {
        let scope = {
          grid: $(el)
        }

        scope.grid.addClass('owl-carousel')
        scope.grid.owlCarousel({
          dots: false,
          margin: 17,
          autoWidth: true,
          items: 1,
          nav: false,
        });
      })
    }
  }
}