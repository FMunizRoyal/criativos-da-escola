var faq = require('./faq');
module.exports = {
  init: ($) => {
    const state = {
      nav: $('.awarded__nav'),
      panels: $('.awarded__panel')
    };
    module.exports.premiados($)
    module.exports.scroll($)
    state.panels.each((i, el) => {
      const scope = {
        button: $(el).find('button'),
        title: $(el).find('h2'),
      }
      scope.button.click((e) => {
        $(el).toggleClass('active')
      })
      if ($(window).width() <= 768) {

        scope.title.click((e) => {
          $(el).toggleClass('active')
        })
      }

    })
  },
  scroll: ($) => {
    const state = {
      nav: $('.awarded__list__carrossel__nav span'),
      panel: $('.awarded__list__nav'),
      wrapper: $('.awarded__list__nav__wrapper'),
      size: 551
    }
    let scroll = 0

    // if (state.panel.innereight() <= state.size) {
    //   $('.awarded__list__carrossel__nav').addClass('hide')
    // }

    state.nav.each((i, el) => {
      $(el).click((e) => {
        if ($(e.target).hasClass('prev') && scroll > 0) {
          panelScroll(scroll - state.size)
        }
        if ($(e.target).hasClass('next') && scroll + state.size < state.wrapper.height()) {
          panelScroll(scroll + state.size)
        }
      })
    })

    function panelScroll($value) {
      state.panel.animate({
        scrollTop: $value
      }, 'slow');

      scroll = $value
    }
  },
  premiados: ($) => {
    const state = {
      nav: $('[data-award]'),
      itens: $('.awarded__list__content__item'),
    }

    state.nav.each((i, el) => {
      $(el).click((e) => {
        let item = $(e.target).data('award')

        state.nav.removeClass('active')
        $(e.target).addClass('active')

        state.itens.removeClass('active')
        $(`[data-award-content="${item}"]`).addClass('active')
      })
    })
  },
  api: ($) => {
    let itens = $('[data-awarded]')
    itens.click((e) => {

      let queryParams = new URLSearchParams(window.location.search);
      queryParams.set("ano", $(e.target).data('year'));
      history.pushState(null, null, "?" + queryParams.toString());

      module.exports.getAwards($, $(e.target).data('year'))
      let url = baseAdmin + '?year=' + $(e.target).data('awarded') + '& action=getAwardPost'

      $.ajax({
        url: url.replace(/\s/g, ''),
        type: "get",
        contentType: "charset=UTF-8",
        success: (data) => {
          let $data = $(data);
          if ($data.length) {
            $('.awarded__html').html($data);
          }
        },
        complete: () => {
          module.exports.premiados($)
          module.exports.scroll($)
          module.exports.dropdown($)
        },
        error: (jqXHR, textStatus, errorThrown) => {
          console.log(textStatus, errorThrown);
        }
      });
    })
    $(window).load(() => {
      const awarded = $('.awarded')
      if (awarded.length) {
        let currentYear = $('.awarded__nav .dropdown__selected').text();

        module.exports.getAwards($, currentYear)

      }
    });
  },
  dropdown: ($) => {
    const state = {
      dropdown: $('.awarded__list__wrapper .dropdown'),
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
  getAwards: ($, year) => {
    const scope = {
      url: `https://inscricoes.criativosdaescola.com.br/api/projects/awards?year=${year}`,
      panelFinalistas: $('.awarded__panel--finalistas'),
      panelMencoes: $('.awarded__panel--mencoes')
    }
    $.getJSON(`${scope.url}`, (resp) => {
      let finalistas = resp[7]
      let mencoes = resp[15]

      if (finalistas) {
        scope.panelFinalistas.show()
        template(finalistas, scope.panelFinalistas)
      } else {
        scope.panelFinalistas.hide()
      }

      if (mencoes) {
        scope.panelMencoes.show()
        template(mencoes, scope.panelMencoes)
      } else {
        scope.panelMencoes.hide()
      }
    })

    function template(obj, panel) {
      let content = panel.find('.awarded__panel__content')
      let template = ''
      for (var [key, values] of Object.entries(obj)) {
        template += `<h3>${state(key)}</h3>`
        values.map((item) => {
          template += `<div>`
          template += `<h4>${item.title}</h4>`
          template += `<p><strong>${item.city}</strong></p>`
          template += `<p>${item.schools[0].name}</p>`
          template += `</div>`
        })
      }
      content.html(template)
    }

    function state(uf) {
      const estados = {
        'AC': 'Acre',
        'AL': 'Alagoas',
        'AP': 'Amapá',
        'AM': 'Amazonas',
        'BA': 'Bahia',
        'CE': 'Ceará',
        'DF': 'Distrito Federal',
        'ES': 'Espírito Santo',
        'GO': 'Goiás',
        'MA': 'Maranhão',
        'MT': 'Mato Grosso',
        'MS': 'Mato Grosso do Sul',
        'MG': 'Minas Gerais',
        'PA': 'Pará',
        'PB': 'Paraíba',
        'PR': 'Paraná',
        'PE': 'Pernambuco',
        'PI': 'Piauí',
        'RJ': 'Rio de Janeiro',
        'RN': 'Rio Grande do Norte',
        'RS': 'Rio Grande do Sul',
        'RO': 'Rondônia',
        'RR': 'Roraima',
        'SC': 'Santa Catarina',
        'SP': 'São Paulo',
        'SE': 'Sergipe',
        'TO': 'Tocantins'
      }

      return estados[uf]
    }
  },
}