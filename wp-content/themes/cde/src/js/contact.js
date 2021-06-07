module.exports = {
  init: ($) => {
    const page = $('.contact')
    if (page.length) {
      const state = {
        url: 'https://inscricoes.criativosdaescola.com.br/api/projects',
        fields: {
          state: page.find('.select2-uf')
        },
        form: page.find('form'),
        modal: $('.modal--msg'),
        modalClose: $('.modal--msg .btn-close'),
        modalMsg: $('.modal--msg .msg')
      }


      $.getJSON(`${state.url}/filters`, (resp) => {
        state.fields.state.select2({
          data: resp.states
        })
      })

      if (state.form.hasClass('sent')) {
        // e.preventDefault()
        state.modal.addClass('active')
        state.modalMsg.text('Sua mensagem foi enviada com sucesso!')
      };

      state.modalClose.click((e) => {
        e.preventDefault()
        state.modal.removeClass('active')
        setTimeout(() => {
          state.modalMsg.text('')
        }, 300)
      })
    }
  }
}