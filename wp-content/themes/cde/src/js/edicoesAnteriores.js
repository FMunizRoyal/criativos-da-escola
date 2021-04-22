module.exports = {
  init: ($) => {
    const state = {
      page: $('.last-editions'),
      nav: $('.last-editions__nav li'),
      navMobile: $('.dropdown__list li'),
      svg: $('.last-editions__svg path'),
    };

    if (state.page.length) {
      state.nav.click((el) => {
        let $item = $(el.target).closest('li');
        let cor = $item.data('cor')
        let id = $item.data('edition')
        state.svg.attr('fill', cor)
        module.exports.nav($, $item)
        module.exports.getItem($, id)
      })
      state.navMobile.click((el) => {
        let $item = $(el.target).closest('li');
        let cor = $item.data('cor')
        let id = $item.data('edition')
        state.svg.attr('fill', cor)
        module.exports.nav($, $item)
        module.exports.getItem($, id)
      })

    }
  },
  getItem($, id) {
    const state = {
      grid: $('.last-editions__content'),
    }
    if (state.grid.length) {
      let url = `${baseAdmin}?id=${id}&action=getLastEditionPost`
      $.ajax({
        url: url.replace(/\s/g, ''),
        type: "get",
        contentType: "charset=UTF-8",
        success: (data) => {
          let $data = $(data);
          if ($data.length) {
            state.grid.html($data);
          }
        },
        error: (jqXHR, textStatus, errorThrown) => {
          console.log(textStatus, errorThrown);
        }
      });

    }

  },
  nav: ($, $item) => {
    const scope = {
      navs: $('.last-editions__nav li'),
      itens: $('.faq__list'),
    };
    scope.navs.removeClass('active')
    $item.addClass('active')
  },
  carousel: ($) => {
    const state = {
      carrossel: $('.last-editions__nav ul')
    }
    if (state.carrossel.length) {

      state.carrossel.addClass('owl-carousel')
      state.carrossel.owlCarousel({
        dots: false,
        items: 5,
        nav: true,
        margin: 10,
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
      });
    }
  }
}