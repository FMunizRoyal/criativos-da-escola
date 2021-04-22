module.exports = {
    init: ($) => {
        const stage = {
            footer__btn: $('.footer__scrollTop')
        }

        $('.phone').mask('(00) 0000-0000');
        $('.mobile_phone').mask('(00) 00000-0000');

        if (stage.footer__btn.length) {
            stage.footer__btn.click(() => {

                $("html, body").animate({ scrollTop: 0 }, "slow");
            })
        }

        $(document).ready(function () {
            $('.select2').select2();
        });

    },
    validations: ($) => {
        const state = {
            submit: $('[data-valid]')
        }

        state.submit.each((i, el) => {
            $(el).click((e) => {
                e.preventDefault()
                const scope = {
                    form: $(el).closest('form'),
                    fields: $(el).closest('form').find('[data-required]'),
                    erros: 0
                }
                scope.fields.each((i, field) => {
                    $(field).closest('label').removeClass('error')
                    if (!$(field).val().length) {
                        $(field).closest('label').addClass('error')
                        scope.erros++
                    }
                })

                if (!scope.erros) {
                    scope.form.submit()
                }
            })
        })
    }
}