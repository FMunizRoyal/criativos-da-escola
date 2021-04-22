module.exports = {
    init: ($) => {
        const page = $('.home')
        const state = {
            url: 'https://inscricoes.criativosdaescola.com.br/api/projects',
            fields: {
                state: page.find('.select2-uf')
            }
        }

        if (page.length) {
            $.getJSON(`${state.url}/filters`, (resp) => {
                state.fields.state.select2({
                    data: resp.states
                })
            })
        }
    },
    carousel: ($) => {
        const state = {
            banner: $('.home__banner'),
            histories: $('.home__histories__grid'),
            support: $('.home__support__gallery'),
        };
        if (state.banner.length) {
            state.banner.addClass('owl-carousel')
            state.banner.owlCarousel({
                dots: true,
                items: 1,
                navElement: 'button',
                navText: ["ANTERIOR", "PRÓXIMO"],
                animateIn: 'fadeIn',
                animateOut: 'fadeOut',
                responsive: {
                    0: {
                        nav: false,
                    },
                    769: {
                        nav: true,
                    }
                }
            });
        }
        if (state.histories.length) {
            state.histories.addClass('owl-carousel')
            state.histories.owlCarousel({
                dots: true,
                margin: 17,
                navElement: 'button',
                navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
                responsive: {
                    0: {
                        autoWidth: true,
                        items: 1,
                        nav: false,
                    },
                    769: {
                        items: 4,
                        slideBy: 4,
                        nav: true,
                        animateIn: 'fadeIn',
                        animateOut: 'fadeOut',
                    }
                }
            });
        }
        if (state.support.length) {
            state.support.addClass('owl-carousel')
            setTimeout(() => {
                state.support.owlCarousel({
                    dots: false,
                    items: 1,
                    loop: true,
                    autoHeight: true,
                    autoplay: true,
                    autoplayTimeout: 5000,
                    nav: true,
                    navElement: 'button',
                    navText: ["<i class='icon-arrow-white'></i>", "<i class='icon-arrow-white'></i>"],
                    animateIn: 'fadeIn',
                    animateOut: 'fadeOut',
                });
            }, 200)
        }
    }
}