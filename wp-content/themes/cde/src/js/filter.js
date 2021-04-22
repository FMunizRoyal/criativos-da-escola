module.exports = {
  init: ($) => {
    const state = {
      filter: $('.filter'),
    };

    if (state.filter.length) {
      state.filter.each((i, el) => {
        const scope = {
          button: $(el).find('.filter__button')
        }

        scope.button.click((e) => {
          e.preventDefault();
          $(el).toggleClass('active')
        })
      })
    }
  }
}