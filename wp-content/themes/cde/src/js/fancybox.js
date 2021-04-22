module.exports = {
    init: ($) => {
        $('[data-fancybox]').fancybox({
            loop: false,
            buttons: [
                //"zoom",
                //"share",
                "slideShow",
                "fullScreen",
                //"download",
                "thumbs",
                "close"
            ],
            animationEffect: "zoom-in-out",
            transitionEffect: "fade",
        });
    }
}