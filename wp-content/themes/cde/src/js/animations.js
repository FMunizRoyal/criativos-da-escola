module.exports = {
    init: ($) => {

        const $window = $(window),
            $body = $('body')

        const state = {
            animations: $('[data-anime]'),
            animations2: $('[data-anime2]'),
            windowOffset: $window.scrollTop(),
            windowTopDelay: $window.scrollTop() + (($window.innerHeight() * 3) / 4),
            windowBottomDelay: $window.scrollTop() + $window.innerHeight(),
            scrollPosition: $window.scrollTop(),
            viewNumber: false
        };
        state.animations.each((i, el) => {
            if ((state.windowTopDelay) >= $(el).offset().top) {
                $(el).addClass('inView');
            } else {
                $(el).removeClass('inView');
            }
        });

        state.animations2.each((i, el) => {
            if ((state.windowBottomDelay) >= $(el).offset().top) {
                $(el).addClass('inView');
            } else {
                $(el).removeClass('inView');
            }
        });

    },
    numbers: ($) => {
        const $number = $('.cases__numbers__list')
        if ($number.length) {
            var numbers = document.querySelector('.cases__numbers__list')
            var windowOffset = window.pageYOffset;
            var windowTopDelay = windowOffset + ((window.innerHeight * 3) / 4);
            var viewNumber = false

            if ((windowTopDelay) >= numbers.offsetTop) {
                viewNumber = true;
            }
            else {
                viewNumber = false;
            }
            if (!viewNumber) {
                var contadores = numbers.querySelectorAll(".count");
                contadores.forEach(function ($contador) {
                    var value_count = $contador.getAttribute('data-count');
                    var decimal_count = $contador.getAttribute('data-decimal');
                    contador($contador, value_count, decimal_count);
                });
            }

            function contador($id_count, $value_count, $decimal_count) {
                var options = {
                    useEasing: true
                    , useGrouping: true
                    , separator: '.'
                    , decimal: ','
                    ,
                };
                var counter = new CountUp($id_count, 0, $value_count, $decimal_count, 2, options);
                if (!counter.error) {
                    counter.start();
                }
            }
        }
    }
};