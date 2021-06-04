module.exports = {
  init: ($) => {
    let pageNumber = 1
    const page = $('.educational-support')
    const state = {
      wrapper: page.find('.educational-support__verbs'),
      verbs: $('.educational-support__verbs__list'),
      itens: page.find('.educational-support__verbs__list__item'),
      params: [],
      btnClear: page.find('[data-clear]'),
      btnLoad: page.find('[data-loadmore]'),
      filters: page.find('[data-filter]'),
      postContainer: page.find('.educational-support__indicate__posts'),
    }
    const url = window.location.search.substring(6)
    if (url && page.length) {
      $('html, body').animate({
        scrollTop: state.wrapper.offset().top - 400
      }, 1000);
      setTimeout(() => {
        state.verbs.trigger("to.owl.carousel", [getIndex(), 1])
      }, 1000)
    }

    filter();
    getLoad()

    state.btnClear.click((e) => {
      e.preventDefault()
      state.filters.select2('val', '[]');
      state.params = []
      pageNumber = 1
      getPosts()
    })

    function getIndex() {
      let key = 0;
      state.itens.each((index, item) => {
        if ($(item).data('item') === url) {
          key = index
        }
      })
      return key
    }

    function filter() {
      state.filters.change((e) => {
        let link = ""
        let value = $(e.target).val()
        let slug = $(e.target).data('filter')
        state.params[slug] = value
        pageNumber = 1

        for (var x in state.params) {
          link += `${x}=${state.params[x]}&`
        }
        if (value !== null) {
          getPosts()
        }
      })
    }

    function getPosts() {
      let url = ''
      let linkParams = ''
      for (var x in state.params) {
        linkParams += `${x}=${state.params[x]}&`
      }
      if (linkParams !== '') {
        url = baseAdmin + '?' + linkParams + '& action=getPostIndicate'
      } else {
        url = baseAdmin + '?action=getPostIndicate'
      }
      $.ajax({
        url: url.replace(/\s/g, ''),
        type: "get",
        contentType: "charset=UTF-8",
        success: (data) => {
          let $data = $(data);
          if ($data.length) {
            state.postContainer.html($data);
            if ($data.length >= 3) {
              state.btnLoad.show()
            } else {
              state.btnLoad.hide()
            }
          } else {
            state.postContainer.html('<p class="empty">Nenhum projeto encontrado</p>');
            state.btnLoad.hide()
          }
        },
        error: (jqXHR, textStatus, errorThrown) => {
          console.log(textStatus, errorThrown);
        }
      });
    }

    function getLoad() {
      state.btnLoad.click((e) => {
        e.preventDefault();
        pageNumber = pageNumber + 1;
        let url = ''
        let link = ''
        for (var x in state.params) {
          link += `${x}=${state.params[x]}&`
        }

        if (link !== '') {
          url = baseAdmin + '?pageNumber=' + pageNumber + '&' + link + '& action=getPostIndicate'
        } else {
          url = baseAdmin + '?pageNumber=' + pageNumber + '&action=getPostIndicate'
        }
        $.ajax({
          url: url.replace(/\s/g, ''),
          type: "get",
          success: function success(data) {
            var $data = $(data);
            if ($data.length) {
              state.postContainer.append($data);
              if ($data.length < 3) {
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
  },
  carousel: ($) => {
    const state = {
      verbs: $('.educational-support__verbs__list'),
      materials: $('.educational-support__materials__list')
    };

    if (state.verbs.length) {
      state.verbs.addClass('owl-carousel')
      state.verbs.owlCarousel({
        dots: false,
        items: 1,
        nav: true,
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
        animateIn: 'fadeIn',
        animateOut: 'fadeOut',
      });
    }
    if (state.materials.length) {
      state.materials.addClass('owl-carousel')
      state.materials.owlCarousel({
        dots: false,
        items: 1,
        nav: true,
        navElement: 'button',
        navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
        animateIn: 'fadeIn',
        animateOut: 'fadeOut',
      });
    }
  },
}