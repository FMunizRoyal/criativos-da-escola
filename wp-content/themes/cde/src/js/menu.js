let lastScrollTop = 0
module.exports = {
    init: ($) => {
        const $body = $('body')
        const state = {
            btn: $('.header__mobile-bar__btn'),
            btnSubmenu: $('.btn-submenu'),
            menu: $('.header__menu'),
            li: $('.header__menu li')
        };
        state.btn.click((e) => {
            e.preventDefault();
            state.menu.toggleClass('active')
            state.btn.toggleClass('active')
            $body.toggleClass('noscroll')
        })

        state.btnSubmenu.each((i, el) => {
            $(el).click((e) => {
                e.preventDefault();
                let li = $(el).closest('li')
                if (li.hasClass('active')) {
                    li.removeClass('active')
                } else {
                    state.li.removeClass('active')
                    li.addClass('active')
                }
            })
        })
    },
    search: ($) => {
        const state = {
            btn: $('.header__topbar__wrapper .search button'),
            search: $('.header__topbar__wrapper .search'),
            input: $('.header__topbar__wrapper .search input'),
        };

        state.btn.click((e) => {
            e.preventDefault();
            if (state.search.hasClass('active') && state.input.val() !== '') {
                state.search.submit()
            }
            state.search.toggleClass('active')
        })

    }
};