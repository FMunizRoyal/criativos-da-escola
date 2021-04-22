module.exports = {
  carousel: ($) => {
    let pageNumber = 1
    const state = {
      page: $('.page-template-news'),
      featured: $('.news__featured'),
      grid: $('.news__grid'),
      btnLoad: $('.news__loadmore a'),
    };

    if (state.featured.length) {
      state.featured.addClass('owl-carousel')
      state.featured.owlCarousel({
        dots: false,
        items: 1,
        navElement: 'button',
        navText: ["<i class='icon-arrow-purple'></i>", "<i class='icon-arrow-purple'></i>"],
        animateIn: 'fadeIn',
        animateOut: 'fadeOut',
        responsive: {
          0: {
            dots: true,
            nav: false,
            autoHeight: true
          },
          769: {
            dots: false,
            nav: true,
            autoHeight: false
          }
        }
      });
    }

    if (state.btnLoad.length) {
      state.btnLoad.click((e) => {
        e.preventDefault();
        pageNumber = pageNumber + 1;
        let url = baseAdmin + '?pageNumber=' + pageNumber + '&action=more_post_ajax';

        $.ajax({
          url: url.replace(/\s/g, ''),
          type: "get",
          data: {
            action: 'more_post_ajax'
          },
          success: function success(data) {
            var $data = $(data);
            if ($data.length) {
              state.grid.append($data);
              if ($data.length < 3) {
                state.btnLoad.hide()
              }
            } else {
              state.btnLoad.hide()
            }
          },
          error: function error(jqXHR, textStatus, errorThrown) {
            console.log(textStatus, errorThrown);
          }
        });
      })
    }
  }
}