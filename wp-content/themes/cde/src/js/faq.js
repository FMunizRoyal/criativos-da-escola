module.exports = {
  init: ($) => {
    const state = {
      page: $('.faq'),
      nav: $('.faq__nav li'),
      navMobile: $('.dropdown li'),
      itens: $('.faq__list__item__head'),
    };

    if (state.page.length) {
      state.navMobile.click((el) => {
        let $item = $(el.target);
        module.exports.nav($, $item.data('faq'), $item)
      })

      state.nav.click((el) => {
        let $item = $(el.target).closest('li');
        module.exports.nav($, $item.data('faq'), $item)
      })
      state.itens.click((el) => {
        let $item = $(el.target).closest('.faq__list__item');
        let $list = $(el.target).closest('.faq__list')
        module.exports.itens($, $list, $item)
      })
    }
  },
  nav: ($, slug, $item) => {
    const scope = {
      navs: $('.faq__nav li'),
      itens: $('.faq__list'),
    };
    scope.navs.removeClass('active')
    $item.addClass('active')

    scope.itens.removeClass('active')
    $(`.faq__list#${slug}`).addClass('active')
  },
  itens: ($, list, $item) => {
    const scope = {
      itens: list.find('.faq__list__item'),
    };
    scope.itens.removeClass('active')
    $item.addClass('active')
  },
  dropdown: ($) => {
    const state = {
      dropdown: $('.dropdown'),
    };

    if (state.dropdown.length) {
      state.dropdown.each((i, el) => {
        const scope = {
          selected: $(el).find('.dropdown__selected'),
          itens: $(el).find('.dropdown__list li')
        }
        scope.selected.click(() => {
          $(el).toggleClass('active');
        })

        scope.itens.click((e) => {
          $(el).removeClass('active');
          let value = $(e.target).text()
          scope.selected.text(value)
        })
      })
    }
  },
}