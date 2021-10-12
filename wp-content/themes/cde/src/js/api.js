var modal = require('./modal');
module.exports = {
  init: ($) => {
    let pageNumber = 1
    const page = $('.base-projects')
    const state = {
      url: 'https://inscricoes.criativosdaescola.com.br/api/projects',
      grid: $('.base-projects__posts__grid'),
      form: $('.base-projects form'),
      params: [],
      field: {
        state: page.find('.select2-uf'),
        situations: page.find('.select2-situations'),
        years: page.find('.select2-years'),
        themes: page.find('.select2-themes'),
        ods: page.find('.select2-ods'),
        course_years: page.find('.select2-course_years'),
        schools: page.find('.select2-schools'),
      },
      btnLoad: $('.base-projects__posts__grid__loadmore a'),
    }

    if (page.length) {

      $.getJSON(`${state.url}/filters`, (resp) => {
        state.field.state.select2({
          placeholder: 'Estado',
          data: resp.states
        }).change((e) => {
          filters(e, 'states');
        })

        state.field.years.select2({
          placeholder: 'Ano',
          data: resp.years.map((obj) => obj.year)
        }).change((e) => {
          filters(e, 'years');
        })

        state.field.situations.select2({
          placeholder: 'Classificação',
          data: formatResult(resp.situations),
        }).change((e) => {
          filters(e, 'situations');
        })


        state.field.themes.select2({
          placeholder: 'Tema',
          data: formatResult(resp.subject_themes),
        }).change((e) => {
          filters(e, 'themes');
        })

        state.field.ods.select2({
          placeholder: 'ODS',
          data: formatResult(resp.ods),
        }).change((e) => {
          filters(e, 'ods');
        })

        state.field.course_years.select2({
          placeholder: 'Etapa de Ensino',
          data: formatResult(resp.course_years),
        }).change((e) => {
          filters(e, 'current_course_years');
        })

        state.field.schools.select2({
          placeholder: 'Escola/Organização',
          data: formatResult(resp.schools),
        }).change((e) => {
          filters(e, 'schools');
        })

        clear();
      })

      state.form.submit((e) => {
        e.preventDefault()
        filters('#search', 's')
      })

      if (state.btnLoad.length) {
        state.btnLoad.click((e) => {
          e.preventDefault();
          pageNumber = pageNumber + 1;

          let link = ""
          for (var x in state.params) {
            link += `${x}=${state.params[x]}&`
          }
          let url = baseAdmin.replace(/\s/g, '') + '?page=' + pageNumber + '&' + link + '&action=loadMoreProjects';

          $.ajax({
            url: url,
            type: "get",
            data: {
              action: 'loadMoreProjects'
            },
            success: function success(data) {
              $("html, body").animate({ scrollTop: state.grid.offset().top + state.grid.height() }, "slow");
              var $data = $(data);
              if ($data.length) {
                state.grid.append($data);
                modal.init($);
                if ($data.length < 9) {
                  state.btnLoad.hide()
                } else {
                  state.btnLoad.show()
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

    function filters(e, slug) {
      if ($(e.target).val() !== null) {
        let link = ""
        let value = typeof e === 'string' ? $(e).val() : $(e.target).val()
        state.params[slug] = value
        for (var x in state.params) {
          link += `${x}=${state.params[x]}&`
        }
        if (link !== '') {
          let url = baseAdmin.replace(/\s/g, '') + '?' + link + 'action=getPostProjects'
          $.ajax({
            url: url,
            type: "get",
            contentType: "charset=UTF-8",
            success: (data) => {
              pageNumber = 1
              let $data = $(data);
              let url_string = window.location.href
              let getUrl = new URL(url_string);
              let newUrl = `${getUrl.origin}${getUrl.pathname}?${link.slice(0, -1)}`
              if ($data.length) {
                state.grid.html($data);
                modal.init($);
                if ($data.length < 9) {
                  state.btnLoad.hide()
                } else {
                  state.btnLoad.show()
                }
              } else {
                state.grid.html('<p class="empty">Nenhum projeto encontrado</p>');
                state.btnLoad.hide()
              }

              if (window.history.replaceState) {
                window.history.replaceState('Change Link', "Criativos da Escola | Banco de Projetos", newUrl);
              }
            },
            error: (jqXHR, textStatus, errorThrown) => {
              console.log(textStatus, errorThrown);
            }
          });
        }
      }
    }

    function clear() {
      let btnClear = $('[data-clear]');
      btnClear.click((e) => {
        pageNumber = 1
        state.btnLoad.show()
        e.preventDefault()
        let selects = page.find('select')
        page.find('#search').val('')
        selects.select2('val', '[]');
        state.params = [];

        let url_string = window.location.href
        let getUrl = new URL(url_string);
        let newUrl = `${getUrl.origin}${getUrl.pathname}`
        if (window.history.replaceState) {
          window.history.replaceState('Change Link', "Criativos da Escola | Banco de Projetos", newUrl);
        }

        module.exports.project($)
      })
    }
  },
  project: ($) => {
    const state = {
      grid: $('.base-projects__posts__grid'),
      btnLoad: $('.base-projects__posts__grid__loadmore a'),
    }

    let url_string = window.location.href
    let url = new URL(url_string);
    let search = url.search
    if (state.grid.length) {
      if (!!search) {
        let url = `${baseAdmin.replace(/\s/g, '')}${search} & action=getPostProjects`

        $.ajax({
          url: url,
          type: "get",
          contentType: "charset=UTF-8",
          success: (data) => {
            let $data = $(data);
            if ($data.length) {
              state.grid.html($data);
            }
          },
          complete: () => {
            console.log('projects completed')
          },
          error: (jqXHR, textStatus, errorThrown) => {
            console.log(textStatus, errorThrown);
          }
        });
      } else {
        let url = baseAdmin.replace(/\s/g, '') + '?action=getAllProject'
        $.ajax({
          url: url,
          type: "get",
          contentType: "charset=UTF-8",
          success: (data) => {
            let $data = $(data);
            if ($data.length) {
              state.grid.append($data);
              if ($data.length < 9) {
                state.btnLoad.hide()
              } else {
                state.btnLoad.show()
              }
            } else {
              state.btnLoad.hide()
            }
          },
          complete: () => {
            modal.init($);
          },
          error: (jqXHR, textStatus, errorThrown) => {
            console.log(textStatus, errorThrown);
          }
        });

      }

    }
  },
}