module.exports = {
  init: ($) => {
    let pageNumber = 1
    const page = $('.page-template-btc')
    const state = {
      postContainer: page.find('.btc-posts__grid'),
      form: page.find('form'),
      btnClear: page.find('[data-clear]'),
      filters: page.find('[data-filter]'),
      btnLoad: page.find('.btc-posts__loadmore a'),
      params: [],
    };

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
      let base = `${baseAdmin}?lang=${getUrlVars()['lang']}`;
      for (var x in state.params) {
        link += `${x}=${state.params[x]}&`
      }
      if (link !== '') {
        url = base + '&' + link + '& action=getPostBTC'
      } else {
        url = base + '&action=getPostBTC'
      }
      $.ajax({
        url: url.replace(/\s/g, ''),
        type: "get",
        contentType: "charset=UTF-8",
        success: (data) => {
          let $data = $(data);
          if ($data.length) {
            state.postContainer.html($data);
            if ($data.length >= 4) {
              state.btnLoad.show()
            } else {
              state.btnLoad.hide()
            }
          } else {
            state.postContainer.html('<p class="empty">Nenhuma materia encontrada</p>');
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
          let base = `${baseAdmin}?lang=${getUrlVars()['lang']}`;
          let url = base + '&' + link + 'action=getPostBTC'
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
    function clear() {
      state.btnClear.click((e) => {
        e.preventDefault()
        state.params = []
        let selects = page.find('select')
        let options = page.find('select').find(':selected')
        pageNumber = 1
        page.find('#search').val('')
        if (options.length) {
          selects.select2('val', '[]');
        }
      })
    }
    function getUrlVars() {
      var vars = [], hash;
      var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
      for (var i = 0; i < hashes.length; i++) {
        hash = hashes[i].split('=');
        vars.push(hash[0]);
        vars[hash[0]] = hash[1];
      }
      return vars;
    }
    function getLoad() {
      state.btnLoad.click((e) => {
        e.preventDefault();
        pageNumber = pageNumber + 1;
        let url = '';
        let link = '';
        let base = `${baseAdmin}?lang=${getUrlVars()['lang']}`;
        for (var x in state.params) {
          link += `${x}=${state.params[x]}&`
        }
        if (link !== '') {
          url = base + '&pageNumber=' + pageNumber + '&' + link + '& action=getPostBTC'
        } else {
          url = base + '&pageNumber=' + pageNumber + '&action=getPostBTC'
        }

        $.ajax({
          url: url.replace(/\s/g, ''),
          type: "get",
          success: function success(data) {
            $("html, body").animate({ scrollTop: state.postContainer.offset().top + state.postContainer.height() }, "slow");
            var $data = $(data);
            if ($data.length) {
              state.postContainer.append($data);
              if ($data.length < 3) {
                state.btnLoad.hide()
              }
            } else {
              state.btnLoad.hide()
            }
          },
          complete: () => {
            module.exports.like($)
          },
          error: function error(jqXHR, textStatus, errorThrown) {
            console.log(textStatus, errorThrown);
          }
        });
      })
    }

  },
  like: ($) => {
    const state = {
      likes: $('.post-btc__footer__like'),
      url: 'https://inscricoes.criativosdaescola.com.br/api/projects/like'
    }

    if (state.likes.length) {
      state.likes.each((i, el) => {
        let id = $(el).find('.btn-like').data("id")
        if (localStorage.getItem(id) !== null) {
          $(el).addClass("curtido");
        }
        $(el).click((e) => {
          e.preventDefault();
          if (localStorage.getItem(id) === null) {
            setLike(el)
          }
        })
      })

      $.ajax({
        url: `${state.url}/list`,
        dataType: 'json',
        success: (data) => {
          state.likes.each((i, item) => {
            let id = $(item).find('.btn-like').data('id')
            let currrent = data.filter((item) => item.project_wp_id === id)
            if (currrent.length) {
              $(item).find('p').text(currrent[0].count)
            }
          })
        }
      })
    }

    function setLike(el) {
      let id = $(el).find('.btn-like').data("id")
      let p = $(el).find('p')
      $.ajax({
        type: "get",
        url: `https://inscricoes.criativosdaescola.com.br/api/projects/like/${id}`
      }).done(() => {
        localStorage.setItem(id, "curtido");
        p.text(parseInt(p.text()) + 1)
      });
    }


  },
  carousel: ($) => {
    const state = {
      featured: $('.btc-featured__list'),
    };

    if (state.featured.length) {
      state.featured.addClass('owl-carousel')
      state.featured.owlCarousel({
        items: 1,
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
        animateIn: 'fadeIn',
        animateOut: 'fadeOut',
        responsive: {
          0: {
            autoWidth: true,
            dots: true,
            nav: false,
          },
          769: {
            dots: false,
            nav: true,
          }
        }
      });
    }
  },
}