let lastScrollTop = 0
module.exports = {
  scroll: ($) => {
    const state = {
      body: $('body'),
      header: $('.header'),
      windowOffset: $(window).scrollTop(),
      scrollPosition: $(window).scrollTop(),
    };
    if (state.windowOffset >= state.header.height()) {
      if (state.scrollPosition > lastScrollTop && state.scrollPosition > state.header.outerHeight()) {
        state.header.removeClass('header--inview');
        state.header.addClass('header--outview');
        state.header.removeClass('header--fixed');
      } else {
        state.header.addClass('header--fixed');
        state.header.removeClass('header--outview');
        state.header.addClass('header--inView');
      }
      setTimeout(() => {
        lastScrollTop = state.scrollPosition;
      }, 205);
    } else {
      state.header.removeClass('header--fixed');
      state.header.removeClass('header--inView');
      state.header.removeClass('header--outview');
    }
  }
}