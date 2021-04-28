module.exports = {
  init: ($) => {
    let pageNumber = 1
    const page = $('.page-template-histories')
    const state = {
      url: 'https://inscricoes.criativosdaescola.com.br/api/projects',
      postContainer: page.find('.histories__posts__grid'),
      form: page.find('form'),
      btnClear: page.find('[data-clear]'),
      filters: page.find('[data-filter]'),
      field: {
        state: page.find('.select2-uf'),
        course_years: page.find('.select2-course_years'),
        schools: page.find('.select2-schools'),
      },
      params: [],
      grid: $('.histories__posts__grid'),
      btnLoad: $('.histories__posts__loadmore a'),

    };

    $.getJSON(`${state.url}/filters`, (resp) => {
      state.field.state.select2({
        placeholder: 'Estado',
        data: resp.states
      }).change((e) => {
        filters(e, 'state');
      })
      state.field.course_years.select2({
        placeholder: 'Etapa de Ensino',
        data: formatResult(resp.course_years),
      }).change((e) => {
        filters(e, 'course_years');
      })
      state.field.schools.select2({
        placeholder: 'Escola/Organização',
        data: formatResult(resp.schools),
      }).change((e) => {
        filters(e, 'schools');
      })
    })

    state.form.submit((e) => {
      e.preventDefault()
      filters('#search', 's')
    })


    getLoad('')

    state.btnClear.click((e) => {
      e.preventDefault()
      state.filters.select2('val', '[]');
      clear()
      getPosts()
    })

    state.filters.change((e) => {
      let link = ""
      let value = $(e.target).val()
      let slug = $(e.target).data('filter')
      state.params[slug] = value

      if (value !== null) {
        getPosts()
        getLoad()
      }

    })

    function getPosts() {
      let url = ''
      let link = ''
      for (var x in state.params) {
        link += `${x}=${state.params[x]}&`
      }
      if (link !== '') {
        url = baseAdmin + '?' + link + '& action=getPostHistories'
      } else {
        url = baseAdmin + '?action=getPostHistories'
      }
      $.ajax({
        url: url.replace(/\s/g, ''),
        type: "get",
        contentType: "charset=UTF-8",
        success: (data) => {
          let $data = $(data);
          if ($data.length) {
            state.postContainer.html($data);
            console.log($data.length)
            if ($data.length >= 3) {
              state.btnLoad.show()
            } else {
              state.btnLoad.hide()
            }
          } else {
            state.postContainer.html('<p class="empty">Nenhuma história encontrada</p>');
            state.btnLoad.hide()
          }
        },
        error: (jqXHR, textStatus, errorThrown) => {
          console.log(textStatus, errorThrown);
        }
      });
    }
    function filters(e, slug) {
      if ($(e.target).val() !== null) {
        let link = ""
        let value = typeof e === 'string' ? $(e).val() : $(e.target).val()
        state.params[slug] = value
        for (var x in state.params) {
          link += `${x}=${state.params[x]}&`
        }
        if (link !== '') {
          let url = baseAdmin + '?' + link + 'action=getPostHistories'
          $.ajax({
            url: url.replace(/\s/g, ''),
            type: "get",
            contentType: "charset=UTF-8",
            success: (data) => {
              let $data = $(data);
              if ($data.length) {
                state.postContainer.html($data);
              } else {
                state.postContainer.html('<p class="empty">Nenhuma história encontrado</p>');
              }
            },
            error: (jqXHR, textStatus, errorThrown) => {
              console.log(textStatus, errorThrown);
            }
          });
        }
      }
    }
    function formatResult(arr) {
      let newArr = []
      arr.map((obj) => {
        newArr.push({
          id: obj.id || obj.key || obj.value || JSON.stringify(obj.values),
          text: obj.description || obj.name
        })
      })
      return newArr

    }

    function clear() {
      state.btnClear.click((e) => {
        e.preventDefault()
        state.params = []
        let selects = page.find('select')
        let options = page.find('select').find(':selected')
        pageNumber = 0
        page.find('#search').val('')
        if (options.length) {
          selects.select2('val', '[]');
        }
      })
    }

    function getLoad() {
      state.btnLoad.click((e) => {
        e.preventDefault();
        pageNumber = pageNumber + 1;
        let url = '';
        let link = '';
        for (var x in state.params) {
          link += `${x}=${state.params[x]}&`
        }
        if (link !== '') {
          url = baseAdmin + '?pageNumber=' + pageNumber + '&' + link + '& action=getPostHistories'
        } else {
          url = baseAdmin + '?pageNumber=' + pageNumber + '&action=getPostHistories'
        }

        $.ajax({
          url: url.replace(/\s/g, ''),
          type: "get",
          data: {
            action: 'getPostHistories'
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

  },
  carousel: ($) => {
    const state = {
      featured: $('.histories__featured__list'),
    };

    if (state.featured.length) {
      state.featured.addClass('owl-carousel')
      state.featured.owlCarousel({
        dots: false,
        items: 1,
        nav: true,
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
        responsive: {
          0: {
            autoWidth: true,
            dots: true,
            nav: false,
          },
          769: {
            dots: false,
            nav: true,
            animateIn: 'fadeIn',
            animateOut: 'fadeOut',
          }
        }
      });
    }
  },
}